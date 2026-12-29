<?php
declare(strict_types=1);

namespace RamLab\Games\Bertrand;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class BertrandBot implements BotStrategy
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
            'collusive' => 'Fija el precio máximo en todas las rondas.',
            'undercut'  => 'Fija un paso menos que el precio ganador de la ronda anterior; en la primera ronda, el máximo.',
            'random'    => 'Fija un precio al azar entre el mínimo y el máximo.',
            default     => 'Fija el menor precio permitido que no da pérdida (equilibrio de Nash).',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $nash = BertrandGame::nash($p);
        $last = $ctx->lastOf($pid)['outcome']['market_price'] ?? null;
        $x = match ($this->profile) {
            'collusive' => (int) $p['p_max'],
            'undercut'  => $last === null ? (int) $p['p_max'] : max($nash, (int) $last - 1),
            'random'    => $prng->int((int) $p['p_min'], (int) $p['p_max']),
            default     => $nash,
        };
        return ['price' => max((int) $p['p_min'], min((int) $p['p_max'], $x))];
    }
}
