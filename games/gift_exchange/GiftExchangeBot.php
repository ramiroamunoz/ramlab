<?php
declare(strict_types=1);

namespace RamLab\Games\GiftExchange;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class GiftExchangeBot implements BotStrategy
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
            'selfish' => 'Empresa: ofrece el salario mínimo. Trabajador: elige el esfuerzo mínimo.',
            'generous' => 'Empresa: ofrece 90. Trabajador: elige un esfuerzo alto (0,8).',
            'random' => 'Elige salario y esfuerzo al azar.',
            default => 'Empresa: ofrece 60. Trabajador: su esfuerzo crece con el salario recibido.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $lo = (int) $p['w_min'];
        $hi = (int) $p['v'];
        if ($type === 'offer') {
            $w = match ($this->profile) { 'selfish' => $lo, 'generous' => 90, 'random' => $prng->int($lo, $hi), default => 60 };
            return ['wage' => max($lo, min($hi, $w)), 'desired' => $this->profile === 'selfish' ? 0.1 : 0.8];
        }
        $w = (int) $ctx->decision($ctx->memberWithRole('employer'), 'offer')['wage'];
        $e = match ($this->profile) {
            'selfish' => 0.1,
            'generous' => 0.8,
            'random' => $prng->int(1, 10) / 10,
            default => 0.1 + 0.9 * max(0, min(1, ($w - $lo) / max(1, $hi - $lo))) ,
        };
        return ['effort' => round(max(0.1, min(1.0, round($e, 1))), 1)];
    }
}
