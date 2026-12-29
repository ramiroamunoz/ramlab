<?php
declare(strict_types=1);

namespace RamLab\Games\SerialReproduction;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class SerialReproductionBot implements BotStrategy
{
    public function key(): string
    {
        return 'leveler';
    }

    public function describe(array $params): string
    {
        return 'Conserva aproximadamente las dos terceras partes de las oraciones que recibe.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        if ($type === 'read') {
            return ['read' => true];
        }
        $i = (int) array_search($pid, $ctx->memberIds(), true);
        $s = preg_split('/(?<=\.)\s+/u', SerialReproductionGame::input($ctx, $i), -1, PREG_SPLIT_NO_EMPTY);
        $keep = max(1, (int) ceil(count($s) * 2 / 3));
        return ['text' => implode(' ', array_slice($s, 0, $keep))];
    }
}
