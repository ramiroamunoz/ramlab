<?php
declare(strict_types=1);

namespace RamLab\Games\MarketEntry;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Juego de entrada al mercado (Kahneman, 1988; Rapoport, Seale, Erev y Sundali, 1998).
 * N jugadores deciden a la vez si entran a un mercado de capacidad c.
 * Quedarse fuera paga k; entrar paga k + r·(c − m), con m = número de entrantes.
 * En los equilibrios puros entran c (o c − 1) jugadores; en el simétrico mixto cada uno entra
 * con probabilidad (c − 1)/(N − 1).
 */
final class MarketEntryGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        $p['unit'] = $p['unit'] ?: 'puntos';
        if ($p['group_size'] === 1 || $p['group_size'] === 2) {
            $e['group_size'] = 'El grupo necesita al menos 3 integrantes (o 0 para toda la sala).';
        }
        if ($p['capacity_mode'] === 'fixed' && $p['group_size'] > 0 && $p['capacity'] >= $p['group_size']) {
            $e['capacity'] = 'La capacidad debe ser menor que el número de integrantes.';
        }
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

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    /** Capacidad de la ronda: fija (acotada al tamaño del grupo) o sorteada entre 1 y N − 1. */
    public static function capacity(GroupContext $ctx): int
    {
        $n = count($ctx->memberIds());
        if ($ctx->params['capacity_mode'] === 'fixed') {
            return max(1, min($n - 1, (int) $ctx->params['capacity']));
        }
        return Prng::derive($ctx->seed, 'entry:capacity:' . $ctx->roundNo)->int(1, max(1, $n - 1));
    }

    public static function eqProb(int $c, int $n): float
    {
        return $n <= 1 ? 1.0 : max(0.0, min(1.0, ($c - 1) / ($n - 1)));
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'choose' ? $this->allMust($ctx, 'enter') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type !== 'enter' || !array_key_exists('yes', $payload)) {
            return [null, 'Indique si entra o no al mercado.'];
        }
        return [['yes' => in_array($payload['yes'], [true, 1, '1', 'true'], true)], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'enter') === [] ? 'done' : 'choose'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $c = self::capacity($ctx);
        $yes = [];
        foreach ($ctx->memberIds() as $pid) {
            $yes[$pid] = (bool) $ctx->decision($pid, 'enter')['yes'];
        }
        $m = count(array_filter($yes));
        $pay = [];
        foreach ($yes as $pid => $y) {
            $pay[$pid] = (int) $p['k'] + ($y ? (int) $p['r'] * ($c - $m) : 0);
        }
        return ['payoffs' => $pay, 'outcome' => ['capacity' => $c, 'entrants' => $m, 'choices' => $yes, 'rule' => 'market_entry']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'n' => count($ctx->memberIds()), 'c' => self::capacity($ctx), 'k' => (int) $p['k'], 'r' => (int) $p['r'], 'unit' => $p['unit']];
        if ($d = $ctx->decision($pid, 'enter')) {
            $v['mine'] = (bool) $d['yes'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $mine = (bool) $outcome['choices'][$pid];
                $v['outcome'] = ['mine' => $mine, 'entrants' => $outcome['entrants'], 'c' => $outcome['capacity'],
                                 'my_payoff' => (int) $p['k'] + ($mine ? (int) $p['r'] * ($outcome['capacity'] - $outcome['entrants']) : 0)];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return !empty($payload['yes']) ? 1.0 : 0.0;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $c = $outcome['capacity'] ?? self::capacity($ctx);
        return [
            'group_n' => count($ctx->memberIds()),
            'capacity' => $c,
            'entered' => isset($outcome['choices'][$pid]) ? (int) $outcome['choices'][$pid] : null,
            'entrants' => $outcome['entrants'] ?? null,
            'excess_entry' => isset($outcome['entrants']) ? $outcome['entrants'] - $c : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new MarketEntryBot($profileKey === 'default' ? 'equilibrium' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['entered'] !== null));
        $g = [];
        foreach ($rows as $r) {
            $g[$r['session'] . ':' . $r['round'] . ':' . $r['group']] = $r;
        }
        $groups = array_values($g);
        $pts = array_map(static fn ($r) => ['x' => (float) $r['capacity'], 'y' => (float) $r['entrants']], $groups);
        $caps = array_column($groups, 'capacity');
        $lo = $caps ? (float) min($caps) : 0.0;
        $hi = $caps ? (float) max($caps) : 1.0;
        $corr = self::corr(array_column($groups, 'capacity'), array_column($groups, 'entrants'));
        $evoE = self::byRound($groups, 'entrants');
        $evoC = self::byRound($groups, 'capacity');
        return [
            'kpis' => [
                self::kpi('Entran', ($x = self::pct(array_sum(array_column($rows, 'entered')), count($rows))) === null ? '—' : $x . ' %', 'de las decisiones'),
                self::kpi('Exceso de entrada', $groups ? round(array_sum(array_column($groups, 'excess_entry')) / count($groups), 2) : '—', 'entrantes − capacidad, promedio'),
                self::kpi('Correlación c–m', $corr === null ? '—' : $corr, 'capacidad y entrantes'),
                self::kpi('Grupos-ronda', count($groups), ''),
            ],
            'charts' => [
                ['title' => 'Entrantes según la capacidad', 'note' => 'Cada punto es un grupo en una ronda. La línea indica entrantes = capacidad, el resultado de equilibrio (Rapoport et al., 1998).',
                 'kind' => 'scatter', 'x' => ['title' => 'Capacidad (c)'], 'y' => ['title' => 'Entrantes (m)'],
                 'series' => [['label' => 'Grupos', 'data' => $pts], ['label' => 'm = c', 'data' => [['x' => $lo, 'y' => $lo], ['x' => $hi, 'y' => $hi]], 'line' => true, 'dash' => true]]],
                ['title' => 'Entrantes y capacidad por ronda', 'note' => 'Promedio por ronda.', 'kind' => 'line', 'labels' => $evoE['labels'],
                 'series' => [['label' => 'Entrantes', 'data' => $evoE['data']], ['label' => 'Capacidad', 'data' => $evoC['data'], 'dash' => true]]],
            ],
            'table' => [
                self::stat('Entró (1 = sí)', array_column($rows, 'entered')),
                self::stat('Entrantes por grupo', array_column($groups, 'entrants')),
                self::stat('Exceso de entrada', array_column($groups, 'excess_entry')),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }

    private static function corr(array $x, array $y): ?float
    {
        $n = count($x);
        if ($n < 3) {
            return null;
        }
        $mx = array_sum($x) / $n;
        $my = array_sum($y) / $n;
        $sxy = $sx = $sy = 0.0;
        foreach ($x as $i => $xi) {
            $sxy += ($xi - $mx) * ($y[$i] - $my);
            $sx += ($xi - $mx) ** 2;
            $sy += ($y[$i] - $my) ** 2;
        }
        return $sx > 0 && $sy > 0 ? round($sxy / sqrt($sx * $sy), 3) : null;
    }
}
