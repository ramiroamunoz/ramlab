<?php
declare(strict_types=1);

namespace RamLab\Games\AuctionSealed;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Subastas en sobre cerrado con valores privados independientes (Vickrey, 1961).
 * Cada postor recibe un valor entero uniforme en [mín, máx]. Gana la oferta más alta
 * (empates por sorteo). Primer precio: paga su oferta; segundo precio: paga la segunda oferta.
 * Ganancia del ganador = saldo + valor − precio; los demás reciben el saldo.
 */
final class AuctionSealedGame extends BaseGame
{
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
        return ['stage' => 'bid'];
    }

    /** Valores privados del grupo en esta ronda (reproducibles con la semilla). @return array<int,int> */
    public static function values(GroupContext $ctx): array
    {
        $prng = $ctx->prng('values');
        $out = [];
        foreach ($ctx->memberIds() as $pid) {
            $out[$pid] = $prng->int((int) $ctx->params['value_min'], (int) $ctx->params['value_max']);
        }
        return $out;
    }

    /** Oferta de equilibrio de Nash simétrico con neutralidad al riesgo. */
    public static function eqBid(array $p, int $value, int $n): float
    {
        if ($p['format'] === 'second') {
            return (float) $value;
        }
        $min = (int) $p['value_min'];
        return round($min + ($n - 1) / $n * ($value - $min), 2);
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'bid' ? $this->allMust($ctx, 'bid') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $max = (int) $ctx->params['value_max'];
        $b = filter_var($payload['amount'] ?? null, FILTER_VALIDATE_INT);
        if ($type !== 'bid' || $b === false || $b < 0 || $b > $max) {
            return [null, "La oferta debe ser un número entero entre 0 y $max."];
        }
        return [['amount' => $b], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'bid') === [] ? 'done' : 'bid'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $values = self::values($ctx);
        $bids = [];
        foreach ($ctx->memberIds() as $pid) {
            $bids[$pid] = (int) $ctx->decision($pid, 'bid')['amount'];
        }
        $top = max($bids);
        $leaders = array_keys($bids, $top, true);
        $winner = count($leaders) > 1 ? $ctx->prng('tie')->shuffle($leaders)[0] : $leaders[0];
        $others = $bids;
        unset($others[$winner]);
        $price = $p['format'] === 'second' ? max($others) : $top;
        $maxValue = max($values);
        $pay = [];
        foreach ($bids as $pid => $b) {
            $pay[$pid] = (int) $p['endowment'] + ($pid === $winner ? $values[$pid] - $price : 0);
        }
        return ['payoffs' => $pay, 'outcome' => [
            'values' => $values, 'bids' => $bids, 'winner' => $winner, 'price' => $price,
            'efficient' => $values[$winner] === $maxValue, 'rule' => 'auction_' . $p['format'],
        ]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $values = self::values($ctx);
        $v = [
            'pending' => $this->myPending($ctx, $pid), 'format' => $p['format'], 'value' => $values[$pid],
            'value_min' => (int) $p['value_min'], 'value_max' => (int) $p['value_max'], 'n' => count($values),
            'endowment' => (int) $p['endowment'], 'unit' => $p['unit'],
        ];
        if ($d = $ctx->decision($pid, 'bid')) {
            $v['mine'] = $d['amount'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $won = $outcome['winner'] === $pid;
                $v['outcome'] = [
                    'won' => $won, 'price' => $outcome['price'], 'bid' => $outcome['bids'][$pid], 'value' => $values[$pid],
                    'my_payoff' => (int) $p['endowment'] + ($won ? $values[$pid] - $outcome['price'] : 0),
                ];
                if ($p['feedback'] === 'bids') {
                    $list = array_values($outcome['bids']);
                    rsort($list);
                    $v['outcome']['all_bids'] = $list;
                }
            }
        }
        return $v;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $values = self::values($ctx);
        $n = count($values);
        $bid = $outcome['bids'][$pid] ?? null;
        return [
            'format' => $ctx->params['format'],
            'n_bidders' => $n,
            'value' => $values[$pid],
            'bid' => $bid,
            'bid_value_ratio' => $bid !== null && $values[$pid] > 0 ? round($bid / $values[$pid], 4) : null,
            'eq_bid' => self::eqBid($ctx->params, $values[$pid], $n),
            'won' => isset($outcome['winner']) ? (int) ($outcome['winner'] === $pid) : null,
            'price' => $outcome['price'] ?? null,
            'efficient' => isset($outcome['efficient']) ? (int) $outcome['efficient'] : null,
            'revenue' => $outcome['price'] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new AuctionSealedBot($profileKey === 'default' ? 'equilibrium' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['bid'] !== null));
        $n = count($rows);
        $format = $rows[0]['format'] ?? 'first';
        $winners = array_values(array_filter($rows, static fn ($r) => (int) $r['won'] === 1));
        $points = array_map(static fn ($r) => ['x' => (float) $r['value'], 'y' => (float) $r['bid']], $rows);
        $maxV = $n ? max(array_column($rows, 'value')) : 100;
        $minV = $n ? min(array_column($rows, 'value')) : 0;
        $eqLine = [];
        foreach ([$minV, $maxV] as $x) {
            $r0 = array_values(array_filter($rows, static fn ($r) => (int) $r['value'] === (int) $x))[0] ?? null;
            $eqLine[] = ['x' => (float) $x, 'y' => $r0 ? (float) $r0['eq_bid'] : (float) $x];
        }
        $truthful = count(array_filter($rows, static fn ($r) => abs((float) $r['bid'] - (float) $r['value']) < 0.5));
        $over = count(array_filter($rows, static fn ($r) => (float) $r['bid'] > (float) $r['value']));
        $eff = array_sum(array_column($winners, 'efficient'));
        $ratio = array_filter(array_column($rows, 'bid_value_ratio'), static fn ($x) => $x !== null);
        $evo = self::byRound($rows, 'bid_value_ratio', 100);
        $kpis = [
            self::kpi('Oferta / valor', $ratio ? round(array_sum($ratio) / count($ratio) * 100, 1) . ' %' : '—', 'promedio de los postores'),
            self::kpi($format === 'second' ? 'Ofrecen su valor' : 'Ofrecen más que su valor', ($x = self::pct($format === 'second' ? $truthful : $over, $n)) === null ? '—' : $x . ' %', $format === 'second' ? 'estrategia dominante' : 'ganancia negativa si ganan'),
            self::kpi('Asignación eficiente', ($y = self::pct($eff, count($winners))) === null ? '—' : $y . ' %', 'ganó el valor más alto'),
            self::kpi('Ingreso medio', $winners ? round(array_sum(array_column($winners, 'price')) / count($winners), 2) : '—', 'precio por subasta'),
        ];
        if ($format === 'second') {
            $kpis[] = self::kpi('Sobreofertas', ($z = self::pct($over, $n)) === null ? '—' : $z . ' %', 'oferta mayor que el valor');
        }
        return [
            'kpis' => $kpis,
            'charts' => [
                ['title' => 'Oferta según el valor privado', 'note' => $format === 'second'
                    ? 'Cada punto es una oferta. La línea indica la estrategia dominante: ofrecer el propio valor (Vickrey, 1961).'
                    : 'Cada punto es una oferta. La línea indica el equilibrio con neutralidad al riesgo; las ofertas por encima de ella son la sobreoferta habitual en el laboratorio (Cox et al., 1982).',
                 'kind' => 'scatter', 'x' => ['title' => 'Valor privado'], 'y' => ['title' => 'Oferta'],
                 'series' => [['label' => 'Ofertas', 'data' => $points], ['label' => $format === 'second' ? 'Oferta = valor' : 'Equilibrio', 'data' => $eqLine, 'line' => true, 'dash' => true]]],
                ['title' => 'Oferta / valor por ronda', 'note' => 'Promedio del cociente entre la oferta y el valor, en porcentaje.', 'kind' => 'line',
                 'labels' => $evo['labels'], 'series' => [['label' => 'Oferta / valor (%)', 'data' => $evo['data']]], 'y' => ['title' => '%', 'min' => 0]],
            ],
            'table' => [
                self::stat('Valor privado', array_column($rows, 'value')),
                self::stat('Oferta', array_column($rows, 'bid')),
                self::stat('Oferta de equilibrio', array_column($rows, 'eq_bid')),
                self::stat('Precio pagado (por subasta)', array_column($winners, 'price')),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }
}
