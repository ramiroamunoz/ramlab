<?php
declare(strict_types=1);

namespace RamLab\Services;

use RamLab\Core\Database;
use RamLab\Core\HttpException;

/**
 * Biblioteca de diseños: experimentos listos para usar, con sus condiciones y la referencia que los respalda.
 *
 * Cada diseño es un archivo JSON en library/designs/. «Usar» un diseño crea un experimento en borrador con el
 * juego, los parámetros y las condiciones del diseño, mediante los mismos servicios (y las mismas validaciones)
 * que el formulario de experimentos. El borrador se puede revisar y modificar antes de abrir la primera sesión.
 */
final class DesignLibrary
{
    public function __construct(private readonly Database $db)
    {
    }

    public static function dir(): string
    {
        return dirname(__DIR__, 2) . '/library/designs';
    }

    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        $out = [];
        foreach (glob(self::dir() . '/*.json') ?: [] as $f) {
            $d = json_decode((string) file_get_contents($f), true);
            if (is_array($d) && isset($d['key'], $d['game'], $d['conditions'])) {
                $out[] = $d;
            }
        }
        usort($out, static fn ($a, $b) => ($a['order'] ?? 99) <=> ($b['order'] ?? 99));
        return $out;
    }

    public static function get(string $key): array
    {
        foreach (self::all() as $d) {
            if ($d['key'] === $key) {
                return $d;
            }
        }
        throw new HttpException(404, 'Diseño no encontrado.');
    }

    /** Diseños disponibles, con los datos del juego (solo los de juegos habilitados). */
    public function catalog(): array
    {
        $games = [];
        foreach ($this->db->all("SELECT g.game_key, g.module_key, g.title, g.icon, g.catalog_no, c.code AS cat_code, c.name AS category FROM games g JOIN game_categories c ON c.id = g.category_id WHERE g.status = 'enabled'") as $g) {
            $games[$g['game_key']] = $g;
        }
        $out = [];
        foreach (self::all() as $d) {
            if (isset($games[$d['game']])) {
                $out[] = $d + ['g' => $games[$d['game']]];
            }
        }
        return $out;
    }

    /**
     * Crea un experimento en borrador a partir del diseño.
     * @return array{0:?int,1:array<string,string>}
     */
    public function instantiate(string $key, int $ownerId, bool $canResearch, ?string $title = null): array
    {
        return $this->instantiateDesign(self::get($key), $ownerId, $canResearch, $title);
    }

    /**
     * Crea el borrador a partir de un diseño ya cargado (de la biblioteca o de un docente).
     * @return array{0:?int,1:array<string,string>}
     */
    public function instantiateDesign(array $d, int $ownerId, bool $canResearch, ?string $title = null): array
    {
        $input = [
            'title' => $title !== null && trim($title) !== '' ? trim($title) : $d['title'],
            'description' => trim(($d['summary'] ?? '') . "\n\n" . (isset($d['author']) ? 'Diseño compartido por ' . $d['author'] : 'Diseño de la biblioteca de RAM LAB') . ': «' . $d['title'] . '».'),
            'purpose' => 'teaching',
            'game_key' => $d['game'],
            'engine' => $d['engine'] ?? [],
            'game' => self::stringify(($d['conditions'][0]['params'] ?? []) + ($d['params'] ?? [])),
        ];
        [$id, $errors] = (new ExperimentService($this->db))->create($ownerId, $input, $canResearch);
        if (!$id) {
            return [null, $errors];
        }
        $conds = new ConditionService($this->db);
        try {
            foreach ($d['conditions'] as $i => $c) {
                $cid = $i === 0 ? (int) $this->db->value("SELECT id FROM experiment_conditions WHERE experiment_id = ? AND code = 'base'", [$id]) : null;
                [$ok, $e] = $conds->save($id, $cid ?: null, [
                    'code' => $c['code'], 'title' => $c['title'], 'weight' => $c['weight'] ?? 1,
                    'game' => self::stringify(($c['params'] ?? []) + ($d['params'] ?? [])),
                ]);
                if (!$ok) {
                    throw new \RuntimeException('Condición «' . $c['code'] . '»: ' . implode(' ', $e));
                }
            }
            if (!empty($d['assignment'])) {
                $this->db->update('experiments', ['assignment' => $d['assignment']], 'id = ?', [$id]);
            }
        } catch (\RuntimeException $ex) {
            $this->discard($id);
            return [null, ['design' => $ex->getMessage()]];
        }
        return [$id, []];
    }

    /** Borra un borrador recién creado que no pudo completarse (todavía no tiene sesiones ni datos). */
    private function discard(int $id): void
    {
        $this->db->transaction(function () use ($id): void {
            foreach (['consents', 'experiment_conditions', 'experiment_games'] as $t) {
                $this->db->run("DELETE FROM $t WHERE experiment_id = ?", [$id]);
            }
            $this->db->run('DELETE FROM experiments WHERE id = ?', [$id]);
        });
    }

    /* ------------------------------------------------------------------ Diseños de los docentes */

    /** Diseños de docentes visibles para quien consulta: los propios y los compartidos por otros. */
    public function userDesigns(int $viewerId): array
    {
        $rows = $this->db->all(
            "SELECT ud.*, u.name AS author FROM user_designs ud JOIN users u ON u.id = ud.owner_id
             WHERE ud.owner_id = ? OR ud.visibility = 'shared' ORDER BY ud.owner_id = ? DESC, ud.created_at DESC",
            [$viewerId, $viewerId]
        );
        return array_map(fn (array $r) => $this->hydrate($r), $rows);
    }

    /** Diseño de un docente por su clave «u{id}», si quien consulta puede verlo. */
    public function userDesign(string $key, int $viewerId, bool $isAdmin = false): array
    {
        $id = preg_match('/^u(\d+)$/', $key, $m) ? (int) $m[1] : 0;
        $r = $id ? $this->db->one('SELECT ud.*, u.name AS author FROM user_designs ud JOIN users u ON u.id = ud.owner_id WHERE ud.id = ?', [$id]) : null;
        if (!$r || ((int) $r['owner_id'] !== $viewerId && $r['visibility'] !== 'shared' && !$isAdmin)) {
            throw new HttpException(404, 'Diseño no encontrado.');
        }
        return $this->hydrate($r);
    }

    private function hydrate(array $r): array
    {
        $d = json_decode($r['design_json'], true) ?: [];
        return $d + [
            'key' => 'u' . $r['id'], 'id' => (int) $r['id'], 'title' => $r['title'], 'game' => $r['game_key'], 'author' => $r['author'],
            'owner_id' => (int) $r['owner_id'], 'visibility' => $r['visibility'], 'uses' => (int) $r['uses'], 'created_at' => $r['created_at'], 'user' => true,
        ];
    }

    /** Añade los datos del juego (ícono, categoría) a una lista de diseños; omite los de juegos no habilitados. */
    public function withGames(array $designs): array
    {
        $games = [];
        foreach ($this->db->all("SELECT g.game_key, g.module_key, g.title, g.icon, g.catalog_no, c.code AS cat_code, c.name AS category FROM games g JOIN game_categories c ON c.id = g.category_id WHERE g.status = 'enabled'") as $g) {
            $games[$g['game_key']] = $g;
        }
        return array_values(array_filter(array_map(static fn ($d) => isset($games[$d['game']]) ? $d + ['g' => $games[$d['game']]] : null, $designs)));
    }

    /**
     * Guarda la configuración de un experimento como diseño del docente.
     * @return array{0:?int,1:array<string,string>}
     */
    public function saveFromExperiment(int $experimentId, int $ownerId, array $input): array
    {
        $errors = [];
        $title = trim((string) ($input['title'] ?? ''));
        if ($title === '' || mb_strlen($title) > 200) {
            $errors['title'] = 'Escriba un título de hasta 200 caracteres.';
        }
        $question = trim((string) ($input['question'] ?? ''));
        if (mb_strlen($question) < 10 || mb_strlen($question) > 400) {
            $errors['question'] = 'Escriba la pregunta que responde el diseño (entre 10 y 400 caracteres).';
        }
        $text = static fn (string $k, int $max) => mb_substr(trim((string) ($input[$k] ?? '')), 0, $max);
        $visibility = ($input['visibility'] ?? 'private') === 'shared' ? 'shared' : 'private';
        $eg = $this->db->one('SELECT params_json FROM experiment_games WHERE experiment_id = ? ORDER BY sort_order LIMIT 1', [$experimentId]);
        if (!$eg) {
            $errors['experiment'] = 'El experimento no tiene juego configurado.';
        }
        $conds = (new ConditionService($this->db))->all($experimentId);
        if ($errors) {
            return [null, $errors];
        }
        $stored = json_decode($eg['params_json'], true);
        $design = [
            'question' => $question,
            'summary' => $text('summary', 1200),
            'engine' => $stored['engine'],
            'params' => $stored['game'],
            'conditions' => array_map(static fn (array $c) => ['code' => $c['code'], 'title' => $c['label'], 'weight' => (int) $c['weight'], 'params' => $c['overrides']], $conds),
            'expected' => $text('expected', 1200),
            'minimum' => $text('minimum', 400),
            'notes' => array_values(array_filter(array_map('trim', explode("\n", $text('notes', 2000))))),
            'references' => array_values(array_filter(array_map('trim', explode("\n", $text('references', 3000))))),
        ];
        $id = $this->db->insert('user_designs', [
            'owner_id' => $ownerId, 'source_experiment_id' => $experimentId, 'game_key' => $stored['game_key'], 'title' => $title,
            'design_json' => json_encode($design, JSON_UNESCAPED_UNICODE), 'visibility' => $visibility, 'created_at' => $this->db->now(),
        ]);
        return [$id, []];
    }

    public function setVisibility(int $id, string $visibility): void
    {
        $this->db->update('user_designs', ['visibility' => $visibility === 'shared' ? 'shared' : 'private', 'updated_at' => $this->db->now()], 'id = ?', [$id]);
    }

    public function deleteUserDesign(int $id): void
    {
        $this->db->run('DELETE FROM user_designs WHERE id = ?', [$id]);
    }

    public function countUse(int $id): void
    {
        $this->db->run('UPDATE user_designs SET uses = uses + 1 WHERE id = ?', [$id]);
    }

    /** Los formularios envían texto: true/false se convierten en «1»/«0» para pasar por la misma validación. */
    private static function stringify(array $p): array
    {
        return array_map(static fn ($v) => is_bool($v) ? ($v ? '1' : '0') : $v, $p);
    }
}
