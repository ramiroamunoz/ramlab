<?php
declare(strict_types=1);

namespace RamLab\Games\Intergroup;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class IntergroupBot implements BotStrategy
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
            'cooperator' => 'Aporta siempre.',
            'defector' => 'No aporta nunca.',
            'random' => 'Aporta con probabilidad 0,5.',
            default => 'Aporta en la primera ronda y después solo si la mayoría de su equipo aportó en la ronda anterior.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $c = match ($this->profile) {
            'cooperator' => true,
            'defector' => false,
            'random' => $prng->chance(0.5),
            default => $this->majority($ctx, $pid),
        };
        return ['contribute' => $c];
    }

    private function majority(GroupContext $ctx, int $pid): bool
    {
        $last = $ctx->lastOf($pid);
        if (!isset($last['outcome']['count'])) {
            return true;
        }
        $team = $last['role'] ?? 'team_a';
        return $last['outcome']['count'][$team] * 2 > (int) $ctx->params['team_size'];
    }
}
