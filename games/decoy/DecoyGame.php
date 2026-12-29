<?php
declare(strict_types=1);

namespace RamLab\Games\Decoy;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Efecto señuelo o de atracción (Huber, Payne y Puto, 1982). En tres productos, A tiene más calidad
 * y más precio que B. Cada participante ve, por producto y al azar, solo A y B, o además un señuelo
 * dominado por A (peor y más caro que A) o por B. Los estímulos son propios de RAM LAB.
 */
final class DecoyGame extends BaseGame
{
    /** Productos: atributo de calidad (y si más es mejor), precios y calidades de A, B y los señuelos. */
    public const SETS = [
        'internet' => ['name' => 'Plan de internet en el hogar', 'q' => 'Velocidad', 'qu' => 'Mbps', 'up' => true, 'p' => 'Precio mensual',
            'A' => [300, 100], 'B' => [200, 50], 'decoy_a' => [330, 90], 'decoy_b' => [220, 45]],
        'apartment' => ['name' => 'Departamento en alquiler', 'q' => 'Tiempo a la universidad', 'qu' => 'min', 'up' => false, 'p' => 'Alquiler mensual',
            'A' => [2500, 10], 'B' => [1800, 30], 'decoy_a' => [2700, 15], 'decoy_b' => [2000, 35]],
        'phone' => ['name' => 'Teléfono celular', 'q' => 'Duración de la batería', 'qu' => 'horas', 'up' => true, 'p' => 'Precio',
            'A' => [3500, 30], 'B' => [2500, 18], 'decoy_a' => [3800, 27], 'decoy_b' => [2700, 16]],
    ];
    public const CONDS = ['core', 'decoy_a', 'decoy_b'];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function groupSize(array $params): int
    {
        return 1;
    }

    public function roles(array $params): array
    {
        return ['respondent'];
    }

    public static function condition(GroupContext $ctx, int $pid, string $set): string
    {
        $c = $ctx->params['condition'];
        return $c === 'random' ? self::CONDS[Prng::derive($ctx->seed, 'decoy:' . $set . ':' . $pid)->int(0, 2)] : $c;
    }

    /** Opciones que ve el participante en un producto, en orden aleatorio. */
    public static function options(GroupContext $ctx, int $pid, string $set): array
    {
        $s = self::SETS[$set];
        $cond = self::condition($ctx, $pid, $set);
        $opts = [['key' => 'A', 'price' => $s['A'][0], 'q' => $s['A'][1]], ['key' => 'B', 'price' => $s['B'][0], 'q' => $s['B'][1]]];
        if ($cond !== 'core') {
            $opts[] = ['key' => 'D', 'price' => $s[$cond][0], 'q' => $s[$cond][1]];
        }
        return Prng::derive($ctx->seed, 'decoy:order:' . $set . ':' . $pid)->shuffle($opts);
    }

    /** ¿Domina $x a $y? (no peor en ambos atributos y mejor en al menos uno). */
    public static function dominates(array $s, array $x, array $y): bool
    {
        $qBetter = $s['up'] ? $x[1] >= $y[1] : $x[1] <= $y[1];
        $qStrict = $s['up'] ? $x[1] > $y[1] : $x[1] < $y[1];
        return $x[0] <= $y[0] && $qBetter && ($x[0] < $y[0] || $qStrict);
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
        foreach (array_keys(self::SETS) as $set) {
            $valid = array_column(self::options($ctx, $pid, $set), 'key');
            $c = $payload['choices'][$set] ?? null;
            if (!in_array($c, $valid, true)) {
                return [null, 'Elija una opción en cada producto.'];
            }
            $out[$set] = $c;
        }
        return [['choices' => $out], null];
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
        $conds = [];
        foreach (array_keys(self::SETS) as $set) {
            $conds[$set] = self::condition($ctx, $pid, $set);
        }
        return ['payoffs' => [$pid => 0], 'outcome' => ['conds' => $conds, 'choices' => $ctx->decision($pid, 'choices')['choices'], 'rule' => 'decoy']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $sets = [];
        foreach (self::SETS as $k => $s) {
            $sets[] = ['key' => $k, 'name' => $s['name'], 'q' => $s['q'], 'qu' => $s['qu'], 'p' => $s['p'], 'options' => self::options($ctx, $pid, $k)];
        }
        $v = ['pending' => $this->myPending($ctx, $pid), 'currency' => $ctx->params['currency'] ?: 'Bs', 'sets' => $sets];
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['done' => true];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['choices']) ? (float) count(array_filter($payload['choices'], static fn ($x) => $x === 'A')) : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $r = [];
        $dom = 0;
        $nd = 0;
        foreach (array_keys(self::SETS) as $set) {
            $cond = $outcome['conds'][$set] ?? self::condition($ctx, $pid, $set);
            $c = $outcome['choices'][$set] ?? null;
            $r['cond_' . $set] = $cond;
            $r['choice_' . $set] = $c;
            if ($cond !== 'core' && $c !== null) {
                $nd++;
                $dom += $c === ($cond === 'decoy_a' ? 'A' : 'B') ? 1 : 0;
            }
        }
        $r['chose_dominating'] = $outcome ? $dom : null;
        $r['n_with_decoy'] = $outcome ? $nd : null;
        return $r;
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new DecoyBot($profileKey === 'default' ? 'attracted' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['chose_dominating'] !== null));
        $shareA = static function (string $cond) use ($rows): ?float {
            $n = 0;
            $a = 0;
            foreach ($rows as $r) {
                foreach (array_keys(self::SETS) as $set) {
                    if ($r['cond_' . $set] === $cond && $r['choice_' . $set] !== 'D') {
                        $n++;
                        $a += $r['choice_' . $set] === 'A' ? 1 : 0;
                    }
                }
            }
            return $n ? self::pct($a, $n) : null;
        };
        $bySet = [];
        foreach (self::SETS as $k => $s) {
            foreach (self::CONDS as $c) {
                $g = array_filter($rows, static fn ($r) => $r['cond_' . $k] === $c && $r['choice_' . $k] !== 'D');
                $bySet[$c][] = $g ? self::pct(count(array_filter($g, static fn ($r) => $r['choice_' . $k] === 'A')), count($g)) : null;
            }
        }
        $a = $shareA('decoy_a');
        $b = $shareA('decoy_b');
        $decoyPicks = 0;
        $decoyN = 0;
        foreach ($rows as $r) {
            foreach (array_keys(self::SETS) as $set) {
                if ($r['cond_' . $set] !== 'core') {
                    $decoyN++;
                    $decoyPicks += $r['choice_' . $set] === 'D' ? 1 : 0;
                }
            }
        }
        return [
            'kpis' => [
                self::kpi('A elegida con señuelo de A', $a === null ? '—' : $a . ' %', 'entre quienes eligieron A o B'),
                self::kpi('A elegida con señuelo de B', $b === null ? '—' : $b . ' %', 'entre quienes eligieron A o B'),
                self::kpi('Efecto señuelo', $a !== null && $b !== null ? round($a - $b, 1) . ' pp' : '—', 'diferencia entre ambas condiciones'),
                self::kpi('Elecciones del señuelo', $decoyN ? self::pct($decoyPicks, $decoyN) . ' %' : '—', 'una opción dominada no debería elegirse'),
            ],
            'charts' => [
                ['title' => 'Elección de A según la condición', 'note' => 'Porcentaje que elige A entre quienes eligieron A o B. Con preferencias que no dependen del conjunto, las tres barras de cada producto serían iguales.', 'kind' => 'bar',
                    'labels' => array_column(self::SETS, 'name'),
                    'series' => [['label' => 'Sin señuelo', 'data' => $bySet['core']], ['label' => 'Señuelo de A', 'data' => $bySet['decoy_a']], ['label' => 'Señuelo de B', 'data' => $bySet['decoy_b']]], 'y' => ['min' => 0, 'max' => 100, 'title' => '% elige A']],
            ],
            'table' => [self::stat('Elecciones de la opción dominante', array_column($rows, 'chose_dominating')), self::stat('Productos con señuelo', array_column($rows, 'n_with_decoy'))],
        ];
    }
}
