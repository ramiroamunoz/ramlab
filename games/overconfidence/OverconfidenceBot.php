<?php
declare(strict_types=1);

namespace RamLab\Games\Overconfidence;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class OverconfidenceBot implements BotStrategy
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
            'calibrated' => 'Da intervalos amplios (±50 % de su estimación) y estima su puntaje y el de los demás sin sesgo.',
            'random' => 'Responde y estima al azar.',
            default => 'Da intervalos estrechos (±10 % de su estimación), acierta cerca del 60 % del cuestionario y se atribuye dos aciertos más de los que tuvo y uno más que los demás.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $n = count(OverconfidenceGame::QUIZ);
        if ($type === 'intervals') {
            $half = ['calibrated' => 0.5, 'random' => $prng->float() * 0.6][$this->profile] ?? 0.1;
            $lo = $hi = [];
            foreach (OverconfidenceGame::QUANTITIES as [, $true]) {
                $guess = $true * (1 + ($prng->float() - 0.5) * 0.6);
                $lo[] = round($guess * (1 - $half));
                $hi[] = round($guess * (1 + $half));
            }
            return ['lo' => $lo, 'hi' => $hi];
        }
        if ($type === 'quiz') {
            $p = $this->profile === 'random' ? 0.25 : 0.6;
            return ['answers' => array_map(static fn ($q) => $prng->chance($p) ? $q[2] : ($q[2] + $prng->int(1, 3)) % 4, OverconfidenceGame::QUIZ)];
        }
        $score = OverconfidenceGame::score($ctx->decision($pid, 'quiz')['answers']);
        return match ($this->profile) {
            'calibrated' => ['own' => $score, 'others' => 6],
            'random' => ['own' => $prng->int(0, $n), 'others' => $prng->int(0, $n)],
            default => ['own' => min($n, $score + 2), 'others' => max(0, min($n, $score + 1))],
        };
    }
}
