<?php
declare(strict_types=1);

namespace RamLab\Games\Reputation;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class ReputationBot implements BotStrategy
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
            'cooperator' => 'Ayuda en todas las rondas.',
            'defector' => 'No ayuda nunca.',
            'random' => 'Ayuda con probabilidad 0,5.',
            default => 'Ayuda si el receptor tiene puntaje de imagen igual o mayor que 0.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $to = ReputationGame::recipients($ctx)[$pid];
        $yes = match ($this->profile) {
            'cooperator' => true,
            'defector' => false,
            'random' => $prng->chance(0.5),
            default => $ctx->params['info'] === 'none' || ReputationGame::score(ReputationGame::past($ctx, $to)) >= 0,
        };
        return ['yes' => $yes];
    }
}
