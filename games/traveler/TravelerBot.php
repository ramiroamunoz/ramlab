<?php
declare(strict_types=1);

namespace RamLab\Games\Traveler;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class TravelerBot implements BotStrategy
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
            'nash' => 'Reclama siempre el mínimo (' . $params['min_claim'] . ').',
            'maximum' => 'Reclama siempre el máximo (' . $params['max_claim'] . ').',
            'random' => 'Reclama un valor al azar dentro del rango.',
            default => 'Empieza reclamando ' . self::start($params) . ' y luego reclama una unidad menos que lo que reclamó su pareja en la ronda anterior.',
        };
    }

    private static function start(array $p): int
    {
        return (int) round($p['min_claim'] + 0.83 * ($p['max_claim'] - $p['min_claim']));
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $lo = (int) $p['min_claim'];
        $hi = (int) $p['max_claim'];
        $v = match ($this->profile) {
            'nash' => $lo,
            'maximum' => $hi,
            'random' => $prng->int($lo, $hi),
            default => $this->undercut($ctx, $pid, $p),
        };
        return ['amount' => max($lo, min($hi, $v))];
    }

    private function undercut(GroupContext $ctx, int $pid, array $p): int
    {
        $last = $ctx->lastOf($pid);
        foreach ($last['outcome']['claims'] ?? [] as $who => $c) {
            if ((int) $who !== $pid) {
                return (int) $c - 1;
            }
        }
        return self::start($p);
    }
}
