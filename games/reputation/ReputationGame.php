<?php
declare(strict_types=1);

namespace RamLab\Games\Reputation;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Reciprocidad indirecta con puntaje de imagen (Nowak y Sigmund, 1998; Wedekind y Milinski, 2000).
 * En cada ronda los integrantes se ordenan al azar en un ciclo: cada uno es donante de quien le sigue
 * y receptor de quien le precede, de modo que nadie dona a quien le dona en la misma ronda (con 3 o más).
 * El donante decide si ayuda (paga c; el receptor gana b > c) viendo el puntaje de imagen del receptor.
 * Puntaje de imagen: veces que ayudó − veces que no ayudó en rondas anteriores.
 */
final class ReputationGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['group_size'] > 0 && $p['group_size'] < 3) {
            $e['group_size'] = 'El grupo necesita al menos 3 integrantes (o 0 para toda la sala).';
        }
        if ($p['benefit'] <= $p['cost']) {
            $e['benefit'] = 'El beneficio debe superar al costo para que ayudar genere valor.';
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
        return ['stage' => 'give'];
    }

    /** Receptor de cada donante en esta ronda (ciclo aleatorio). */
    public static function recipients(GroupContext $ctx): array
    {
        $c = $ctx->prng('cycle')->shuffle($ctx->memberIds());
        $out = [];
        foreach ($c as $i => $pid) {
            $out[$pid] = $c[($i + 1) % count($c)];
        }
        return $out;
    }

    /** Decisiones pasadas de un participante como donante (true = ayudó), de la más antigua a la más reciente. */
    public static function past(GroupContext $ctx, int $pid): array
    {
        $out = [];
        foreach ($ctx->history[$pid] ?? [] as $h) {
            $g = $h['outcome']['gave'][$pid] ?? $h['outcome']['gave'][(string) $pid] ?? null;
            if ($g !== null) {
                $out[] = (bool) $g;
            }
        }
        return $out;
    }

    public static function score(array $past): int
    {
        return count(array_filter($past)) - count(array_filter($past, static fn ($x) => !$x));
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'give' ? $this->allMust($ctx, 'give') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type !== 'give' || !array_key_exists('yes', $payload)) {
            return [null, 'Indique si ayuda o no.'];
        }
        return [['yes' => in_array($payload['yes'], [true, 1, '1', 'true'], true)], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => $this->allMust($ctx, 'give') === [] ? 'done' : 'give'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $p = $ctx->params;
        $rec = self::recipients($ctx);
        $gave = $scores = [];
        $pay = array_fill_keys($ctx->memberIds(), $ctx->roundNo === 1 ? (int) $p['endowment'] : 0);
        foreach ($rec as $donor => $to) {
            $g = (bool) $ctx->decision($donor, 'give')['yes'];
            $gave[$donor] = $g;
            $scores[$donor] = self::score(self::past($ctx, $to));
            if ($g) {
                $pay[$donor] -= (int) $p['cost'];
                $pay[$to] += (int) $p['benefit'];
            }
        }
        $own = [];
        foreach ($ctx->memberIds() as $pid) {
            $own[$pid] = self::score(self::past($ctx, $pid));
        }
        return ['payoffs' => $pay, 'outcome' => ['recipients' => $rec, 'gave' => $gave, 'recipient_score' => $scores, 'own_score' => $own, 'rule' => 'image_scoring']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $rec = self::recipients($ctx);
        $to = $rec[$pid];
        $past = self::past($ctx, $to);
        $v = ['pending' => $this->myPending($ctx, $pid), 'info' => $p['info'], 'b' => (int) $p['benefit'], 'c' => (int) $p['cost'], 'unit' => $p['unit'],
              'round' => $ctx->roundNo, 'my_score' => self::score(self::past($ctx, $pid))];
        if ($p['info'] === 'score') {
            $v['their_score'] = self::score($past);
            $v['their_n'] = count($past);
        } elseif ($p['info'] === 'history') {
            $v['their_last'] = array_slice($past, -3);
        }
        if ($d = $ctx->decision($pid, 'give')) {
            $v['mine'] = (bool) $d['yes'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $donor = array_search($pid, array_map('intval', $outcome['recipients']), true);
                $g = (bool) ($outcome['gave'][$pid] ?? $outcome['gave'][(string) $pid]);
                $r = $donor !== false && (bool) ($outcome['gave'][$donor] ?? false);
                $v['outcome'] = ['gave' => $g, 'received' => $r, 'my_payoff' => ($ctx->roundNo === 1 ? (int) $p['endowment'] : 0) - ($g ? (int) $p['cost'] : 0) + ($r ? (int) $p['benefit'] : 0)];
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
        if (!isset($outcome['gave'])) {
            return ['info' => $ctx->params['info'], 'gave' => null, 'recipient_score' => null, 'own_score' => null, 'received' => null];
        }
        $rec = array_map('intval', $outcome['recipients']);
        $donor = array_search($pid, $rec, true);
        return [
            'info' => $ctx->params['info'],
            'gave' => (int) ($outcome['gave'][$pid] ?? $outcome['gave'][(string) $pid]),
            'recipient_score' => $outcome['recipient_score'][$pid] ?? $outcome['recipient_score'][(string) $pid] ?? null,
            'own_score' => $outcome['own_score'][$pid] ?? $outcome['own_score'][(string) $pid] ?? null,
            'received' => $donor === false ? 0 : (int) ($outcome['gave'][$donor] ?? $outcome['gave'][(string) $donor] ?? 0),
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new ReputationBot($profileKey === 'default' ? 'discriminator' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['gave'] !== null));
        $n = count($rows);
        $bins = ['≤ −2' => [], '−1' => [], '0' => [], '1' => [], '≥ 2' => []];
        foreach ($rows as $r) {
            if ((int) $r['round'] === 1) {
                continue;
            }
            $s = (int) $r['recipient_score'];
            $k = $s <= -2 ? '≤ −2' : ($s >= 2 ? '≥ 2' : (string) $s);
            $k = $k === '-1' ? '−1' : $k;
            $bins[$k][] = (int) $r['gave'];
        }
        $evo = self::byRound($rows, 'gave', 100);
        return [
            'kpis' => [
                self::kpi('Ayudan', ($a = self::pct(array_sum(array_column($rows, 'gave')), $n)) === null ? '—' : $a . ' %', 'de las decisiones'),
                self::kpi('Información', ['score' => 'Puntaje', 'history' => 'Historial', 'none' => 'Ninguna'][$rows[0]['info'] ?? 'none'] ?? '—', 'condición del experimento'),
                self::kpi('Decisiones', $n, ''),
            ],
            'charts' => [
                ['title' => 'Ayuda según la reputación del receptor', 'note' => 'Porcentaje de donantes que ayudan, según el puntaje de imagen del receptor (desde la segunda ronda). Wedekind y Milinski (2000) observaron más ayuda hacia quienes habían sido generosos.', 'kind' => 'bar',
                 'labels' => array_keys($bins), 'series' => [['label' => 'Ayudan (%)', 'data' => array_map(static fn ($v) => $v ? round(100 * array_sum($v) / count($v), 1) : null, array_values($bins))]],
                 'x' => ['title' => 'Puntaje de imagen del receptor'], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
                ['title' => 'Ayuda por ronda', 'note' => 'Porcentaje de donantes que ayudan en cada ronda.', 'kind' => 'line', 'labels' => $evo['labels'], 'series' => [['label' => 'Ayudan (%)', 'data' => $evo['data']]], 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => [
                self::stat('Ayudó (1 = sí)', array_column($rows, 'gave')),
                self::stat('Puntaje del receptor', array_column($rows, 'recipient_score')),
                self::stat('Pago por ronda', array_column($rows, 'payoff')),
            ],
        ];
    }
}
