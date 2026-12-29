<?php
declare(strict_types=1);

namespace RamLab\Games\Legislative;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Negociación legislativa con regla cerrada (Baron y Ferejohn, 1989; Fréchette, Kagel y Lehrer,
 * 2003). En cada votación se sortea quien propone un reparto del presupuesto; todos votan y se
 * aprueba con mayoría simple. Si se rechaza, se sortea otra persona y el presupuesto se multiplica
 * por δ. Para acotar la duración de la sesión hay un máximo de votaciones; si ninguna se aprueba,
 * todos reciben cero. El equilibrio estacionario del modelo de horizonte infinito, que se usa como
 * referencia, predice aprobación inmediata con una coalición mínima: quien propone da δ·P/n a
 * (n − 1)/2 integrantes y se queda con el resto.
 */
final class LegislativeGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['group_size'] % 2 === 0) {
            $e['group_size'] = 'Use un número impar de integrantes para que haya mayoría.';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return (int) $params['group_size'];
    }

    public function roles(array $params): array
    {
        return ['member'];
    }

    public static function budgetAt(array $p, int $k): int
    {
        return (int) round((int) $p['budget'] * ((float) $p['delta']) ** ($k - 1));
    }

    /** Quien propone en la votación k: sorteo reproducible a partir de la semilla del grupo. */
    public static function proposer(GroupContext $ctx, int $k): int
    {
        $ids = $ctx->memberIds();
        return $ids[$ctx->prng("proposer:$k")->int(0, count($ids) - 1)];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'propose', 'k' => 1, 'proposals' => []];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $k = (int) ($ctx->state['k'] ?? 0);
        return match ($ctx->state['stage']) {
            'propose' => [[self::proposer($ctx, $k), 'propose' . $k]],
            'vote' => $this->allMust($ctx, 'vote' . $k),
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $k = (int) $ctx->state['k'];
        if ($type === 'propose' . $k) {
            $B = self::budgetAt($ctx->params, $k);
            $alloc = [];
            foreach ($ctx->memberIds() as $m) {
                $v = self::intIn($payload['alloc'][$ctx->letter($m)] ?? null, 0, $B);
                if ($v === null) {
                    return [null, 'Indique un monto entero para cada integrante.'];
                }
                $alloc[$ctx->letter($m)] = $v;
            }
            if (array_sum($alloc) !== $B) {
                return [null, "El reparto debe sumar exactamente $B."];
            }
            return [['alloc' => $alloc, 'k' => $k], null];
        }
        if ($type === 'vote' . $k) {
            if (!array_key_exists('yes', $payload)) {
                return [null, 'Vote a favor o en contra.'];
            }
            return [['yes' => in_array($payload['yes'], [true, 1, '1', 'true'], true), 'k' => $k], null];
        }
        return [null, 'Acción desconocida.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $st = $ctx->state;
        $k = (int) $st['k'];
        if (str_starts_with($type, 'propose')) {
            $st['proposals'][(string) $k] = ['proposer' => $ctx->letter($pid), 'alloc' => $payload['alloc'], 'votes' => []];
            $st['stage'] = 'vote';
            return $st;
        }
        $st['proposals'][(string) $k]['votes'][$ctx->letter($pid)] = $payload['yes'];
        if ($this->allMust($ctx->withDecision($pid, $type, $payload), 'vote' . $k) !== []) {
            return $st;
        }
        $yes = count(array_filter($st['proposals'][(string) $k]['votes']));
        $n = count($ctx->memberIds());
        if ($yes * 2 > $n) {
            return ['stage' => 'done', 'passed' => $k] + $st;
        }
        if ($k >= (int) $ctx->params['max_stages']) {
            return ['stage' => 'done', 'passed' => null] + $st;
        }
        return ['stage' => 'propose', 'k' => $k + 1] + $st;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $passed = $ctx->state['passed'] ?? null;
        $props = $ctx->state['proposals'] ?? [];
        $pay = [];
        foreach ($ctx->memberIds() as $m) {
            $pay[$m] = $passed === null ? 0 : (int) $props[(string) $passed]['alloc'][$ctx->letter($m)];
        }
        return ['payoffs' => $pay, 'outcome' => ['passed' => $passed, 'proposals' => $props, 'rule' => 'baron_ferejohn_closed']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $k = (int) ($ctx->state['k'] ?? 1);
        $me = $ctx->letter($pid);
        $letters = array_map(static fn ($m) => $ctx->letter($m), $ctx->memberIds());
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'k' => $k, 'max' => (int) $p['max_stages'],
            'budget' => self::budgetAt($p, $k), 'next_budget' => self::budgetAt($p, $k + 1), 'me' => $me, 'letters' => $letters, 'n' => count($letters), 'unit' => $p['unit'],
            'history' => [],
        ];
        foreach ($ctx->state['proposals'] ?? [] as $j => $pr) {
            $v['history'][] = ['k' => (int) $j, 'proposer' => $pr['proposer'], 'alloc' => $pr['alloc'], 'yes' => count(array_filter($pr['votes'])), 'complete' => count($pr['votes']) === count($letters)];
        }
        if ($ctx->state['stage'] === 'propose') {
            $v['proposer'] = $ctx->letter(self::proposer($ctx, $k));
        }
        if ($ctx->state['stage'] === 'vote') {
            $pr = $ctx->state['proposals'][(string) $k];
            $v['proposal'] = ['proposer' => $pr['proposer'], 'alloc' => $pr['alloc']];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $passed = $outcome['passed'];
                $v['outcome'] = ['passed' => $passed, 'my_payoff' => $passed === null ? 0 : (int) $outcome['proposals'][(string) $passed]['alloc'][$me],
                    'alloc' => $passed === null ? null : $outcome['proposals'][(string) $passed]['alloc'], 'proposer' => $passed === null ? null : $outcome['proposals'][(string) $passed]['proposer']];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return str_starts_with($type, 'vote') ? (float) !empty($payload['yes']) : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $me = $ctx->letter($pid);
        $passed = $outcome['passed'] ?? null;
        $props = $outcome['proposals'] ?? null;
        $pr = $passed !== null ? $props[(string) $passed] : null;
        $coal = $pr === null ? null : count(array_filter($pr['alloc'], static fn ($a, $l) => $l !== $pr['proposer'] && $a > 0, ARRAY_FILTER_USE_BOTH));
        $yes = null;
        if ($props !== null) {
            $yes = 0;
            foreach ($props as $x) {
                $yes += (int) !empty($x['votes'][$me]);
            }
        }
        return [
            'passed_stage' => $passed,
            'share' => $pr === null ? ($props === null ? null : 0) : (int) $pr['alloc'][$me],
            'was_proposer' => $pr === null ? ($props === null ? null : 0) : (int) ($pr['proposer'] === $me),
            'proposer_share_pct' => $pr === null ? null : round($pr['alloc'][$pr['proposer']] / max(1, self::budgetAt($p, (int) $passed)), 4),
            'coalition' => $coal,
            'mwc' => $coal === null ? null : (int) ($coal === intdiv($n - 1, 2)),
            'yes_votes' => $yes,
            'group_size' => $n,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new LegislativeBot($profileKey === 'default' ? 'equilibrium' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['share'] !== null));
        // Una observación por comité: la fila de quien propuso el reparto aprobado (o la primera, si no hubo).
        $byGroup = [];
        foreach ($rows as $r) {
            $key = $r['session'] . '|' . $r['round'] . '|' . $r['group'];
            if (!isset($byGroup[$key]) || (int) $r['was_proposer'] === 1) {
                $byGroup[$key] = $r;
            }
        }
        $g = array_values($byGroup);
        $n = count($g);
        $passedG = array_values(array_filter($g, static fn ($r) => $r['passed_stage'] !== null));
        $first = count(array_filter($passedG, static fn ($r) => (int) $r['passed_stage'] === 1));
        $size = $n ? (int) $g[0]['group_size'] : 5;
        $coal = array_fill(0, $size, 0);
        foreach ($passedG as $r) {
            $coal[(int) $r['coalition']]++;
        }
        $prop = self::byRound($passedG, 'proposer_share_pct', 100);
        return [
            'kpis' => [
                self::kpi('Comités', $n, 'grupos × rondas'),
                self::kpi('Aprobados en la primera votación', ($a = self::pct($first, $n)) === null ? '—' : $a . ' %', 'el equilibrio predice 100 %'),
                self::kpi('Coaliciones mínimas ganadoras', ($b = self::pct(array_sum(array_column($passedG, 'mwc')), count($passedG))) === null ? '—' : $b . ' %', 'de los repartos aprobados'),
                self::kpi('Parte media de quien propone', $passedG ? round(array_sum(array_column($passedG, 'proposer_share_pct')) / count($passedG) * 100, 1) . ' %' : '—', 'del presupuesto vigente'),
            ],
            'charts' => [
                ['title' => 'Integrantes que reciben algo además de quien propone', 'note' => 'Una coalición mínima ganadora incluye a ' . intdiv($size - 1, 2) . ' integrantes además de quien propone.', 'kind' => 'bar',
                 'labels' => array_map('strval', range(0, $size - 1)), 'series' => [['label' => 'Repartos aprobados', 'data' => $coal]], 'y' => ['title' => 'Repartos', 'precision' => 0], 'x' => ['title' => 'Integrantes en la coalición']],
                ['title' => 'Parte de quien propone por ronda', 'kind' => 'line', 'labels' => $prop['labels'], 'series' => [['label' => 'Parte del proponente (%)', 'data' => $prop['data']]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => [self::stat('Parte recibida', array_column($rows, 'share')), self::stat('Votación en que se aprobó', array_column($passedG, 'passed_stage'))],
        ];
    }
}
