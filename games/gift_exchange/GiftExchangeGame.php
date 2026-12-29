<?php
declare(strict_types=1);

namespace RamLab\Games\GiftExchange;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego de intercambio de regalos (Akerlof, 1982; Fehr, Kirchsteiger y Riedl, 1993), versión bilateral.
 * La empresa ofrece un salario w ∈ [w_min, v] y, opcionalmente, un esfuerzo deseado no vinculante.
 * El trabajador elige el esfuerzo e ∈ {0,1; …; 1} con el costo c(e) de Fehr et al. (1993).
 * Empresa: (v − w)·e. Trabajador: w − c(e) − costo fijo.
 */
final class GiftExchangeGame extends BaseGame
{
    /** Costo del esfuerzo (Fehr et al., 1993). */
    public const COST = ['0.1' => 0, '0.2' => 1, '0.3' => 2, '0.4' => 4, '0.5' => 6, '0.6' => 8, '0.7' => 10, '0.8' => 12, '0.9' => 15, '1.0' => 18];

    protected function dir(): string
    {
        return __DIR__;
    }

    public static function cost(float $e): int
    {
        return self::COST[number_format($e, 1, '.', '')];
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['w_min'] >= $p['v']) {
            $e['w_min'] = 'El salario mínimo debe ser menor que el valor del trabajo.';
        }
        if ($p['w_min'] < $p['fixed_cost']) {
            $e['w_min'] = 'Para evitar pérdidas del trabajador, el salario mínimo debe cubrir el costo fijo.';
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
        return ['employer', 'worker'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'offer'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return match ($ctx->state['stage']) {
            'offer' => [[$ctx->memberWithRole('employer'), 'offer']],
            'effort' => [[$ctx->memberWithRole('worker'), 'effort']],
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        if ($type === 'offer') {
            $w = self::intIn($payload['wage'] ?? null, (int) $p['w_min'], (int) $p['v']);
            if ($w === null) {
                return [null, "El salario debe estar entre {$p['w_min']} y {$p['v']}."];
            }
            $out = ['wage' => $w];
            if ($p['desired']) {
                $d = (float) ($payload['desired'] ?? 0);
                if (!isset(self::COST[number_format($d, 1, '.', '')]) || abs($d * 10 - round($d * 10)) > 1e-6) {
                    return [null, 'Indique el esfuerzo deseado entre 0,1 y 1.'];
                }
                $out['desired'] = round($d, 1);
            }
            return [$out, null];
        }
        $e = (float) ($payload['effort'] ?? 0);
        if ($type !== 'effort' || !isset(self::COST[number_format($e, 1, '.', '')]) || abs($e * 10 - round($e * 10)) > 1e-6) {
            return [null, 'Elija un esfuerzo entre 0,1 y 1.'];
        }
        return [['effort' => round($e, 1)], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $type === 'offer' ? 'effort' : 'done'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return $type === 'offer' ? ['wage' => (int) $ctx->params['w_min'], 'desired' => 0.1] : ['effort' => 0.1];
    }

    public static function payoffs(array $p, int $w, float $e): array
    {
        return ['employer' => round(((int) $p['v'] - $w) * $e, 2), 'worker' => $w - self::cost($e) - (int) $p['fixed_cost']];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $emp = $ctx->memberWithRole('employer');
        $wor = $ctx->memberWithRole('worker');
        $o = $ctx->decision($emp, 'offer');
        $e = (float) $ctx->decision($wor, 'effort')['effort'];
        $pay = self::payoffs($ctx->params, (int) $o['wage'], $e);
        return ['payoffs' => [$emp => $pay['employer'], $wor => $pay['worker']], 'outcome' => [
            'wage' => (int) $o['wage'], 'desired' => $o['desired'] ?? null, 'effort' => $e, 'employer' => $pay['employer'], 'worker' => $pay['worker'], 'rule' => 'gift_exchange',
        ]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $v = ['pending' => $this->myPending($ctx, $pid), 'role' => $role, 'role_label' => $role === 'employer' ? 'Empresa' : 'Trabajador',
              'v' => (int) $p['v'], 'w_min' => (int) $p['w_min'], 'fixed' => (int) $p['fixed_cost'], 'desired_on' => (bool) $p['desired'],
              'costs' => self::COST, 'unit' => $p['unit']];
        $emp = $ctx->memberWithRole('employer');
        if ($o = $ctx->decision($emp, 'offer')) {
            $v['wage'] = (int) $o['wage'];
            $v['desired'] = $o['desired'] ?? null;
        }
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : $outcome + ['my_payoff' => $role === 'employer' ? $outcome['employer'] : $outcome['worker']];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['wage']) ? (float) $payload['wage'] : (isset($payload['effort']) ? (float) $payload['effort'] : null);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $e = $outcome['effort'] ?? null;
        return [
            'wage' => $outcome['wage'] ?? null, 'desired_effort' => $outcome['desired'] ?? null, 'effort' => $e,
            'effort_cost' => $e === null ? null : self::cost((float) $e),
            'employer_payoff' => $outcome['employer'] ?? null, 'worker_payoff' => $outcome['worker'] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new GiftExchangeBot($profileKey === 'default' ? 'reciprocal' : $profileKey);
    }

    public function report(array $rows): array
    {
        // Una fila por pareja: la del trabajador.
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['role'] === 'worker' && $r['effort'] !== null));
        $n = count($rows);
        $pts = array_map(static fn ($r) => ['x' => (float) $r['wage'], 'y' => (float) $r['effort']], $rows);
        $x = array_map('floatval', array_column($rows, 'wage'));
        $y = array_map('floatval', array_column($rows, 'effort'));
        $slope = $line = null;
        if ($n >= 2) {
            $mx = array_sum($x) / $n;
            $my = array_sum($y) / $n;
            $sxx = array_sum(array_map(static fn ($a) => ($a - $mx) ** 2, $x));
            if ($sxx > 0) {
                $slope = array_sum(array_map(static fn ($a, $b) => ($a - $mx) * ($b - $my), $x, $y)) / $sxx;
                $lo = min($x);
                $hi = max($x);
                $line = [['x' => $lo, 'y' => round($my + $slope * ($lo - $mx), 3)], ['x' => $hi, 'y' => round($my + $slope * ($hi - $mx), 3)]];
            }
        }
        $evoW = self::byRound($rows, 'wage');
        $evoE = self::byRound($rows, 'effort');
        $series = [['label' => 'Parejas', 'data' => $pts]];
        if ($line) {
            $series[] = ['label' => 'Recta de mínimos cuadrados (descriptiva)', 'data' => $line, 'line' => true, 'dash' => true];
        }
        return [
            'kpis' => [
                self::kpi('Salario medio', $n ? round(array_sum($x) / $n, 1) : '—', 'equilibrio con egoísmo: el mínimo'),
                self::kpi('Esfuerzo medio', $n ? round(array_sum($y) / $n, 2) : '—', 'equilibrio con egoísmo: 0,1'),
                self::kpi('Esfuerzo mínimo', ($a = self::pct(count(array_filter($y, static fn ($e) => $e < 0.15)), $n)) === null ? '—' : $a . ' %', 'de los trabajadores'),
                self::kpi('Pendiente esfuerzo/salario', $slope === null ? '—' : round($slope * 10, 3), 'cambio de esfuerzo por cada 10 de salario'),
            ],
            'charts' => [
                ['title' => 'Esfuerzo según el salario', 'note' => 'Cada punto es una pareja. Una pendiente positiva indica reciprocidad: salarios más altos reciben más esfuerzo (Fehr et al., 1993).', 'kind' => 'scatter',
                 'x' => ['title' => 'Salario'], 'y' => ['title' => 'Esfuerzo', 'min' => 0, 'max' => 1], 'series' => $series],
                ['title' => 'Salario y esfuerzo por ronda', 'note' => 'Promedios por ronda.', 'kind' => 'line', 'labels' => $evoW['labels'],
                 'series' => [['label' => 'Salario', 'data' => $evoW['data']], ['label' => 'Esfuerzo × 100', 'data' => array_map(static fn ($e) => round($e * 100, 1), $evoE['data']), 'axis' => 'y2']],
                 'y' => ['title' => 'Salario'], 'y2' => ['title' => 'Esfuerzo × 100', 'min' => 0, 'max' => 100]],
            ],
            'table' => [
                self::stat('Salario', $x),
                self::stat('Esfuerzo', $y),
                self::stat('Ganancia de la empresa', array_column($rows, 'employer_payoff')),
                self::stat('Ganancia del trabajador', array_column($rows, 'worker_payoff')),
            ],
        ];
    }
}
