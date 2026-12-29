<?php
declare(strict_types=1);

namespace RamLab\Games\Vignettes;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class VignettesBot implements BotStrategy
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
            'rational' => 'Elige el viaje que disfrutaría más, no invierte cuando el rival es mejor, es donante sea cual sea la opción marcada y califica igual en ambos órdenes.',
            'random' => 'Responde al azar.',
            default => 'Elige el viaje caro, sigue invirtiendo si ya gastó casi todo, conserva la opción marcada y califica mejor cuando los rasgos positivos van primero.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $cond = VignettesGame::conditionOf($ctx, $pid);
        $biased = $this->profile === 'biased';
        $random = $this->profile === 'random';
        switch ($ctx->params['scenario']) {
            case 'sunk_cost':
                return [
                    'trip' => $random ? ($prng->chance(0.5) ? 'expensive' : 'cheap') : ($biased ? 'expensive' : 'cheap'),
                    'invest' => $random ? ($prng->chance(0.5) ? 'yes' : 'no') : ($biased && $cond === 'sunk' ? 'yes' : 'no'),
                ];
            case 'default':
                $donor = $random ? $prng->chance(0.5) : ($biased ? $cond !== 'opt_in' : true);
                return ['donor' => $donor ? 'yes' : 'no'];
            default:
                $base = $random ? 4 : ($biased ? ($cond === 'pos_first' ? 5 : 3) : 4);
                $out = [];
                foreach (['impression', 'generous', 'sociable', 'happy'] as $k) {
                    $out[$k] = $random ? $prng->int(1, 7) : max(1, min(7, $base + $prng->int(-1, 1)));
                }
                return $out;
        }
    }
}
