<?php
declare(strict_types=1);

namespace RamLab\Games\Risk;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Lista de precios múltiple de Holt y Laury (2002).
 * Fila k (1..10): Opción A paga 2,00 o 1,60; Opción B paga 3,85 o 0,10;
 * la probabilidad del premio alto es k/10 en ambas. Se paga una fila al azar
 * y la lotería se resuelve con un dado de 10 caras (premio alto si dado ≤ k).
 */
final class RiskGame extends BaseGame
{
    public const A = [2.00, 1.60];
    public const B = [3.85, 0.10];

    /** Intervalos CRRA por número de elecciones seguras (Holt & Laury, 2002, tabla 3). */
    public const CRRA = [
        0 => 'r < −0,95', 1 => 'r < −0,95', 2 => '−0,95 < r < −0,49', 3 => '−0,49 < r < −0,15',
        4 => '−0,15 < r < 0,15', 5 => '0,15 < r < 0,41', 6 => '0,41 < r < 0,68', 7 => '0,68 < r < 0,97',
        8 => '0,97 < r < 1,37', 9 => '1,37 < r', 10 => '1,37 < r',
    ];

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
        if ($type !== 'choices') {
            return [null, 'Acción desconocida.'];
        }
        $c = $payload['choices'] ?? null;
        if (!is_array($c) || count($c) !== 10) {
            return [null, 'Debe elegir una opción en cada una de las 10 filas.'];
        }
        $clean = [];
        foreach (array_values($c) as $v) {
            if (!in_array($v, ['A', 'B'], true)) {
                return [null, 'Cada fila debe ser A o B.'];
            }
            $clean[] = $v;
        }
        return [['choices' => $clean], null];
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
        $choices = $ctx->decision($pid, 'choices')['choices'];
        $row = $ctx->prng('row')->int(1, 10);
        $die = $ctx->prng('die')->int(1, 10);
        $opt = $choices[$row - 1];
        $prizes = $opt === 'A' ? self::A : self::B;
        $win = $die <= $row;
        $pay = round(($win ? $prizes[0] : $prizes[1]) * (int) $ctx->params['scale'], 2);
        return [
            'payoffs' => [$pid => $pay],
            'outcome' => ['row' => $row, 'die' => $die, 'option' => $opt, 'high' => $win, 'rule' => 'holt_laury_random_row'] + self::profile($choices),
        ];
    }

    /** Medidas derivadas de la secuencia de elecciones. */
    public static function profile(array $choices): array
    {
        $safe = count(array_filter($choices, static fn ($c) => $c === 'A'));
        // Coherente: A en las primeras filas, B en las restantes, y B en la fila 10 (dominancia).
        $consistent = $safe <= 9 && implode('', $choices) === str_repeat('A', $safe) . str_repeat('B', 10 - $safe);
        return [
            'safe' => $safe,
            'consistent' => $consistent,
            'switch_row' => $consistent ? $safe + 1 : null,
            'crra' => $consistent ? self::CRRA[$safe] : null,
        ];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $s = (int) $ctx->params['scale'];
        $rows = [];
        for ($k = 1; $k <= 10; $k++) {
            $rows[] = ['k' => $k, 'a' => [self::A[0] * $s, self::A[1] * $s], 'b' => [self::B[0] * $s, self::B[1] * $s]];
        }
        $v = ['pending' => $this->myPending($ctx, $pid), 'unit' => $ctx->params['unit'], 'rows' => $rows];
        if ($d = $ctx->decision($pid, 'choices')) {
            $v['mine'] = $d['choices'];
        }
        if ($outcome !== null) {
            $v['outcome'] = empty($outcome['excluded'])
                ? ['row' => $outcome['row'], 'die' => $outcome['die'], 'option' => $outcome['option'], 'high' => $outcome['high'],
                   'payoff' => round((($outcome['option'] === 'A' ? self::A : self::B)[$outcome['high'] ? 0 : 1]) * $s, 2)]
                : ['excluded' => true];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return (float) count(array_filter($payload['choices'] ?? [], static fn ($c) => $c === 'A'));
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $d = $ctx->decision($pid, 'choices');
        $p = $d ? self::profile($d['choices']) : null;
        return [
            'safe_choices'  => $p['safe'] ?? null,
            'switch_row'    => $p['switch_row'] ?? null,
            'consistent'    => $p === null ? null : (int) $p['consistent'],
            'crra_interval' => $p['crra'] ?? null,
            'paid_row'      => $outcome['row'] ?? null,
            'die'           => $outcome['die'] ?? null,
            'chosen'        => $outcome['option'] ?? null,
            'choices'       => $d ? implode('', $d['choices']) : null,
            'scale_factor'  => (int) $ctx->params['scale'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new RiskBot($profileKey === 'default' ? 'neutral' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['safe_choices'] !== null));
        $n = count($rows);
        $dist = array_fill(0, 11, 0);
        $perRow = array_fill(0, 10, 0);
        foreach ($rows as $r) {
            $dist[(int) $r['safe_choices']]++;
            foreach (str_split((string) $r['choices']) as $i => $c) {
                $perRow[$i] += $c === 'A' ? 1 : 0;
            }
        }
        $consistent = array_sum(array_map(static fn ($r) => (int) $r['consistent'], $rows));
        $averse = count(array_filter($rows, static fn ($r) => (int) $r['safe_choices'] >= 5));
        return [
            'kpis' => [
                self::kpi('Elecciones seguras', $n ? round(array_sum(array_column($rows, 'safe_choices')) / $n, 2) : '—', 'promedio de 10 (neutral = 4)'),
                self::kpi('Aversos al riesgo', ($p = self::pct($averse, $n)) === null ? '—' : $p . ' %', '5 o más elecciones seguras'),
                self::kpi('Patrón coherente', ($q = self::pct($consistent, $n)) === null ? '—' : $q . ' %', 'un solo cambio de A a B'),
            ],
            'charts' => [
                ['title' => 'Número de elecciones seguras', 'note' => 'Cuatro elecciones seguras corresponden a la neutralidad ante el riesgo.', 'kind' => 'bar',
                 'labels' => array_map('strval', range(0, 10)), 'series' => [['label' => 'Participantes', 'data' => $dist]],
                 'y' => ['title' => 'Participantes', 'precision' => 0], 'x' => ['title' => 'Elecciones de la opción A']],
                ['title' => 'Proporción que elige la opción segura en cada fila', 'note' => 'Comparada con la predicción de neutralidad ante el riesgo.', 'kind' => 'line',
                 'labels' => array_map(static fn ($k) => "Fila $k", range(1, 10)),
                 'series' => [
                     ['label' => 'Observado (%)', 'data' => array_map(static fn ($v) => $n ? round($v / $n * 100, 1) : null, $perRow)],
                     ['label' => 'Neutral al riesgo (%)', 'data' => [100, 100, 100, 100, 0, 0, 0, 0, 0, 0]],
                 ], 'y' => ['title' => '% que elige A', 'min' => 0, 'max' => 100]],
            ],
            'table' => [
                self::stat('Elecciones seguras (0–10)', array_column($rows, 'safe_choices')),
                self::stat('Fila de cambio (patrones coherentes)', array_values(array_filter(array_column($rows, 'switch_row'), static fn ($v) => $v !== null))),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }
}
