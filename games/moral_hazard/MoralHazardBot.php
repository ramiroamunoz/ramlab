<?php
declare(strict_types=1);

namespace RamLab\Games\MoralHazard;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class MoralHazardBot implements BotStrategy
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
        $o = MoralHazardGame::optimalContract($params);
        return match ($this->profile) {
            'reciprocal' => 'Como principal ofrece un salario de ' . ((int) $params['outside'] + 10) . ' más el bono mínimo; como agente se esfuerza si el contrato le deja al menos un tercio del excedente esperado.',
            'random' => 'Elige contrato, aceptación y esfuerzo al azar.',
            default => "Como principal ofrece salario {$o['w']} y bono {$o['b']}; como agente acepta si gana al menos su alternativa y elige el esfuerzo que más le rinde.",
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        if ($type === 'contract') {
            return match ($this->profile) {
                'random' => ['wage' => $prng->int(0, min(50, (int) $p['wmax'])), 'bonus' => $prng->int(0, min(80, (int) $p['bmax']))],
                'reciprocal' => ['wage' => min((int) $p['wmax'], (int) $p['outside'] + 10), 'bonus' => min((int) $p['bmax'], (int) ceil(MoralHazardGame::minBonus($p)))],
                default => (static function () use ($p) {
                    $o = MoralHazardGame::optimalContract($p);
                    return ['wage' => $o['w'], 'bonus' => $o['b']];
                })(),
            };
        }
        $c = $ctx->decision((int) $ctx->memberWithRole('principal'), 'contract');
        $ex = MoralHazardGame::agentExpected($p, (float) $c['wage'], (float) $c['bonus']);
        if ($type === 'accept') {
            return ['yes' => $this->profile === 'random' ? $prng->chance(0.7) : max($ex['high'], $ex['low']) >= $p['outside']];
        }
        $high = match ($this->profile) {
            'random' => $prng->chance(0.5),
            'reciprocal' => $this->generous($p, (float) $c['wage'], (float) $c['bonus']) || $ex['high'] >= $ex['low'],
            default => $ex['high'] >= $ex['low'],
        };
        return ['effort' => $high ? 'high' : 'low'];
    }

    /** ¿Recibe el agente al menos un tercio del excedente esperado con esfuerzo alto? */
    private function generous(array $p, float $w, float $b): bool
    {
        $surplus = (float) $p['p_high'] * $p['value'] - $p['effort_cost'];
        $agent = MoralHazardGame::agentExpected($p, $w, $b)['high'];
        return $surplus > 0 && $agent >= $surplus / 3;
    }
}
