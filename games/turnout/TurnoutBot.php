<?php
declare(strict_types=1);

namespace RamLab\Games\Turnout;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class TurnoutBot implements BotStrategy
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
            'voter' => 'Vota en todas las rondas.',
            'abstainer' => 'Se abstiene siempre.',
            'random' => 'Vota con probabilidad 0,5.',
            default => 'Vota en la primera ronda; luego repite si su grupo ganó y cambia si perdió.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $v = match ($this->profile) {
            'voter' => true,
            'abstainer' => false,
            'random' => $prng->chance(0.5),
            default => $this->adaptive($ctx, $pid),
        };
        return ['vote' => $v];
    }

    private function adaptive(GroupContext $ctx, int $pid): bool
    {
        $last = $ctx->lastOf($pid);
        if (!isset($last['outcome']['votes'])) {
            return true;
        }
        $prev = (bool) ($last['outcome']['votes'][$pid] ?? $last['outcome']['votes'][(string) $pid] ?? true);
        return ($last['outcome']['winner'] ?? '') === ($last['role'] ?? '') ? $prev : !$prev;
    }
}
