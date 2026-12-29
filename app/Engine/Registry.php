<?php
declare(strict_types=1);

namespace RamLab\Engine;

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Engine\Contracts\GameModule;
use RuntimeException;

/**
 * Descubre los juegos en games/<modulo>/manifest.json y los inscribe en el catálogo.
 * Un módulo puede publicar varios juegos (p. ej. ultimatum publica Ultimátum y Dictador)
 * mediante la clave "publishes" del manifiesto.
 */
final class Registry
{
    private static array $modules = [];

    public static function gamesDir(): string
    {
        return App::root() . '/games';
    }

    /** @return array<string,array> module_key => manifest */
    public static function manifests(): array
    {
        $out = [];
        foreach (glob(self::gamesDir() . '/*/manifest.json') ?: [] as $file) {
            $m = json_decode((string) file_get_contents($file), true);
            if (!is_array($m) || empty($m['key'])) {
                continue;
            }
            $m['_checksum'] = hash_file('sha256', $file);
            $out[$m['key']] = $m;
        }
        ksort($out);
        return $out;
    }

    public static function manifest(string $moduleKey): array
    {
        $file = self::gamesDir() . '/' . basename($moduleKey) . '/manifest.json';
        if (!is_file($file)) {
            throw new RuntimeException("Módulo de juego no encontrado: $moduleKey");
        }
        return json_decode((string) file_get_contents($file), true);
    }

    public static function module(string $moduleKey): GameModule
    {
        if (!isset(self::$modules[$moduleKey])) {
            $m = self::manifest($moduleKey);
            $class = $m['class'];
            $mod = new $class();
            if (!$mod instanceof GameModule) {
                throw new RuntimeException("$class no implementa GameModule");
            }
            self::$modules[$moduleKey] = $mod;
        }
        return self::$modules[$moduleKey];
    }

    /** Sincroniza el catálogo. @return array{added:int, updated:int} */
    public static function sync(Database $db): array
    {
        $added = $updated = 0;
        foreach (self::manifests() as $moduleKey => $m) {
            foreach ($m['bots'] ?? [] as $botKey => $b) {
                $db->run(
                    'INSERT INTO bot_profiles (profile_key, name, base_strategy, description, created_at) VALUES (?, ?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description)',
                    [$moduleKey . '.' . $botKey, $b['name'], $botKey, $b['description'], $db->now()]
                );
            }
            foreach ($m['publishes'] as $pub) {
                // En una instalación nueva nada se marca como «Nuevo»; en una actualización, sí lo que se agrega.
                $hadGames ??= (int) $db->value('SELECT COUNT(*) FROM games') > 0;
                $cat = $db->value('SELECT id FROM game_categories WHERE code = ?', [$pub['category']]);
                if (!$cat) {
                    continue;
                }
                $row = [
                    'module_key'  => $moduleKey,
                    'category_id' => $cat,
                    'family'      => $m['family'],
                    'type'        => $pub['type'],
                    'title'       => $pub['title']['es'],
                    'summary'     => $pub['summary']['es'] ?? null,
                    'min_players' => $m['players']['min'],
                    'max_players' => $m['players']['max'],
                    'catalog_no'  => $pub['no'] ?? null,
                    'catalog_also' => !empty($pub['also']) ? implode(',', $pub['also']) : null,
                    'icon'        => $pub['icon'] ?? null,
                ];
                $game = $db->one('SELECT id FROM games WHERE game_key = ?', [$pub['key']]);
                if ($game) {
                    $db->update('games', $row + ['updated_at' => $db->now()], 'id = ?', [$game['id']]);
                    $gameId = (int) $game['id'];
                    $updated++;
                } else {
                    $gameId = $db->insert('games', $row + ['game_key' => $pub['key'], 'status' => 'enabled', 'created_at' => $db->now(),
                        'added_version' => $hadGames ? (string) \RamLab\Core\App::config('version', '') : null]);
                    $added++;
                }
                $exists = $db->value('SELECT id FROM game_versions WHERE game_id = ? AND semver = ?', [$gameId, $m['version']]);
                if (!$exists) {
                    $clean = $m;
                    unset($clean['_checksum']);
                    $db->insert('game_versions', [
                        'game_id'       => $gameId,
                        'semver'        => $m['version'],
                        'manifest_json' => json_encode($clean, JSON_UNESCAPED_UNICODE),
                        'checksum'      => $m['_checksum'],
                        'created_at'    => $db->now(),
                    ]);
                }
            }
        }
        return compact('added', 'updated');
    }

    /** Busca la entrada "publishes" de un juego concreto. */
    public static function publication(array $manifest, string $gameKey): array
    {
        foreach ($manifest['publishes'] as $p) {
            if ($p['key'] === $gameKey) {
                return $p;
            }
        }
        throw new RuntimeException("El manifiesto no publica $gameKey");
    }
}
