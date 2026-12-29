<?php
declare(strict_types=1);

namespace RamLab\Games\BrandPreference;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Prueba de producto a ciegas frente a prueba con marca (Allison y Uhl, 1964; McClure et al., 2004).
 * Diseños: entre sujetos (asignación aleatoria simple por participante), intrasujeto
 * (a ciegas y luego con marca), o una sola condición. En cada evaluación el participante
 * califica cada producto y elige su preferido.
 */
final class BrandPreferenceGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public static function brands(array $p): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $p['brands'])), 'strlen'));
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        $b = self::brands($p);
        if (count($b) < 2 || count($b) > 4) {
            $e['brands'] = 'Escriba entre 2 y 4 marcas, una por línea.';
        } elseif (count(array_unique(array_map('mb_strtolower', $b))) !== count($b)) {
            $e['brands'] = 'Las marcas no deben repetirse.';
        }
        $p['brands'] = implode("\n", $b);
        $p['unit'] = $p['unit'] ?: 'puntos';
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

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'rate'];
    }

    /** Condición del participante; estable en todas las rondas. */
    public static function condition(GroupContext $ctx, int $pid): string
    {
        $d = $ctx->params['design'];
        if ($d !== 'between') {
            return $d;
        }
        return Prng::derive($ctx->seed, 'brand:condition:' . $pid)->chance(0.5) ? 'branded' : 'blind';
    }

    /** Evaluaciones que corresponden, en orden. */
    private static function steps(string $condition): array
    {
        return $condition === 'within' ? ['blind', 'branded'] : [$condition];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        foreach (self::steps(self::condition($ctx, $pid)) as $s) {
            if ($ctx->decision($pid, $s) === null) {
                return [[$pid, $s]];
            }
        }
        return [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $k = count(self::brands($ctx->params));
        $max = (int) $ctx->params['scale'];
        $r = $payload['ratings'] ?? null;
        if (!in_array($type, ['blind', 'branded'], true) || !is_array($r) || count($r) !== $k) {
            return [null, 'Califique todos los productos.'];
        }
        $out = [];
        foreach (array_values($r) as $x) {
            $i = self::intIn($x, 1, $max);
            if ($i === null) {
                return [null, "Las calificaciones van de 1 a $max."];
            }
            $out[] = $i;
        }
        $c = self::intIn($payload['choice'] ?? null, 1, $k);
        if ($c === null) {
            return [null, 'Indique cuál prefiere.'];
        }
        return [['ratings' => $out, 'choice' => $c], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->pendingActions($ctx) === [] ? 'done' : 'rate'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        return ['payoffs' => [$pid => 0], 'outcome' => [
            'condition' => self::condition($ctx, $pid), 'blind' => $ctx->decision($pid, 'blind'), 'branded' => $ctx->decision($pid, 'branded'), 'rule' => 'brand_test',
        ]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $brands = self::brands($p);
        $pending = $this->myPending($ctx, $pid);
        $mode = $pending[0] ?? null;
        $labels = $mode === 'blind' ? array_map(static fn ($i) => 'Muestra ' . chr(65 + $i), array_keys($brands)) : $brands;
        $v = ['pending' => $pending, 'mode' => $mode, 'labels' => $labels, 'category' => $p['category'], 'note' => $p['stimulus_note'],
              'scale' => (int) $p['scale'], 'within' => self::condition($ctx, $pid) === 'within'];
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['brands' => $brands, 'blind' => $outcome['blind'], 'branded' => $outcome['branded']];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['choice']) ? (float) $payload['choice'] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $out = ['arm' => $outcome['condition'] ?? self::condition($ctx, $pid), 'n_brands' => count(self::brands($ctx->params))];
        foreach (['blind', 'branded'] as $m) {
            for ($i = 1; $i <= 4; $i++) {
                $out[$m . '_' . $i] = $outcome[$m]['ratings'][$i - 1] ?? null;
            }
        }
        $out['choice_blind'] = $outcome['blind']['choice'] ?? null;
        $out['choice_branded'] = $outcome['branded']['choice'] ?? null;
        return $out;
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new BrandPreferenceBot($profileKey === 'default' ? 'random' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $k = (int) ($rows[0]['n_brands'] ?? 0);
        $brands = [];
        for ($i = 1; $i <= $k; $i++) {
            $brands[] = 'Marca ' . $i;
        }
        $mean = static function (array $rows, string $col): ?float {
            $v = array_filter(array_column($rows, $col), static fn ($x) => $x !== null);
            return $v ? round(array_sum($v) / count($v), 2) : null;
        };
        $blindM = $brandM = $blindS = $brandS = [];
        $nb = count(array_filter($rows, static fn ($r) => $r['choice_blind'] !== null));
        $nr = count(array_filter($rows, static fn ($r) => $r['choice_branded'] !== null));
        for ($i = 1; $i <= $k; $i++) {
            $blindM[] = $mean($rows, "blind_$i");
            $brandM[] = $mean($rows, "branded_$i");
            $blindS[] = self::pct(count(array_filter($rows, static fn ($r) => (int) $r['choice_blind'] === $i)), $nb);
            $brandS[] = self::pct(count(array_filter($rows, static fn ($r) => (int) $r['choice_branded'] === $i)), $nr);
        }
        $effect = isset($blindM[0], $brandM[0]) ? round($brandM[0] - $blindM[0], 2) : null;
        $within = array_values(array_filter($rows, static fn ($r) => $r['arm'] === 'within' && $r['choice_blind'] !== null && $r['choice_branded'] !== null));
        $switch = count(array_filter($within, static fn ($r) => (int) $r['choice_blind'] !== (int) $r['choice_branded']));
        $table = [];
        for ($i = 1; $i <= $k; $i++) {
            $table[] = self::stat("Marca $i a ciegas", array_column($rows, "blind_$i"));
            $table[] = self::stat("Marca $i con marca", array_column($rows, "branded_$i"));
        }
        return [
            'kpis' => [
                self::kpi('Efecto de marca (marca 1)', $effect === null ? '—' : ($effect > 0 ? '+' : '') . $effect, 'con marca − a ciegas, en puntos'),
                self::kpi('Preferencia por la marca 1', ($brandS[0] ?? null) === null ? '—' : $brandS[0] . ' %', 'a ciegas: ' . (($blindS[0] ?? null) === null ? '—' : $blindS[0] . ' %')),
                self::kpi('Cambian de preferida', ($s = self::pct($switch, count($within))) === null ? '—' : $s . ' %', 'diseño intrasujeto'),
                self::kpi('Participantes', count($rows), ''),
            ],
            'charts' => [
                ['title' => 'Calificación media por marca', 'note' => 'Comparación entre la evaluación a ciegas y con marca. El número de marca sigue el orden configurado en el experimento.', 'kind' => 'bar', 'labels' => $brands,
                 'series' => [['label' => 'A ciegas', 'data' => $blindM], ['label' => 'Con marca', 'data' => $brandM]], 'y' => ['title' => 'Calificación', 'min' => 0]],
                ['title' => 'Marca preferida', 'note' => 'Porcentaje que elige cada marca como su preferida.', 'kind' => 'bar', 'labels' => $brands,
                 'series' => [['label' => 'A ciegas (%)', 'data' => $blindS], ['label' => 'Con marca (%)', 'data' => $brandS]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => $table,
        ];
    }
}
