<?php
declare(strict_types=1);

namespace RamLab\Games\TeamUltimatum;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Ultimátum entre equipos (Bornstein y Yaniv, 1998): el equipo proponente ofrece una parte de la suma
 * y el equipo respondedor acepta o rechaza; cada equipo conversa por su propio chat. La decisión del
 * equipo exige unanimidad: si las propuestas (o votos) difieren, se muestran y se vuelve a decidir, hasta
 * el número de intentos; agotados, se usa la mediana de las propuestas o la mayoría de los votos
 * (empate = rechazo). La suma total crece con el tamaño del equipo y se reparte en partes iguales dentro
 * de cada equipo. La estructura «individuos» es el control: una persona por lado, sin chat.
 */
final class TeamUltimatumGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public static function n(array $p): int
    {
        return $p['structure'] === 'individuals' ? 1 : (int) $p['team_size'];
    }

    public static function pie(array $p): int
    {
        return self::n($p) * (int) $p['per_member'];
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        $p['unit'] = ($p['unit'] ?? '') ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 2 * self::n($params);
    }

    public function roles(array $params): array
    {
        $n = self::n($params);
        return array_merge(array_fill(0, $n, 'proposer'), array_fill(0, $n, 'responder'));
    }

    private static function maxAttempts(GroupContext $ctx): int
    {
        return $ctx->params['structure'] === 'individuals' ? 1 : (int) $ctx->params['attempts'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'offer', 'k' => 1, 'history' => [], 'offer' => null, 'unanimous' => [], 'used' => []];
    }

    private function side(GroupContext $ctx, string $role): array
    {
        return array_values(array_filter($ctx->memberIds(), static fn ($pid) => $ctx->members[$pid] === $role));
    }

    public function chatChannel(GroupContext $ctx, int $pid): ?string
    {
        if ($ctx->params['structure'] === 'individuals' || $ctx->state['stage'] === 'done') {
            return null;
        }
        return $ctx->members[$pid] === 'proposer' ? 'team_proposer' : 'team_responder';
    }

    public function chatTitle(GroupContext $ctx, int $pid): string
    {
        return $ctx->members[$pid] === 'proposer' ? 'Conversación del equipo proponente' : 'Conversación del equipo respondedor';
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $st = $ctx->state;
        if ($st['stage'] === 'done') {
            return [];
        }
        $type = ($st['stage'] === 'offer' ? 'offer' : 'vote') . $st['k'];
        $role = $st['stage'] === 'offer' ? 'proposer' : 'responder';
        $out = [];
        foreach ($this->side($ctx, $role) as $pid) {
            if ($ctx->decision($pid, $type) === null) {
                $out[] = [$pid, $type];
            }
        }
        return $out;
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if (str_starts_with($type, 'offer')) {
            $pie = self::pie($ctx->params);
            $x = self::intIn($payload['amount'] ?? null, 0, $pie);
            return $x === null ? [null, "Indique una oferta entera entre 0 y $pie."] : [['amount' => $x], null];
        }
        $a = $payload['accept'] ?? null;
        return is_bool($a) || in_array($a, [0, 1, '0', '1'], true) ? [['accept' => (bool) (int) $a], null] : [null, 'Elija aceptar o rechazar.'];
    }

    public static function median(array $v): int
    {
        sort($v);
        $n = count($v);
        return (int) round($n % 2 ? $v[intdiv($n, 2)] : ($v[$n / 2 - 1] + $v[$n / 2]) / 2);
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $st = $ctx->state;
        if ($this->pendingActions($ctx) !== []) {
            return $st;
        }
        $role = $st['stage'] === 'offer' ? 'proposer' : 'responder';
        $vals = [];
        foreach ($this->side($ctx, $role) as $m) {
            $d = $ctx->decision($m, $type);
            $vals[$m] = $role === 'proposer' ? (int) $d['amount'] : (int) (bool) $d['accept'];
        }
        $same = count(array_unique($vals)) === 1;
        $last = $st['k'] >= self::maxAttempts($ctx);
        $st['history'][] = ['stage' => $st['stage'], 'k' => $st['k'], 'values' => array_values($vals)];
        if (!$same && !$last) {
            $st['k']++;
            return $st;
        }
        $st['unanimous'][$role] = $same;
        $st['used'][$role] = $st['k'];
        if ($role === 'proposer') {
            $st['offer'] = $same ? reset($vals) : self::median(array_values($vals));
            $st['stage'] = 'vote';
            $st['k'] = 1;
        } else {
            $yes = array_sum($vals);
            $st['accepted'] = $same ? (bool) reset($vals) : $yes * 2 > count($vals);
            $st['stage'] = 'done';
        }
        return $st;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return str_starts_with($type, 'offer') ? ['amount' => intdiv(self::pie($ctx->params), 2)] : ['accept' => true];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $n = self::n($p);
        $offer = (int) $ctx->state['offer'];
        $acc = (bool) $ctx->state['accepted'];
        $pay = [];
        $first = [];
        foreach ($ctx->memberIds() as $pid) {
            $prop = $ctx->members[$pid] === 'proposer';
            $pay[$pid] = $acc ? round(($prop ? self::pie($p) - $offer : $offer) / $n, 2) : 0.0;
            $d = $ctx->decision($pid, $prop ? 'offer1' : 'vote1');
            $first[$pid] = $d === null ? null : ($prop ? (int) $d['amount'] : (int) (bool) $d['accept']);
        }
        return ['payoffs' => $pay, 'outcome' => ['offer' => $offer, 'accepted' => $acc, 'pie' => self::pie($p), 'first' => $first,
            'unanimous' => $ctx->state['unanimous'], 'used' => $ctx->state['used'], 'history' => $ctx->state['history'], 'rule' => 'team_ultimatum']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $st = $ctx->state;
        $role = $ctx->members[$pid];
        $prev = null;
        foreach (array_reverse($st['history']) as $h) {
            if ($h['stage'] === ($role === 'proposer' ? 'offer' : 'vote') && ($st['stage'] === $h['stage'])) {
                $prev = $h['values'];
                break;
            }
        }
        $v = ['pending' => $this->myPending($ctx, $pid), 'role' => $role, 'teams' => $p['structure'] === 'teams', 'n' => self::n($p), 'pie' => self::pie($p),
            'unit' => $p['unit'], 'stage' => $st['stage'], 'k' => $st['k'], 'max' => self::maxAttempts($ctx), 'offer' => $st['offer'], 'prev' => $prev];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $v['outcome'] = ['offer' => $outcome['offer'], 'accepted' => $outcome['accepted'], 'pie' => $outcome['pie'],
                    'my_payoff' => $outcome['accepted'] ? round(($role === 'proposer' ? $outcome['pie'] - $outcome['offer'] : $outcome['offer']) / self::n($p), 2) : 0];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['amount']) ? (float) $payload['amount'] : (isset($payload['accept']) ? (float) $payload['accept'] : null);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $role = $ctx->members[$pid];
        return [
            'structure' => $ctx->params['structure'],
            'side' => $role,
            'pie' => self::pie($ctx->params),
            'offer' => $outcome['offer'] ?? null,
            'offer_pct' => isset($outcome['offer']) ? round(100 * $outcome['offer'] / max(1, $outcome['pie']), 2) : null,
            'accepted' => isset($outcome['accepted']) ? (int) $outcome['accepted'] : null,
            'my_first' => $outcome['first'][$pid] ?? $outcome['first'][(string) $pid] ?? null,
            'attempts_used' => $outcome['used'][$role] ?? null,
            'unanimous' => isset($outcome['unanimous'][$role]) ? (int) $outcome['unanimous'][$role] : null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new TeamUltimatumBot($profileKey === 'default' ? 'fair' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['offer'] !== null));
        $games = [];
        foreach ($rows as $r) {
            $games[$r['session'] . ':' . $r['group'] . ':' . $r['round']] = $r;
        }
        $by = [];
        foreach (['teams' => 'Equipos', 'individuals' => 'Individuos'] as $k => $lab) {
            $g = array_values(array_filter($games, static fn ($r) => $r['structure'] === $k));
            if ($g) {
                $by[$lab] = ['offer' => round(array_sum(array_column($g, 'offer_pct')) / count($g), 1), 'rej' => self::pct(count($g) - array_sum(array_column($g, 'accepted')), count($g)), 'n' => count($g)];
            }
        }
        $kpis = [];
        foreach ($by as $lab => $x) {
            $kpis[] = self::kpi('Oferta media · ' . mb_strtolower($lab), str_replace('.', ',', (string) $x['offer']) . ' %', 'rechazos: ' . $x['rej'] . ' % de ' . $x['n'] . ' juegos');
        }
        $resp = array_values(array_filter($rows, static fn ($r) => $r['side'] === 'responder' && $r['structure'] === 'teams'));
        $kpis[] = self::kpi('Equipos que decidieron por unanimidad', $resp ? self::pct(array_sum(array_column(array_filter($rows, static fn ($r) => $r['structure'] === 'teams'), 'unanimous')), count(array_filter($rows, static fn ($r) => $r['structure'] === 'teams'))) . ' %' : '—', 'de las personas en equipos');
        return [
            'kpis' => $kpis,
            'charts' => [['title' => 'Oferta media y tasa de rechazo según la estructura', 'note' => 'Bornstein y Yaniv (1998): los grupos ofrecieron menos que los individuos y aceptaron ofertas más bajas.', 'kind' => 'bar',
                'labels' => array_keys($by), 'series' => [['label' => 'Oferta media (% del total)', 'data' => array_column($by, 'offer')], ['label' => 'Rechazos (%)', 'data' => array_column($by, 'rej')]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']]],
            'table' => [self::stat('Oferta (% del total)', array_column($games, 'offer_pct')), self::stat('Aceptada (1 = sí)', array_column($games, 'accepted'))],
        ];
    }
}
