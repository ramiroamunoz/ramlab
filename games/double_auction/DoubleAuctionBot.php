<?php
declare(strict_types=1);

namespace RamLab\Games\DoubleAuction;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Agentes para la doble subasta. El perfil «zic» reproduce a los operadores de inteligencia
 * cero con restricción presupuestaria de Gode y Sunder (1993): precios al azar sin pérdida.
 * Los otros perfiles exigen un margen mínimo antes de aceptar.
 */
final class DoubleAuctionBot implements BotStrategy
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
            'markup' => 'Acepta solo con un 10 % de margen como mínimo y propone precios dentro de ese límite.',
            'tough'  => 'Exige un 25 % de margen y propone precios exigentes.',
            default  => 'Propone precios al azar sin pérdida y acepta cualquier oferta rentable (Gode y Sunder, 1993).',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $role = $ctx->members[$pid];
        $unit = DoubleAuctionGame::nextUnit($ctx, $pid);
        if ($unit === null) {
            return ['op' => 'pass'];
        }
        $m = match ($this->profile) { 'markup' => 0.10, 'tough' => 0.25, default => 0.0 };
        $cap = DoubleAuctionGame::cap($ctx->params);
        $bid = $ctx->state['bid'];
        $ask = $ctx->state['ask'];
        if ($role === 'buyer') {
            $limit = (int) floor($unit * (1 - $m));
            if ($ask !== null && $ask['price'] <= $limit) {
                return ['op' => 'accept'];
            }
            $low = $bid === null ? 1 : (int) $bid['price'] + 1;
            if ($low > $limit) {
                return ['op' => 'pass'];
            }
            $hi = $ask === null ? $limit : min($limit, (int) $ask['price'] - 1);
            return $low > $hi ? ['op' => 'pass'] : ['op' => 'bid', 'price' => $prng->int($low, $hi)];
        }
        $limit = (int) ceil($unit * (1 + $m));
        if ($bid !== null && $bid['price'] >= $limit) {
            return ['op' => 'accept'];
        }
        $high = $ask === null ? $cap : (int) $ask['price'] - 1;
        if ($high < $limit) {
            return ['op' => 'pass'];
        }
        $lo = $bid === null ? $limit : max($limit, (int) $bid['price'] + 1);
        $high = $ask === null ? min($cap, max($lo, (int) round($limit * 1.6))) : $high;
        return $lo > $high ? ['op' => 'pass'] : ['op' => 'ask', 'price' => $prng->int($lo, $high)];
    }
}
