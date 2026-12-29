<?php
declare(strict_types=1);

namespace RamLab\Games\Signaling;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego de señalización en el mercado de trabajo (simulación didáctica inspirada en Spence, 1973).
 * La naturaleza sortea la productividad (alta con probabilidad p_high); la trabajadora la conoce y
 * elige educación e ∈ {0..emax} con costo c_H·e o c_L·e; el empleador ve e y asigna el puesto
 * calificado (salario w_Q) o el no calificado (salario w_U).
 * Hay equilibrio separador si existe un nivel e* con w_Q − c_L·e* ≤ w_U ≤ w_Q − c_H·e*.
 */
final class SignalingGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['cost_low'] <= $p['cost_high']) {
            $e['cost_low'] = 'Estudiar debe costar más a la productividad baja (condición de cruce simple).';
        }
        if (!$e && $p['wage_q'] <= $p['wage_u']) {
            $e['wage_q'] = 'El salario calificado debe ser mayor que el no calificado.';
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
        return ['worker', 'employer'];
    }

    /** Menor educación entera que la productividad baja no imitaría; null si la alta no la aceptaría. */
    public static function separatingLevel(array $p): ?int
    {
        for ($e = 0; $e <= (int) $p['emax']; $e++) {
            $lowMimics = $p['wage_q'] - $p['cost_low'] * $e > $p['wage_u'];
            $highAccepts = $p['wage_q'] - $p['cost_high'] * $e >= $p['wage_u'];
            if (!$lowMimics && $highAccepts) {
                return $e;
            }
        }
        return null;
    }

    /** Puesto que conviene al empleador sin información (solo con la probabilidad inicial). */
    public static function poolingQualified(array $p): bool
    {
        $q = (float) $p['p_high'] * $p['prod_hq'] + (1 - (float) $p['p_high']) * $p['prod_lq'] - $p['wage_q'];
        return $q > $p['prod_u'] - $p['wage_u'];
    }

    public static function payoffs(array $p, bool $high, int $e, bool $qualified): array
    {
        $worker = $p['base'] + ($qualified ? $p['wage_q'] : $p['wage_u']) - ($high ? $p['cost_high'] : $p['cost_low']) * $e;
        $prod = $qualified ? ($high ? $p['prod_hq'] : $p['prod_lq']) : $p['prod_u'];
        $employer = $p['base'] + $prod - ($qualified ? $p['wage_q'] : $p['wage_u']);
        return [(float) $worker, (float) $employer];
    }

    /** Tipo sorteado de la trabajadora (reproducible por grupo y ronda). */
    public static function isHigh(GroupContext $ctx): bool
    {
        return $ctx->state['high'] ?? $ctx->prng('type')->chance((float) $ctx->params['p_high']);
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'educ'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return match ($ctx->state['stage']) {
            'educ' => [[$ctx->memberWithRole('worker'), 'educate']],
            'job' => [[$ctx->memberWithRole('employer'), 'hire']],
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type === 'educate') {
            $e = $payload['level'] ?? null;
            if (!is_numeric($e) || (int) $e < 0 || (int) $e > (int) $ctx->params['emax']) {
                return [null, 'Elija un nivel entre 0 y ' . $ctx->params['emax'] . '.'];
            }
            return [['level' => (int) $e], null];
        }
        $j = $payload['job'] ?? '';
        return in_array($j, ['Q', 'U'], true) ? [['job' => $j], null] : [null, 'Elija un puesto.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type === 'educate') {
            return ['stage' => 'job', 'high' => self::isHigh($ctx)];
        }
        return ['stage' => 'done', 'high' => self::isHigh($ctx)];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $w = $ctx->memberWithRole('worker');
        $m = $ctx->memberWithRole('employer');
        $high = self::isHigh($ctx);
        $e = (int) $ctx->decision($w, 'educate')['level'];
        $q = $ctx->decision($m, 'hire')['job'] === 'Q';
        [$pw, $pm] = self::payoffs($ctx->params, $high, $e, $q);
        return ['payoffs' => [$w => $pw, $m => $pm], 'outcome' => ['high' => $high, 'education' => $e, 'qualified' => $q, 'rule' => 'signaling']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'role' => $role,
            'role_label' => $role === 'worker' ? 'Trabajadora' : 'Empleador',
            'p' => array_intersect_key($p, array_flip(['p_high', 'emax', 'cost_high', 'cost_low', 'wage_q', 'wage_u', 'prod_hq', 'prod_lq', 'prod_u', 'base'])),
            'unit' => $p['unit'],
        ];
        if ($role === 'worker') {
            $v['high'] = self::isHigh($ctx);
        }
        if ($role === 'employer' && $ctx->state['stage'] === 'job') {
            $v['education'] = (int) $ctx->decision($ctx->memberWithRole('worker'), 'educate')['level'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                [$pw, $pm] = self::payoffs($p, $outcome['high'], $outcome['education'], $outcome['qualified']);
                $v['outcome'] = [
                    'education' => $outcome['education'], 'qualified' => $outcome['qualified'],
                    'high' => $role === 'worker' || $p['reveal_type'] ? $outcome['high'] : null,
                    'my_payoff' => $role === 'worker' ? $pw : $pm,
                ];
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        return [
            'is_worker' => (int) ($ctx->members[$pid] === 'worker'),
            'worker_high' => isset($outcome['high']) ? (int) $outcome['high'] : null,
            'education' => $outcome['education'] ?? null,
            'job_qualified' => isset($outcome['qualified']) ? (int) $outcome['qualified'] : null,
            'separating_level' => self::separatingLevel($p),
            'pooling_job_qualified' => (int) self::poolingQualified($p),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new SignalingBot($profileKey === 'default' ? 'separating' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['education'] !== null));
        $wk = array_values(array_filter($rows, static fn ($r) => (int) $r['is_worker'] === 1));
        $em = array_values(array_filter($rows, static fn ($r) => (int) $r['is_worker'] === 0));
        $hi = array_values(array_filter($wk, static fn ($r) => (int) $r['worker_high'] === 1));
        $lo = array_values(array_filter($wk, static fn ($r) => (int) $r['worker_high'] === 0));
        $eH = self::byRound($hi, 'education');
        $eL = self::byRound($lo, 'education');
        $labels = array_values(array_unique(array_merge($eH['labels'], $eL['labels'])));
        sort($labels);
        $align = static function (array $s) use ($labels): array {
            $m = array_combine($s['labels'], $s['data']) ?: [];
            return array_map(static fn ($l) => $m[$l] ?? null, $labels);
        };
        $sep = $rows ? $rows[0]['separating_level'] : null;
        $emax = $rows ? max(array_map('intval', array_column($rows, 'education'))) : 0;
        $byE = [];
        foreach ($em as $r) {
            $byE[(int) $r['education']][] = (int) $r['job_qualified'];
        }
        ksort($byE);
        $sepCount = 0;
        foreach ($wk as $r) {
            $sepCount += $sep !== null && (((int) $r['worker_high'] === 1) === ((int) $r['education'] >= $sep)) ? 1 : 0;
        }
        return [
            'kpis' => [
                self::kpi('Educación media (alta)', $hi ? round(array_sum(array_column($hi, 'education')) / count($hi), 2) : '—', 'nivel separador: ' . ($sep ?? 'no existe')),
                self::kpi('Educación media (baja)', $lo ? round(array_sum(array_column($lo, 'education')) / count($lo), 2) : '—', 'en el equilibrio separador: 0'),
                self::kpi('Decisiones coherentes con la separación', $wk && $sep !== null ? self::pct($sepCount, count($wk)) . ' %' : '—', 'alta ≥ nivel separador; baja por debajo'),
                self::kpi('Puesto calificado', $em ? self::pct(array_sum(array_column($em, 'job_qualified')), count($em)) . ' %' : '—', 'de las asignaciones'),
            ],
            'charts' => [
                ['title' => 'Educación media por tipo y ronda', 'kind' => 'line', 'labels' => $labels,
                    'series' => [['label' => 'Productividad alta', 'data' => $align($eH)], ['label' => 'Productividad baja', 'data' => $align($eL)], ['label' => 'Nivel separador', 'data' => array_fill(0, count($labels), $sep), 'dash' => true]],
                    'y' => ['min' => 0, 'max' => max(1, $emax), 'title' => 'Educación']],
                ['title' => 'Puesto calificado según la educación observada', 'kind' => 'bar', 'labels' => array_map(static fn ($e) => 'e = ' . $e, array_keys($byE)),
                    'series' => [['label' => '% calificado', 'data' => array_map(static fn ($a) => round(100 * array_sum($a) / count($a), 1), array_values($byE))]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']],
            ],
            'table' => [self::stat('Educación (alta)', array_column($hi, 'education')), self::stat('Educación (baja)', array_column($lo, 'education')), self::stat('Pago por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
