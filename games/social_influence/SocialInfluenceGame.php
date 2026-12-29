<?php
declare(strict_types=1);

namespace RamLab\Games\SocialInfluence;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Influencia social y sabiduría de las multitudes (Galton, 1907; Lorenz et al., 2011).
 * El grupo estima la misma cantidad en varias rondas. Entre rondas cada persona ve, según la
 * condición, nada, el promedio del grupo o todas las estimaciones. Se miden la precisión
 * individual y colectiva (error logarítmico) y la diversidad (desviación estándar de los logaritmos).
 * Precisión por ronda: premio × máx(0, 1 − |estimación − verdad| / verdad). Para no revelar
 * la cercanía a la verdad entre rondas (lo que añadiría información no social), la suma de las
 * rondas se acredita completa en la última ronda; en las anteriores el pago registrado es 0.
 */
final class SocialInfluenceGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['group_size'] === 1) {
            $e['group_size'] = 'El grupo necesita al menos 2 personas (o 0 para toda la sala).';
        }
        if ($p['question'] === '') {
            $e['question'] = 'Escriba la pregunta.';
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
        return ['estimator'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'estimate'];
    }

    public static function stats(array $values): array
    {
        $v = array_values(array_filter(array_map('floatval', $values), static fn ($x) => $x > 0));
        $n = count($v);
        if ($n === 0) {
            return ['mean' => null, 'median' => null, 'geomean' => null, 'sd_log' => null];
        }
        sort($v);
        $logs = array_map('log', $v);
        $ml = array_sum($logs) / $n;
        $sd = $n > 1 ? sqrt(array_sum(array_map(static fn ($x) => ($x - $ml) ** 2, $logs)) / ($n - 1)) : 0.0;
        return [
            'mean' => round(array_sum($v) / $n, 2),
            'median' => round($n % 2 ? $v[intdiv($n, 2)] : ($v[$n / 2 - 1] + $v[$n / 2]) / 2, 2),
            'geomean' => round(exp($ml), 2),
            'sd_log' => round($sd, 4),
        ];
    }

    public static function payoff(array $p, float $est): float
    {
        $t = (float) $p['truth'];
        return round((int) $p['prize'] * max(0.0, 1 - abs($est - $t) / $t), 2);
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'estimate' ? $this->allMust($ctx, 'estimate') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $x = str_replace(',', '.', trim((string) ($payload['value'] ?? '')));
        if ($type !== 'estimate' || !is_numeric($x) || (float) $x <= 0 || (float) $x > 1e12) {
            return [null, 'Escriba una estimación mayor que cero.'];
        }
        return [['value' => round((float) $x, 2)], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'estimate') === [] ? 'done' : 'estimate'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $est = [];
        $pay = [];
        $last = $ctx->roundNo >= (int) $ctx->params['rounds'];
        foreach ($ctx->memberIds() as $pid) {
            $est[$pid] = (float) $ctx->decision($pid, 'estimate')['value'];
            $pay[$pid] = 0.0;
            if ($last) {
                $sum = self::payoff($ctx->params, $est[$pid]);
                foreach ($ctx->history[$pid] ?? [] as $h) {
                    $e = $h['outcome']['estimates'][$pid] ?? $h['outcome']['estimates'][(string) $pid] ?? null;
                    $sum += $e === null ? 0 : self::payoff($ctx->params, (float) $e);
                }
                $pay[$pid] = round($sum, 2);
            }
        }
        return ['payoffs' => $pay, 'outcome' => ['estimates' => $est, 'stats' => self::stats($est), 'rule' => 'estimation']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'question' => $p['question'], 'qunit' => $p['qunit'], 'info' => $p['info'], 'round' => $ctx->roundNo, 'unit' => $p['unit']];
        $last = $ctx->lastOf($pid);
        if ($last !== null && !empty($last['outcome']['estimates'])) {
            $e = $last['outcome']['estimates'];
            $v['prev_mine'] = $e[$pid] ?? $e[(string) $pid] ?? null;
            if ($p['info'] === 'mean') {
                $v['prev_mean'] = $last['outcome']['stats']['mean'];
            } elseif ($p['info'] === 'full') {
                $list = array_values(array_map('floatval', $e));
                sort($list);
                $v['prev_all'] = $list;
            }
        }
        if ($d = $ctx->decision($pid, 'estimate')) {
            $v['mine'] = $d['value'];
        }
        if ($outcome !== null) {
            $final = $ctx->roundNo >= (int) $p['rounds'];
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : [
                'mine' => $outcome['estimates'][$pid] ?? null,
                'mean' => $p['info'] === 'none' ? null : $outcome['stats']['mean'],
                'n' => count($outcome['estimates']),
                'final' => $final,
                'truth' => $final ? (float) $p['truth'] : null,
            ];
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $t = (float) $ctx->params['truth'];
        $est = $outcome['estimates'][$pid] ?? $outcome['estimates'][(string) $pid] ?? null;
        $prev = null;
        if ($last = $ctx->lastOf($pid)) {
            $prev = $last['outcome']['estimates'][$pid] ?? $last['outcome']['estimates'][(string) $pid] ?? null;
        }
        $s = $outcome['stats'] ?? self::stats([]);
        return [
            'info' => $ctx->params['info'],
            'estimate' => $est,
            'prev_estimate' => $prev,
            'change_pct' => $est !== null && $prev ? round(100 * ($est - $prev) / $prev, 2) : null,
            'log_error' => $est !== null && $est > 0 ? round(abs(log($est / $t)), 4) : null,
            'group_n' => count($ctx->memberIds()),
            'group_mean' => $s['mean'], 'group_median' => $s['median'], 'group_geomean' => $s['geomean'], 'group_sd_log' => $s['sd_log'],
            'truth' => $t,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new SocialInfluenceBot($profileKey === 'default' ? 'anchor_mean' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['estimate'] !== null));
        $truth = (float) ($rows[0]['truth'] ?? 1);
        $byRound = [];
        foreach ($rows as $r) {
            $byRound[(int) $r['round']][] = $r;
        }
        ksort($byRound);
        $labels = $indErr = $colErr = $div = [];
        foreach ($byRound as $k => $g) {
            $labels[] = 'Ronda ' . $k;
            $indErr[] = round(array_sum(array_column($g, 'log_error')) / count($g), 3);
            $st = self::stats(array_column($g, 'estimate'));
            $colErr[] = $st['median'] ? round(abs(log($st['median'] / $truth)), 3) : null;
            $div[] = $st['sd_log'];
        }
        $first = reset($byRound) ?: [];
        $lastR = end($byRound) ?: [];
        $s1 = self::stats(array_column($first, 'estimate'));
        $sL = self::stats(array_column($lastR, 'estimate'));
        return [
            'kpis' => [
                self::kpi('Mediana inicial', $s1['median'] ?? '—', 'verdad: ' . $truth),
                self::kpi('Mediana final', $sL['median'] ?? '—', 'última ronda'),
                self::kpi('Diversidad', ($s1['sd_log'] ?? '—') . ' → ' . ($sL['sd_log'] ?? '—'), 'DE de ln(estimación), primera → última ronda'),
                self::kpi('Información', ['none' => 'Ninguna', 'mean' => 'Promedio', 'full' => 'Todas'][$rows[0]['info'] ?? 'none'] ?? '—', 'condición del experimento'),
            ],
            'charts' => [
                ['title' => 'Error individual y colectivo por ronda', 'note' => 'Error logarítmico absoluto |ln(estimación / verdad)|. El error de la mediana del grupo suele ser menor que el error individual promedio: es el efecto de la sabiduría de las multitudes (Galton, 1907).', 'kind' => 'line',
                 'labels' => $labels, 'series' => [['label' => 'Error individual medio', 'data' => $indErr], ['label' => 'Error de la mediana del grupo', 'data' => $colErr]], 'y' => ['title' => 'Error logarítmico', 'min' => 0]],
                ['title' => 'Diversidad de las estimaciones por ronda', 'note' => 'Desviación estándar de los logaritmos de las estimaciones. Lorenz et al. (2011) observaron que la influencia social la reduce sin mejorar necesariamente la precisión colectiva.', 'kind' => 'line',
                 'labels' => $labels, 'series' => [['label' => 'DE de ln(estimación)', 'data' => $div]], 'y' => ['title' => 'Diversidad', 'min' => 0]],
            ],
            'table' => [
                self::stat('Estimación · primera ronda', array_column($first, 'estimate')),
                self::stat('Estimación · última ronda', array_column($lastR, 'estimate')),
                self::stat('Cambio entre rondas (%)', array_column(array_filter($rows, static fn ($r) => $r['change_pct'] !== null), 'change_pct')),
                self::stat('Error logarítmico', array_column($rows, 'log_error')),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }
}
