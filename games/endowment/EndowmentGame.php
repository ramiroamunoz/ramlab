<?php
declare(strict_types=1);

namespace RamLab\Games\Endowment;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Efecto dotación con el diseño de vendedores, compradores y electores de Kahneman, Knetsch
 * y Thaler (1990, experimento 6). Cada participante recibe al azar un papel y responde una lista
 * de precios. En todas las filas la elección se codifica como 'O' (quedarse con o recibir el objeto)
 * o 'M' (el dinero); la valoración es el punto medio del cambio de O a M.
 * Con BDM activado se sortea un precio y se informa el intercambio, que el docente ejecuta.
 */
final class EndowmentGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && ($p['pmax'] / $p['step'] < 3 || $p['pmax'] / $p['step'] > 40)) {
            $e['step'] = 'La lista debe tener entre 3 y 40 precios.';
        }
        if (!$e && trim($p['object']) === '') {
            $e['object'] = 'Indique el objeto.';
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
        return ['decider'];
    }

    public static function prices(array $p): array
    {
        $n = (int) floor($p['pmax'] / $p['step'] + 1e-9);
        return array_map(static fn ($k) => round($k * $p['step'], 2), range(1, $n));
    }

    public static function roleOf(GroupContext $ctx, int $pid): string
    {
        $m = $ctx->params['role_mode'];
        if (in_array($m, ['seller', 'buyer', 'chooser'], true)) {
            return $m;
        }
        $opts = $m === 'random2' ? ['seller', 'buyer'] : ['seller', 'buyer', 'chooser'];
        return $opts[Prng::derive($ctx->seed, 'endow:role:' . $pid)->int(0, count($opts) - 1)];
    }

    /** @return array{valuation: float, switch: int, censored: string, consistent: bool} */
    public static function measure(array $prices, array $c): array
    {
        $first = 0;
        foreach ($c as $i => $x) {
            if ($x === 'M') {
                $first = $i + 1;
                break;
            }
        }
        $changes = 0;
        for ($i = 1; $i < count($c); $i++) {
            $changes += $c[$i] !== $c[$i - 1] ? 1 : 0;
        }
        $consistent = $changes === 0 || ($changes === 1 && $c[0] === 'O');
        if ($first === 0) {
            return ['valuation' => end($prices), 'switch' => 0, 'censored' => 'high', 'consistent' => $consistent];
        }
        if ($first === 1) {
            return ['valuation' => round($prices[0] / 2, 4), 'switch' => 1, 'censored' => 'low', 'consistent' => $consistent];
        }
        return ['valuation' => round(($prices[$first - 2] + $prices[$first - 1]) / 2, 4), 'switch' => $first, 'censored' => 'none', 'consistent' => $consistent];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'choose' ? $this->allMust($ctx, 'choices') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $c = array_values((array) ($payload['choices'] ?? []));
        if (count($c) !== count(self::prices($ctx->params)) || array_diff($c, ['O', 'M'])) {
            return [null, 'Elija una opción en todas las filas.'];
        }
        return [['choices' => $c], null];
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
        $p = $ctx->params;
        $pid = $ctx->memberIds()[0];
        $c = $ctx->decision($pid, 'choices')['choices'];
        $role = self::roleOf($ctx, $pid);
        $out = ['role' => $role, 'choices' => $c, 'rule' => 'endowment'];
        if ($p['bdm']) {
            $prices = self::prices($p);
            $i = $ctx->prng('bdm')->int(0, count($prices) - 1);
            // Vendedor: vende si prefiere el dinero; comprador: compra si prefiere el objeto; elector: recibe lo que eligió.
            $out['bdm_price'] = $prices[$i];
            $out['trade'] = $role === 'buyer' ? $c[$i] === 'O' : $c[$i] === 'M';
        }
        return ['payoffs' => [$pid => 0], 'outcome' => $out];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'role' => self::roleOf($ctx, $pid), 'object' => $p['object'], 'prices' => self::prices($p), 'bdm' => (bool) $p['bdm'], 'unit' => $p['unit']];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $m = self::measure(self::prices($p), $outcome['choices']);
                $v['outcome'] = ['valuation' => $m['valuation'], 'censored' => $m['censored'], 'bdm_price' => $outcome['bdm_price'] ?? null, 'trade' => $outcome['trade'] ?? null];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['choices']) ? (float) count(array_filter($payload['choices'], static fn ($x) => $x === 'O')) : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $m = isset($outcome['choices']) ? self::measure(self::prices($ctx->params), $outcome['choices']) : null;
        return [
            'val_role' => $outcome['role'] ?? self::roleOf($ctx, $pid),
            'valuation' => $m['valuation'] ?? null,
            'switch_row' => $m['switch'] ?? null,
            'censored' => $m['censored'] ?? null,
            'consistent' => $m ? (int) $m['consistent'] : null,
            'bdm_price' => $outcome['bdm_price'] ?? null,
            'trade' => isset($outcome['trade']) ? (int) $outcome['trade'] : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new EndowmentBot($profileKey === 'default' ? 'endowed' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['valuation'] !== null));
        $med = [];
        $names = ['seller' => 'Vendedores', 'chooser' => 'Electores', 'buyer' => 'Compradores'];
        foreach (array_keys($names) as $role) {
            $med[$role] = self::stat('', array_column(array_filter($rows, static fn ($r) => $r['val_role'] === $role), 'valuation'))['median'];
        }
        $ratio = $med['seller'] && $med['buyer'] ? round($med['seller'] / $med['buyer'], 2) : null;
        return [
            'kpis' => [
                self::kpi('Mediana · vendedores', $med['seller'] ?? '—', 'disposición a aceptar'),
                self::kpi('Mediana · compradores', $med['buyer'] ?? '—', 'disposición a pagar'),
                self::kpi('Mediana · electores', $med['chooser'] ?? '—', 'valor del objeto sin poseerlo'),
                self::kpi('Razón vendedores / compradores', $ratio ?? '—', 'Kahneman et al. (1990, exp. 6): 7,12 / 2,87 = 2,48'),
            ],
            'charts' => [
                ['title' => 'Valoración mediana del objeto según el papel', 'note' => 'Sin efecto dotación, las tres medianas deberían ser parecidas. En Kahneman et al. (1990, experimento 6) fueron 7,12, 3,12 y 2,87 dólares.', 'kind' => 'bar',
                    'labels' => array_values($names), 'series' => [['label' => 'Mediana', 'data' => array_values($med)]], 'y' => ['min' => 0, 'title' => 'Valoración']],
            ],
            'table' => array_map(static fn ($role) => self::stat('Valoración · ' . mb_strtolower($names[$role]), array_column(array_filter($rows, static fn ($r) => $r['val_role'] === $role), 'valuation')), array_keys($names)),
        ];
    }
}
