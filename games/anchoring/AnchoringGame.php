<?php
declare(strict_types=1);

namespace RamLab\Games\Anchoring;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Efecto anclaje con el paradigma de dos pasos (Tversky y Kahneman, 1974; Jacowitz y Kahneman, 1995):
 * primero una pregunta comparativa («¿mayor o menor que X?») con un ancla baja o alta asignada al
 * azar y luego una estimación absoluta. Índice de anclaje por pregunta:
 * (mediana con ancla alta − mediana con ancla baja) / (ancla alta − ancla baja).
 */
final class AnchoringGame extends BaseGame
{
    public const MAX_ITEMS = 6;

    protected function dir(): string
    {
        return __DIR__;
    }

    /** @return list<array{q:string,unit:string,low:float,high:float}> */
    public static function items(array $p): array
    {
        $out = [];
        foreach (preg_split('/\R/', (string) $p['items']) as $line) {
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) !== 4 || $parts[0] === '') {
                continue;
            }
            $lo = str_replace(',', '.', $parts[2]);
            $hi = str_replace(',', '.', $parts[3]);
            if (!is_numeric($lo) || !is_numeric($hi)) {
                continue;
            }
            $out[] = ['q' => $parts[0], 'unit' => $parts[1], 'low' => (float) $lo, 'high' => (float) $hi];
        }
        return $out;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        $lines = array_filter(array_map('trim', preg_split('/\R/', (string) $p['items'])), 'strlen');
        $items = self::items($p);
        if ($items === [] || count($items) !== count($lines)) {
            $e['items'] = 'Cada línea debe tener cuatro partes separadas por «|»: pregunta | unidad | ancla baja | ancla alta.';
        } elseif (count($items) > self::MAX_ITEMS) {
            $e['items'] = 'Se admiten hasta ' . self::MAX_ITEMS . ' preguntas.';
        } else {
            foreach ($items as $i => $it) {
                if ($it['low'] >= $it['high']) {
                    $e['items'] = 'En la pregunta ' . ($i + 1) . ' el ancla baja debe ser menor que la alta.';
                }
            }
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

    /** Ancla (low/high) de cada pregunta para el participante, por aleatorización simple reproducible. */
    public static function anchors(GroupContext $ctx, int $pid): array
    {
        $n = count(self::items($ctx->params));
        if ($ctx->params['assignment'] === 'per_person') {
            $dir = Prng::derive($ctx->seed, 'anchor:' . $pid)->chance(0.5) ? 'high' : 'low';
            return array_fill(0, $n, $dir);
        }
        $out = [];
        for ($i = 0; $i < $n; $i++) {
            $out[] = Prng::derive($ctx->seed, 'anchor:' . $pid . ':' . $i)->chance(0.5) ? 'high' : 'low';
        }
        return $out;
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'answer' ? $this->allMust($ctx, 'answers') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $items = self::items($ctx->params);
        $a = $payload['items'] ?? null;
        if ($type !== 'answers' || !is_array($a) || count($a) !== count($items)) {
            return [null, 'Responda todas las preguntas.'];
        }
        $out = [];
        foreach (array_values($a) as $i => $x) {
            $above = $x['above'] ?? null;
            $est = str_replace(',', '.', (string) ($x['estimate'] ?? ''));
            if (!in_array($above, [true, false, 1, 0, '1', '0'], true) || !is_numeric($est) || (float) $est < 0 || (float) $est > 1e12) {
                return [null, 'Responda las dos partes de la pregunta ' . ($i + 1) . '.'];
            }
            $out[] = ['above' => in_array($above, [true, 1, '1'], true), 'estimate' => round((float) $est, 2)];
        }
        return [['items' => $out], null];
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
        return ['payoffs' => [$pid => 0], 'outcome' => ['anchors' => self::anchors($ctx, $pid), 'answers' => $ctx->decision($pid, 'answers')['items'], 'rule' => 'anchoring']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $items = self::items($ctx->params);
        $anchors = self::anchors($ctx, $pid);
        $list = [];
        foreach ($items as $i => $it) {
            $list[] = ['q' => $it['q'], 'unit' => $it['unit'], 'anchor' => $anchors[$i] === 'high' ? $it['high'] : $it['low']];
        }
        $v = ['pending' => $this->myPending($ctx, $pid), 'items' => $list];
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['answers' => $outcome['answers']];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['items'][0]['estimate']) ? (float) $payload['items'][0]['estimate'] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $items = self::items($ctx->params);
        $anchors = $outcome['anchors'] ?? self::anchors($ctx, $pid);
        $out = ['assignment' => $ctx->params['assignment'], 'n_items' => count($items)];
        for ($i = 0; $i < self::MAX_ITEMS; $i++) {
            $k = $i + 1;
            $has = isset($items[$i]);
            $out["anchor_$k"] = $has ? $anchors[$i] : null;
            $out["anchor_value_$k"] = $has ? ($anchors[$i] === 'high' ? $items[$i]['high'] : $items[$i]['low']) : null;
            $ans = $outcome['answers'][$i] ?? null;
            $out["above_$k"] = $ans ? (int) $ans['above'] : null;
            $out["estimate_$k"] = $ans['estimate'] ?? null;
        }
        return $out;
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new AnchoringBot($profileKey === 'default' ? 'random' : $profileKey);
    }

    private static function median(array $v): ?float
    {
        $v = array_values(array_filter($v, static fn ($x) => $x !== null));
        if ($v === []) {
            return null;
        }
        sort($v);
        $n = count($v);
        return $n % 2 ? (float) $v[intdiv($n, 2)] : ($v[$n / 2 - 1] + $v[$n / 2]) / 2;
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['estimate_1'] !== null));
        $n = (int) ($rows[0]['n_items'] ?? 0);
        $labels = $low = $high = $ai = [];
        $table = [];
        for ($k = 1; $k <= $n; $k++) {
            $lo = array_values(array_filter($rows, static fn ($r) => $r["anchor_$k"] === 'low'));
            $hi = array_values(array_filter($rows, static fn ($r) => $r["anchor_$k"] === 'high'));
            $mLo = self::median(array_column($lo, "estimate_$k"));
            $mHi = self::median(array_column($hi, "estimate_$k"));
            $aLo = $lo[0]["anchor_value_$k"] ?? null;
            $aHi = $hi[0]["anchor_value_$k"] ?? null;
            $labels[] = 'Pregunta ' . $k;
            $low[] = $mLo;
            $high[] = $mHi;
            $ai[] = $mLo !== null && $mHi !== null && $aLo !== null && $aHi !== null && $aHi != $aLo ? round(($mHi - $mLo) / ($aHi - $aLo), 3) : null;
            $table[] = self::stat("Pregunta $k · ancla baja", array_column($lo, "estimate_$k"));
            $table[] = self::stat("Pregunta $k · ancla alta", array_column($hi, "estimate_$k"));
        }
        $valid = array_filter($ai, static fn ($x) => $x !== null);
        return [
            'kpis' => [
                self::kpi('Índice de anclaje medio', $valid ? round(array_sum($valid) / count($valid), 2) : '—', '0 = sin efecto · 1 = sigue al ancla por completo'),
                self::kpi('Preguntas', $n, ''),
                self::kpi('Participantes', count($rows), ''),
            ],
            'charts' => [
                ['title' => 'Mediana de las estimaciones según el ancla', 'note' => 'Cada pregunta tiene su propia escala; compare las barras dentro de cada pregunta.', 'kind' => 'bar', 'labels' => $labels,
                 'series' => [['label' => 'Ancla baja', 'data' => $low], ['label' => 'Ancla alta', 'data' => $high]], 'y' => ['title' => 'Mediana']],
                ['title' => 'Índice de anclaje por pregunta', 'note' => 'Diferencia de medianas dividida por la diferencia entre las anclas (Jacowitz y Kahneman, 1995).', 'kind' => 'bar', 'labels' => $labels,
                 'series' => [['label' => 'Índice de anclaje', 'data' => $ai]], 'y' => ['title' => 'Índice']],
            ],
            'table' => $table,
        ];
    }
}
