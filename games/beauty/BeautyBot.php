<?php
declare(strict_types=1);

namespace RamLab\Games\Beauty;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class BeautyBot implements BotStrategy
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
            'level0' => 'Elige un número al azar en todo el rango.',
            'level2' => 'Elige p² veces la mitad del rango.',
            'nash'   => 'Elige el equilibrio: 0 si p < 1; el máximo si p > 1.',
            default  => 'Elige p veces la mitad del rango.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $U = (int) $ctx->params['upper'];
        $p = BeautyGame::pValue($ctx->params['p']);
        $x = match ($this->profile) {
            'level0' => $prng->int(0, $U),
            'level2' => (int) round($U / 2 * $p * $p),
            'nash'   => $p < 1 ? 0 : $U,
            default  => (int) round($U / 2 * $p),
        };
        return ['value' => max(0, min($U, $x))];
    }
}
