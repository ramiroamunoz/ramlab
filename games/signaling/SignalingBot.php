<?php
declare(strict_types=1);

namespace RamLab\Games\Signaling;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class SignalingBot implements BotStrategy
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
        $s = SignalingGame::separatingLevel($params);
        return match ($this->profile) {
            'pooling' => 'Como trabajadora no estudia; como empleador asigna siempre el puesto que conviene sin información.',
            'random' => 'Elige educación y puesto al azar.',
            default => $s === null
                ? 'Con estos parámetros no hay nivel separador: actúa como el agente agrupador.'
                : "Como trabajadora alta elige educación $s y como baja no estudia; como empleador ofrece el puesto calificado desde el nivel $s.",
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $sep = SignalingGame::separatingLevel($p);
        $profile = $this->profile === 'separating' && $sep === null ? 'pooling' : $this->profile;
        if ($type === 'educate') {
            return ['level' => match ($profile) {
                'random' => $prng->int(0, (int) $p['emax']),
                'pooling' => 0,
                default => SignalingGame::isHigh($ctx) ? $sep : 0,
            }];
        }
        $e = (int) $ctx->decision((int) $ctx->memberWithRole('worker'), 'educate')['level'];
        $q = match ($profile) {
            'random' => $prng->chance(0.5),
            'pooling' => SignalingGame::poolingQualified($p),
            default => $e >= $sep,
        };
        return ['job' => $q ? 'Q' : 'U'];
    }
}
