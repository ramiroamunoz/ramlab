<?php
declare(strict_types=1);

namespace RamLab\Games\Contest;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Concurso de búsqueda de rentas de Tullock (1980) con regla de lotería: la probabilidad de ganar es
 * el gasto propio sobre el gasto total (si nadie gasta, se sortea). Pago = E − b + V si gana.
 * Equilibrio simétrico de Nash: b* = (n − 1) · V / n². Los experimentos encuentran gasto muy superior
 * al de equilibrio (Sheremeta, 2013). Valores por defecto propios de RAM LAB.
 */
final class ContestGame extends BaseGame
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
        return (int) $params['group_size'];
    }

    public function roles(array $params): array
    {
        return ['player'];
    }

    public static function nash(array $p): float
    {
        $n = (int) $p['group_size'];
        return round(min((int) $p['endowment'], ($n - 1) * (int) $p['prize'] / ($n * $n)), 2);
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'bid'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'bid' ? $this->allMust($ctx, 'bid') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $E = (int) $ctx->params['endowment'];
        $b = self::intIn($payload['amount'] ?? null, 0, $E);
        return $b === null ? [null, "Indique un gasto entero entre 0 y $E."] : [['amount' => $b], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return $this->allMust($ctx, 'bid') === [] ? ['stage' => 'done'] : $ctx->state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return ['amount' => 0];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $bids = [];
        foreach ($ctx->memberIds() as $pid) {
            $bids[$pid] = (int) $ctx->decision($pid, 'bid')['amount'];
        }
        $total = array_sum($bids);
        $ids = array_keys($bids);
        $u = $ctx->prng('winner')->float() * max(1, $total);
        $winner = $ids[0];
        if ($total === 0) {
            $winner = $ids[$ctx->prng('winner0')->int(0, count($ids) - 1)];
        } else {
            $acc = 0;
            foreach ($bids as $pid => $b) {
                $acc += $b;
                if ($u < $acc) {
                    $winner = $pid;
                    break;
                }
            }
        }
        $pay = [];
        foreach ($bids as $pid => $b) {
            $pay[$pid] = (float) ((int) $p['endowment'] - $b + ($pid === $winner ? (int) $p['prize'] : 0));
        }
        return ['payoffs' => $pay, 'outcome' => ['bids' => $bids, 'total' => $total, 'winner' => $winner, 'rule' => 'tullock']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'n' => (int) $p['group_size'], 'E' => (int) $p['endowment'], 'V' => (int) $p['prize'], 'unit' => $p['unit']];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $mine = (int) ($outcome['bids'][$pid] ?? $outcome['bids'][(string) $pid]);
                $won = (int) $outcome['winner'] === $pid;
                $others = [];
                foreach ($outcome['bids'] as $k => $b) {
                    if ((int) $k !== $pid) {
                        $others[] = (int) $b;
                    }
                }
                $v['outcome'] = ['mine' => $mine, 'others' => $others, 'total' => $outcome['total'], 'won' => $won,
                    'prob' => $outcome['total'] ? round(100 * $mine / $outcome['total'], 1) : round(100 / count($outcome['bids']), 1),
                    'my_payoff' => (float) ((int) $p['endowment'] - $mine + ($won ? (int) $p['prize'] : 0))];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['amount']) ? (float) $payload['amount'] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $b = isset($outcome['bids']) ? (int) ($outcome['bids'][$pid] ?? $outcome['bids'][(string) $pid]) : null;
        $t = $outcome['total'] ?? null;
        return [
            'bid' => $b, 'group_bids' => $t,
            'win_prob' => $b === null ? null : ($t ? round($b / $t, 4) : round(1 / count($ctx->memberIds()), 4)),
            'won' => $outcome ? (int) ((int) $outcome['winner'] === $pid) : null,
            'nash_bid' => self::nash($ctx->params), 'group_size' => (int) $ctx->params['group_size'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new ContestBot($profileKey === 'default' ? 'nash' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['bid'] !== null));
        $nash = (float) ($rows[0]['nash_bid'] ?? 0);
        $mean = $rows ? array_sum(array_column($rows, 'bid')) / count($rows) : null;
        $evo = self::byRound($rows, 'bid');
        $groups = [];
        foreach ($rows as $r) {
            $groups[$r['session'] . ':' . $r['group'] . ':' . $r['round']] = (float) $r['group_bids'];
        }
        // Disipación: gasto total del grupo sobre el valor del premio (el premio se deduce del equilibrio exportado).
        $n = (int) ($rows[0]['group_size'] ?? 0);
        $prize = $n > 1 && $nash > 0 ? $nash * $n * $n / ($n - 1) : 0;
        $diss = $groups && $prize ? round(100 * array_sum($groups) / count($groups) / $prize, 1) : null;
        return [
            'kpis' => [
                self::kpi('Gasto medio', $mean === null ? '—' : round($mean, 1), 'equilibrio: ' . str_replace('.', ',', (string) $nash)),
                self::kpi('Sobregasto', $mean !== null && $nash > 0 ? round(100 * ($mean / $nash - 1)) . ' %' : '—', 'Sheremeta (2013): 72 % en promedio en 30 estudios'),
                self::kpi('Disipación del premio', $diss === null ? '—' : $diss . ' %', 'gasto total del grupo sobre el premio'),
                self::kpi('Decisiones', count($rows), 'participante × ronda'),
            ],
            'charts' => [['title' => 'Gasto medio por ronda', 'note' => 'La línea discontinua marca el gasto de equilibrio.', 'kind' => 'line', 'labels' => $evo['labels'],
                'series' => [['label' => 'Gasto medio', 'data' => $evo['data']], ['label' => 'Equilibrio', 'data' => array_fill(0, count($evo['labels']), $nash), 'dash' => true]], 'y' => ['min' => 0, 'title' => 'Gasto']]],
            'table' => [self::stat('Gasto', array_column($rows, 'bid')), self::stat('Pago por ronda', array_column($rows, 'payoff'))],
        ];
    }
}
