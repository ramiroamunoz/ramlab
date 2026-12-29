<?php
declare(strict_types=1);

namespace RamLab\Games\Risk;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class RiskBot implements BotStrategy
{
    private const SAFE = ['neutral' => 4, 'averse' => 6, 'loving' => 2];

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
            'averse' => 'Elige la opción segura en las seis primeras filas.',
            'loving' => 'Elige la opción segura solo en las dos primeras filas.',
            'random' => 'Elige al azar en cada fila, con la semilla del experimento.',
            default  => 'Elige la opción segura en las cuatro primeras filas y la arriesgada desde la quinta (neutral al riesgo).',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        if ($this->profile === 'random') {
            return ['choices' => array_map(static fn () => $prng->chance(0.5) ? 'A' : 'B', range(1, 10))];
        }
        $k = self::SAFE[$this->profile] ?? 4;
        return ['choices' => array_merge(array_fill(0, $k, 'A'), array_fill(0, 10 - $k, 'B'))];
    }
}
