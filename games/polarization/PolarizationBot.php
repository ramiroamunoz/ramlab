<?php
declare(strict_types=1);

namespace RamLab\Games\Polarization;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class PolarizationBot implements BotStrategy
{
    public function key(): string
    {
        return 'stable';
    }

    public function describe(array $params): string
    {
        return 'Responde lo mismo antes y después de la discusión y no escribe en el chat.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        if ($type === 'done') {
            return ['done' => true];
        }
        $out = [];
        foreach (PolarizationGame::ITEMS as $i => $k) {
            $out[$k] = PolarizationGame::SCALE[Prng::derive($ctx->seed, "pol:$pid:$k")->int(0, 5)];
        }
        return $out;
    }
}
