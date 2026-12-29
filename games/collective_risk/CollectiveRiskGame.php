<?php
declare(strict_types=1);

namespace RamLab\Games\CollectiveRisk;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Dilema social de riesgo colectivo (Milinski et al., 2008).
 * Cada integrante recibe una dotación E y, durante R rondas, aporta 0, m/2 o m a una cuenta común.
 * Si al final la cuenta alcanza la meta, cada uno conserva lo que no aportó; si no, con probabilidad p
 * todos pierden lo que conservaban. El pago se acredita en la última ronda (en las anteriores es 0).
 * Diseño original: 6 personas, E = 40, aportes de 0, 2 o 4, 10 rondas, meta de 120 (50 % de la dotación total).
 * Variante de Tavoni et al. (2011): la mitad del grupo («pobre») tiene una dotación menor y, opcionalmente,
 * antes de la primera ronda cada integrante anuncia un aporte total no vinculante (promesa).
 */
final class CollectiveRiskGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['max_give'] % 2 !== 0) {
            $e['max_give'] = 'Use un número par, para que la opción intermedia sea la mitad exacta.';
        }
        if ($p['max_give'] > $p['endowment']) {
            $e['max_give'] = 'El aporte máximo no puede superar la dotación.';
        }
        if (!empty($p['inequality'])) {
            if ($p['group_size'] % 2 !== 0) {
                $e['group_size'] = 'Con desigualdad, el grupo debe tener un número par de integrantes.';
            }
            if ((int) $p['poor_gap'] >= (int) $p['endowment']) {
                $e['poor_gap'] = 'La diferencia debe ser menor que la dotación.';
            }
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return (int) $params['group_size'];
    }

    public function roles(array $params): array
    {
        $n = (int) $params['group_size'];
        return empty($params['inequality']) ? ['player'] : array_merge(array_fill(0, intdiv($n, 2), 'rich'), array_fill(0, intdiv($n, 2), 'poor'));
    }

    /** Dotación según la posición: con desigualdad, la mitad «pobre» recibe E − diferencia. */
    public static function endow(array $p, string $role): int
    {
        return (int) $p['endowment'] - ($role === 'poor' ? (int) $p['poor_gap'] : 0);
    }

    /** Hay etapa de promesas en esta ronda. */
    public static function pledging(GroupContext $ctx): bool
    {
        return !empty($ctx->params['pledge']) && $ctx->roundNo === 1;
    }

    /** Promesas del grupo: de las decisiones de la ronda 1 o del historial. */
    public static function pledges(GroupContext $ctx): array
    {
        $out = [];
        foreach ($ctx->memberIds() as $pid) {
            if ($ctx->roundNo === 1) {
                $d = $ctx->decision($pid, 'pledge');
                if ($d !== null) {
                    $out[$pid] = (int) $d['amount'];
                }
            } else {
                foreach ($ctx->history[$pid] ?? [] as $h) {
                    if ((int) $h['round'] === 1 && isset($h['outcome']['pledges'])) {
                        $pl = $h['outcome']['pledges'];
                        if (isset($pl[$pid]) || isset($pl[(string) $pid])) {
                            $out[$pid] = (int) ($pl[$pid] ?? $pl[(string) $pid]);
                        }
                    }
                }
            }
        }
        return $out;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'give'];
    }

    public static function target(array $p, int $n): int
    {
        $total = $n * (int) $p['endowment'] - (empty($p['inequality']) ? 0 : intdiv($n, 2) * (int) $p['poor_gap']);
        return (int) round($total * (int) $p['target_pct'] / 100);
    }

    /** Aportes anteriores: por participante y por ronda. */
    public static function previous(GroupContext $ctx): array
    {
        $out = [];
        foreach ($ctx->memberIds() as $pid) {
            foreach ($ctx->history[$pid] ?? [] as $h) {
                $c = $h['outcome']['contributions'][$pid] ?? $h['outcome']['contributions'][(string) $pid] ?? 0;
                $out[$pid][(int) $h['round']] = (int) $c;
            }
        }
        return $out;
    }

    private static function totalOf(array $prev, int $pid): int
    {
        return array_sum($prev[$pid] ?? []);
    }

    public function pendingActions(GroupContext $ctx): array
    {
        if ($ctx->state['stage'] !== 'give') {
            return [];
        }
        if (self::pledging($ctx) && ($pl = $this->allMust($ctx, 'pledge')) !== []) {
            return $pl;
        }
        return $this->allMust($ctx, 'give');
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $own = self::endow($ctx->params, $ctx->members[$pid]);
        if ($type === 'pledge') {
            $x = self::intIn($payload['amount'] ?? null, 0, $own);
            return $x === null ? [null, "Indique un total entre 0 y $own."] : [['amount' => $x], null];
        }
        $m = (int) $ctx->params['max_give'];
        $x = self::intIn($payload['amount'] ?? null, 0, $m);
        $left = $own - self::totalOf(self::previous($ctx), $pid);
        if ($type !== 'give' || $x === null || !in_array($x, [0, intdiv($m, 2), $m], true)) {
            return [null, 'Elija 0, ' . intdiv($m, 2) . ' o ' . $m . '.'];
        }
        if ($x > $left) {
            return [null, "Solo le quedan $left en su cuenta."];
        }
        return [['amount' => $x], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'give') === [] && (!self::pledging($ctx) || $this->allMust($ctx, 'pledge') === []) ? 'done' : 'give'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return ['amount' => 0];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $prev = self::previous($ctx);
        $contrib = [];
        foreach ($ctx->memberIds() as $pid) {
            $contrib[$pid] = (int) $ctx->decision($pid, 'give')['amount'];
        }
        $groupTotal = array_sum($contrib);
        foreach ($prev as $rounds) {
            $groupTotal += array_sum($rounds);
        }
        $target = self::target($p, count($contrib));
        $last = $ctx->roundNo >= (int) $p['rounds'];
        $reached = $groupTotal >= $target;
        $disaster = $last && !$reached && $ctx->prng('disaster')->chance((int) $p['risk'] / 100);
        $pay = [];
        foreach ($contrib as $pid => $c) {
            $kept = self::endow($p, $ctx->members[$pid]) - self::totalOf($prev, $pid) - $c;
            $pay[$pid] = $last && !$disaster ? $kept : 0;
        }
        $out = ['contributions' => $contrib, 'group_total' => $groupTotal, 'target' => $target, 'final' => $last,
            'reached' => $reached, 'disaster' => $disaster, 'rule' => 'collective_risk'];
        if (self::pledging($ctx)) {
            $out['pledges'] = self::pledges($ctx);
        }
        return ['payoffs' => $pay, 'outcome' => $out];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $prev = self::previous($ctx);
        $n = count($ctx->memberIds());
        $groupSoFar = 0;
        foreach ($prev as $r) {
            $groupSoFar += array_sum($r);
        }
        $m = (int) $p['max_give'];
        $own = self::endow($p, $ctx->members[$pid]);
        $pl = self::pledges($ctx);
        $v = ['pending' => $this->myPending($ctx, $pid), 'round' => $ctx->roundNo, 'rounds' => (int) $p['rounds'], 'n' => $n,
              'role' => $ctx->members[$pid], 'pledging' => self::pledging($ctx) && $ctx->decision($pid, 'pledge') === null,
              'endowment' => $own, 'left' => $own - self::totalOf($prev, $pid), 'options' => [0, intdiv($m, 2), $m],
              'group_total' => $groupSoFar, 'target' => self::target($p, $n), 'risk' => (int) $p['risk'], 'unit' => $p['unit']];
        if ($p['show_members'] || !empty($p['pledge']) || !empty($p['inequality'])) {
            $rows = [];
            foreach ($ctx->memberIds() as $o) {
                $rows[] = ['label' => $ctx->letter($o), 'me' => $o === $pid, 'by_round' => array_values($prev[$o] ?? []), 'total' => self::totalOf($prev, $o),
                    'role' => $ctx->members[$o], 'pledge' => self::pledging($ctx) && count($pl) < $n ? null : ($pl[$o] ?? null)];
            }
            $v['members'] = $rows;
        }
        if ($d = $ctx->decision($pid, 'give')) {
            $v['mine'] = (int) $d['amount'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $mine = (int) ($outcome['contributions'][$pid] ?? $outcome['contributions'][(string) $pid]);
                $kept = $own - self::totalOf($prev, $pid) - $mine;
                $v['outcome'] = ['mine' => $mine, 'group_total' => $outcome['group_total'], 'target' => $outcome['target'], 'final' => $outcome['final'],
                                 'reached' => $outcome['reached'], 'disaster' => $outcome['disaster'], 'kept' => $kept,
                                 'my_payoff' => $outcome['final'] && !$outcome['disaster'] ? $kept : 0];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['amount']) ? (float) $payload['amount'] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $prev = self::previous($ctx);
        $c = isset($outcome['contributions']) ? (int) ($outcome['contributions'][$pid] ?? $outcome['contributions'][(string) $pid]) : null;
        $final = !empty($outcome['final']);
        return [
            'contribution' => $c,
            'my_total' => $c === null ? null : self::totalOf($prev, $pid) + $c,
            'group_total' => $outcome['group_total'] ?? null,
            'target' => $outcome['target'] ?? self::target($ctx->params, count($ctx->memberIds())),
            'risk' => (int) $ctx->params['risk'],
            'reached' => $final ? (int) $outcome['reached'] : null,
            'disaster' => $final ? (int) $outcome['disaster'] : null,
            'role' => $ctx->members[$pid],
            'endowment' => self::endow($ctx->params, $ctx->members[$pid]),
            'pledge' => empty($ctx->params['pledge']) ? null : (self::pledges($ctx)[$pid] ?? ($outcome['pledges'][$pid] ?? $outcome['pledges'][(string) $pid] ?? null)),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new CollectiveRiskBot($profileKey === 'default' ? 'fair' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['contribution'] !== null));
        $groups = [];
        foreach ($rows as $r) {
            $groups[$r['session'] . ':' . $r['group']][(int) $r['round']] = $r;
        }
        $finals = [];
        $traj = [];
        foreach ($groups as $byRound) {
            ksort($byRound);
            $last = end($byRound);
            if ($last['reached'] !== null) {
                $finals[] = $last;
            }
            foreach ($byRound as $k => $r) {
                $traj[$k][] = (float) $r['group_total'];
            }
        }
        ksort($traj);
        $target = (float) ($rows[0]['target'] ?? 0);
        $R = $traj ? max(array_keys($traj)) : 0;
        $labels = array_map(static fn ($k) => 'Ronda ' . $k, array_keys($traj));
        $evo = self::byRound($rows, 'contribution');
        // Parte justa por persona y ronda: meta / (integrantes × rondas).
        $first = $groups ? reset($groups) : [];
        $nMembers = $first ? count(array_filter($rows, static fn ($r) => $r['session'] . ':' . $r['group'] === array_key_first($groups) && (int) $r['round'] === 1)) : 0;
        $fair = $nMembers && $R ? round($target / ($nMembers * $R), 2) : null;
        $extra = [];
        $finRows = array_values(array_filter($rows, static fn ($r) => $r['reached'] !== null));
        if (array_filter($finRows, static fn ($r) => ($r['role'] ?? null) === 'rich')) {
            $mt = static fn (string $role) => ($g = array_column(array_filter($finRows, static fn ($r) => $r['role'] === $role), 'my_total')) ? round(array_sum($g) / count($g), 1) : '—';
            $extra[] = self::kpi('Aporte total · ricos / pobres', $mt('rich') . ' / ' . $mt('poor'), 'Tavoni et al. (2011): los grupos exitosos igualan las tenencias');
        }
        $pl = array_values(array_filter($finRows, static fn ($r) => ($r['pledge'] ?? null) !== null));
        if ($pl) {
            $extra[] = self::kpi('Promesa media / aporte total medio', round(array_sum(array_column($pl, 'pledge')) / count($pl), 1) . ' / ' . round(array_sum(array_column($pl, 'my_total')) / count($pl), 1), 'por persona');
        }
        return [
            'kpis' => array_merge([
                self::kpi('Grupos que alcanzan la meta', ($a = self::pct(array_sum(array_column($finals, 'reached')), count($finals))) === null ? '—' : $a . ' %', count($finals) . (count($finals) === 1 ? ' grupo' : ' grupos')),
                self::kpi('Aporte medio por ronda', $rows ? round(array_sum(array_column($rows, 'contribution')) / count($rows), 2) : '—', $fair === null ? '' : 'parte justa: ' . $fair),
                self::kpi('Riesgo de pérdida', ($rows[0]['risk'] ?? '—') . ' %', 'si no se alcanza la meta'),
                self::kpi('Pérdidas ocurridas', array_sum(array_column($finals, 'disaster')), 'grupos'),
            ], $extra),
            'charts' => [
                ['title' => 'Cuenta común acumulada por ronda', 'note' => 'Promedio de los grupos. La línea discontinua muestra el camino de la parte justa hacia la meta (Milinski et al., 2008).', 'kind' => 'line',
                 'labels' => $labels, 'series' => [
                     ['label' => 'Acumulado del grupo', 'data' => array_map(static fn ($v) => round(array_sum($v) / count($v), 1), array_values($traj))],
                     ['label' => 'Camino de la parte justa', 'data' => array_map(static fn ($k) => $R ? round($target * $k / $R, 1) : null, array_keys($traj)), 'dash' => true],
                 ], 'y' => ['title' => 'Cuenta común', 'min' => 0]],
                ['title' => 'Aporte medio por ronda', 'note' => 'Promedio de los aportes individuales en cada ronda.', 'kind' => 'line', 'labels' => $evo['labels'], 'series' => [['label' => 'Aporte', 'data' => $evo['data']]], 'y' => ['title' => 'Aporte', 'min' => 0]],
            ],
            'table' => [
                self::stat('Aporte por ronda', array_column($rows, 'contribution')),
                self::stat('Aporte total por persona', array_column(array_filter($rows, static fn ($r) => $r['reached'] !== null), 'my_total')),
                self::stat('Cuenta común final', array_column($finals, 'group_total')),
            ],
        ];
    }
}
