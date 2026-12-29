<?php
declare(strict_types=1);

namespace RamLab\Games\Hotelling;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Localización de Hotelling (1929) con precio fijo: consumidores uniformes en [0, 100] compran a la
 * empresa más cercana; las que eligen el mismo punto se reparten su tramo en partes iguales.
 * Con dos empresas, el único equilibrio es (50, 50); con cuatro, dos parejas en 25 y 75.
 */
final class HotellingGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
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
        return ['firm'];
    }

    /**
     * Participación (fracción del mercado de 0 a 1) de cada empresa.
     * @param array<int,float> $loc pid => ubicación
     * @return array<int,float>
     */
    public static function shares(array $loc): array
    {
        $points = array_values(array_unique(array_map('floatval', $loc)));
        sort($points);
        $k = count($points);
        $seg = [];
        foreach ($points as $i => $x) {
            $left = $i === 0 ? 0.0 : ($points[$i - 1] + $x) / 2;
            $right = $i === $k - 1 ? 100.0 : ($x + $points[$i + 1]) / 2;
            $seg[(string) $x] = ($right - $left) / 100;
        }
        $count = array_count_values(array_map(static fn ($x) => (string) (float) $x, $loc));
        $out = [];
        foreach ($loc as $pid => $x) {
            $key = (string) (float) $x;
            $out[$pid] = $seg[$key] / $count[$key];
        }
        return $out;
    }

    /** Distancia media que recorre un consumidor hasta la empresa más cercana. */
    public static function meanTravel(array $loc): float
    {
        $points = array_values(array_unique(array_map('floatval', $loc)));
        sort($points);
        $k = count($points);
        $sum = $points[0] ** 2 / 2 + (100 - $points[$k - 1]) ** 2 / 2;
        for ($i = 0; $i < $k - 1; $i++) {
            $sum += ($points[$i + 1] - $points[$i]) ** 2 / 4;
        }
        return $sum / 100;
    }

    /** Mejor ubicación entera frente a las demás (empates: la más cercana al centro). */
    public static function bestReply(array $others): int
    {
        $best = 50;
        $bestShare = -1.0;
        foreach (range(0, 100) as $x) {
            $loc = $others;
            $loc[-1] = $x;
            $s = self::shares($loc)[-1];
            if ($s > $bestShare + 1e-12 || (abs($s - $bestShare) <= 1e-12 && abs($x - 50) < abs($best - 50))) {
                $best = $x;
                $bestShare = $s;
            }
        }
        return $best;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'choose' ? $this->allMust($ctx, 'locate') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $x = $payload['x'] ?? null;
        if (!is_numeric($x) || (int) $x < 0 || (int) $x > 100) {
            return [null, 'Elija una ubicación entre 0 y 100.'];
        }
        return [['x' => (int) $x], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->pendingActions($ctx) === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $loc = [];
        foreach ($ctx->memberIds() as $pid) {
            $loc[$pid] = (int) $ctx->decision($pid, 'locate')['x'];
        }
        $sh = self::shares($loc);
        $pay = [];
        foreach ($sh as $pid => $s) {
            $pay[$pid] = round($s * (int) $ctx->params['consumers'] * (float) $ctx->params['margin'], 2);
        }
        return ['payoffs' => $pay, 'outcome' => ['loc' => $loc, 'shares' => array_map(static fn ($s) => round($s * 100, 4), $sh), 'travel' => round(self::meanTravel($loc), 4), 'rule' => 'hotelling']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'n' => count($ctx->memberIds()), 'me' => $ctx->letter($pid),
            'consumers' => (int) $p['consumers'], 'margin' => (float) $p['margin'], 'unit' => $p['unit'],
        ];
        if (($last = $ctx->lastOf($pid)) && isset($last['outcome']['loc'])) {
            $v['last'] = ['mine' => $last['outcome']['loc'][$pid] ?? null, 'others' => array_values(array_diff_key($last['outcome']['loc'], [$pid => 1])), 'share' => $last['outcome']['shares'][$pid] ?? null];
            if (!$p['show_others']) {
                unset($v['last']['others']);
            }
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $o = ['mine' => $outcome['loc'][$pid], 'share' => $outcome['shares'][$pid], 'my_payoff' => round($outcome['shares'][$pid] / 100 * (int) $p['consumers'] * (float) $p['margin'], 2)];
                if ($p['show_others']) {
                    $o['firms'] = [];
                    foreach ($outcome['loc'] as $q => $x) {
                        $o['firms'][] = ['letter' => $ctx->letter((int) $q), 'x' => $x, 'share' => $outcome['shares'][$q], 'me' => (int) $q === $pid];
                    }
                }
                $v['outcome'] = $o;
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $x = $outcome['loc'][$pid] ?? null;
        return [
            'location' => $x,
            'dist_center' => $x === null ? null : abs($x - 50),
            'share_pct' => $outcome['shares'][$pid] ?? null,
            'market_spread' => isset($outcome['loc']) ? max($outcome['loc']) - min($outcome['loc']) : null,
            'mean_travel' => $outcome['travel'] ?? null,
            'group_size' => count($ctx->memberIds()),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new HotellingBot($profileKey === 'default' ? 'best_reply' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['location'] !== null));
        $n = count($rows);
        $d = self::byRound($rows, 'dist_center');
        $s = self::byRound($rows, 'market_spread');
        $bins = array_fill(0, 10, 0);
        foreach ($rows as $r) {
            $bins[min(9, intdiv((int) $r['location'], 10))]++;
        }
        $labels = array_map(static fn ($i) => ($i * 10) . '–' . ($i === 9 ? 100 : $i * 10 + 9), range(0, 9));
        return [
            'kpis' => [
                self::kpi('Distancia media al centro', $n ? round(array_sum(array_column($rows, 'dist_center')) / $n, 2) : '—', 'con dos empresas, el equilibrio es 0'),
                self::kpi('Ubicaciones en 40–60', $n ? self::pct(count(array_filter($rows, static fn ($r) => abs($r['location'] - 50) <= 10)), $n) . ' %' : '—', 'cerca del centro'),
                self::kpi('Recorrido medio del consumidor', $n ? round(array_sum(array_column($rows, 'mean_travel')) / $n, 2) : '—', 'menor = mejor para los consumidores'),
            ],
            'charts' => [
                ['title' => 'Ubicaciones elegidas', 'kind' => 'bar', 'labels' => $labels, 'series' => [['label' => 'Decisiones', 'data' => $bins]], 'y' => ['min' => 0, 'title' => 'Frecuencia', 'precision' => 0]],
                ['title' => 'Diferenciación por ronda', 'kind' => 'line', 'labels' => $d['labels'], 'series' => [['label' => 'Distancia media al centro', 'data' => $d['data']], ['label' => 'Separación entre extremos', 'data' => $s['data']]], 'y' => ['min' => 0, 'title' => 'Distancia']],
            ],
            'table' => [self::stat('Ubicación', array_column($rows, 'location')), self::stat('Participación (%)', array_column($rows, 'share_pct')), self::stat('Ganancia por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
