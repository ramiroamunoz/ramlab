<?php
declare(strict_types=1);

namespace RamLab\Games\SocialInfluence;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class SocialInfluenceBot implements BotStrategy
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
        return $this->profile === 'stubborn' ? 'Repite su primera estimación.' : 'Primera estimación al azar; luego se mueve un 40 % hacia el promedio del grupo.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $t = (float) $ctx->params['truth'];
        $first = $t * exp(0.8 * (2 * $prng->float() - 1) + 0.6 * (2 * \RamLab\Engine\Prng::derive($ctx->seed, 'si:bot:' . $pid)->float() - 1));
        $last = $ctx->lastOf($pid);
        if ($last === null) {
            return ['value' => round($first, 2)];
        }
        $mine = (float) ($last['outcome']['estimates'][$pid] ?? $last['outcome']['estimates'][(string) $pid] ?? $first);
        if ($this->profile === 'stubborn') {
            return ['value' => round($mine, 2)];
        }
        $mean = (float) ($last['outcome']['stats']['mean'] ?? $mine);
        return ['value' => round($mine + 0.4 * ($mean - $mine), 2)];
    }
}
