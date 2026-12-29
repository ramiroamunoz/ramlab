<?php
declare(strict_types=1);

namespace RamLab\Games\CollectiveRisk;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class CollectiveRiskBot implements BotStrategy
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
            'free_rider' => 'No aporta nunca.',
            'generous' => 'Aporta el máximo en cada ronda.',
            'random' => 'Elige al azar entre las tres opciones.',
            default => 'Aporta la mitad del máximo en cada ronda.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $m = (int) $ctx->params['max_give'];
        $own = CollectiveRiskGame::endow($ctx->params, $ctx->members[$pid]);
        if ($type === 'pledge') {
            // Promete su parte justa de la meta (o nada, si es aprovechador).
            $fair = (int) ceil(CollectiveRiskGame::target($ctx->params, count($ctx->memberIds())) / max(1, count($ctx->memberIds())));
            return ['amount' => $this->profile === 'free_rider' ? 0 : min($own, $fair)];
        }
        $left = $own - array_sum(CollectiveRiskGame::previous($ctx)[$pid] ?? []);
        $x = match ($this->profile) {
            'free_rider' => 0,
            'generous' => $m,
            'random' => [0, intdiv($m, 2), $m][$prng->int(0, 2)],
            default => intdiv($m, 2),
        };
        while ($x > $left) {
            $x = $x === $m ? intdiv($m, 2) : 0;
        }
        return ['amount' => $x];
    }
}
