<?php
declare(strict_types=1);

namespace RamLab\Games\Conformity;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class ConformityBot implements BotStrategy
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
        return $this->profile === 'conformist' ? 'En los ensayos críticos sigue a la mayoría con probabilidad 0,4.' : 'Responde siempre la línea correcta.';
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $t = ConformityGame::trials($ctx, $pid)[(int) substr($type, 5) - 1];
        if ($this->profile === 'conformist' && $t['critical'] && ConformityGame::condition($ctx, $pid) === 'group' && $prng->chance(0.4)) {
            return ['choice' => $t['majority']];
        }
        return ['choice' => $t['correct']];
    }
}
