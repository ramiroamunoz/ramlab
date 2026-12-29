<?php
declare(strict_types=1);

namespace RamLab\Games\Fishery;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Recurso renovable compartido (simulación didáctica). El grupo parte de un stock igual a la
 * capacidad K. En cada ronda cada integrante solicita una extracción; si el total supera el stock,
 * se raciona en proporción a lo pedido. Lo que queda (R) se regenera según el crecimiento logístico
 * R + g·R·(1 − R/K), sin superar K. La máxima regeneración posible, g·K/4, se alcanza con R = K/2.
 * Inspirada en la tragedia de los comunes (Hardin, 1968) y en los experimentos con recursos
 * renovables y crecimiento lento o rápido (Fischer, Irlenbusch y Sadrieh, 2004); los parámetros
 * son configurables y no reproducen un estudio particular.
 */
final class FisheryGame extends BaseGame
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
        return (int) $params['group_size'];
    }

    public function roles(array $params): array
    {
        return ['player'];
    }

    public static function regrow(array $p, float $r): float
    {
        $k = (float) $p['capacity'];
        return round(min($k, $r + (float) $p['growth'] * $r * (1 - $r / $k)), 2);
    }

    /**
     * Extracción total que deja el stock igual tras regenerar: se resuelve R + gR(1 − R/K) = S
     * para el remanente R menor y la extracción sostenible es S − R.
     */
    public static function sustainable(array $p, float $s): float
    {
        $g = (float) $p['growth'];
        $k = (float) $p['capacity'];
        if ($s <= 0) {
            return 0.0;
        }
        $disc = max(0.0, (1 + $g) ** 2 - 4 * $g * $s / $k);
        $r = ((1 + $g) - sqrt($disc)) / (2 * $g / $k);
        return round(max(0.0, $s - $r), 2);
    }

    /** Stock al inicio de la ronda actual, a partir del historial del grupo. */
    public static function stock(GroupContext $ctx): float
    {
        $stock = (float) $ctx->params['capacity'];
        $lastRound = 0;
        foreach ($ctx->memberIds() as $pid) {
            foreach ($ctx->history[$pid] ?? [] as $h) {
                if ((int) $h['round'] > $lastRound && isset($h['outcome']['stock_next'])) {
                    $lastRound = (int) $h['round'];
                    $stock = (float) $h['outcome']['stock_next'];
                }
            }
        }
        return $stock;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'harvest'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'harvest' ? $this->allMust($ctx, 'harvest') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $v = self::intIn($payload['amount'] ?? null, 0, (int) $ctx->params['max_harvest']);
        return $v === null ? [null, "Extraiga entre 0 y {$ctx->params['max_harvest']} unidades."] : [['amount' => $v], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->allMust($ctx, 'harvest') === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    /** Asigna lo pedido, o lo racionado en proporción si el stock no alcanza. */
    public static function allocate(array $requests, float $stock): array
    {
        $total = array_sum($requests);
        if ($total <= $stock) {
            return array_map('floatval', $requests);
        }
        $out = [];
        foreach ($requests as $pid => $r) {
            $out[$pid] = $total > 0 ? round($stock * $r / $total, 2) : 0.0;
        }
        return $out;
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $stock = self::stock($ctx);
        $req = [];
        foreach ($ctx->memberIds() as $pid) {
            $req[$pid] = (int) $ctx->decision($pid, 'harvest')['amount'];
        }
        $got = self::allocate($req, $stock);
        $left = max(0.0, round($stock - array_sum($got), 2));
        $next = self::regrow($p, $left);
        $pay = [];
        foreach ($got as $pid => $g) {
            $pay[$pid] = round($g * (float) $p['price'], 2);
        }
        return ['payoffs' => $pay, 'outcome' => [
            'stock_start' => $stock, 'requests' => $req, 'harvests' => $got, 'left' => $left, 'stock_next' => $next,
            'sustainable' => self::sustainable($p, $stock), 'rule' => 'logistic_fishery',
        ]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $stock = $outcome['stock_start'] ?? self::stock($ctx);
        $n = count($ctx->memberIds());
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'stock' => $stock, 'capacity' => (int) $p['capacity'],
            'max' => (int) $p['max_harvest'], 'n' => $n, 'price' => (float) $p['price'], 'unit' => $p['unit'],
            'msy' => round((float) $p['growth'] * (float) $p['capacity'] / 4, 2), 'round' => $ctx->roundNo, 'rounds' => (int) $p['rounds'],
        ];
        // Ayuda: stock de la ronda siguiente según la extracción total del grupo.
        $v['preview'] = [];
        $maxH = min((float) $stock, $n * (int) $p['max_harvest']);
        foreach ([0, 0.25, 0.5, 0.75, 1] as $f) {
            $h = round($maxH * $f);
            $v['preview'][] = ['group' => $h, 'next' => self::regrow($p, max(0.0, (float) $stock - $h))];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $v['outcome'] = [
                    'request' => $outcome['requests'][$pid], 'harvest' => $outcome['harvests'][$pid], 'group' => round(array_sum($outcome['harvests']), 2),
                    'stock_start' => $outcome['stock_start'], 'stock_next' => $outcome['stock_next'], 'my_payoff' => round($outcome['harvests'][$pid] * (float) $p['price'], 2),
                ];
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $n = count($ctx->memberIds());
        return [
            'request' => $outcome['requests'][$pid] ?? null,
            'harvest' => $outcome['harvests'][$pid] ?? null,
            'stock_start' => $outcome['stock_start'] ?? null,
            'group_harvest' => isset($outcome['harvests']) ? round(array_sum($outcome['harvests']), 2) : null,
            'stock_next' => $outcome['stock_next'] ?? null,
            'sustainable_share' => isset($outcome['sustainable']) ? round($outcome['sustainable'] / $n, 4) : null,
            'collapsed' => isset($outcome['stock_next']) ? (int) ($outcome['stock_next'] <= 0.0) : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new FisheryBot($profileKey === 'default' ? 'conditional' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['request'] !== null));
        $n = count($rows);
        $stock = self::byRound($rows, 'stock_start');
        $req = self::byRound($rows, 'request');
        $sus = self::byRound($rows, 'sustainable_share');
        $lastRound = $n ? max(array_map('intval', array_column($rows, 'round'))) : 0;
        $final = array_filter($rows, static fn ($r) => (int) $r['round'] === $lastRound);
        $groups = [];
        foreach ($final as $r) {
            $groups[$r['session'] . '|' . $r['group']] = (int) $r['collapsed'];
        }
        return [
            'kpis' => [
                self::kpi('Extracción media solicitada', $n ? round(array_sum(array_column($rows, 'request')) / $n, 2) : '—', 'unidades por persona y ronda'),
                self::kpi('Parte sostenible media', $n ? round(array_sum(array_column($rows, 'sustainable_share')) / $n, 2) : '—', 'lo que el stock repone, por persona'),
                self::kpi('Grupos con el recurso agotado', ($x = self::pct(array_sum($groups), count($groups))) === null ? '—' : $x . ' %', 'al final de la última ronda'),
            ],
            'charts' => [
                ['title' => 'Stock medio al inicio de cada ronda', 'kind' => 'line', 'labels' => $stock['labels'], 'series' => [['label' => 'Stock', 'data' => $stock['data']]], 'y' => ['title' => 'Unidades', 'min' => 0]],
                ['title' => 'Extracción solicitada frente a la parte sostenible', 'note' => 'Si la extracción supera la línea punteada, el stock disminuye.', 'kind' => 'line', 'labels' => $req['labels'],
                 'series' => [['label' => 'Solicitado por persona', 'data' => $req['data']], ['label' => 'Parte sostenible', 'data' => $sus['data'], 'dash' => true]], 'y' => ['title' => 'Unidades', 'min' => 0]],
            ],
            'table' => [self::stat('Extracción solicitada', array_column($rows, 'request')), self::stat('Extracción obtenida', array_column($rows, 'harvest')), self::stat('Stock al inicio', array_column($rows, 'stock_start'))],
        ];
    }
}
