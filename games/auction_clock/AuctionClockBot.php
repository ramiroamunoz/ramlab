<?php
declare(strict_types=1);

namespace RamLab\Games\AuctionClock;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/** El agente fija al inicio el precio al que actuará: se retira (inglesa) o compra (holandesa). */
final class AuctionClockBot implements BotStrategy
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
        $en = ($params['format'] ?? 'english') === 'english';
        return match ($this->profile) {
            'eager'    => $en ? 'Permanece hasta 1,1 veces su valor.' : 'Compra cuando el precio baja a 0,95 veces su valor.',
            'cautious' => $en ? 'Se retira al 80 % de su valor.' : 'Espera hasta que el precio baje al 60 % de su valor.',
            'random'   => 'Actúa a un precio al azar entre el mínimo y su valor.',
            default    => $en ? 'Se retira cuando el precio llega a su valor (estrategia dominante).' : 'Compra al precio de equilibrio: mín + (N−1)/N × (valor − mín).',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $v = AuctionClockGame::values($ctx)[$pid];
        $min = (int) $p['value_min'];
        $n = count($ctx->memberIds());
        $en = $p['format'] === 'english';
        $limit = match ($this->profile) {
            'eager'    => $en ? $v * 1.1 : $v * 0.95,
            'cautious' => $en ? $v * 0.8 : $v * 0.6,
            'random'   => $prng->int(min($min, $v), $v),
            default    => $en ? $v : $min + ($n - 1) / $n * ($v - $min),
        };
        return ['limit' => round((float) $limit, 2)];
    }
}
