<?php
declare(strict_types=1);

namespace RamLab\Games\Hotelling;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class HotellingBot implements BotStrategy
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
            'center' => 'Se ubica siempre en 50.',
            'spread' => 'Se ubica en el punto medio del tramo que le correspondería si las empresas se repartieran el mercado en partes iguales.',
            'random' => 'Elige una ubicación al azar entre 0 y 100.',
            default => 'Empieza en el centro y luego elige la mejor ubicación frente a las de la ronda anterior.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $n = count($ctx->memberIds());
        $x = match ($this->profile) {
            'center' => 50,
            'random' => $prng->int(0, 100),
            'spread' => (int) round((2 * (ord($ctx->letter($pid)) - 65) % (2 * $n) + 1) * 50 / $n),
            default => $this->reply($ctx, $pid),
        };
        return ['x' => max(0, min(100, $x))];
    }

    private function reply(GroupContext $ctx, int $pid): int
    {
        $last = $ctx->lastOf($pid);
        if (!isset($last['outcome']['loc'])) {
            return 50;
        }
        $others = $last['outcome']['loc'];
        unset($others[$pid]);
        return $others ? HotellingGame::bestReply(array_values($others)) : 50;
    }
}
