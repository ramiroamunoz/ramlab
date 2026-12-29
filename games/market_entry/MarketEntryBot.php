<?php
declare(strict_types=1);

namespace RamLab\Games\MarketEntry;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class MarketEntryBot implements BotStrategy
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
            'cutoff' => 'Entra si la capacidad supera la mitad del grupo.',
            'always' => 'Entra en todas las rondas.',
            'random' => 'Entra con probabilidad 0,5.',
            default  => 'Entra con probabilidad (c − 1)/(N − 1), la del equilibrio simétrico en estrategias mixtas.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $n = count($ctx->memberIds());
        $c = MarketEntryGame::capacity($ctx);
        $yes = match ($this->profile) {
            'cutoff' => $c > $n / 2,
            'always' => true,
            'random' => $prng->chance(0.5),
            default  => $prng->chance(MarketEntryGame::eqProb($c, $n)),
        };
        return ['yes' => $yes];
    }
}
