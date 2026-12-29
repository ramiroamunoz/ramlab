<?php
declare(strict_types=1);

namespace RamLab\Games\Ultimatum;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Agentes programados del Ultimátum. Cada regla es explícita y reproducible
 * con la semilla del experimento; no se usa ningún servicio externo.
 */
final class UltimatumBot implements BotStrategy
{
    public function __construct(private readonly string $profile)
    {
    }

    public function key(): string
    {
        return $this->profile;
    }

    public function describe(array $params): string
    {
        return match ($this->profile) {
            'rational'  => 'Ofrece el menor monto positivo y acepta cualquier oferta mayor que cero.',
            'threshold' => sprintf('Ofrece el %d %% de la dotación y acepta solo ofertas iguales o superiores al %d %%.', $params['bot_offer_pct'] ?? 40, $params['bot_accept_pct'] ?? 30),
            'random'    => 'Ofrece un monto al azar; acepta con probabilidad igual a oferta ÷ (mitad de la dotación), con tope de 1.',
            default     => 'Ofrece la mitad de la dotación y acepta ofertas iguales o superiores al 40 %.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $E = (int) $ctx->params['endowment'];
        $step = (int) $ctx->params['step'];
        $ceilStep = static fn (float $x): int => min($E, (int) (ceil($x / $step) * $step));

        [$offerPct, $acceptPct] = match ($this->profile) {
            'threshold' => [(int) ($ctx->params['bot_offer_pct'] ?? 40), (int) ($ctx->params['bot_accept_pct'] ?? 30)],
            'rational'  => [null, null],
            'random'    => [null, null],
            default     => [50, 40],
        };

        if ($type === 'offer') {
            $offer = match ($this->profile) {
                'rational' => min($step, $E),
                'random'   => $step * $prng->int(0, intdiv($E, $step)),
                default    => (int) (round($E * $offerPct / 100 / $step) * $step),
            };
            return ['offer' => max(0, min($E, $offer))];
        }

        if ($type === 'threshold') {
            $t = match ($this->profile) {
                'rational' => min($step, $E),
                'random'   => $step * $prng->int(0, intdiv(intdiv($E, 2), $step)),
                default    => $ceilStep($E * $acceptPct / 100),
            };
            return ['threshold' => $t];
        }

        // respond
        $prop = $ctx->memberWithRole('proposer');
        $offer = (int) ($ctx->decision($prop, 'offer')['offer'] ?? 0);
        $accept = match ($this->profile) {
            'rational' => $offer > 0,
            'random'   => $prng->chance(min(1.0, $offer / max(1, $E / 2))),
            default    => $offer >= $E * $acceptPct / 100,
        };
        return ['accept' => $accept];
    }
}
