<?php
declare(strict_types=1);

namespace RamLab\Games\Cascades;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class CascadesBot implements BotStrategy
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
            'signal' => 'Predice siempre la urna que indica su propia bola.',
            'majority' => 'Predice lo que eligió la mayoría anterior; si hay empate, su pista.',
            default => 'Combina su pista con lo que revelan las predicciones anteriores (regla bayesiana).',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $s = CascadesGame::signal($ctx, $pid);
        $prev = CascadesGame::before($ctx, $pid);
        $urn = match ($this->profile) {
            'signal' => strtoupper($s),
            'majority' => (static function () use ($prev, $s) {
                $a = count(array_filter($prev, static fn ($x) => $x === 'A'));
                $b = count($prev) - $a;
                return $a > $b ? 'A' : ($b > $a ? 'B' : strtoupper($s));
            })(),
            default => CascadesGame::bayes(CascadesGame::publicDiff($prev), $s),
        };
        return ['urn' => $urn];
    }
}
