<?php
declare(strict_types=1);

namespace RamLab\Games\Consumer;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class ConsumerBot implements BotStrategy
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
            'rational' => 'Responde igual en las condiciones económicamente equivalentes.',
            'random' => 'Responde al azar dentro de rangos razonables.',
            default => 'Responde en la dirección encontrada por los estudios originales.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $c = ConsumerGame::conditionOf($ctx, $pid);
        $b = $this->profile === 'biased';
        if ($this->profile === 'random') {
            $out = [];
            foreach (ConsumerGame::fields($ctx->params['scenario'], $c) as $k => $kind) {
                $out[$k] = match ($kind) {
                    'money' => (float) $prng->int(10, 400),
                    'l7' => $prng->int(1, 7),
                    'pct' => $prng->int(0, 20) * 5,
                    default => $prng->chance(0.5) ? 'yes' : 'no',
                };
            }
            return $out;
        }
        $j = $prng->int(-1, 1);
        return match ($ctx->params['scenario']) {
            'beer' => ['wtp' => (float) (($b && $c === 'hotel' ? 30 : 18) + $j)],
            'discount_frame' => ['attract_low' => $b ? ($c === 'pct_low' ? 6 : 4) : 5, 'attract_high' => $b ? ($c === 'abs_low' ? 4 : 6) : 5],
            'psych_pricing' => ['expensive' => $b && $c === 'p299' ? 3 : 4, 'buy' => $b && $c === 'p299' ? 5 : 4],
            'bundle' => array_intersect_key(['wtp_a' => (float) ($b && $c === 'joint' ? 250 : 300), 'wtp_b' => (float) ($b && $c === 'sep_b' ? 200 : 350)], ConsumerGame::fields('bundle', $c)),
            'portfolio' => ['alloc_a' => $b ? 50 : ['stock_bond' => 50, 'stock_bal' => 0, 'bond_bal' => 0][$c]],
            default => ['buy_ticket' => $b && str_starts_with($c, 'ticket') ? 'no' : 'yes', 'travel' => $b && str_ends_with($c, 'high') ? 'no' : 'yes'],
        };
    }
}
