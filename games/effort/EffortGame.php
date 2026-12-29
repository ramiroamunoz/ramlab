<?php
declare(strict_types=1);

namespace RamLab\Games\Effort;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Tarea real de esfuerzo: contar los ceros de tablas de 150 dígitos binarios (Abeler et al., 2011)
 * durante un tiempo fijo, con distintos esquemas de pago:
 *  - salario fijo o pago por pieza (Lazear, 2000);
 *  - torneo entre dos personas (Lazear y Rosen, 1981; Bull, Schotter y Weigelt, 1987);
 *  - sin pago, pago pequeño o pago alto por pieza (Gneezy y Rustichini, 2000).
 * Las tablas se generan con la semilla; el servidor verifica cada respuesta y el tiempo transcurrido.
 */
final class EffortGame extends BaseGame
{
    public const TABLES = 40;
    public const ROWS = 10;
    public const COLS = 15;
    public const GRACE = 20;

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['scheme'] === 'tournament' && (float) $p['prize_win'] < (float) $p['prize_lose']) {
            $e['prize_win'] = 'El premio de quien gana no puede ser menor que el de quien pierde.';
        }
        if (!$e && $p['scheme'] === 'random_motiv' && (float) $p['small_rate'] >= (float) $p['rate']) {
            $e['small_rate'] = 'El pago pequeño debe ser menor que el pago alto.';
        }
        $p['unit'] = ($p['unit'] ?? '') ?: 'puntos';
        return [$p, $e];
    }

    /** El plazo por decisión debe dejar terminar la tarea: duración + margen, o sin límite. */
    public function validateEngine(array $engine, array $params): array
    {
        $ds = (int) ($engine['decision_seconds'] ?? 0);
        return $ds !== 0 && $ds < (int) $params['duration'] + self::GRACE
            ? ['decision_seconds' => 'El tiempo para decidir debe ser al menos ' . ((int) $params['duration'] + self::GRACE) . ' segundos (duración de la tarea más 20), o 0.']
            : [];
    }

    public function groupSize(array $params): int
    {
        return $params['scheme'] === 'tournament' ? 2 : 1;
    }

    public function roles(array $params): array
    {
        return $params['scheme'] === 'tournament' ? ['worker', 'worker'] : ['worker'];
    }

    /** Esquema efectivo del participante. */
    public static function schemeOf(GroupContext $ctx, int $pid): string
    {
        $s = $ctx->params['scheme'];
        return match ($s) {
            'random_fp' => ['fixed', 'piece'][Prng::derive($ctx->seed, 'eff:fp:' . $pid)->int(0, 1)],
            'random_motiv' => ['none', 'small', 'large'][Prng::derive($ctx->seed, 'eff:mo:' . $pid)->int(0, 2)],
            default => $s,
        };
    }

    /** Tabla k del participante en la ronda: cadena de 150 dígitos 0/1. */
    public static function table(GroupContext $ctx, int $pid, int $k): string
    {
        $g = Prng::derive($ctx->seed, 'eff:t:' . $pid . ':' . $ctx->roundNo . ':' . $k);
        $s = '';
        for ($i = 0; $i < self::ROWS * self::COLS; $i++) {
            $s .= $g->chance(0.5) ? '1' : '0';
        }
        return $s;
    }

    public static function zeros(string $t): int
    {
        return substr_count($t, '0');
    }

    public static function score(GroupContext $ctx, int $pid, array $answers): array
    {
        $ok = 0;
        foreach (array_values($answers) as $k => $a) {
            $ok += (int) $a === self::zeros(self::table($ctx, $pid, $k)) ? 1 : 0;
        }
        return ['score' => $ok, 'attempted' => count($answers), 'errors' => count($answers) - $ok];
    }

    public static function payFor(array $p, string $scheme, int $score, ?bool $won): float
    {
        return round(match ($scheme) {
            'fixed' => (float) $p['wage'],
            'piece', 'large' => (float) $p['rate'] * $score,
            'small' => (float) $p['small_rate'] * $score,
            'tournament' => $won ? (float) $p['prize_win'] : (float) $p['prize_lose'],
            default => 0.0,
        }, 2);
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'work'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'work' ? $this->allMust($ctx, 'work') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $a = $payload['answers'] ?? null;
        if (!is_array($a) || count($a) > self::TABLES || !array_is_list($a)) {
            return [null, 'Respuestas inválidas.'];
        }
        $out = [];
        foreach ($a as $x) {
            $v = self::intIn($x, 0, self::ROWS * self::COLS);
            if ($v === null) {
                return [null, 'Cada respuesta debe ser un número entre 0 y 150.'];
            }
            $out[] = $v;
        }
        $t0 = (float) ($ctx->state['t0'] ?? 0);
        if ($t0 > 0 && $ctx->now - $t0 > (int) $ctx->params['duration'] + self::GRACE) {
            // Llegó después del plazo (con margen): se acepta y queda marcada para que el docente la revise.
            return [['answers' => $out, 'late' => true], null];
        }
        return [['answers' => $out], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->allMust($ctx, 'work') === [] ? ['stage' => 'done'] + $ctx->state : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return ['answers' => []];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $res = [];
        $sch = [];
        foreach ($ctx->memberIds() as $pid) {
            $res[$pid] = self::score($ctx, $pid, $ctx->decision($pid, 'work')['answers'] ?? []);
            $sch[$pid] = self::schemeOf($ctx, $pid);
        }
        $won = [];
        if ($ctx->params['scheme'] === 'tournament' && count($res) === 2) {
            [$a, $b] = array_keys($res);
            $wa = $res[$a]['score'] === $res[$b]['score'] ? $ctx->prng('tie')->chance(0.5) : $res[$a]['score'] > $res[$b]['score'];
            $won = [$a => $wa, $b => !$wa];
        }
        $pay = [];
        foreach ($res as $pid => $r) {
            $pay[$pid] = self::payFor($ctx->params, $sch[$pid], $r['score'], $won[$pid] ?? null);
        }
        return ['payoffs' => $pay, 'outcome' => ['results' => $res, 'schemes' => $sch, 'won' => $won, 'tie' => count($res) === 2 && count(array_unique(array_column($res, 'score'))) === 1, 'rule' => 'effort']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $s = self::schemeOf($ctx, $pid);
        $pending = $this->myPending($ctx, $pid);
        $t0 = (float) ($ctx->state['t0'] ?? $ctx->now);
        $v = ['pending' => $pending, 'scheme' => $s, 'duration' => (int) $p['duration'], 'left' => max(0, (int) round((int) $p['duration'] - ($ctx->now - $t0))),
            'wage' => (float) $p['wage'], 'rate' => (float) $p['rate'], 'small_rate' => (float) $p['small_rate'], 'win' => (float) $p['prize_win'], 'lose' => (float) $p['prize_lose'],
            'unit' => $p['unit'], 'cols' => self::COLS];
        if ($pending) {
            $v['tables'] = array_map(fn ($k) => self::table($ctx, $pid, $k), range(0, self::TABLES - 1));
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $r = $outcome['results'][$pid] ?? $outcome['results'][(string) $pid];
                $o = ['score' => $r['score'], 'attempted' => $r['attempted']];
                if ($outcome['won']) {
                    $rival = array_values(array_filter(array_keys($outcome['results']), static fn ($k) => (int) $k !== $pid))[0];
                    $o['rival'] = $outcome['results'][$rival]['score'];
                    $o['won'] = (bool) ($outcome['won'][$pid] ?? $outcome['won'][(string) $pid]);
                    $o['tie'] = !empty($outcome['tie']);
                }
                $o['my_payoff'] = self::payFor($p, $s, $r['score'], $o['won'] ?? null);
                $v['outcome'] = $o;
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['answers']) ? (float) count($payload['answers']) : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $r = $outcome['results'][$pid] ?? $outcome['results'][(string) $pid] ?? null;
        $won = $outcome['won'] ?? [];
        $rival = null;
        if ($won && $outcome) {
            foreach ($outcome['results'] as $k => $x) {
                if ((int) $k !== $pid) {
                    $rival = $x['score'];
                }
            }
        }
        return [
            'scheme' => $outcome['schemes'][$pid] ?? $outcome['schemes'][(string) $pid] ?? self::schemeOf($ctx, $pid),
            'score' => $r['score'] ?? null,
            'attempted' => $r['attempted'] ?? null,
            'errors' => $r['errors'] ?? null,
            'rival_score' => $rival,
            'won' => $won ? (int) ($won[$pid] ?? $won[(string) $pid]) : null,
            'duration' => (int) $ctx->params['duration'],
            'late' => $outcome ? (int) !empty($ctx->decision($pid, 'work')['late']) : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new EffortBot($profileKey === 'default' ? 'average' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['score'] !== null));
        $lab = ['fixed' => 'Salario fijo', 'piece' => 'Pago por pieza', 'tournament' => 'Torneo', 'none' => 'Sin pago', 'small' => 'Pago pequeño', 'large' => 'Pago alto'];
        $means = [];
        foreach ($lab as $k => $l) {
            $g = array_column(array_filter($rows, static fn ($r) => $r['scheme'] === $k), 'score');
            if ($g) {
                $means[$l] = round(array_sum($g) / count($g), 2);
            }
        }
        $att = array_sum(array_column($rows, 'attempted'));
        $kpis = array_map(static fn ($l, $m) => self::kpi('Tablas correctas · ' . mb_strtolower($l), str_replace('.', ',', (string) $m), 'media por persona y ronda'), array_keys($means), array_values($means));
        $kpis[] = self::kpi('Precisión', $att ? self::pct(array_sum(array_column($rows, 'score')), $att) . ' %' : '—', 'tablas correctas sobre respondidas');
        $note = isset($means['Pago pequeño']) ? 'Gneezy y Rustichini (2000): el grupo con pago pequeño rindió menos que el grupo sin pago; con pago alto, más que con pago pequeño.'
            : (isset($means['Torneo']) ? 'Bull, Schotter y Weigelt (1987): en promedio, el esfuerzo en torneos se acercó a la predicción teórica, pero con mucha variación entre parejas.'
            : 'Lazear (2000): al pasar de salario fijo a pago por pieza, la productividad aumentó.');
        return [
            'kpis' => $kpis,
            'charts' => [['title' => 'Tablas correctas según el esquema de pago', 'note' => $note, 'kind' => 'bar', 'labels' => array_keys($means), 'series' => [['label' => 'Media', 'data' => array_values($means)]], 'y' => ['min' => 0, 'title' => 'Tablas']]],
            'table' => array_merge(array_map(static fn ($k, $l) => self::stat($l, array_column(array_filter($rows, static fn ($r) => $r['scheme'] === $k), 'score')), array_keys(array_filter($lab, static fn ($l) => isset($means[$l]))), array_filter($lab, static fn ($l) => isset($means[$l])))),
        ];
    }
}
