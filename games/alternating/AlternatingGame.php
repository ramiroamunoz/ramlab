<?php
declare(strict_types=1);

namespace RamLab\Games\Alternating;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Negociación por ofertas alternadas con horizonte finito (Rubinstein, 1982; Binmore, Shaked y
 * Sutton, 1985; Ochs y Roth, 1989). En la propuesta k el monto vale round(M·δ^(k−1)); propone el
 * Jugador 1 si k es impar y el Jugador 2 si es par. Si la otra persona acepta, se reparte; si
 * rechaza, se pasa a la propuesta siguiente con un monto menor. Tras el último rechazo ambos
 * reciben cero. Equilibrio perfecto en subjuegos por inducción hacia atrás: en la última propuesta
 * quien propone se queda con todo; en las anteriores ofrece exactamente lo que la otra persona
 * obtendría proponiendo en la siguiente.
 */
final class AlternatingGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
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

    public static function proposer(int $k): string
    {
        return $k % 2 === 1 ? 'first' : 'second';
    }

    public static function pieAt(array $p, int $k): int
    {
        return (int) round((int) $p['pie'] * ((float) $p['delta']) ** ($k - 1));
    }

    /** Oferta del equilibrio perfecto en la propuesta k (lo que se da a quien responde). */
    public static function speOffer(array $p, int $k): int
    {
        $T = (int) $p['stages'];
        $keep = self::pieAt($p, $T); // quien propone al final se queda con todo
        for ($j = $T - 1; $j >= $k; $j--) {
            $offer = $keep;          // ofrece lo que el otro obtendría proponiendo en j + 1
            $keep = self::pieAt($p, $j) - $offer;
        }
        return $k >= $T ? 0 : self::pieAt($p, $k) - $keep;
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'offer', 'k' => 1, 'offers' => []];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $k = (int) ($ctx->state['k'] ?? 0);
        return match ($ctx->state['stage']) {
            'offer' => [[$ctx->memberWithRole(self::proposer($k)), 'offer' . $k]],
            'respond' => [[$ctx->memberWithRole(self::proposer($k) === 'first' ? 'second' : 'first'), 'respond' . $k]],
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $k = (int) $ctx->state['k'];
        if ($type === 'offer' . $k) {
            $pie = self::pieAt($ctx->params, $k);
            $v = self::intIn($payload['give'] ?? null, 0, $pie);
            return $v === null ? [null, "Ofrezca entre 0 y $pie."] : [['give' => $v, 'k' => $k], null];
        }
        if ($type === 'respond' . $k) {
            if (!array_key_exists('accept', $payload)) {
                return [null, 'Indique si acepta o rechaza.'];
            }
            return [['accept' => in_array($payload['accept'], [true, 1, '1', 'true'], true), 'k' => $k], null];
        }
        return [null, 'Acción desconocida.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $st = $ctx->state;
        $k = (int) $st['k'];
        if (str_starts_with($type, 'offer')) {
            $st['offers'][(string) $k] = ['give' => $payload['give'], 'accepted' => null];
            $st['stage'] = 'respond';
            return $st;
        }
        $st['offers'][(string) $k]['accepted'] = $payload['accept'];
        if ($payload['accept']) {
            return ['stage' => 'done', 'agreed' => $k] + $st;
        }
        if ($k >= (int) $ctx->params['stages']) {
            return ['stage' => 'done', 'agreed' => null] + $st;
        }
        return ['stage' => 'offer', 'k' => $k + 1] + $st;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    /** Pagos [first, second] según el estado final. */
    public static function shares(array $p, ?int $agreed, array $offers): array
    {
        if ($agreed === null) {
            return ['first' => 0, 'second' => 0];
        }
        $pie = self::pieAt($p, $agreed);
        $give = (int) $offers[(string) $agreed]['give'];
        $prop = self::proposer($agreed);
        return $prop === 'first' ? ['first' => $pie - $give, 'second' => $give] : ['first' => $give, 'second' => $pie - $give];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $agreed = $ctx->state['agreed'] ?? null;
        $offers = $ctx->state['offers'] ?? [];
        $sh = self::shares($ctx->params, $agreed, $offers);
        return [
            'payoffs' => [$ctx->memberWithRole('first') => $sh['first'], $ctx->memberWithRole('second') => $sh['second']],
            'outcome' => ['agreed' => $agreed, 'offers' => $offers, 'rule' => 'alternating_offers'],
        ];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $k = (int) ($ctx->state['k'] ?? 1);
        $path = [];
        for ($j = 1; $j <= (int) $p['stages']; $j++) {
            $path[] = ['k' => $j, 'pie' => self::pieAt($p, $j), 'proposer' => self::proposer($j) === $role ? 'me' : 'other'];
        }
        $v = [
            'role' => $role, 'role_label' => $role === 'first' ? 'Jugador 1' : 'Jugador 2', 'pending' => $this->myPending($ctx, $pid),
            'stage' => $ctx->state['stage'], 'k' => $k, 'stages' => (int) $p['stages'], 'pie' => self::pieAt($p, $k), 'path' => $path, 'unit' => $p['unit'],
            'history' => array_map(static fn ($j, $o) => ['k' => (int) $j, 'give' => $o['give'], 'accepted' => $o['accepted'], 'by' => self::proposer((int) $j) === $role ? 'me' : 'other'], array_keys($ctx->state['offers'] ?? []), $ctx->state['offers'] ?? []),
        ];
        if ($ctx->state['stage'] === 'respond') {
            $v['offer'] = (int) $ctx->state['offers'][(string) $k]['give'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $sh = self::shares($p, $outcome['agreed'], $outcome['offers']);
                $v['outcome'] = ['agreed' => $outcome['agreed'], 'my_payoff' => $sh[$role], 'other_payoff' => $sh[$role === 'first' ? 'second' : 'first']];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return str_starts_with($type, 'offer') ? (float) $payload['give'] : (float) !empty($payload['accept']);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $p = $ctx->params;
        $offers = $outcome['offers'] ?? null;
        $first = $offers['1'] ?? null;
        // Contraoferta desventajosa (Ochs y Roth, 1989): rechazar una oferta y luego pedir para sí menos de lo rechazado.
        $disadv = null;
        if ($offers !== null) {
            $disadv = 0;
            foreach ($offers as $j => $o) {
                $next = $offers[(string) ((int) $j + 1)] ?? null;
                if ($o['accepted'] === false && $next !== null) {
                    $wanted = self::pieAt($p, (int) $j + 1) - (int) $next['give'];
                    if ($wanted < (int) $o['give']) {
                        $disadv = 1;
                    }
                }
            }
        }
        return [
            'agreement' => $offers === null ? null : (int) ($outcome['agreed'] !== null),
            'agreed_stage' => $outcome['agreed'] ?? null,
            'first_offer' => $first['give'] ?? null,
            'first_offer_pct' => $first === null ? null : round($first['give'] / (int) $p['pie'], 4),
            'first_accepted' => $first === null ? null : (int) ($first['accepted'] === true),
            'spe_offer' => self::speOffer($p, 1),
            'spe_offer_pct' => round(self::speOffer($p, 1) / (int) $p['pie'], 4),
            'disadv_counter' => $disadv,
            'stages' => (int) $p['stages'],
            'delta' => (float) $p['delta'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new AlternatingBot($profileKey === 'default' ? 'fair' : $profileKey);
    }

    public function report(array $rows): array
    {
        $games = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'first' && !$r['excluded'] && $r['agreement'] !== null));
        $n = count($games);
        $stagesMax = $n ? (int) $games[0]['stages'] : 3;
        $dist = array_fill(1, $stagesMax + 1, 0);
        foreach ($games as $g) {
            $dist[$g['agreed_stage'] === null ? $stagesMax + 1 : (int) $g['agreed_stage']]++;
        }
        $evo = self::byRound($games, 'first_offer_pct', 100);
        $spePct = $n ? round((float) $games[0]['spe_offer_pct'] * 100, 1) : null;
        return [
            'kpis' => [
                self::kpi('Negociaciones', $n, 'parejas × rondas'),
                self::kpi('Oferta inicial media', $n ? round(array_sum(array_column($games, 'first_offer_pct')) / $n * 100, 1) . ' %' : '—', $spePct === null ? '' : 'equilibrio perfecto: ' . $spePct . ' %'),
                self::kpi('Acuerdo en la primera propuesta', ($a = self::pct(array_sum(array_column($games, 'first_accepted')), $n)) === null ? '—' : $a . ' %', 'la teoría predice 100 %'),
                self::kpi('Contraofertas desventajosas', ($b = self::pct(array_sum(array_column($games, 'disadv_counter')), $n)) === null ? '—' : $b . ' %', 'rechazar y pedir menos de lo ofrecido'),
            ],
            'charts' => [
                ['title' => 'Propuesta en que se llegó al acuerdo', 'kind' => 'bar', 'labels' => array_map(static fn ($k) => $k <= $stagesMax ? "Propuesta $k" : 'Sin acuerdo', array_keys($dist)), 'series' => [['label' => 'Negociaciones', 'data' => array_values($dist)]], 'y' => ['title' => 'Negociaciones', 'precision' => 0]],
                ['title' => 'Oferta inicial por ronda', 'note' => 'La línea punteada marca la oferta del equilibrio perfecto en subjuegos.', 'kind' => 'line', 'labels' => $evo['labels'],
                 'series' => [['label' => 'Oferta inicial (% del monto)', 'data' => $evo['data']], ['label' => 'Equilibrio', 'data' => array_fill(0, count($evo['labels']), $spePct), 'dash' => true]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => [self::stat('Oferta inicial (% del monto)', array_map(static fn ($g) => $g['first_offer_pct'] * 100, $games)), self::stat('Pago del Jugador 1', array_column($games, 'payoff'))],
        ];
    }
}
