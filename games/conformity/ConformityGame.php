<?php
declare(strict_types=1);

namespace RamLab\Games\Conformity;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Conformidad en juicios perceptivos (Asch, 1956), con mayoría simulada.
 * En cada ensayo se muestra una línea patrón y tres de comparación; una mide lo mismo que el patrón.
 * En la condición de grupo, antes de responder el participante ve las respuestas de una mayoría
 * simulada: correctas en los ensayos neutros y unánimemente erróneas en los críticos.
 * En la condición de control responde solo. Al terminar se muestra la explicación posterior.
 */
final class ConformityGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['critical'] > $p['trials'] - 2) {
            $e['critical'] = 'Deje al menos dos ensayos neutros (los dos primeros siempre lo son).';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 1;
    }

    public function roles(array $params): array
    {
        return ['participant'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'trials'];
    }

    public static function condition(GroupContext $ctx, int $pid): string
    {
        $c = $ctx->params['condition'];
        return $c === 'random' ? (Prng::derive($ctx->seed, 'asch:cond:' . $pid)->chance(0.5) ? 'group' : 'alone') : $c;
    }

    /**
     * Ensayos del participante: línea patrón, tres comparaciones (píxeles), opción correcta,
     * si es crítico y la respuesta simulada de la mayoría.
     */
    public static function trials(GroupContext $ctx, int $pid): array
    {
        $p = $ctx->params;
        $n = (int) $p['trials'];
        $prng = Prng::derive($ctx->seed, 'asch:trials:' . $pid . ':' . $ctx->roundNo);
        $positions = $prng->shuffle(range(2, $n - 1));
        $critical = array_slice($positions, 0, (int) $p['critical']);
        $out = [];
        for ($i = 0; $i < $n; $i++) {
            $std = $prng->int(70, 170);
            $correct = $prng->int(0, 2);
            $lines = [];
            $deltas = $prng->shuffle([-1, 1]);
            $k = 0;
            for ($j = 0; $j < 3; $j++) {
                if ($j === $correct) {
                    $lines[] = $std;
                } else {
                    $lines[] = (int) round($std * (1 + $deltas[$k++] * (0.18 + 0.17 * $prng->float())));
                }
            }
            $isCrit = in_array($i, $critical, true);
            $wrong = array_values(array_diff([0, 1, 2], [$correct]));
            $out[] = ['std' => $std, 'lines' => $lines, 'correct' => $correct, 'critical' => $isCrit,
                      'majority' => $isCrit ? $wrong[$prng->int(0, 1)] : $correct];
        }
        return $out;
    }

    private static function answered(GroupContext $ctx, int $pid): int
    {
        $n = 0;
        while ($ctx->decision($pid, 'trial' . ($n + 1)) !== null) {
            $n++;
        }
        return $n;
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        $k = self::answered($ctx, $pid);
        return $k < (int) $ctx->params['trials'] ? [[$pid, 'trial' . ($k + 1)]] : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $c = self::intIn($payload['choice'] ?? null, 0, 2);
        return preg_match('/^trial\d+$/', $type) && $c !== null ? [['choice' => $c], null] : [null, 'Elija una de las tres líneas.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->pendingActions($ctx) === [] ? 'done' : 'trials'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return ['choice' => self::trials($ctx, $pid)[(int) substr($type, 5) - 1]['correct']];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        $answers = [];
        for ($i = 1; $i <= (int) $ctx->params['trials']; $i++) {
            $answers[] = (int) $ctx->decision($pid, 'trial' . $i)['choice'];
        }
        return ['payoffs' => [$pid => 0], 'outcome' => ['condition' => self::condition($ctx, $pid), 'answers' => $answers, 'rule' => 'asch']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $cond = self::condition($ctx, $pid);
        $v = ['pending' => $this->myPending($ctx, $pid), 'n' => (int) $p['trials'], 'group' => $cond === 'group', 'majority_n' => (int) $p['majority']];
        $k = self::answered($ctx, $pid);
        if ($k < (int) $p['trials']) {
            $t = self::trials($ctx, $pid)[$k];
            $v['trial'] = ['no' => $k + 1, 'std' => $t['std'], 'lines' => $t['lines']];
            if ($cond === 'group') {
                // La mayoría simulada responde antes; el participante responde en último lugar.
                $v['trial']['majority'] = $t['majority'];
            }
        }
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['done' => true];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return (float) ($payload['choice'] ?? 0);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $trials = self::trials($ctx, $pid);
        $ans = $outcome['answers'] ?? [];
        $crit = $conf = $errC = $errN = 0;
        foreach ($trials as $i => $t) {
            if (!isset($ans[$i])) {
                continue;
            }
            if ($t['critical']) {
                $crit++;
                $errC += $ans[$i] !== $t['correct'] ? 1 : 0;
                $conf += $ans[$i] === $t['majority'] ? 1 : 0;
            } else {
                $errN += $ans[$i] !== $t['correct'] ? 1 : 0;
            }
        }
        $has = $ans !== [];
        return [
            'arm' => $outcome['condition'] ?? self::condition($ctx, $pid),
            'n_trials' => count($trials), 'n_critical' => count(array_filter($trials, static fn ($t) => $t['critical'])),
            'errors_critical' => $has ? $errC : null, 'conformed' => $has ? $conf : null,
            'conformity_rate' => $has && $crit ? round($conf / $crit, 4) : null, 'any_conformity' => $has ? (int) ($conf > 0) : null,
            'errors_neutral' => $has ? $errN : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new ConformityBot($profileKey === 'default' ? 'independent' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['conformed'] !== null));
        $g = array_values(array_filter($rows, static fn ($r) => $r['arm'] === 'group'));
        $a = array_values(array_filter($rows, static fn ($r) => $r['arm'] === 'alone'));
        $rate = static fn ($set) => $set ? round(100 * array_sum(array_column($set, 'conformity_rate')) / count($set), 1) : null;
        $any = static fn ($set) => $set ? self::pct(array_sum(array_column($set, 'any_conformity')), count($set)) : null;
        $dist = [];
        foreach ($g as $r) {
            $k = (int) $r['conformed'];
            $dist[$k] = ($dist[$k] ?? 0) + 1;
        }
        $maxC = (int) ($rows[0]['n_critical'] ?? 0);
        $labels = range(0, $maxC);
        return [
            'kpis' => [
                self::kpi('Errores críticos con mayoría', ($x = $rate($g)) === null ? '—' : $x . ' %', 'coinciden con la mayoría equivocada'),
                self::kpi('Errores críticos solos', ($y = $rate($a)) === null ? '—' : $y . ' %', 'mismos ensayos, sin mayoría'),
                self::kpi('Ceden al menos una vez', ($z = $any($g)) === null ? '—' : $z . ' %', 'condición con mayoría'),
                self::kpi('Participantes', count($g) . ' / ' . count($a), 'con mayoría / solos'),
            ],
            'charts' => [
                ['title' => 'Conformidad según la condición', 'note' => 'Porcentaje de ensayos críticos en que se eligió la línea errónea de la mayoría. En la condición solos, mide los errores espontáneos en esos mismos ensayos.', 'kind' => 'bar',
                 'labels' => ['Con mayoría simulada', 'Solos (control)'], 'series' => [['label' => 'Ensayos críticos con la línea de la mayoría (%)', 'data' => [$rate($g), $rate($a)]]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
                ['title' => 'Número de conformidades por persona', 'note' => 'Distribución en la condición con mayoría: Asch (1956) observó grandes diferencias individuales, desde quienes nunca cedieron hasta quienes cedieron casi siempre.', 'kind' => 'bar',
                 'labels' => array_map('strval', $labels), 'series' => [['label' => 'Personas', 'data' => array_map(static fn ($k) => $dist[$k] ?? 0, $labels)]], 'x' => ['title' => 'Ensayos críticos en que cedió'], 'y' => ['title' => 'Personas', 'min' => 0, 'precision' => 0]],
            ],
            'table' => [
                self::stat('Conformidades · con mayoría', array_column($g, 'conformed')),
                self::stat('Errores críticos · solos', array_column($a, 'errors_critical')),
                self::stat('Errores neutros · con mayoría', array_column($g, 'errors_neutral')),
                self::stat('Errores neutros · solos', array_column($a, 'errors_neutral')),
            ],
        ];
    }
}
