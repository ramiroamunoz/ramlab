<?php
declare(strict_types=1);

namespace RamLab\Games\Bertrand;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Competencia de precios con producto homogéneo (Bertrand, 1883; Dufwenberg y Gneezy, 2000).
 * Las empresas fijan precios enteros en [p_min, p_max] a la vez. La demanda (D unidades) se
 * asigna a la de menor precio; en caso de empate se reparte por partes iguales.
 * Ganancia = (precio − costo) × unidades vendidas. Equilibrio de Nash: el menor precio sin pérdida.
 */
final class BertrandGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['p_max'] <= $p['p_min']) {
            $e['p_max'] = 'El precio máximo debe ser mayor que el mínimo.';
        }
        if ($p['cost'] >= $p['p_max']) {
            $e['cost'] = 'El costo debe ser menor que el precio máximo.';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public static function nash(array $p): int
    {
        return max((int) $p['p_min'], (int) $p['cost']);
    }

    public function groupSize(array $params): int
    {
        return (int) $params['group_size'];
    }

    public function roles(array $params): array
    {
        return ['firm'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'price'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'price' ? $this->allMust($ctx, 'price') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $lo = (int) $ctx->params['p_min'];
        $hi = (int) $ctx->params['p_max'];
        $x = self::intIn($payload['price'] ?? null, $lo, $hi);
        if ($type !== 'price' || $x === null) {
            return [null, "El precio debe ser un número entero entre $lo y $hi."];
        }
        return [['price' => $x], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'price') === [] ? 'done' : 'price'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $prices = [];
        foreach ($ctx->memberIds() as $pid) {
            $prices[$pid] = (int) $ctx->decision($pid, 'price')['price'];
        }
        $min = min($prices);
        $winners = array_keys($prices, $min, true);
        $share = 1 / count($winners);
        $pay = [];
        foreach ($prices as $pid => $x) {
            $q = in_array($pid, $winners, true) ? (int) $p['demand'] * $share : 0;
            $pay[$pid] = round(($x - (int) $p['cost']) * $q, 2);
        }
        return ['payoffs' => $pay, 'outcome' => ['prices' => $prices, 'market_price' => $min, 'winners' => $winners, 'rule' => 'bertrand']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'n' => count($ctx->memberIds()), 'cost' => (int) $p['cost'], 'p_min' => (int) $p['p_min'],
              'p_max' => (int) $p['p_max'], 'demand' => (int) $p['demand'], 'unit' => $p['unit']];
        if ($d = $ctx->decision($pid, 'price')) {
            $v['mine'] = $d['price'];
        }
        if ($last = $ctx->lastOf($pid)) {
            $v['last_market'] = $last['outcome']['market_price'] ?? null;
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $won = in_array($pid, $outcome['winners'], true);
                $q = $won ? (int) $p['demand'] / count($outcome['winners']) : 0;
                $v['outcome'] = ['mine' => $outcome['prices'][$pid], 'market_price' => $outcome['market_price'], 'won' => $won, 'ties' => count($outcome['winners']),
                                 'units' => $q, 'my_payoff' => round(($outcome['prices'][$pid] - (int) $p['cost']) * $q, 2)];
                if ($p['feedback'] === 'all') {
                    $list = array_values($outcome['prices']);
                    sort($list);
                    $v['outcome']['all'] = $list;
                }
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $n = count($ctx->memberIds());
        $won = isset($outcome['winners']) ? in_array($pid, $outcome['winners'], true) : null;
        return [
            'n_firms' => $n,
            'price' => $outcome['prices'][$pid] ?? null,
            'market_price' => $outcome['market_price'] ?? null,
            'won' => $won === null ? null : (int) $won,
            'share' => $won === null ? null : ($won ? round(1 / count($outcome['winners']), 4) : 0),
            'nash_price' => self::nash($ctx->params),
            'monopoly_price' => (int) $ctx->params['p_max'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new BertrandBot($profileKey === 'default' ? 'nash' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['price'] !== null));
        $markets = [];
        foreach ($rows as $r) {
            $markets[$r['session'] . ':' . $r['round'] . ':' . $r['group']] = $r;
        }
        $nash = $rows[0]['nash_price'] ?? null;
        $mono = $rows[0]['monopoly_price'] ?? null;
        $evoP = self::byRound($rows, 'price');
        $evoM = self::byRound(array_values($markets), 'market_price');
        $byN = [];
        foreach ($markets as $r) {
            $byN[(int) $r['n_firms']][] = (float) $r['market_price'];
        }
        ksort($byN);
        $avgM = $markets ? round(array_sum(array_column($markets, 'market_price')) / count($markets), 2) : null;
        $charts = [
            ['title' => 'Precios por ronda', 'note' => 'Precio medio fijado, precio ganador medio y las referencias teóricas de Nash y de monopolio.', 'kind' => 'line', 'labels' => $evoP['labels'],
             'series' => [['label' => 'Precio fijado', 'data' => $evoP['data']], ['label' => 'Precio ganador', 'data' => $evoM['data']],
                          ['label' => 'Nash', 'data' => array_fill(0, count($evoP['labels']), $nash), 'dash' => true], ['label' => 'Monopolio', 'data' => array_fill(0, count($evoP['labels']), $mono), 'dash' => true]],
             'y' => ['title' => 'Precio', 'min' => 0]],
        ];
        if (count($byN) > 1) {
            $charts[] = ['title' => 'Precio ganador según el número de empresas', 'note' => 'Dufwenberg y Gneezy (2000) observaron precios cercanos al de Nash solo con tres o más competidores.', 'kind' => 'bar',
                'labels' => array_map(static fn ($n) => $n . ' empresas', array_keys($byN)), 'series' => [['label' => 'Precio ganador medio', 'data' => array_map(static fn ($v) => round(array_sum($v) / count($v), 2), array_values($byN))]], 'y' => ['title' => 'Precio', 'min' => 0]];
        }
        return [
            'kpis' => [
                self::kpi('Precio fijado medio', $rows ? round(array_sum(array_column($rows, 'price')) / count($rows), 2) : '—', 'todas las empresas'),
                self::kpi('Precio ganador medio', $avgM ?? '—', 'el menor de cada mercado'),
                self::kpi('Precio de Nash', $nash ?? '—', 'monopolio: ' . ($mono ?? '—')),
                self::kpi('Empates', ($x = self::pct(count(array_filter($rows, static fn ($r) => (float) $r['share'] > 0 && (float) $r['share'] < 1)), count($rows))) === null ? '—' : $x . ' %', 'decisiones con precio ganador compartido'),
            ],
            'charts' => $charts,
            'table' => [
                self::stat('Precio fijado', array_column($rows, 'price')),
                self::stat('Precio ganador (por mercado)', array_column($markets, 'market_price')),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }
}
