<?php
declare(strict_types=1);

namespace RamLab\Games\Salary;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class SalaryBot implements BotStrategy
{
    public function key(): string
    {
        return 'splitter';
    }

    public function describe(array $params): string
    {
        return 'Abre lejos de su límite, concede un 20 % de la distancia en cada oferta y acepta ofertas dentro de su límite que superen la mitad de la zona de acuerdo.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $role = $ctx->members[$pid];
        $m = (int) $p['candidate_min'];
        $M = (int) $p['employer_max'];
        $mid = ($m + $M) / 2;
        $offers = $ctx->state['offers'];
        $last = $offers ? $offers[count($offers) - 1] : null;
        if ($last && $last['by'] !== $role) {
            $ok = $role === 'candidate' ? $last['amount'] >= $mid : $last['amount'] <= $mid;
            if ($ok || count($offers) >= (int) $p['max_offers']) {
                $within = $role === 'candidate' ? $last['amount'] >= $m : $last['amount'] <= $M;
                if ($within) {
                    return ['kind' => 'accept'];
                }
            }
        }
        $mine = array_values(array_filter($offers, static fn ($o) => $o['by'] === $role));
        $prev = $mine ? (int) end($mine)['amount'] : ($role === 'candidate' ? (int) round($M * 1.2) : (int) round($m * 0.8));
        $target = $role === 'candidate' ? max($mid, $m) : min($mid, $M);
        $next = (int) (round(($prev + 0.2 * ($target - $prev)) / 50) * 50);
        return ['kind' => 'offer', 'amount' => $next];
    }
}
