<?php
declare(strict_types=1);

namespace RamLab\Games\Compromise;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Efecto compromiso (Simonson, 1989). Tres versiones de cada producto, X (económica), Y (intermedia)
 * y Z (superior), intercambian precio por calidad sin dominarse. Por producto y al azar, el participante
 * ve el par X-Y, el par Y-Z o las tres. Si la proporción de Y frente a X (o frente a Z) es mayor en el
 * trío que en el par, Y ganó participación por quedar en el medio. Estímulos propios de RAM LAB.
 */
final class CompromiseGame extends BaseGame
{
    public const SETS = [
        'internet' => ['name' => 'Plan de internet en el hogar', 'q' => 'Velocidad', 'qu' => 'Mbps', 'up' => true, 'p' => 'Precio mensual',
            'X' => [150, 30], 'Y' => [250, 70], 'Z' => [350, 110]],
        'apartment' => ['name' => 'Departamento en alquiler', 'q' => 'Tiempo a la universidad', 'qu' => 'min', 'up' => false, 'p' => 'Alquiler mensual',
            'X' => [1500, 45], 'Y' => [2100, 25], 'Z' => [2700, 10]],
        'phone' => ['name' => 'Teléfono celular', 'q' => 'Duración de la batería', 'qu' => 'horas', 'up' => true, 'p' => 'Precio',
            'X' => [2000, 12], 'Y' => [3000, 22], 'Z' => [4000, 32]],
    ];
    public const CONDS = ['pair_low' => ['X', 'Y'], 'pair_high' => ['Y', 'Z'], 'triple' => ['X', 'Y', 'Z']];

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
        return ['respondent'];
    }

    public static function condition(GroupContext $ctx, int $pid, string $set): string
    {
        $c = $ctx->params['condition'];
        return $c === 'random' ? array_keys(self::CONDS)[Prng::derive($ctx->seed, 'cmp:' . $set . ':' . $pid)->int(0, 2)] : $c;
    }

    public static function options(GroupContext $ctx, int $pid, string $set): array
    {
        $s = self::SETS[$set];
        $opts = array_map(static fn ($k) => ['key' => $k, 'price' => $s[$k][0], 'q' => $s[$k][1]], self::CONDS[self::condition($ctx, $pid, $set)]);
        return Prng::derive($ctx->seed, 'cmp:order:' . $set . ':' . $pid)->shuffle($opts);
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'choose'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $ctx->state['stage'] === 'choose' ? $this->allMust($ctx, 'choices') : [];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $out = [];
        foreach (array_keys(self::SETS) as $set) {
            $c = $payload['choices'][$set] ?? null;
            if (!in_array($c, array_column(self::options($ctx, $pid, $set), 'key'), true)) {
                return [null, 'Elija una opción en cada producto.'];
            }
            $out[$set] = $c;
        }
        return [['choices' => $out], null];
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
        $conds = [];
        foreach (array_keys(self::SETS) as $set) {
            $conds[$set] = self::condition($ctx, $pid, $set);
        }
        return ['payoffs' => [$pid => 0], 'outcome' => ['conds' => $conds, 'choices' => $ctx->decision($pid, 'choices')['choices'], 'rule' => 'compromise']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $sets = [];
        foreach (self::SETS as $k => $s) {
            $sets[] = ['key' => $k, 'name' => $s['name'], 'q' => $s['q'], 'qu' => $s['qu'], 'p' => $s['p'], 'options' => self::options($ctx, $pid, $k)];
        }
        $v = ['pending' => $this->myPending($ctx, $pid), 'currency' => $ctx->params['currency'] ?: 'Bs', 'sets' => $sets];
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['done' => true];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['choices']) ? (float) count(array_filter($payload['choices'], static fn ($x) => $x === 'Y')) : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $r = [];
        $mid = 0;
        $nt = 0;
        foreach (array_keys(self::SETS) as $set) {
            $cond = $outcome['conds'][$set] ?? self::condition($ctx, $pid, $set);
            $c = $outcome['choices'][$set] ?? null;
            $r['cond_' . $set] = $cond;
            $r['choice_' . $set] = $c;
            if ($cond === 'triple' && $c !== null) {
                $nt++;
                $mid += $c === 'Y' ? 1 : 0;
            }
        }
        $r['chose_middle'] = $outcome ? $mid : null;
        $r['n_triple'] = $outcome ? $nt : null;
        return $r;
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new CompromiseBot($profileKey === 'default' ? 'compromise' : $profileKey);
    }

    /**
     * Proporción de Y frente a la otra opción ($other = X o Z) en una condición, contando todos los productos.
     * En el trío se ignoran las elecciones de la tercera opción.
     */
    public static function relShare(array $rows, string $cond, string $other): ?float
    {
        $y = 0;
        $o = 0;
        foreach ($rows as $r) {
            foreach (array_keys(self::SETS) as $set) {
                if ($r['cond_' . $set] === $cond) {
                    $y += $r['choice_' . $set] === 'Y' ? 1 : 0;
                    $o += $r['choice_' . $set] === $other ? 1 : 0;
                }
            }
        }
        return $y + $o ? self::pct($y, $y + $o) : null;
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['chose_middle'] !== null));
        $yxPair = self::relShare($rows, 'pair_low', 'X');
        $yxTri = self::relShare($rows, 'triple', 'X');
        $yzPair = self::relShare($rows, 'pair_high', 'Z');
        $yzTri = self::relShare($rows, 'triple', 'Z');
        $nt = array_sum(array_column($rows, 'n_triple'));
        return [
            'kpis' => [
                self::kpi('Y frente a X · par', $yxPair === null ? '—' : $yxPair . ' %', 'en el trío: ' . ($yxTri === null ? '—' : $yxTri . ' %')),
                self::kpi('Y frente a Z · par', $yzPair === null ? '—' : $yzPair . ' %', 'en el trío: ' . ($yzTri === null ? '—' : $yzTri . ' %')),
                self::kpi('Y elegida con tres opciones', $nt ? self::pct(array_sum(array_column($rows, 'chose_middle')), $nt) . ' %' : '—', 'una de tres: sin efecto, cerca de un tercio'),
                self::kpi('Participantes', count($rows), ''),
            ],
            'charts' => [['title' => 'Proporción de la opción intermedia (Y) en el par y en el trío', 'note' => 'Si Y gana proporción frente a X y frente a Z al pasar del par al trío, hay efecto compromiso.', 'kind' => 'bar',
                'labels' => ['Y frente a X', 'Y frente a Z'], 'series' => [['label' => 'En el par (%)', 'data' => [$yxPair, $yzPair]], ['label' => 'En el trío (%)', 'data' => [$yxTri, $yzTri]]], 'y' => ['min' => 0, 'max' => 100, 'title' => '%']]],
            'table' => [self::stat('Elecciones de Y en tríos', array_column($rows, 'chose_middle'))],
        ];
    }
}
