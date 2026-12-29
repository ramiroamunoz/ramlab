<?php
declare(strict_types=1);

namespace RamLab\Services;

use RamLab\Core\Database;
use RamLab\Core\HttpException;
use RamLab\Engine\Registry;

/**
 * Tratamientos (condiciones experimentales) de un experimento.
 *
 * Una condición solo puede cambiar parámetros del juego; el número de rondas, el emparejamiento
 * y los tiempos (parámetros del motor) son comunes a todas, para que las condiciones difieran
 * únicamente en la variable manipulada. Tampoco puede alterar el tamaño del grupo ni los roles,
 * porque el motor forma los grupos de cada condición con la misma estructura.
 */
final class ConditionService
{
    public function __construct(private readonly Database $db)
    {
    }

    /** @return array{module: \RamLab\Engine\GameModule, base: array, fields: array, engine: array, manifest: array, fixed: array} */
    public function context(int $experimentId): array
    {
        $eg = $this->db->one(
            'SELECT eg.params_json, gv.manifest_json FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id
             WHERE eg.experiment_id = ? ORDER BY eg.sort_order LIMIT 1',
            [$experimentId]
        );
        $manifest = json_decode($eg['manifest_json'], true);
        $stored = json_decode($eg['params_json'], true);
        $pub = Registry::publication($manifest, $stored['game_key']);
        $fixed = $pub['fixed'] ?? [];
        return [
            'module' => Registry::module($manifest['key']),
            'base' => $stored['game'],
            'engine' => $stored['engine'],
            'fields' => array_diff_key($manifest['parameters'], $fixed),
            'manifest' => $manifest,
            'fixed' => $fixed,
        ];
    }

    public function all(int $experimentId): array
    {
        return array_map(static function (array $c): array {
            $c['overrides'] = $c['params_override_json'] ? json_decode($c['params_override_json'], true) : [];
            return $c;
        }, $this->db->all(
            'SELECT ec.*, (SELECT COUNT(*) FROM participants p WHERE p.condition_id = ec.id AND p.is_bot = 0) AS n
             FROM experiment_conditions ec WHERE ec.experiment_id = ? ORDER BY ec.id',
            [$experimentId]
        ));
    }

    /**
     * Valida y guarda una condición. $input: code, title (rótulo), weight, game[...].
     * @return array{0:?int,1:array<string,string>}
     */
    public function save(int $experimentId, ?int $conditionId, array $input): array
    {
        $errors = [];
        $code = strtolower(trim((string) ($input['code'] ?? '')));
        if (!preg_match('/^[a-z][a-z0-9_]{0,29}$/', $code)) {
            $errors['code'] = 'Use un código corto en minúsculas, sin espacios ni tildes (p. ej., control, tratamiento_a).';
        } elseif ($this->db->value('SELECT id FROM experiment_conditions WHERE experiment_id = ? AND code = ? AND id <> ?', [$experimentId, $code, (int) $conditionId])) {
            $errors['code'] = 'Ya existe una condición con ese código.';
        }
        $label = trim((string) ($input['title'] ?? ''));
        if ($label === '' || mb_strlen($label) > 160) {
            $errors['title'] = 'Escriba un rótulo de hasta 160 caracteres.';
        }
        $weight = filter_var($input['weight'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
        if ($weight === false) {
            $errors['weight'] = 'El peso debe ser un entero entre 1 y 10.';
        }

        $ctx = $this->context($experimentId);
        $raw = (array) ($input['game'] ?? []);
        foreach ($ctx['fields'] as $k => $def) {
            if ($def['type'] === 'bool' && !array_key_exists($k, $raw)) {
                $raw[$k] = '0';
            }
        }
        [$game, $e2] = $ctx['module']->validateConfig(array_replace($ctx['base'], $raw, $ctx['fixed']));
        foreach ($e2 as $k => $m) {
            $errors["p_$k"] = $m;
        }
        $overrides = [];
        if (!$e2) {
            foreach ($game as $k => $v) {
                $b = $ctx['base'][$k] ?? null;
                $same = is_numeric($b) && is_numeric($v) && !is_bool($b) && !is_bool($v) ? (float) $b === (float) $v : $b === $v;
                if (!array_key_exists($k, $ctx['base']) || !$same) {
                    $overrides[$k] = $v;
                }
            }
            $base = $ctx['engine'] + $ctx['base'];
            $merged = $ctx['engine'] + $game;
            if ($ctx['module']->groupSize($merged) !== $ctx['module']->groupSize($base)
                || array_values($ctx['module']->roles($merged)) !== array_values($ctx['module']->roles($base))) {
                $errors['game'] = 'Una condición no puede cambiar el tamaño del grupo ni los roles: cree un experimento aparte para esa comparación.';
            }
        }
        if ($errors) {
            return [null, $errors];
        }
        $row = [
            'code' => $code, 'label' => $label, 'weight' => $weight,
            'params_override_json' => $overrides ? json_encode($overrides, JSON_UNESCAPED_UNICODE) : null,
        ];
        if ($conditionId) {
            $this->db->update('experiment_conditions', $row, 'id = ? AND experiment_id = ?', [$conditionId, $experimentId]);
            return [$conditionId, []];
        }
        return [$this->db->insert('experiment_conditions', $row + ['experiment_id' => $experimentId]), []];
    }

    public function delete(int $experimentId, int $conditionId): void
    {
        if ((int) $this->db->value('SELECT COUNT(*) FROM experiment_conditions WHERE experiment_id = ?', [$experimentId]) <= 1) {
            throw new HttpException(422, 'El experimento necesita al menos una condición.');
        }
        $this->db->run('DELETE FROM experiment_conditions WHERE id = ? AND experiment_id = ?', [$conditionId, $experimentId]);
    }

    /** Texto legible de lo que cambia una condición. */
    public function describe(array $overrides, array $fields): string
    {
        if (!$overrides) {
            return 'Igual a la configuración base.';
        }
        $parts = [];
        foreach ($overrides as $k => $v) {
            $def = $fields[$k] ?? ['label' => $k, 'type' => 'text'];
            $shown = match ($def['type']) {
                'bool' => $v ? 'sí' : 'no',
                'enum' => $def['values'][$v] ?? (string) $v,
                'decimal' => str_replace('.', ',', (string) $v),
                default => mb_strimwidth((string) $v, 0, 60, '…'),
            };
            $parts[] = $def['label'] . ': ' . $shown;
        }
        return implode('; ', $parts) . '.';
    }
}
