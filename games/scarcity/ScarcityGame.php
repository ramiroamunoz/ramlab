<?php
declare(strict_types=1);

namespace RamLab\Games\Scarcity;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Efecto de escasez (Worchel, Lee y Adewole, 1975) en versión de viñeta. La persona ve un frasco con 10 o
 * con 2 galletas. En dos condiciones el frasco inicial de 10 se reemplaza por uno de 2, por alta demanda
 * o por un accidente. Luego valora deseo y atractivo (1 a 7) y el precio que pagaría por una galleta.
 */
final class ScarcityGame extends BaseGame
{
    public const CONDITIONS = ['abundant' => [10, 10], 'scarce' => [2, 2], 'drop_demand' => [10, 2], 'drop_accident' => [10, 2]];
    public const LABELS = ['abundant' => 'Abundancia constante', 'scarce' => 'Escasez constante', 'drop_demand' => 'Escasez por demanda', 'drop_accident' => 'Escasez por accidente'];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function groupSize(array $params): int
    {
        return 1;
    }

    public function roles(array $params): array
    {
        return ['rater'];
    }

    public static function conditionOf(GroupContext $ctx, int $pid): string
    {
        $c = $ctx->params['condition'];
        if ($c !== 'random') {
            return $c;
        }
        $k = array_keys(self::CONDITIONS);
        return $k[Prng::derive($ctx->seed, 'scar:' . $pid)->int(0, 3)];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'rate'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'done' ? [] : [[$ctx->memberIds()[0], 'rate']];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $d = self::intIn($payload['desire'] ?? null, 1, 7);
        $a = self::intIn($payload['attractive'] ?? null, 1, 7);
        $p = filter_var($payload['price'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($d === null || $a === null) {
            return [null, 'Responda las dos escalas.'];
        }
        if ($p === false || $p < 0 || $p > 1000) {
            return [null, 'Indique un precio entre 0 y 1000.'];
        }
        return [['desire' => $d, 'attractive' => $a, 'price' => round((float) $p, 2)], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        return ['stage' => 'done'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pid = $ctx->memberIds()[0];
        $c = self::conditionOf($ctx, $pid);
        return ['payoffs' => [$pid => 0.0], 'outcome' => ['rule' => 'scarcity', 'condition' => $c, 'final' => self::CONDITIONS[$c][1]] + $ctx->decision($pid, 'rate')];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $c = self::conditionOf($ctx, $pid);
        [$start, $end] = self::CONDITIONS[$c];
        $v = ['pending' => $this->myPending($ctx, $pid), 'start' => $start, 'end' => $end, 'cause' => $c === 'drop_demand' ? 'demand' : ($c === 'drop_accident' ? 'accident' : null), 'currency' => $ctx->params['currency']];
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['condition' => self::LABELS[$outcome['condition']], 'desire' => $outcome['desire'], 'price' => $outcome['price']];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return (float) $payload['desire'];
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $o = $outcome ?? [];
        $c = $o['condition'] ?? self::conditionOf($ctx, $pid);
        return ['supply' => $c, 'final_count' => self::CONDITIONS[$c][1], 'desire' => $o['desire'] ?? null, 'attractive' => $o['attractive'] ?? null, 'price' => $o['price'] ?? null];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new ScarcityBot($profileKey === 'default' ? 'scarcity_prone' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['desire'] !== null));
        $by = static function (string $c, string $k) use ($rows) {
            $v = array_column(array_filter($rows, static fn ($r) => $r['supply'] === $c), $k);
            return $v ? round(array_sum($v) / count($v), 2) : null;
        };
        $keys = array_keys(self::CONDITIONS);
        $f = static fn ($x) => $x === null ? '—' : str_replace('.', ',', (string) $x);
        $diff = ($by('scarce', 'desire') !== null && $by('abundant', 'desire') !== null) ? round($by('scarce', 'desire') - $by('abundant', 'desire'), 2) : null;
        $table = [];
        foreach ($keys as $c) {
            $g = array_values(array_filter($rows, static fn ($r) => $r['supply'] === $c));
            $table[] = self::stat('Deseo · ' . self::LABELS[$c], array_column($g, 'desire'));
            $table[] = self::stat('Precio · ' . self::LABELS[$c], array_column($g, 'price'));
        }
        return [
            'kpis' => [
                self::kpi('Deseo · escasez − abundancia', $f($diff), 'positivo = efecto de escasez'),
                self::kpi('Deseo · escasez por demanda', $f($by('drop_demand', 'desire')), 'frente a ' . $f($by('drop_accident', 'desire')) . ' por accidente'),
                self::kpi('Precio medio · 2 / 10 galletas', $f($by('scarce', 'price')) . ' / ' . $f($by('abundant', 'price')), 'escasez constante / abundancia'),
                self::kpi('Participantes', count($rows), 'en las cuatro condiciones'),
            ],
            'charts' => [['title' => 'Valoración de las galletas por condición', 'note' => 'Medias de 1 a 7. Worchel, Lee y Adewole (1975): las galletas escasas se valoraron más que las abundantes, más aún si la escasez era reciente y si se debía a la demanda.', 'kind' => 'bar',
                'labels' => array_values(self::LABELS),
                'series' => [['label' => 'Deseo', 'data' => array_map(static fn ($c) => $by($c, 'desire'), $keys)], ['label' => 'Atractivo', 'data' => array_map(static fn ($c) => $by($c, 'attractive'), $keys)]],
                'y' => ['min' => 1, 'max' => 7, 'title' => 'Media (1–7)']]],
            'table' => $table,
        ];
    }
}
