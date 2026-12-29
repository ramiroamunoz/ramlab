<?php
declare(strict_types=1);

namespace RamLab\Games\PriceResearch;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class PriceResearchBot implements BotStrategy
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
        return $this->profile === 'random' ? 'Responde valores al azar dentro del rango, respetando el orden lógico.' : 'Responde alrededor de la mitad del rango de precios, con dispersión aleatoria.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $lo = (int) $ctx->params['price_min'];
        $hi = (int) $ctx->params['price_max'];
        $span = $hi - $lo;
        if ($this->profile === 'random') {
            $v = [];
            for ($i = 0; $i < 4; $i++) {
                $v[] = $prng->int($lo, $hi);
            }
            sort($v);
            if ($v[0] === $v[3]) {
                $v[3] = min($hi, $v[3] + 1);
                $v[0] = $v[3] === $v[0] ? max($lo, $v[0] - 1) : $v[0];
            }
        } else {
            $mid = $lo + $span * (0.35 + 0.3 * $prng->float());
            $v = [(int) round($mid * 0.45), (int) round($mid * 0.75), (int) round($mid * 1.15), (int) round($mid * 1.5)];
            $v = array_map(static fn ($x) => max($lo, min($hi, $x)), $v);
        }
        if ($type === 'wtp') {
            return ['amount' => max($lo, min($hi, (int) round(($v[1] + $v[2]) / 2)))];
        }
        if ($type === 'hyp') {
            // En la pregunta hipotética el agente típico declara alrededor de un 35 % más (Murphy et al., 2005).
            $base = ($v[1] + $v[2]) / 2;
            return ['amount' => max($lo, min($hi, (int) round($this->profile === 'random' ? $base : $base * 1.35)))];
        }
        return array_combine(PriceResearchGame::PSM, $v);
    }
}
