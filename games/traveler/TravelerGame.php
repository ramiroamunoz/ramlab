<?php
declare(strict_types=1);

namespace RamLab\Games\Traveler;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Dilema del Viajero (Basu, 1994), en la forma experimental de Capra et al. (1999): reclamos
 * enteros entre un mínimo y un máximo. Si coinciden, cada uno recibe su reclamo; si no, ambos
 * reciben el menor, más R quien reclamó menos y menos R quien reclamó más. Con R > 1 el único
 * equilibrio de Nash es reclamar el mínimo, independientemente de R.
 */
final class TravelerGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['max_claim'] <= $p['min_claim']) {
            $e['max_claim'] = 'El reclamo máximo debe superar al mínimo.';
        }
        if (!$e && $p['reward'] < 2) {
            $e['reward'] = 'Con R menor que 2 no hay dilema: use un premio de al menos 2.';
        }
        if (!$e && $p['min_claim'] - $p['reward'] < 0) {
            $e['reward'] = 'El premio no puede superar el reclamo mínimo, porque la multa dejaría pagos negativos.';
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
        return ['player'];
    }

    public static function payoff(array $p, int $mine, int $other): int
    {
        if ($mine === $other) {
            return $mine;
        }
        $low = min($mine, $other);
        return $mine < $other ? $low + (int) $p['reward'] : $low - (int) $p['reward'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'claim'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'claim' ? $this->allMust($ctx, 'claim') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $v = self::intIn($payload['amount'] ?? null, (int) $ctx->params['min_claim'], (int) $ctx->params['max_claim']);
        return $v === null ? [null, "El reclamo debe ser un entero entre {$ctx->params['min_claim']} y {$ctx->params['max_claim']}."] : [['amount' => $v], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->allMust($ctx, 'claim') === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        [$a, $b] = $ctx->memberIds();
        $ca = (int) $ctx->decision($a, 'claim')['amount'];
        $cb = (int) $ctx->decision($b, 'claim')['amount'];
        return [
            'payoffs' => [$a => self::payoff($ctx->params, $ca, $cb), $b => self::payoff($ctx->params, $cb, $ca)],
            'outcome' => ['claims' => [$a => $ca, $b => $cb], 'rule' => 'traveler'],
        ];
    }

    private static function other(GroupContext $ctx, int $pid): int
    {
        foreach ($ctx->memberIds() as $m) {
            if ($m !== $pid) {
                return $m;
            }
        }
        return $pid;
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'min' => (int) $p['min_claim'], 'max' => (int) $p['max_claim'], 'reward' => (int) $p['reward'], 'unit' => $p['unit']];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $me = (int) $outcome['claims'][$pid];
                $ot = (int) $outcome['claims'][self::other($ctx, $pid)];
                $v['outcome'] = ['me' => $me, 'other' => $ot, 'my_payoff' => self::payoff($p, $me, $ot), 'other_payoff' => self::payoff($p, $ot, $me)];
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $me = isset($outcome['claims'][$pid]) ? (int) $outcome['claims'][$pid] : null;
        $ot = isset($outcome['claims']) ? (int) $outcome['claims'][self::other($ctx, $pid)] : null;
        return [
            'claim' => $me,
            'other_claim' => $ot,
            'lower' => $me === null ? null : ($me <=> $ot),
            'at_min' => $me === null ? null : (int) ($me === (int) $ctx->params['min_claim']),
            'reward' => (int) $ctx->params['reward'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new TravelerBot($profileKey === 'default' ? 'undercut' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['claim'] !== null));
        $n = count($rows);
        $min = $n ? (int) $rows[0]['claim'] : 0;
        $lo = PHP_INT_MAX;
        $hi = 0;
        foreach ($rows as $r) {
            $lo = min($lo, (int) $r['claim']);
            $hi = max($hi, (int) $r['claim']);
        }
        // Histograma en diez tramos iguales entre el menor y el mayor reclamo observado.
        $labels = [];
        $data = [];
        if ($n) {
            $w = max(1, (int) ceil(($hi - $lo + 1) / 10));
            for ($a = $lo; $a <= $hi; $a += $w) {
                $labels[] = $a . '–' . min($hi, $a + $w - 1);
                $data[] = count(array_filter($rows, static fn ($r) => $r['claim'] >= $a && $r['claim'] <= $a + $w - 1));
            }
        }
        $evo = self::byRound($rows, 'claim');
        return [
            'kpis' => [
                self::kpi('Reclamos', $n, 'participantes × rondas'),
                self::kpi('Reclamo medio', $n ? round(array_sum(array_column($rows, 'claim')) / $n, 1) : '—', 'el equilibrio predice el mínimo'),
                self::kpi('Reclaman el mínimo', ($x = self::pct(array_sum(array_column($rows, 'at_min')), $n)) === null ? '—' : $x . ' %', 'equilibrio de Nash'),
            ],
            'charts' => [
                ['title' => 'Distribución de los reclamos', 'kind' => 'bar', 'labels' => $labels, 'series' => [['label' => 'Reclamos', 'data' => $data]], 'y' => ['title' => 'Frecuencia', 'precision' => 0]],
                ['title' => 'Reclamo medio por ronda', 'note' => 'Con R alto los reclamos suelen bajar ronda a ronda hacia el mínimo; con R bajo, se mantienen altos.', 'kind' => 'line', 'labels' => $evo['labels'], 'series' => [['label' => 'Reclamo medio', 'data' => $evo['data']]], 'y' => ['title' => 'Reclamo', 'beginAtZero' => false]],
            ],
            'table' => [self::stat('Reclamo', array_column($rows, 'claim')), self::stat('Pago por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
