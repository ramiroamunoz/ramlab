<?php
declare(strict_types=1);

namespace RamLab\Games\DoubleAuction;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Doble subasta oral continua con valores inducidos (Smith, 1962).
 *
 * Reglas: cada comprador tiene unidades con valores decrecientes y cada vendedor unidades con
 * costos crecientes. Durante el período se publican ofertas de compra (deben superar la mejor
 * vigente) y de venta (deben ser menores que la mejor vigente). Aceptar la mejor oferta del otro
 * lado, o publicar una que la cruce, cierra una operación a ese precio. Tras cada operación se
 * borran las ofertas vigentes. Ganancia: comprador valor − precio; vendedor precio − costo.
 *
 * Cada decisión es una acción numerada (act1, act2…) para conservar el registro completo del
 * libro de órdenes con la restricción de unicidad del motor.
 */
final class DoubleAuctionGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['market_size'] === 1) {
            $e['market_size'] = 'Un mercado necesita al menos 2 personas (o 0 para toda la sala).';
        }
        if ($p['value_hi'] <= $p['value_lo']) {
            $e['value_hi'] = 'El valor máximo debe ser mayor que el mínimo.';
        }
        if ($p['cost_hi'] <= $p['cost_lo']) {
            $e['cost_hi'] = 'El costo máximo debe ser mayor que el mínimo.';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return (int) $params['market_size'];
    }

    public function roles(array $params): array
    {
        return ['buyer', 'seller'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'open', 'ends_in' => (int) $params['period_seconds'], 'bid' => null, 'ask' => null, 'trades' => [], 'traded' => [], 'seq' => 0, 'bot_next' => null];
    }

    /* ------------------------------------------------ Valores y equilibrio */

    public static function cap(array $p): int
    {
        return 2 * max((int) $p['value_hi'], (int) $p['cost_hi']);
    }

    /** Valores (comprador, decrecientes) o costos (vendedor, crecientes) por participante. */
    public static function schedules(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $out = [];
        foreach ($ctx->members as $pid => $role) {
            $prng = Prng::derive($ctx->seed, 'cda:g' . $ctx->groupKey . ':p' . $pid . ($p['redraw'] ? ':r' . $ctx->roundNo : ''));
            $u = [];
            for ($i = 0; $i < (int) $p['units']; $i++) {
                $u[] = $role === 'buyer' ? $prng->int((int) $p['value_lo'], (int) $p['value_hi']) : $prng->int((int) $p['cost_lo'], (int) $p['cost_hi']);
            }
            $role === 'buyer' ? rsort($u) : sort($u);
            $out[$pid] = $u;
        }
        return $out;
    }

    /** Equilibrio competitivo: cantidad, rango de precios y excedente máximo. */
    public static function equilibrium(array $members, array $sched): array
    {
        $d = [];
        $s = [];
        foreach ($sched as $pid => $u) {
            foreach ($u as $x) {
                if ($members[$pid] === 'buyer') {
                    $d[] = $x;
                } else {
                    $s[] = $x;
                }
            }
        }
        rsort($d);
        sort($s);
        $q = 0;
        $surplus = 0;
        while ($q < count($d) && $q < count($s) && $d[$q] >= $s[$q]) {
            $surplus += $d[$q] - $s[$q];
            $q++;
        }
        if ($q === 0) {
            $lo = $s[0] ?? 0;
            $hi = $d[0] ?? 0;
            return ['q' => 0, 'lo' => min($lo, $hi), 'hi' => max($lo, $hi), 'surplus' => 0, 'demand' => $d, 'supply' => $s];
        }
        $lo = max($s[$q - 1], $d[$q] ?? PHP_INT_MIN);
        $hi = min($d[$q - 1], $s[$q] ?? PHP_INT_MAX);
        return ['q' => $q, 'lo' => $lo, 'hi' => $hi, 'surplus' => $surplus, 'demand' => $d, 'supply' => $s];
    }

    /* ------------------------------------------------------ Estado */

    private static function ends(GroupContext $ctx): float
    {
        return (float) ($ctx->state['ends_at'] ?? ($ctx->now + 1));
    }

    private static function traded(GroupContext $ctx, int $pid): int
    {
        return (int) ($ctx->state['traded'][$pid] ?? $ctx->state['traded'][(string) $pid] ?? 0);
    }

    /** Valor o costo de la siguiente unidad, o null si ya no le quedan. */
    public static function nextUnit(GroupContext $ctx, int $pid, ?array $sched = null): ?int
    {
        $sched ??= self::schedules($ctx);
        return $sched[$pid][self::traded($ctx, $pid)] ?? null;
    }

    private static function acts(GroupContext $ctx, int $pid): int
    {
        return count($ctx->decisions[$pid] ?? []);
    }

    /** ¿Puede haber todavía alguna operación (quedan compradores y vendedores con unidades)? */
    private static function tradePossible(GroupContext $ctx): bool
    {
        $sched = self::schedules($ctx);
        $b = $s = false;
        foreach ($ctx->members as $pid => $role) {
            if (self::nextUnit($ctx, $pid, $sched) !== null) {
                $role === 'buyer' ? $b = true : $s = true;
            }
        }
        return $b && $s;
    }

    private static function botNext(GroupContext $ctx): float
    {
        return (float) ($ctx->state['bot_next'] ?? ((float) ($ctx->state['t0'] ?? $ctx->now) + (float) $ctx->params['bot_delay']));
    }

    /** Agentes con unidades disponibles. @return int[] */
    private static function activeBots(GroupContext $ctx): array
    {
        $sched = self::schedules($ctx);
        return array_values(array_filter($ctx->bots, static fn ($pid) => self::nextUnit($ctx, $pid, $sched) !== null));
    }

    /** Agente al que le toca intervenir (uno por vez, sorteado). */
    private static function botTurn(GroupContext $ctx): ?int
    {
        $bots = self::activeBots($ctx);
        if ($bots === [] || $ctx->now < self::botNext($ctx)) {
            return null;
        }
        return $ctx->prng('botpick:' . (int) $ctx->state['seq'])->shuffle($bots)[0];
    }

    private function open(GroupContext $ctx): bool
    {
        return $ctx->now < self::ends($ctx) && self::tradePossible($ctx);
    }

    /* ----------------------------------------------------- Contrato */

    public function pendingActions(GroupContext $ctx): array
    {
        if (!$this->open($ctx)) {
            return [];
        }
        $sched = self::schedules($ctx);
        $out = [];
        foreach ($ctx->humans() as $pid) {
            if (self::nextUnit($ctx, $pid, $sched) !== null) {
                $out[] = [$pid, 'act' . (self::acts($ctx, $pid) + 1)];
            }
        }
        if (($bot = self::botTurn($ctx)) !== null) {
            $out[] = [$bot, 'act' . (self::acts($ctx, $bot) + 1)];
        }
        return $out;
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if (!$this->open($ctx)) {
            return [null, 'El período de comercio terminó.'];
        }
        $role = $ctx->members[$pid];
        $unit = self::nextUnit($ctx, $pid);
        if ($unit === null) {
            return [null, 'Ya intercambió todas sus unidades.'];
        }
        $op = (string) ($payload['op'] ?? '');
        $p = $ctx->params;
        $bid = $ctx->state['bid'];
        $ask = $ctx->state['ask'];
        $base = ['op' => $op, 't' => round($ctx->now, 3), 'unit_value' => $unit];
        if ($op === 'pass' && $ctx->isBot($pid)) {
            return [$base, null];
        }
        if ($op === 'accept') {
            $q = $role === 'buyer' ? $ask : $bid;
            if ($q === null) {
                return [null, $role === 'buyer' ? 'No hay ninguna oferta de venta vigente.' : 'No hay ninguna oferta de compra vigente.'];
            }
            if ($p['no_loss'] && ($role === 'buyer' ? $q['price'] > $unit : $q['price'] < $unit)) {
                return [null, 'Esa operación le daría pérdida en esta unidad.'];
            }
            return [$base + ['price' => (int) $q['price']], null];
        }
        $want = $role === 'buyer' ? 'bid' : 'ask';
        $price = filter_var($payload['price'] ?? null, FILTER_VALIDATE_INT);
        $cap = self::cap($p);
        if ($op !== $want || $price === false || $price < 1 || $price > $cap) {
            return [null, "Escriba un precio entero entre 1 y $cap."];
        }
        if ($p['no_loss'] && ($role === 'buyer' ? $price > $unit : $price < $unit)) {
            return [null, $role === 'buyer' ? "No puede ofrecer más que el valor de su unidad ($unit)." : "No puede pedir menos que el costo de su unidad ($unit)."];
        }
        if ($role === 'buyer' && $bid !== null && $price <= $bid['price']) {
            return [null, 'Su oferta debe superar la mejor oferta de compra vigente (' . $bid['price'] . ').'];
        }
        if ($role === 'seller' && $ask !== null && $price >= $ask['price']) {
            return [null, 'Su oferta debe ser menor que la mejor oferta de venta vigente (' . $ask['price'] . ').'];
        }
        return [$base + ['price' => $price], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $s = $ctx->state;
        $s['seq'] = (int) $s['seq'] + 1;
        if ($ctx->isBot($pid)) {
            $d = (float) $ctx->params['bot_delay'];
            $s['bot_next'] = round($ctx->now + $d * (0.6 + 0.8 * $ctx->prng('botdelay:' . $s['seq'])->float()), 3);
        }
        $role = $ctx->members[$pid];
        $op = $payload['op'];
        if ($op === 'pass') {
            return $s;
        }
        $other = $role === 'buyer' ? $s['ask'] : $s['bid'];
        $crosses = $op === 'accept'
            || ($other !== null && ($role === 'buyer' ? $payload['price'] >= $other['price'] : $payload['price'] <= $other['price']));
        if ($crosses && $other !== null) {
            $price = (int) $other['price'];
            $buyer = $role === 'buyer' ? $pid : (int) $other['pid'];
            $seller = $role === 'seller' ? $pid : (int) $other['pid'];
            $sched = self::schedules($ctx);
            $s['trades'][] = [
                'n' => count($s['trades']) + 1, 'price' => $price, 't' => round($ctx->now, 3),
                'buyer' => $buyer, 'seller' => $seller,
                'value' => self::nextUnit($ctx, $buyer, $sched), 'cost' => self::nextUnit($ctx, $seller, $sched),
            ];
            $s['traded'][$buyer] = self::traded($ctx, $buyer) + 1;
            $s['traded'][$seller] = self::traded($ctx, $seller) + 1;
            $s['bid'] = null;
            $s['ask'] = null;
            return $s;
        }
        $s[$role === 'buyer' ? 'bid' : 'ask'] = ['pid' => $pid, 'price' => (int) $payload['price'], 't' => round($ctx->now, 3)];
        return $s;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return !$this->open($ctx);
    }

    public function wakeAt(GroupContext $ctx): ?float
    {
        if (!$this->open($ctx)) {
            return null;
        }
        $t = self::ends($ctx);
        if (self::activeBots($ctx) !== []) {
            $t = min($t, self::botNext($ctx));
        }
        return round($t, 3);
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return ['op' => 'pass'];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $sched = self::schedules($ctx);
        $eq = self::equilibrium($ctx->members, $sched);
        $pay = array_fill_keys($ctx->memberIds(), 0);
        $surplus = 0;
        foreach ($ctx->state['trades'] as $t) {
            $pay[$t['buyer']] += $t['value'] - $t['price'];
            $pay[$t['seller']] += $t['price'] - $t['cost'];
            $surplus += $t['value'] - $t['cost'];
        }
        $prices = array_column($ctx->state['trades'], 'price');
        $mid = ($eq['lo'] + $eq['hi']) / 2;
        $alpha = $prices && $mid > 0
            ? round(100 * sqrt(array_sum(array_map(static fn ($x) => ($x - $mid) ** 2, $prices)) / count($prices)) / $mid, 2)
            : null;
        return ['payoffs' => $pay, 'outcome' => [
            'trades' => $ctx->state['trades'], 'schedules' => $sched, 'eq' => ['q' => $eq['q'], 'lo' => $eq['lo'], 'hi' => $eq['hi'], 'surplus' => $eq['surplus']],
            'surplus' => $surplus, 'efficiency' => $eq['surplus'] > 0 ? round(100 * $surplus / $eq['surplus'], 2) : null,
            'alpha' => $alpha, 'rule' => 'double_auction',
        ]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $sched = self::schedules($ctx);
        $trades = $outcome['trades'] ?? $ctx->state['trades'];
        $mine = [];
        foreach ($trades as $t) {
            if ($t[$role] === $pid) {
                $mine[] = $t['price'];
            }
        }
        $q = static fn ($x) => $x === null ? null : ['price' => (int) $x['price'], 'mine' => (int) $x['pid'] === $pid];
        $nb = count(array_filter($ctx->members, static fn ($r) => $r === 'buyer'));
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'role' => $role, 'role_label' => $role === 'buyer' ? 'Comprador' : 'Vendedor',
            'units' => $sched[$pid], 'traded' => count($mine), 'my_prices' => $mine,
            'bid' => $outcome === null ? $q($ctx->state['bid']) : null, 'ask' => $outcome === null ? $q($ctx->state['ask']) : null,
            'tape' => array_slice(array_column($trades, 'price'), -24), 'n_trades' => count($trades),
            'buyers' => $nb, 'sellers' => count($ctx->members) - $nb,
            'cap' => self::cap($p), 'no_loss' => (bool) $p['no_loss'], 'unit' => $p['unit'],
        ];
        if ($outcome !== null) {
            $profit = 0;
            foreach ($mine as $i => $price) {
                $profit += $role === 'buyer' ? $sched[$pid][$i] - $price : $price - $sched[$pid][$i];
            }
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : [
                'profit' => $profit, 'n_trades' => count($trades),
                'mean_price' => $trades ? round(array_sum(array_column($trades, 'price')) / count($trades), 1) : null,
                'eq_lo' => $outcome['eq']['lo'], 'eq_hi' => $outcome['eq']['hi'], 'eq_q' => $outcome['eq']['q'], 'efficiency' => $outcome['efficiency'],
            ];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['price']) ? (float) $payload['price'] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $role = $ctx->members[$pid];
        $sched = $outcome['schedules'][$pid] ?? $outcome['schedules'][(string) $pid] ?? self::schedules($ctx)[$pid];
        $trades = $outcome['trades'] ?? [];
        $mine = array_column(array_filter($trades, static fn ($t) => (int) $t[$role] === $pid), 'price');
        $prices = array_column($trades, 'price');
        $orders = count(array_filter($ctx->decisions[$pid] ?? [], static fn ($d) => ($d['op'] ?? '') !== 'pass'));
        return [
            'units' => count($sched),
            'unit_values' => implode(';', $sched),
            'units_traded' => count($mine),
            'my_mean_price' => $mine ? round(array_sum($mine) / count($mine), 2) : null,
            'n_orders' => $orders,
            'market_trades' => count($trades),
            'market_mean_price' => $prices ? round(array_sum($prices) / count($prices), 2) : null,
            'market_prices' => implode(';', $prices),
            'eq_price_low' => $outcome['eq']['lo'] ?? null,
            'eq_price_high' => $outcome['eq']['hi'] ?? null,
            'eq_quantity' => $outcome['eq']['q'] ?? null,
            'efficiency' => $outcome['efficiency'] ?? null,
            'smith_alpha' => $outcome['alpha'] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new DoubleAuctionBot($profileKey === 'default' ? 'zic' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['market_trades'] !== null));
        // Una fila por mercado y período.
        $markets = [];
        foreach ($rows as $r) {
            $markets[$r['session'] . ':' . $r['group'] . ':' . $r['round']] = $r;
        }
        ksort($markets);
        $m = array_values($markets);
        $eff = array_filter(array_column($m, 'efficiency'), static fn ($x) => $x !== null);
        $alpha = array_filter(array_column($m, 'smith_alpha'), static fn ($x) => $x !== null);
        $trades = array_sum(array_column($m, 'market_trades'));
        $q = array_sum(array_column($m, 'eq_quantity'));
        $mp = array_filter(array_column($m, 'market_mean_price'), static fn ($x) => $x !== null);
        $first = $m[0] ?? null;
        $charts = [];
        if ($first) {
            // Oferta y demanda del primer mercado registrado.
            $ofMarket = array_values(array_filter($rows, static fn ($r) => $r['session'] === $first['session'] && $r['group'] === $first['group'] && $r['round'] === $first['round']));
            $d = [];
            $s = [];
            foreach ($ofMarket as $r) {
                foreach (array_filter(explode(';', (string) $r['unit_values']), 'strlen') as $x) {
                    $r['role'] === 'buyer' ? $d[] = (int) $x : $s[] = (int) $x;
                }
            }
            rsort($d);
            sort($s);
            $n = max(count($d), count($s));
            $toPts = static function (array $v): array {
                $pts = [];
                foreach ($v as $i => $y) {
                    $pts[] = ['x' => $i, 'y' => $y];
                    $pts[] = ['x' => $i + 1, 'y' => $y];
                }
                return $pts;
            };
            $charts[] = ['title' => 'Oferta y demanda inducidas', 'note' => 'Valores de los compradores (demanda) y costos de los vendedores (oferta) del primer mercado. Su cruce determina la cantidad y el rango de precios de equilibrio competitivo.',
                'kind' => 'scatter', 'x' => ['title' => 'Unidades', 'min' => 0, 'max' => $n], 'y' => ['title' => 'Precio'],
                'series' => [['label' => 'Demanda', 'data' => $toPts($d), 'line' => true], ['label' => 'Oferta', 'data' => $toPts($s), 'line' => true]]];
            // Secuencia de precios de los períodos del primer mercado.
            $path = [];
            $lo = [];
            $hi = [];
            $labels = [];
            foreach ($m as $r) {
                if ($r['session'] !== $first['session'] || $r['group'] !== $first['group']) {
                    continue;
                }
                foreach (array_filter(explode(';', (string) $r['market_prices']), 'strlen') as $i => $x) {
                    $labels[] = 'P' . $r['round'] . '·' . ($i + 1);
                    $path[] = (int) $x;
                    $lo[] = $r['eq_price_low'];
                    $hi[] = $r['eq_price_high'];
                }
            }
            $charts[] = ['title' => 'Precios de las operaciones', 'note' => 'Cada punto es una operación, en orden, período por período (P1·1 es la primera operación del período 1). Las líneas marcan el rango de equilibrio competitivo.',
                'kind' => 'line', 'labels' => $labels, 'series' => [
                    ['label' => 'Precio', 'data' => $path],
                    ['label' => 'Equilibrio: mínimo', 'data' => $lo, 'dash' => true, 'stepped' => true],
                    ['label' => 'Equilibrio: máximo', 'data' => $hi, 'dash' => true, 'stepped' => true],
                ], 'y' => ['title' => 'Precio']];
        }
        $evoE = self::byRound($m, 'efficiency');
        $charts[] = ['title' => 'Eficiencia por período', 'note' => 'Excedente obtenido como porcentaje del excedente máximo posible.', 'kind' => 'line', 'labels' => $evoE['labels'],
            'series' => [['label' => 'Eficiencia (%)', 'data' => $evoE['data']]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]];
        return [
            'kpis' => [
                self::kpi('Eficiencia', $eff ? round(array_sum($eff) / count($eff), 1) . ' %' : '—', 'del excedente máximo'),
                self::kpi('Precio medio', $mp ? round(array_sum($mp) / count($mp), 1) : '—', $first ? 'equilibrio: ' . $first['eq_price_low'] . '–' . $first['eq_price_high'] : ''),
                self::kpi('Operaciones', $trades, 'cantidad de equilibrio: ' . $q),
                self::kpi('Alfa de Smith', $alpha ? round(array_sum($alpha) / count($alpha), 1) . ' %' : '—', 'dispersión respecto del equilibrio'),
            ],
            'charts' => $charts,
            'table' => [
                self::stat('Precio medio por período', $mp),
                self::stat('Eficiencia por período (%)', $eff),
                self::stat('Unidades intercambiadas por persona', array_column($rows, 'units_traded')),
                self::stat('Ofertas por persona', array_column($rows, 'n_orders')),
                self::stat('Ganancia', array_column($rows, 'payoff')),
            ],
        ];
    }
}
