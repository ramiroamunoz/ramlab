<?php
declare(strict_types=1);

namespace RamLab\Games\PublicGoods;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class PublicGoodsBot implements BotStrategy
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
            'free_rider' => 'No aporta nada y nunca castiga.',
            'full'       => 'Aporta toda su dotación y nunca castiga.',
            'random'     => 'Aporta un monto al azar y asigna al azar 0, 1 o 2 puntos de castigo.',
            default      => 'Aporta la mitad en la primera ronda y luego el promedio que aportaron los demás en su grupo anterior; si hay líder y no lo es, iguala el aporte de la líder. Castiga con 1 punto por cada 25 % de la dotación que otro aportó por debajo del promedio del grupo.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $E = (int) $ctx->params['endowment'];
        if ($type === 'contribute') {
            $c = match ($this->profile) {
                'free_rider' => 0,
                'full'       => $E,
                'random'     => $prng->int(0, $E),
                default      => $this->leaderAmount($ctx, $pid) ?? $this->othersAverage($ctx, $pid) ?? intdiv($E, 2),
            };
            return ['amount' => max(0, min($E, $c))];
        }
        // Castigo: se decide con los aportes revelados de la etapa 1.
        $points = [];
        $contrib = [];
        foreach ($ctx->memberIds() as $m) {
            $contrib[$m] = (int) $ctx->decision($m, 'contribute')['amount'];
        }
        $avg = array_sum($contrib) / count($contrib);
        foreach ($ctx->memberIds() as $m) {
            if ($m === $pid) {
                continue;
            }
            $pts = match ($this->profile) {
                'random'      => $prng->int(0, 2),
                'conditional' => (int) floor(max(0, $avg - $contrib[$m]) / max(1, $E / 4)),
                default       => 0,
            };
            $points[$ctx->letter($m)] = min((int) $ctx->params['punish_max'], $pts);
        }
        return ['points' => $points];
    }

    /** Con liderazgo, el seguidor condicional iguala el aporte que acaba de hacer la persona líder. */
    private function leaderAmount(GroupContext $ctx, int $pid): ?int
    {
        if (empty($ctx->params['leader']) || ($ctx->members[$pid] ?? '') === 'leader') {
            return null;
        }
        $d = $ctx->decision($ctx->memberWithRole('leader'), 'contribute');
        return $d === null ? null : (int) $d['amount'];
    }

    /** Promedio aportado por los demás en el grupo anterior del agente. */
    private function othersAverage(GroupContext $ctx, int $pid): ?int
    {
        $last = $ctx->lastOf($pid);
        if (!$last || empty($last['outcome']['members'])) {
            return null;
        }
        $members = $last['outcome']['members'];
        $ids = array_keys($last['members']);
        $myLetter = chr(65 + (int) array_search($pid, $ids, true));
        $others = array_filter($members, static fn ($m, $l) => $l !== $myLetter, ARRAY_FILTER_USE_BOTH);
        if (!$others) {
            return null;
        }
        return (int) round(array_sum(array_column($others, 'contribution')) / count($others));
    }
}
