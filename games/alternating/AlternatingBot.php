<?php
declare(strict_types=1);

namespace RamLab\Games\Alternating;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class AlternatingBot implements BotStrategy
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
            'spe' => 'Propone y acepta según el equilibrio perfecto en subjuegos.',
            'tough' => 'Ofrece el 20 % y solo acepta ofertas de al menos la mitad del monto vigente.',
            'random' => 'Ofrece una parte al azar y acepta con probabilidad igual a la proporción ofrecida.',
            default => 'Propone la mitad y acepta ofertas de al menos el 40 % del monto vigente.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $k = (int) $ctx->state['k'];
        $pie = AlternatingGame::pieAt($p, $k);
        if (str_starts_with($type, 'offer')) {
            $give = match ($this->profile) {
                'spe' => AlternatingGame::speOffer($p, $k),
                'tough' => (int) round(0.2 * $pie),
                'random' => $prng->int(0, $pie),
                default => (int) round($pie / 2),
            };
            return ['give' => $give];
        }
        $offer = (int) $ctx->state['offers'][(string) $k]['give'];
        $accept = match ($this->profile) {
            // Acepta si la oferta no es menor que lo que obtendría proponiendo en la etapa siguiente.
            'spe' => $k >= (int) $p['stages'] || $offer >= AlternatingGame::pieAt($p, $k + 1) - AlternatingGame::speOffer($p, $k + 1),
            'tough' => $offer >= 0.5 * $pie,
            'random' => $prng->chance($pie > 0 ? $offer / $pie : 0),
            default => $offer >= 0.4 * $pie,
        };
        return ['accept' => $accept];
    }
}
