<?php
declare(strict_types=1);

namespace RamLab\Games\Turnout;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego de participación (Palfrey y Rosenthal, 1983; Schram y Sonnemans, 1996). Dos grupos; votar
 * cuesta c. Regla de mayoría: cada integrante del grupo con más votos recibe V (empate por sorteo).
 * Regla proporcional: cada integrante recibe V · votos de su grupo / votos totales (V/2 si nadie vota).
 * Valores por defecto propios de RAM LAB.
 */
final class TurnoutGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        $p['unit'] = ($p['unit'] ?? '') ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return (int) $params['team_a'] + (int) $params['team_b'];
    }

    public function roles(array $params): array
    {
        return array_merge(array_fill(0, (int) $params['team_a'], 'team_a'), array_fill(0, (int) $params['team_b'], 'team_b'));
    }

    public static function payoff(array $p, bool $voted, int $mine, int $rival, ?bool $won): float
    {
        $keep = $voted ? 0 : (int) $p['cost'];
        if ($p['rule'] === 'pr') {
            $share = $mine + $rival > 0 ? $mine / ($mine + $rival) : 0.5;
            return round($keep + (int) $p['prize'] * $share, 2);
        }
        return (float) ($keep + ($won ? (int) $p['prize'] : 0));
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'vote'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'vote' ? $this->allMust($ctx, 'vote') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $v = $payload['vote'] ?? null;
        return is_bool($v) || in_array($v, [0, 1, '0', '1'], true) ? [['vote' => (bool) (int) $v], null] : [null, 'Elija si vota o se abstiene.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->allMust($ctx, 'vote') === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return ['vote' => false];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $count = ['team_a' => 0, 'team_b' => 0];
        $votes = [];
        foreach ($ctx->memberIds() as $pid) {
            $votes[$pid] = (bool) $ctx->decision($pid, 'vote')['vote'];
            $count[$ctx->members[$pid]] += $votes[$pid] ? 1 : 0;
        }
        $winner = $count['team_a'] === $count['team_b'] ? ($ctx->prng('tie')->chance(0.5) ? 'team_a' : 'team_b') : ($count['team_a'] > $count['team_b'] ? 'team_a' : 'team_b');
        $pay = [];
        foreach ($votes as $pid => $v) {
            $t = $ctx->members[$pid];
            $r = $t === 'team_a' ? 'team_b' : 'team_a';
            $pay[$pid] = self::payoff($ctx->params, $v, $count[$t], $count[$r], $t === $winner);
        }
        return ['payoffs' => $pay, 'outcome' => ['votes' => $votes, 'count' => $count, 'winner' => $winner, 'tie' => $count['team_a'] === $count['team_b'], 'rule' => 'turnout_' . $ctx->params['rule']]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $t = $ctx->members[$pid];
        $v = ['pending' => $this->myPending($ctx, $pid), 'team' => $t === 'team_a' ? 'A' : 'B', 'mine_n' => (int) $p[$t], 'rival_n' => (int) $p[$t === 'team_a' ? 'team_b' : 'team_a'],
            'rule' => $p['rule'], 'cost' => (int) $p['cost'], 'prize' => (int) $p['prize'], 'unit' => $p['unit']];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $r = $t === 'team_a' ? 'team_b' : 'team_a';
                $me = (bool) ($outcome['votes'][$pid] ?? $outcome['votes'][(string) $pid]);
                $won = $outcome['winner'] === $t;
                $v['outcome'] = ['me' => $me, 'mine' => $outcome['count'][$t], 'rival' => $outcome['count'][$r], 'won' => $won, 'tie' => $outcome['tie'],
                    'my_payoff' => self::payoff($p, $me, $outcome['count'][$t], $outcome['count'][$r], $won)];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['vote']) ? (float) $payload['vote'] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $t = $ctx->members[$pid];
        $r = $t === 'team_a' ? 'team_b' : 'team_a';
        $mine = $outcome['count'][$t] ?? null;
        $rival = $outcome['count'][$r] ?? null;
        return [
            'team' => $t === 'team_a' ? 'A' : 'B',
            'vote' => isset($outcome['votes']) ? (int) ($outcome['votes'][$pid] ?? $outcome['votes'][(string) $pid]) : null,
            'team_votes' => $mine, 'rival_votes' => $rival,
            'won' => $outcome && $p['rule'] === 'wta' ? (int) ($outcome['winner'] === $t) : null,
            'share' => $mine === null ? null : ($mine + $rival ? round($mine / ($mine + $rival), 4) : 0.5),
            'rule' => $p['rule'], 'team_size' => (int) $p[$t], 'rival_size' => (int) $p[$r],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new TurnoutBot($profileKey === 'default' ? 'adaptive' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['vote'] !== null));
        $turn = self::pct(array_sum(array_column($rows, 'vote')), count($rows));
        $evo = self::byRound($rows, 'vote', 100);
        $bySize = [];
        foreach ($rows as $r) {
            $k = $r['team_size'] < $r['rival_size'] ? 'Grupo minoritario' : ($r['team_size'] > $r['rival_size'] ? 'Grupo mayoritario' : 'Grupos iguales');
            $bySize[$k][] = $r['vote'];
        }
        $bs = array_map(static fn ($v) => self::pct(array_sum($v), count($v)), $bySize);
        return [
            'kpis' => array_merge([self::kpi('Participación', $turn === null ? '—' : $turn . ' %', 'de las decisiones'), self::kpi('Regla', ($rows[0]['rule'] ?? 'wta') === 'pr' ? 'Proporcional' : 'Mayoría', '')],
                array_map(static fn ($k, $v) => self::kpi('Participación · ' . mb_strtolower($k), $v . ' %', ''), array_keys($bs), array_values($bs))),
            'charts' => [['title' => 'Participación por ronda', 'note' => 'Compare la participación con la regla de mayoría y con la proporcional, como en Schram y Sonnemans (1996).', 'kind' => 'line',
                'labels' => $evo['labels'], 'series' => [['label' => 'Votan (%)', 'data' => $evo['data']]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']]],
            'table' => [self::stat('Votó (1 = sí)', array_column($rows, 'vote')), self::stat('Pago por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
