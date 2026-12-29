<?php
declare(strict_types=1);

namespace RamLab\Games\Endowment;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class EndowmentBot implements BotStrategy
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
            'neutral' => 'Valora el objeto en el 40 % del precio más alto de la lista, sea cual sea su papel.',
            'random' => 'Elige al azar en cada fila.',
            default => 'Valora el objeto en el 75 % del precio más alto si lo posee, en el 33 % si es elector y en el 30 % si es comprador (proporciones del experimento 6 de Kahneman et al., 1990).',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $role = EndowmentGame::roleOf($ctx, $pid);
        $share = match ($this->profile) {
            'neutral' => 0.40,
            'random' => null,
            default => ['seller' => 0.75, 'chooser' => 0.33, 'buyer' => 0.30][$role],
        };
        $value = $share === null ? null : $share * (float) $p['pmax'];
        return ['choices' => array_map(static fn ($x) => $value === null ? ($prng->chance(0.5) ? 'O' : 'M') : ($x > $value ? 'M' : 'O'), EndowmentGame::prices($p))];
    }
}
