<?php
declare(strict_types=1);

namespace RamLab\Games\Decoy;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class DecoyBot implements BotStrategy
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
            'stable' => 'Elige siempre A, la opción de mayor calidad.',
            'random' => 'Elige al azar entre las opciones presentes.',
            default => 'Elige la opción que domina al señuelo; sin señuelo, A o B al azar.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $out = [];
        foreach (array_keys(DecoyGame::SETS) as $set) {
            $keys = array_column(DecoyGame::options($ctx, $pid, $set), 'key');
            $cond = DecoyGame::condition($ctx, $pid, $set);
            $out[$set] = match ($this->profile) {
                'stable' => 'A',
                'random' => $keys[$prng->int(0, count($keys) - 1)],
                default => $cond === 'core' ? ($prng->chance(0.5) ? 'A' : 'B') : ($cond === 'decoy_a' ? 'A' : 'B'),
            };
        }
        return ['choices' => $out];
    }
}
