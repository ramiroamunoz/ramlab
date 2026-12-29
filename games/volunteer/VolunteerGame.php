<?php
declare(strict_types=1);

namespace RamLab\Games\Volunteer;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Dilema del Voluntario (Diekmann, 1985).
 * Si al menos un integrante se ofrece, todos reciben U y cada voluntario paga K (U > K > 0).
 * Si nadie se ofrece, todos reciben 0. En el equilibrio simétrico en estrategias mixtas,
 * cada integrante se ofrece con probabilidad 1 − (K/U)^(1/(N−1)).
 */
final class VolunteerGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public static function eqProb(array $p, int $n): float
    {
        return $n < 2 ? 1.0 : 1 - ((int) $p['K'] / (int) $p['U']) ** (1 / ($n - 1));
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!($p['U'] > $p['K'])) {
            $e['K'] = 'El costo K debe ser menor que el beneficio U.';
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
        return ['player'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'choose' ? $this->allMust($ctx, 'volunteer') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type !== 'volunteer' || !array_key_exists('yes', $payload)) {
            return [null, 'Indique si se ofrece o no.'];
        }
        return [['yes' => in_array($payload['yes'], [true, 1, '1', 'true'], true)], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'volunteer') === [] ? 'done' : 'choose'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $yes = [];
        foreach ($ctx->memberIds() as $pid) {
            $yes[$pid] = (bool) $ctx->decision($pid, 'volunteer')['yes'];
        }
        $n = count(array_filter($yes));
        $provided = $n > 0;
        $pay = [];
        foreach ($yes as $pid => $y) {
            $pay[$pid] = $provided ? (int) $p['U'] - ($y ? (int) $p['K'] : 0) : 0;
        }
        return ['payoffs' => $pay, 'outcome' => ['volunteers' => $n, 'provided' => $provided, 'choices' => $yes, 'rule' => 'volunteers_dilemma']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'U' => (int) $p['U'], 'K' => (int) $p['K'], 'unit' => $p['unit'], 'n' => count($ctx->memberIds())];
        if ($d = $ctx->decision($pid, 'volunteer')) {
            $v['mine'] = (bool) $d['yes'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $mine = (bool) $outcome['choices'][$pid];
                $v['outcome'] = [
                    'volunteers' => $outcome['volunteers'], 'provided' => $outcome['provided'], 'mine' => $mine,
                    'my_payoff' => $outcome['provided'] ? (int) $p['U'] - ($mine ? (int) $p['K'] : 0) : 0,
                ];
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
        $n = count($ctx->memberIds());
        return [
            'volunteered' => isset($outcome['choices'][$pid]) ? (int) $outcome['choices'][$pid] : null,
            'provided' => isset($outcome['provided']) ? (int) $outcome['provided'] : null,
            'n_volunteers' => $outcome['volunteers'] ?? null,
            'group_n' => $n,
            'eq_volunteer_prob' => round(self::eqProb($ctx->params, $n), 4),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new VolunteerBot($profileKey === 'default' ? 'equilibrium' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['volunteered'] !== null));
        $n = count($rows);
        $vol = array_sum(array_column($rows, 'volunteered'));
        $prov = array_sum(array_column($rows, 'provided'));
        $eq = $n ? array_sum(array_column($rows, 'eq_volunteer_prob')) / $n : null;
        $N = $n ? (int) round(array_sum(array_column($rows, 'group_n')) / $n) : 0;
        $eqProv = $eq === null ? null : 1 - (1 - $eq) ** $N;
        $evoV = self::byRound($rows, 'volunteered', 100);
        $evoP = self::byRound($rows, 'provided', 100);
        return [
            'kpis' => [
                self::kpi('Se ofrecen', ($a = self::pct($vol, $n)) === null ? '—' : $a . ' %', 'de las decisiones'),
                self::kpi('Bien producido', ($b = self::pct($prov, $n)) === null ? '—' : $b . ' %', 'decisiones en grupos con voluntario'),
                self::kpi('Predicción teórica', $eq === null ? '—' : round($eq * 100, 1) . ' %', 'se ofrece cada uno (equilibrio mixto)'),
            ],
            'charts' => [
                ['title' => 'Observado y predicho', 'note' => 'Comparación con el equilibrio simétrico en estrategias mixtas (Diekmann, 1985).', 'kind' => 'bar',
                 'labels' => ['Se ofrece', 'Bien producido'],
                 'series' => [
                     ['label' => 'Observado (%)', 'data' => [self::pct($vol, $n), self::pct($prov, $n)]],
                     ['label' => 'Equilibrio mixto (%)', 'data' => [$eq === null ? null : round($eq * 100, 1), $eqProv === null ? null : round($eqProv * 100, 1)]],
                 ], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
                ['title' => 'Evolución por ronda', 'note' => 'Porcentaje que se ofrece y porcentaje de grupos con el bien producido.', 'kind' => 'line',
                 'labels' => $evoV['labels'], 'series' => [['label' => 'Se ofrece (%)', 'data' => $evoV['data']], ['label' => 'Bien producido (%)', 'data' => $evoP['data']]],
                 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => [
                self::stat('Se ofreció (1 = sí)', array_column($rows, 'volunteered')),
                self::stat('Voluntarios por grupo', array_column($rows, 'n_volunteers')),
                self::stat('Pago', array_column($rows, 'payoff')),
            ],
        ];
    }
}
