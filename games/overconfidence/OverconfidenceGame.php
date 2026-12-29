<?php
declare(strict_types=1);

namespace RamLab\Games\Overconfidence;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Tres medidas de exceso de confianza (Moore y Healy, 2008). Sobreprecisión: intervalos del 90 % para diez
 * cantidades conocidas (paradigma de Alpert y Raiffa, 1982). Sobreestimación y sobreubicación: un
 * cuestionario de diez preguntas de cuatro opciones seguido de la estimación del puntaje propio y del
 * puntaje del participante promedio. La sobreubicación se calcula en el informe, contra el puntaje real
 * de la sesión.
 */
final class OverconfidenceGame extends BaseGame
{
    /** Cantidades para los intervalos: [pregunta, valor verdadero, unidad]. */
    public const QUANTITIES = [
        ['¿En qué año se fundó Santa Cruz de la Sierra?', 1561, 'año'],
        ['¿Cuál es la altura del monte Everest?', 8849, 'metros'],
        ['¿En qué año publicó Charles Darwin «El origen de las especies»?', 1859, 'año'],
        ['¿Cuál es la distancia media entre la Tierra y la Luna?', 384400, 'kilómetros'],
        ['¿En qué año se declaró la independencia de Bolivia?', 1825, 'año'],
        ['¿En qué año cayó el Muro de Berlín?', 1989, 'año'],
        ['¿Cuántos huesos tiene el esqueleto de una persona adulta?', 206, 'huesos'],
        ['¿Cuántos Estados miembros tiene la Organización de las Naciones Unidas?', 193, 'países'],
        ['¿En qué año llegó el primer ser humano a la Luna?', 1969, 'año'],
        ['¿Cuántas teclas tiene un piano estándar?', 88, 'teclas'],
    ];

    /** Cuestionario: [pregunta, opciones, índice de la correcta]. */
    public const QUIZ = [
        ['¿Cuál es la capital constitucional de Bolivia?', ['La Paz', 'Sucre', 'Cochabamba', 'Potosí'], 1],
        ['¿Qué elemento químico tiene el símbolo Au?', ['Plata', 'Argón', 'Oro', 'Aluminio'], 2],
        ['¿Quién escribió «Cien años de soledad»?', ['Gabriel García Márquez', 'Mario Vargas Llosa', 'Julio Cortázar', 'Carlos Fuentes'], 0],
        ['¿Quién escribió «La riqueza de las naciones» (1776)?', ['David Ricardo', 'John Stuart Mill', 'Karl Marx', 'Adam Smith'], 3],
        ['¿Cuál es el hueso más largo del cuerpo humano?', ['Húmero', 'Fémur', 'Tibia', 'Peroné'], 1],
        ['¿Qué psicólogo recibió el premio de economía en memoria de Alfred Nobel en 2002, junto con Vernon Smith?', ['Daniel Kahneman', 'Amos Tversky', 'Richard Thaler', 'Herbert Simon'], 0],
        ['¿En qué año se fundó la Universidad de San Francisco Xavier de Chuquisaca?', ['1551', '1781', '1624', '1830'], 2],
        ['¿Cuál es el metal más abundante en la corteza terrestre?', ['Hierro', 'Calcio', 'Magnesio', 'Aluminio'], 3],
        ['¿Qué país abarca más husos horarios, contando sus territorios de ultramar?', ['Rusia', 'Francia', 'Estados Unidos', 'China'], 1],
        ['¿Quién escribió la novela «Juan de la Rosa»?', ['Alcides Arguedas', 'Franz Tamayo', 'Nataniel Aguirre', 'Adela Zamudio'], 2],
    ];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && empty($p['intervals']) && empty($p['quiz'])) {
            $e['quiz'] = 'Incluya al menos una de las dos tareas.';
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

    private static function next(array $p, string $after): string
    {
        $seq = array_merge(!empty($p['intervals']) ? ['intervals'] : [], !empty($p['quiz']) ? ['quiz', 'estimate'] : [], ['done']);
        if ($after === '') {
            return $seq[0];
        }
        return $seq[array_search($after, $seq, true) + 1];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => self::next($params, '')];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $s = $ctx->state['stage'];
        return $s === 'done' ? [] : [[$ctx->memberIds()[0], $s]];
    }

    private static function num(mixed $v): ?float
    {
        if (is_string($v)) {
            $v = str_replace([' ', "\u{00A0}"], '', $v);
        }
        $f = filter_var($v, FILTER_VALIDATE_FLOAT);
        return ($f === false || !is_finite($f) || abs($f) > 1e12) ? null : (float) $f;
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type === 'intervals') {
            $out = [];
            foreach (array_keys(self::QUANTITIES) as $i) {
                $lo = self::num($payload['lo'][$i] ?? null);
                $hi = self::num($payload['hi'][$i] ?? null);
                if ($lo === null || $hi === null) {
                    return [null, 'Complete ambos límites en todas las preguntas (pregunta ' . ($i + 1) . ').'];
                }
                if ($lo > $hi) {
                    return [null, 'En la pregunta ' . ($i + 1) . ' el límite inferior es mayor que el superior.'];
                }
                $out[] = [$lo, $hi];
            }
            return [['ci' => $out], null];
        }
        if ($type === 'quiz') {
            $ans = [];
            foreach (array_keys(self::QUIZ) as $i) {
                $a = self::intIn($payload['answers'][$i] ?? null, 0, 3);
                if ($a === null) {
                    return [null, 'Responda todas las preguntas (falta la ' . ($i + 1) . ').'];
                }
                $ans[] = $a;
            }
            return [['answers' => $ans], null];
        }
        $n = count(self::QUIZ);
        $own = self::intIn($payload['own'] ?? null, 0, $n);
        $oth = self::num($payload['others'] ?? null);
        if ($own === null || $oth === null || $oth < 0 || $oth > $n) {
            return [null, 'Indique ambos puntajes entre 0 y ' . $n . '.'];
        }
        return [['own' => $own, 'others' => round($oth, 1)], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => self::next($ctx->params, $type)];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public static function hits(array $ci): array
    {
        $h = 0;
        $w = [];
        foreach (self::QUANTITIES as $i => [, $true]) {
            [$lo, $hi] = $ci[$i];
            $h += (int) ($lo <= $true && $true <= $hi);
            $w[] = ($hi - $lo) / $true;
        }
        sort($w);
        $m = intdiv(count($w), 2);
        return [$h, round(count($w) % 2 ? $w[$m] : ($w[$m - 1] + $w[$m]) / 2, 3)];
    }

    public static function score(array $ans): int
    {
        $s = 0;
        foreach (self::QUIZ as $i => $q) {
            $s += (int) ($ans[$i] === $q[2]);
        }
        return $s;
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        $o = ['rule' => 'overconfidence', 'hits' => null, 'width' => null, 'score' => null, 'own' => null, 'others' => null, 'ci' => null, 'answers' => null];
        if (!empty($ctx->params['intervals'])) {
            $o['ci'] = $ctx->decision($pid, 'intervals')['ci'];
            [$o['hits'], $o['width']] = self::hits($o['ci']);
        }
        if (!empty($ctx->params['quiz'])) {
            $o['answers'] = $ctx->decision($pid, 'quiz')['answers'];
            $o['score'] = self::score($o['answers']);
            $e = $ctx->decision($pid, 'estimate');
            $o['own'] = $e['own'];
            $o['others'] = $e['others'];
        }
        return ['payoffs' => [$pid => (float) ($o['score'] ?? 0)], 'outcome' => $o];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $v = ['pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'n' => count(self::QUIZ),
            'quantities' => array_map(static fn ($q) => ['q' => $q[0], 'unit' => $q[2]], self::QUANTITIES),
            'quiz' => array_map(static fn ($q) => ['q' => $q[0], 'opts' => $q[1]], self::QUIZ)];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $v['outcome'] = ['hits' => $outcome['hits'], 'score' => $outcome['score'], 'own' => $outcome['own'], 'others' => $outcome['others'],
                    'truths' => array_map(static fn ($q) => $q[1], self::QUANTITIES), 'ci' => $outcome['ci']];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return match ($type) {
            'intervals' => (float) self::hits($payload['ci'])[0],
            'quiz' => (float) self::score($payload['answers']),
            'estimate' => (float) $payload['own'],
            default => null,
        };
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $o = $outcome ?? [];
        $q = isset($o['score']) && $o['score'] !== null;
        return [
            'hits' => $o['hits'] ?? null,
            'hit_rate' => isset($o['hits']) ? round($o['hits'] / count(self::QUANTITIES), 2) : null,
            'median_width' => $o['width'] ?? null,
            'score' => $o['score'] ?? null,
            'est_own' => $o['own'] ?? null,
            'est_others' => $o['others'] ?? null,
            'overestimation' => $q ? $o['own'] - $o['score'] : null,
            'placement_belief' => $q ? round($o['own'] - $o['others'], 1) : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new OverconfidenceBot($profileKey === 'default' ? 'overconfident' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $ci = array_values(array_filter($rows, static fn ($r) => $r['hits'] !== null));
        $qz = array_values(array_filter($rows, static fn ($r) => $r['score'] !== null && $r['est_own'] !== null));
        $mean = static fn (array $a) => $a ? round(array_sum($a) / count($a), 2) : null;
        $f = static fn ($x, $s = '') => $x === null ? '—' : str_replace('.', ',', (string) $x) . $s;
        $hitPct = $ci ? self::pct(array_sum(array_column($ci, 'hits')), 10 * count($ci)) : null;
        $realMean = $mean(array_column($qz, 'score'));
        // Sobreubicación (Moore y Healy, 2008): (propio estimado − otros estimado) − (propio real − media real de los demás).
        $op = [];
        $n = count($qz);
        $sum = array_sum(array_column($qz, 'score'));
        foreach ($qz as $r) {
            if ($n > 1) {
                $othersReal = ($sum - $r['score']) / ($n - 1);
                $op[] = ($r['est_own'] - $r['est_others']) - ($r['score'] - $othersReal);
            }
        }
        $byScore = [];
        foreach ($qz as $r) {
            $byScore[(int) $r['score']][] = (float) $r['est_own'];
        }
        ksort($byScore);
        return [
            'kpis' => [
                self::kpi('Aciertos de los intervalos del 90 %', $f($hitPct, ' %'), 'la calibración perfecta es 90 %'),
                self::kpi('Puntaje real medio', $f($realMean), 'de ' . count(self::QUIZ)),
                self::kpi('Sobreestimación media', $f($mean(array_column($qz, 'overestimation'))), 'estimado − real; positivo = se sobreestima'),
                self::kpi('Sobreubicación media', $f($mean($op)), 'positivo = se cree mejor que los demás más de lo que es'),
            ],
            'charts' => [
                ['title' => 'Puntaje estimado según el puntaje real', 'note' => 'Media del puntaje propio estimado para cada puntaje real. La diagonal indica una estimación exacta.', 'kind' => 'line',
                    'labels' => array_map('strval', range(0, count(self::QUIZ))),
                    'series' => [['label' => 'Puntaje estimado', 'data' => array_map(static fn ($k) => isset($byScore[$k]) ? round(array_sum($byScore[$k]) / count($byScore[$k]), 2) : null, range(0, count(self::QUIZ)))],
                        ['label' => 'Estimación exacta', 'data' => array_map('floatval', range(0, count(self::QUIZ))), 'dash' => true]],
                    'x' => ['title' => 'Puntaje real'], 'y' => ['min' => 0, 'max' => count(self::QUIZ), 'title' => 'Puntaje estimado']],
            ],
            'table' => [
                self::stat('Intervalos que contienen el valor verdadero', array_column($ci, 'hits')),
                self::stat('Ancho mediano de los intervalos (veces el valor verdadero)', array_column($ci, 'median_width')),
                self::stat('Puntaje real', array_column($qz, 'score')),
                self::stat('Puntaje propio estimado', array_column($qz, 'est_own')),
                self::stat('Puntaje estimado de los demás', array_column($qz, 'est_others')),
                self::stat('Sobreubicación', $op),
            ],
        ];
    }
}
