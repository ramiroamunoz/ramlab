<?php
declare(strict_types=1);

namespace RamLab\Games\AuctionSealed;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class AuctionSealedBot implements BotStrategy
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
        $second = ($params['format'] ?? 'first') === 'second';
        return match ($this->profile) {
            'truthful' => 'Ofrece exactamente su valor privado.',
            'overbid'  => $second ? 'Ofrece 1,1 veces su valor, sin superar el máximo.' : 'Ofrece 0,85 veces su valor.',
            'random'   => 'Ofrece un monto al azar entre el mínimo y su valor.',
            default    => $second ? 'Ofrece su valor (estrategia dominante).' : 'Ofrece mín + (N−1)/N × (valor − mín), el equilibrio con neutralidad al riesgo.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $v = AuctionSealedGame::values($ctx)[$pid];
        $n = count($ctx->memberIds());
        $bid = match ($this->profile) {
            'truthful' => $v,
            'overbid'  => $p['format'] === 'second' ? min((int) $p['value_max'], (int) round($v * 1.1)) : (int) round($v * 0.85),
            'random'   => $prng->int(min((int) $p['value_min'], $v), $v),
            default    => (int) floor(AuctionSealedGame::eqBid($p, $v, $n)),
        };
        return ['amount' => max(0, min((int) $p['value_max'], $bid))];
    }
}
