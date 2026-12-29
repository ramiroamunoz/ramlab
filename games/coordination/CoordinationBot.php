<?php
declare(strict_types=1);

namespace RamLab\Games\Coordination;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class CoordinationBot implements BotStrategy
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
            'secure'    => 'Elige siempre 1.',
            'efficient' => 'Elige siempre 7.',
            'random'    => 'Elige un esfuerzo al azar entre 1 y 7.',
            default     => 'Elige 4 en la primera ronda y luego el mínimo de su grupo en la ronda anterior.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $last = $ctx->lastOf($pid);
        $level = match ($this->profile) {
            'secure'    => 1,
            'efficient' => 7,
            'random'    => $prng->int(1, 7),
            default     => (int) ($last['outcome']['min'] ?? 4),
        };
        return ['level' => max(1, min(7, $level))];
    }
}
