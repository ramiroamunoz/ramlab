<?php
declare(strict_types=1);

namespace RamLab\Games\PostedOffer;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class PostedOfferBot implements BotStrategy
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
            'markup' => 'Publica el punto medio del equilibrio competitivo más 15 y ofrece las unidades que le dejan ganancia a ese precio.',
            'undercut' => 'Empieza en el equilibrio competitivo; luego publica una unidad menos que el precio más bajo de sus competidores, sin bajar de su primer costo.',
            'random' => 'Publica un precio al azar entre su primer costo y el valor más alto de los compradores, con todas sus unidades.',
            default => 'Publica el punto medio del precio de equilibrio competitivo y ofrece las unidades que le dejan ganancia a ese precio.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $ids = $ctx->memberIds();
        $n = count($ids);
        $costs = PostedOfferGame::costs($p, (int) array_search($pid, $ids, true));
        $ce = PostedOfferGame::equilibrium($p, $n);
        $mid = (int) round(($ce['low'] + $ce['high']) / 2);
        $price = match ($this->profile) {
            'markup' => $mid + 15,
            'random' => $prng->int($costs[0], max($costs[0], (int) $p['vmax'])),
            'undercut' => $this->undercut($ctx, $pid, $mid, $costs[0]),
            default => $mid,
        };
        $price = max(0, min((int) $p['pmax'], $price));
        $qty = $this->profile === 'random' ? count($costs) : count(array_filter($costs, static fn ($c) => $c <= $price));
        return ['price' => $price, 'qty' => $qty];
    }

    private function undercut(GroupContext $ctx, int $pid, int $mid, int $floor): int
    {
        $last = $ctx->lastOf($pid);
        if (!isset($last['outcome']['posted'])) {
            return $mid;
        }
        $others = array_diff_key($last['outcome']['posted'], [$pid => 1]);
        if (!$others) {
            return $mid;
        }
        return max($floor, min(array_column($others, 'price')) - 1);
    }
}
