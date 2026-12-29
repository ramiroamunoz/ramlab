<?php
declare(strict_types=1);

namespace RamLab\Games\Lemons;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class LemonsBot implements BotStrategy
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
            'naive' => 'Como vendedor ofrece calidad media a 70; como comprador supone que una calidad no visible es media.',
            'random' => 'Elige calidad y precio al azar; como comprador acepta al azar una oferta que no le daría pérdida esperada.',
            default => 'Como vendedor ofrece calidad media cuando el comprador puede verla (certificándola si hace falta) y calidad baja cuando no; como comprador supone que una calidad no visible es baja.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        if ($type === 'offer') {
            return match ($this->profile) {
                'naive' => ['grade' => 2, 'price' => 70, 'certify' => false],
                'random' => ['grade' => $prng->int(1, 3), 'price' => $prng->int(10, min((int) $p['pmax'], 130)), 'certify' => $prng->chance(0.5)],
                default => match ($p['info']) {
                    'full' => ['grade' => 2, 'price' => 75, 'certify' => false],
                    'certify' => ['grade' => 2, 'price' => 75, 'certify' => true],
                    default => ['grade' => 1, 'price' => 30, 'certify' => false],
                },
            };
        }
        // Comprador: elige la oferta con mayor valor esperado neto, si no es negativo.
        $belief = $this->profile === 'naive' ? 2 : 1;
        $best = 0;
        $bestNet = $this->profile === 'random' ? -INF : 0.0;
        $view = (new LemonsGame())->offers($ctx);
        foreach ($view as $s => $o) {
            if ($o['left'] < 1) {
                continue;
            }
            $g = LemonsGame::visible($p, $o) ? $o['grade'] : $belief;
            $net = LemonsGame::VALUE[$g] - $o['price'];
            if ($this->profile === 'random') {
                $net = $net >= 0 ? $prng->float() : -INF;
            }
            if ($net >= $bestNet && $net > -INF) {
                $best = $s;
                $bestNet = $net;
            }
        }
        return ['seller' => $best];
    }
}
