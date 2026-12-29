<?php
declare(strict_types=1);

namespace RamLab\Games\PriceResearch;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Investigación de precios con dos métodos:
 *  - Medidor de sensibilidad al precio (Van Westendorp, 1976): cuatro preguntas de precio.
 *    Las curvas «demasiado barato» y «barato» se acumulan en forma inversa; «caro» y
 *    «demasiado caro», en forma directa. Se informan las intersecciones habituales.
 *  - Mecanismo de Becker, DeGroot y Marschak (1964): se declara la disposición a pagar (DAP),
 *    se sortea un precio uniforme y se compra solo si el precio no supera la DAP.
 */
final class PriceResearchGame extends BaseGame
{
    public const PSM = ['too_cheap', 'cheap', 'expensive', 'too_expensive'];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['price_max'] <= $p['price_min']) {
            $e['price_max'] = 'El precio máximo debe ser mayor que el mínimo.';
        }
        if (in_array($p['method'], ['bdm', 'sr'], true) && $p['budget'] < $p['price_max']) {
            $e['budget'] = 'En el mecanismo BDM el presupuesto debe cubrir el precio máximo, para que cualquier precio sorteado se pueda pagar.';
        }
        $p['unit'] = $p['unit'] ?: 'Bs';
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

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'answer'];
    }

    private static function action(array $p): string
    {
        return $p['method'] === 'bdm' ? 'wtp' : 'prices';
    }

    /** Orden de las dos preguntas en el método «declarada y revelada». */
    public static function orderOf(GroupContext $ctx, int $pid): string
    {
        $o = $ctx->params['order'] ?? 'hyp_first';
        return $o === 'random' ? (Prng::derive($ctx->seed, 'sr:' . $pid)->chance(0.5) ? 'hyp_first' : 'real_first') : $o;
    }

    public function pendingActions(GroupContext $ctx): array
    {
        if ($ctx->state['stage'] !== 'answer') {
            return [];
        }
        if ($ctx->params['method'] !== 'sr') {
            return $this->allMust($ctx, self::action($ctx->params));
        }
        $pid = $ctx->memberIds()[0];
        $seq = self::orderOf($ctx, $pid) === 'hyp_first' ? ['hyp', 'wtp'] : ['wtp', 'hyp'];
        foreach ($seq as $t) {
            if ($ctx->decision($pid, $t) === null) {
                return [[$pid, $t]];
            }
        }
        return [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        $lo = (int) $p['price_min'];
        $hi = (int) $p['price_max'];
        if ($p['method'] === 'sr' ? !in_array($type, ['hyp', 'wtp'], true) : $type !== self::action($p)) {
            return [null, 'Acción no reconocida.'];
        }
        if ($p['method'] !== 'psm') {
            $x = self::intIn($payload['amount'] ?? null, $lo, $hi);
            return $x === null ? [null, "Indique un monto entero entre $lo y $hi."] : [['amount' => $x], null];
        }
        $out = [];
        foreach (self::PSM as $k) {
            $x = self::intIn($payload[$k] ?? null, $lo, $hi);
            if ($x === null) {
                return [null, "Responda las cuatro preguntas con montos enteros entre $lo y $hi."];
            }
            $out[$k] = $x;
        }
        if (!($out['too_cheap'] <= $out['cheap'] && $out['cheap'] <= $out['expensive'] && $out['expensive'] <= $out['too_expensive'] && $out['too_cheap'] < $out['too_expensive'])) {
            return [null, 'Revise el orden: demasiado barato ≤ barato ≤ caro ≤ demasiado caro. Puede repetir un precio entre preguntas vecinas, pero «demasiado barato» tiene que ser menor que «demasiado caro».'];
        }
        return [$out, null];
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
        $pid = $ctx->memberIds()[0];
        if ($p['method'] === 'psm') {
            return ['payoffs' => [$pid => 0], 'outcome' => ['answers' => $ctx->decision($pid, 'prices'), 'rule' => 'psm']];
        }
        $wtp = (int) $ctx->decision($pid, 'wtp')['amount'];
        $price = $ctx->prng('bdm')->int((int) $p['price_min'], (int) $p['price_max']);
        $bought = $price <= $wtp;
        $o = ['wtp' => $wtp, 'price' => $price, 'bought' => $bought, 'rule' => 'bdm'];
        if ($p['method'] === 'sr') {
            $o['hyp'] = (int) $ctx->decision($pid, 'hyp')['amount'];
            $o['order'] = self::orderOf($ctx, $pid);
        }
        return ['payoffs' => [$pid => (int) $p['budget'] - ($bought ? $price : 0)], 'outcome' => $o];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'method' => $p['method'], 'first' => $p['method'] === 'sr' && $ctx->decision($pid, 'hyp') === null && $ctx->decision($pid, 'wtp') === null, 'product' => $p['product'], 'description' => $p['description'],
              'price_min' => (int) $p['price_min'], 'price_max' => (int) $p['price_max'], 'budget' => (int) $p['budget'], 'real' => (bool) $p['real_product'], 'unit' => $p['unit']];
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : $outcome;
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['amount']) ? (float) $payload['amount'] : (isset($payload['expensive']) ? (float) $payload['expensive'] : null);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $a = $outcome['answers'] ?? [];
        return [
            'method' => $ctx->params['method'],
            'too_cheap' => $a['too_cheap'] ?? null, 'cheap' => $a['cheap'] ?? null, 'expensive' => $a['expensive'] ?? null, 'too_expensive' => $a['too_expensive'] ?? null,
            'wtp' => $outcome['wtp'] ?? null, 'bdm_price' => $outcome['price'] ?? null,
            'bought' => isset($outcome['bought']) ? (int) $outcome['bought'] : null,
            'wtp_hyp' => $outcome['hyp'] ?? null,
            'hyp_ratio' => isset($outcome['hyp']) && $outcome['wtp'] > 0 ? round($outcome['hyp'] / $outcome['wtp'], 3) : null,
            'order' => $outcome['order'] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new PriceResearchBot($profileKey === 'default' ? 'typical' : $profileKey);
    }

    /* ------------------------------------------------------- Análisis */

    /**
     * Curvas del medidor sobre una rejilla de precios.
     * @param list<array{too_cheap:int,cheap:int,expensive:int,too_expensive:int}> $answers
     */
    public static function psmCurves(array $answers, int $points = 80): array
    {
        $n = count($answers);
        if ($n === 0) {
            return ['grid' => [], 'curves' => [], 'points' => []];
        }
        $all = array_merge(...array_map(static fn ($a) => array_values($a), $answers));
        $lo = min($all);
        $hi = max($all);
        $step = max(1, ($hi - $lo) / $points);
        $grid = [];
        for ($x = $lo; $x <= $hi + 1e-9; $x += $step) {
            $grid[] = round($x, 2);
        }
        $share = static function (string $k, float $x, bool $inverse) use ($answers, $n): float {
            $c = 0;
            foreach ($answers as $a) {
                $c += $inverse ? ($a[$k] >= $x ? 1 : 0) : ($a[$k] <= $x ? 1 : 0);
            }
            return round(100 * $c / $n, 2);
        };
        $curves = ['too_cheap' => [], 'cheap' => [], 'expensive' => [], 'too_expensive' => []];
        foreach ($grid as $x) {
            $curves['too_cheap'][] = $share('too_cheap', $x, true);
            $curves['cheap'][] = $share('cheap', $x, true);
            $curves['expensive'][] = $share('expensive', $x, false);
            $curves['too_expensive'][] = $share('too_expensive', $x, false);
        }
        // Cruce de una curva descendente con una ascendente. Si coinciden a lo largo de un tramo
        // (por ejemplo, ambas en 0 % cuando las respuestas no se superponen), se toma el centro del tramo.
        $cross = static function (array $down, array $up) use ($grid): ?float {
            $n = count($grid);
            for ($i = 0; $i < $n; $i++) {
                $d = $down[$i] - $up[$i];
                if ($d > 0) {
                    continue;
                }
                if ($d === 0.0 || abs($d) < 1e-9) {
                    $j = $i;
                    while ($j + 1 < $n && abs($down[$j + 1] - $up[$j + 1]) < 1e-9) {
                        $j++;
                    }
                    return round(($grid[$i] + $grid[$j]) / 2, 2);
                }
                if ($i === 0) {
                    return $grid[0];
                }
                $d0 = $down[$i - 1] - $up[$i - 1];
                return round($grid[$i - 1] + ($grid[$i] - $grid[$i - 1]) * $d0 / ($d0 - $d), 2);
            }
            return null;
        };
        return ['grid' => $grid, 'curves' => $curves, 'points' => [
            'pmc' => $cross($curves['too_cheap'], $curves['expensive']),
            'opp' => $cross($curves['too_cheap'], $curves['too_expensive']),
            'ipp' => $cross($curves['cheap'], $curves['expensive']),
            'pme' => $cross($curves['cheap'], $curves['too_expensive']),
        ]];
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $method = $rows[0]['method'] ?? 'psm';
        return match ($method) {
            'bdm' => $this->reportBdm($rows),
            'sr' => $this->reportSr($rows),
            default => $this->reportPsm($rows),
        };
    }

    private function reportPsm(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => $r['too_cheap'] !== null));
        $answers = array_map(static fn ($r) => ['too_cheap' => (int) $r['too_cheap'], 'cheap' => (int) $r['cheap'], 'expensive' => (int) $r['expensive'], 'too_expensive' => (int) $r['too_expensive']], $rows);
        $c = self::psmCurves($answers);
        $pt = $c['points'];
        $series = [];
        $labels = ['too_cheap' => 'Demasiado barato', 'cheap' => 'Barato', 'expensive' => 'Caro', 'too_expensive' => 'Demasiado caro'];
        foreach ($labels as $k => $label) {
            $series[] = ['label' => $label, 'line' => true, 'data' => array_map(static fn ($x, $y) => ['x' => $x, 'y' => $y], $c['grid'], $c['curves'][$k] ?? [])];
        }
        $fmt = static fn ($x) => $x === null ? '—' : round($x, 1);
        return [
            'kpis' => [
                self::kpi('Rango aceptable', $pt['pmc'] !== null && $pt['pme'] !== null ? round($pt['pmc'], 1) . ' – ' . round($pt['pme'], 1) : '—', 'de PMC a PME'),
                self::kpi('Precio óptimo (OPP)', $fmt($pt['opp']), '«demasiado barato» = «demasiado caro»'),
                self::kpi('Precio de indiferencia (IPP)', $fmt($pt['ipp']), '«barato» = «caro»'),
                self::kpi('Respuestas', count($rows), ''),
            ],
            'charts' => [
                ['title' => 'Medidor de sensibilidad al precio', 'note' => 'Porcentaje acumulado de respuestas. «Demasiado barato» y «barato» se acumulan desde precios altos hacia bajos; «caro» y «demasiado caro», de bajos a altos. Las intersecciones dan PMC, OPP, IPP y PME (Van Westendorp, 1976).',
                 'kind' => 'scatter', 'x' => ['title' => 'Precio'], 'y' => ['title' => '% de respuestas', 'min' => 0, 'max' => 100], 'series' => $series],
            ],
            'table' => [
                self::stat('Demasiado barato', array_column($rows, 'too_cheap')),
                self::stat('Barato', array_column($rows, 'cheap')),
                self::stat('Caro', array_column($rows, 'expensive')),
                self::stat('Demasiado caro', array_column($rows, 'too_expensive')),
            ],
        ];
    }

    private function reportBdm(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => $r['wtp'] !== null));
        $w = array_map('floatval', array_column($rows, 'wtp'));
        $n = count($w);
        $demand = [];
        $revenue = [];
        $best = null;
        if ($n) {
            $prices = array_values(array_unique(array_merge([0.0], $w)));
            sort($prices);
            foreach ($prices as $x) {
                $share = count(array_filter($w, static fn ($y) => $y >= $x)) / $n;
                $demand[] = ['x' => $x, 'y' => round(100 * $share, 2)];
                $revenue[] = ['x' => $x, 'y' => round($x * $share, 2)];
                if ($best === null || $x * $share > $best[1]) {
                    $best = [$x, $x * $share];
                }
            }
        }
        return [
            'kpis' => [
                self::kpi('DAP media', $n ? round(array_sum($w) / $n, 2) : '—', 'disposición a pagar declarada'),
                self::kpi('Precio que maximiza el ingreso', $best ? $best[0] : '—', 'según la curva de demanda del grupo'),
                self::kpi('Compraron', ($x = self::pct(array_sum(array_column($rows, 'bought')), $n)) === null ? '—' : $x . ' %', 'en el sorteo BDM'),
                self::kpi('Respuestas', $n, ''),
            ],
            'charts' => [
                ['title' => 'Curva de demanda', 'note' => 'Porcentaje de participantes cuya disposición a pagar alcanza cada precio (Wertenbroch y Skiera, 2002).', 'kind' => 'scatter',
                 'x' => ['title' => 'Precio'], 'y' => ['title' => '% que compraría', 'min' => 0, 'max' => 100], 'series' => [['label' => 'Demanda', 'data' => $demand, 'line' => true, 'stepped' => 'after']]],
                ['title' => 'Ingreso esperado por persona', 'note' => 'Precio × proporción que compraría a ese precio.', 'kind' => 'scatter',
                 'x' => ['title' => 'Precio'], 'y' => ['title' => 'Ingreso por persona'], 'series' => [['label' => 'Ingreso', 'data' => $revenue, 'line' => true]]],
            ],
            'table' => [
                self::stat('Disposición a pagar', $w),
                self::stat('Precio sorteado', array_column($rows, 'bdm_price')),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }

    /** Preferencia declarada (hipotética) frente a revelada (BDM). */
    private function reportSr(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => $r['wtp'] !== null && $r['wtp_hyp'] !== null));
        $n = count($rows);
        $h = array_map('floatval', array_column($rows, 'wtp_hyp'));
        $w = array_map('floatval', array_column($rows, 'wtp'));
        $mean = static fn (array $a) => $a ? round(array_sum($a) / count($a), 2) : null;
        $median = static function (array $a): ?float {
            if (!$a) {
                return null;
            }
            sort($a);
            $m = intdiv(count($a), 2);
            return round(count($a) % 2 ? $a[$m] : ($a[$m - 1] + $a[$m]) / 2, 3);
        };
        $ratios = array_values(array_filter(array_column($rows, 'hyp_ratio'), static fn ($x) => $x !== null));
        $above = $n ? self::pct(count(array_filter($rows, static fn ($r) => $r['wtp_hyp'] > $r['wtp'])), $n) : null;
        $grid = $n ? array_values(array_unique(array_merge([0.0], $h, $w))) : [];
        sort($grid);
        $curve = static fn (array $vals) => array_map(static fn ($x) => ['x' => $x, 'y' => round(100 * count(array_filter($vals, static fn ($y) => $y >= $x)) / count($vals), 2)], $grid);
        $f = static fn ($x, $s = '') => $x === null ? '—' : str_replace('.', ',', (string) $x) . $s;
        $byOrder = [];
        foreach (['hyp_first' => 'Hipotética primero', 'real_first' => 'BDM primero'] as $o => $lab) {
            $g = array_values(array_filter($rows, static fn ($r) => $r['order'] === $o));
            $byOrder[] = self::stat('Diferencia hipotética − BDM · ' . $lab, array_map(static fn ($r) => $r['wtp_hyp'] - $r['wtp'], $g));
        }
        return [
            'kpis' => [
                self::kpi('DAP media · hipotética / BDM', $f($mean($h)) . ' / ' . $f($mean($w)), 'declarada / revelada'),
                self::kpi('Cociente mediano hipotética / BDM', $f($median($ratios)), 'Murphy et al. (2005): 1,35 en la mediana de 83 comparaciones'),
                self::kpi('Declaran más en la hipotética', $f($above, ' %'), 'de los participantes'),
                self::kpi('Respuestas', $n, ''),
            ],
            'charts' => [
                ['title' => 'Curvas de demanda: declarada y revelada', 'note' => 'Porcentaje de participantes cuya disposición a pagar alcanza cada precio, según la pregunta hipotética y según el mecanismo BDM.', 'kind' => 'scatter',
                 'x' => ['title' => 'Precio'], 'y' => ['title' => '% que compraría', 'min' => 0, 'max' => 100],
                 'series' => $n ? [['label' => 'Hipotética', 'data' => $curve($h), 'line' => true, 'stepped' => 'after'], ['label' => 'BDM', 'data' => $curve($w), 'line' => true, 'stepped' => 'after']] : []],
                ['title' => 'Cada participante: hipotética frente a BDM', 'note' => 'Los puntos por encima de la diagonal declararon más en la pregunta hipotética.', 'kind' => 'scatter',
                 'x' => ['title' => 'DAP con BDM'], 'y' => ['title' => 'DAP hipotética'],
                 'series' => [['label' => 'Participantes', 'data' => array_map(static fn ($r) => ['x' => (float) $r['wtp'], 'y' => (float) $r['wtp_hyp']], $rows)],
                     ['label' => 'Igualdad', 'line' => true, 'dash' => true, 'data' => $grid ? [['x' => 0, 'y' => 0], ['x' => max($grid), 'y' => max($grid)]] : []]]],
            ],
            'table' => array_merge([
                self::stat('DAP hipotética', $h),
                self::stat('DAP con BDM', $w),
                self::stat('Cociente hipotética / BDM', $ratios),
            ], $byOrder),
        ];
    }
}
