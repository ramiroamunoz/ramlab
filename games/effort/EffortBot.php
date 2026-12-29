<?php
declare(strict_types=1);

namespace RamLab\Games\Effort;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class EffortBot implements BotStrategy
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
            'strong' => 'Resuelve entre 13 y 17 tablas correctas.',
            'weak' => 'Resuelve entre 4 y 7 tablas correctas.',
            default => 'Resuelve entre 8 y 12 tablas correctas.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        [$lo, $hi] = match ($this->profile) {
            'strong' => [13, 17],
            'weak' => [4, 7],
            default => [8, 12],
        };
        $n = $prng->int($lo, $hi);
        $out = [];
        for ($k = 0; $k < $n; $k++) {
            $out[] = EffortGame::zeros(EffortGame::table($ctx, $pid, $k));
        }
        return ['answers' => $out];
    }
}
