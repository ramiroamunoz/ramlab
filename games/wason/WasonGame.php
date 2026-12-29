<?php
declare(strict_types=1);

namespace RamLab\Games\Wason;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Dos tareas clásicas de comprobación de hipótesis:
 *  - 2-4-6 (Wason, 1960): la regla es «tres números en orden creciente». La persona prueba series
 *    (acciones step1, step2…) y recibe «sí» o «no»; en cualquier paso puede anunciar la regla.
 *  - Selección (Wason, 1968): «si una tarjeta tiene una vocal, del otro lado tiene un número par»;
 *    tarjetas E, K, 4 y 7. La respuesta lógica es E y 7.
 */
final class WasonGame extends BaseGame
{
    public const RULES = [
        'plus2' => 'Números que aumentan de 2 en 2',
        'even_plus2' => 'Números pares que aumentan de 2 en 2',
        'ascending' => 'Cualquier serie de tres números en orden creciente',
        'even' => 'Tres números pares, en cualquier orden',
        'sum' => 'El tercer número es la suma de los otros dos',
        'any' => 'Cualquier serie de tres números',
    ];
    public const CARDS = ['E', 'K', '4', '7'];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$p['task_246'] && !$p['task_selection']) {
            $e['task_246'] = 'Incluya al menos una de las dos tareas.';
        }
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 1;
    }

    public function roles(array $params): array
    {
        return ['respondent'];
    }

    public static function fits(array $t): bool
    {
        return $t[0] < $t[1] && $t[1] < $t[2];
    }

    public static function plus2(array $t): bool
    {
        return $t[1] - $t[0] === 2 && $t[2] - $t[1] === 2;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => $params['task_246'] ? '246' : 'selection', 'k' => 1, 'tests' => [], 'rule' => null];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        return match ($ctx->state['stage']) {
            '246' => [[$pid, 'step' . $ctx->state['k']]],
            'selection' => [[$pid, 'select']],
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type === 'select') {
            $cards = array_values(array_unique(array_intersect(self::CARDS, (array) ($payload['cards'] ?? []))));
            return $cards ? [['cards' => $cards], null] : [null, 'Elija al menos una tarjeta.'];
        }
        if (isset($payload['rule'])) {
            return isset(self::RULES[$payload['rule']]) ? [['rule' => $payload['rule']], null] : [null, 'Elija una regla.'];
        }
        if (count($ctx->state['tests']) >= (int) $ctx->params['max_tests']) {
            return [null, 'Ya probó el máximo de series: anuncie la regla.'];
        }
        $t = array_values((array) ($payload['triple'] ?? []));
        if (count($t) !== 3) {
            return [null, 'Escriba tres números.'];
        }
        $t = array_map(static fn ($x) => filter_var($x, FILTER_VALIDATE_INT), $t);
        if (in_array(false, $t, true) || max(array_map('abs', $t)) > 1000000) {
            return [null, 'Use números enteros (sin decimales).'];
        }
        return [['triple' => $t], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $st = $ctx->state;
        if ($type === 'select') {
            $st['stage'] = 'done';
            return $st;
        }
        if (isset($payload['rule'])) {
            $st['rule'] = $payload['rule'];
            $st['stage'] = $ctx->params['task_selection'] ? 'selection' : 'done';
            return $st;
        }
        $st['tests'][] = ['t' => $payload['triple'], 'yes' => self::fits($payload['triple'])];
        $st['k']++;
        return $st;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        $sel = $ctx->params['task_selection'] ? $ctx->decision($pid, 'select')['cards'] ?? null : null;
        return ['payoffs' => [$pid => 0], 'outcome' => ['tests' => $ctx->state['tests'], 'rule' => $ctx->state['rule'], 'cards' => $sel]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $rules = [];
        foreach (Prng::derive($ctx->seed, 'wason:rules:' . $pid)->shuffle(array_keys(self::RULES)) as $k) {
            $rules[] = ['key' => $k, 'text' => self::RULES[$k]];
        }
        $v = ['pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'tests' => $ctx->state['tests'],
            'max_tests' => (int) $p['max_tests'], 'rules' => $rules, 'cards' => self::CARDS];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $v['outcome'] = ['rule' => $outcome['rule'], 'rule_correct' => $outcome['rule'] === 'ascending', 'cards' => $outcome['cards'],
                    'sel_correct' => $outcome['cards'] !== null && self::cardsAre($outcome['cards'], ['E', '7'])];
            }
        }
        return $v;
    }

    private static function cardsAre(array $cards, array $set): bool
    {
        sort($cards);
        sort($set);
        return $cards === $set;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['triple']) ? (float) self::fits($payload['triple']) : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $r = [];
        if ($p['task_246']) {
            $tests = $outcome['tests'] ?? null;
            $r += [
                'n_tests' => $tests === null ? null : count($tests),
                'n_yes' => $tests === null ? null : count(array_filter($tests, static fn ($t) => $t['yes'])),
                'n_no' => $tests === null ? null : count(array_filter($tests, static fn ($t) => !$t['yes'])),
                'n_plus2' => $tests === null ? null : count(array_filter($tests, static fn ($t) => self::plus2($t['t']))),
                'rule_answer' => $outcome['rule'] ?? null,
                'rule_correct' => isset($outcome['rule']) ? (int) ($outcome['rule'] === 'ascending') : null,
            ];
        }
        if ($p['task_selection']) {
            $c = $outcome['cards'] ?? null;
            foreach (self::CARDS as $card) {
                $r['sel_' . $card] = $c === null ? null : (int) in_array($card, $c, true);
            }
            $r['sel_correct'] = $c === null ? null : (int) self::cardsAre($c, ['E', '7']);
            $r['sel_matching'] = $c === null ? null : (int) self::cardsAre($c, ['E', '4']);
        }
        return $r;
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new WasonBot($profileKey === 'default' ? 'confirmer' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $n = count($rows);
        $kpis = [];
        $charts = [];
        $table = [];
        $t = array_values(array_filter($rows, static fn ($r) => ($r['n_tests'] ?? null) !== null));
        if ($t) {
            $tests = array_sum(array_column($t, 'n_tests'));
            $kpis[] = self::kpi('Anunciaron la regla correcta', self::pct(array_sum(array_column($t, 'rule_correct')), count($t)) . ' %', 'cualquier serie creciente');
            $kpis[] = self::kpi('Series con respuesta «no»', $tests ? self::pct(array_sum(array_column($t, 'n_no')), $tests) . ' %' : '—', 'las únicas que pueden refutar una hipótesis demasiado estrecha');
            $answers = [];
            foreach (WasonGame::RULES as $k => $txt) {
                $answers[] = count(array_filter($t, static fn ($r) => $r['rule_answer'] === $k));
            }
            $charts[] = ['title' => 'Regla anunciada en la tarea 2-4-6', 'kind' => 'bar', 'labels' => array_values(WasonGame::RULES), 'series' => [['label' => 'Participantes', 'data' => $answers]], 'y' => ['min' => 0, 'precision' => 0, 'title' => 'Frecuencia']];
            $table[] = self::stat('Series probadas', array_column($t, 'n_tests'));
            $table[] = self::stat('Series con «no»', array_column($t, 'n_no'));
        }
        $s = array_values(array_filter($rows, static fn ($r) => ($r['sel_correct'] ?? null) !== null));
        if ($s) {
            $kpis[] = self::kpi('Tarea de selección correcta (E y 7)', self::pct(array_sum(array_column($s, 'sel_correct')), count($s)) . ' %', 'Wason (1968): una minoría pequeña');
            $kpis[] = self::kpi('Respuesta confirmatoria (E y 4)', self::pct(array_sum(array_column($s, 'sel_matching')), count($s)) . ' %', '');
            $charts[] = ['title' => 'Tarjetas que dieron vuelta', 'note' => 'La regla solo puede fallar si E tiene un número impar o si 7 tiene una vocal: por eso hay que dar vuelta E y 7.', 'kind' => 'bar',
                'labels' => WasonGame::CARDS, 'series' => [['label' => '% de participantes', 'data' => array_map(static fn ($c) => self::pct(array_sum(array_column($s, 'sel_' . $c)), count($s)), WasonGame::CARDS)]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']];
        }
        $kpis[] = self::kpi('Participantes', $n, '');
        return ['kpis' => $kpis, 'charts' => $charts, 'table' => $table];
    }
}
