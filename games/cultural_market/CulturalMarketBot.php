<?php
declare(strict_types=1);

namespace RamLab\Games\CulturalMarket;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class CulturalMarketBot implements BotStrategy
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
        return $this->profile === 'independent'
            ? 'Elige ideas solo según su atractivo propio, sin mirar los apoyos.'
            : 'Elige ideas según su atractivo propio y, si ve los apoyos, se inclina por las más apoyadas.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $see = $this->profile === 'herding' && !empty($ctx->params['influence']);
        $w = [];
        foreach (CulturalMarketGame::ITEMS as $c => [, , $appeal]) {
            $w[$c] = $appeal * (1 + $prng->float()) * ($see ? 1 + 2 * $ctx->state['counts'][$c] : 1);
        }
        arsort($w);
        $k = $prng->int(1, (int) $ctx->params['max_support']);
        return ['supports' => array_slice(array_keys($w), 0, $k), 'opened' => array_slice(array_keys($w), 0, $k + 1)];
    }
}
