<?php
declare(strict_types=1);

namespace RamLab\Games\Delegation;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego de dictador con delegación y castigo de Bartling y Fischbacher (2012). Cuatro papeles: A elige
 * el reparto justo (5, 5, 5, 5) o el injusto (9, 9, 1, 1) para (A, B, C1, C2), o delega la elección en B.
 * Con castigo, cada receptor declara por el método de la estrategia cuánto castigaría a A, a B y al otro
 * receptor en cada una de las cuatro situaciones posibles (hasta 7 puntos en total, a un costo de 1 punto);
 * luego se sortea cuál receptor castiga y se aplica su estrategia a la situación ocurrida. Ningún pago
 * baja de 0.
 */
final class DelegationGame extends BaseGame
{
    public const SITUATIONS = ['a_fair', 'a_unfair', 'b_fair', 'b_unfair'];
    public const TARGETS = ['A', 'B', 'C'];
    public const MAXP = 7;

    protected function dir(): string
    {
        return __DIR__;
    }

    public function groupSize(array $params): int
    {
        return 4;
    }

    public function roles(array $params): array
    {
        return ['A', 'B', 'C1', 'C2'];
    }

    public static function alloc(string $kind, string $role, int $scale): int
    {
        $fair = $kind === 'fair';
        return $scale * ($fair ? 5 : (in_array($role, ['A', 'B'], true) ? 9 : 1));
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'first'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $out = [];
        if ($ctx->state['stage'] === 'done') {
            return [];
        }
        $a = $ctx->memberWithRole('A');
        $dA = $ctx->decision($a, 'choose');
        if ($dA === null) {
            $out[] = [$a, 'choose'];
        } elseif ($dA['choice'] === 'delegate') {
            $b = $ctx->memberWithRole('B');
            if ($ctx->decision($b, 'choose') === null) {
                $out[] = [$b, 'choose'];
            }
        }
        if (!empty($ctx->params['punishment'])) {
            foreach (['C1', 'C2'] as $r) {
                $c = $ctx->memberWithRole($r);
                if ($ctx->decision($c, 'punish') === null) {
                    $out[] = [$c, 'punish'];
                }
            }
        }
        return $out;
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $role = $ctx->members[$pid];
        if ($type === 'choose') {
            $c = $payload['choice'] ?? '';
            $ok = $role === 'A' ? ['fair', 'unfair', 'delegate'] : ['fair', 'unfair'];
            return in_array($c, $ok, true) ? [['choice' => $c], null] : [null, 'Elija una opción.'];
        }
        $out = [];
        foreach (self::SITUATIONS as $s) {
            $sum = 0;
            foreach (self::TARGETS as $t) {
                $v = self::intIn($payload['plan'][$s][$t] ?? 0, 0, self::MAXP);
                if ($v === null) {
                    return [null, 'Cada castigo debe ser un número entero entre 0 y 7.'];
                }
                $out[$s][$t] = $v;
                $sum += $v;
            }
            if ($sum > self::MAXP) {
                return [null, 'En cada situación puede asignar como máximo 7 puntos de castigo en total.'];
            }
        }
        return [['plan' => $out], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->pendingActions($ctx) === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return $type === 'choose' ? ['choice' => 'fair'] : ['plan' => array_fill_keys(self::SITUATIONS, ['A' => 0, 'B' => 0, 'C' => 0])];
    }

    public static function situation(string $aChoice, ?string $bChoice): string
    {
        return $aChoice === 'delegate' ? 'b_' . $bChoice : 'a_' . $aChoice;
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $sc = (int) $p['scale'];
        $a = $ctx->memberWithRole('A');
        $b = $ctx->memberWithRole('B');
        $aC = $ctx->decision($a, 'choose')['choice'];
        $bC = $aC === 'delegate' ? $ctx->decision($b, 'choose')['choice'] : null;
        $sit = self::situation($aC, $bC);
        $kind = substr($sit, 2);
        $pay = [];
        foreach ($ctx->memberIds() as $pid) {
            $pay[$pid] = self::alloc($kind, $ctx->members[$pid], $sc);
        }
        $punisher = null;
        $recv = array_fill_keys($ctx->memberIds(), 0);
        $plans = [];
        if (!empty($p['punishment'])) {
            $c1 = $ctx->memberWithRole('C1');
            $c2 = $ctx->memberWithRole('C2');
            $plans = [$c1 => $ctx->decision($c1, 'punish')['plan'], $c2 => $ctx->decision($c2, 'punish')['plan']];
            $punisher = $ctx->prng('punisher')->chance(0.5) ? $c1 : $c2;
            $other = $punisher === $c1 ? $c2 : $c1;
            $plan = $plans[$punisher][$sit];
            $tot = array_sum($plan);
            if ($tot > 0) {
                $map = ['A' => $a, 'B' => $b, 'C' => $other];
                foreach ($map as $t => $target) {
                    $d = min($pay[$target], $sc * $plan[$t]);
                    $pay[$target] -= $d;
                    $recv[$target] = $plan[$t];
                }
                $pay[$punisher] = max(0, $pay[$punisher] - $sc);
            }
        }
        return ['payoffs' => array_map('floatval', $pay), 'outcome' => ['a' => $aC, 'b' => $bC, 'situation' => $sit, 'allocation' => $kind, 'punisher' => $punisher,
            'received' => $recv, 'plans' => $plans, 'rule' => 'delegation']];
    }

    private const LABELS = ['A' => 'Persona A (decide o delega)', 'B' => 'Persona B (posible delegado)', 'C1' => 'Persona C1 (receptor)', 'C2' => 'Persona C2 (receptor)'];

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        $p['unit'] = ($p['unit'] ?? '') ?: 'puntos';
        return [$p, $e];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $role = $ctx->members[$pid];
        $sc = (int) $ctx->params['scale'];
        $v = ['pending' => $this->myPending($ctx, $pid), 'role' => $role, 'role_label' => self::LABELS[$role], 'punishment' => !empty($ctx->params['punishment']), 'scale' => $sc, 'unit' => $ctx->params['unit'],
            'fair' => self::alloc('fair', 'A', $sc), 'hi' => self::alloc('unfair', 'A', $sc), 'lo' => self::alloc('unfair', 'C1', $sc)];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $v['outcome'] = ['a' => $outcome['a'], 'b' => $outcome['b'], 'allocation' => $outcome['allocation'], 'punisher_me' => $outcome['punisher'] === $pid,
                    'punished' => $outcome['punisher'] !== null, 'received' => $outcome['received'][$pid] ?? $outcome['received'][(string) $pid] ?? 0,
                    'my_payoff' => self::alloc($outcome['allocation'], $role, $sc)];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['choice']) ? ['fair' => 0.0, 'unfair' => 1.0, 'delegate' => 2.0][$payload['choice']] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $role = $ctx->members[$pid];
        $plan = $outcome['plans'][$pid] ?? $outcome['plans'][(string) $pid] ?? null;
        return [
            'role' => $role,
            'punishment' => (int) !empty($ctx->params['punishment']),
            'delegated' => isset($outcome['a']) ? (int) ($outcome['a'] === 'delegate') : null,
            'allocation' => $outcome['allocation'] ?? null,
            'chooser' => isset($outcome['a']) ? ($outcome['a'] === 'delegate' ? 'B' : 'A') : null,
            'punisher' => $outcome && $outcome['punisher'] !== null ? (int) ((int) $outcome['punisher'] === $pid) : null,
            'received_punishment' => $outcome ? ($outcome['received'][$pid] ?? $outcome['received'][(string) $pid] ?? 0) : null,
            'pun_A_direct_unfair' => $plan['a_unfair']['A'] ?? null,
            'pun_A_delegated_unfair' => $plan['b_unfair']['A'] ?? null,
            'pun_B_delegated_unfair' => $plan['b_unfair']['B'] ?? null,
            'pun_A_direct_fair' => $plan['a_fair']['A'] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new DelegationBot($profileKey === 'default' ? 'strategic' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['allocation'] !== null));
        $as = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'A'));
        $by = static function (array $rs, int $pun) {
            $g = array_values(array_filter($rs, static fn ($r) => (int) $r['punishment'] === $pun));
            return $g ? self::pct(array_sum(array_column($g, 'delegated')), count($g)) : null;
        };
        $cs = array_values(array_filter($rows, static fn ($r) => in_array($r['role'], ['C1', 'C2'], true) && $r['pun_A_direct_unfair'] !== null));
        $m = static fn (string $k) => $cs ? round(array_sum(array_column($cs, $k)) / count($cs), 2) : null;
        $unfair = $as ? self::pct(count(array_filter($as, static fn ($r) => $r['allocation'] === 'unfair')), count($as)) : null;
        $f = static fn ($x, $s = '') => $x === null ? '—' : str_replace('.', ',', (string) $x) . $s;
        return [
            'kpis' => [
                self::kpi('A que delegan · con castigo', $f($by($as, 1), ' %'), 'Bartling y Fischbacher (2012): 56 %'),
                self::kpi('A que delegan · sin castigo', $f($by($as, 0), ' %'), 'Bartling y Fischbacher (2012): 17 %'),
                self::kpi('Repartos injustos', $f($unfair, ' %'), 'de los grupos'),
                self::kpi('Estrategias de castigo', count($cs), 'receptores'),
            ],
            'charts' => [['title' => 'Castigo previsto por los receptores ante un reparto injusto', 'note' => 'Método de la estrategia. Bartling y Fischbacher (2012): A recibió 4,27 puntos si elegía el injusto y 1,31 si delegaba y B lo elegía; B recibió 3,96 en ese caso.', 'kind' => 'bar',
                'labels' => ['A elige el injusto', 'A delega y B elige el injusto'],
                'series' => [['label' => 'Castigo a A', 'data' => [$m('pun_A_direct_unfair'), $m('pun_A_delegated_unfair')]], ['label' => 'Castigo a B', 'data' => [null, $m('pun_B_delegated_unfair')]],
                    ['label' => 'A en el original', 'data' => [4.27, 1.31], 'dash' => true], ['label' => 'B en el original', 'data' => [null, 3.96], 'dash' => true]], 'y' => ['min' => 0, 'max' => 7, 'title' => 'Puntos']]],
            'table' => [self::stat('Castigo a A si elige el injusto', array_column($cs, 'pun_A_direct_unfair')), self::stat('Castigo a A si delega y B elige el injusto', array_column($cs, 'pun_A_delegated_unfair')), self::stat('Castigo a B si elige el injusto por delegación', array_column($cs, 'pun_B_delegated_unfair'))],
        ];
    }
}
