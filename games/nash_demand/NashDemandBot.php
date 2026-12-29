<?php
declare(strict_types=1);

namespace RamLab\Games\NashDemand;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class NashDemandBot implements BotStrategy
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
            'greedy' => 'Pide el 70 % del monto.',
            'random' => 'Pide una parte al azar del monto.',
            'nash' => 'Pide su pago de desacuerdo más la mitad del excedente (solución de Nash).',
            default => 'Empieza con la solución de Nash y luego pide lo que dejó libre la demanda de su pareja en la ronda anterior.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $pie = (int) $p['pie'];
        $step = (int) $p['step'];
        $role = $ctx->members[$pid];
        $nash = NashDemandGame::nashShare($p, $role);
        $v = match ($this->profile) {
            'greedy' => 0.7 * $pie,
            'random' => $prng->int(0, intdiv($pie, $step)) * $step,
            'nash' => $nash,
            default => $this->adaptive($ctx, $pid, $role, $pie, $nash),
        };
        $v = (int) (round($v / $step) * $step);
        return ['amount' => max(0, min($pie, $v))];
    }

    private function adaptive(GroupContext $ctx, int $pid, string $role, int $pie, float $nash): float
    {
        $last = $ctx->lastOf($pid);
        $other = $role === 'first' ? 'second' : 'first';
        $lastRole = $last['role'] ?? $role;
        $otherKey = $lastRole === 'first' ? 'second' : 'first';
        return isset($last['outcome']['demands'][$otherKey]) ? $pie - (int) $last['outcome']['demands'][$otherKey] : $nash;
    }
}
