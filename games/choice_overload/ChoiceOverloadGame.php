<?php
declare(strict_types=1);

namespace RamLab\Games\ChoiceOverload;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Sobrecarga de opciones (Iyengar y Lepper, 2000, estudio 3). La persona elige un bombón entre 6 o entre
 * 30, valora el proceso (disfrute, dificultad, frustración), su elección (satisfacción, duda) y decide
 * entre una caja de cuatro bombones y un monto en efectivo. El surtido de 30 combina 3 coberturas con 10
 * rellenos (redacción propia); el de 6 es un subconjunto sorteado por participante.
 */
final class ChoiceOverloadGame extends BaseGame
{
    public const COATINGS = ['a' => 'Chocolate amargo 70 %', 'l' => 'Chocolate con leche', 'w' => 'Chocolate blanco'];
    public const FILLINGS = ['achachairu' => 'achachairú', 'copoazu' => 'copoazú', 'maracuya' => 'maracuyá', 'frutilla' => 'frutilla', 'coco' => 'coco',
        'cafe' => 'café', 'almendra' => 'praliné de almendra', 'castana' => 'castaña amazónica', 'caramelo' => 'caramelo salado', 'menta' => 'menta'];
    public const SCALES = ['enjoyment', 'difficulty', 'frustration', 'satisfaction', 'regret'];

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
        return ['chooser'];
    }

    /** @return array<string, string> código => nombre, en el orden de presentación */
    public static function catalog(): array
    {
        $out = [];
        foreach (self::COATINGS as $c => $cn) {
            foreach (self::FILLINGS as $f => $fn) {
                $out[$c . '-' . $f] = $cn . ' relleno de ' . $fn;
            }
        }
        return $out;
    }

    public static function conditionOf(GroupContext $ctx, int $pid): string
    {
        $c = $ctx->params['condition'];
        return $c === 'random' ? (Prng::derive($ctx->seed, 'co:' . $pid)->chance(0.5) ? 'small' : 'large') : $c;
    }

    /** @return string[] códigos mostrados a esta persona */
    public static function optionsFor(GroupContext $ctx, int $pid): array
    {
        $all = array_keys(self::catalog());
        $prng = Prng::derive($ctx->seed, 'co-set:' . $pid);
        if (self::conditionOf($ctx, $pid) === 'large') {
            return $prng->shuffle($all);
        }
        // Seis bombones distintos en cobertura y relleno: 2 de cada cobertura, rellenos sin repetir.
        $fill = $prng->shuffle(array_keys(self::FILLINGS));
        $coat = $prng->shuffle(['a', 'a', 'l', 'l', 'w', 'w']);
        return array_map(static fn ($i) => $coat[$i] . '-' . $fill[$i], range(0, 5));
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $s = $ctx->state['stage'];
        return $s === 'done' ? [] : [[$ctx->memberIds()[0], $s]];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type === 'choose') {
            $c = (string) ($payload['choice'] ?? '');
            return in_array($c, self::optionsFor($ctx, $pid), true) ? [['choice' => $c], null] : [null, 'Elija uno de los bombones mostrados.'];
        }
        $keys = $type === 'process' ? ['enjoyment', 'difficulty', 'frustration'] : ['satisfaction', 'regret'];
        $out = [];
        foreach ($keys as $k) {
            $v = self::intIn($payload[$k] ?? null, 1, 7);
            if ($v === null) {
                return [null, 'Responda todas las preguntas.'];
            }
            $out[$k] = $v;
        }
        if ($type === 'after') {
            $t = $payload['take'] ?? '';
            if (!in_array($t, ['product', 'cash'], true)) {
                return [null, 'Indique qué prefiere como compensación.'];
            }
            $out['take'] = $t;
        }
        return [$out, null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => ['choose' => 'process', 'process' => 'after', 'after' => 'done'][$type]];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        $p = $ctx->decision($pid, 'process');
        $a = $ctx->decision($pid, 'after');
        $o = ['rule' => 'choice_overload', 'condition' => self::conditionOf($ctx, $pid), 'n' => count(self::optionsFor($ctx, $pid)),
            'choice' => $ctx->decision($pid, 'choose')['choice']] + $p + $a;
        return ['payoffs' => [$pid => 0.0], 'outcome' => $o];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $cat = self::catalog();
        $v = ['pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'cash' => (int) $ctx->params['cash'], 'currency' => $ctx->params['currency']];
        if ($ctx->state['stage'] === 'choose') {
            $v['options'] = array_map(static fn ($c) => ['code' => $c, 'name' => $cat[$c], 'coat' => substr($c, 0, 1)], self::optionsFor($ctx, $pid));
        }
        $ch = $ctx->decision($pid, 'choose');
        if ($ch) {
            $v['chosen'] = $cat[$ch['choice']];
        }
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['n' => $outcome['n'], 'chosen' => $cat[$outcome['choice']], 'take' => $outcome['take'], 'satisfaction' => $outcome['satisfaction']];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return match ($type) {
            'process' => (float) $payload['difficulty'],
            'after' => (float) $payload['satisfaction'],
            default => null,
        };
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $o = $outcome ?? [];
        $out = ['assortment' => $o['condition'] ?? self::conditionOf($ctx, $pid), 'n_options' => $o['n'] ?? null, 'choice' => $o['choice'] ?? null];
        foreach (self::SCALES as $k) {
            $out[$k] = $o[$k] ?? null;
        }
        $out['took_product'] = isset($o['take']) ? (int) ($o['take'] === 'product') : null;
        return $out;
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new ChoiceOverloadBot($profileKey === 'default' ? 'overloaded' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['took_product'] !== null));
        $g = ['small' => [], 'large' => []];
        foreach ($rows as $r) {
            $g[$r['assortment']][] = $r;
        }
        $mean = static function (array $rs, string $k) {
            $v = array_column($rs, $k);
            return $v ? round(array_sum($v) / count($v), 2) : null;
        };
        $share = static fn (array $rs) => $rs ? self::pct(array_sum(array_column($rs, 'took_product')), count($rs)) : null;
        $f = static fn ($x, $s = '') => $x === null ? '—' : str_replace('.', ',', (string) $x) . $s;
        $labels = ['Disfrute', 'Dificultad', 'Frustración', 'Satisfacción', 'Duda'];
        return [
            'kpis' => [
                self::kpi('Eligen la caja · 6 opciones', $f($share($g['small']), ' %'), 'Iyengar y Lepper (2000): 48 %'),
                self::kpi('Eligen la caja · 30 opciones', $f($share($g['large']), ' %'), 'Iyengar y Lepper (2000): 12 %'),
                self::kpi('Satisfacción · 6 / 30', $f($mean($g['small'], 'satisfaction')) . ' / ' . $f($mean($g['large'], 'satisfaction')), 'escala de 1 a 7'),
                self::kpi('Participantes', count($g['small']) . ' / ' . count($g['large']), 'con 6 / con 30 opciones'),
            ],
            'charts' => [['title' => 'Valoraciones según el tamaño del surtido', 'note' => 'Medias en escalas de 1 a 7. En el original, quienes tuvieron 30 opciones disfrutaron más al elegir, pero la elección les resultó más difícil y frustrante.', 'kind' => 'bar',
                'labels' => $labels,
                'series' => [['label' => '6 opciones', 'data' => array_map(static fn ($k) => $mean($g['small'], $k), self::SCALES)], ['label' => '30 opciones', 'data' => array_map(static fn ($k) => $mean($g['large'], $k), self::SCALES)]],
                'y' => ['min' => 1, 'max' => 7, 'title' => 'Media (1–7)']]],
            'table' => array_merge(...array_map(static fn ($k, $l) => [self::stat($l . ' · 6 opciones', array_column($g['small'], $k)), self::stat($l . ' · 30 opciones', array_column($g['large'], $k))], self::SCALES, $labels)),
        ];
    }
}
