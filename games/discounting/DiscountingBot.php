<?php
declare(strict_types=1);

namespace RamLab\Games\Discounting;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class DiscountingBot implements BotStrategy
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
            'patient' => 'Elige esperar desde que el monto posterior es al menos 5 % mayor.',
            'impatient' => 'Elige esperar solo desde que el monto posterior es al menos 30 % mayor.',
            'random' => 'Elige al azar en cada fila.',
            default => 'Desde hoy exige 20 % más para esperar; cuando la espera empieza más adelante, le basta 5 %.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $out = [];
        foreach (array_keys(DiscountingGame::lists($ctx->params)) as $k) {
            $min = match ($this->profile) {
                'patient' => 1.05,
                'impatient' => 1.30,
                'present_biased' => $k === 'now' ? 1.20 : 1.05,
                default => null,
            };
            $out[$k] = array_map(static fn ($f) => $min === null ? ($prng->chance(0.5) ? 'L' : 'E') : ($f >= $min - 1e-9 ? 'L' : 'E'), DiscountingGame::FACTORS);
        }
        return $out;
    }
}
