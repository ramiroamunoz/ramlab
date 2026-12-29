<?php
declare(strict_types=1);

namespace RamLab\Games\Fishery;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class FisheryBot implements BotStrategy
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
            'greedy' => 'Extrae siempre el máximo permitido.',
            'random' => 'Extrae una cantidad al azar entre cero y el máximo.',
            'conditional' => 'Empieza con su parte de la extracción sostenible y luego extrae el promedio que extrajeron los demás en la ronda anterior.',
            default => 'Busca el máximo rendimiento sostenible: si el stock supera la mitad de la capacidad, extrae su parte de lo que excede y de la regeneración; si no, su parte de lo que el stock repone.',
        };
    }

    /** Extracción del grupo que lleva el stock hacia la mitad de la capacidad sin agotarlo. */
    public static function target(array $p, float $s): float
    {
        $half = (float) $p['capacity'] / 2;
        return $s > $half ? $s - $half : FisheryGame::sustainable($p, $s);
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $max = (int) $p['max_harvest'];
        $share = (int) round(self::target($p, FisheryGame::stock($ctx)) / $n);
        $v = match ($this->profile) {
            'greedy' => $max,
            'random' => $prng->int(0, $max),
            'conditional' => $this->conditional($ctx, $pid, $share, $n),
            default => $share,
        };
        return ['amount' => max(0, min($max, $v))];
    }

    private function conditional(GroupContext $ctx, int $pid, int $share, int $n): int
    {
        $last = $ctx->lastOf($pid);
        if (!isset($last['outcome']['requests'])) {
            return $share;
        }
        $req = $last['outcome']['requests'];
        $mine = (int) ($req[$pid] ?? $req[(string) $pid] ?? 0);
        return (int) round((array_sum($req) - $mine) / max(1, $n - 1));
    }
}
