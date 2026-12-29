<?php
declare(strict_types=1);

namespace RamLab\Games\PostedOffer;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Mercado de precios publicados (Plott y Smith, 1978; Ketcham, Smith y Williams, 1984) con
 * compradores simulados que revelan toda su demanda. Cada vendedor publica un precio y un máximo
 * de unidades; los compradores, de mayor a menor valor, compran al precio publicado más bajo
 * disponible si su valor lo cubre. Cada vendedor vende primero sus unidades más baratas.
 * Costos: vendedor i, unidad k → c0 + cspread·i + cstep·(k − 1). Demanda: valores equiespaciados
 * de vmax a vmin.
 */
final class PostedOfferGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['vmin'] > $p['vmax']) {
            $e['vmin'] = 'El valor mínimo no puede superar al máximo.';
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
        return ['seller'];
    }

    /** Costos del vendedor en la posición $i (0 = A). */
    public static function costs(array $p, int $i): array
    {
        return array_map(static fn ($k) => (int) $p['c0'] + (int) $p['cspread'] * $i + (int) $p['cstep'] * $k, range(0, (int) $p['units'] - 1));
    }

    /** Valores de las unidades demandadas, de mayor a menor. */
    public static function values(array $p, int $sellers): array
    {
        $m = (int) $p['buyer_units'] ?: 4 * $sellers;
        if ($m === 1) {
            return [(int) $p['vmax']];
        }
        $step = ((int) $p['vmax'] - (int) $p['vmin']) / ($m - 1);
        return array_map(static fn ($j) => (int) round($p['vmax'] - $step * $j), range(0, $m - 1));
    }

    /**
     * Equilibrio competitivo: cantidad, rango de precios y excedente máximo.
     * @return array{q: int, low: float, high: float, surplus: float}
     */
    public static function equilibrium(array $p, int $sellers): array
    {
        $supply = [];
        for ($i = 0; $i < $sellers; $i++) {
            array_push($supply, ...self::costs($p, $i));
        }
        sort($supply);
        $demand = self::values($p, $sellers);
        $q = 0;
        $surplus = 0.0;
        while ($q < count($supply) && $q < count($demand) && $demand[$q] >= $supply[$q]) {
            $surplus += $demand[$q] - $supply[$q];
            $q++;
        }
        // Precio que vacía el mercado: por encima del último costo que entra y del primer valor que queda fuera;
        // por debajo del último valor que entra y del primer costo que queda fuera.
        $low = max($q > 0 ? $supply[$q - 1] : 0, $demand[$q] ?? 0);
        $high = min($q > 0 ? $demand[$q - 1] : PHP_INT_MAX, $supply[$q] ?? PHP_INT_MAX);
        return ['q' => $q, 'low' => (float) $low, 'high' => (float) max($low, $high), 'surplus' => $surplus];
    }

    /**
     * Asigna la demanda simulada. $offers: pid => [price, qty, costs[], order].
     * @return array{sold: array<int,int>, trades: list<array{pid:int,price:float,value:int,cost:int}>}
     */
    public static function clear(array $p, array $offers, int $sellers, array $tieOrder): array
    {
        $book = [];
        foreach ($offers as $pid => $o) {
            $book[] = ['pid' => $pid, 'price' => (float) $o['price'], 'left' => (int) $o['qty'], 'tie' => array_search($pid, $tieOrder, true)];
        }
        usort($book, static fn ($a, $b) => [$a['price'], $a['tie']] <=> [$b['price'], $b['tie']]);
        $sold = array_fill_keys(array_keys($offers), 0);
        $trades = [];
        foreach (self::values($p, $sellers) as $v) {
            foreach ($book as &$b) {
                if ($b['left'] > 0 && $b['price'] <= $v) {
                    $c = $offers[$b['pid']]['costs'][$sold[$b['pid']]];
                    $trades[] = ['pid' => $b['pid'], 'price' => $b['price'], 'value' => $v, 'cost' => $c];
                    $sold[$b['pid']]++;
                    $b['left']--;
                    break;
                }
            }
            unset($b);
        }
        return ['sold' => $sold, 'trades' => $trades];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'post'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'post' ? $this->allMust($ctx, 'post') : [];
    }

    private function index(GroupContext $ctx, int $pid): int
    {
        return (int) array_search($pid, $ctx->memberIds(), true);
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        $pr = $payload['price'] ?? null;
        $q = $payload['qty'] ?? null;
        if (!is_numeric($pr) || (int) $pr < 0 || (int) $pr > (int) $p['pmax']) {
            return [null, 'Publique un precio entre 0 y ' . $p['pmax'] . '.'];
        }
        if (!is_numeric($q) || (int) $q < 0 || (int) $q > (int) $p['units']) {
            return [null, 'Ofrezca entre 0 y ' . $p['units'] . ' unidades.'];
        }
        return [['price' => (int) $pr, 'qty' => (int) $q], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->pendingActions($ctx) === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $ids = $ctx->memberIds();
        $n = count($ids);
        $offers = [];
        foreach ($ids as $i => $pid) {
            $d = $ctx->decision($pid, 'post');
            $offers[$pid] = ['price' => (int) $d['price'], 'qty' => (int) $d['qty'], 'costs' => self::costs($p, $i)];
        }
        $tie = $ctx->prng('ties')->shuffle($ids);
        $m = self::clear($p, $offers, $n, $tie);
        $pay = array_fill_keys($ids, 0.0);
        $surplus = 0.0;
        foreach ($m['trades'] as $t) {
            $pay[$t['pid']] += $t['price'] - $t['cost'];
            $surplus += $t['value'] - $t['cost'];
        }
        $ce = self::equilibrium($p, $n);
        $prices = array_column($m['trades'], 'price');
        return ['payoffs' => $pay, 'outcome' => [
            'posted' => array_map(static fn ($o) => ['price' => $o['price'], 'qty' => $o['qty']], $offers),
            'sold' => $m['sold'], 'units' => count($m['trades']),
            'mean_price' => $prices ? round(array_sum($prices) / count($prices), 4) : null,
            'efficiency' => $ce['surplus'] > 0 ? round(100 * $surplus / $ce['surplus'], 2) : null,
            'ce' => $ce, 'rule' => 'posted_offer',
        ]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $i = $this->index($ctx, $pid);
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'me' => $ctx->letter($pid), 'n' => $n,
            'costs' => self::costs($p, $i), 'values' => self::values($p, $n), 'pmax' => (int) $p['pmax'], 'unit' => $p['unit'],
        ];
        if (($last = $ctx->lastOf($pid)) && isset($last['outcome']['posted'])) {
            $v['last'] = ['mine' => $last['outcome']['posted'][$pid] ?? null, 'sold' => $last['outcome']['sold'][$pid] ?? 0, 'mean_price' => $last['outcome']['mean_price']];
            if ($p['show_prices']) {
                $v['last']['prices'] = array_values(array_map(static fn ($o) => $o['price'], array_diff_key($last['outcome']['posted'], [$pid => 1])));
            }
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $mine = $outcome['posted'][$pid];
                $sold = (int) $outcome['sold'][$pid];
                $profit = 0;
                foreach (array_slice(self::costs($p, $i), 0, $sold) as $c) {
                    $profit += $mine['price'] - $c;
                }
                $o = ['price' => $mine['price'], 'qty' => $mine['qty'], 'sold' => $sold, 'my_payoff' => (float) $profit, 'units' => $outcome['units'], 'mean_price' => $outcome['mean_price']];
                if ($p['show_prices']) {
                    $o['firms'] = [];
                    foreach ($outcome['posted'] as $q => $x) {
                        $o['firms'][] = ['letter' => $ctx->letter((int) $q), 'price' => $x['price'], 'sold' => (int) $outcome['sold'][$q], 'me' => (int) $q === $pid];
                    }
                }
                $v['outcome'] = $o;
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $ce = self::equilibrium($ctx->params, count($ctx->memberIds()));
        $mine = $outcome['posted'][$pid] ?? null;
        return [
            'price' => $mine['price'] ?? null,
            'qty_offered' => $mine['qty'] ?? null,
            'units_sold' => isset($outcome['sold']) ? (int) $outcome['sold'][$pid] : null,
            'ce_price_low' => $ce['low'],
            'ce_price_high' => $ce['high'],
            'price_dev_ce' => $mine ? round($mine['price'] - ($ce['low'] + $ce['high']) / 2, 4) : null,
            'market_mean_price' => $outcome['mean_price'] ?? null,
            'market_units' => $outcome['units'] ?? null,
            'efficiency_pct' => $outcome['efficiency'] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new PostedOfferBot($profileKey === 'default' ? 'competitive' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['price'] !== null));
        $n = count($rows);
        $pr = self::byRound($rows, 'price');
        $mp = self::byRound($rows, 'market_mean_price');
        $ef = self::byRound($rows, 'efficiency_pct');
        $lo = $n ? (float) $rows[0]['ce_price_low'] : null;
        $hi = $n ? (float) $rows[0]['ce_price_high'] : null;
        $len = count($pr['labels']);
        return [
            'kpis' => [
                self::kpi('Precio publicado medio', $n ? round(array_sum(array_column($rows, 'price')) / $n, 2) : '—', 'equilibrio competitivo: ' . ($lo === null ? '—' : ($lo == $hi ? $lo : "$lo a $hi"))),
                self::kpi('Desvío respecto del equilibrio', $n ? round(array_sum(array_column($rows, 'price_dev_ce')) / $n, 2) : '—', 'positivo = por encima'),
                self::kpi('Eficiencia media', $n && $rows[0]['efficiency_pct'] !== null ? round(array_sum(array_column($rows, 'efficiency_pct')) / $n, 1) . ' %' : '—', 'excedente logrado sobre el máximo'),
            ],
            'charts' => [
                ['title' => 'Precios por ronda', 'note' => 'Líneas punteadas: rango del precio de equilibrio competitivo.', 'kind' => 'line', 'labels' => $pr['labels'],
                    'series' => [['label' => 'Precio publicado medio', 'data' => $pr['data']], ['label' => 'Precio medio de venta', 'data' => $mp['data']], ['label' => 'Equilibrio (mín.)', 'data' => array_fill(0, $len, $lo), 'dash' => true], ['label' => 'Equilibrio (máx.)', 'data' => array_fill(0, $len, $hi), 'dash' => true]],
                    'y' => ['title' => 'Precio']],
                ['title' => 'Eficiencia por ronda', 'kind' => 'line', 'labels' => $ef['labels'], 'series' => [['label' => 'Eficiencia (%)', 'data' => $ef['data']]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']],
            ],
            'table' => [self::stat('Precio publicado', array_column($rows, 'price')), self::stat('Unidades vendidas', array_column($rows, 'units_sold')), self::stat('Ganancia por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
