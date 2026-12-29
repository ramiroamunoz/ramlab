<?php
declare(strict_types=1);

namespace RamLab\Games\Newsvendor;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class NewsvendorBot implements BotStrategy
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
            'optimal' => 'Pide la cantidad que maximiza el beneficio esperado.',
            'chaser' => 'Pide la demanda de la ronda anterior.',
            default => 'Pide a mitad de camino entre el óptimo y la demanda media.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $opt = NewsvendorGame::optimal($p, NewsvendorGame::margin($ctx, $pid));
        $mean = (int) round(((int) $p['demand_max'] + 1) / 2);
        $q = match ($this->profile) {
            'optimal' => $opt,
            'chaser' => (int) ($ctx->lastOf($pid)['outcome']['demand'] ?? $mean),
            default => (int) round(($opt + $mean) / 2),
        };
        return ['qty' => $q];
    }
}
