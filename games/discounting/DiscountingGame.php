<?php
declare(strict_types=1);

namespace RamLab\Games\Discounting;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Listas de precios múltiples para preferencias temporales (Coller y Williams, 1999).
 * Cada fila: el monto M en una fecha cercana o M × factor en una fecha posterior.
 * Con dos listas (hoy frente a hoy + espera, y con espera previa), elegir esperar más tarde
 * en la lista que empieza hoy indica sesgo del presente (Frederick et al., 2002; Meier y Sprenger, 2010).
 * Las elecciones son hipotéticas: la plataforma no puede hacer pagos diferidos.
 */
final class DiscountingGame extends BaseGame
{
    public const FACTORS = [1.00, 1.02, 1.05, 1.08, 1.10, 1.15, 1.20, 1.30, 1.50, 1.75, 2.00];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        $p['unit'] = $p['unit'] ?: 'Bs';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 1;
    }

    public function roles(array $params): array
    {
        return ['decider'];
    }

    public static function lists(array $p): array
    {
        $rows = array_map(static fn ($f) => ['f' => $f, 'later' => (int) round($p['amount'] * $f)], self::FACTORS);
        $out = ['now' => ['early' => 'hoy', 'late' => self::days((int) $p['delay_days']), 'rows' => $rows]];
        if ($p['design'] === 'double') {
            $m = (int) $p['front_months'];
            $out['future'] = ['early' => 'dentro de ' . $m . ' ' . ($m === 1 ? 'mes' : 'meses'), 'late' => 'dentro de ' . $m . ' ' . ($m === 1 ? 'mes' : 'meses') . ' y ' . (int) $p['delay_days'] . ' días', 'rows' => $rows];
        }
        return $out;
    }

    private static function days(int $d): string
    {
        return 'dentro de ' . $d . ' ' . ($d === 1 ? 'día' : 'días');
    }

    /**
     * Medidas de una lista: elecciones 'E' (cercano) o 'L' (posterior) por fila.
     * @return array{switch: int, factor: ?float, never: bool, monotone: bool}
     */
    public static function measure(array $choices): array
    {
        $first = 0;
        foreach ($choices as $i => $c) {
            if ($c === 'L') {
                $first = $i + 1;
                break;
            }
        }
        $changes = 0;
        for ($i = 1; $i < count($choices); $i++) {
            $changes += $choices[$i] !== $choices[$i - 1] ? 1 : 0;
        }
        $monotone = $changes === 0 || ($changes === 1 && $choices[0] === 'E');
        if ($first === 0) {
            return ['switch' => 0, 'factor' => null, 'never' => true, 'monotone' => $monotone];
        }
        // Indiferencia en el punto medio entre la última fila «cercano» y la primera «posterior».
        $f = $first === 1 ? self::FACTORS[0] : (self::FACTORS[$first - 2] + self::FACTORS[$first - 1]) / 2;
        return ['switch' => $first, 'factor' => round($f, 4), 'never' => false, 'monotone' => $monotone];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'choose' ? $this->allMust($ctx, 'choices') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $out = [];
        foreach (array_keys(self::lists($ctx->params)) as $k) {
            $c = array_values((array) ($payload[$k] ?? []));
            if (count($c) !== count(self::FACTORS) || array_diff($c, ['E', 'L'])) {
                return [null, 'Elija una opción en todas las filas.'];
            }
            $out[$k] = $c;
        }
        return [$out, null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => 'done'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        return ['payoffs' => [$pid => 0], 'outcome' => ['choices' => $ctx->decision($pid, 'choices'), 'rule' => 'discounting_' . $ctx->params['design']]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'amount' => (int) $p['amount'], 'unit' => $p['unit'], 'lists' => self::lists($p)];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $m = self::measure($outcome['choices']['now']);
                $v['outcome'] = ['factor' => $m['factor'], 'never' => $m['never'], 'delay' => (int) $p['delay_days'],
                    'future' => isset($outcome['choices']['future']) ? self::measure($outcome['choices']['future'])['factor'] : null];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['now']) ? (float) self::measure($payload['now'])['switch'] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $double = $p['design'] === 'double';
        $base = ['design' => $p['design'], 'delay_days' => (int) $p['delay_days']];
        $c = $outcome['choices'] ?? null;
        $now = $c ? self::measure($c['now']) : null;
        $r = [
            'switch_row' => $now['switch'] ?? null,
            'indiff_factor' => $now['factor'] ?? null,
            'rate_period' => isset($now['factor']) ? round(($now['factor'] - 1) * 100, 2) : null,
            'rate_annual' => isset($now['factor']) ? round(($now['factor'] ** (365 / (int) $p['delay_days']) - 1) * 100, 2) : null,
            'never_waits' => $now ? (int) $now['never'] : null,
            'consistent' => $now ? (int) $now['monotone'] : null,
        ];
        if ($double) {
            $fut = $c ? self::measure($c['future']) : null;
            $r['consistent'] = $now ? (int) ($now['monotone'] && $fut['monotone']) : null;
            // Una lista sin «esperar» cuenta como la fila 12 (más impaciente que cualquier cambio).
            $sn = $now ? ($now['switch'] ?: count(self::FACTORS) + 1) : null;
            $sf = $fut ? ($fut['switch'] ?: count(self::FACTORS) + 1) : null;
            $r += [
                'switch_row_future' => $fut['switch'] ?? null,
                'indiff_factor_future' => $fut['factor'] ?? null,
                'present_biased' => $c ? (int) ($sn > $sf) : null,
                'future_biased' => $c ? (int) ($sn < $sf) : null,
            ];
        }
        return $base + $r;
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new DiscountingBot($profileKey === 'default' ? 'present_biased' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['switch_row'] !== null));
        $n = count($rows);
        $double = $n && $rows[0]['design'] === 'double';
        $waitShare = static function (array $rows, string $col): array {
            $out = [];
            foreach (array_keys(self::FACTORS) as $i) {
                $out[] = $rows ? self::pct(count(array_filter($rows, static fn ($r) => (int) $r[$col] > 0 && (int) $r[$col] <= $i + 1)), count($rows)) : null;
            }
            return $out;
        };
        $labels = array_map(static fn ($f) => '+' . round(($f - 1) * 100) . ' %', self::FACTORS);
        $series = [['label' => $double ? 'Espera desde hoy' : 'Elige esperar', 'data' => $waitShare($rows, 'switch_row')]];
        $kpis = [
            self::kpi('Factor de indiferencia (mediana)', $n ? self::stat('', array_filter(array_column($rows, 'indiff_factor'), static fn ($x) => $x !== null))['median'] ?? '—' : '—', 'monto posterior / monto cercano'),
            self::kpi('Nunca espera', $n ? self::pct(array_sum(array_column($rows, 'never_waits')), $n) . ' %' : '—', 'ni siquiera por el doble'),
            self::kpi('Elecciones monótonas', $n ? self::pct(array_sum(array_column($rows, 'consistent')), $n) . ' %' : '—', ''),
        ];
        if ($double) {
            $series[] = ['label' => 'Espera con espera previa', 'data' => $waitShare($rows, 'switch_row_future')];
            array_unshift($kpis, self::kpi('Con sesgo del presente', self::pct(array_sum(array_column($rows, 'present_biased')), $n) . ' %', 'más impacientes cuando la espera empieza hoy'),
                self::kpi('Con sesgo hacia el futuro', self::pct(array_sum(array_column($rows, 'future_biased')), $n) . ' %', ''));
        }
        return [
            'kpis' => $kpis,
            'charts' => [['title' => 'Porcentaje que elige esperar según el aumento ofrecido', 'note' => 'Proporción acumulada de participantes que ya eligieron esperar en esa fila o antes.', 'kind' => 'line', 'labels' => $labels, 'series' => $series, 'y' => ['min' => 0, 'max' => 100, 'title' => '%']]],
            'table' => array_values(array_filter([self::stat('Factor de indiferencia (desde hoy)', array_column($rows, 'indiff_factor')), $double ? self::stat('Factor de indiferencia (con espera previa)', array_column($rows, 'indiff_factor_future')) : null, self::stat('Tasa anual equivalente (%)', array_column($rows, 'rate_annual'))])),
        ];
    }
}
