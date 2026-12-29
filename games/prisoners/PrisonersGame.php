<?php
declare(strict_types=1);

namespace RamLab\Games\Prisoners;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Dilema del Prisionero (Rapoport & Chammah, 1965; Axelrod, 1984).
 * Matriz con T > R > P > S y 2R > T + S. Horizonte conocido o indefinido con
 * probabilidad de continuación δ (Dal Bó & Fréchette, 2011): el sorteo es común
 * para toda la sesión y el número máximo de rondas actúa como tope de seguridad.
 * Con error de ejecución ε > 0 (Fudenberg, Rand y Dreber, 2012), cada acción elegida se invierte
 * con probabilidad ε; los pagos y lo que observa la pareja corresponden a la acción ejecutada.
 */
final class PrisonersGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!($p['T'] > $p['R'] && $p['R'] > $p['P'] && $p['P'] > $p['S'])) {
            $e['T'] = 'La matriz debe cumplir T > R > P > S para que exista el dilema.';
        } elseif (2 * $p['R'] <= $p['T'] + $p['S']) {
            $e['R'] = 'Debe cumplirse 2R > T + S, para que alternar no supere a cooperar siempre.';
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
        return ['player'];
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
        if ($type !== 'choose' || !in_array($payload['action'] ?? null, ['C', 'D'], true)) {
            return [null, 'Elija una de las dos opciones.'];
        }
        return [['action' => $payload['action']], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'choose') === [] ? 'done' : 'choose'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public static function payoff(array $p, string $mine, string $other): int
    {
        return match ($mine . $other) {
            'CC' => (int) $p['R'], 'CD' => (int) $p['S'], 'DC' => (int) $p['T'], default => (int) $p['P'],
        };
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        [$a, $b] = $ctx->memberIds();
        $ia = $ctx->decision($a, 'choose')['action'];
        $ib = $ctx->decision($b, 'choose')['action'];
        $eps = (float) ($ctx->params['noise'] ?? 0) / 100;
        $flip = static fn (string $x, bool $err) => $err ? ($x === 'C' ? 'D' : 'C') : $x;
        $prng = $ctx->prng('noise');
        $ea = $eps > 0 && $prng->float() < $eps;
        $eb = $eps > 0 && $prng->float() < $eps;
        $xa = $flip($ia, $ea);
        $xb = $flip($ib, $eb);
        return [
            'payoffs' => [$a => self::payoff($ctx->params, $xa, $xb), $b => self::payoff($ctx->params, $xb, $xa)],
            'outcome' => ['actions' => [$a => $xa, $b => $xb], 'intended' => [$a => $ia, $b => $ib], 'rule' => $eps > 0 ? 'prisoners_dilemma_noise' : 'prisoners_dilemma'],
        ];
    }

    public function continues(array $params, int $roundNo, Prng $prng): bool
    {
        return ($params['horizon'] ?? 'known') !== 'random' || $prng->float() < ((int) $params['delta']) / 100;
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $other = current(array_filter($ctx->memberIds(), static fn ($x) => $x !== $pid));
        $v = [
            'pending' => $this->myPending($ctx, $pid),
            'unit' => $p['unit'], 'labels' => $p['labels'],
            'm' => ['R' => (int) $p['R'], 'T' => (int) $p['T'], 'P' => (int) $p['P'], 'S' => (int) $p['S']],
            'horizon' => $p['horizon'], 'delta' => (int) $p['delta'], 'noise' => (float) ($p['noise'] ?? 0),
        ];
        if ($d = $ctx->decision($pid, 'choose')) {
            $v['mine'] = $d['action'];
        }
        if (!empty($p['show_history'])) {
            $v['past'] = array_map(static function ($h) use ($pid) {
                $acts = $h['outcome']['actions'] ?? [];
                $oth = current(array_filter(array_keys($acts), static fn ($x) => (int) $x !== $pid));
                return ['round' => $h['round'], 'me' => $acts[$pid] ?? null, 'other' => $oth === false ? null : $acts[$oth], 'payoff' => $h['payoff']];
            }, array_slice($ctx->history[$pid] ?? [], -8));
        }
        if ($outcome !== null) {
            $v['outcome'] = empty($outcome['excluded'])
                ? ['me' => $outcome['actions'][$pid], 'other' => $outcome['actions'][$other], 'intended' => $outcome['intended'][$pid] ?? $outcome['actions'][$pid],
                   'my_payoff' => self::payoff($p, $outcome['actions'][$pid], $outcome['actions'][$other]),
                   'other_payoff' => self::payoff($p, $outcome['actions'][$other], $outcome['actions'][$pid])]
                : ['excluded' => true];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return ($payload['action'] ?? '') === 'C' ? 1.0 : 0.0;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $acts = $outcome['actions'] ?? [];
        $real = $acts[$pid] ?? null;
        $me = $outcome['intended'][$pid] ?? $real;
        $oth = null;
        foreach ($acts as $k => $a) {
            if ((int) $k !== $pid) {
                $oth = $a;
            }
        }
        return [
            'action' => $me === null ? null : (int) ($me === 'C'),
            'partner_action' => $oth === null ? null : (int) ($oth === 'C'),
            'outcome_type' => $real && $oth ? $real . $oth : null,
            'realized_action' => $real === null ? null : (int) ($real === 'C'),
            'error' => $real === null ? null : (int) ($real !== $me),
            'noise' => (float) ($ctx->params['noise'] ?? 0),
            'horizon' => $ctx->params['horizon'],
            'delta' => $ctx->params['horizon'] === 'random' ? (int) $ctx->params['delta'] : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new PrisonersBot($profileKey === 'default' ? 'tft' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['action'] !== null));
        $n = count($rows);
        $types = ['CC' => 0, 'CD' => 0, 'DC' => 0, 'DD' => 0];
        foreach ($rows as $r) {
            if (isset($types[$r['outcome_type'] ?? ''])) {
                $types[$r['outcome_type']]++;
            }
        }
        $coop = array_sum(array_column($rows, 'action'));
        $evo = self::byRound($rows, 'action', 100);
        return [
            'kpis' => [
                self::kpi('Cooperación', ($p = self::pct($coop, $n)) === null ? '—' : $p . ' %', '% de las decisiones'),
                self::kpi('Cooperación mutua', ($q = self::pct($types['CC'], $n)) === null ? '—' : $q . ' %', '% de las decisiones en parejas CC'),
            ] + ($n && (float) ($rows[0]['noise'] ?? 0) > 0 ? [2 => self::kpi('Errores de ejecución', ($e = self::pct(array_sum(array_column($rows, 'error')), $n)) === null ? '—' : $e . ' %', 'esperado: ' . str_replace('.', ',', (string) (float) $rows[0]['noise']) . ' %')] : []),
            'charts' => [
                ['title' => 'Cooperación por ronda', 'note' => 'Porcentaje de decisiones de cooperar en cada ronda.', 'kind' => 'line',
                 'labels' => $evo['labels'], 'series' => [['label' => 'Cooperación (%)', 'data' => $evo['data']]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
                ['title' => 'Resultados de las parejas', 'note' => 'Decisiones según la combinación propia y del compañero.', 'kind' => 'bar',
                 'labels' => ['Ambos cooperan', 'Coopera, el otro no', 'No coopera, el otro sí', 'Ninguno coopera'],
                 'series' => [['label' => 'Decisiones', 'data' => array_values($types)]], 'y' => ['title' => 'Decisiones', 'precision' => 0]],
            ],
            'table' => [
                self::stat('Cooperó (1 = sí)', array_column($rows, 'action')),
                self::stat('Pago por ronda', array_column($rows, 'payoff')),
            ],
        ];
    }
}
