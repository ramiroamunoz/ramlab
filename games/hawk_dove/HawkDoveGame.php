<?php
declare(strict_types=1);

namespace RamLab\Games\HawkDove;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego Halcón-Paloma (Maynard Smith y Price, 1973). Con valor V y costo C > V:
 * halcón contra halcón obtiene (V − C)/2; halcón contra paloma, V y 0; paloma contra paloma, V/2.
 * Se suma un monto base para que ningún pago sea negativo. Equilibrios en estrategias puras:
 * (halcón, paloma) y (paloma, halcón); equilibrio simétrico mixto: halcón con probabilidad V/C.
 */
final class HawkDoveGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['cost'] <= $p['value']) {
            $e['cost'] = 'El costo del conflicto debe ser mayor que el valor del recurso; si no, halcón domina y no hay dilema.';
        }
        if (!$e && $p['base'] + ($p['value'] - $p['cost']) / 2 < 0) {
            $e['base'] = 'Con este monto base el pago por conflicto sería negativo: use al menos ' . (int) ceil(($p['cost'] - $p['value']) / 2) . '.';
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

    /** Pago de quien elige $me frente a $other ('H' o 'D'). */
    public static function payoff(array $p, string $me, string $other): float
    {
        $v = (float) $p['value'];
        $c = (float) $p['cost'];
        $x = match ($me . $other) {
            'HH' => ($v - $c) / 2,
            'HD' => $v,
            'DH' => 0.0,
            default => $v / 2,
        };
        return (float) $p['base'] + $x;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'choose' ? $this->allMust($ctx, 'choose') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $c = $payload['choice'] ?? null;
        return in_array($c, ['H', 'D'], true) ? [['choice' => $c], null] : [null, 'Elija halcón o paloma.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->allMust($ctx, 'choose') === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        [$a, $b] = $ctx->memberIds();
        $ca = $ctx->decision($a, 'choose')['choice'];
        $cb = $ctx->decision($b, 'choose')['choice'];
        return [
            'payoffs' => [$a => self::payoff($ctx->params, $ca, $cb), $b => self::payoff($ctx->params, $cb, $ca)],
            'outcome' => ['choices' => [$a => $ca, $b => $cb], 'rule' => 'hawk_dove'],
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
        $matrix = [];
        foreach (['H', 'D'] as $me) {
            foreach (['H', 'D'] as $ot) {
                $matrix[$me . $ot] = [self::payoff($p, $me, $ot), self::payoff($p, $ot, $me)];
            }
        }
        $v = ['pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'matrix' => $matrix, 'unit' => $p['unit']];
        if ($p['show_history'] && ($last = $ctx->lastOf($pid)) && isset($last['outcome']['choices'])) {
            foreach ($last['outcome']['choices'] as $who => $c) {
                if ((int) $who !== $pid) {
                    $v['last_other'] = $c;
                }
            }
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $me = $outcome['choices'][$pid];
                $ot = $outcome['choices'][self::other($ctx, $pid)];
                $v['outcome'] = ['me' => $me, 'other' => $ot, 'my_payoff' => self::payoff($p, $me, $ot), 'other_payoff' => self::payoff($p, $ot, $me)];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return ($payload['choice'] ?? '') === 'H' ? 1.0 : 0.0;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $me = $outcome['choices'][$pid] ?? null;
        $ot = $outcome['choices'][self::other($ctx, $pid)] ?? null;
        $pair = $me === null || $ot === null ? null : (($me === 'H' && $ot === 'H') ? 'HH' : (($me === 'D' && $ot === 'D') ? 'DD' : 'HD'));
        return [
            'hawk' => $me === null ? null : (int) ($me === 'H'),
            'other_hawk' => $ot === null ? null : (int) ($ot === 'H'),
            'outcome' => $pair,
            'value' => (int) $ctx->params['value'],
            'cost' => (int) $ctx->params['cost'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new HawkDoveBot($profileKey === 'default' ? 'mixed' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['hawk'] !== null));
        $n = count($rows);
        $hawks = array_sum(array_column($rows, 'hawk'));
        $vc = $n ? round((float) $rows[0]['value'] / (float) $rows[0]['cost'] * 100, 1) : null;
        $pairs = array_values(array_filter($rows, static fn ($r) => true));
        $freq = ['HH' => 0, 'HD' => 0, 'DD' => 0];
        foreach ($pairs as $r) {
            $freq[$r['outcome']]++;
        }
        $evo = self::byRound($rows, 'hawk', 100);
        return [
            'kpis' => [
                self::kpi('Elecciones', $n, 'participantes × rondas'),
                self::kpi('Eligen halcón', ($a = self::pct($hawks, $n)) === null ? '—' : $a . ' %', $vc === null ? '' : 'equilibrio mixto: ' . $vc . ' %'),
                self::kpi('Conflictos (ambos halcón)', ($b = self::pct($freq['HH'], $n)) === null ? '—' : $b . ' %', 'de las observaciones'),
            ],
            'charts' => [
                ['title' => 'Resultado de las parejas', 'note' => 'Cada observación es una persona en una ronda.', 'kind' => 'bar',
                 'labels' => ['Ambos halcón', 'Halcón y paloma', 'Ambos paloma'], 'series' => [['label' => 'Observaciones', 'data' => array_values($freq)]], 'y' => ['title' => 'Observaciones', 'precision' => 0]],
                ['title' => 'Porcentaje de halcón por ronda', 'note' => 'La línea punteada marca la predicción del equilibrio mixto (V/C).', 'kind' => 'line', 'labels' => $evo['labels'],
                 'series' => [['label' => 'Halcón (%)', 'data' => $evo['data']], ['label' => 'V/C', 'data' => array_fill(0, count($evo['labels']), $vc), 'dash' => true]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => [
                self::stat('Eligió halcón (0/1)', array_column($rows, 'hawk')),
                self::stat('Pago por ronda', array_column($rows, 'payoff')),
            ],
        ];
    }
}
