<?php
declare(strict_types=1);

namespace RamLab\Games\Legislative;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class LegislativeBot implements BotStrategy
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
            'fair' => 'Propone partes iguales y vota a favor si recibe al menos el 60 % de una parte igual.',
            'selfish' => 'Propone 1 a la mitad de los demás y se queda con el resto; vota a favor solo si recibe al menos una parte igual.',
            'random' => 'Propone un reparto al azar y vota a favor con probabilidad 1/2.',
            default => 'Como proponente ofrece δ·P/n a la mitad de los demás (sorteada) y se queda con el resto; vota a favor si recibe al menos δ·P/n.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $k = (int) $ctx->state['k'];
        $B = LegislativeGame::budgetAt($p, $k);
        $n = count($ctx->memberIds());
        $me = $ctx->letter($pid);
        $others = array_values(array_filter(array_map(static fn ($m) => $ctx->letter($m), $ctx->memberIds()), static fn ($l) => $l !== $me));
        $half = intdiv($n - 1, 2);
        if (str_starts_with($type, 'propose')) {
            $alloc = array_fill_keys(array_merge([$me], $others), 0);
            if ($this->profile === 'fair') {
                foreach ($alloc as $l => $_) {
                    $alloc[$l] = intdiv($B, $n);
                }
                $alloc[$me] += $B - array_sum($alloc);
            } elseif ($this->profile === 'random') {
                $rest = $B;
                foreach (array_keys($alloc) as $i => $l) {
                    $alloc[$l] = $i === $n - 1 ? $rest : $prng->int(0, $rest);
                    $rest -= $alloc[$l];
                }
            } else {
                $give = $this->profile === 'selfish' ? 1 : (int) ceil((float) $p['delta'] * $B / $n);
                foreach (array_slice($prng->shuffle($others), 0, $half) as $l) {
                    $alloc[$l] = min($give, $B);
                }
                $alloc[$me] = $B - array_sum($alloc);
            }
            return ['alloc' => $alloc];
        }
        $mine = (int) $ctx->state['proposals'][(string) $k]['alloc'][$me];
        $yes = match ($this->profile) {
            'fair' => $mine >= 0.6 * $B / $n,
            'selfish' => $mine >= $B / $n,
            'random' => $prng->chance(0.5),
            default => $k >= (int) $p['max_stages'] ? $mine > 0 : $mine >= (float) $p['delta'] * $B / $n - 1e-9,
        };
        return ['yes' => $yes];
    }
}
