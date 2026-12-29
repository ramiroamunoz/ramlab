<?php
declare(strict_types=1);

namespace RamLab\Games\Framing;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Efecto encuadre, entre sujetos y con aleatorización simple por participante:
 *  - Elección arriesgada (Tversky y Kahneman, 1981): 600 personas en riesgo; programa seguro
 *    (200 se salvan / 400 mueren) frente a programa arriesgado (1/3 de que se salven las 600).
 *    Ambos programas tienen el mismo valor esperado en los dos encuadres.
 *  - Atributo (Levin y Gaeth, 1988): el mismo producto descrito en forma positiva o negativa;
 *    se mide la calidad percibida y la intención de compra.
 */
final class FramingGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$p['risky'] && !$p['attribute']) {
            $e['risky'] = 'Incluya al menos uno de los dos problemas.';
        }
        if ($p['attribute'] && ($p['attr_product'] === '' || $p['attr_positive'] === '' || $p['attr_negative'] === '')) {
            $e['attr_product'] = 'Complete el producto y sus dos descripciones.';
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
        return ['respondent'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'answer'];
    }

    public static function frames(GroupContext $ctx, int $pid): array
    {
        return [
            'risky' => Prng::derive($ctx->seed, 'frame:risky:' . $pid)->chance(0.5) ? 'loss' : 'gain',
            'attr' => Prng::derive($ctx->seed, 'frame:attr:' . $pid)->chance(0.5) ? 'negative' : 'positive',
        ];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'answer' ? $this->allMust($ctx, 'answers') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        if ($type !== 'answers') {
            return [null, 'Acción no reconocida.'];
        }
        $out = [];
        if ($p['risky']) {
            if (!in_array($payload['risky'] ?? null, ['safe', 'risky'], true)) {
                return [null, 'Elija uno de los dos programas.'];
            }
            $out['risky'] = $payload['risky'];
        }
        if ($p['attribute']) {
            $q = self::intIn($payload['quality'] ?? null, 1, 7);
            $b = self::intIn($payload['buy'] ?? null, 1, 7);
            if ($q === null || $b === null) {
                return [null, 'Califique la calidad y la intención de compra de 1 a 7.'];
            }
            $out['quality'] = $q;
            $out['buy'] = $b;
        }
        return [$out, null];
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
        return ['payoffs' => [$pid => 0], 'outcome' => ['frames' => self::frames($ctx, $pid), 'answers' => $ctx->decision($pid, 'answers'), 'rule' => 'framing']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $f = self::frames($ctx, $pid);
        $v = ['pending' => $this->myPending($ctx, $pid), 'risky' => (bool) $p['risky'], 'attribute' => (bool) $p['attribute'], 'frame_risky' => $f['risky'],
              'product' => $p['attr_product'], 'description' => $f['attr'] === 'positive' ? $p['attr_positive'] : $p['attr_negative']];
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['done' => true];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['risky']) ? (float) ($payload['risky'] === 'risky') : (isset($payload['quality']) ? (float) $payload['quality'] : null);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $f = $outcome['frames'] ?? self::frames($ctx, $pid);
        $a = $outcome['answers'] ?? [];
        return [
            'frame_risky' => $p['risky'] ? $f['risky'] : null,
            'chose_risky' => isset($a['risky']) ? (int) ($a['risky'] === 'risky') : null,
            'frame_attr' => $p['attribute'] ? $f['attr'] : null,
            'attr_quality' => $a['quality'] ?? null,
            'attr_buy' => $a['buy'] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new FramingBot($profileKey === 'default' ? 'random' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $share = function (string $frame) use ($rows): ?float {
            $g = array_filter($rows, static fn ($r) => $r['frame_risky'] === $frame && $r['chose_risky'] !== null);
            return self::pct(array_sum(array_column($g, 'chose_risky')), count($g));
        };
        $mean = static function (string $frame, string $col) use ($rows): ?float {
            $v = array_filter(array_column(array_filter($rows, static fn ($r) => $r['frame_attr'] === $frame), $col), static fn ($x) => $x !== null);
            return $v ? round(array_sum($v) / count($v), 2) : null;
        };
        $gain = $share('gain');
        $loss = $share('loss');
        $charts = [];
        $kpis = [];
        if (array_filter(array_column($rows, 'chose_risky'), static fn ($x) => $x !== null)) {
            $kpis[] = self::kpi('Arriesgado · ganancias', $gain === null ? '—' : $gain . ' %', 'Tversky y Kahneman (1981): 28 %');
            $kpis[] = self::kpi('Arriesgado · pérdidas', $loss === null ? '—' : $loss . ' %', 'Tversky y Kahneman (1981): 78 %');
            $charts[] = ['title' => 'Elección del programa arriesgado según el encuadre', 'note' => 'Porcentaje que elige el programa arriesgado. Las barras de referencia reproducen los porcentajes publicados por Tversky y Kahneman (1981).', 'kind' => 'bar',
                'labels' => ['Encuadre de ganancias', 'Encuadre de pérdidas'],
                'series' => [['label' => 'Este grupo (%)', 'data' => [$gain, $loss]], ['label' => 'Referencia publicada (%)', 'data' => [28, 78]]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]];
        }
        if (array_filter(array_column($rows, 'attr_quality'), static fn ($x) => $x !== null)) {
            $qp = $mean('positive', 'attr_quality');
            $qn = $mean('negative', 'attr_quality');
            $kpis[] = self::kpi('Calidad · positivo vs. negativo', ($qp ?? '—') . ' / ' . ($qn ?? '—'), 'escala de 1 a 7');
            $charts[] = ['title' => 'Encuadre de atributo', 'note' => 'Calidad percibida e intención de compra (1 a 7) según la descripción positiva o negativa del mismo producto (Levin y Gaeth, 1988).', 'kind' => 'bar',
                'labels' => ['Calidad percibida', 'Intención de compra'],
                'series' => [['label' => 'Descripción positiva', 'data' => [$qp, $mean('positive', 'attr_buy')]], ['label' => 'Descripción negativa', 'data' => [$qn, $mean('negative', 'attr_buy')]]], 'y' => ['title' => 'Media', 'min' => 1, 'max' => 7]];
        }
        $kpis[] = self::kpi('Participantes', count($rows), '');
        return [
            'kpis' => $kpis,
            'charts' => $charts,
            'table' => [
                self::stat('Eligió arriesgado · ganancias', array_column(array_filter($rows, static fn ($r) => $r['frame_risky'] === 'gain'), 'chose_risky')),
                self::stat('Eligió arriesgado · pérdidas', array_column(array_filter($rows, static fn ($r) => $r['frame_risky'] === 'loss'), 'chose_risky')),
                self::stat('Calidad · positivo', array_column(array_filter($rows, static fn ($r) => $r['frame_attr'] === 'positive'), 'attr_quality')),
                self::stat('Calidad · negativo', array_column(array_filter($rows, static fn ($r) => $r['frame_attr'] === 'negative'), 'attr_quality')),
                self::stat('Intención · positivo', array_column(array_filter($rows, static fn ($r) => $r['frame_attr'] === 'positive'), 'attr_buy')),
                self::stat('Intención · negativo', array_column(array_filter($rows, static fn ($r) => $r['frame_attr'] === 'negative'), 'attr_buy')),
            ],
        ];
    }
}
