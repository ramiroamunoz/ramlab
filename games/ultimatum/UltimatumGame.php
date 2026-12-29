<?php
declare(strict_types=1);

namespace RamLab\Games\Ultimatum;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Juego del Ultimátum (Güth, Schmittberger & Schwarze, 1982) y su variante
 * sin veto, el Juego del Dictador (Kahneman, Knetsch & Thaler, 1986; Forsythe et al., 1994).
 *
 * Etapas:
 *  - Respuesta directa:   offer (proponente) -> respond (respondente) -> done
 *  - Método de estrategia: offer + threshold simultáneos -> done (Selten, 1967; Brandts & Charness, 2011)
 *  - Dictador:            offer -> done
 *
 * "offer" es siempre el monto que recibe el respondente. En el encuadre de compraventa
 * (Hoffman et al., 1994) el proponente fija un precio p y el respondente recibe E - p.
 */
final class UltimatumGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $errors] = parent::validateConfig($params);
        if ($p['step'] > $p['endowment']) {
            $errors['step'] = 'El incremento no puede superar la dotación.';
        } elseif ($p['endowment'] % $p['step'] !== 0) {
            $errors['step'] = 'La dotación debe ser múltiplo del incremento (por ejemplo, 100 con incrementos de 10).';
        }
        if (!$p['veto']) {
            $p['elicitation'] = 'direct';
        }
        if ($p['unit'] === '') {
            $p['unit'] = 'puntos';
        }
        return [$p, $errors];
    }

    public function groupSize(array $params): int
    {
        return 2;
    }

    public function roles(array $params): array
    {
        return ['proposer', 'responder'];
    }

    public function initGroupState(array $params, array $members): array
    {
        $stage = ($params['veto'] && $params['elicitation'] === 'strategy') ? 'simultaneous' : 'offer';
        return ['stage' => $stage];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $prop = $ctx->memberWithRole('proposer');
        $resp = $ctx->memberWithRole('responder');
        return match ($ctx->state['stage']) {
            'offer'   => [[$prop, 'offer']],
            'respond' => [[$resp, 'respond']],
            'simultaneous' => array_values(array_filter([
                $ctx->decision($prop, 'offer') === null ? [$prop, 'offer'] : null,
                $ctx->decision($resp, 'threshold') === null ? [$resp, 'threshold'] : null,
            ])),
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        $E = (int) $p['endowment'];
        $step = (int) $p['step'];
        $role = $ctx->members[$pid] ?? null;
        switch ($type) {
            case 'offer':
                if ($role !== 'proposer') {
                    return [null, 'Solo el proponente puede hacer la oferta.'];
                }
                if (isset($payload['price'])) {
                    $price = filter_var($payload['price'], FILTER_VALIDATE_INT);
                    if ($price === false || $price < 0 || $price > $E) {
                        return [null, "El precio debe estar entre 0 y $E."];
                    }
                    $offer = $E - $price;
                } else {
                    $offer = filter_var($payload['offer'] ?? null, FILTER_VALIDATE_INT);
                }
                if ($offer === false || $offer === null || $offer < 0 || $offer > $E) {
                    return [null, "La oferta debe estar entre 0 y $E."];
                }
                if ($offer % $step !== 0) {
                    return [null, "La oferta debe ser múltiplo de $step."];
                }
                $clean = ['offer' => $offer];
                if ($p['frame'] === 'price') {
                    $clean['price'] = $E - $offer;
                }
                return [$clean, null];
            case 'respond':
                if ($role !== 'responder') {
                    return [null, 'Solo el respondente puede aceptar o rechazar.'];
                }
                if (!array_key_exists('accept', $payload)) {
                    return [null, 'Indique si acepta o rechaza.'];
                }
                return [['accept' => in_array($payload['accept'], [true, 1, '1', 'true'], true)], null];
            case 'threshold':
                if ($role !== 'responder') {
                    return [null, 'Solo el respondente fija el mínimo aceptable.'];
                }
                $t = filter_var($payload['threshold'] ?? null, FILTER_VALIDATE_INT);
                if ($t === false || $t < 0 || $t > $E || $t % $step !== 0) {
                    return [null, "El mínimo debe estar entre 0 y $E, en múltiplos de $step."];
                }
                return [['threshold' => $t], null];
        }
        return [null, 'Acción desconocida.'];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $state = $ctx->state;
        $veto = (bool) $ctx->params['veto'];
        if ($state['stage'] === 'offer' && $type === 'offer') {
            $state['stage'] = $veto ? 'respond' : 'done';
        } elseif ($state['stage'] === 'respond' && $type === 'respond') {
            $state['stage'] = 'done';
        } elseif ($state['stage'] === 'simultaneous') {
            $prop = $ctx->memberWithRole('proposer');
            $resp = $ctx->memberWithRole('responder');
            if ($ctx->decision($prop, 'offer') !== null && $ctx->decision($resp, 'threshold') !== null) {
                $state['stage'] = 'done';
            }
        }
        return $state;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        $E = (int) $ctx->params['endowment'];
        $step = (int) $ctx->params['step'];
        return match ($type) {
            'offer'     => ['offer' => (int) (round($E / 2 / $step) * $step)],
            'respond'   => ['accept' => true],
            'threshold' => ['threshold' => 0],
        };
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $E = (int) $ctx->params['endowment'];
        $prop = $ctx->memberWithRole('proposer');
        $resp = $ctx->memberWithRole('responder');
        $offer = (int) $ctx->decision($prop, 'offer')['offer'];
        $threshold = null;
        if (!$ctx->params['veto']) {
            $accepted = true;
            $rule = 'dictator';
        } elseif ($ctx->params['elicitation'] === 'strategy') {
            $threshold = (int) $ctx->decision($resp, 'threshold')['threshold'];
            $accepted = $offer >= $threshold;
            $rule = 'ultimatum_strategy';
        } else {
            $accepted = (bool) $ctx->decision($resp, 'respond')['accept'];
            $rule = 'ultimatum_direct';
        }
        return [
            'payoffs' => [$prop => $accepted ? $E - $offer : 0, $resp => $accepted ? $offer : 0],
            'outcome' => ['offer' => $offer, 'accepted' => $accepted, 'threshold' => $threshold, 'rule' => $rule],
        ];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $prop = $ctx->memberWithRole('proposer');
        $resp = $ctx->memberWithRole('responder');
        $myPending = [];
        foreach ($this->pendingActions($ctx) as [$who, $type]) {
            if ($who === $pid) {
                $myPending[] = $type;
            }
        }
        $view = [
            'role'        => $role,
            'role_label'  => $this->roleLabel($role, $p),
            'stage'       => $ctx->state['stage'],
            'pending'     => $myPending,
            'endowment'   => (int) $p['endowment'],
            'step'        => (int) $p['step'],
            'unit'        => $p['unit'],
            'frame'       => $p['frame'],
            'veto'        => (bool) $p['veto'],
            'elicitation' => $p['elicitation'],
        ];
        // La oferta solo se revela al respondente en la etapa de respuesta directa o al final.
        if ($role === 'responder' && $ctx->state['stage'] === 'respond') {
            $view['offer'] = (int) $ctx->decision($prop, 'offer')['offer'];
        }
        if ($role === 'proposer' && ($d = $ctx->decision($prop, 'offer'))) {
            $view['my_offer'] = (int) $d['offer'];
        }
        if ($role === 'responder' && ($d = $ctx->decision($resp, 'threshold'))) {
            $view['my_threshold'] = (int) $d['threshold'];
        }
        if ($outcome !== null && empty($outcome['excluded'])) {
            $E = (int) $p['endowment'];
            $view['outcome'] = [
                'offer'    => $outcome['offer'],
                'accepted' => $outcome['accepted'],
                'my_payoff' => $outcome['accepted'] ? ($role === 'proposer' ? $E - $outcome['offer'] : $outcome['offer']) : 0,
                'other_payoff' => $outcome['accepted'] ? ($role === 'proposer' ? $outcome['offer'] : $E - $outcome['offer']) : 0,
            ];
            // El umbral del respondente no se revela al proponente.
            if ($role === 'responder' && $outcome['threshold'] !== null) {
                $view['outcome']['threshold'] = $outcome['threshold'];
            }
        } elseif ($outcome !== null) {
            $view['outcome'] = ['excluded' => true];
        }
        return $view;
    }

    private function roleLabel(string $role, array $p): string
    {
        if (!$p['veto']) {
            return $role === 'proposer' ? 'Dictador' : 'Receptor';
        }
        if ($p['frame'] === 'price') {
            return $role === 'proposer' ? 'Vendedor' : 'Comprador';
        }
        return $role === 'proposer' ? 'Proponente' : 'Respondente';
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return match ($type) {
            'offer'     => (float) $payload['offer'],
            'respond'   => $payload['accept'] ? 1.0 : 0.0,
            'threshold' => (float) $payload['threshold'],
            default     => null,
        };
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $E = (int) $ctx->params['endowment'];
        $offer = $outcome['offer'] ?? null;
        return [
            'offer'       => $offer,
            'offer_pct'   => $offer === null ? null : round($offer / $E, 4),
            'price'       => ($ctx->params['frame'] === 'price' && $offer !== null) ? $E - $offer : null,
            'accepted'    => isset($outcome['accepted']) ? (int) $outcome['accepted'] : null,
            'threshold'   => $outcome['threshold'] ?? null,
            'endowment'   => $E,
            'elicitation' => $ctx->params['elicitation'],
            'frame'       => $ctx->params['frame'],
            'veto'        => (int) $ctx->params['veto'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new UltimatumBot(array_key_exists($profileKey, $this->manifest()['bots']) ? $profileKey : 'fair');
    }

    public function report(array $rows): array
    {
        $prop = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'proposer' && !$r['excluded']));
        $resp = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'responder' && !$r['excluded']));
        $veto = (int) ($rows[0]['veto'] ?? 1) === 1;
        $E = max(1, (int) ($rows[0]['endowment'] ?? 100));
        $offers = array_map(static fn ($r) => round($r['offer_pct'] * 100, 1), $prop);
        $acc = array_sum(array_map(static fn ($r) => (int) $r['accepted'], $prop));
        $labels = [];
        $nOff = [];
        $nAcc = [];
        for ($b = 0; $b <= 100; $b += 10) {
            $labels[] = $b === 100 ? '100 %' : "{$b}–" . ($b + 9) . ' %';
            $in = array_filter($prop, static fn ($r) => (int) min(100, floor($r['offer_pct'] * 10) * 10) === $b);
            $nOff[] = count($in);
            $nAcc[] = count($in) ? round(array_sum(array_map(static fn ($r) => (int) $r['accepted'], $in)) / count($in) * 100, 1) : null;
        }
        $evo = self::byRound($prop, 'offer_pct', 100);
        $evoAcc = self::byRound($prop, 'accepted', 100);
        $thresholds = array_values(array_filter(array_map(static fn ($r) => $r['threshold'] === null ? null : round($r['threshold'] / $E * 100, 1), $resp), static fn ($v) => $v !== null));
        $kpis = [self::kpi('Oferta media', $offers ? round(array_sum($offers) / count($offers), 1) . ' %' : '—', '% de la dotación')];
        if ($veto) {
            $kpis[] = self::kpi('Aceptación', ($p = self::pct($acc, count($prop))) === null ? '—' : $p . ' %', '% de las ofertas');
        }
        $series = [['label' => 'Ofertas', 'data' => $nOff, 'type' => 'bar', 'axis' => 'y']];
        if ($veto) {
            $series[] = ['label' => 'Aceptación (%)', 'data' => $nAcc, 'type' => 'line', 'axis' => 'y2'];
        }
        $evoSeries = [['label' => 'Oferta media (% de la dotación)', 'data' => $evo['data']]];
        if ($veto) {
            $evoSeries[] = ['label' => 'Aceptación (%)', 'data' => $evoAcc['data']];
        }
        return [
            'kpis' => $kpis,
            'charts' => [
                ['title' => 'Distribución de ofertas', 'note' => 'Número de ofertas por tramo de 10 %' . ($veto ? ' y tasa de aceptación en cada tramo.' : '.'),
                 'kind' => 'bar', 'labels' => $labels, 'series' => $series, 'y' => ['title' => 'Número de ofertas'], 'y2' => ['title' => 'Aceptación (%)', 'min' => 0, 'max' => 100]],
                ['title' => 'Evolución por ronda', 'note' => 'Promedios de cada ronda.', 'kind' => 'line', 'labels' => $evo['labels'], 'series' => $evoSeries, 'y' => ['title' => '%', 'min' => 0, 'max' => 100]],
            ],
            'table' => array_values(array_filter([
                self::stat('Oferta (% de la dotación)', $offers),
                $veto && $thresholds ? self::stat('Mínimo aceptable declarado (%)', $thresholds) : null,
                self::stat($veto ? 'Pago del proponente' : 'Pago del dictador', array_column($prop, 'payoff')),
                self::stat($veto ? 'Pago del respondente' : 'Pago del receptor', array_column($resp, 'payoff')),
            ])),
        ];
    }
}
