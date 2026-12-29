<?php
declare(strict_types=1);

namespace RamLab\Games\Oligopoly;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Oligopolio con demanda lineal en tres modalidades:
 * - Cournot: cantidades simultáneas, P = max(0, a − b·Q), costo c por unidad (la forma de
 *   Huck, Normann y Oechssler, 2004, con a = 100, b = 1 y c = 1). Equilibrio: q = (a − c)/(b(n + 1)).
 * - Stackelberg: la líder elige primero y las seguidoras, que la observan, eligen a la vez.
 *   Equilibrio perfecto: líder (a − c)/(2b); cada seguidora (a − c − b·qL)/(b·nF + b).
 * - Productos diferenciados (competencia monopolística, simulación didáctica): cada empresa
 *   fija un precio y vende q = max(0, α − β·p + γ·p̄), con p̄ el precio promedio de las demás.
 *   Equilibrio simétrico: p = (α + βc)/(2β − γ); colusión: p = (α + (β − γ)c)/(2(β − γ)).
 */
final class OligopolyGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['mode'] !== 'differentiated' && $p['cost'] >= $p['a']) {
            $e['cost'] = 'El costo debe ser menor que el precio máximo de la demanda.';
        }
        if (!$e && $p['mode'] === 'differentiated' && $p['gamma'] >= $p['beta']) {
            $e['gamma'] = 'γ debe ser menor que β para que la demanda de cada producto baje cuando todos suben el precio.';
        }
        if (!$e && $p['mode'] === 'differentiated' && self::nashPrice($p) > $p['pmax']) {
            $e['pmax'] = 'El precio máximo debe ser al menos el de equilibrio (' . round(self::nashPrice($p), 2) . ').';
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
        if ($params['mode'] === 'stackelberg') {
            return array_merge(['leader'], array_fill(0, max(1, (int) $params['group_size'] - 1), 'follower'));
        }
        return ['firm'];
    }

    /* ---- Referencias teóricas ---- */

    public static function cournotQ(array $p, int $n): float
    {
        return ((float) $p['a'] - (float) $p['cost']) / ((float) $p['b'] * ($n + 1));
    }

    public static function leaderQ(array $p): float
    {
        return ((float) $p['a'] - (float) $p['cost']) / (2 * (float) $p['b']);
    }

    public static function followerQ(array $p, float $qL, int $nF): float
    {
        return max(0.0, ((float) $p['a'] - (float) $p['cost'] - (float) $p['b'] * $qL) / ((float) $p['b'] * ($nF + 1)));
    }

    public static function nashPrice(array $p): float
    {
        return ((float) $p['alpha'] + (float) $p['beta'] * (float) $p['cost']) / (2 * (float) $p['beta'] - (float) $p['gamma']);
    }

    public static function collusivePrice(array $p): float
    {
        $d = (float) $p['beta'] - (float) $p['gamma'];
        return ((float) $p['alpha'] + $d * (float) $p['cost']) / (2 * $d);
    }

    public static function nashChoice(array $p, string $role, int $n): float
    {
        return match ($p['mode']) {
            'differentiated' => self::nashPrice($p),
            'stackelberg' => $role === 'leader' ? self::leaderQ($p) : self::followerQ($p, self::leaderQ($p), $n - 1),
            default => self::cournotQ($p, $n),
        };
    }

    public static function collusiveChoice(array $p, int $n): float
    {
        return $p['mode'] === 'differentiated' ? self::collusivePrice($p) : ((float) $p['a'] - (float) $p['cost']) / (2 * (float) $p['b'] * $n);
    }

    /**
     * Resultado del mercado. $choices: pid => cantidad o precio.
     * @return array{total: float, price: array<int,float>, sales: array<int,float>, profit: array<int,float>}
     */
    public static function market(array $p, array $choices): array
    {
        $c = (float) $p['cost'];
        $out = ['total' => 0.0, 'price' => [], 'sales' => [], 'profit' => []];
        if ($p['mode'] === 'differentiated') {
            $n = count($choices);
            foreach ($choices as $pid => $pr) {
                $others = $n > 1 ? (array_sum($choices) - $pr) / ($n - 1) : $pr;
                $q = max(0.0, (float) $p['alpha'] - (float) $p['beta'] * $pr + (float) $p['gamma'] * $others);
                $out['price'][$pid] = (float) $pr;
                $out['sales'][$pid] = round($q, 4);
                $out['profit'][$pid] = round(($pr - $c) * $q, 2);
            }
            $out['total'] = round(array_sum($choices) / max(1, $n), 4);
            return $out;
        }
        $Q = (float) array_sum($choices);
        $P = max(0.0, (float) $p['a'] - (float) $p['b'] * $Q);
        foreach ($choices as $pid => $q) {
            $out['price'][$pid] = round($P, 4);
            $out['sales'][$pid] = (float) $q;
            $out['profit'][$pid] = round(($P - $c) * $q, 2);
        }
        $out['total'] = $Q;
        return $out;
    }

    private static function action(array $p): string
    {
        return $p['mode'] === 'differentiated' ? 'price' : 'quantity';
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => $params['mode'] === 'stackelberg' ? 'leader' : 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $a = self::action($ctx->params);
        return match ($ctx->state['stage']) {
            'choose' => $this->allMust($ctx, $a),
            'leader' => [[$ctx->memberWithRole('leader'), $a]],
            'followers' => array_values(array_filter($this->allMust($ctx, $a), static fn ($x) => $ctx->members[$x[0]] === 'follower')),
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        $max = $p['mode'] === 'differentiated' ? (int) $p['pmax'] : (int) $p['qmax'];
        $v = str_replace(',', '.', (string) ($payload['value'] ?? ''));
        if (!is_numeric($v) || (float) $v < 0 || (float) $v > $max) {
            return [null, "Elija un valor entre 0 y $max."];
        }
        return [['value' => round((float) $v, 1)], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($ctx->state['stage'] === 'leader') {
            return ['stage' => 'followers'];
        }
        return $this->pendingActions($ctx) === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $choices = [];
        foreach ($ctx->memberIds() as $pid) {
            $choices[$pid] = (float) $ctx->decision($pid, self::action($ctx->params))['value'];
        }
        $m = self::market($ctx->params, $choices);
        return ['payoffs' => $m['profit'], 'outcome' => ['choices' => $choices, 'total' => $m['total'], 'price' => $m['price'], 'sales' => $m['sales'], 'rule' => 'oligopoly_' . $ctx->params['mode']]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $role = $ctx->members[$pid];
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'mode' => $p['mode'], 'role' => $role,
            'role_label' => match ($role) { 'leader' => 'Empresa líder', 'follower' => 'Empresa seguidora', default => 'Empresa ' . $ctx->letter($pid) },
            'n' => $n, 'cost' => (float) $p['cost'], 'unit' => $p['unit'], 'me' => $ctx->letter($pid),
            'a' => (float) ($p['a'] ?? 0), 'b' => (float) ($p['b'] ?? 0), 'qmax' => (int) ($p['qmax'] ?? 0),
            'alpha' => (float) ($p['alpha'] ?? 0), 'beta' => (float) ($p['beta'] ?? 0), 'gamma' => (float) ($p['gamma'] ?? 0), 'pmax' => (int) ($p['pmax'] ?? 0),
        ];
        if ($ctx->state['stage'] === 'followers' && $role === 'follower') {
            $v['leader_q'] = (float) $ctx->decision($ctx->memberWithRole('leader'), 'quantity')['value'];
        }
        if (($last = $ctx->lastOf($pid)) && isset($last['outcome']['choices'])) {
            $mine = $last['outcome']['choices'][$pid] ?? null;
            $v['last'] = ['mine' => $mine, 'total' => $last['outcome']['total'], 'profit' => $last['payoff']];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $o = ['mine' => $outcome['choices'][$pid], 'total' => $outcome['total'], 'price' => $outcome['price'][$pid], 'sales' => $outcome['sales'][$pid],
                    'my_payoff' => self::market($p, $outcome['choices'])['profit'][$pid]];
                if ($p['show_others']) {
                    $o['others'] = [];
                    foreach ($outcome['choices'] as $q => $x) {
                        $o['others'][] = ['letter' => $ctx->letter((int) $q), 'value' => $x, 'me' => (int) $q === $pid];
                    }
                }
                $v['outcome'] = $o;
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $role = $ctx->members[$pid];
        return [
            'choice' => $outcome['choices'][$pid] ?? null,
            'is_leader' => (int) ($role === 'leader'),
            'is_price' => (int) ($p['mode'] === 'differentiated'),
            'market_total' => $outcome['total'] ?? null,
            'market_price' => $outcome['price'][$pid] ?? null,
            'sales' => $outcome['sales'][$pid] ?? null,
            'nash_choice' => round(self::nashChoice($p, $role, $n), 4),
            'collusive_choice' => round(self::collusiveChoice($p, $n), 4),
            'group_size' => $n,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new OligopolyBot($profileKey === 'default' ? 'best_reply' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['choice'] !== null));
        $n = count($rows);
        $isPrice = $n && (int) $rows[0]['is_price'] === 1;
        $label = $isPrice ? 'Precio' : 'Cantidad';
        $leaders = array_values(array_filter($rows, static fn ($r) => (int) $r['is_leader'] === 1));
        $others = array_values(array_filter($rows, static fn ($r) => (int) $r['is_leader'] === 0));
        $evo = self::byRound($others, 'choice');
        $evoL = self::byRound($leaders, 'choice');
        $nashO = $others ? (float) $others[0]['nash_choice'] : null;
        $coll = $n ? (float) $rows[0]['collusive_choice'] : null;
        $series = [['label' => $leaders ? 'Seguidoras' : $label . ' media', 'data' => $evo['data']]];
        if ($leaders) {
            $series[] = ['label' => 'Líder', 'data' => $evoL['data']];
            $series[] = ['label' => 'Equilibrio líder', 'data' => array_fill(0, count($evo['labels']), (float) $leaders[0]['nash_choice']), 'dash' => true];
        }
        $series[] = ['label' => 'Equilibrio', 'data' => array_fill(0, count($evo['labels']), $nashO), 'dash' => true];
        $series[] = ['label' => 'Colusión', 'data' => array_fill(0, count($evo['labels']), $coll), 'dash' => true];
        $kpis = [
            self::kpi($label . ' media', $n ? round(array_sum(array_column($others, 'choice')) / max(1, count($others)), 2) : '—', $leaders ? 'seguidoras' : 'por empresa y ronda'),
            self::kpi('Equilibrio', $nashO === null ? '—' : round($nashO, 2), $leaders ? 'seguidora (equilibrio perfecto)' : 'por empresa'),
            self::kpi('Colusión', $coll === null ? '—' : round($coll, 2), 'por empresa'),
        ];
        if ($leaders) {
            array_unshift($kpis, self::kpi('Cantidad media de la líder', round(array_sum(array_column($leaders, 'choice')) / count($leaders), 2), 'equilibrio: ' . round((float) $leaders[0]['nash_choice'], 2)));
        }
        return [
            'kpis' => $kpis,
            'charts' => [
                ['title' => $label . ' por ronda', 'note' => 'Líneas punteadas: equilibrio y colusión.', 'kind' => 'line', 'labels' => $evo['labels'], 'series' => $series, 'y' => ['title' => $label]],
                ['title' => 'Ganancia media por ronda', 'kind' => 'line', 'labels' => self::byRound($rows, 'payoff')['labels'], 'series' => [['label' => 'Ganancia', 'data' => self::byRound($rows, 'payoff')['data']]], 'y' => ['title' => 'Ganancia']],
            ],
            'table' => [self::stat($label, array_column($rows, 'choice')), self::stat('Ganancia por ronda', array_column($rows, 'payoff')), self::stat('Total del mercado', array_column($rows, 'market_total'))],
        ];
    }
}
