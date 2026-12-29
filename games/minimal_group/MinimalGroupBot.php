<?php
declare(strict_types=1);

namespace RamLab\Games\MinimalGroup;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class MinimalGroupBot implements BotStrategy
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
            'favor' => 'En los repartos entre grupos da el 70 % a su grupo; dentro de un mismo grupo reparte por mitades.',
            'random' => 'Elige estilos y repartos al azar.',
            default => 'Reparte siempre por mitades.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        if ($type === 'prefs') {
            $out = [];
            for ($i = 0; $i < (int) $p['pairs']; $i++) {
                $out[] = $prng->chance(0.5) ? 'g' : 'o';
            }
            return ['prefs' => $out];
        }
        $pot = (int) $p['pot'];
        $shares = [];
        foreach (MinimalGroupGame::tasks($ctx, $pid, MinimalGroupGame::groups($ctx)) as [$t]) {
            $shares[] = match ($this->profile) {
                'favor' => $t === 'in_out' ? (int) round($pot * 0.7) : ($t === 'out_in' ? (int) round($pot * 0.3) : intdiv($pot, 2)),
                'random' => $prng->int(0, $pot),
                default => intdiv($pot, 2),
            };
        }
        return ['shares' => $shares];
    }
}
