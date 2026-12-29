<?php
declare(strict_types=1);

namespace RamLab\Games\Oligopoly;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class OligopolyBot implements BotStrategy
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
            'nash' => 'Elige siempre la decisión de equilibrio que le corresponde.',
            'collusive' => 'Elige su parte del resultado que maximiza la ganancia conjunta del mercado.',
            'imitator' => 'Copia la decisión de la empresa que más ganó en la ronda anterior; en la primera ronda elige el equilibrio.',
            default => 'Elige la mejor respuesta a lo que hicieron las demás empresas en la ronda anterior (o a lo que eligió la líder, si es seguidora).',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $n = count($ctx->memberIds());
        $role = $ctx->members[$pid];
        $nash = OligopolyGame::nashChoice($p, $role, $n);
        $v = match ($this->profile) {
            'nash' => $nash,
            'collusive' => OligopolyGame::collusiveChoice($p, $n),
            'imitator' => $this->imitate($ctx, $pid, $nash),
            default => $this->bestReply($ctx, $pid, $nash, $n),
        };
        $max = $p['mode'] === 'differentiated' ? (float) $p['pmax'] : (float) $p['qmax'];
        return ['value' => round(max(0.0, min($max, $v)), 1)];
    }

    /** Mejor respuesta a la decisión observada de las demás. */
    public static function reply(array $p, float $othersSum, int $n): float
    {
        if ($p['mode'] === 'differentiated') {
            $avg = $n > 1 ? $othersSum / ($n - 1) : 0.0;
            return ((float) $p['alpha'] + (float) $p['gamma'] * $avg + (float) $p['beta'] * (float) $p['cost']) / (2 * (float) $p['beta']);
        }
        return max(0.0, ((float) $p['a'] - (float) $p['cost'] - (float) $p['b'] * $othersSum) / (2 * (float) $p['b']));
    }

    private function bestReply(GroupContext $ctx, int $pid, float $nash, int $n): float
    {
        $p = $ctx->params;
        if ($p['mode'] === 'stackelberg') {
            if ($ctx->members[$pid] === 'leader') {
                return $nash;
            }
            // Seguidora: observa a la líder y supone que las otras seguidoras responden igual.
            $qL = (float) ($ctx->decision((int) $ctx->memberWithRole('leader'), 'quantity')['value'] ?? OligopolyGame::leaderQ($p));
            return OligopolyGame::followerQ($p, $qL, $n - 1);
        }
        $last = $ctx->lastOf($pid);
        if (!isset($last['outcome']['choices'])) {
            return $nash;
        }
        $ch = $last['outcome']['choices'];
        $others = array_sum($ch) - (float) ($ch[$pid] ?? 0);
        return self::reply($p, $others, count($ch));
    }

    private function imitate(GroupContext $ctx, int $pid, float $nash): float
    {
        $last = $ctx->lastOf($pid);
        if (!isset($last['outcome']['choices'])) {
            return $nash;
        }
        $profit = OligopolyGame::market($ctx->params, $last['outcome']['choices'])['profit'];
        arsort($profit);
        return (float) $last['outcome']['choices'][array_key_first($profit)];
    }
}
