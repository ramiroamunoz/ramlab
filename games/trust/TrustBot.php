<?php
declare(strict_types=1);

namespace RamLab\Games\Trust;

use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

final class TrustBot implements BotStrategy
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
            'reciprocal' => sprintf('Como inversor envía la mitad; como fideicomisario devuelve el %d %% de lo recibido.', $params['bot_return_pct'] ?? 50),
            'selfish'    => 'No envía nada y no devuelve nada.',
            'random'     => 'Envía y devuelve montos al azar dentro de lo permitido.',
            default      => 'Como inversor envía la mitad; como fideicomisario devuelve lo necesario para que ambos terminen con lo mismo.',
        };
    }

    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array
    {
        $p = $ctx->params;
        $E = (int) $p['endowment'];
        $step = (int) $p['step'];
        if ($type === 'send') {
            $x = match ($this->profile) {
                'selfish' => 0,
                'random'  => $step * $prng->int(0, intdiv($E, $step)),
                default   => (int) (round($E / 2 / $step) * $step),
            };
            return ['amount' => $x];
        }
        $x = (int) $ctx->decision($ctx->memberWithRole('investor'), 'send')['amount'];
        $received = $x * (int) $p['multiplier'];
        $y = match ($this->profile) {
            'selfish'    => 0,
            'random'     => $prng->int(0, $received),
            'reciprocal' => (int) round($received * (int) ($p['bot_return_pct'] ?? 50) / 100),
            // Iguala pagos finales: E - x + y = Ef + m·x - y
            default      => (int) round(((int) $p['trustee_endowment'] + $received - ($E - $x)) / 2),
        };
        return ['amount' => max(0, min($received, $y))];
    }
}
