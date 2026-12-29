<?php
declare(strict_types=1);

namespace RamLab\Games\Centipede;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class CentipedeBot implements BotStrategy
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
            'rational'    => 'Toma en su primer turno.',
            'cooperative' => 'Pasa en todos sus turnos.',
            'random'      => 'En cada uno de sus turnos toma con probabilidad 1/3.',
            default       => 'Pasa en todos sus turnos excepto el último que le corresponde, donde toma.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $own = CentipedeGame::ownNodes($ctx->params, $ctx->members[$pid]);
        if ($type === 'plan') {
            $k = match ($this->profile) {
                'rational'    => $own[0],
                'cooperative' => 0,
                'random'      => $this->randomPlan($own, $prng),
                default       => $own[count($own) - 1],
            };
            return ['take_at' => $k];
        }
        $node = (int) $ctx->state['node'];
        $take = match ($this->profile) {
            'rational'    => true,
            'cooperative' => false,
            'random'      => $prng->chance(1 / 3),
            default       => $node === $own[count($own) - 1],
        };
        return ['take' => $take];
    }

    private function randomPlan(array $own, Prng $prng): int
    {
        foreach ($own as $k) {
            if ($prng->chance(1 / 3)) {
                return $k;
            }
        }
        return 0;
    }
}
