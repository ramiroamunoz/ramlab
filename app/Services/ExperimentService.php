<?php
declare(strict_types=1);

namespace RamLab\Services;

use RamLab\Core\Database;
use RamLab\Core\HttpException;
use RamLab\Engine\EngineParams;
use RamLab\Engine\Registry;

final class ExperimentService
{
    public function __construct(private readonly Database $db)
    {
    }

    /** Campos del formulario para un juego: parámetros del motor + del juego (sin los fijos). */
    public function formFields(string $gameKey): array
    {
        $game = $this->game($gameKey);
        $manifest = json_decode($game['manifest_json'], true);
        $pub = Registry::publication($manifest, $gameKey);
        $gameFields = array_diff_key($manifest['parameters'], $pub['fixed'] ?? []);
        // Una publicación puede proponer valores iniciales propios (p. ej., costos distintos según la variante).
        foreach ($pub['defaults'] ?? [] as $k => $v) {
            if (isset($gameFields[$k])) {
                $gameFields[$k]['default'] = $v;
            }
        }
        // También puede proponer valores iniciales del motor (p. ej., el número de rondas del diseño original).
        $engineFields = EngineParams::fields($manifest);
        foreach ($pub['engine_defaults'] ?? [] as $k => $v) {
            if (isset($engineFields[$k])) {
                $engineFields[$k]['default'] = $v;
            }
        }
        return ['engine' => $engineFields, 'game' => $gameFields, 'manifest' => $manifest, 'publication' => $pub, 'row' => $game];
    }

    public function game(string $gameKey): array
    {
        $g = $this->db->one(
            "SELECT g.*, gv.id AS version_id, gv.manifest_json, gv.semver FROM games g
             JOIN game_versions gv ON gv.game_id = g.id
             WHERE g.game_key = ? AND g.status = 'enabled'
             ORDER BY gv.id DESC LIMIT 1",
            [$gameKey]
        );
        if (!$g) {
            throw new HttpException(404, 'El juego no existe o está deshabilitado.');
        }
        return $g;
    }

    /**
     * Valida y crea un experimento con un juego.
     * @return array{0:?int,1:array<string,string>} [id, errores]
     */
    public function create(int $ownerId, array $input, bool $canResearch): array
    {
        $errors = [];
        $title = trim((string) ($input['title'] ?? ''));
        if ($title === '' || mb_strlen($title) > 200) {
            $errors['title'] = 'Escriba un título de hasta 200 caracteres.';
        }
        $purpose = ($input['purpose'] ?? 'teaching') === 'research' ? 'research' : 'teaching';
        if ($purpose === 'research' && !$canResearch) {
            $errors['purpose'] = 'Solo el perfil investigador puede crear experimentos de investigación.';
        }
        $consent = trim((string) ($input['consent_text'] ?? ''));
        if ($purpose === 'research' && mb_strlen($consent) < 40) {
            $errors['consent_text'] = 'Un experimento de investigación necesita un texto de consentimiento informado (al menos 40 caracteres).';
        }
        $seed = random_int(1, PHP_INT_MAX);
        if ($canResearch && trim((string) ($input['seed'] ?? '')) !== '') {
            $s = filter_var($input['seed'], FILTER_VALIDATE_INT);
            if ($s === false || $s < 1) {
                $errors['seed'] = 'La semilla debe ser un entero positivo.';
            } else {
                $seed = $s;
            }
        }

        $gameKey = (string) ($input['game_key'] ?? '');
        $f = $this->formFields($gameKey);
        [$engine, $e1] = EngineParams::normalize($f['engine'], (array) ($input['engine'] ?? []));
        $engine = array_replace($engine, $f['manifest']['engine_fixed'] ?? []);
        if (count($f['manifest']['roles']) < 2) {
            $engine['role_assignment'] = 'random';
        }
        $module = Registry::module($f['manifest']['key']);
        $rawGame = (array) ($input['game'] ?? []) + ($f['publication']['defaults'] ?? []);
        foreach ($f['manifest']['parameters'] as $k => $def) {
            if ($def['type'] === 'bool' && !array_key_exists($k, $rawGame) && !isset($f['publication']['fixed'][$k])) {
                $rawGame[$k] = '0';
            }
        }
        $rawGame = array_replace($rawGame, $f['publication']['fixed'] ?? []);
        [$game, $e2] = $module->validateConfig($rawGame);
        if ($engine['modality'] === 'individual' && $engine['role_assignment'] === 'alternate' && $engine['rounds'] === 1) {
            $engine['role_assignment'] = 'random';
        }
        // Un juego puede exigir condiciones sobre los parámetros del motor (p. ej., plazo mayor que la duración de la tarea).
        if (!$e2 && method_exists($module, 'validateEngine')) {
            $e1 += $module->validateEngine($engine, $game);
        }
        foreach ($e1 + $e2 as $k => $m) {
            $errors["p_$k"] = $m;
        }
        if ($errors) {
            return [null, $errors];
        }

        $id = $this->db->transaction(function () use ($ownerId, $title, $input, $purpose, $seed, $f, $engine, $game, $gameKey, $consent): int {
            $now = $this->db->now();
            $id = $this->db->insert('experiments', [
                'owner_id'    => $ownerId,
                'title'       => $title,
                'description' => trim((string) ($input['description'] ?? '')) ?: null,
                'purpose'     => $purpose,
                'status'      => 'draft',
                'seed'        => $seed,
                'created_at'  => $now,
            ]);
            $this->db->insert('experiment_conditions', ['experiment_id' => $id, 'code' => 'base', 'label' => 'Condición base', 'weight' => 1]);
            $this->db->insert('experiment_games', [
                'experiment_id'   => $id,
                'game_version_id' => $f['row']['version_id'],
                'params_json'     => json_encode(['game_key' => $gameKey, 'engine' => $engine, 'game' => $game], JSON_UNESCAPED_UNICODE),
                'sort_order'      => 1,
            ]);
            if ($consent !== '') {
                $this->db->insert('consents', ['experiment_id' => $id, 'version' => 1, 'body' => $consent, 'body_hash' => hash('sha256', $consent), 'created_by' => $ownerId, 'created_at' => $now]);
            }
            return $id;
        });
        return [$id, []];
    }

    /** Congela la configuración al abrir la primera sesión. */
    public function lock(int $experimentId): void
    {
        $exp = $this->db->one('SELECT * FROM experiments WHERE id = ? FOR UPDATE', [$experimentId]);
        if ($exp['status'] !== 'draft') {
            return;
        }
        $snapshot = [
            'experiment' => ['title' => $exp['title'], 'purpose' => $exp['purpose'], 'seed' => (string) $exp['seed'], 'assignment' => $exp['assignment'], 'ethics_ref' => $exp['ethics_ref']],
            'games'      => array_map(static fn ($g) => [
                'game_version_id' => (int) $g['game_version_id'],
                'semver' => $g['semver'],
                'params' => json_decode($g['params_json'], true),
            ], $this->db->all('SELECT eg.*, gv.semver FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id WHERE eg.experiment_id = ? ORDER BY sort_order', [$experimentId])),
            'conditions' => $this->db->all('SELECT code, label, params_override_json, weight FROM experiment_conditions WHERE experiment_id = ? ORDER BY id', [$experimentId]),
            'consent'    => $this->db->value('SELECT body_hash FROM consents WHERE experiment_id = ? ORDER BY version DESC, id DESC LIMIT 1', [$experimentId]),
            'questionnaires' => array_map(fn ($q) => [
                'moment' => $q['moment'],
                'questionnaire_id' => (int) $q['questionnaire_id'],
                'questions' => $this->db->all('SELECT code, type, prompt, options_json, show_if_json, required, randomize FROM questions WHERE questionnaire_id = ? ORDER BY sort_order, id', [$q['questionnaire_id']]),
            ], $this->db->all('SELECT moment, questionnaire_id FROM experiment_questionnaires WHERE experiment_id = ? ORDER BY moment, sort_order', [$experimentId])),
        ];
        $json = json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $this->db->update('experiments', [
            'status' => 'locked', 'config_snapshot_json' => $json, 'config_hash' => hash('sha256', $json), 'locked_at' => $this->db->now(),
        ], 'id = ?', [$experimentId]);
    }

    public function duplicate(int $experimentId, int $ownerId): int
    {
        return $this->db->transaction(function () use ($experimentId, $ownerId): int {
            $e = $this->db->one('SELECT * FROM experiments WHERE id = ?', [$experimentId]);
            $now = $this->db->now();
            $id = $this->db->insert('experiments', [
                'owner_id' => $ownerId, 'title' => mb_substr('Copia de ' . $e['title'], 0, 200), 'description' => $e['description'],
                'purpose' => $e['purpose'], 'assignment' => $e['assignment'], 'ethics_ref' => $e['ethics_ref'], 'status' => 'draft', 'seed' => random_int(1, PHP_INT_MAX),
                'duplicated_from' => $experimentId, 'created_at' => $now,
            ]);
            foreach ($this->db->all('SELECT * FROM experiment_conditions WHERE experiment_id = ?', [$experimentId]) as $c) {
                $this->db->insert('experiment_conditions', ['experiment_id' => $id, 'code' => $c['code'], 'label' => $c['label'], 'params_override_json' => $c['params_override_json'], 'weight' => $c['weight']]);
            }
            foreach ($this->db->all('SELECT * FROM experiment_games WHERE experiment_id = ?', [$experimentId]) as $g) {
                $this->db->insert('experiment_games', ['experiment_id' => $id, 'game_version_id' => $g['game_version_id'], 'params_json' => $g['params_json'], 'sort_order' => $g['sort_order']]);
            }
            foreach ($this->db->all('SELECT * FROM experiment_questionnaires WHERE experiment_id = ?', [$experimentId]) as $q) {
                $this->db->insert('experiment_questionnaires', ['experiment_id' => $id, 'questionnaire_id' => $q['questionnaire_id'], 'moment' => $q['moment'], 'sort_order' => $q['sort_order']]);
            }
            $c = $this->db->one('SELECT * FROM consents WHERE experiment_id = ? ORDER BY version DESC, id DESC LIMIT 1', [$experimentId]);
            if ($c) {
                $this->db->insert('consents', ['experiment_id' => $id, 'version' => 1, 'body' => $c['body'], 'body_hash' => $c['body_hash'], 'created_by' => $ownerId, 'created_at' => $now]);
            }
            return $id;
        });
    }
}
