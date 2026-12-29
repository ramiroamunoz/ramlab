<?php
declare(strict_types=1);

namespace RamLab\Games\Anchoring;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class AnchoringBot implements BotStrategy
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
        return $this->profile === 'anchored' ? 'Estima un valor cercano al ancla mostrada.' : 'Estima un valor al azar entre las dos anclas.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $items = AnchoringGame::items($ctx->params);
        $anchors = AnchoringGame::anchors($ctx, $pid);
        $out = [];
        foreach ($items as $i => $it) {
            $a = $anchors[$i] === 'high' ? $it['high'] : $it['low'];
            $est = $this->profile === 'anchored'
                ? $a + ($it['high'] - $it['low']) * ($anchors[$i] === 'high' ? -0.25 : 0.25) * $prng->float()
                : $it['low'] + ($it['high'] - $it['low']) * $prng->float();
            $out[] = ['above' => $est > $a, 'estimate' => round($est, 1)];
        }
        return ['items' => $out];
    }
}
