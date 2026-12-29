<?php
declare(strict_types=1);

namespace RamLab\Games\ChoiceOverload;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class ChoiceOverloadBot implements BotStrategy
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
        return $this->profile === 'indifferent'
            ? 'Responde lo mismo con 6 que con 30 opciones (sin efecto de sobrecarga).'
            : 'Con 30 opciones valora la elección con más dificultad y menos satisfacción, y prefiere el dinero; con 6 opciones, lo contrario.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $opts = ChoiceOverloadGame::optionsFor($ctx, $pid);
        if ($type === 'choose') {
            return ['choice' => $opts[$prng->int(0, count($opts) - 1)]];
        }
        $big = $this->profile === 'overloaded' && count($opts) > 6;
        if ($type === 'process') {
            return $big ? ['enjoyment' => 6, 'difficulty' => 5, 'frustration' => 4] : ['enjoyment' => 5, 'difficulty' => 3, 'frustration' => 2];
        }
        return $big ? ['satisfaction' => 4, 'regret' => 5, 'take' => 'cash'] : ['satisfaction' => 6, 'regret' => 2, 'take' => $this->profile === 'indifferent' ? 'cash' : 'product'];
    }
}
