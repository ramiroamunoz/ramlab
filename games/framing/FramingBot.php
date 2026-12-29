<?php
declare(strict_types=1);

namespace RamLab\Games\Framing;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class FramingBot implements BotStrategy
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
        return $this->profile === 'framed' ? 'Elige la opción segura en ganancias y la arriesgada en pérdidas; califica mejor la descripción positiva.' : 'Responde al azar.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $f = FramingGame::frames($ctx, $pid);
        $framed = $this->profile === 'framed';
        $out = [];
        if ($ctx->params['risky']) {
            $out['risky'] = $framed ? ($f['risky'] === 'loss' ? 'risky' : 'safe') : ($prng->chance(0.5) ? 'risky' : 'safe');
        }
        if ($ctx->params['attribute']) {
            $base = $framed ? ($f['attr'] === 'positive' ? 5 : 3) : 4;
            $out['quality'] = max(1, min(7, $base + $prng->int(-1, 1)));
            $out['buy'] = max(1, min(7, $base + $prng->int(-1, 1)));
        }
        return $out;
    }
}
