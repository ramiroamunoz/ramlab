<?php
declare(strict_types=1);

namespace RamLab\Games\Commons;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Recurso de uso común con producción cuadrática (Walker, Gardner y Ostrom, 1990; Ostrom,
 * Gardner y Walker, 1994). Cada integrante reparte e fichas entre el mercado 1 (rendimiento fijo w)
 * y el mercado 2, el recurso común, que produce F(X) = aX − bX² con X la inversión total y se
 * reparte en proporción a lo invertido. Equilibrio simétrico de Nash: x* = (a − w) / (b(n + 1));
 * óptimo del grupo: X° = (a − w) / (2b). Con n = 8, e = 25, a = 23, b = 0,25 y w = 5 se obtienen
 * los valores del diseño original: X de Nash = 64 y X óptimo = 36.
 */
final class CommonsGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['a'] <= $p['outside']) {
            $e['a'] = 'El coeficiente a debe superar al rendimiento del mercado seguro; si no, nadie debería invertir en el recurso.';
        }
        $p['unit'] = $p['unit'] ?: 'centavos';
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

    public static function nash(array $p, int $n): float
    {
        return min((float) $p['tokens'], ((float) $p['a'] - (float) $p['outside']) / ((float) $p['b'] * ($n + 1)));
    }

    public static function optimum(array $p): float
    {
        return ((float) $p['a'] - (float) $p['outside']) / (2 * (float) $p['b']);
    }

    /** Pago de quien invierte x cuando el grupo invierte X. */
    public static function payoff(array $p, int $x, int $X): float
    {
        $res = $X > 0 ? $x / $X * ((float) $p['a'] * $X - (float) $p['b'] * $X * $X) : 0.0;
        return round(((int) $p['tokens'] - $x) * (float) $p['outside'] + $res, 2);
    }

    /** Renta del recurso (por encima del mercado seguro) como % de la máxima. */
    public static function rentPct(array $p, int $X): float
    {
        $rent = static fn (float $x) => (float) $p['a'] * $x - (float) $p['b'] * $x * $x - (float) $p['outside'] * $x;
        $max = $rent(self::optimum($p));
        return $max > 0 ? round($rent((float) $X) / $max * 100, 2) : 0.0;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'invest'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'invest' ? $this->allMust($ctx, 'invest') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $v = self::intIn($payload['amount'] ?? null, 0, (int) $ctx->params['tokens']);
        return $v === null ? [null, "Invierta entre 0 y {$ctx->params['tokens']} fichas."] : [['amount' => $v], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->allMust($ctx, 'invest') === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $inv = [];
        foreach ($ctx->memberIds() as $pid) {
            $inv[$pid] = (int) $ctx->decision($pid, 'invest')['amount'];
        }
        $X = array_sum($inv);
        $pay = [];
        foreach ($inv as $pid => $x) {
            $pay[$pid] = self::payoff($ctx->params, $x, $X);
        }
        return ['payoffs' => $pay, 'outcome' => ['invest' => $inv, 'total' => $X, 'rule' => 'cpr_quadratic']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'tokens' => (int) $p['tokens'], 'n' => $n,
            'a' => (float) $p['a'], 'b' => (float) $p['b'], 'outside' => (float) $p['outside'], 'unit' => $p['unit'],
        ];
        // Tabla de ayuda: rendimiento por ficha en el recurso según la inversión total del grupo.
        $max = $n * (int) $p['tokens'];
        $v['table'] = [];
        foreach ([0.1, 0.2, 0.3, 0.4, 0.5, 0.7, 1.0] as $f) {
            $X = (int) round($max * $f);
            $v['table'][] = ['X' => $X, 'per_token' => round((float) $p['a'] - (float) $p['b'] * $X, 2)];
        }
        if ($p['show_total'] && ($last = $ctx->lastOf($pid)) && isset($last['outcome']['total'])) {
            $v['last_total'] = $last['outcome']['total'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $x = (int) $outcome['invest'][$pid];
                $X = (int) $outcome['total'];
                $v['outcome'] = ['mine' => $x, 'total' => $p['show_total'] ? $X : null, 'per_token' => $X ? round((float) $p['a'] - (float) $p['b'] * $X, 2) : null, 'my_payoff' => self::payoff($p, $x, $X)];
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $X = $outcome['total'] ?? null;
        return [
            'invest' => $outcome['invest'][$pid] ?? null,
            'group_invest' => $X,
            'return_per_token' => $X ? round((float) $p['a'] - (float) $p['b'] * $X, 4) : null,
            'rent_pct' => $X === null ? null : self::rentPct($p, (int) $X),
            'nash_invest' => round(self::nash($p, $n), 4),
            'optimal_invest' => round(self::optimum($p) / $n, 4),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new CommonsBot($profileKey === 'default' ? 'adaptive' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['invest'] !== null));
        $n = count($rows);
        $evo = self::byRound($rows, 'invest');
        $rent = self::byRound($rows, 'rent_pct');
        $nash = $n ? (float) $rows[0]['nash_invest'] : null;
        $opt = $n ? (float) $rows[0]['optimal_invest'] : null;
        return [
            'kpis' => [
                self::kpi('Inversión media en el recurso', $n ? round(array_sum(array_column($rows, 'invest')) / $n, 2) : '—', 'fichas por persona y ronda'),
                self::kpi('Predicción de Nash', $nash === null ? '—' : round($nash, 2), 'fichas por persona'),
                self::kpi('Óptimo del grupo', $opt === null ? '—' : round($opt, 2), 'fichas por persona'),
                self::kpi('Renta obtenida', $n ? round(array_sum(array_column($rows, 'rent_pct')) / $n, 1) . ' %' : '—', 'de la renta máxima posible'),
            ],
            'charts' => [
                ['title' => 'Inversión media por ronda', 'note' => 'Líneas punteadas: equilibrio de Nash y óptimo del grupo.', 'kind' => 'line', 'labels' => $evo['labels'],
                 'series' => [['label' => 'Inversión media', 'data' => $evo['data']], ['label' => 'Nash', 'data' => array_fill(0, count($evo['labels']), $nash), 'dash' => true], ['label' => 'Óptimo', 'data' => array_fill(0, count($evo['labels']), $opt), 'dash' => true]],
                 'y' => ['title' => 'Fichas']],
                ['title' => 'Renta obtenida por ronda', 'note' => 'Cuando la inversión supera el óptimo, la renta del recurso se disipa; en el equilibrio de Nash se obtiene alrededor del 39 % en el diseño original.', 'kind' => 'line', 'labels' => $rent['labels'],
                 'series' => [['label' => 'Renta (% de la máxima)', 'data' => $rent['data']]], 'y' => ['title' => '%']],
            ],
            'table' => [self::stat('Fichas en el recurso', array_column($rows, 'invest')), self::stat('Inversión total del grupo', array_column($rows, 'group_invest')), self::stat('Pago por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
