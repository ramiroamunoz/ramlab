<?php
declare(strict_types=1);

namespace RamLab\Games\ThirdParty;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class ThirdPartyBot implements BotStrategy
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
            'selfish' => 'No transfiere nada y nunca castiga.',
            'fair' => 'Transfiere la mitad de la dotación y castiga 3 puntos por cada escalón que falta para la mitad.',
            'random' => 'Transfiere y castiga al azar dentro de lo permitido.',
            default => 'Como dictador transfiere el 40 % de la mitad de su dotación; como tercero asigna 2 puntos por cada escalón que falta para la mitad.',
        };
    }

    private function pointsFor(array $p, int $t, Prng $prng): int
    {
        $levels = ThirdPartyGame::levels($p);
        $missing = intdiv(max($levels) - $t, (int) $p['step']);
        $v = match ($this->profile) {
            'selfish' => 0,
            'fair' => 3 * $missing,
            'random' => $prng->int(0, (int) $p['third_endowment']),
            default => 2 * $missing,
        };
        return min((int) $p['third_endowment'], $v);
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $levels = ThirdPartyGame::levels($p);
        if ($type === 'transfer') {
            $t = match ($this->profile) {
                'selfish' => 0,
                'fair' => max($levels),
                'random' => $levels[$prng->int(0, count($levels) - 1)],
                default => $levels[(int) round(0.4 * (count($levels) - 1))],
            };
            return ['amount' => $t];
        }
        if ($type === 'plan') {
            $plan = [];
            foreach ($levels as $t) {
                $plan[(string) $t] = $this->pointsFor($p, $t, $prng);
            }
            return ['plan' => $plan];
        }
        $t = (int) $ctx->decision($ctx->memberWithRole('dictator'), 'transfer')['amount'];
        return ['points' => $this->pointsFor($p, $t, $prng)];
    }
}
