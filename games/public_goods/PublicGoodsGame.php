<?php
declare(strict_types=1);

namespace RamLab\Games\PublicGoods;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Mecanismo de contribución voluntaria (Isaac & Walker, 1988) con castigo opcional
 * entre pares (Fehr & Gächter, 2000).
 *
 * Etapa 1: π¹ᵢ = E − cᵢ + m·Σc / N.
 * Etapa 2 (opcional): cada punto asignado cuesta k al que castiga y reduce en r al castigado.
 * Regla de RAM LAB: la reducción no deja la ganancia de la etapa 1 por debajo de cero;
 * el costo de castigar se descuenta siempre. Los aportes se muestran con letras anónimas.
 */
final class PublicGoodsGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['multiplier'] >= $p['group_size']) {
            $e['multiplier'] = 'El multiplicador debe ser menor que el número de integrantes; si no, aportar todo conviene individualmente y desaparece el dilema.';
        }
        $p['unit'] = $p['unit'] ?: 'fichas';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return (int) $params['group_size'];
    }

    public function roles(array $params): array
    {
        // Liderazgo con el ejemplo (Güth et al., 2007): la persona líder aporta antes que el resto.
        return !empty($params['leader']) ? array_merge(['leader'], array_fill(0, max(1, (int) $params['group_size'] - 1), 'member')) : ['member'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => !empty($params['leader']) ? 'lead' : 'contribute'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return match ($ctx->state['stage']) {
            'lead'       => [[$ctx->memberWithRole('leader'), 'contribute']],
            'contribute' => $this->allMust($ctx, 'contribute'),
            'punish'     => $this->allMust($ctx, 'punish'),
            default      => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        if ($type === 'contribute') {
            $c = self::intIn($payload['amount'] ?? null, 0, (int) $p['endowment']);
            return $c === null ? [null, "El aporte debe estar entre 0 y {$p['endowment']}."] : [['amount' => $c], null];
        }
        if ($type === 'punish') {
            $in = (array) ($payload['points'] ?? []);
            $clean = [];
            foreach ($ctx->memberIds() as $other) {
                if ($other === $pid) {
                    continue;
                }
                $letter = $ctx->letter($other);
                $v = self::intIn($in[$letter] ?? 0, 0, (int) $p['punish_max']);
                if ($v === null) {
                    return [null, "Los puntos de castigo deben estar entre 0 y {$p['punish_max']}."];
                }
                $clean[$letter] = $v;
            }
            return [['points' => $clean], null];
        }
        return [null, 'Acción desconocida.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $stage = $ctx->state['stage'];
        if ($stage === 'lead') {
            return ['stage' => 'contribute'];
        }
        if ($stage === 'contribute' && $this->allMust($ctx, 'contribute') === []) {
            return ['stage' => $ctx->params['punishment'] ? 'punish' : 'done'];
        }
        if ($stage === 'punish' && $this->allMust($ctx, 'punish') === []) {
            return ['stage' => 'done'];
        }
        return $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    /** Ganancias de la etapa 1 por participante y total del grupo. */
    private static function stage1(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $ids = $ctx->memberIds();
        $contrib = [];
        foreach ($ids as $pid) {
            $contrib[$pid] = (int) $ctx->decision($pid, 'contribute')['amount'];
        }
        $total = array_sum($contrib);
        $share = (float) $p['multiplier'] * $total / count($ids);
        $pay = [];
        foreach ($ids as $pid) {
            $pay[$pid] = (int) $p['endowment'] - $contrib[$pid] + $share;
        }
        return [$contrib, $total, $share, $pay];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        [$contrib, $total, $share, $pay] = self::stage1($ctx);
        $given = array_fill_keys($ctx->memberIds(), 0);
        $received = $given;
        if ($p['punishment']) {
            foreach ($ctx->memberIds() as $pid) {
                foreach ($ctx->decision($pid, 'punish')['points'] as $letter => $pts) {
                    $target = $ctx->memberIds()[ord($letter) - 65];
                    $given[$pid] += $pts;
                    $received[$target] += $pts;
                }
            }
        }
        $final = [];
        foreach ($ctx->memberIds() as $pid) {
            $after = max(0.0, $pay[$pid] - (float) $p['punish_impact'] * $received[$pid]);
            $final[$pid] = round($p['punishment'] ? $after - (float) $p['punish_cost'] * $given[$pid] : $pay[$pid], 2);
        }
        $byLetter = [];
        foreach ($ctx->memberIds() as $pid) {
            $byLetter[$ctx->letter($pid)] = ['contribution' => $contrib[$pid], 'given' => $given[$pid], 'received' => $received[$pid], 'payoff' => $final[$pid]];
        }
        return [
            'payoffs' => $final,
            'outcome' => ['total' => $total, 'share' => round($share, 2), 'members' => $byLetter, 'stage1' => array_map(static fn ($x) => round($x, 2), $pay), 'rule' => $p['punishment'] ? 'vcm_punishment' : 'vcm'],
        ];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'],
            'endowment' => (int) $p['endowment'], 'n' => $n, 'multiplier' => (float) $p['multiplier'],
            'mpcr' => round((float) $p['multiplier'] / $n, 3), 'unit' => $p['unit'], 'me' => $ctx->letter($pid),
            'punishment' => (bool) $p['punishment'], 'punish_max' => (int) $p['punish_max'],
            'punish_cost' => (float) $p['punish_cost'], 'punish_impact' => (float) $p['punish_impact'],
        ];
        if ($d = $ctx->decision($pid, 'contribute')) {
            $v['mine'] = (int) $d['amount'];
        }
        if (!empty($p['leader'])) {
            $lead = $ctx->memberWithRole('leader');
            $v['is_leader'] = $lead === $pid;
            $v['leader_letter'] = $ctx->letter($lead);
            if ($ctx->state['stage'] !== 'lead' && ($ld = $ctx->decision($lead, 'contribute'))) {
                $v['leader_contribution'] = (int) $ld['amount'];
            }
        }
        // En la etapa de castigo se revelan los aportes de la etapa 1 (anónimos).
        if ($ctx->state['stage'] === 'punish') {
            [$contrib, $total, $share, $pay] = self::stage1($ctx);
            $v['others'] = [];
            foreach ($ctx->memberIds() as $other) {
                $v['others'][] = ['letter' => $ctx->letter($other), 'contribution' => $contrib[$other], 'me' => $other === $pid];
            }
            $v['total'] = $total;
            $v['stage1'] = round($pay[$pid], 2);
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $mine = $outcome['members'][$ctx->letter($pid)];
                $o = ['total' => $outcome['total'], 'share' => $outcome['share'], 'my_contribution' => $mine['contribution'],
                      'stage1' => $outcome['stage1'][$pid] ?? null, 'given' => $mine['given'], 'received' => $mine['received'], 'my_payoff' => $mine['payoff']];
                if ($p['info'] === 'individual') {
                    $o['members'] = [];
                    foreach ($outcome['members'] as $letter => $m) {
                        $o['members'][] = ['letter' => $letter, 'contribution' => $m['contribution'], 'received' => $m['received'], 'me' => $letter === $ctx->letter($pid)];
                    }
                }
                $v['outcome'] = $o;
            }
        }
        return $v;
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return $type === 'punish' ? ['points' => []] : ['amount' => intdiv((int) $ctx->params['endowment'], 2)];
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return $type === 'contribute' ? (float) $payload['amount'] : (float) array_sum($payload['points'] ?? []);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $m = $outcome['members'][$ctx->letter($pid)] ?? null;
        $total = $outcome['total'] ?? null;
        // Castigo antisocial (Herrmann, Thöni y Gächter, 2008): puntos dirigidos a quien aportó igual o más.
        $anti = $pro = null;
        if ($p['punishment'] && $m !== null && ($pd = $ctx->decision($pid, 'punish')) !== null) {
            $anti = $pro = 0;
            foreach ($pd['points'] as $letter => $pts) {
                $target = $outcome['members'][$letter]['contribution'] ?? null;
                if ($target === null || $letter === $ctx->letter($pid)) {
                    continue;
                }
                if ($target >= $m['contribution']) {
                    $anti += (int) $pts;
                } else {
                    $pro += (int) $pts;
                }
            }
        }
        return [
            'contribution' => $m['contribution'] ?? null,
            'contribution_pct' => $m === null ? null : round($m['contribution'] / max(1, (int) $p['endowment']), 4),
            'group_total' => $total,
            'others_avg' => $m === null || $n < 2 ? null : round(($total - $m['contribution']) / ($n - 1), 2),
            'payoff_stage1' => $outcome['stage1'][$pid] ?? null,
            'punish_given' => $p['punishment'] ? ($m['given'] ?? null) : null,
            'punish_received' => $p['punishment'] ? ($m['received'] ?? null) : null,
            'group_size' => $n,
            'mpcr' => round((float) $p['multiplier'] / $n, 3),
            'punishment' => (int) $p['punishment'],
            'punish_antisocial' => $anti,
            'punish_prosocial' => $pro,
            'is_leader' => (int) (!empty($p['leader']) && ($ctx->members[$pid] ?? '') === 'leader'),
            'leader_contribution' => !empty($p['leader']) && $m !== null ? ($outcome['members'][$ctx->letter($ctx->memberWithRole('leader'))]['contribution'] ?? null) : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new PublicGoodsBot($profileKey === 'default' ? 'conditional' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['contribution'] !== null));
        $n = count($rows);
        $pct = array_map(static fn ($r) => round($r['contribution_pct'] * 100, 1), $rows);
        $evo = self::byRound($rows, 'contribution_pct', 100);
        $bins = array_fill(0, 11, 0);
        foreach ($rows as $r) {
            $bins[(int) min(10, floor($r['contribution_pct'] * 10))]++;
        }
        $zero = count(array_filter($rows, static fn ($r) => (int) $r['contribution'] === 0));
        $full = count(array_filter($rows, static fn ($r) => (float) $r['contribution_pct'] >= 1));
        $punish = (int) ($rows[0]['punishment'] ?? 0) === 1;
        $kpis = [
            self::kpi('Aporte medio', $pct ? round(array_sum($pct) / $n, 1) . ' %' : '—', '% de la dotación'),
            self::kpi('Aporte nulo', ($a = self::pct($zero, $n)) === null ? '—' : $a . ' %', 'aprovechamiento gratuito'),
            self::kpi('Aporte total', ($b = self::pct($full, $n)) === null ? '—' : $b . ' %', 'toda la dotación'),
        ];
        $leaders = array_values(array_filter($rows, static fn ($r) => (int) ($r['is_leader'] ?? 0) === 1));
        if ($leaders) {
            $fol = array_values(array_filter($rows, static fn ($r) => (int) ($r['is_leader'] ?? 0) === 0));
            $kpis[] = self::kpi('Aporte medio de líderes', round(100 * array_sum(array_column($leaders, 'contribution_pct')) / count($leaders), 1) . ' %', '% de la dotación');
            $kpis[] = self::kpi('Aporte medio de seguidores', $fol ? round(100 * array_sum(array_column($fol, 'contribution_pct')) / count($fol), 1) . ' %' : '—', '% de la dotación');
        }
        if ($punish) {
            $kpis[] = self::kpi('Castigo recibido', round(array_sum(array_column($rows, 'punish_received')) / max(1, $n), 2), 'puntos por integrante y ronda');
            $anti = array_sum(array_map('floatval', array_column($rows, 'punish_antisocial')));
            $all = $anti + array_sum(array_map('floatval', array_column($rows, 'punish_prosocial')));
            $kpis[] = self::kpi('Castigo antisocial', ($c = self::pct($anti, $all)) === null ? '—' : $c . ' %', 'de los puntos, dirigido a quien aportó igual o más');
        }
        $table = [
            self::stat('Aporte (% de la dotación)', $pct),
            self::stat('Ganancia antes del castigo', array_column($rows, 'payoff_stage1')),
            self::stat('Pago final de la ronda', array_column($rows, 'payoff')),
        ];
        if ($punish) {
            $table[] = self::stat('Puntos de castigo asignados', array_column($rows, 'punish_given'));
            $table[] = self::stat('Puntos de castigo recibidos', array_column($rows, 'punish_received'));
            $table[] = self::stat('Castigo antisocial asignado', array_column($rows, 'punish_antisocial'));
            $table[] = self::stat('Castigo a quienes aportaron menos', array_column($rows, 'punish_prosocial'));
        }
        $charts = [];
        if ($leaders) {
            $pts = [];
            foreach ($rows as $r) {
                if ((int) $r['is_leader'] === 0 && $r['leader_contribution'] !== null) {
                    $pts[] = ['x' => (float) $r['leader_contribution'], 'y' => (float) $r['contribution']];
                }
            }
            $charts[] = ['title' => 'Aporte de los seguidores según el aporte del líder', 'note' => 'Cada punto es la decisión de un seguidor en una ronda.', 'kind' => 'scatter',
                'series' => [['label' => 'Seguidores', 'data' => $pts]], 'x' => ['title' => 'Aporte del líder'], 'y' => ['title' => 'Aporte del seguidor', 'min' => 0]];
        }
        return [
            'kpis' => $kpis,
            'charts' => array_merge([
                ['title' => 'Aporte medio por ronda', 'note' => 'Sin castigo, los aportes suelen comenzar en niveles intermedios y descender con la repetición.', 'kind' => 'line',
                 'labels' => $evo['labels'], 'series' => [['label' => 'Aporte (% de la dotación)', 'data' => $evo['data']]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
                ['title' => 'Distribución de los aportes', 'note' => 'Decisiones por tramo de 10 % de la dotación.', 'kind' => 'bar',
                 'labels' => array_map(static fn ($b) => $b === 10 ? '100 %' : ($b * 10) . '–' . ($b * 10 + 9) . ' %', range(0, 10)),
                 'series' => [['label' => 'Decisiones', 'data' => $bins]], 'y' => ['title' => 'Decisiones', 'precision' => 0]],
            ], $charts),
            'table' => $table,
        ];
    }
}
