<?php
declare(strict_types=1);

namespace RamLab\Games\HawkDove;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class HawkDoveBot implements BotStrategy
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
            'hawk' => 'Elige halcón en todas las rondas.',
            'dove' => 'Elige paloma en todas las rondas.',
            'reciprocal' => 'Empieza con paloma y luego repite la última elección de su pareja.',
            default => 'Elige halcón con probabilidad V/C = ' . round($params['value'] / max(1, $params['cost']), 2) . '.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $c = match ($this->profile) {
            'hawk' => 'H',
            'dove' => 'D',
            'reciprocal' => $this->lastOther($ctx, $pid) ?? 'D',
            default => $prng->chance((float) $ctx->params['value'] / (float) $ctx->params['cost']) ? 'H' : 'D',
        };
        return ['choice' => $c];
    }

    private function lastOther(GroupContext $ctx, int $pid): ?string
    {
        $last = $ctx->lastOf($pid);
        foreach ($last['outcome']['choices'] ?? [] as $who => $c) {
            if ((int) $who !== $pid) {
                return $c;
            }
        }
        return null;
    }
}
