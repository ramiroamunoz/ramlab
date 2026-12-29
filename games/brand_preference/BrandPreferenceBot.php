<?php
declare(strict_types=1);

namespace RamLab\Games\BrandPreference;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class BrandPreferenceBot implements BotStrategy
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
        return $this->profile === 'loyal' ? 'Califica a ciegas al azar y, con marca, suma 2 puntos a la primera marca.' : 'Califica al azar en ambas condiciones.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $k = count(BrandPreferenceGame::brands($ctx->params));
        $max = (int) $ctx->params['scale'];
        $r = [];
        for ($i = 0; $i < $k; $i++) {
            $r[] = $prng->int(1, $max);
        }
        if ($this->profile === 'loyal' && $type === 'branded') {
            $r[0] = min($max, $r[0] + 2);
        }
        return ['ratings' => $r, 'choice' => array_search(max($r), $r, true) + 1];
    }
}
