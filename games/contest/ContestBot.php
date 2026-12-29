<?php
declare(strict_types=1);

namespace RamLab\Games\Contest;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class ContestBot implements BotStrategy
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
            'aggressive' => 'Gasta el doble del equilibrio.',
            'random' => 'Gasta al azar entre 0 y el valor del premio.',
            default => 'Gasta lo que predice el equilibrio de Nash.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $n = ContestGame::nash($p);
        $b = match ($this->profile) {
            'aggressive' => (int) round(2 * $n),
            'random' => $prng->int(0, (int) $p['prize']),
            default => (int) round($n),
        };
        return ['amount' => max(0, min((int) $p['endowment'], $b))];
    }
}
