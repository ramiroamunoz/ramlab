<?php
declare(strict_types=1);

namespace RamLab\Games\Beauty;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Concurso de belleza p-medio (Nagel, 1995; Keynes, 1936).
 * Gana quien elige el número más cercano a p × promedio (o mediana) del grupo.
 * El premio se divide en partes iguales entre los empatados.
 */
final class BeautyGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public static function pValue(string $p): float
    {
        [$a, $b] = array_map('intval', explode('/', $p));
        return $a / max(1, $b);
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['group_size'] === 1) {
            $e['group_size'] = 'El grupo necesita al menos 2 integrantes (o 0 para toda la sala).';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return (int) $params['group_size'];
    }

    public function roles(array $params): array
    {
        return ['player'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'guess'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'guess' ? $this->allMust($ctx, 'guess') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $U = (int) $ctx->params['upper'];
        $g = self::intIn($payload['value'] ?? null, 0, $U);
        return ($type !== 'guess' || $g === null) ? [null, "Elija un número entero entre 0 y $U."] : [['value' => $g], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'guess') === [] ? 'done' : 'guess'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $g = [];
        foreach ($ctx->memberIds() as $pid) {
            $g[$pid] = (int) $ctx->decision($pid, 'guess')['value'];
        }
        $vals = array_values($g);
        sort($vals);
        $n = count($vals);
        $stat = $p['statistic'] === 'median'
            ? ($n % 2 ? $vals[intdiv($n, 2)] : ($vals[$n / 2 - 1] + $vals[$n / 2]) / 2)
            : array_sum($vals) / $n;
        $target = self::pValue($p['p']) * $stat;
        $dist = array_map(static fn ($x) => abs($x - $target), $g);
        $best = min($dist);
        $winners = array_keys(array_filter($dist, static fn ($d) => abs($d - $best) < 1e-9));
        $prize = round((int) $p['prize'] / count($winners), 2);
        $pay = [];
        foreach ($g as $pid => $x) {
            $pay[$pid] = in_array($pid, $winners, true) ? $prize : 0;
        }
        return [
            'payoffs' => $pay,
            'outcome' => [
                'stat' => round($stat, 3), 'target' => round($target, 3), 'guesses' => $g,
                'winning' => array_values(array_unique(array_map(static fn ($w) => $g[$w], $winners))),
                'winners' => count($winners), 'prize_each' => $prize, 'rule' => 'p_beauty',
            ],
        ];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'upper' => (int) $p['upper'], 'p' => $p['p'],
            'statistic' => $p['statistic'], 'prize' => (int) $p['prize'], 'unit' => $p['unit'], 'n' => count($ctx->memberIds()),
        ];
        if ($d = $ctx->decision($pid, 'guess')) {
            $v['mine'] = (int) $d['value'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $all = array_values($outcome['guesses']);
                sort($all);
                $mine = (int) $outcome['guesses'][$pid];
                $v['outcome'] = [
                    'stat' => $outcome['stat'], 'target' => $outcome['target'], 'winning' => $outcome['winning'],
                    'winners' => $outcome['winners'], 'mine' => $mine, 'distance' => round(abs($mine - $outcome['target']), 2),
                    'won' => in_array($mine, $outcome['winning'], true), 'prize_each' => $outcome['prize_each'], 'all' => $all,
                ];
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $g = isset($outcome['guesses'][$pid]) ? (int) $outcome['guesses'][$pid] : null;
        $pv = self::pValue($p['p']);
        $level = null;
        if ($g !== null) {
            $best = PHP_FLOAT_MAX;
            for ($k = 0; $k <= 3; $k++) {
                $d = abs($g - ((int) $p['upper'] / 2) * $pv ** $k);
                if ($d < $best) {
                    $best = $d;
                    $level = $k;
                }
            }
        }
        return [
            'guess' => $g,
            'stat_value' => $outcome['stat'] ?? null,
            'target' => $outcome['target'] ?? null,
            'distance' => $g === null ? null : round(abs($g - $outcome['target']), 3),
            'won' => $g === null ? null : (int) in_array($g, $outcome['winning'], true),
            'level_k' => $level,
            'p_value' => round($pv, 4),
            'group_n' => count($ctx->memberIds()),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new BeautyBot($profileKey === 'default' ? 'level1' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['guess'] !== null));
        $n = count($rows);
        $U = $rows ? max(array_column($rows, 'guess')) : 100;
        $width = 10;
        $labels = [];
        $bins = [];
        $top = max(100, (int) (ceil($U / $width) * $width));
        for ($b = 0; $b < $top; $b += $width) {
            $labels[] = $b . '–' . ($b + $width - 1);
            $bins[] = count(array_filter($rows, static fn ($r) => $r['guess'] >= $b && $r['guess'] < $b + $width));
        }
        $bins[count($bins) - 1] += count(array_filter($rows, static fn ($r) => $r['guess'] >= $top));
        $evoG = self::byRound($rows, 'guess');
        $evoT = self::byRound($rows, 'target');
        $levels = self::freq($rows, 'level_k', [0, 1, 2, 3]);
        return [
            'kpis' => [
                self::kpi('Número medio elegido', $n ? round(array_sum(array_column($rows, 'guess')) / $n, 1) : '—'),
                self::kpi('Objetivo medio', $n ? round(array_sum(array_column($rows, 'target')) / $n, 1) : '—', 'p × estadístico del grupo'),
            ],
            'charts' => [
                ['title' => 'Números elegidos', 'note' => 'Distribución de las elecciones por tramos.', 'kind' => 'bar', 'labels' => $labels,
                 'series' => [['label' => 'Elecciones', 'data' => $bins]], 'y' => ['title' => 'Elecciones', 'precision' => 0]],
                ['title' => 'Convergencia por ronda', 'note' => 'Con p < 1, la repetición suele acercar las elecciones al equilibrio (0).', 'kind' => 'line',
                 'labels' => $evoG['labels'], 'series' => [['label' => 'Número medio', 'data' => $evoG['data']], ['label' => 'Objetivo medio', 'data' => $evoT['data']]],
                 'y' => ['title' => 'Número']],
                ['title' => 'Nivel de razonamiento más cercano', 'note' => 'Clasificación heurística según la cercanía a máximo/2 × pᵏ.', 'kind' => 'bar',
                 'labels' => ['Nivel 0', 'Nivel 1', 'Nivel 2', 'Nivel 3'], 'series' => [['label' => 'Elecciones', 'data' => $levels]], 'y' => ['title' => 'Elecciones', 'precision' => 0]],
            ],
            'table' => [
                self::stat('Número elegido', array_column($rows, 'guess')),
                self::stat('Distancia al objetivo', array_column($rows, 'distance')),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }
}
