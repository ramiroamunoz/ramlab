<?php
declare(strict_types=1);

namespace RamLab\Games\TeamUltimatum;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class TeamUltimatumBot implements BotStrategy
{
    private const RULES = ['fair' => [40, 20], 'selfish' => [20, 1], 'tough' => [50, 35]];

    public function __construct(private readonly string $profile)
    {
    }

    public function key(): string
    {
        return $this->profile;
    }

    public function describe(array $params): string
    {
        [$o, $a] = self::RULES[$this->profile] ?? self::RULES['fair'];
        return "Como proponente ofrece el $o % del total; como respondedor acepta desde el $a %.";
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        [$o, $a] = self::RULES[$this->profile] ?? self::RULES['fair'];
        $pie = TeamUltimatumGame::pie($ctx->params);
        if (str_starts_with($type, 'offer')) {
            return ['amount' => (int) round($pie * $o / 100)];
        }
        return ['accept' => 100 * (int) $ctx->state['offer'] >= $a * $pie];
    }
}
