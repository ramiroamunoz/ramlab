<?php
declare(strict_types=1);

namespace RamLab\Games\Prisoners;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class PrisonersBot implements BotStrategy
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
            'cooperator' => 'Coopera en todas las rondas.',
            'defector'   => 'No coopera en ninguna ronda.',
            'tf2t'       => 'Coopera salvo que su compañero no haya cooperado en las dos rondas anteriores: perdona un error aislado.',
            'grim'       => 'Coopera hasta que alguno de sus compañeros deja de cooperar; desde entonces nunca coopera.',
            'random'     => 'Coopera con probabilidad 0,5.',
            default      => 'Coopera en la primera ronda y luego repite lo que hizo su compañero de la ronda anterior.',
        };
    }

    /** Acción del compañero en cada ronda anterior del agente. @return string[] */
    private static function partnerActions(GroupContext $ctx, int $pid): array
    {
        $out = [];
        foreach ($ctx->history[$pid] ?? [] as $h) {
            foreach ($h['outcome']['actions'] ?? [] as $k => $a) {
                if ((int) $k !== $pid) {
                    $out[] = $a;
                }
            }
        }
        return $out;
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $past = self::partnerActions($ctx, $pid);
        $a = match ($this->profile) {
            'cooperator' => 'C',
            'defector'   => 'D',
            'grim'       => in_array('D', $past, true) ? 'D' : 'C',
            'tf2t'       => count($past) >= 2 && $past[count($past) - 1] === 'D' && $past[count($past) - 2] === 'D' ? 'D' : 'C',
            'random'     => $prng->chance(0.5) ? 'C' : 'D',
            default      => $past === [] ? 'C' : $past[count($past) - 1],
        };
        return ['action' => $a];
    }
}
