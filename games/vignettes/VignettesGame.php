<?php
declare(strict_types=1);

namespace RamLab\Games\Vignettes;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Viñetas clásicas con condiciones entre sujetos (redacción propia en español de diseños publicados):
 *  - Costos hundidos (Arkes y Blumer, 1985): viaje (experimento 1, sin manipulación) y avión invisible
 *    al radar (experimento 3: con costo hundido frente a sin él).
 *  - Opción por defecto (Johnson y Goldstein, 2003): donante marcado, no donante marcado o ninguno.
 *  - Primacía (Asch, 1946): los mismos seis rasgos con los positivos primero o los negativos primero.
 */
final class VignettesGame extends BaseGame
{
    public const CONDITIONS = [
        'sunk_cost' => ['sunk', 'no_sunk'],
        'default' => ['opt_in', 'opt_out', 'neutral'],
        'primacy' => ['pos_first', 'neg_first'],
    ];
    public const TRAITS = ['inteligente', 'trabajadora', 'impulsiva', 'crítica', 'terca', 'envidiosa'];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['condition'] === 'c' && $p['scenario'] !== 'default') {
            $e['condition'] = 'Esta situación tiene solo dos condiciones.';
        }
        $p['currency'] = ($p['currency'] ?? '') ?: 'Bs';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 1;
    }

    public function roles(array $params): array
    {
        return ['respondent'];
    }

    public static function conditionOf(GroupContext $ctx, int $pid): string
    {
        $opts = self::CONDITIONS[$ctx->params['scenario']];
        $c = $ctx->params['condition'];
        if ($c === 'random') {
            return $opts[Prng::derive($ctx->seed, 'vig:' . $ctx->params['scenario'] . ':' . $pid)->int(0, count($opts) - 1)];
        }
        return $opts[['a' => 0, 'b' => 1, 'c' => 2][$c]];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'answer'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'answer' ? $this->allMust($ctx, 'answers') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        switch ($ctx->params['scenario']) {
            case 'sunk_cost':
                $t = $payload['trip'] ?? null;
                $i = $payload['invest'] ?? null;
                if (!in_array($t, ['expensive', 'cheap'], true) || !in_array($i, ['yes', 'no'], true)) {
                    return [null, 'Responda las dos situaciones.'];
                }
                return [['trip' => $t, 'invest' => $i], null];
            case 'default':
                $d = $payload['donor'] ?? null;
                return in_array($d, ['yes', 'no'], true) ? [['donor' => $d], null] : [null, 'Marque una de las dos opciones.'];
            default:
                $out = [];
                foreach (['impression', 'generous', 'sociable', 'happy'] as $k) {
                    $v = self::intIn($payload[$k] ?? null, 1, 7);
                    if ($v === null) {
                        return [null, 'Responda las cuatro preguntas.'];
                    }
                    $out[$k] = $v;
                }
                return [$out, null];
        }
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => 'done'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        return ['payoffs' => [$pid => 0], 'outcome' => ['condition' => self::conditionOf($ctx, $pid), 'answers' => $ctx->decision($pid, 'answers'), 'rule' => 'vignette_' . $ctx->params['scenario']]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $cond = self::conditionOf($ctx, $pid);
        $v = ['pending' => $this->myPending($ctx, $pid), 'scenario' => $ctx->params['scenario'], 'condition' => $cond, 'currency' => $ctx->params['currency']];
        if ($ctx->params['scenario'] === 'primacy') {
            $v['traits'] = $cond === 'pos_first' ? self::TRAITS : array_reverse(self::TRAITS);
        }
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['done' => true];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return match (true) {
            isset($payload['donor']) => (float) ($payload['donor'] === 'yes'),
            isset($payload['invest']) => (float) ($payload['invest'] === 'yes'),
            isset($payload['impression']) => (float) $payload['impression'],
            default => null,
        };
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $sc = $ctx->params['scenario'];
        $cond = $outcome['condition'] ?? self::conditionOf($ctx, $pid);
        $a = $outcome['answers'] ?? null;
        $r = ['scenario' => $sc, 'arm' => $cond];
        if ($sc === 'sunk_cost') {
            return $r + ['trip_expensive' => $a ? (int) ($a['trip'] === 'expensive') : null, 'invest' => $a ? (int) ($a['invest'] === 'yes') : null];
        }
        if ($sc === 'default') {
            $donor = $a ? (int) ($a['donor'] === 'yes') : null;
            $kept = $a === null || $cond === 'neutral' ? null : (int) (($cond === 'opt_out') === ($donor === 1));
            return $r + ['donor' => $donor, 'kept_default' => $kept];
        }
        return $r + [
            'impression' => $a['impression'] ?? null, 'generous' => $a['generous'] ?? null, 'sociable' => $a['sociable'] ?? null, 'happy' => $a['happy'] ?? null,
            'impression_index' => $a ? round(($a['impression'] + $a['generous'] + $a['sociable'] + $a['happy']) / 4, 4) : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new VignettesBot($profileKey === 'default' ? 'biased' : $profileKey);
    }

    private static function shareBy(array $rows, string $cond, string $col): ?float
    {
        $g = array_values(array_filter($rows, static fn ($r) => $r['arm'] === $cond && $r[$col] !== null));
        return $g ? self::pct(array_sum(array_column($g, $col)), count($g)) : null;
    }

    private static function meanBy(array $rows, string $cond, string $col): ?float
    {
        $v = array_values(array_filter(array_column(array_filter($rows, static fn ($r) => $r['arm'] === $cond), $col), static fn ($x) => $x !== null));
        return $v ? round(array_sum($v) / count($v), 2) : null;
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $n = count($rows);
        $sc = $rows[0]['scenario'] ?? 'sunk_cost';
        if ($sc === 'default') {
            $vals = array_map(fn ($c) => self::shareBy($rows, $c, 'donor'), ['opt_in', 'opt_out', 'neutral']);
            $kept = array_values(array_filter($rows, static fn ($r) => $r['kept_default'] !== null));
            return [
                'kpis' => [
                    self::kpi('Donantes · «no donante» marcado', $vals[0] === null ? '—' : $vals[0] . ' %', 'Johnson y Goldstein (2003): 42 %'),
                    self::kpi('Donantes · «donante» marcado', $vals[1] === null ? '—' : $vals[1] . ' %', 'Johnson y Goldstein (2003): 82 %'),
                    self::kpi('Donantes · nada marcado', $vals[2] === null ? '—' : $vals[2] . ' %', 'Johnson y Goldstein (2003): 79 %'),
                    self::kpi('Conservaron la opción marcada', $kept ? self::pct(array_sum(array_column($kept, 'kept_default')), count($kept)) . ' %' : '—', ''),
                ],
                'charts' => [['title' => 'Porcentaje de donantes según la opción marcada', 'kind' => 'bar', 'labels' => ['«No donante» marcado', '«Donante» marcado', 'Nada marcado'],
                    'series' => [['label' => 'Este grupo (%)', 'data' => $vals], ['label' => 'Referencia publicada (%)', 'data' => [42, 82, 79]]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']]],
                'table' => [self::stat('Donante', array_column($rows, 'donor'))],
            ];
        }
        if ($sc === 'primacy') {
            $cols = ['impression' => 'Impresión general', 'generous' => 'Generosa', 'sociable' => 'Sociable', 'happy' => 'Feliz'];
            $pos = array_map(fn ($c) => self::meanBy($rows, 'pos_first', $c), array_keys($cols));
            $neg = array_map(fn ($c) => self::meanBy($rows, 'neg_first', $c), array_keys($cols));
            $ip = self::meanBy($rows, 'pos_first', 'impression_index');
            $in = self::meanBy($rows, 'neg_first', 'impression_index');
            return [
                'kpis' => [
                    self::kpi('Índice · positivos primero', $ip ?? '—', 'escala de 1 a 7'),
                    self::kpi('Índice · negativos primero', $in ?? '—', 'escala de 1 a 7'),
                    self::kpi('Diferencia', $ip !== null && $in !== null ? round($ip - $in, 2) : '—', 'positiva = efecto de primacía'),
                    self::kpi('Participantes', $n, ''),
                ],
                'charts' => [['title' => 'Impresión según el orden de los rasgos', 'note' => 'Los seis rasgos son los mismos en ambas condiciones; solo cambia el orden (Asch, 1946).', 'kind' => 'bar', 'labels' => array_values($cols),
                    'series' => [['label' => 'Positivos primero', 'data' => $pos], ['label' => 'Negativos primero', 'data' => $neg]], 'y' => ['min' => 1, 'max' => 7, 'title' => 'Media']]],
                'table' => [self::stat('Índice · positivos primero', array_column(array_filter($rows, static fn ($r) => $r['arm'] === 'pos_first'), 'impression_index')),
                    self::stat('Índice · negativos primero', array_column(array_filter($rows, static fn ($r) => $r['arm'] === 'neg_first'), 'impression_index'))],
            ];
        }
        $trip = self::pct(array_sum(array_filter(array_column($rows, 'trip_expensive'), static fn ($x) => $x !== null)), count(array_filter(array_column($rows, 'trip_expensive'), static fn ($x) => $x !== null)));
        $s = self::shareBy($rows, 'sunk', 'invest');
        $ns = self::shareBy($rows, 'no_sunk', 'invest');
        return [
            'kpis' => [
                self::kpi('Eligieron el viaje caro', $trip === null ? '—' : $trip . ' %', 'Arkes y Blumer (1985): 54 % (33 de 61)'),
                self::kpi('Siguen invirtiendo · con costo hundido', $s === null ? '—' : $s . ' %', 'Arkes y Blumer (1985): 85 % (41 de 48)'),
                self::kpi('Invierten · sin costo hundido', $ns === null ? '—' : $ns . ' %', 'Arkes y Blumer (1985): 17 % (10 de 60)'),
                self::kpi('Participantes', $n, ''),
            ],
            'charts' => [['title' => 'Decisión de invertir en el proyecto según el costo hundido', 'note' => 'En ambas condiciones el producto rival es mejor y más barato; solo cambia si ya se gastó casi todo el presupuesto.', 'kind' => 'bar',
                'labels' => ['Con costo hundido', 'Sin costo hundido'], 'series' => [['label' => 'Este grupo (%)', 'data' => [$s, $ns]], ['label' => 'Referencia publicada (%)', 'data' => [85, 17]]], 'y' => ['min' => 0, 'max' => 100, 'title' => '% invierte']]],
            'table' => [self::stat('Viaje caro', array_column($rows, 'trip_expensive')), self::stat('Invierte', array_column($rows, 'invest'))],
        ];
    }
}
