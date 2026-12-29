<?php
declare(strict_types=1);

namespace RamLab\Games\Commons;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class CommonsBot implements BotStrategy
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
            'nash' => 'Invierte en el recurso la cantidad del equilibrio simétrico de Nash.',
            'optimal' => 'Invierte la parte que le corresponde de la inversión que maximiza la ganancia del grupo.',
            'greedy' => 'Invierte todas sus fichas en el recurso común.',
            default => 'Empieza en el equilibrio de Nash y luego invierte el promedio entre su inversión anterior y la de los demás.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $e = (int) $p['tokens'];
        $nash = (int) round(CommonsGame::nash($p, $n));
        $v = match ($this->profile) {
            'nash' => $nash,
            'optimal' => (int) round(CommonsGame::optimum($p) / $n),
            'greedy' => $e,
            default => $this->adaptive($ctx, $pid, $nash, $n),
        };
        return ['amount' => max(0, min($e, $v))];
    }

    private function adaptive(GroupContext $ctx, int $pid, int $nash, int $n): int
    {
        $last = $ctx->lastOf($pid);
        if (!isset($last['outcome']['invest'][$pid])) {
            return $nash;
        }
        $mine = (int) $last['outcome']['invest'][$pid];
        $others = ((int) $last['outcome']['total'] - $mine) / max(1, $n - 1);
        return (int) round(($mine + $others) / 2);
    }
}
