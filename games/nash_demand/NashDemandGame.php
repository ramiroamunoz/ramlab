<?php
declare(strict_types=1);

namespace RamLab\Games\NashDemand;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego de demanda de Nash (Nash, 1953). Cada jugador pide al mismo tiempo una parte de un monto.
 * Si la suma no supera el monto, cada uno recibe lo que pidió; si lo supera, cada uno recibe su
 * pago de desacuerdo. Cualquier par de demandas que sume exactamente el monto es un equilibrio;
 * la solución de negociación de Nash (1950) da a cada uno su pago de desacuerdo más la mitad
 * del excedente, y con pagos de desacuerdo iguales coincide con el reparto en partes iguales.
 */
final class NashDemandGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['d_first'] + $p['d_second'] >= $p['pie']) {
            $e['d_second'] = 'Los pagos de desacuerdo deben sumar menos que el monto; si no, no hay nada que negociar.';
        }
        if (!$e && $p['pie'] % $p['step'] !== 0) {
            $e['step'] = 'El escalón debe dividir exactamente al monto.';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 2;
    }

    public function roles(array $params): array
    {
        return ['first', 'second'];
    }

    public static function nashShare(array $p, string $role): float
    {
        $d1 = (float) $p['d_first'];
        $d2 = (float) $p['d_second'];
        $surplus = (float) $p['pie'] - $d1 - $d2;
        return ($role === 'first' ? $d1 : $d2) + $surplus / 2;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'demand'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'demand' ? $this->allMust($ctx, 'demand') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        $v = self::intIn($payload['amount'] ?? null, 0, (int) $p['pie']);
        if ($v === null || $v % (int) $p['step'] !== 0) {
            return [null, "Pida un múltiplo de {$p['step']} entre 0 y {$p['pie']}."];
        }
        return [['amount' => $v], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->allMust($ctx, 'demand') === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $f = $ctx->memberWithRole('first');
        $s = $ctx->memberWithRole('second');
        $df = (int) $ctx->decision($f, 'demand')['amount'];
        $ds = (int) $ctx->decision($s, 'demand')['amount'];
        $ok = $df + $ds <= (int) $p['pie'];
        return [
            'payoffs' => [$f => $ok ? $df : (int) $p['d_first'], $s => $ok ? $ds : (int) $p['d_second']],
            'outcome' => ['demands' => ['first' => $df, 'second' => $ds], 'agreement' => $ok, 'rule' => 'nash_demand'],
        ];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $other = $role === 'first' ? 'second' : 'first';
        $v = [
            'role' => $role, 'role_label' => $role === 'first' ? 'Jugador 1' : 'Jugador 2', 'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'],
            'pie' => (int) $p['pie'], 'step' => (int) $p['step'], 'd_me' => (int) $p['d_' . $role], 'd_other' => (int) $p['d_' . $other], 'unit' => $p['unit'],
        ];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $ok = $outcome['agreement'];
                $v['outcome'] = ['me' => $outcome['demands'][$role], 'other' => $outcome['demands'][$other], 'agreement' => $ok,
                    'my_payoff' => $ok ? $outcome['demands'][$role] : (int) $p['d_' . $role], 'other_payoff' => $ok ? $outcome['demands'][$other] : (int) $p['d_' . $other]];
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $other = $role === 'first' ? 'second' : 'first';
        $d = $outcome['demands'][$role] ?? null;
        $ok = $outcome['agreement'] ?? null;
        return [
            'demand' => $d,
            'demand_pct' => $d === null ? null : round($d / (int) $p['pie'], 4),
            'other_demand' => $outcome['demands'][$other] ?? null,
            'agreement' => $ok === null ? null : (int) $ok,
            'wasted' => $ok ? (int) $p['pie'] - array_sum($outcome['demands']) : null,
            'nash_share' => self::nashShare($p, $role),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new NashDemandBot($profileKey === 'default' ? 'adaptive' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['demand'] !== null));
        $n = count($rows);
        $bins = array_fill(0, 11, 0);
        foreach ($rows as $r) {
            $bins[(int) min(10, floor($r['demand_pct'] * 10 + 1e-9))]++;
        }
        $agree = self::byRound($rows, 'agreement', 100);
        return [
            'kpis' => [
                self::kpi('Demandas', $n, 'participantes × rondas'),
                self::kpi('Demanda media', $n ? round(array_sum(array_column($rows, 'demand_pct')) / $n * 100, 1) . ' %' : '—', 'del monto'),
                self::kpi('Acuerdos', ($a = self::pct(array_sum(array_column($rows, 'agreement')), $n)) === null ? '—' : $a . ' %', 'las demandas no superaron el monto'),
                self::kpi('Piden exactamente la mitad', ($b = self::pct(count(array_filter($rows, static fn ($r) => abs($r['demand_pct'] - 0.5) < 1e-9)), $n)) === null ? '—' : $b . ' %', 'punto focal'),
            ],
            'charts' => [
                ['title' => 'Distribución de las demandas', 'note' => 'Proporción del monto pedida.', 'kind' => 'bar', 'labels' => array_map(static fn ($b) => $b === 10 ? '100 %' : ($b * 10) . '–' . ($b * 10 + 9) . ' %', range(0, 10)), 'series' => [['label' => 'Demandas', 'data' => $bins]], 'y' => ['title' => 'Frecuencia', 'precision' => 0]],
                ['title' => 'Porcentaje de acuerdos por ronda', 'kind' => 'line', 'labels' => $agree['labels'], 'series' => [['label' => 'Acuerdos (%)', 'data' => $agree['data']]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => [self::stat('Demanda (% del monto)', array_map(static fn ($r) => $r['demand_pct'] * 100, $rows)), self::stat('Pago por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
