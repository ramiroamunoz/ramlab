<?php
declare(strict_types=1);

namespace RamLab\Games\MoralHazard;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Principal y agente con esfuerzo oculto (simulación didáctica; Holmström, 1979; diseño de laboratorio
 * en la línea de Keser y Willinger, 2000). El principal ofrece (w, b); el agente acepta o rechaza
 * (alternativa u0) y elige esfuerzo alto (costo c, éxito con p_H) o bajo (éxito con p_L).
 * Con esfuerzo oculto, el bono se paga si hay éxito y es compatible con incentivos si (p_H − p_L)·b ≥ c.
 * Con esfuerzo observable, el bono se paga por esfuerzo alto y basta b ≥ c.
 */
final class MoralHazardGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['p_low'] >= $p['p_high']) {
            $e['p_low'] = 'El esfuerzo alto debe aumentar la probabilidad de éxito.';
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
        return ['principal', 'agent'];
    }

    /** Bono mínimo que hace conveniente el esfuerzo alto. */
    public static function minBonus(array $p): float
    {
        return $p['observable'] ? (float) $p['effort_cost'] : (float) $p['effort_cost'] / ((float) $p['p_high'] - (float) $p['p_low']);
    }

    public static function incentiveCompatible(array $p, float $b): bool
    {
        return $b + 1e-9 >= self::minBonus($p);
    }

    /** Pago esperado del agente con cada esfuerzo: ['high' => x, 'low' => y]. */
    public static function agentExpected(array $p, float $w, float $b): array
    {
        if ($p['observable']) {
            return ['high' => $w + $b - $p['effort_cost'], 'low' => $w];
        }
        return ['high' => $w + (float) $p['p_high'] * $b - $p['effort_cost'], 'low' => $w + (float) $p['p_low'] * $b];
    }

    /** Pago esperado del principal si el agente acepta y elige su mejor esfuerzo. */
    public static function principalExpected(array $p, float $w, float $b): float
    {
        $high = self::incentiveCompatible($p, $b);
        $prob = $high ? (float) $p['p_high'] : (float) $p['p_low'];
        $bonusPaid = $p['observable'] ? ($high ? $b : 0.0) : $prob * $b;
        return $prob * $p['value'] - $w - $bonusPaid;
    }

    /** Contrato óptimo para el principal (con salario y bono enteros no negativos). */
    public static function optimalContract(array $p): array
    {
        $best = ['w' => (int) $p['outside'], 'b' => 0, 'pi' => -INF];
        $bMin = (int) ceil(self::minBonus($p) - 1e-9);
        foreach ([0, $bMin] as $b) {
            if ($b > $p['bmax']) {
                continue;
            }
            $ex = self::agentExpected($p, 0, $b);
            $u = max($ex['high'], $ex['low']);
            $w = max(0, (int) ceil($p['outside'] - $u - 1e-9));
            if ($w > $p['wmax']) {
                continue;
            }
            $pi = self::principalExpected($p, $w, $b);
            if ($pi > $best['pi']) {
                $best = ['w' => $w, 'b' => $b, 'pi' => $pi];
            }
        }
        return $best;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'contract'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return match ($ctx->state['stage']) {
            'contract' => [[$ctx->memberWithRole('principal'), 'contract']],
            'accept' => [[$ctx->memberWithRole('agent'), 'accept']],
            'effort' => [[$ctx->memberWithRole('agent'), 'effort']],
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        if ($type === 'contract') {
            $w = $payload['wage'] ?? null;
            $b = $payload['bonus'] ?? null;
            if (!is_numeric($w) || (int) $w < 0 || (int) $w > (int) $p['wmax']) {
                return [null, 'El salario debe estar entre 0 y ' . $p['wmax'] . '.'];
            }
            if (!is_numeric($b) || (int) $b < 0 || (int) $b > (int) $p['bmax']) {
                return [null, 'El bono debe estar entre 0 y ' . $p['bmax'] . '.'];
            }
            return [['wage' => (int) $w, 'bonus' => (int) $b], null];
        }
        if ($type === 'accept') {
            return [['yes' => !empty($payload['yes'])], null];
        }
        $e = $payload['effort'] ?? '';
        return in_array($e, ['high', 'low'], true) ? [['effort' => $e], null] : [null, 'Elija su esfuerzo.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return match ($type) {
            'contract' => ['stage' => 'accept'],
            'accept' => ['stage' => $payload['yes'] ? 'effort' : 'done'],
            default => ['stage' => 'done'],
        };
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $pr = $ctx->memberWithRole('principal');
        $ag = $ctx->memberWithRole('agent');
        $c = $ctx->decision($pr, 'contract');
        $w = (int) $c['wage'];
        $b = (int) $c['bonus'];
        $acc = (bool) $ctx->decision($ag, 'accept')['yes'];
        if (!$acc) {
            return ['payoffs' => [$pr => 0.0, $ag => (float) $p['outside']], 'outcome' => ['wage' => $w, 'bonus' => $b, 'accepted' => false, 'effort' => null, 'success' => null, 'rule' => 'moral_hazard']];
        }
        $high = $ctx->decision($ag, 'effort')['effort'] === 'high';
        $success = $ctx->prng('success')->chance($high ? (float) $p['p_high'] : (float) $p['p_low']);
        $bonusPaid = $p['observable'] ? ($high ? $b : 0) : ($success ? $b : 0);
        $pay = [
            $pr => (float) (($success ? $p['value'] : 0) - $w - $bonusPaid),
            $ag => (float) ($w + $bonusPaid - ($high ? $p['effort_cost'] : 0)),
        ];
        return ['payoffs' => $pay, 'outcome' => ['wage' => $w, 'bonus' => $b, 'accepted' => true, 'effort' => $high ? 'high' : 'low', 'success' => $success, 'bonus_paid' => $bonusPaid, 'pay' => $pay, 'rule' => 'moral_hazard']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'role' => $role,
            'p' => ['value' => (int) $p['value'], 'p_high' => (float) $p['p_high'], 'p_low' => (float) $p['p_low'], 'effort_cost' => (int) $p['effort_cost'], 'outside' => (int) $p['outside'], 'wmax' => (int) $p['wmax'], 'bmax' => (int) $p['bmax'], 'observable' => (bool) $p['observable']],
            'unit' => $p['unit'],
        ];
        if (in_array($ctx->state['stage'], ['accept', 'effort'], true)) {
            $c = $ctx->decision($ctx->memberWithRole('principal'), 'contract');
            $v['contract'] = ['wage' => (int) $c['wage'], 'bonus' => (int) $c['bonus']];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $mine = $outcome['accepted'] ? $outcome['pay'][$pid] : ($role === 'agent' ? (float) $p['outside'] : 0.0);
                $v['outcome'] = [
                    'wage' => $outcome['wage'], 'bonus' => $outcome['bonus'], 'accepted' => $outcome['accepted'], 'success' => $outcome['success'],
                    // El principal no ve el esfuerzo si es oculto; solo el resultado.
                    'effort' => $role === 'agent' || $p['observable'] ? $outcome['effort'] : null,
                    'my_payoff' => $mine,
                ];
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $w = (float) ($outcome['wage'] ?? 0);
        $b = (float) ($outcome['bonus'] ?? 0);
        $ex = $outcome ? self::agentExpected($p, $w, $b) : null;
        return [
            'is_principal' => (int) ($ctx->members[$pid] === 'principal'),
            'wage' => $outcome['wage'] ?? null,
            'bonus' => $outcome['bonus'] ?? null,
            'accepted' => isset($outcome['accepted']) ? (int) $outcome['accepted'] : null,
            'effort_high' => isset($outcome['effort']) ? (int) ($outcome['effort'] === 'high') : null,
            'success' => isset($outcome['success']) ? (int) $outcome['success'] : null,
            'incentive_compatible' => $outcome ? (int) self::incentiveCompatible($p, $b) : null,
            'min_bonus' => round(self::minBonus($p), 4),
            'agent_expected' => $ex ? round(max($ex['high'], $ex['low']), 2) : null,
            'observable' => (int) (bool) $p['observable'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new MoralHazardBot($profileKey === 'default' ? 'optimal' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['wage'] !== null));
        $pr = array_values(array_filter($rows, static fn ($r) => (int) $r['is_principal'] === 1));
        $acc = array_values(array_filter($pr, static fn ($r) => (int) $r['accepted'] === 1));
        $ic = array_values(array_filter($acc, static fn ($r) => (int) $r['incentive_compatible'] === 1));
        $nic = array_values(array_filter($acc, static fn ($r) => (int) $r['incentive_compatible'] === 0));
        $minB = $rows ? (float) $rows[0]['min_bonus'] : null;
        $wv = self::byRound($pr, 'wage');
        $bv = self::byRound($pr, 'bonus');
        $rate = static fn (array $a) => $a ? self::pct(array_sum(array_column($a, 'effort_high')), count($a)) : null;
        return [
            'kpis' => [
                self::kpi('Bono medio ofrecido', $pr ? round(array_sum(array_column($pr, 'bonus')) / count($pr), 2) : '—', 'mínimo que induce esfuerzo: ' . ($minB === null ? '—' : round($minB, 2))),
                self::kpi('Contratos aceptados', $pr ? self::pct(count($acc), count($pr)) . ' %' : '—', 'de los ofrecidos'),
                self::kpi('Esfuerzo alto con bono suficiente', $rate($ic) === null ? '—' : $rate($ic) . ' %', count($ic) . ' contratos'),
                self::kpi('Esfuerzo alto con bono insuficiente', $rate($nic) === null ? '—' : $rate($nic) . ' %', count($nic) . ' contratos'),
            ],
            'charts' => [
                ['title' => 'Contrato medio por ronda', 'note' => 'Línea punteada: bono mínimo que hace conveniente el esfuerzo alto.', 'kind' => 'line', 'labels' => $wv['labels'],
                    'series' => [['label' => 'Salario fijo', 'data' => $wv['data']], ['label' => 'Bono', 'data' => $bv['data']], ['label' => 'Bono mínimo', 'data' => array_fill(0, count($wv['labels']), $minB), 'dash' => true]], 'y' => ['min' => 0, 'title' => 'Monto']],
                ['title' => 'Esfuerzo alto según el contrato', 'kind' => 'bar', 'labels' => ['Bono insuficiente', 'Bono suficiente'],
                    'series' => [['label' => '% esfuerzo alto', 'data' => [$rate($nic), $rate($ic)]]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']],
            ],
            'table' => [self::stat('Salario fijo', array_column($pr, 'wage')), self::stat('Bono', array_column($pr, 'bonus')), self::stat('Pago por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
