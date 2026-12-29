<?php
declare(strict_types=1);

namespace RamLab\Games\Trust;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego de la Confianza (Berg, Dickhaut & McCabe, 1995).
 * Etapas: send (inversor) -> return (fideicomisario, si recibió algo) -> done.
 * Pagos: inversor E - x + y; fideicomisario E_f + m·x - y.
 */
final class TrustGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['step'] > $p['endowment']) {
            $e['step'] = 'El incremento no puede superar la dotación.';
        } elseif ($p['endowment'] % $p['step'] !== 0) {
            $e['step'] = 'La dotación debe ser múltiplo del incremento.';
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
        return ['investor', 'trustee'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'send'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return match ($ctx->state['stage']) {
            'send'   => [[$ctx->memberWithRole('investor'), 'send']],
            'return' => [[$ctx->memberWithRole('trustee'), 'return']],
            default  => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid] ?? null;
        if ($type === 'send') {
            $x = self::intIn($payload['amount'] ?? null, 0, (int) $p['endowment']);
            if ($role !== 'investor' || $x === null || $x % (int) $p['step'] !== 0) {
                return [null, "El envío debe estar entre 0 y {$p['endowment']}, en múltiplos de {$p['step']}."];
            }
            return [['amount' => $x], null];
        }
        if ($type === 'return') {
            $received = (int) $ctx->decision($ctx->memberWithRole('investor'), 'send')['amount'] * (int) $p['multiplier'];
            $y = self::intIn($payload['amount'] ?? null, 0, $received);
            if ($role !== 'trustee' || $y === null) {
                return [null, "La devolución debe estar entre 0 y $received."];
            }
            return [['amount' => $y], null];
        }
        return [null, 'Acción desconocida.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type === 'send') {
            return ['stage' => $payload['amount'] > 0 ? 'return' : 'done'];
        }
        return ['stage' => 'done'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $inv = $ctx->memberWithRole('investor');
        $tru = $ctx->memberWithRole('trustee');
        $x = (int) $ctx->decision($inv, 'send')['amount'];
        $y = (int) ($ctx->decision($tru, 'return')['amount'] ?? 0);
        $m = (int) $p['multiplier'];
        return [
            'payoffs' => [$inv => (int) $p['endowment'] - $x + $y, $tru => (int) $p['trustee_endowment'] + $m * $x - $y],
            'outcome' => ['sent' => $x, 'received' => $m * $x, 'returned' => $y, 'rule' => 'trust_bdm'],
        ];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $v = [
            'role' => $role, 'role_label' => $role === 'investor' ? 'Inversor' : 'Fideicomisario',
            'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'],
            'endowment' => (int) $p['endowment'], 'trustee_endowment' => (int) $p['trustee_endowment'],
            'multiplier' => (int) $p['multiplier'], 'step' => (int) $p['step'], 'unit' => $p['unit'],
        ];
        if ($role === 'trustee' && $ctx->state['stage'] === 'return') {
            $v['received'] = (int) $ctx->decision($ctx->memberWithRole('investor'), 'send')['amount'] * (int) $p['multiplier'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $inv = (int) $p['endowment'] - $outcome['sent'] + $outcome['returned'];
                $tru = (int) $p['trustee_endowment'] + $outcome['received'] - $outcome['returned'];
                $v['outcome'] = $outcome + ['my_payoff' => $role === 'investor' ? $inv : $tru, 'other_payoff' => $role === 'investor' ? $tru : $inv];
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $sent = $outcome['sent'] ?? null;
        return [
            'sent' => $sent,
            'sent_pct' => $sent === null ? null : round($sent / max(1, (int) $p['endowment']), 4),
            'received' => $outcome['received'] ?? null,
            'returned' => $outcome['returned'] ?? null,
            'return_pct' => !empty($outcome['received']) ? round($outcome['returned'] / $outcome['received'], 4) : null,
            'multiplier' => (int) $p['multiplier'],
            'endowment' => (int) $p['endowment'],
            'trustee_endowment' => (int) $p['trustee_endowment'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new TrustBot($profileKey === 'default' ? 'fair' : $profileKey);
    }

    public function report(array $rows): array
    {
        $inv = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'investor' && !$r['excluded'] && $r['sent'] !== null));
        $tru = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'trustee' && !$r['excluded'] && $r['return_pct'] !== null));
        $sentPct = array_map(static fn ($r) => round($r['sent_pct'] * 100, 1), $inv);
        $retPct = array_map(static fn ($r) => round($r['return_pct'] * 100, 1), $tru);
        $profit = count(array_filter($tru, static fn ($r) => $r['returned'] >= $r['sent']));
        $labels = [];
        $nSent = [];
        $avgRet = [];
        for ($b = 0; $b <= 100; $b += 10) {
            $labels[] = $b === 100 ? '100 %' : "{$b}–" . ($b + 9) . ' %';
            $in = array_filter($inv, static fn ($r) => (int) min(100, floor($r['sent_pct'] * 10) * 10) === $b);
            $nSent[] = count($in);
            $ret = array_filter($tru, static fn ($r) => (int) min(100, floor($r['sent_pct'] * 10) * 10) === $b);
            $avgRet[] = $ret ? round(array_sum(array_map(static fn ($r) => $r['return_pct'] * 100, $ret)) / count($ret), 1) : null;
        }
        $e1 = self::byRound($inv, 'sent_pct', 100);
        $e2 = self::byRound($tru, 'return_pct', 100);
        return [
            'kpis' => [
                self::kpi('Envío medio', $sentPct ? round(array_sum($sentPct) / count($sentPct), 1) . ' %' : '—', '% de la dotación (confianza)'),
                self::kpi('Devolución media', $retPct ? round(array_sum($retPct) / count($retPct), 1) . ' %' : '—', '% de lo recibido (confiabilidad)'),
                self::kpi('Confianza rentable', ($q = self::pct($profit, count($tru))) === null ? '—' : $q . ' %', 'devolución ≥ envío'),
            ],
            'charts' => [
                ['title' => 'Envíos y devoluciones', 'note' => 'Número de envíos por tramo y devolución media (% de lo recibido) según el tramo de envío.', 'kind' => 'bar',
                 'labels' => $labels, 'series' => [
                     ['label' => 'Envíos', 'data' => $nSent, 'type' => 'bar', 'axis' => 'y'],
                     ['label' => 'Devolución media (%)', 'data' => $avgRet, 'type' => 'line', 'axis' => 'y2'],
                 ], 'y' => ['title' => 'Envíos', 'precision' => 0], 'y2' => ['title' => 'Devolución (%)', 'min' => 0, 'max' => 100], 'x' => ['title' => 'Envío (% de la dotación)']],
                ['title' => 'Evolución por ronda', 'note' => 'Envío medio y devolución media en cada ronda.', 'kind' => 'line',
                 'labels' => $e1['labels'], 'series' => [['label' => 'Envío (%)', 'data' => $e1['data']], ['label' => 'Devolución (%)', 'data' => $e2['data']]],
                 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => [
                self::stat('Envío (% de la dotación)', $sentPct),
                self::stat('Devolución (% de lo recibido)', $retPct),
                self::stat('Pago del inversor', array_column($inv, 'payoff')),
                self::stat('Pago del fideicomisario', array_column(array_filter($rows, static fn ($r) => $r['role'] === 'trustee' && !$r['excluded']), 'payoff')),
            ],
        ];
    }
}
