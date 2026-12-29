<?php
declare(strict_types=1);

namespace RamLab\Games\Cascades;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Cascadas de información (Bikhchandani, Hirshleifer y Welch, 1992; Anderson y Holt, 1997).
 * Se elige al azar la urna A o B. Cada integrante recibe una bola de esa urna (pista correcta con
 * probabilidad q) y, en un orden sorteado, predice la urna viendo las predicciones anteriores.
 *
 * Referencia bayesiana (pistas simétricas): cada predicción anterior revela una pista mientras la
 * diferencia pública d esté entre −1 y 1; si |d| ≥ 2, hay cascada y las predicciones dejan de
 * informar. Con la propia pista s (±1), se predice A si d + s > 0, B si d + s < 0 y la propia
 * pista si d + s = 0.
 */
final class CascadesGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public static function q(array $p): float
    {
        return match ($p['precision']) { '3/5' => 0.6, '3/4' => 0.75, default => 2 / 3 };
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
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
        return ['stage' => 'guess'];
    }

    public static function urn(GroupContext $ctx): string
    {
        return $ctx->prng('urn')->chance(0.5) ? 'A' : 'B';
    }

    public static function signal(GroupContext $ctx, int $pid): string
    {
        $right = $ctx->prng('signal:' . $pid)->chance(self::q($ctx->params));
        $urn = self::urn($ctx);
        return ($urn === 'A') === $right ? 'a' : 'b';
    }

    /** @return int[] orden de turnos de la ronda */
    public static function order(GroupContext $ctx): array
    {
        return $ctx->prng('order')->shuffle($ctx->memberIds());
    }

    /** Diferencia pública (a favor de A) inferida de una secuencia de predicciones. */
    public static function publicDiff(array $choices): int
    {
        $d = 0;
        foreach ($choices as $c) {
            if (abs($d) >= 2) {
                break;
            }
            $d += $c === 'A' ? 1 : -1;
        }
        return $d;
    }

    public static function bayes(int $d, string $signal): string
    {
        $t = $d + ($signal === 'a' ? 1 : -1);
        return $t > 0 ? 'A' : ($t < 0 ? 'B' : ($signal === 'a' ? 'A' : 'B'));
    }

    /** Predicciones anteriores al participante, en orden. */
    public static function before(GroupContext $ctx, int $pid): array
    {
        $out = [];
        foreach (self::order($ctx) as $o) {
            if ($o === $pid) {
                break;
            }
            $d = $ctx->decision($o, 'guess');
            if ($d !== null) {
                $out[] = $d['urn'];
            }
        }
        return $out;
    }

    public function pendingActions(GroupContext $ctx): array
    {
        if ($ctx->state['stage'] !== 'guess') {
            return [];
        }
        foreach (self::order($ctx) as $pid) {
            if ($ctx->decision($pid, 'guess') === null) {
                return [[$pid, 'guess']];
            }
        }
        return [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $u = $payload['urn'] ?? null;
        return $type === 'guess' && in_array($u, ['A', 'B'], true) ? [['urn' => $u], null] : [null, 'Elija la urna A o la urna B.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->pendingActions($ctx) === [] ? 'done' : 'guess'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $urn = self::urn($ctx);
        $order = self::order($ctx);
        $choices = $signals = $pay = [];
        foreach ($order as $pid) {
            $choices[$pid] = $ctx->decision($pid, 'guess')['urn'];
            $signals[$pid] = self::signal($ctx, $pid);
            $pay[$pid] = $choices[$pid] === $urn ? (int) $ctx->params['prize'] : 0;
        }
        return ['payoffs' => $pay, 'outcome' => ['urn' => $urn, 'order' => $order, 'choices' => $choices, 'signals' => $signals, 'rule' => 'cascades']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $order = self::order($ctx);
        $pos = array_search($pid, $order, true);
        $num = (int) round(self::q($p) * match ($p['precision']) { '3/5' => 5, '3/4' => 4, default => 3 });
        $den = match ($p['precision']) { '3/5' => 5, '3/4' => 4, default => 3 };
        $v = ['pending' => $this->myPending($ctx, $pid), 'signal' => self::signal($ctx, $pid), 'position' => $pos + 1, 'n' => count($order),
              'previous' => self::before($ctx, $pid), 'num' => $num, 'den' => $den, 'prize' => (int) $p['prize'], 'unit' => $p['unit']];
        $done = 0;
        foreach ($order as $o) {
            $done += $ctx->decision($o, 'guess') !== null ? 1 : 0;
        }
        $v['done'] = $done;
        if ($d = $ctx->decision($pid, 'guess')) {
            $v['mine'] = $d['urn'];
        }
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : [
                'urn' => $outcome['urn'], 'mine' => $outcome['choices'][$pid], 'sequence' => array_values(array_map(static fn ($o) => $outcome['choices'][$o], $outcome['order'])),
                'my_payoff' => $outcome['choices'][$pid] === $outcome['urn'] ? (int) $p['prize'] : 0,
            ];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return ($payload['urn'] ?? '') === 'A' ? 1.0 : 0.0;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        if (!isset($outcome['choices'])) {
            return ['precision' => round(self::q($ctx->params), 4), 'position' => null, 'urn' => null, 'signal' => null, 'choice' => null, 'followed_signal' => null,
                    'public_diff' => null, 'bayes_choice' => null, 'bayes_consistent' => null, 'cascade_situation' => null, 'correct' => null];
        }
        $order = array_map('intval', $outcome['order']);
        $pos = array_search($pid, $order, true);
        $prev = [];
        foreach (array_slice($order, 0, $pos) as $o) {
            $prev[] = $outcome['choices'][$o] ?? $outcome['choices'][(string) $o];
        }
        $d = self::publicDiff($prev);
        $s = $outcome['signals'][$pid] ?? $outcome['signals'][(string) $pid];
        $c = $outcome['choices'][$pid] ?? $outcome['choices'][(string) $pid];
        $b = self::bayes($d, $s);
        return [
            'precision' => round(self::q($ctx->params), 4), 'position' => $pos + 1, 'urn' => $outcome['urn'], 'signal' => $s, 'choice' => $c,
            'followed_signal' => (int) (strtoupper($s) === $c), 'public_diff' => $d, 'bayes_choice' => $b, 'bayes_consistent' => (int) ($b === $c),
            'cascade_situation' => (int) (abs($d) >= 2), 'correct' => (int) ($c === $outcome['urn']),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new CascadesBot($profileKey === 'default' ? 'bayes' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['choice'] !== null));
        $n = count($rows);
        $casc = array_values(array_filter($rows, static fn ($r) => (int) $r['cascade_situation'] === 1));
        $contrary = array_values(array_filter($casc, static fn ($r) => strtoupper((string) $r['signal']) !== $r['bayes_choice']));
        $followCasc = count(array_filter($contrary, static fn ($r) => $r['choice'] === $r['bayes_choice']));
        $byPos = [];
        foreach ($rows as $r) {
            $byPos[(int) $r['position']][] = $r;
        }
        ksort($byPos);
        $labels = array_map(static fn ($k) => 'Turno ' . $k, array_keys($byPos));
        $sig = array_map(static fn ($g) => self::pct(array_sum(array_column($g, 'followed_signal')), count($g)), array_values($byPos));
        $cor = array_map(static fn ($g) => self::pct(array_sum(array_column($g, 'correct')), count($g)), array_values($byPos));
        return [
            'kpis' => [
                self::kpi('Siguen su pista', ($a = self::pct(array_sum(array_column($rows, 'followed_signal')), $n)) === null ? '—' : $a . ' %', 'de las predicciones'),
                self::kpi('Coinciden con Bayes', ($b = self::pct(array_sum(array_column($rows, 'bayes_consistent')), $n)) === null ? '—' : $b . ' %', 'predicción bayesiana'),
                self::kpi('Siguen la cascada', ($c = self::pct($followCasc, count($contrary))) === null ? '—' : $c . ' %', count($contrary) . (count($contrary) === 1 ? ' caso' : ' casos') . ' con pista contraria al historial'),
                self::kpi('Aciertos', ($d = self::pct(array_sum(array_column($rows, 'correct')), $n)) === null ? '—' : $d . ' %', 'urna correcta'),
            ],
            'charts' => [
                ['title' => 'Pista propia y aciertos según el turno', 'note' => 'A medida que avanza la secuencia, más personas pueden ignorar su pista y seguir el historial (Anderson y Holt, 1997).', 'kind' => 'bar',
                 'labels' => $labels, 'series' => [['label' => 'Siguen su pista (%)', 'data' => $sig], ['label' => 'Aciertan (%)', 'data' => $cor]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => [
                self::stat('Siguió su pista (1 = sí)', array_column($rows, 'followed_signal')),
                self::stat('Coincide con Bayes (1 = sí)', array_column($rows, 'bayes_consistent')),
                self::stat('En situación de cascada (1 = sí)', array_column($rows, 'cascade_situation')),
                self::stat('Acertó (1 = sí)', array_column($rows, 'correct')),
            ],
        ];
    }
}
