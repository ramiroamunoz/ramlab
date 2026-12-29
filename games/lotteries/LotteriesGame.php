<?php
declare(strict_types=1);

namespace RamLab\Games\Lotteries;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Baterías de elecciones binarias entre loterías:
 *  - Allais: problemas 1–4 de Kahneman y Tversky (1979), consecuencia común y razón común.
 *  - Aversión a la pérdida: seis loterías 50/50 de ganar 6 o perder 2…7 (Gächter, Johnson y Herrmann, 2022).
 *  - Ellsberg (1961): urna conocida frente a desconocida (dos colores) y urna de tres colores.
 * Las elecciones son hipotéticas salvo que se active el pago de una elección sorteada.
 */
final class LotteriesGame extends BaseGame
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
        return 1;
    }

    public function roles(array $params): array
    {
        return ['decider'];
    }

    /**
     * Elecciones de cada tarea. Cada opción: label y outcomes [[resultado, probabilidad], …]
     * (en Ellsberg, la apuesta: urna y colores ganadores).
     */
    public static function items(string $task): array
    {
        return match ($task) {
            'loss' => array_map(static fn ($k) => [
                'id' => 'L' . $k,
                'A' => ['label' => 'Aceptar', 'outcomes' => [[6, 0.5], [-$k, 0.5]]],
                'B' => ['label' => 'Rechazar', 'outcomes' => [[0, 1.0]]],
            ], range(2, 7)),
            'ellsberg' => [
                ['id' => 'E1', 'A' => ['label' => 'Rojo en la urna conocida', 'bet' => ['urn' => 'known', 'win' => ['red']]], 'B' => ['label' => 'Rojo en la urna desconocida', 'bet' => ['urn' => 'unknown', 'win' => ['red']]]],
                ['id' => 'E2', 'A' => ['label' => 'Negro en la urna conocida', 'bet' => ['urn' => 'known', 'win' => ['black']]], 'B' => ['label' => 'Negro en la urna desconocida', 'bet' => ['urn' => 'unknown', 'win' => ['black']]]],
                ['id' => 'E3', 'A' => ['label' => 'Rojo (I)', 'bet' => ['urn' => 'three', 'win' => ['red']]], 'B' => ['label' => 'Negro (II)', 'bet' => ['urn' => 'three', 'win' => ['black']]]],
                ['id' => 'E4', 'A' => ['label' => 'Rojo o amarillo (III)', 'bet' => ['urn' => 'three', 'win' => ['red', 'yellow']]], 'B' => ['label' => 'Negro o amarillo (IV)', 'bet' => ['urn' => 'three', 'win' => ['black', 'yellow']]]],
            ],
            default => [
                ['id' => 'P1', 'A' => ['label' => 'A', 'outcomes' => [[2500, 0.33], [2400, 0.66], [0, 0.01]]], 'B' => ['label' => 'B', 'outcomes' => [[2400, 1.0]]]],
                ['id' => 'P2', 'A' => ['label' => 'C', 'outcomes' => [[2500, 0.33], [0, 0.67]]], 'B' => ['label' => 'D', 'outcomes' => [[2400, 0.34], [0, 0.66]]]],
                ['id' => 'P3', 'A' => ['label' => 'A', 'outcomes' => [[4000, 0.8], [0, 0.2]]], 'B' => ['label' => 'B', 'outcomes' => [[3000, 1.0]]]],
                ['id' => 'P4', 'A' => ['label' => 'C', 'outcomes' => [[4000, 0.2], [0, 0.8]]], 'B' => ['label' => 'D', 'outcomes' => [[3000, 0.25], [0, 0.75]]]],
            ],
        };
    }

    public static function expectedValue(array $outcomes): float
    {
        return array_sum(array_map(static fn ($o) => $o[0] * $o[1], $outcomes));
    }

    /** Composición de las urnas de Ellsberg, fija para todo el experimento (semilla). */
    public static function urns(int $seed): array
    {
        return [
            'unknown_red' => Prng::derive($seed, 'ellsberg:unknown')->int(0, 100),
            'three_black' => Prng::derive($seed, 'ellsberg:three')->int(0, 60),
        ];
    }

    /** Color sacado de una urna para un participante. */
    public static function draw(string $urn, array $urns, Prng $prng): string
    {
        return match ($urn) {
            'known' => $prng->int(1, 100) <= 50 ? 'red' : 'black',
            'unknown' => $prng->int(1, 100) <= $urns['unknown_red'] ? 'red' : 'black',
            default => (static function () use ($prng, $urns) {
                $b = $prng->int(1, 90);
                return $b <= 30 ? 'red' : ($b <= 30 + $urns['three_black'] ? 'black' : 'yellow');
            })(),
        };
    }

    public static function order(GroupContext $ctx, int $pid): array
    {
        $ids = array_column(self::items($ctx->params['task']), 'id');
        return $ctx->params['shuffle'] ? Prng::derive($ctx->seed, 'lot:order:' . $pid)->shuffle($ids) : $ids;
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
        $given = (array) ($payload['choices'] ?? []);
        foreach (self::items($ctx->params['task']) as $it) {
            $c = $given[$it['id']] ?? null;
            if (!in_array($c, ['A', 'B'], true)) {
                return [null, 'Responda todas las elecciones.'];
            }
            $out[$it['id']] = $c;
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
        $p = $ctx->params;
        $pid = $ctx->memberIds()[0];
        $choices = $ctx->decision($pid, 'choices')['choices'];
        $outcome = ['task' => $p['task'], 'choices' => $choices, 'rule' => 'lotteries_' . $p['task']];
        $pay = 0.0;
        if ($p['pay']) {
            $items = self::items($p['task']);
            $prng = $ctx->prng('pay');
            $it = $items[$prng->int(0, count($items) - 1)];
            $opt = $it[$choices[$it['id']]];
            if ($p['task'] === 'ellsberg') {
                $ball = self::draw($opt['bet']['urn'], self::urns($ctx->seed), $prng);
                $x = in_array($ball, $opt['bet']['win'], true) ? (int) $p['prize'] : 0;
                $outcome['ball'] = $ball;
            } else {
                $u = $prng->float();
                $acc = 0.0;
                $x = end($opt['outcomes'])[0];
                foreach ($opt['outcomes'] as [$v, $q]) {
                    $acc += $q;
                    if ($u < $acc) {
                        $x = $v;
                        break;
                    }
                }
            }
            $outcome += ['paid_item' => $it['id'], 'paid_option' => $choices[$it['id']], 'paid_outcome' => $x];
            $pay = round((int) $p['base'] + $x * (float) $p['scale'], 2);
        }
        return ['payoffs' => [$pid => $pay], 'outcome' => $outcome];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $byId = array_column(self::items($p['task']), null, 'id');
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'task' => $p['task'], 'pay' => (bool) $p['pay'], 'unit' => $p['unit'],
            'scale' => (float) $p['scale'], 'base' => (int) $p['base'], 'prize' => (int) $p['prize'],
            'items' => array_map(static fn ($id) => $byId[$id], self::order($ctx, $pid)),
        ];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $o = ['pay' => (bool) $p['pay']];
                if ($p['pay']) {
                    $it = $byId[$outcome['paid_item']];
                    $o += ['item' => $outcome['paid_item'], 'option' => $it[$outcome['paid_option']]['label'], 'result' => $outcome['paid_outcome'],
                        'ball' => $outcome['ball'] ?? null, 'my_payoff' => round((int) $p['base'] + $outcome['paid_outcome'] * (float) $p['scale'], 2)];
                }
                $v['outcome'] = $o;
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        $c = $payload['choices'] ?? [];
        return $c ? (float) count(array_filter($c, static fn ($x) => $x === 'B')) : null;
    }

    /** Variables propias de cada tarea a partir de las elecciones. */
    public static function measures(string $task, array $c): array
    {
        if ($task === 'loss') {
            $acc = [];
            foreach (range(2, 7) as $k) {
                $acc[$k] = ($c['L' . $k] ?? null) === 'A';
            }
            $max = 0;
            foreach ($acc as $k => $a) {
                if ($a) {
                    $max = $k;
                }
            }
            // Monótona: acepta todas hasta cierta pérdida y rechaza todas las siguientes.
            $switches = 0;
            $prev = true;
            foreach ($acc as $a) {
                if ($a !== $prev) {
                    $switches++;
                }
                $prev = $a;
            }
            return [
                'la_accepted' => count(array_filter($acc)),
                'la_max_loss' => $max,
                'la_consistent' => (int) ($switches <= 1),
                'la_lambda_upper' => $max > 0 ? round(6 / $max, 4) : null,
                'la_averse' => (int) !$acc[5],
            ];
        }
        if ($task === 'ellsberg') {
            $r = ($c['E1'] ?? '') === 'A';
            $b = ($c['E2'] ?? '') === 'A';
            $i = ($c['E3'] ?? '') === 'A';
            $iv = ($c['E4'] ?? '') === 'B';
            return [
                'ell_red_known' => (int) $r, 'ell_black_known' => (int) $b,
                'ambiguity_averse' => (int) ($r && $b), 'ambiguity_seeking' => (int) (!$r && !$b),
                'ell3_red' => (int) $i, 'ell4_black_yellow' => (int) $iv, 'ellsberg_pattern' => (int) ($i && $iv),
            ];
        }
        $b1 = ($c['P1'] ?? '') === 'B';
        $d2 = ($c['P2'] ?? '') === 'B';
        $b3 = ($c['P3'] ?? '') === 'B';
        $d4 = ($c['P4'] ?? '') === 'B';
        return [
            'allais_p1_sure' => (int) $b1, 'allais_p2_d' => (int) $d2, 'allais_p3_sure' => (int) $b3, 'allais_p4_d' => (int) $d4,
            'common_consequence_violation' => (int) ($b1 && !$d2), 'common_ratio_violation' => (int) ($b3 && !$d4),
        ];
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $task = $ctx->params['task'];
        $base = ['task' => $task];
        if (!isset($outcome['choices'])) {
            $keys = array_column(array_filter($this->variableDictionary(), static fn ($v) => ($v['task'] ?? null) === $task), 'code');
            return $base + array_fill_keys($keys, null) + ['paid_item' => null, 'paid_outcome' => null];
        }
        return $base + self::measures($task, $outcome['choices']) + ['paid_item' => $outcome['paid_item'] ?? null, 'paid_outcome' => $outcome['paid_outcome'] ?? null];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new LotteriesBot($profileKey === 'default' ? 'prospect' : $profileKey);
    }

    private static function share(array $rows, string $col): ?float
    {
        $v = array_values(array_filter(array_column($rows, $col), static fn ($x) => $x !== null));
        return $v ? self::pct(array_sum($v), count($v)) : null;
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $task = $rows[0]['task'] ?? 'allais';
        $n = count($rows);
        $s = fn (string $c) => self::share($rows, $c);
        if ($task === 'loss') {
            $dist = array_fill(0, 7, 0);
            foreach ($rows as $r) {
                if ($r['la_max_loss'] !== null) {
                    $dist[min(6, max(0, (int) $r['la_max_loss'] - 1))]++;
                }
            }
            $acc = [];
            foreach (range(2, 7) as $k) {
                $acc[] = $n ? self::pct(count(array_filter($rows, static fn ($r) => $r['la_max_loss'] !== null && (int) $r['la_consistent'] === 1 && (int) $r['la_max_loss'] >= $k)), $n) : null;
            }
            return [
                'kpis' => [
                    self::kpi('Con aversión a la pérdida', ($s('la_averse') ?? '—') . ' %', 'rechazan la lotería con pérdida de 5 · Gächter et al. (2022): 71 %'),
                    self::kpi('Loterías aceptadas (media)', $n ? round(array_sum(array_column($rows, 'la_accepted')) / $n, 2) : '—', 'de 6'),
                    self::kpi('Elecciones monótonas', ($s('la_consistent') ?? '—') . ' %', 'un solo cambio de aceptar a rechazar'),
                    self::kpi('Participantes', $n, ''),
                ],
                'charts' => [
                    ['title' => 'Aceptación de cada lotería (50 % ganar 6 / 50 % perder…)', 'note' => 'Porcentaje que acepta cada lotería, entre quienes eligieron de forma monótona. Con neutralidad ante el riesgo se aceptarían todas hasta perder 6.', 'kind' => 'bar',
                        'labels' => array_map(static fn ($k) => 'Perder ' . $k, range(2, 7)), 'series' => [['label' => '% acepta', 'data' => $acc]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']],
                ],
                'table' => [self::stat('Loterías aceptadas', array_column($rows, 'la_accepted')), self::stat('Pérdida más alta aceptada', array_column($rows, 'la_max_loss')), self::stat('Cota superior de λ', array_column($rows, 'la_lambda_upper'))],
            ];
        }
        if ($task === 'ellsberg') {
            return [
                'kpis' => [
                    self::kpi('Aversión a la ambigüedad', ($s('ambiguity_averse') ?? '—') . ' %', 'urna conocida en las dos apuestas'),
                    self::kpi('Búsqueda de ambigüedad', ($s('ambiguity_seeking') ?? '—') . ' %', 'urna desconocida en las dos apuestas'),
                    self::kpi('Patrón de Ellsberg (tres colores)', ($s('ellsberg_pattern') ?? '—') . ' %', 'rojo (I) y negro o amarillo (IV)'),
                    self::kpi('Participantes', $n, ''),
                ],
                'charts' => [
                    ['title' => 'Apuestas por la opción de probabilidad conocida', 'note' => 'Con cualquier probabilidad subjetiva coherente, quien elige la urna conocida para el rojo debería elegir la desconocida para el negro, y quien elige I debería elegir III.', 'kind' => 'bar',
                        'labels' => ['Rojo: urna conocida', 'Negro: urna conocida', 'Rojo (I) frente a negro', 'Negro o amarillo (IV)'],
                        'series' => [['label' => '%', 'data' => [$s('ell_red_known'), $s('ell_black_known'), $s('ell3_red'), $s('ell4_black_yellow')]]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']],
                ],
                'table' => [self::stat('Aversión a la ambigüedad', array_column($rows, 'ambiguity_averse')), self::stat('Patrón de Ellsberg', array_column($rows, 'ellsberg_pattern'))],
            ];
        }
        $p1 = $s('allais_p1_sure');
        $p2 = $s('allais_p2_d');
        $p3 = $s('allais_p3_sure');
        $p4 = $s('allais_p4_d');
        return [
            'kpis' => [
                self::kpi('Violación de consecuencia común', ($s('common_consequence_violation') ?? '—') . ' %', 'B en el problema 1 y C en el 2'),
                self::kpi('Violación de razón común', ($s('common_ratio_violation') ?? '—') . ' %', 'B en el problema 3 y C en el 4'),
                self::kpi('Participantes', $n, ''),
            ],
            'charts' => [
                ['title' => 'Elección de la opción segura o más probable', 'note' => 'Porcentaje que elige B (problemas 1 y 3) o D (problemas 2 y 4). La utilidad esperada exige la misma letra en 1 y 2, y en 3 y 4. Referencia: Kahneman y Tversky (1979).', 'kind' => 'bar',
                    'labels' => ['1: B (2.400 seguros)', '2: D (2.400 con 34 %)', '3: B (3.000 seguros)', '4: D (3.000 con 25 %)'],
                    'series' => [['label' => 'Este grupo (%)', 'data' => [$p1, $p2, $p3, $p4]], ['label' => 'Referencia publicada (%)', 'data' => [82, 17, 80, 35]]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']],
            ],
            'table' => [self::stat('Consecuencia común', array_column($rows, 'common_consequence_violation')), self::stat('Razón común', array_column($rows, 'common_ratio_violation'))],
        ];
    }
}
