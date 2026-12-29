<?php
declare(strict_types=1);

namespace RamLab\Games\Wason;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class WasonBot implements BotStrategy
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
            'falsifier' => 'Prueba series que su hipótesis predice que no cumplen la regla, anuncia la regla correcta y da vuelta E y 7.',
            'random' => 'Prueba series al azar, anuncia una regla al azar y elige tarjetas al azar.',
            default => 'Prueba tres series que aumentan de 2 en 2, anuncia «números que aumentan de 2 en 2» y da vuelta E y 4.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        if ($type === 'select') {
            return ['cards' => match ($this->profile) {
                'falsifier' => ['E', '7'],
                'random' => array_values(array_filter(WasonGame::CARDS, static fn () => $prng->chance(0.5))) ?: ['E'],
                default => ['E', '4'],
            }];
        }
        $done = count($ctx->state['tests']);
        $limit = min(3, (int) $ctx->params['max_tests']);
        if ($done >= $limit) {
            return ['rule' => match ($this->profile) {
                'falsifier' => 'ascending',
                'random' => array_keys(WasonGame::RULES)[$prng->int(0, count(WasonGame::RULES) - 1)],
                default => 'plus2',
            }];
        }
        return ['triple' => match ($this->profile) {
            'falsifier' => [[1, 2, 3], [5, 10, 40], [6, 4, 2]][$done],
            'random' => [$prng->int(1, 20), $prng->int(1, 20), $prng->int(1, 20)],
            default => [[8, 10, 12], [1, 3, 5], [20, 22, 24]][$done],
        }];
    }
}
