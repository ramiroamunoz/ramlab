<?php
declare(strict_types=1);

namespace RamLab\Games\Consumer;

use RamLab\Analytics\Stats;
use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Viñetas de comportamiento del consumidor con condiciones entre sujetos (redacción propia en
 * español; montos adaptados a bolivianos):
 *  - beer: disposición a pagar según el lugar de compra (Thaler, 1985).
 *  - discount_frame: descuento en porcentaje o monto según el precio del producto (Chen, Monroe y Lou, 1998).
 *  - psych_pricing: efecto del dígito izquierdo (Thomas y Morwitz, 2005).
 *  - bundle: vajillas de Hsee (1998), evaluación separada o conjunta.
 *  - portfolio: menú de dos fondos de Benartzi y Thaler (2001).
 *  - mental_accounting: entrada perdida y calculadora (Tversky y Kahneman, 1981).
 */
final class ConsumerGame extends BaseGame
{
    public const CONDITIONS = [
        'beer' => ['hotel', 'grocery'],
        'discount_frame' => ['pct_low', 'abs_low'],
        'psych_pricing' => ['p299', 'p300', 'p289', 'p290'],
        'bundle' => ['sep_a', 'sep_b', 'joint'],
        'portfolio' => ['stock_bond', 'stock_bal', 'bond_bal'],
        'mental_accounting' => ['bill_low', 'bill_high', 'ticket_low', 'ticket_high'],
    ];
    /** Composición en acciones de cada fondo (balanceado = 50 %). */
    public const FUNDS = ['stock_bond' => [100, 0], 'stock_bal' => [100, 50], 'bond_bal' => [0, 50]];
    public const FUND_NAMES = ['stock_bond' => ['Fondo de acciones', 'Fondo de bonos'], 'stock_bal' => ['Fondo de acciones', 'Fondo balanceado (mitad acciones, mitad bonos)'], 'bond_bal' => ['Fondo de bonos', 'Fondo balanceado (mitad acciones, mitad bonos)']];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['condition'] !== 'random') {
            $n = count(self::CONDITIONS[$p['scenario']]);
            if (['a' => 0, 'b' => 1, 'c' => 2, 'd' => 3][$p['condition']] >= $n) {
                $e['condition'] = 'Esta situación tiene ' . $n . ' condiciones.';
            }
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
        return $c === 'random'
            ? $opts[Prng::derive($ctx->seed, 'cons:' . $ctx->params['scenario'] . ':' . $pid)->int(0, count($opts) - 1)]
            : $opts[['a' => 0, 'b' => 1, 'c' => 2, 'd' => 3][$c]];
    }

    /** Campos que debe responder cada condición. */
    public static function fields(string $scenario, string $cond): array
    {
        return match ($scenario) {
            'beer' => ['wtp' => 'money'],
            'discount_frame' => ['attract_low' => 'l7', 'attract_high' => 'l7'],
            'psych_pricing' => ['expensive' => 'l7', 'buy' => 'l7'],
            'bundle' => $cond === 'sep_a' ? ['wtp_a' => 'money'] : ($cond === 'sep_b' ? ['wtp_b' => 'money'] : ['wtp_a' => 'money', 'wtp_b' => 'money']),
            'portfolio' => ['alloc_a' => 'pct'],
            default => ['buy_ticket' => 'yn', 'travel' => 'yn'],
        };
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
        $out = [];
        foreach (self::fields($ctx->params['scenario'], self::conditionOf($ctx, $pid)) as $k => $kind) {
            $v = $payload[$k] ?? null;
            $ok = match ($kind) {
                'money' => is_numeric($v) && (float) $v >= 0 && (float) $v <= 100000 ? round((float) $v, 2) : null,
                'l7' => self::intIn($v, 1, 7),
                'pct' => self::intIn($v, 0, 100),
                default => in_array($v, ['yes', 'no'], true) ? $v : null,
            };
            if ($ok === null) {
                return [null, 'Responda todas las preguntas con valores válidos.'];
            }
            $out[$k] = $ok;
        }
        return [$out, null];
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
        return ['payoffs' => [$pid => 0], 'outcome' => ['condition' => self::conditionOf($ctx, $pid), 'answers' => $ctx->decision($pid, 'answers'), 'rule' => 'consumer_' . $ctx->params['scenario']]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $cond = self::conditionOf($ctx, $pid);
        $v = ['pending' => $this->myPending($ctx, $pid), 'scenario' => $ctx->params['scenario'], 'condition' => $cond, 'currency' => $ctx->params['currency'] ?: 'Bs'];
        if ($ctx->params['scenario'] === 'portfolio') {
            $v['funds'] = self::FUND_NAMES[$cond];
        }
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['done' => true];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        foreach (['wtp', 'attract_low', 'expensive', 'wtp_a', 'wtp_b', 'alloc_a'] as $k) {
            if (isset($payload[$k])) {
                return (float) $payload[$k];
            }
        }
        return isset($payload['buy_ticket']) ? (float) ($payload['buy_ticket'] === 'yes') : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $sc = $ctx->params['scenario'];
        $cond = $outcome['condition'] ?? self::conditionOf($ctx, $pid);
        $a = $outcome['answers'] ?? null;
        $r = ['scenario' => $sc, 'arm' => $cond];
        return $r + match ($sc) {
            'beer' => ['wtp' => $a['wtp'] ?? null],
            'discount_frame' => ['frame_low' => $cond === 'pct_low' ? 'pct' : 'abs', 'attract_low' => $a['attract_low'] ?? null, 'attract_high' => $a['attract_high'] ?? null],
            'psych_pricing' => ['price' => (int) substr($cond, 1), 'left_digit' => (int) substr($cond, 1, 1), 'expensive' => $a['expensive'] ?? null, 'buy' => $a['buy'] ?? null],
            'bundle' => ['wtp_a' => $a['wtp_a'] ?? null, 'wtp_b' => $a['wtp_b'] ?? null],
            'portfolio' => ['alloc_a' => $a['alloc_a'] ?? null, 'stock_share' => $a ? round(($a['alloc_a'] * self::FUNDS[$cond][0] + (100 - $a['alloc_a']) * self::FUNDS[$cond][1]) / 100, 1) : null],
            default => ['lost' => explode('_', $cond)[0], 'buy_ticket' => $a ? (int) ($a['buy_ticket'] === 'yes') : null,
                'calc_price' => explode('_', $cond)[1], 'travel' => $a ? (int) ($a['travel'] === 'yes') : null],
        };
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new ConsumerBot($profileKey === 'default' ? 'biased' : $profileKey);
    }

    private static function col(array $rows, string $col, ?callable $f = null): array
    {
        $g = $f ? array_filter($rows, $f) : $rows;
        return array_values(array_filter(array_column($g, $col), static fn ($x) => $x !== null));
    }

    private static function m(array $v, int $dec = 2): ?float
    {
        return $v ? round(array_sum($v) / count($v), $dec) : null;
    }

    private static function med(array $v): ?float
    {
        return $v ? round((float) Stats::quantile($v, 0.5), 2) : null;
    }

    private static function share(array $v): ?float
    {
        return $v ? self::pct(array_sum($v), count($v)) : null;
    }

    private static function fmt(?float $x, string $suf = ''): string
    {
        return $x === null ? '—' : str_replace('.', ',', (string) $x) . $suf;
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $n = count($rows);
        $sc = $rows[0]['scenario'] ?? 'beer';
        $by = static fn (string $c) => static fn ($r) => $r['arm'] === $c;
        $pct = ['min' => 0, 'max' => 100, 'title' => '%'];

        if ($sc === 'beer') {
            $h = self::col($rows, 'wtp', $by('hotel'));
            $g = self::col($rows, 'wtp', $by('grocery'));
            return [
                'kpis' => [self::kpi('Mediana · hotel de lujo', self::fmt(self::med($h)), 'Thaler (1985): 2,65 dólares'), self::kpi('Mediana · almacén', self::fmt(self::med($g)), 'Thaler (1985): 1,50 dólares'),
                    self::kpi('Diferencia de medianas', self::med($h) !== null && self::med($g) !== null ? self::fmt(round(self::med($h) - self::med($g), 2)) : '—', 'positiva = efecto del lugar de compra'), self::kpi('Participantes', $n, '')],
                'charts' => [['title' => 'Precio máximo por la misma bebida según el lugar de compra', 'note' => 'La bebida y el lugar donde se consume son idénticos; solo cambia quién la vende.', 'kind' => 'bar', 'labels' => ['Hotel de lujo', 'Almacén de barrio'],
                    'series' => [['label' => 'Mediana', 'data' => [self::med($h), self::med($g)]], ['label' => 'Media', 'data' => [self::m($h), self::m($g)]]], 'y' => ['min' => 0, 'title' => 'Precio']]],
                'table' => [self::stat('Hotel de lujo', $h), self::stat('Almacén de barrio', $g)],
            ];
        }
        if ($sc === 'discount_frame') {
            $lp = self::col($rows, 'attract_low', $by('pct_low'));
            $la = self::col($rows, 'attract_low', $by('abs_low'));
            $ha = self::col($rows, 'attract_high', $by('pct_low'));
            $hp = self::col($rows, 'attract_high', $by('abs_low'));
            return [
                'kpis' => [self::kpi('Producto barato · % frente a monto', self::fmt(self::m($lp)) . ' / ' . self::fmt(self::m($la)), 'se espera que gane el porcentaje'),
                    self::kpi('Producto caro · % frente a monto', self::fmt(self::m($hp)) . ' / ' . self::fmt(self::m($ha)), 'se espera que gane el monto'), self::kpi('Participantes', $n, '')],
                'charts' => [['title' => 'Atractivo de la oferta (1 a 7) según el encuadre y el precio', 'note' => 'El descuento es el mismo en ambos encuadres: 25 % = 10 en el cuaderno; 10 % = 600 en la laptop.', 'kind' => 'bar',
                    'labels' => ['Cuaderno (barato)', 'Laptop (cara)'], 'series' => [['label' => 'En porcentaje', 'data' => [self::m($lp), self::m($hp)]], ['label' => 'En monto', 'data' => [self::m($la), self::m($ha)]]], 'y' => ['min' => 1, 'max' => 7, 'title' => 'Media']]],
                'table' => [self::stat('Cuaderno · porcentaje', $lp), self::stat('Cuaderno · monto', $la), self::stat('Laptop · porcentaje', $hp), self::stat('Laptop · monto', $ha)],
            ];
        }
        if ($sc === 'psych_pricing') {
            $e = []; $b = [];
            foreach (['p300', 'p299', 'p290', 'p289'] as $c) {
                $e[$c] = self::m(self::col($rows, 'expensive', $by($c)));
                $b[$c] = self::m(self::col($rows, 'buy', $by($c)));
            }
            $d1 = $e['p300'] !== null && $e['p299'] !== null ? round($e['p300'] - $e['p299'], 2) : null;
            $d2 = $e['p290'] !== null && $e['p289'] !== null ? round($e['p290'] - $e['p289'], 2) : null;
            return [
                'kpis' => [self::kpi('300 → 299 (cambia el primer dígito)', self::fmt($d1), 'baja en «qué tan caro»'), self::kpi('290 → 289 (no cambia)', self::fmt($d2), 'baja en «qué tan caro»'),
                    self::kpi('Efecto del dígito izquierdo', $d1 !== null && $d2 !== null ? self::fmt(round($d1 - $d2, 2)) : '—', 'positiva = la rebaja pesa más al cambiar el primer dígito'), self::kpi('Participantes', $n, '')],
                'charts' => [['title' => 'Qué tan caro parece el producto según el precio mostrado', 'kind' => 'bar', 'labels' => ['Bs 300', 'Bs 299', 'Bs 290', 'Bs 289'],
                    'series' => [['label' => 'Qué tan caro (1 a 7)', 'data' => array_values($e)], ['label' => 'Probabilidad de compra (1 a 7)', 'data' => array_values($b)]], 'y' => ['min' => 1, 'max' => 7, 'title' => 'Media']]],
                'table' => array_map(fn ($c) => self::stat('Qué tan caro · ' . substr($c, 1), self::col($rows, 'expensive', $by($c))), ['p300', 'p299', 'p290', 'p289']),
            ];
        }
        if ($sc === 'bundle') {
            $sa = self::col($rows, 'wtp_a', $by('sep_a'));
            $sb = self::col($rows, 'wtp_b', $by('sep_b'));
            $ja = self::col($rows, 'wtp_a', $by('joint'));
            $jb = self::col($rows, 'wtp_b', $by('joint'));
            return [
                'kpis' => [self::kpi('Por separado · A / B', self::fmt(self::m($sa)) . ' / ' . self::fmt(self::m($sb)), 'Hsee (1998): A > B'), self::kpi('Juntas · A / B', self::fmt(self::m($ja)) . ' / ' . self::fmt(self::m($jb)), 'Hsee (1998): B > A'),
                    self::kpi('Participantes', $n, '')],
                'charts' => [['title' => 'Precio medio que pagarían por cada vajilla', 'note' => 'La vajilla B contiene las mismas 24 piezas que A y 16 más, de las cuales 9 están rotas.', 'kind' => 'bar', 'labels' => ['Evaluación separada', 'Evaluación conjunta'],
                    'series' => [['label' => 'Vajilla A (24 enteras)', 'data' => [self::m($sa), self::m($ja)]], ['label' => 'Vajilla B (40, 9 rotas)', 'data' => [self::m($sb), self::m($jb)]]], 'y' => ['min' => 0, 'title' => 'Precio']]],
                'table' => [self::stat('A · por separado', $sa), self::stat('B · por separado', $sb), self::stat('A · juntas', $ja), self::stat('B · juntas', $jb)],
            ];
        }
        if ($sc === 'portfolio') {
            $s = []; $even = [];
            foreach (['stock_bond', 'stock_bal', 'bond_bal'] as $c) {
                $s[$c] = self::m(self::col($rows, 'stock_share', $by($c)), 1);
                $even[$c] = self::pct(count(array_filter($rows, static fn ($r) => $r['arm'] === $c && $r['alloc_a'] === 50)), count(array_filter($rows, $by($c))));
            }
            return [
                'kpis' => [self::kpi('Acciones · acciones y bonos', self::fmt($s['stock_bond'], ' %'), '1/n predice 50 %'), self::kpi('Acciones · acciones y balanceado', self::fmt($s['stock_bal'], ' %'), '1/n predice 75 %'),
                    self::kpi('Acciones · bonos y balanceado', self::fmt($s['bond_bal'], ' %'), '1/n predice 25 %'), self::kpi('Participantes', $n, '')],
                'charts' => [['title' => 'Porcentaje invertido en acciones según el menú de fondos', 'note' => 'Si cada persona eligiera su nivel de riesgo sin mirar el menú, las tres barras serían parecidas.', 'kind' => 'bar',
                    'labels' => ['Acciones y bonos', 'Acciones y balanceado', 'Bonos y balanceado'], 'series' => [['label' => 'Este grupo (%)', 'data' => array_values($s)], ['label' => 'Reparto 50/50 (%)', 'data' => [50, 75, 25], 'dash' => true]], 'y' => $pct],
                    ['title' => 'Personas que repartieron exactamente 50/50', 'kind' => 'bar', 'labels' => ['Acciones y bonos', 'Acciones y balanceado', 'Bonos y balanceado'], 'series' => [['label' => '%', 'data' => array_values($even)]], 'y' => $pct]],
                'table' => [self::stat('Porcentaje en acciones', self::col($rows, 'stock_share'))],
            ];
        }
        $bill = self::share(self::col($rows, 'buy_ticket', static fn ($r) => $r['lost'] === 'bill'));
        $tick = self::share(self::col($rows, 'buy_ticket', static fn ($r) => $r['lost'] === 'ticket'));
        $lo = self::share(self::col($rows, 'travel', static fn ($r) => $r['calc_price'] === 'low'));
        $hi = self::share(self::col($rows, 'travel', static fn ($r) => $r['calc_price'] === 'high'));
        return [
            'kpis' => [self::kpi('Compran entrada · perdió un billete', self::fmt($bill, ' %'), 'Tversky y Kahneman (1981): 88 %'), self::kpi('Compran entrada · perdió la entrada', self::fmt($tick, ' %'), 'Tversky y Kahneman (1981): 46 %'),
                self::kpi('Viajan · calculadora barata', self::fmt($lo, ' %'), 'Tversky y Kahneman (1981): 68 %'), self::kpi('Viajan · calculadora cara', self::fmt($hi, ' %'), 'Tversky y Kahneman (1981): 29 %')],
            'charts' => [['title' => 'Decisiones económicamente equivalentes en dos encuadres', 'kind' => 'bar', 'labels' => ['Comprar otra entrada', 'Viajar para ahorrar'],
                'series' => [['label' => 'Billete perdido / calculadora barata (%)', 'data' => [$bill, $lo]], ['label' => 'Entrada perdida / calculadora cara (%)', 'data' => [$tick, $hi]],
                    ['label' => 'Referencia publicada, primera condición (%)', 'data' => [88, 68], 'dash' => true], ['label' => 'Referencia publicada, segunda condición (%)', 'data' => [46, 29], 'dash' => true]], 'y' => $pct]],
            'table' => [self::stat('Compra la entrada', self::col($rows, 'buy_ticket')), self::stat('Viaja', self::col($rows, 'travel'))],
        ];
    }
}
