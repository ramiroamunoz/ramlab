<?php
declare(strict_types=1);

namespace RamLab\Games\Centipede;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego del Ciempiés (Rosenthal, 1981), en la versión de pilas crecientes de
 * McKelvey y Palfrey (1992): en el turno k decide el primer jugador si k es impar
 * y el segundo si es par. Quien toma recibe la pila mayor y el otro la menor;
 * cada pase multiplica ambas pilas. Si nadie toma, al final la pila mayor va a quien
 * habría tenido el turno siguiente. Con 4 turnos y pilas 40/10 se reproducen, en
 * centavos, los pagos del juego de cuatro movimientos de McKelvey y Palfrey.
 */
final class CentipedeGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['small'] >= $p['large']) {
            $e['small'] = 'La pila menor debe ser menor que la mayor.';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 2;
    }

    public function roles(array $params): array
    {
        return ['first', 'second'];
    }

    public static function owner(int $node): string
    {
        return $node % 2 === 1 ? 'first' : 'second';
    }

    /** Pagos [first, second] si el juego termina en el turno $end (1..n+1). */
    public static function payoffsAt(array $p, int $end): array
    {
        $n = (int) $p['nodes'];
        $mult = ((int) $p['growth']) ** ($end - 1);
        $L = (int) $p['large'] * $mult;
        $S = (int) $p['small'] * $mult;
        // Si nadie tomó (end = n + 1), la pila mayor va a quien tendría el turno n + 1.
        $who = self::owner(min($end, $n + 1));
        return $who === 'first' ? ['first' => $L, 'second' => $S] : ['first' => $S, 'second' => $L];
    }

    public function initGroupState(array $params, array $members): array
    {
        return $params['elicitation'] === 'strategy' ? ['stage' => 'plan'] : ['stage' => 'node', 'node' => 1];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return match ($ctx->state['stage']) {
            // Cada turno es una acción distinta (move1, move2…): un jugador decide varias veces por ronda.
            'node' => [[$ctx->memberWithRole(self::owner((int) $ctx->state['node'])), 'move' . (int) $ctx->state['node']]],
            'plan' => $this->allMust($ctx, 'plan'),
            default => [],
        };
    }

    /** Turnos que corresponden a un rol. */
    public static function ownNodes(array $p, string $role): array
    {
        return array_values(array_filter(range(1, (int) $p['nodes']), static fn ($k) => self::owner($k) === $role));
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $role = $ctx->members[$pid] ?? null;
        if ($type === 'move' . ($ctx->state['node'] ?? '')) {
            if (!array_key_exists('take', $payload)) {
                return [null, 'Indique si toma o pasa.'];
            }
            return [['take' => in_array($payload['take'], [true, 1, '1', 'true'], true), 'node' => (int) $ctx->state['node']], null];
        }
        if ($type === 'plan') {
            $k = filter_var($payload['take_at'] ?? null, FILTER_VALIDATE_INT);
            if ($k === false || ($k !== 0 && !in_array($k, self::ownNodes($ctx->params, (string) $role), true))) {
                return [null, 'Elija uno de sus turnos o «nunca».'];
            }
            return [['take_at' => $k], null];
        }
        return [null, 'Acción desconocida.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $n = (int) $ctx->params['nodes'];
        if (str_starts_with($type, 'move')) {
            $node = (int) $ctx->state['node'];
            if ($payload['take']) {
                return ['stage' => 'done', 'end' => $node];
            }
            return $node >= $n ? ['stage' => 'done', 'end' => $n + 1] : ['stage' => 'node', 'node' => $node + 1];
        }
        if ($this->allMust($ctx, 'plan') === []) {
            $plans = array_filter(array_map(fn ($m) => (int) $ctx->decision($m, 'plan')['take_at'], $ctx->memberIds()));
            return ['stage' => 'done', 'end' => $plans ? min($plans) : $n + 1];
        }
        return $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $end = (int) $ctx->state['end'];
        $pay = self::payoffsAt($ctx->params, $end);
        $first = $ctx->memberWithRole('first');
        $second = $ctx->memberWithRole('second');
        $plans = [];
        if ($ctx->params['elicitation'] === 'strategy') {
            $plans = ['first' => (int) $ctx->decision($first, 'plan')['take_at'], 'second' => (int) $ctx->decision($second, 'plan')['take_at']];
        }
        return [
            'payoffs' => [$first => $pay['first'], $second => $pay['second']],
            'outcome' => ['end' => $end, 'taker' => $end <= (int) $ctx->params['nodes'] ? self::owner($end) : null, 'plans' => $plans, 'rule' => 'centipede'],
        ];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $n = (int) $p['nodes'];
        $path = [];
        for ($k = 1; $k <= $n + 1; $k++) {
            $pay = self::payoffsAt($p, $k);
            $path[] = ['node' => $k, 'owner' => $k <= $n ? self::owner($k) : null, 'me' => $pay[$role], 'other' => $pay[$role === 'first' ? 'second' : 'first']];
        }
        $v = [
            'role' => $role, 'role_label' => $role === 'first' ? 'Jugador 1' : 'Jugador 2', 'pending' => $this->myPending($ctx, $pid),
            'stage' => $ctx->state['stage'], 'node' => $ctx->state['node'] ?? null, 'nodes' => $n, 'path' => $path,
            'own_nodes' => self::ownNodes($p, $role), 'unit' => $p['unit'], 'elicitation' => $p['elicitation'],
        ];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $pay = self::payoffsAt($p, (int) $outcome['end']);
                $v['outcome'] = [
                    'end' => $outcome['end'], 'taker' => $outcome['taker'], 'i_took' => $outcome['taker'] === $role,
                    'my_payoff' => $pay[$role], 'other_payoff' => $pay[$role === 'first' ? 'second' : 'first'],
                    'my_plan' => $outcome['plans'][$role] ?? null,
                ];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return str_starts_with($type, 'move') ? (float) !empty($payload['take']) : (float) ($payload['take_at'] ?? 0);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $role = $ctx->members[$pid];
        $end = isset($outcome['end']) ? (int) $outcome['end'] : null;
        return [
            'end_node' => $end,
            'passes' => $end === null ? null : $end - 1,
            'taken' => $end === null ? null : (int) ($end <= (int) $ctx->params['nodes']),
            'i_took' => $end === null ? null : (int) (($outcome['taker'] ?? null) === $role),
            'planned_take' => $outcome['plans'][$role] ?? null,
            'nodes' => (int) $ctx->params['nodes'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new CentipedeBot($profileKey === 'default' ? 'late' : $profileKey);
    }

    public function report(array $rows): array
    {
        // Una observación por pareja: se toma la fila del jugador 1.
        $games = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'first' && !$r['excluded'] && $r['end_node'] !== null));
        $n = count($games);
        $nodes = $n ? (int) $games[0]['nodes'] : 4;
        $dist = array_fill(1, $nodes + 1, 0);
        foreach ($games as $g) {
            $dist[(int) $g['end_node']]++;
        }
        $first = $dist[1] ?? 0;
        $evo = self::byRound($games, 'end_node');
        return [
            'kpis' => [
                self::kpi('Partidas', $n, 'parejas × rondas'),
                self::kpi('Toman en el primer turno', ($a = self::pct($first, $n)) === null ? '—' : $a . ' %', 'predicción por inducción hacia atrás'),
                self::kpi('Turno medio de término', $n ? round(array_sum(array_column($games, 'end_node')) / $n, 2) : '—', ($nodes + 1) . ' = nadie tomó'),
            ],
            'charts' => [
                ['title' => 'Turno en que terminó cada partida', 'note' => 'El último valor corresponde a las partidas en que nadie tomó.', 'kind' => 'bar',
                 'labels' => array_map(static fn ($k) => $k <= $nodes ? "Turno $k" : 'Nadie tomó', array_keys($dist)),
                 'series' => [['label' => 'Partidas', 'data' => array_values($dist)]], 'y' => ['title' => 'Partidas', 'precision' => 0]],
                ['title' => 'Evolución por ronda', 'note' => 'Turno medio de término en cada ronda.', 'kind' => 'line', 'labels' => $evo['labels'],
                 'series' => [['label' => 'Turno medio de término', 'data' => $evo['data']]], 'y' => ['title' => 'Turno', 'min' => 1, 'max' => $nodes + 1]],
            ],
            'table' => [
                self::stat('Turno de término', array_column($games, 'end_node')),
                self::stat('Pago del jugador 1', array_column($games, 'payoff')),
                self::stat('Pago del jugador 2', array_column(array_filter($rows, static fn ($r) => $r['role'] === 'second' && !$r['excluded']), 'payoff')),
            ],
        ];
    }
}
