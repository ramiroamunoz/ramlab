<?php
declare(strict_types=1);

namespace RamLab\Games\ThirdParty;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego de castigo a terceros (Fehr y Fischbacher, 2004). El dictador (A) recibe una dotación
 * y puede transferir al receptor (B), que no tiene dotación, hasta la mitad en escalones fijos.
 * El tercero (C) tiene su propia dotación y puede asignar puntos de castigo a A: cada punto le
 * cuesta 1 a C y reduce el pago de A en `impact` unidades (3 en el diseño original). El pago de A
 * no baja de cero. Con el método de estrategia, C indica el castigo para cada transferencia posible.
 */
final class ThirdPartyGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && ($p['endowment'] / 2) < $p['step']) {
            $e['step'] = 'El escalón debe ser menor o igual que la mitad de la dotación.';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 3;
    }

    public function roles(array $params): array
    {
        return ['dictator', 'recipient', 'third'];
    }

    /** Transferencias posibles: 0, escalón, …, hasta la mitad de la dotación. */
    public static function levels(array $p): array
    {
        return range(0, intdiv((int) $p['endowment'], 2), (int) $p['step']);
    }

    public static function payoffs(array $p, int $t, int $pts): array
    {
        $ded = min((int) $p['endowment'] - $t, (int) $p['impact'] * $pts);
        return ['dictator' => (int) $p['endowment'] - $t - $ded, 'recipient' => $t, 'third' => (int) $p['third_endowment'] - $pts, 'deduction' => $ded];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => $params['elicitation'] === 'strategy' ? 'both' : 'transfer'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $d = $ctx->memberWithRole('dictator');
        $c = $ctx->memberWithRole('third');
        return match ($ctx->state['stage']) {
            'both' => array_values(array_filter([
                $ctx->decision($d, 'transfer') === null ? [$d, 'transfer'] : null,
                $ctx->decision($c, 'plan') === null ? [$c, 'plan'] : null,
            ])),
            'transfer' => [[$d, 'transfer']],
            'punish' => [[$c, 'punish']],
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        $max = (int) $p['third_endowment'];
        if ($type === 'transfer') {
            $t = filter_var($payload['amount'] ?? null, FILTER_VALIDATE_INT);
            return in_array($t, self::levels($p), true) ? [['amount' => $t], null] : [null, 'Elija una de las transferencias permitidas.'];
        }
        if ($type === 'punish') {
            $v = self::intIn($payload['points'] ?? null, 0, $max);
            return $v === null ? [null, "Los puntos deben estar entre 0 y $max."] : [['points' => $v], null];
        }
        if ($type === 'plan') {
            $plan = [];
            foreach (self::levels($p) as $t) {
                $v = self::intIn($payload['plan'][$t] ?? $payload['plan'][(string) $t] ?? null, 0, $max);
                if ($v === null) {
                    return [null, "Indique de 0 a $max puntos para cada transferencia posible."];
                }
                $plan[(string) $t] = $v;
            }
            return [['plan' => $plan], null];
        }
        return [null, 'Acción desconocida.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return match ($ctx->state['stage']) {
            'both' => $this->pendingActions($ctx) === [] ? ['stage' => 'done'] : $ctx->state,
            'transfer' => ['stage' => 'punish'],
            default => ['stage' => 'done'],
        };
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $d = $ctx->memberWithRole('dictator');
        $r = $ctx->memberWithRole('recipient');
        $c = $ctx->memberWithRole('third');
        $t = (int) $ctx->decision($d, 'transfer')['amount'];
        $plan = $ctx->decision($c, 'plan')['plan'] ?? null;
        $pts = $plan !== null ? (int) $plan[(string) $t] : (int) $ctx->decision($c, 'punish')['points'];
        $pay = self::payoffs($ctx->params, $t, $pts);
        return [
            'payoffs' => [$d => $pay['dictator'], $r => $pay['recipient'], $c => $pay['third']],
            'outcome' => ['transfer' => $t, 'points' => $pts, 'deduction' => $pay['deduction'], 'plan' => $plan, 'rule' => 'third_party'],
        ];
    }

    private const LABELS = ['dictator' => 'Persona A (dictador)', 'recipient' => 'Persona B (receptor)', 'third' => 'Persona C (observador)'];

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $v = [
            'role' => $role, 'role_label' => self::LABELS[$role], 'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'],
            'levels' => self::levels($p), 'endowment' => (int) $p['endowment'], 'third_endowment' => (int) $p['third_endowment'],
            'impact' => (int) $p['impact'], 'unit' => $p['unit'], 'elicitation' => $p['elicitation'],
        ];
        if ($ctx->state['stage'] === 'punish' && $role === 'third') {
            $v['transfer'] = (int) $ctx->decision($ctx->memberWithRole('dictator'), 'transfer')['amount'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $pay = self::payoffs($p, (int) $outcome['transfer'], (int) $outcome['points']);
                $v['outcome'] = ['transfer' => $outcome['transfer'], 'points' => $outcome['points'], 'deduction' => $outcome['deduction'], 'pay' => $pay, 'my_payoff' => $pay[$role]];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return match ($type) {
            'transfer' => (float) $payload['amount'],
            'punish' => (float) $payload['points'],
            default => (float) array_sum($payload['plan'] ?? []) / max(1, count($payload['plan'] ?? [])),
        };
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $role = $ctx->members[$pid];
        $plan = $outcome['plan'] ?? null;
        $isThird = $role === 'third' && is_array($plan);
        return [
            'transfer' => $outcome['transfer'] ?? null,
            'transfer_pct' => isset($outcome['transfer']) ? round($outcome['transfer'] / max(1, (int) $ctx->params['endowment']), 4) : null,
            'points' => $outcome['points'] ?? null,
            'deduction' => $outcome['deduction'] ?? null,
            'plan_mean' => $isThird ? round(array_sum($plan) / count($plan), 4) : null,
            'plan_at_zero' => $isThird ? (int) $plan['0'] : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new ThirdPartyBot($profileKey === 'default' ? 'typical' : $profileKey);
    }

    public function report(array $rows): array
    {
        $groups = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'dictator' && !$r['excluded'] && $r['transfer'] !== null));
        $n = count($groups);
        $levels = $n ? array_values(array_unique(array_map('intval', array_column($groups, 'transfer')))) : [];
        sort($levels);
        // Castigo medio según la transferencia: decisiones reales y, con método de estrategia, planes completos.
        $byT = [];
        foreach ($groups as $g) {
            $byT[(int) $g['transfer']][] = (float) $g['points'];
        }
        ksort($byT);
        $thirds = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'third' && !$r['excluded'] && $r['plan_mean'] !== null));
        $punished = count(array_filter($groups, static fn ($g) => $g['points'] > 0));
        return [
            'kpis' => [
                self::kpi('Grupos', $n, 'grupos × rondas'),
                self::kpi('Transferencia media', $n ? round(array_sum(array_column($groups, 'transfer')) / $n, 1) : '—', 'el reparto igualitario es la mitad de la dotación'),
                self::kpi('Dictadores castigados', ($x = self::pct($punished, $n)) === null ? '—' : $x . ' %', 'recibieron al menos un punto'),
                self::kpi('Castigo planeado ante transferencia 0', $thirds ? round(array_sum(array_column($thirds, 'plan_at_zero')) / count($thirds), 1) : '—', 'puntos (método de estrategia)'),
            ],
            'charts' => [
                ['title' => 'Castigo según la transferencia', 'note' => 'Puntos medios aplicados al dictador para cada transferencia observada. Fehr y Fischbacher (2004) encontraron que el castigo crece cuanto más se aleja la transferencia del reparto igualitario.', 'kind' => 'bar',
                 'labels' => array_map(static fn ($t) => (string) $t, array_keys($byT)), 'series' => [['label' => 'Puntos de castigo', 'data' => array_map(static fn ($v) => round(array_sum($v) / count($v), 2), array_values($byT))]], 'x' => ['title' => 'Transferencia'], 'y' => ['title' => 'Puntos']],
            ],
            'table' => [
                self::stat('Transferencia', array_column($groups, 'transfer')),
                self::stat('Puntos de castigo', array_column($groups, 'points')),
                self::stat('Pago del dictador', array_column($groups, 'payoff')),
            ],
        ];
    }
}
