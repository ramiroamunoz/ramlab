<?php
declare(strict_types=1);

namespace RamLab\Games\Lotteries;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class LotteriesBot implements BotStrategy
{
    /** Elecciones mayoritarias publicadas (Kahneman y Tversky, 1979) y patrón de Ellsberg. */
    private const PROSPECT = ['P1' => 'B', 'P2' => 'A', 'P3' => 'B', 'P4' => 'A', 'E1' => 'A', 'E2' => 'A', 'E3' => 'A', 'E4' => 'B'];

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
            'expected_value' => 'Elige la opción de mayor valor esperado; acepta las loterías mixtas con valor esperado no negativo; en Ellsberg elige rojo en la urna conocida, negro en la desconocida, I y III.',
            'random' => 'Elige al azar en cada elección.',
            default => 'Elige lo seguro con certeza y lo arriesgado sin ella; acepta loterías mixtas solo hasta perder 3 (aversión cercana a 2); prefiere siempre la urna o la apuesta de probabilidad conocida.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $out = [];
        foreach (LotteriesGame::items($ctx->params['task']) as $it) {
            $id = $it['id'];
            $out[$id] = match ($this->profile) {
                'random' => $prng->chance(0.5) ? 'A' : 'B',
                'expected_value' => match (true) {
                    isset($it['A']['outcomes']) => LotteriesGame::expectedValue($it['A']['outcomes']) >= LotteriesGame::expectedValue($it['B']['outcomes']) ? 'A' : 'B',
                    default => ['E1' => 'A', 'E2' => 'B', 'E3' => 'A', 'E4' => 'A'][$id],
                },
                default => $id[0] === 'L' ? ((int) substr($id, 1) <= 3 ? 'A' : 'B') : self::PROSPECT[$id],
            };
        }
        return ['choices' => $out];
    }
}
