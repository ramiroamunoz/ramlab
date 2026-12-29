<?php
declare(strict_types=1);

namespace RamLab\Games\AuctionClock;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Subastas de reloj con valores privados (Vickrey, 1961; Coppinger, Smith y Titus, 1980).
 *
 * Inglesa (reloj ascendente, «botón japonés»): el precio sube un paso por tic desde el mínimo.
 * Cada postor se retira cuando quiere; al quedar uno solo, gana y paga el precio al que se
 * retiró el penúltimo. Si el reloj llega al máximo con varios activos, se sortea entre ellos.
 *
 * Holandesa (reloj descendente): el precio baja un paso por tic desde el máximo; el primero
 * que acepta compra a ese precio. Si llega al mínimo sin compradores, el objeto no se vende.
 *
 * El precio lo calcula siempre el servidor a partir de la hora de recepción. Los agentes
 * registran al inicio el precio al que actuarán (orden límite) y el motor los «despierta»
 * en ese instante mediante wakeAt().
 */
final class AuctionClockGame extends BaseGame
{
    /** Segundos de preparación antes de que el reloj comience a moverse. */
    public const LEAD = 4.0;

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['value_max'] <= $p['value_min']) {
            $e['value_max'] = 'El valor máximo debe ser mayor que el mínimo.';
        }
        if (($p['value_max'] - $p['value_min']) / max(1, $p['step']) > 400) {
            $e['step'] = 'Con ese paso el reloj tardaría demasiado; use un paso mayor.';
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
        return ['bidder'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'clock'];
    }

    /* ----------------------------------------------------------- Reloj */

    public static function values(GroupContext $ctx): array
    {
        $prng = $ctx->prng('values');
        $out = [];
        foreach ($ctx->memberIds() as $pid) {
            $out[$pid] = $prng->int((int) $ctx->params['value_min'], (int) $ctx->params['value_max']);
        }
        return $out;
    }

    private static function start(GroupContext $ctx): float
    {
        return (float) ($ctx->state['t0'] ?? $ctx->now) + self::LEAD;
    }

    /** Último paso del reloj (en el que se alcanza el precio extremo). */
    public static function lastTick(array $p): int
    {
        return (int) ceil(($p['value_max'] - $p['value_min']) / $p['step']);
    }

    public static function priceAt(array $p, int $k): int
    {
        $k = max(0, $k);
        return $p['format'] === 'english'
            ? min((int) $p['value_max'], (int) $p['value_min'] + $k * (int) $p['step'])
            : max((int) $p['value_min'], (int) $p['value_max'] - $k * (int) $p['step']);
    }

    private static function tickAt(GroupContext $ctx, float $t): int
    {
        return (int) floor(($t - self::start($ctx)) / (float) $ctx->params['tick_seconds']);
    }

    private static function timeOfTick(GroupContext $ctx, int $k): float
    {
        return self::start($ctx) + $k * (float) $ctx->params['tick_seconds'];
    }

    /** Paso en que actúa una orden límite (null si nunca se activa). */
    public static function tickForLimit(array $p, float $limit): ?int
    {
        if ($p['format'] === 'english') {
            if ($limit > $p['value_max']) {
                return null;
            }
            return max(0, (int) ceil(($limit - $p['value_min']) / $p['step']));
        }
        if ($limit < $p['value_min']) {
            return null;
        }
        return max(0, (int) ceil(($p['value_max'] - $limit) / $p['step']));
    }

    /** Instante en que termina el reloj si nadie lo detiene antes. */
    private static function endTime(GroupContext $ctx): float
    {
        return self::timeOfTick($ctx, self::lastTick($ctx->params) + 1);
    }

    /**
     * Acciones (humanas y programadas) ordenadas en el tiempo.
     * @return list<array{pid:int,t:float,price:int,bot:bool}>
     */
    private static function events(GroupContext $ctx): array
    {
        $ev = [];
        foreach ($ctx->memberIds() as $pid) {
            $d = $ctx->decision($pid, 'act');
            if ($d === null) {
                continue;
            }
            if (isset($d['limit'])) {
                $k = self::tickForLimit($ctx->params, (float) $d['limit']);
                if ($k !== null) {
                    $ev[] = ['pid' => $pid, 't' => self::timeOfTick($ctx, $k), 'price' => self::priceAt($ctx->params, $k), 'bot' => true];
                }
            } else {
                $ev[] = ['pid' => $pid, 't' => (float) $d['t'], 'price' => (int) $d['price'], 'bot' => false];
            }
        }
        usort($ev, static fn ($a, $b) => $a['t'] <=> $b['t'] ?: $a['pid'] <=> $b['pid']);
        return $ev;
    }

    /**
     * Estado del reloj en el instante $now.
     * @return array{ended:bool, winner:?int, price:?int, end_t:?float, active:int[], acted:array<int,array{t:float,price:int}>}
     */
    public static function timeline(GroupContext $ctx, float $now): array
    {
        $p = $ctx->params;
        $active = $ctx->memberIds();
        $acted = [];
        $ev = array_values(array_filter(self::events($ctx), static fn ($e) => $e['t'] <= $now));
        if ($p['format'] === 'dutch') {
            if ($ev !== []) {
                $first = array_values(array_filter($ev, static fn ($e) => $e['t'] === $ev[0]['t']));
                $winner = count($first) > 1 ? $ctx->prng('tie')->shuffle(array_column($first, 'pid'))[0] : $first[0]['pid'];
                $w = array_values(array_filter($first, static fn ($e) => $e['pid'] === $winner))[0];
                return ['ended' => true, 'winner' => $winner, 'price' => $w['price'], 'end_t' => $w['t'], 'active' => $active, 'acted' => [$winner => ['t' => $w['t'], 'price' => $w['price']]]];
            }
            $end = self::endTime($ctx);
            return ['ended' => $now >= $end, 'winner' => null, 'price' => null, 'end_t' => $now >= $end ? $end : null, 'active' => $active, 'acted' => []];
        }
        // Inglesa: se procesan las salidas agrupadas por instante.
        $i = 0;
        while ($i < count($ev)) {
            $t = $ev[$i]['t'];
            $batch = [];
            while ($i < count($ev) && $ev[$i]['t'] === $t) {
                if (in_array($ev[$i]['pid'], $active, true)) {
                    $batch[] = $ev[$i];
                }
                $i++;
            }
            if ($batch === []) {
                continue;
            }
            $leaving = array_column($batch, 'pid');
            $rest = array_values(array_diff($active, $leaving));
            if ($rest === []) {
                // Los últimos se retiran a la vez: se sortea entre ellos y paga ese precio.
                $winner = $ctx->prng('tie')->shuffle($leaving)[0];
                foreach ($batch as $e) {
                    if ($e['pid'] !== $winner) {
                        $acted[$e['pid']] = ['t' => $e['t'], 'price' => $e['price']];
                    }
                }
                return ['ended' => true, 'winner' => $winner, 'price' => $batch[0]['price'], 'end_t' => $t, 'active' => [$winner], 'acted' => $acted];
            }
            foreach ($batch as $e) {
                $acted[$e['pid']] = ['t' => $e['t'], 'price' => $e['price']];
            }
            $active = $rest;
            if (count($active) === 1) {
                return ['ended' => true, 'winner' => $active[0], 'price' => $batch[0]['price'], 'end_t' => $t, 'active' => $active, 'acted' => $acted];
            }
        }
        $end = self::endTime($ctx);
        if ($now >= $end) {
            $winner = $ctx->prng('cap')->shuffle($active)[0];
            return ['ended' => true, 'winner' => $winner, 'price' => (int) $p['value_max'], 'end_t' => $end, 'active' => $active, 'acted' => $acted];
        }
        return ['ended' => false, 'winner' => null, 'price' => null, 'end_t' => null, 'active' => $active, 'acted' => $acted];
    }

    /* ---------------------------------------------------- Contrato */

    public function pendingActions(GroupContext $ctx): array
    {
        $tl = self::timeline($ctx, $ctx->now);
        if ($tl['ended']) {
            return [];
        }
        $out = [];
        foreach ($ctx->memberIds() as $pid) {
            if ($ctx->decision($pid, 'act') === null && in_array($pid, $tl['active'], true)) {
                $out[] = [$pid, 'act'];
            }
        }
        return $out;
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type !== 'act') {
            return [null, 'Acción no reconocida.'];
        }
        if ($ctx->isBot($pid)) {
            $l = filter_var($payload['limit'] ?? null, FILTER_VALIDATE_FLOAT);
            return $l === false ? [null, 'Orden de agente inválida.'] : [['limit' => round($l, 2)], null];
        }
        if (self::timeline($ctx, $ctx->now)['ended']) {
            return [null, 'La subasta ya terminó.'];
        }
        $k = self::tickAt($ctx, $ctx->now);
        if ($ctx->params['format'] === 'dutch' && $k < 0) {
            return [null, 'El reloj todavía no comenzó.'];
        }
        return [['t' => round($ctx->now, 3), 'price' => self::priceAt($ctx->params, $k), 'tick' => max(0, $k)], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return self::timeline($ctx, $ctx->now)['ended'];
    }

    public function wakeAt(GroupContext $ctx): ?float
    {
        $tl = self::timeline($ctx, $ctx->now);
        if ($tl['ended']) {
            return null;
        }
        $next = self::endTime($ctx);
        foreach (self::events($ctx) as $e) {
            if ($e['bot'] && $e['t'] > $ctx->now && in_array($e['pid'], $tl['active'], true)) {
                $next = min($next, $e['t']);
            }
        }
        return round($next, 3);
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return [];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $tl = self::timeline($ctx, $ctx->now);
        $values = self::values($ctx);
        $winner = $tl['winner'];
        $pay = [];
        foreach ($values as $pid => $v) {
            $pay[$pid] = (int) $p['endowment'] + ($pid === $winner ? $v - (int) $tl['price'] : 0);
        }
        return ['payoffs' => $pay, 'outcome' => [
            'values' => $values, 'winner' => $winner, 'price' => $tl['price'], 'sold' => $winner !== null,
            'acted' => $tl['acted'], 'start' => self::start($ctx), 'end_t' => $tl['end_t'],
            'efficient' => $winner !== null && $values[$winner] === max($values), 'rule' => 'auction_' . $p['format'],
        ]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $values = self::values($ctx);
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'format' => $p['format'], 'value' => $values[$pid], 'n' => count($values),
            'clock' => [
                'start_ms' => (int) round(self::start($ctx) * 1000), 'tick_ms' => (int) round((float) $p['tick_seconds'] * 1000),
                'step' => (int) $p['step'], 'min' => (int) $p['value_min'], 'max' => (int) $p['value_max'], 'last' => self::lastTick($p),
            ],
            'endowment' => (int) $p['endowment'], 'unit' => $p['unit'],
        ];
        if ($outcome === null) {
            $tl = self::timeline($ctx, $ctx->now);
            if ($p['format'] === 'english' && $p['show_active']) {
                $v['active'] = count($tl['active']);
            }
            if (isset($tl['acted'][$pid])) {
                $v['mine'] = $tl['acted'][$pid]['price'];
            } elseif (($d = $ctx->decision($pid, 'act')) && isset($d['price'])) {
                $v['mine'] = $d['price'];
            }
            return $v;
        }
        if (!empty($outcome['excluded'])) {
            $v['outcome'] = ['excluded' => true];
            return $v;
        }
        $won = $outcome['winner'] === $pid;
        $v['outcome'] = [
            'won' => $won, 'sold' => $outcome['sold'], 'price' => $outcome['price'], 'value' => $values[$pid],
            'mine' => $outcome['acted'][$pid]['price'] ?? null,
            'my_payoff' => (int) $p['endowment'] + ($won ? $values[$pid] - (int) $outcome['price'] : 0),
        ];
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['price']) ? (float) $payload['price'] : (isset($payload['limit']) ? (float) $payload['limit'] : null);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $values = self::values($ctx);
        $n = count($values);
        $sorted = $values;
        rsort($sorted);
        $eq = $p['format'] === 'english'
            ? (float) ($sorted[1] ?? $sorted[0])
            : round((int) $p['value_min'] + ($n - 1) / $n * ($sorted[0] - (int) $p['value_min']), 2);
        $act = $outcome['acted'][$pid] ?? null;
        return [
            'format' => $p['format'],
            'n_bidders' => $n,
            'value' => $values[$pid],
            'clock_price' => $act['price'] ?? null,
            'acted_after_s' => $act ? round(max(0, $act['t'] - (float) $outcome['start']), 2) : null,
            'won' => $outcome !== null && array_key_exists('winner', $outcome) ? (int) ($outcome['winner'] === $pid) : null,
            'price' => $outcome['price'] ?? null,
            'sold' => isset($outcome['sold']) ? (int) $outcome['sold'] : null,
            'efficient' => isset($outcome['efficient']) ? (int) $outcome['efficient'] : null,
            'eq_price' => $eq,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new AuctionClockBot($profileKey === 'default' ? 'equilibrium' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['won'] !== null));
        $format = $rows[0]['format'] ?? 'english';
        $winners = array_values(array_filter($rows, static fn ($r) => (int) $r['won'] === 1));
        $auctions = [];
        foreach ($rows as $r) {
            $auctions[$r['session'] . ':' . $r['round'] . ':' . $r['group']] = $r;
        }
        $sold = array_sum(array_column($auctions, 'sold'));
        $priced = array_values(array_filter($auctions, static fn ($r) => $r['price'] !== null));
        $meanPrice = $priced ? round(array_sum(array_column($priced, 'price')) / count($priced), 2) : null;
        $meanEq = $priced ? round(array_sum(array_column($priced, 'eq_price')) / count($priced), 2) : null;
        $eff = array_sum(array_column($winners, 'efficient'));
        $actedRows = $format === 'english'
            ? array_values(array_filter($rows, static fn ($r) => $r['clock_price'] !== null))
            : $winners;
        $points = array_map(static fn ($r) => ['x' => (float) $r['value'], 'y' => (float) ($format === 'english' ? $r['clock_price'] : $r['price'])], $actedRows);
        $vals = array_column($rows, 'value');
        $lo = $vals ? (float) min($vals) : 0.0;
        $hi = $vals ? (float) max($vals) : 100.0;
        $n = $rows ? (int) $rows[0]['n_bidders'] : 2;
        $line = $format === 'english'
            ? [['x' => $lo, 'y' => $lo], ['x' => $hi, 'y' => $hi]]
            : [['x' => $lo, 'y' => $lo], ['x' => $hi, 'y' => round($lo + ($n - 1) / $n * ($hi - $lo), 2)]];
        $evo = self::byRound($priced, 'price');
        $evoEq = self::byRound($priced, 'eq_price');
        return [
            'kpis' => [
                self::kpi('Precio medio', $meanPrice ?? '—', 'por subasta'),
                self::kpi('Precio de equilibrio', $meanEq ?? '—', $format === 'english' ? 'segundo valor más alto' : 'oferta de equilibrio del valor más alto'),
                self::kpi('Asignación eficiente', ($x = self::pct($eff, count($winners))) === null ? '—' : $x . ' %', 'ganó el valor más alto'),
                self::kpi('Objetos vendidos', ($y = self::pct($sold, count($auctions))) === null ? '—' : $y . ' %', count($auctions) . ' subastas'),
            ],
            'charts' => [
                ['title' => $format === 'english' ? 'Precio de retiro según el valor' : 'Precio de compra según el valor del ganador',
                 'note' => $format === 'english'
                    ? 'Cada punto es un postor que se retiró. La línea marca la estrategia dominante: retirarse cuando el precio alcanza el propio valor.'
                    : 'Cada punto es una subasta. La línea marca el precio de equilibrio con neutralidad al riesgo; Coppinger et al. (1980) y Cox et al. (1982) observaron precios menores que en la subasta de primer precio.',
                 'kind' => 'scatter', 'x' => ['title' => 'Valor privado'], 'y' => ['title' => 'Precio'],
                 'series' => [['label' => $format === 'english' ? 'Retiros' : 'Compras', 'data' => $points], ['label' => $format === 'english' ? 'Precio = valor' : 'Equilibrio', 'data' => $line, 'line' => true, 'dash' => true]]],
                ['title' => 'Precio por ronda', 'note' => 'Precio medio observado y precio de equilibrio.', 'kind' => 'line', 'labels' => $evo['labels'],
                 'series' => [['label' => 'Observado', 'data' => $evo['data']], ['label' => 'Equilibrio', 'data' => $evoEq['data'], 'dash' => true]], 'y' => ['title' => 'Precio']],
            ],
            'table' => [
                self::stat('Valor privado', array_column($rows, 'value')),
                self::stat($format === 'english' ? 'Precio de retiro' : 'Precio de compra', array_column($actedRows, $format === 'english' ? 'clock_price' : 'price')),
                self::stat('Precio pagado (por subasta)', array_column($priced, 'price')),
                self::stat('Segundos hasta actuar', array_column(array_filter($rows, static fn ($r) => $r['acted_after_s'] !== null), 'acted_after_s')),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }
}
