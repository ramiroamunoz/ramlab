<?php
declare(strict_types=1);

namespace RamLab\Games\Scarcity;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class ScarcityBot implements BotStrategy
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
        return $this->profile === 'neutral' ? 'Valora igual las galletas en todas las condiciones.' : 'Valora más las galletas escasas, más aún si la escasez se debe a la demanda.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $c = ScarcityGame::conditionOf($ctx, $pid);
        $d = $this->profile === 'neutral' ? 4 : ['abundant' => 3, 'scarce' => 5, 'drop_demand' => 6, 'drop_accident' => 5][$c];
        return ['desire' => $d, 'attractive' => $d, 'price' => $d * 1.5];
    }
}
