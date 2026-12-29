<?php
declare(strict_types=1);

namespace RamLab\Games\Coordination;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego de esfuerzo mínimo (Van Huyck, Battalio & Beil, 1990).
 * πᵢ = a · min(e) − b · eᵢ + c, con e ∈ {1,…,7} y a > b > 0.
 * Valores por defecto equivalentes a los del estudio original en centavos (0,20; 0,10; 0,60).
 */
final class CoordinationGame extends BaseGame
{
    public const LEVELS = 7;

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!($p['a'] > $p['b'] && $p['b'] > 0)) {
            $e['a'] = 'Debe cumplirse a > b > 0: así todos los perfiles simétricos son equilibrios y el de 7 es el más eficiente.';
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
        return ['player'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'choose' ? $this->allMust($ctx, 'effort') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $e = self::intIn($payload['level'] ?? null, 1, self::LEVELS);
        return ($type !== 'effort' || $e === null) ? [null, 'Elija un esfuerzo entre 1 y 7.'] : [['level' => $e], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'effort') === [] ? 'done' : 'choose'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public static function payoff(array $p, int $min, int $own): int
    {
        return (int) $p['a'] * $min - (int) $p['b'] * $own + (int) $p['c'];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $e = [];
        foreach ($ctx->memberIds() as $pid) {
            $e[$pid] = (int) $ctx->decision($pid, 'effort')['level'];
        }
        $min = min($e);
        $pay = array_map(fn ($x) => self::payoff($ctx->params, $min, $x), $e);
        $byLetter = [];
        foreach ($e as $pid => $x) {
            $byLetter[$ctx->letter($pid)] = $x;
        }
        return ['payoffs' => $pay, 'outcome' => ['min' => $min, 'efforts' => $byLetter, 'rule' => 'min_effort']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $table = [];
        for ($own = self::LEVELS; $own >= 1; $own--) {
            $row = [];
            for ($m = self::LEVELS; $m >= 1; $m--) {
                $row[] = $m > $own ? null : self::payoff($p, $m, $own);
            }
            $table[] = ['own' => $own, 'pay' => $row];
        }
        $v = ['pending' => $this->myPending($ctx, $pid), 'unit' => $p['unit'], 'table' => $table, 'n' => count($ctx->memberIds()), 'me' => $ctx->letter($pid)];
        if ($d = $ctx->decision($pid, 'effort')) {
            $v['mine'] = (int) $d['level'];
        }
        $last = $ctx->lastOf($pid);
        if ($last && !empty($last['outcome']['min'])) {
            $v['last_min'] = (int) $last['outcome']['min'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $mine = (int) $outcome['efforts'][$ctx->letter($pid)];
                $o = ['min' => $outcome['min'], 'mine' => $mine, 'my_payoff' => self::payoff($p, (int) $outcome['min'], $mine)];
                if ($p['feedback'] === 'all') {
                    $o['efforts'] = [];
                    foreach ($outcome['efforts'] as $l => $x) {
                        $o['efforts'][] = ['letter' => $l, 'level' => $x, 'me' => $l === $ctx->letter($pid)];
                    }
                }
                $v['outcome'] = $o;
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $e = isset($outcome['efforts']) ? (int) $outcome['efforts'][$ctx->letter($pid)] : null;
        $all = $outcome['efforts'] ?? [];
        return [
            'effort' => $e,
            'group_min' => $outcome['min'] ?? null,
            'above_min' => $e === null ? null : $e - (int) $outcome['min'],
            'coordinated' => $all ? (int) (count(array_unique($all)) === 1) : null,
            'efficient' => $all ? (int) (min($all) === self::LEVELS) : null,
            'group_n' => count($ctx->memberIds()),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new CoordinationBot($profileKey === 'default' ? 'follower' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['effort'] !== null));
        $n = count($rows);
        $evoE = self::byRound($rows, 'effort');
        $evoM = self::byRound($rows, 'group_min');
        $eff = count(array_filter($rows, static fn ($r) => (int) $r['efficient'] === 1));
        return [
            'kpis' => [
                self::kpi('Esfuerzo medio', $n ? round(array_sum(array_column($rows, 'effort')) / $n, 2) : '—', 'escala 1–7'),
                self::kpi('Mínimo medio del grupo', $n ? round(array_sum(array_column($rows, 'group_min')) / $n, 2) : '—'),
                self::kpi('Coordinación eficiente', ($q = self::pct($eff, $n)) === null ? '—' : $q . ' %', 'decisiones en grupos donde todos eligen 7'),
            ],
            'charts' => [
                ['title' => 'Evolución del esfuerzo', 'note' => 'Esfuerzo medio y mínimo medio del grupo por ronda.', 'kind' => 'line', 'labels' => $evoE['labels'],
                 'series' => [['label' => 'Esfuerzo medio', 'data' => $evoE['data']], ['label' => 'Mínimo medio del grupo', 'data' => $evoM['data']]],
                 'y' => ['title' => 'Esfuerzo', 'min' => 1, 'max' => 7]],
                ['title' => 'Esfuerzos elegidos', 'note' => 'Número de decisiones en cada nivel.', 'kind' => 'bar', 'labels' => array_map('strval', range(1, 7)),
                 'series' => [['label' => 'Decisiones', 'data' => self::freq($rows, 'effort', range(1, 7))]], 'y' => ['title' => 'Decisiones', 'precision' => 0], 'x' => ['title' => 'Esfuerzo']],
            ],
            'table' => [
                self::stat('Esfuerzo', array_column($rows, 'effort')),
                self::stat('Mínimo del grupo', array_column($rows, 'group_min')),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }
}
