<?php
declare(strict_types=1);

namespace RamLab\Games\Delegation;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class DelegationBot implements BotStrategy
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
            'fair' => 'A y B eligen el reparto justo; C castiga con 7 puntos a quien elige un reparto injusto.',
            'selfish' => 'A y B eligen el reparto injusto; C no castiga.',
            default => 'A delega; B elige el reparto injusto; C castiga con 4 puntos a quien eligió un reparto injusto.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $role = $ctx->members[$pid];
        if ($type === 'choose') {
            return ['choice' => match ($this->profile) {
                'fair' => 'fair',
                'selfish' => 'unfair',
                default => $role === 'A' ? 'delegate' : 'unfair',
            }];
        }
        $x = ['fair' => 7, 'selfish' => 0][$this->profile] ?? 4;
        $zero = ['A' => 0, 'B' => 0, 'C' => 0];
        return ['plan' => ['a_fair' => $zero, 'a_unfair' => ['A' => $x, 'B' => 0, 'C' => 0], 'b_fair' => $zero, 'b_unfair' => ['A' => 0, 'B' => $x, 'C' => 0]]];
    }
}
