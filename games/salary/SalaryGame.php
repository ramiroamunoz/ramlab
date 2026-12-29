<?php
declare(strict_types=1);

namespace RamLab\Games\Salary;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Negociación salarial distributiva con chat y ofertas formales (inspirada en Galinsky y Mussweiler, 2001).
 * Cada parte conoce solo su propio límite: el candidato no acepta menos de m y la empleadora no paga más
 * de M. Con acuerdo S: candidato (S − m)/escala, empleadora (M − S)/escala; sin acuerdo, 0 para ambos.
 * Las ofertas se numeran (act1, act2…) y la negociación termina con una aceptación, al agotar las ofertas
 * o al vencer el plazo. Opcionalmente se asigna quién debe hacer la primera oferta.
 */
final class SalaryGame extends BaseGame
{
    public const MIN = 0;
    public const MAX = 100000;

    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if (!$e && (int) $p['employer_max'] <= (int) $p['candidate_min']) {
            $e['employer_max'] = 'El máximo de la empleadora debe superar el mínimo del candidato para que exista una zona de acuerdo.';
        }
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 2;
    }

    public function roles(array $params): array
    {
        return ['employer', 'candidate'];
    }

    public static function firstRole(GroupContext $ctx): ?string
    {
        $f = $ctx->params['first'];
        if ($f === 'random') {
            return Prng::derive($ctx->seed, 'sal:first:' . $ctx->roundNo . ':' . $ctx->groupKey)->chance(0.5) ? 'employer' : 'candidate';
        }
        return $f === 'free' ? null : $f;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['offers' => [], 'acts' => [], 'agreed' => null, 'ends_in' => (int) $params['minutes'] * 60];
    }

    private static function open(GroupContext $ctx): bool
    {
        return $ctx->state['agreed'] === null && $ctx->now < (float) ($ctx->state['ends_at'] ?? PHP_FLOAT_MAX);
    }

    private static function acts(GroupContext $ctx, int $pid): int
    {
        return (int) ($ctx->state['acts'][$pid] ?? $ctx->state['acts'][(string) $pid] ?? 0);
    }

    public function chatChannel(GroupContext $ctx, int $pid): ?string
    {
        return self::open($ctx) ? 'pair' : null;
    }

    public function chatTitle(GroupContext $ctx, int $pid): string
    {
        return 'Conversación con la otra parte';
    }

    public function pendingActions(GroupContext $ctx): array
    {
        if (!self::open($ctx)) {
            return [];
        }
        $out = [];
        foreach ($ctx->humans() as $pid) {
            $out[] = [$pid, 'act' . (self::acts($ctx, $pid) + 1)];
        }
        // Los agentes actúan cuando la otra parte hizo una oferta nueva (o si les toca abrir).
        foreach ($ctx->bots as $pid) {
            $last = end($ctx->state['offers']) ?: null;
            $role = $ctx->members[$pid];
            $mustOpen = $last === null && (self::firstRole($ctx) ?? 'employer') === $role;
            if ($mustOpen || ($last !== null && $last['by'] !== $role)) {
                $out[] = [$pid, 'act' . (self::acts($ctx, $pid) + 1)];
            }
        }
        return $out;
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $role = $ctx->members[$pid];
        $offers = $ctx->state['offers'];
        $last = $offers ? $offers[count($offers) - 1] : null;
        $kind = $payload['kind'] ?? '';
        if ($kind === 'accept') {
            if ($last === null || $last['by'] === $role) {
                return [null, 'Solo puede aceptar una oferta de la otra parte.'];
            }
            return [['kind' => 'accept', 'amount' => (int) $last['amount']], null];
        }
        if ($kind === 'offer') {
            $f = self::firstRole($ctx);
            if (!$offers && $f !== null && $f !== $role) {
                return [null, 'La primera oferta debe hacerla la otra parte. Mientras tanto puede conversar.'];
            }
            if (count($offers) >= (int) $ctx->params['max_offers']) {
                return [null, 'Se agotaron las ofertas formales: solo puede aceptar la última.'];
            }
            $a = self::intIn($payload['amount'] ?? null, self::MIN, self::MAX);
            return $a === null ? [null, 'Indique un sueldo válido.'] : [['kind' => 'offer', 'amount' => $a], null];
        }
        return [null, 'Acción no válida.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $st = $ctx->state;
        $st['acts'][$pid] = self::acts($ctx, $pid) + 1;
        $t = round($ctx->now - (float) ($st['t0'] ?? $ctx->now), 1);
        if ($payload['kind'] === 'accept') {
            $st['agreed'] = ['amount' => (int) $payload['amount'], 't' => $t, 'by' => $ctx->members[$pid]];
        } else {
            $st['offers'][] = ['by' => $ctx->members[$pid], 'amount' => (int) $payload['amount'], 't' => $t];
        }
        return $st;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return !self::open($ctx);
    }

    public function wakeAt(GroupContext $ctx): ?float
    {
        return self::open($ctx) ? round((float) ($ctx->state['ends_at'] ?? $ctx->now + 60), 3) : null;
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return ['kind' => 'none'];
    }

    public static function payoff(array $p, string $role, ?int $salary): float
    {
        if ($salary === null) {
            return 0.0;
        }
        $v = $role === 'candidate' ? $salary - (int) $p['candidate_min'] : (int) $p['employer_max'] - $salary;
        return round($v / max(1, (int) $p['step']), 2);
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $s = $ctx->state['agreed']['amount'] ?? null;
        $pay = [];
        foreach ($ctx->members as $pid => $role) {
            $pay[$pid] = self::payoff($ctx->params, $role, $s);
        }
        $first = $ctx->state['offers'][0] ?? null;
        return ['payoffs' => $pay, 'outcome' => ['agreed' => $ctx->state['agreed'], 'offers' => $ctx->state['offers'], 'first' => $first,
            'first_rule' => self::firstRole($ctx) ?? 'free', 'ended' => round(min($ctx->now, (float) ($ctx->state['ends_at'] ?? $ctx->now)) - (float) ($ctx->state['t0'] ?? $ctx->now), 1), 'rule' => 'salary']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $offers = $ctx->state['offers'];
        $v = ['pending' => $this->myPending($ctx, $pid), 'role' => $role, 'limit' => (int) ($role === 'candidate' ? $p['candidate_min'] : $p['employer_max']), 'step' => (int) $p['step'],
            'first' => self::firstRole($ctx), 'offers' => array_map(static fn ($o) => ['mine' => $o['by'] === $role, 'amount' => $o['amount']], $offers),
            'left_offers' => max(0, (int) $p['max_offers'] - count($offers)), 'left' => max(0, (int) round((float) ($ctx->state['ends_at'] ?? $ctx->now) - $ctx->now))];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $s = $outcome['agreed']['amount'] ?? null;
                $v['outcome'] = ['agreed' => $s !== null, 'salary' => $s, 'my_payoff' => self::payoff($p, $role, $s), 'limit' => $v['limit'],
                    'other_limit' => (int) ($role === 'candidate' ? $p['employer_max'] : $p['candidate_min'])];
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
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $s = $outcome['agreed']['amount'] ?? null;
        $first = $outcome['first'] ?? null;
        $zopa = (int) $p['employer_max'] - (int) $p['candidate_min'];
        return [
            'first_rule' => $outcome['first_rule'] ?? (self::firstRole($ctx) ?? 'free'),
            'first_by' => $first['by'] ?? null,
            'first_offer' => $first['amount'] ?? null,
            'agreed' => $outcome ? (int) ($s !== null) : null,
            'salary' => $s,
            'offers' => $outcome ? count($outcome['offers'] ?? []) : null,
            'made_first' => $first ? (int) ($first['by'] === $role) : null,
            'surplus_share' => $s === null ? null : round(($role === 'candidate' ? $s - (int) $p['candidate_min'] : (int) $p['employer_max'] - $s) / max(1, $zopa), 4),
            'seconds' => $outcome ? ($outcome['agreed']['t'] ?? $outcome['ended'] ?? null) : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new SalaryBot();
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['agreed'] !== null));
        $pairs = [];
        foreach ($rows as $r) {
            $pairs[$r['session'] . ':' . $r['group'] . ':' . $r['round']] = $r;
        }
        $pairs = array_values($pairs);
        $ag = array_values(array_filter($pairs, static fn ($r) => (int) $r['agreed'] === 1));
        $sh = static function (array $rs, int $made) {
            $v = array_column(array_filter($rs, static fn ($r) => (int) $r['agreed'] === 1 && (int) $r['made_first'] === $made), 'surplus_share');
            return $v ? round(100 * array_sum($v) / count($v), 1) : null;
        };
        $pts = array_values(array_filter(array_map(static fn ($r) => $r['first_offer'] !== null && $r['salary'] !== null ? ['x' => (float) $r['first_offer'], 'y' => (float) $r['salary']] : null, $ag)));
        $first = $sh($rows, 1);
        $second = $sh($rows, 0);
        return [
            'kpis' => [
                self::kpi('Parejas con acuerdo', $pairs ? self::pct(count($ag), count($pairs)) . ' %' : '—', count($ag) . ' de ' . count($pairs)),
                self::kpi('Sueldo medio acordado', $ag ? round(array_sum(array_column($ag, 'salary')) / count($ag)) : '—', ''),
                self::kpi('Excedente de quien ofertó primero', $first === null ? '—' : $first . ' %', 'frente a ' . ($second === null ? '—' : $second . ' %') . ' de la otra parte'),
            ],
            'charts' => [['title' => 'Primera oferta y sueldo acordado', 'note' => 'Galinsky y Mussweiler (2001): la primera oferta predijo con fuerza el precio final, y quien la hizo obtuvo un mejor resultado.', 'kind' => 'scatter',
                'series' => [['label' => 'Parejas con acuerdo', 'data' => $pts]], 'x' => ['title' => 'Primera oferta'], 'y' => ['title' => 'Sueldo acordado']]],
            'table' => [self::stat('Sueldo acordado', array_column($ag, 'salary')), self::stat('Primera oferta', array_column($pairs, 'first_offer')), self::stat('Ofertas por pareja', array_column($pairs, 'offers'))],
        ];
    }
}
