<?php
declare(strict_types=1);

namespace RamLab\Games\Newsvendor;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Problema del canillita (newsvendor) de Schweitzer y Cachon (2000): demanda uniforme en 1..300,
 * precio 12, costo 3 (margen alto, óptimo 225) o 9 (margen bajo, óptimo 75). Beneficio por ronda:
 * p · min(q, D) − c · q. La demanda de cada ronda es la misma para toda la sesión (semilla + ronda).
 */
final class NewsvendorGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        foreach (['cost_high', 'cost_low'] as $k) {
            if (!$e && (int) $p[$k] >= (int) $p['price']) {
                $e[$k] = 'El costo debe ser menor que el precio.';
            }
        }
        if (!$e && (int) $p['cost_high'] >= (int) $p['cost_low']) {
            $e['cost_high'] = 'El costo con margen alto debe ser menor que el costo con margen bajo.';
        }
        $p['unit'] = ($p['unit'] ?? '') ?: 'francos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 1;
    }

    public function roles(array $params): array
    {
        return ['manager'];
    }

    public static function blockOrder(GroupContext $ctx, int $pid): string
    {
        $c = $ctx->params['condition'];
        if ($c === 'random_order') {
            return Prng::derive($ctx->seed, 'nv:o:' . $pid)->chance(0.5) ? 'high_first' : 'low_first';
        }
        return in_array($c, ['high_first', 'low_first'], true) ? $c : 'single';
    }

    public static function margin(GroupContext $ctx, int $pid): string
    {
        $c = $ctx->params['condition'];
        if ($c === 'high' || $c === 'low') {
            return $c;
        }
        $half = (int) ceil((int) ($ctx->params['rounds'] ?? 10) / 2);
        $first = self::blockOrder($ctx, $pid) === 'high_first' ? 'high' : 'low';
        return $ctx->roundNo <= $half ? $first : ($first === 'high' ? 'low' : 'high');
    }

    public static function cost(array $p, string $margin): int
    {
        return (int) ($margin === 'high' ? $p['cost_high'] : $p['cost_low']);
    }

    /** Pedido óptimo: menor q con F(q) ≥ (p − c)/p, demanda uniforme en 1..M. */
    public static function optimal(array $p, string $margin): int
    {
        $M = (int) $p['demand_max'];
        return (int) round($M * ((int) $p['price'] - self::cost($p, $margin)) / (int) $p['price']);
    }

    public static function demand(GroupContext $ctx): int
    {
        return Prng::derive($ctx->seed, 'nv:d:' . $ctx->roundNo)->int(1, (int) $ctx->params['demand_max']);
    }

    public static function profit(array $p, string $margin, int $q, int $d): float
    {
        return (float) ((int) $p['price'] * min($q, $d) - self::cost($p, $margin) * $q);
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'order'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'order' ? $this->allMust($ctx, 'order') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $q = self::intIn($payload['qty'] ?? null, 0, (int) $ctx->params['demand_max']);
        return $q === null ? [null, 'Pida un número entero entre 0 y ' . (int) $ctx->params['demand_max'] . '.'] : [['qty' => $q], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => 'done'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return ['qty' => 0];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        $m = self::margin($ctx, $pid);
        $q = (int) $ctx->decision($pid, 'order')['qty'];
        $d = self::demand($ctx);
        return ['payoffs' => [$pid => self::profit($ctx->params, $m, $q, $d)], 'outcome' => ['margin' => $m, 'qty' => $q, 'demand' => $d, 'sales' => min($q, $d), 'rule' => 'newsvendor']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $m = self::margin($ctx, $pid);
        $hist = [];
        foreach ($ctx->history[$pid] ?? [] as $h) {
            if (isset($h['outcome']['demand'])) {
                $hist[] = ['round' => (int) $h['round'], 'margin' => $h['outcome']['margin'], 'qty' => $h['outcome']['qty'], 'demand' => $h['outcome']['demand'], 'profit' => (float) $h['payoff']];
            }
        }
        $v = ['pending' => $this->myPending($ctx, $pid), 'round' => $ctx->roundNo, 'margin' => $m, 'price' => (int) $p['price'], 'cost' => self::cost($p, $m),
            'max' => (int) $p['demand_max'], 'unit' => $p['unit'], 'history' => array_slice($hist, -8)];
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true]
                : ['qty' => $outcome['qty'], 'demand' => $outcome['demand'], 'sales' => $outcome['sales'], 'left' => $outcome['qty'] - $outcome['sales'], 'missed' => max(0, $outcome['demand'] - $outcome['qty']),
                    'my_payoff' => self::profit($p, $outcome['margin'], (int) $outcome['qty'], (int) $outcome['demand'])];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['qty']) ? (float) $payload['qty'] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $m = $outcome['margin'] ?? self::margin($ctx, $pid);
        $opt = self::optimal($ctx->params, $m);
        $mean = ((int) $ctx->params['demand_max'] + 1) / 2;
        $q = $outcome['qty'] ?? null;
        return [
            'margin' => $m, 'order' => $q, 'demand' => $outcome['demand'] ?? null, 'sales' => $outcome['sales'] ?? null, 'optimal' => $opt,
            'deviation' => $q === null ? null : $q - $opt,
            'toward_center' => $q === null || abs($mean - $opt) < 1e-9 ? null : round(($q - $opt) / ($mean - $opt), 3),
            'block_order' => self::blockOrder($ctx, $pid),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new NewsvendorBot($profileKey === 'default' ? 'pull' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['order'] !== null));
        $by = static fn (string $m) => array_values(array_filter($rows, static fn ($r) => $r['margin'] === $m));
        $mean = static fn (array $v) => $v ? round(array_sum($v) / count($v), 1) : null;
        $hi = $by('high');
        $lo = $by('low');
        $optH = $hi[0]['optimal'] ?? null;
        $optL = $lo[0]['optimal'] ?? null;
        $evoH = self::byRound($hi, 'order');
        $evoL = self::byRound($lo, 'order');
        $labels = array_values(array_unique(array_merge($evoH['labels'], $evoL['labels'])));
        usort($labels, static fn ($a, $b) => (int) filter_var($a, FILTER_SANITIZE_NUMBER_INT) <=> (int) filter_var($b, FILTER_SANITIZE_NUMBER_INT));
        $align = static function (array $evo) use ($labels) {
            $m = array_combine($evo['labels'], $evo['data']) ?: [];
            return array_map(static fn ($l) => $m[$l] ?? null, $labels);
        };
        return [
            'kpis' => [
                self::kpi('Pedido medio · margen alto', $mean(array_column($hi, 'order')) ?? '—', 'óptimo ' . ($optH ?? '—') . '; Schweitzer y Cachon: 176,7'),
                self::kpi('Pedido medio · margen bajo', $mean(array_column($lo, 'order')) ?? '—', 'óptimo ' . ($optL ?? '—') . '; Schweitzer y Cachon: 135,1'),
                self::kpi('Atracción al centro', ($t = $mean(array_column($rows, 'toward_center'))) === null ? '—' : str_replace('.', ',', (string) $t), '0 = óptimo; 1 = demanda media'),
                self::kpi('Decisiones', count($rows), 'participante × ronda'),
            ],
            'charts' => [['title' => 'Pedido medio por ronda según el margen', 'note' => 'Las líneas discontinuas marcan los pedidos óptimos. Si los pedidos quedan entre el óptimo y la demanda media, hay atracción al centro.', 'kind' => 'line', 'labels' => $labels,
                'series' => [['label' => 'Margen alto', 'data' => $align($evoH)], ['label' => 'Margen bajo', 'data' => $align($evoL)],
                    ['label' => 'Óptimo alto', 'data' => array_fill(0, count($labels), $optH), 'dash' => true], ['label' => 'Óptimo bajo', 'data' => array_fill(0, count($labels), $optL), 'dash' => true]],
                'y' => ['min' => 0, 'title' => 'Unidades']]],
            'table' => [self::stat('Pedido · margen alto', array_column($hi, 'order')), self::stat('Pedido · margen bajo', array_column($lo, 'order')), self::stat('Beneficio por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
