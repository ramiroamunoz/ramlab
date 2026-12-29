<?php
declare(strict_types=1);

namespace RamLab\Export;

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Engine\Engine;
use RamLab\Engine\Registry;
use RamLab\Services\QuestionnaireService;

/**
 * Conjunto de datos exportable de un experimento.
 *
 * Reúne, desde los registros originales y nunca desde agregados guardados:
 * - datos: una fila por participante y ronda (formato ancho por ronda), con las variables del juego
 *   y las respuestas de los cuestionarios;
 * - decisiones: una fila por decisión registrada (formato largo), con su origen y tiempo;
 * - eventos: la bitácora del motor (inicio de rondas, pausas, exclusiones, ingresos);
 * - diccionario: etiqueta, escala, tipo y valores de cada variable;
 * - procedencia: semilla, hash de la configuración congelada, condiciones, versiones del
 *   consentimiento, propósito (docencia o investigación) y totales de control.
 *
 * Los totales de control permiten verificar que el archivo abierto en SPSS, Jamovi o R
 * reproduce exactamente lo que muestra el panel.
 */
final class Dataset
{
    /** Siempre texto, aunque un código de sesión quede formado solo por dígitos. */
    private const TEXT = ['session', 'participant', 'bot_profile', 'condition', 'game', 'role', 'decision_origin'];

    public array $rows = [];
    public array $columns = [];
    public array $dictionary = [];
    public array $decisions = [];
    public array $events = [];
    public array $provenance = [];

    private function __construct()
    {
    }

    public static function build(Database $db, int $experimentId, bool $humansOnly = false): self
    {
        $d = new self();
        $e = $db->one('SELECT * FROM experiments WHERE id = ?', [$experimentId]);
        $moduleKey = (string) $db->value(
            'SELECT g.module_key FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id JOIN games g ON g.id = gv.game_id WHERE eg.experiment_id = ? ORDER BY eg.sort_order LIMIT 1',
            [$experimentId]
        );
        $rows = (new Engine($db))->analyticRows($experimentId, !$humansOnly);

        // Respuestas de los cuestionarios, unidas por sesión y participante.
        [$qvals, $qdict] = (new QuestionnaireService($db))->exportColumns($experimentId);
        $qcols = array_column($qdict, 'code');
        foreach ($rows as &$row) {
            $answers = $qvals[$row['session'] . '|' . $row['participant']] ?? [];
            foreach ($qcols as $c) {
                $row[$c] = $answers[$c] ?? null;
            }
        }
        unset($row);
        $d->rows = $rows;
        $d->columns = self::columnsOf($rows) ?: ['session', 'participant', 'round', 'role', 'payoff'];

        $vars = array_merge(self::common(), Registry::module($moduleKey)->variableDictionary(), self::tail(), $qdict);
        $byCode = [];
        foreach ($vars as $v) {
            $byCode[$v['code']] = $v;
        }
        foreach ($d->columns as $c) {
            $v = $byCode[$c] ?? ['code' => $c, 'label' => $c, 'scale' => 'nominal'];
            $v['type'] = in_array($c, self::TEXT, true) ? ['kind' => 'string', 'width' => 1] : self::typeOf(array_column($rows, $c));
            if ($v['type']['kind'] === 'string') {
                $v['type']['width'] = max(1, ...array_map(static fn ($x) => mb_strlen((string) $x), array_column($rows, $c) ?: ['']));
            }
            $d->dictionary[] = $v;
        }
        $d->rows = self::typed($rows, $d->dictionary);

        $d->decisions = self::decisionLog($db, $experimentId, $humansOnly);
        $d->events = array_map(static fn ($ev) => [
            'session' => $ev['access_code'], 'participant' => $ev['code'], 'event' => $ev['event_type'],
            'occurred_at' => $ev['occurred_at'], 'payload' => $ev['payload_json'] ?? '',
        ], $db->all(
            'SELECT ev.event_type, ev.payload_json, ev.occurred_at, s.access_code, p.code FROM experiment_events ev
             LEFT JOIN sessions s ON s.id = ev.session_id LEFT JOIN participants p ON p.id = ev.participant_id
             WHERE ev.experiment_id = ? ORDER BY ev.occurred_at, ev.id',
            [$experimentId]
        ));
        $d->provenance = self::provenance($db, $e, $rows, $moduleKey, $humansOnly);
        return $d;
    }

    /** Totales que el panel muestra y que los guiones de SPSS y R vuelven a calcular. */
    public static function totals(array $rows): array
    {
        $part = [];
        $byCond = [];
        foreach ($rows as $r) {
            $part[$r['session'] . '|' . $r['participant']] = true;
            $c = (string) $r['condition'];
            $byCond[$c]['n_rows'] = ($byCond[$c]['n_rows'] ?? 0) + 1;
            $byCond[$c]['sum_payoff'] = ($byCond[$c]['sum_payoff'] ?? 0) + (float) $r['payoff'];
        }
        ksort($byCond);
        foreach ($byCond as &$c) {
            $c['sum_payoff'] = round($c['sum_payoff'], 2);
            $c['mean_payoff'] = round($c['sum_payoff'] / $c['n_rows'], 4);
        }
        unset($c);
        $sum = round(array_sum(array_map(static fn ($r) => (float) $r['payoff'], $rows)), 2);
        return [
            'n_rows' => count($rows),
            'n_participants' => count($part),
            'n_rounds' => count(array_unique(array_column($rows, 'round'))),
            'sum_payoff' => $sum,
            'mean_payoff' => $rows ? round($sum / count($rows), 4) : 0,
            'by_condition' => $byCond,
        ];
    }

    private static function provenance(Database $db, array $e, array $rows, string $moduleKey, bool $humansOnly): array
    {
        $research = $e['purpose'] === 'research';
        $consents = array_map(static fn ($c) => [
            'version' => (int) $c['version'], 'sha256' => $c['body_hash'], 'published_at' => $c['created_at'], 'accepted_by' => (int) $c['n'],
        ], $db->all('SELECT c.version, c.body_hash, c.created_at, (SELECT COUNT(*) FROM participants p WHERE p.consent_id = c.id) AS n FROM consents c WHERE c.experiment_id = ? ORDER BY c.version', [$e['id']]));
        $conditions = array_map(static fn ($c) => [
            'code' => $c['code'], 'label' => $c['label'], 'weight' => (int) $c['weight'],
            'overrides' => $c['params_override_json'] ? json_decode($c['params_override_json'], true) : (object) [],
        ], $db->all('SELECT code, label, weight, params_override_json FROM experiment_conditions WHERE experiment_id = ? ORDER BY id', [$e['id']]));
        return [
            'platform' => 'RAM LAB ' . App::config('version', ''),
            'generated_at_utc' => gmdate('Y-m-d\TH:i:s\Z'),
            'experiment' => ['id' => (int) $e['id'], 'title' => $e['title'], 'module' => $moduleKey],
            'purpose' => $e['purpose'],
            'data_use' => $research
                ? 'Datos de investigación: se recolectaron con consentimiento informado versionado y pueden analizarse para publicación dentro de lo aprobado por el comité de ética.'
                : 'Datos de docencia: se generaron en una actividad de clase y no deben usarse en publicaciones científicas ni combinarse con datos de investigación.',
            'ethics_ref' => $research ? $e['ethics_ref'] : null,
            'seed' => (string) $e['seed'],
            'config_hash_sha256' => $e['config_hash'],
            'locked_at' => $e['locked_at'],
            'assignment' => $e['assignment'],
            'conditions' => $conditions,
            'consent_versions' => $research ? $consents : null,
            'includes_bots' => !$humansOnly,
            'decimal_separator' => '.',
            'missing_value' => 'celda vacía',
            'totals' => self::totals($rows),
        ];
    }

    private static function decisionLog(Database $db, int $experimentId, bool $humansOnly): array
    {
        $out = [];
        $list = $db->all(
            'SELECT d.*, r.round_no, s.access_code, p.code, p.is_bot, ec.code AS cond, gi.params_json
             FROM decisions d JOIN rounds r ON r.id = d.round_id JOIN game_instances gi ON gi.id = r.game_instance_id
             JOIN sessions s ON s.id = gi.session_id JOIN participants p ON p.id = d.participant_id
             LEFT JOIN experiment_conditions ec ON ec.id = p.condition_id
             WHERE s.experiment_id = ?' . ($humansOnly ? ' AND p.is_bot = 0' : '') . ' ORDER BY d.created_at, d.id',
            [$experimentId]
        );
        foreach ($list as $x) {
            $row = [
                'session' => $x['access_code'], 'participant' => $x['code'], 'is_bot' => (int) $x['is_bot'],
                'condition' => $x['cond'] ?? 'base', 'round' => (int) $x['round_no'], 'group' => (int) $x['group_key'],
                'role' => $x['role'], 'action' => $x['action_type'], 'origin' => $x['origin'],
                'rt_ms' => $x['rt_ms'] !== null ? (int) $x['rt_ms'] : null, 'created_at' => $x['created_at'],
            ];
            foreach ((array) json_decode($x['payload_json'], true) as $k => $v) {
                $row['v_' . preg_replace('/[^a-z0-9_]/i', '_', (string) $k)] = is_scalar($v) || $v === null ? $v : json_encode($v, JSON_UNESCAPED_UNICODE);
            }
            $out[] = $row;
        }
        return $out;
    }

    /** Convierte a número las columnas numéricas y a texto las de texto. */
    public static function typed(array $rows, array $dictionary): array
    {
        $kind = array_column(array_map(static fn ($v) => ['c' => $v['code'], 'k' => $v['type']['kind']], $dictionary), 'k', 'c');
        foreach ($rows as &$row) {
            foreach ($row as $c => $v) {
                if ($v === null || $v === '') {
                    $row[$c] = null;
                } elseif (($kind[$c] ?? '') === 'numeric') {
                    $row[$c] = is_bool($v) ? (int) $v : (is_int($v) || is_float($v) ? $v : (preg_match('/^-?\d+$/', (string) $v) ? (int) $v : (float) $v));
                } elseif (($kind[$c] ?? '') === 'string') {
                    $row[$c] = (string) $v;
                }
            }
        }
        unset($row);
        return $rows;
    }

    public static function columnsOf(array $rows): array
    {
        $cols = [];
        foreach ($rows as $row) {
            foreach (array_keys($row) as $k) {
                $cols[$k] = true;
            }
        }
        return array_keys($cols);
    }

    /** numeric si todos los valores presentes son números; si no, string con su ancho máximo. */
    public static function typeOf(array $values): array
    {
        $num = true;
        $int = true;
        $width = 1;
        foreach ($values as $v) {
            if ($v === null || $v === '') {
                continue;
            }
            if (is_bool($v)) {
                $v = (int) $v;
            }
            if (!is_int($v) && !is_float($v) && !(is_string($v) && is_numeric($v) && preg_match('/^-?\d+(\.\d+)?$/', $v))) {
                $num = false;
            }
            if (!is_int($v) && !(is_string($v) && preg_match('/^-?\d+$/', $v))) {
                $int = false;
            }
            $width = max($width, mb_strlen((string) $v));
        }
        return $num ? ['kind' => 'numeric', 'integer' => $int] : ['kind' => 'string', 'width' => min(32767, $width)];
    }

    public static function common(): array
    {
        return [
            ['code' => 'session', 'label' => 'Código de acceso de la sesión', 'scale' => 'nominal'],
            ['code' => 'participant', 'label' => 'Código anónimo del participante (B-### = agente)', 'scale' => 'nominal'],
            ['code' => 'is_bot', 'label' => 'Agente programado', 'scale' => 'nominal', 'values' => ['1' => 'Sí', '0' => 'No']],
            ['code' => 'bot_profile', 'label' => 'Perfil del agente', 'scale' => 'nominal'],
            ['code' => 'condition', 'label' => 'Condición experimental', 'scale' => 'nominal'],
            ['code' => 'game', 'label' => 'Juego', 'scale' => 'nominal'],
            ['code' => 'round', 'label' => 'Ronda', 'scale' => 'ordinal'],
            ['code' => 'group', 'label' => 'Grupo dentro de la ronda', 'scale' => 'nominal'],
            ['code' => 'role', 'label' => 'Rol', 'scale' => 'nominal'],
            ['code' => 'excluded', 'label' => 'Grupo excluido por plazo vencido', 'scale' => 'nominal', 'values' => ['1' => 'Sí', '0' => 'No']],
            ['code' => 'payoff', 'label' => 'Pago de la ronda', 'scale' => 'ratio'],
        ];
    }

    public static function tail(): array
    {
        return [
            ['code' => 'decision_origin', 'label' => 'Origen de cada decisión (acción:human|bot|timeout)', 'scale' => 'nominal'],
            ['code' => 'rt_ms', 'label' => 'Tiempo de respuesta en milisegundos (decisiones humanas)', 'scale' => 'ratio'],
        ];
    }

    /** Diccionario como tabla plana (CSV y hoja de cálculo). */
    public function dictionaryRows(): array
    {
        return array_map(static fn ($v) => [
            'variable' => $v['code'],
            'etiqueta' => $v['label'],
            'escala'   => $v['scale'],
            'tipo'     => $v['type']['kind'] === 'numeric' ? 'numérico' : 'texto',
            'valores'  => isset($v['values']) ? implode('; ', array_map(static fn ($k, $l) => "$k = $l", array_keys($v['values']), $v['values'])) : '',
        ], $this->dictionary);
    }
}
