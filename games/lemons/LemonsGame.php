<?php
declare(strict_types=1);

namespace RamLab\Games\Lemons;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Mercado de limones en la versión de aula de Holt y Sherman (1999), con valores ×10:
 * calidades 1, 2 y 3; costo de la primera unidad 14, 46 y 110 (cada unidad adicional cuesta 10 más);
 * valor para el comprador 40, 88 y 136. La calidad media es la eficiente (excedente 42 en la primera
 * unidad). Cada vendedor elige una calidad y un precio; los compradores, en orden aleatorio,
 * eligen una oferta o no compran. Con calidad oculta el mercado tiende a la calidad baja (Akerlof, 1970).
 */
final class LemonsGame extends BaseGame
{
    public const COST = [1 => 14, 2 => 46, 3 => 110];
    public const VALUE = [1 => 40, 2 => 88, 3 => 136];
    public const STEP = 10;

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return (int) $params['sellers'] + (int) $params['buyers'];
    }

    public function roles(array $params): array
    {
        return array_merge(array_fill(0, (int) $params['sellers'], 'seller'), array_fill(0, (int) $params['buyers'], 'buyer'));
    }

    /** Costo de la unidad número $k (1, 2, …) de calidad $g. */
    public static function unitCost(int $g, int $k): int
    {
        return self::COST[$g] + self::STEP * ($k - 1);
    }

    /** ¿Ve el comprador la calidad de esta oferta? */
    public static function visible(array $p, array $offer): bool
    {
        return $p['info'] === 'full' || ($p['info'] === 'certify' && !empty($offer['certify']));
    }

    /** Excedente máximo: las mejores unidades posibles de calidad media para los compradores disponibles. */
    public static function maxSurplus(array $p, int $sellers, int $buyers): float
    {
        $units = [];
        for ($s = 0; $s < $sellers; $s++) {
            for ($k = 1; $k <= (int) $p['max_units']; $k++) {
                $best = 0;
                foreach (self::COST as $g => $c) {
                    $best = max($best, self::VALUE[$g] - self::unitCost($g, $k));
                }
                $units[] = $best;
            }
        }
        rsort($units);
        return (float) array_sum(array_slice($units, 0, $buyers));
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'offer', 'order' => [], 'turn' => 0, 'sold' => []];
    }

    private function sellers(GroupContext $ctx): array
    {
        return array_values(array_filter($ctx->memberIds(), static fn ($x) => $ctx->members[$x] === 'seller'));
    }

    private function buyers(GroupContext $ctx): array
    {
        return array_values(array_filter($ctx->memberIds(), static fn ($x) => $ctx->members[$x] === 'buyer'));
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $st = $ctx->state;
        if ($st['stage'] === 'offer') {
            return array_values(array_filter($this->allMust($ctx, 'offer'), fn ($x) => $ctx->members[$x[0]] === 'seller'));
        }
        if ($st['stage'] === 'shop' && isset($st['order'][$st['turn']])) {
            return [[(int) $st['order'][$st['turn']], 'buy']];
        }
        return [];
    }

    /** Ofertas vigentes: pid => [grade, price, certify, left]. */
    public function offers(GroupContext $ctx): array
    {
        $out = [];
        foreach ($this->sellers($ctx) as $s) {
            $d = $ctx->decision($s, 'offer');
            if ($d === null) {
                continue;
            }
            $sold = (int) ($ctx->state['sold'][$s] ?? 0);
            $out[$s] = ['grade' => (int) $d['grade'], 'price' => (int) $d['price'], 'certify' => (bool) ($d['certify'] ?? false), 'left' => (int) $ctx->params['max_units'] - $sold];
        }
        return $out;
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        if ($type === 'offer') {
            $g = (int) ($payload['grade'] ?? 0);
            $pr = $payload['price'] ?? null;
            if (!isset(self::COST[$g])) {
                return [null, 'Elija una calidad.'];
            }
            if (!is_numeric($pr) || (int) $pr < 0 || (int) $pr > (int) $p['pmax']) {
                return [null, 'Elija un precio entre 0 y ' . $p['pmax'] . '.'];
            }
            return [['grade' => $g, 'price' => (int) $pr, 'certify' => $p['info'] === 'certify' && !empty($payload['certify'])], null];
        }
        $s = (int) ($payload['seller'] ?? 0);
        if ($s === 0) {
            return [['seller' => 0], null];
        }
        $offers = $this->offers($ctx);
        if (!isset($offers[$s]) || $offers[$s]['left'] < 1) {
            return [null, 'Esa oferta ya no está disponible.'];
        }
        return [['seller' => $s], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $st = $ctx->state;
        if ($type === 'offer') {
            if ($this->pendingActions($ctx) === []) {
                $st['stage'] = 'shop';
                $st['order'] = $ctx->prng('order')->shuffle($this->buyers($ctx));
                $st['turn'] = 0;
            }
            return $st;
        }
        if ((int) $payload['seller'] > 0) {
            $st['sold'][$payload['seller']] = (int) ($st['sold'][$payload['seller']] ?? 0) + 1;
        }
        $st['turn']++;
        $offers = $this->offers($ctx->withState($st));
        $avail = array_filter($offers, static fn ($o) => $o['left'] > 0);
        if ($st['turn'] >= count($st['order']) || $avail === []) {
            $st['stage'] = 'done';
        }
        return $st;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $offers = [];
        foreach ($this->sellers($ctx) as $s) {
            $d = $ctx->decision($s, 'offer');
            $offers[$s] = ['grade' => (int) $d['grade'], 'price' => (int) $d['price'], 'certify' => (bool) $d['certify']];
        }
        $pay = [];
        $trades = [];
        $count = [];
        $surplus = 0.0;
        $certCost = $ctx->params['info'] === 'certify' ? (int) $ctx->params['cert_cost'] : 0;
        foreach ($offers as $s => $o) {
            $pay[$s] = $o['certify'] ? -$certCost : 0;
            $count[$s] = 0;
        }
        foreach ($ctx->state['order'] as $i => $b) {
            $d = $ctx->decision((int) $b, 'buy');
            $s = (int) ($d['seller'] ?? 0);
            if ($s === 0 || !isset($offers[$s])) {
                $pay[$b] = 0;
                $trades[$b] = null;
                continue;
            }
            $o = $offers[$s];
            $count[$s]++;
            $c = self::unitCost($o['grade'], $count[$s]);
            $pay[$s] += $o['price'] - $c;
            $pay[$b] = self::VALUE[$o['grade']] - $o['price'];
            $trades[$b] = ['seller' => $s, 'grade' => $o['grade'], 'price' => $o['price'], 'turn' => $i + 1];
            $surplus += self::VALUE[$o['grade']] - $c;
        }
        foreach ($this->buyers($ctx) as $b) {
            $pay[$b] ??= 0;
            $trades[$b] ??= null;
        }
        $max = self::maxSurplus($ctx->params, count($offers), count($this->buyers($ctx)));
        return ['payoffs' => $pay, 'outcome' => [
            'offers' => $offers, 'trades' => $trades, 'sold' => $count, 'order' => $ctx->state['order'],
            'efficiency' => $max > 0 ? round(100 * $surplus / $max, 2) : null, 'surplus' => $surplus,
            'mean_grade' => $offers ? round(array_sum(array_column($offers, 'grade')) / count($offers), 4) : null,
            'rule' => 'lemons_' . $ctx->params['info'],
        ]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'role' => $role,
            'role_label' => $role === 'seller' ? 'Vendedor ' . $ctx->letter($pid) : 'Comprador ' . $ctx->letter($pid),
            'info' => $p['info'], 'cert_cost' => (int) ($p['cert_cost'] ?? 0), 'pmax' => (int) $p['pmax'], 'max_units' => (int) $p['max_units'],
            'unit' => $p['unit'], 'cost' => self::COST, 'value' => self::VALUE, 'step' => self::STEP,
        ];
        if ($ctx->state['stage'] === 'shop') {
            $pos = array_search($pid, array_map('intval', $ctx->state['order']), true);
            $v['my_turn'] = $pos === false ? null : $pos + 1;
            $v['turn'] = $ctx->state['turn'] + 1;
            $v['n_buyers'] = count($ctx->state['order']);
            if ($role === 'buyer') {
                $v['offers'] = [];
                foreach ($this->offers($ctx) as $s => $o) {
                    $vis = self::visible($p, $o);
                    $v['offers'][] = ['seller' => $s, 'letter' => $ctx->letter($s), 'price' => $o['price'], 'left' => $o['left'], 'grade' => $vis ? $o['grade'] : null, 'certified' => $o['certify']];
                }
            }
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $o = ['my_payoff' => $this->payoffOf($ctx, $outcome, $pid), 'efficiency' => $outcome['efficiency'], 'mean_grade' => $outcome['mean_grade']];
                if ($role === 'seller') {
                    $of = $outcome['offers'][$pid];
                    $o += ['grade' => $of['grade'], 'price' => $of['price'], 'certified' => $of['certify'], 'sold' => (int) ($outcome['sold'][$pid] ?? 0)];
                } else {
                    $t = $outcome['trades'][$pid] ?? null;
                    $o['bought'] = $t !== null;
                    if ($t) {
                        $vis = $p['reveal_after'] || self::visible($p, $outcome['offers'][$t['seller']]);
                        $o += ['price' => $t['price'], 'grade' => $vis ? $t['grade'] : null, 'from' => $ctx->letter((int) $t['seller'])];
                    }
                }
                $v['outcome'] = $o;
            }
        }
        return $v;
    }

    private function payoffOf(GroupContext $ctx, array $outcome, int $pid): float
    {
        $certCost = $ctx->params['info'] === 'certify' ? (int) $ctx->params['cert_cost'] : 0;
        if ($ctx->members[$pid] === 'seller') {
            $o = $outcome['offers'][$pid];
            $n = (int) ($outcome['sold'][$pid] ?? 0);
            $x = $o['certify'] ? -$certCost : 0;
            for ($k = 1; $k <= $n; $k++) {
                $x += $o['price'] - self::unitCost($o['grade'], $k);
            }
            return (float) $x;
        }
        $t = $outcome['trades'][$pid] ?? null;
        return $t ? (float) (self::VALUE[$t['grade']] - $t['price']) : 0.0;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $seller = $ctx->members[$pid] === 'seller';
        $t = $outcome['trades'][$pid] ?? null;
        $of = $outcome['offers'][$pid] ?? null;
        $order = array_map('intval', $outcome['order'] ?? []);
        $pos = array_search($pid, $order, true);
        return [
            'is_seller' => (int) $seller,
            'grade' => $seller ? ($of['grade'] ?? null) : ($t['grade'] ?? null),
            'price' => $seller ? ($of['price'] ?? null) : ($t['price'] ?? null),
            'certified' => $seller && $of ? (int) $of['certify'] : null,
            'units_sold' => $seller && $outcome ? (int) ($outcome['sold'][$pid] ?? 0) : null,
            'bought' => !$seller && $outcome ? (int) ($t !== null) : null,
            'buy_order' => !$seller && $pos !== false ? $pos + 1 : null,
            'info_hidden' => (int) ($ctx->params['info'] !== 'full'),
            'mean_grade_offered' => $outcome['mean_grade'] ?? null,
            'efficiency_pct' => $outcome['efficiency'] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new LemonsBot($profileKey === 'default' ? 'rational' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $sell = array_values(array_filter($rows, static fn ($r) => (int) $r['is_seller'] === 1 && $r['grade'] !== null));
        $buy = array_values(array_filter($rows, static fn ($r) => (int) $r['is_seller'] === 0 && $r['bought'] !== null));
        $grade = self::byRound($sell, 'grade');
        $eff = self::byRound($rows, 'efficiency_pct');
        $price = self::byRound($sell, 'price');
        $freq = self::freq($sell, 'grade', [1, 2, 3]);
        return [
            'kpis' => [
                self::kpi('Calidad media ofrecida', $sell ? round(array_sum(array_column($sell, 'grade')) / count($sell), 2) : '—', '1 = baja · 2 = media · 3 = alta'),
                self::kpi('Compradores que compraron', $buy ? self::pct(array_sum(array_column($buy, 'bought')), count($buy)) : '—', 'por comprador y ronda'),
                self::kpi('Eficiencia media', $rows && $rows[0]['efficiency_pct'] !== null ? round(array_sum(array_column($rows, 'efficiency_pct')) / count($rows), 1) . ' %' : '—', 'excedente logrado sobre el máximo'),
            ],
            'charts' => [
                ['title' => 'Calidad media ofrecida por ronda', 'note' => 'Con calidad oculta, la teoría predice que la calidad cae hacia 1.', 'kind' => 'line', 'labels' => $grade['labels'], 'series' => [['label' => 'Calidad media', 'data' => $grade['data']]], 'y' => ['min' => 1, 'max' => 3, 'title' => 'Calidad']],
                ['title' => 'Eficiencia y precio por ronda', 'kind' => 'line', 'labels' => $eff['labels'], 'series' => [['label' => 'Eficiencia (%)', 'data' => $eff['data']], ['label' => 'Precio medio ofrecido', 'data' => $price['data'], 'axis' => 'y2']], 'y' => ['min' => 0, 'title' => 'Eficiencia (%)']],
                ['title' => 'Calidades ofrecidas', 'kind' => 'bar', 'labels' => ['Baja', 'Media', 'Alta'], 'series' => [['label' => 'Ofertas', 'data' => $freq]]],
            ],
            'table' => [self::stat('Precio ofrecido', array_column($sell, 'price')), self::stat('Ganancia por ronda', array_column($rows, 'payoff')), self::stat('Eficiencia (%)', array_column($rows, 'efficiency_pct'))],
        ];
    }
}
