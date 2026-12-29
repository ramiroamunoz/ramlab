<?php
declare(strict_types=1);

namespace RamLab\Games\Intergroup;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Dilema del prisionero intergrupal (Bornstein y Ben-Yossef, 1994) en versión lineal:
 * pago = base + (1 − c)·E + k·(aportantes propios − aportantes rivales), con c = 1 si aporta.
 * Con k < E no aportar es dominante; con n·k > E el equipo gana si todos aportan; si aportan todos
 * en ambos equipos, todos ganan menos que si nadie aporta. El control de un solo equipo elimina el
 * término rival (estructura idéntica dentro del equipo). Los valores numéricos son propios de RAM LAB.
 */
final class IntergroupGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && $p['k'] >= $p['endowment']) {
            $e['k'] = 'k debe ser menor que la dotación: si no, aportar conviene individualmente y no hay dilema.';
        }
        if (!$e && $p['k'] * $p['team_size'] <= $p['endowment']) {
            $e['k'] = 'k × integrantes debe superar la dotación: si no, el equipo no gana cuando todos aportan.';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return (int) $params['team_size'] * ($params['structure'] === 'single' ? 1 : 2);
    }

    public function roles(array $params): array
    {
        $n = (int) $params['team_size'];
        return $params['structure'] === 'single' ? ['team_a'] : array_merge(array_fill(0, $n, 'team_a'), array_fill(0, $n, 'team_b'));
    }

    public static function payoff(array $p, bool $c, int $mine, int $rival): float
    {
        return round((int) $p['base'] + ($c ? 0 : (int) $p['endowment']) + (float) $p['k'] * ($mine - $rival), 2);
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'choose' ? $this->allMust($ctx, 'choose') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $c = $payload['contribute'] ?? null;
        return is_bool($c) || in_array($c, [0, 1, '0', '1'], true) ? [['contribute' => (bool) (int) $c], null] : [null, 'Elija si aporta o no.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->pendingActions($ctx) === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $count = ['team_a' => 0, 'team_b' => 0];
        $c = [];
        foreach ($ctx->memberIds() as $pid) {
            $c[$pid] = (bool) $ctx->decision($pid, 'choose')['contribute'];
            $count[$ctx->members[$pid]] += $c[$pid] ? 1 : 0;
        }
        $single = $ctx->params['structure'] === 'single';
        $pay = [];
        foreach ($c as $pid => $x) {
            $team = $ctx->members[$pid];
            $rival = $single ? 0 : $count[$team === 'team_a' ? 'team_b' : 'team_a'];
            $pay[$pid] = self::payoff($ctx->params, $x, $count[$team], $rival);
        }
        return ['payoffs' => $pay, 'outcome' => ['contrib' => $c, 'count' => $count, 'single' => $single, 'rule' => 'ipd_' . $ctx->params['structure']]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $team = $ctx->members[$pid];
        $v = ['pending' => $this->myPending($ctx, $pid), 'single' => $p['structure'] === 'single', 'team' => $team === 'team_a' ? 'A' : 'B',
            'n' => (int) $p['team_size'], 'E' => (int) $p['endowment'], 'k' => (float) $p['k'], 'base' => (int) $p['base'], 'unit' => $p['unit']];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $mine = $outcome['count'][$team];
                $rival = $outcome['single'] ? null : $outcome['count'][$team === 'team_a' ? 'team_b' : 'team_a'];
                $v['outcome'] = ['me' => $outcome['contrib'][$pid], 'mine' => $mine, 'rival' => $rival, 'my_payoff' => self::payoff($p, $outcome['contrib'][$pid], $mine, $rival ?? 0)];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['contribute']) ? (float) $payload['contribute'] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $team = $ctx->members[$pid];
        $single = $ctx->params['structure'] === 'single';
        return [
            'structure' => $ctx->params['structure'],
            'team' => $team === 'team_a' ? 'A' : 'B',
            'contribute' => isset($outcome['contrib'][$pid]) ? (int) $outcome['contrib'][$pid] : null,
            'team_contributors' => $outcome['count'][$team] ?? null,
            'rival_contributors' => $single || !isset($outcome['count']) ? null : $outcome['count'][$team === 'team_a' ? 'team_b' : 'team_a'],
            'team_size' => (int) $ctx->params['team_size'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new IntergroupBot($profileKey === 'default' ? 'conditional' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['contribute'] !== null));
        $n = count($rows);
        $by = [];
        foreach (['intergroup' => 'Dos equipos', 'single' => 'Un equipo'] as $k => $lab) {
            $g = array_values(array_filter($rows, static fn ($r) => $r['structure'] === $k));
            if ($g) {
                $by[$lab] = self::pct(array_sum(array_column($g, 'contribute')), count($g));
            }
        }
        $evo = self::byRound($rows, 'contribute', 100);
        return [
            'kpis' => array_merge(array_map(static fn ($lab, $v) => self::kpi('Aportes · ' . mb_strtolower($lab), $v . ' %', 'de las decisiones'), array_keys($by), array_values($by)),
                [self::kpi('Decisiones', $n, 'participante × ronda')]),
            'charts' => [
                ['title' => 'Porcentaje que aporta por ronda', 'note' => 'Bornstein y Ben-Yossef (1994): en una sola jugada se aportó más con equipo rival que sin él; con repetición, los aportes bajaron y la diferencia desapareció.', 'kind' => 'line',
                    'labels' => $evo['labels'], 'series' => [['label' => 'Aportan (%)', 'data' => $evo['data']]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']],
                ['title' => 'Aportes según la estructura', 'kind' => 'bar', 'labels' => array_keys($by), 'series' => [['label' => '% aporta', 'data' => array_values($by)]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']],
            ],
            'table' => [self::stat('Aportó (1 = sí)', array_column($rows, 'contribute')), self::stat('Pago por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
