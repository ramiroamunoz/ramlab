<?php
declare(strict_types=1);

namespace RamLab\Games\Volunteer;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class VolunteerBot implements BotStrategy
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
            'always' => 'Se ofrece en todas las rondas.',
            'never'  => 'No se ofrece nunca.',
            'random' => 'Se ofrece con probabilidad 0,5.',
            default  => 'Se ofrece con la probabilidad del equilibrio simétrico: 1 − (K/U)^(1/(N−1)).',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $yes = match ($this->profile) {
            'always' => true,
            'never'  => false,
            'random' => $prng->chance(0.5),
            default  => $prng->chance(VolunteerGame::eqProb($ctx->params, count($ctx->memberIds()))),
        };
        return ['yes' => $yes];
    }
}
