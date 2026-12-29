<?php
declare(strict_types=1);

namespace RamLab\Games\Compromise;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class CompromiseBot implements BotStrategy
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
            'stable' => 'Elige Y cuando está disponible; si no, la opción más barata.',
            'random' => 'Elige al azar entre las opciones presentes.',
            default => 'Con tres opciones elige la intermedia; con dos, al azar.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $out = [];
        foreach (array_keys(CompromiseGame::SETS) as $set) {
            $keys = array_column(CompromiseGame::options($ctx, $pid, $set), 'key');
            sort($keys);
            $out[$set] = match ($this->profile) {
                'stable' => in_array('Y', $keys, true) ? 'Y' : 'X',
                'random' => $keys[$prng->int(0, count($keys) - 1)],
                default => count($keys) === 3 ? 'Y' : $keys[$prng->int(0, 1)],
            };
        }
        return ['choices' => $out];
    }
}
