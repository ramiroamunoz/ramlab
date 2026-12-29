<?php
declare(strict_types=1);

namespace RamLab\Games\MinimalGroup;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Paradigma del grupo mínimo (Tajfel, Billig, Bundy y Flament, 1971; Chen y Li, 2009).
 * Etapa 1: cada persona elige entre pares de imágenes abstractas de estilo geométrico u orgánico.
 * Se forman dos grupos (por estilo mayoritario o al azar, según el parámetro). Etapa 2: cada persona
 * reparte un monto entre dos personas anónimas: una de cada grupo (dos veces), dos de su grupo y dos
 * del otro. Nadie decide sobre sí mismo; cada uno recibe lo que le asignan los demás.
 */
final class MinimalGroupGame extends BaseGame
{
    protected function dir(): string
    {
        return __DIR__;
    }

    public function validateConfig(array $params): array
    {
        [$p, $e] = parent::validateConfig($params);
        if ($p['pot'] % 2 !== 0) {
            $e['pot'] = 'Use un monto par, para que el reparto por mitades sea posible.';
        }
        $p['unit'] = $p['unit'] ?: 'puntos';
        return [$p, $e];
    }

    public function groupSize(array $params): int
    {
        return 0;
    }

    public function roles(array $params): array
    {
        return ['member'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'prefs'];
    }

    /** Número anónimo (1…N) de cada integrante. */
    public static function ids(GroupContext $ctx): array
    {
        $order = $ctx->prng('ids')->shuffle($ctx->memberIds());
        $out = [];
        foreach ($order as $i => $pid) {
            $out[$pid] = $i + 1;
        }
        return $out;
    }

    /** Grupo de cada integrante (G u O); requiere todas las preferencias. */
    public static function groups(GroupContext $ctx): array
    {
        $members = $ctx->memberIds();
        $g = [];
        if ($ctx->params['assignment'] === 'random') {
            foreach ($ctx->prng('split')->shuffle($members) as $i => $pid) {
                $g[$pid] = $i % 2 === 0 ? 'G' : 'O';
            }
            return $g;
        }
        foreach ($members as $pid) {
            $prefs = $ctx->decision($pid, 'prefs')['prefs'] ?? [];
            $geo = count(array_filter($prefs, static fn ($x) => $x === 'g'));
            $org = count($prefs) - $geo;
            $g[$pid] = $geo > $org ? 'G' : ($org > $geo ? 'O' : ($ctx->prng('tie:' . $pid)->chance(0.5) ? 'G' : 'O'));
        }
        $counts = array_count_values($g);
        if (($counts['G'] ?? 0) < 2 || ($counts['O'] ?? 0) < 2) {
            // Grupos desequilibrados: se completan al azar hasta que ambos tengan al menos 2 integrantes.
            $small = ($counts['G'] ?? 0) < 2 ? 'G' : 'O';
            $big = $small === 'G' ? 'O' : 'G';
            foreach ($ctx->prng('rebalance')->shuffle($members) as $pid) {
                $c = array_count_values($g);
                if (($c[$small] ?? 0) >= min(2, intdiv(count($members), 2))) {
                    break;
                }
                if ($g[$pid] === $big) {
                    $g[$pid] = $small;
                }
            }
        }
        return $g;
    }

    /**
     * Decisiones de reparto de cada integrante: lista de [tipo, receptor1, receptor2].
     * @return list<array{0:string,1:int,2:int}>
     */
    public static function tasks(GroupContext $ctx, int $pid, array $groups): array
    {
        $prng = $ctx->prng('tasks:' . $pid);
        $mine = $groups[$pid];
        $in = array_values(array_filter(array_keys($groups), static fn ($o) => $o !== $pid && $groups[$o] === $mine));
        $out = array_values(array_filter(array_keys($groups), static fn ($o) => $groups[$o] !== $mine));
        $t = [];
        for ($k = 0; $k < 2; $k++) {
            if ($in && $out) {
                $a = $prng->shuffle($in)[0];
                $b = $prng->shuffle($out)[0];
                // El orden en pantalla se sortea para no sugerir a quién favorecer.
                $t[] = $prng->chance(0.5) ? ['in_out', $a, $b] : ['out_in', $b, $a];
            }
        }
        if (count($in) >= 2) {
            $s = $prng->shuffle($in);
            $t[] = ['in_in', $s[0], $s[1]];
        }
        if (count($out) >= 2) {
            $s = $prng->shuffle($out);
            $t[] = ['out_out', $s[0], $s[1]];
        }
        return $t;
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return match ($ctx->state['stage']) {
            'prefs' => $this->allMust($ctx, 'prefs'),
            'allocate' => $this->allMust($ctx, 'alloc'),
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $p = $ctx->params;
        if ($type === 'prefs') {
            $x = $payload['prefs'] ?? null;
            if (!is_array($x) || count($x) !== (int) $p['pairs'] || array_diff($x, ['g', 'o']) !== []) {
                return [null, 'Elija una imagen en cada par.'];
            }
            return [['prefs' => array_values($x)], null];
        }
        $tasks = self::tasks($ctx, $pid, self::groups($ctx));
        $s = $payload['shares'] ?? null;
        if ($type !== 'alloc' || !is_array($s) || count($s) !== count($tasks)) {
            return [null, 'Complete todos los repartos.'];
        }
        $out = [];
        foreach (array_values($s) as $x) {
            $i = self::intIn($x, 0, (int) $p['pot']);
            if ($i === null) {
                return [null, 'Cada reparto va de 0 a ' . $p['pot'] . '.'];
            }
            $out[] = $i;
        }
        return [['shares' => $out], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type === 'prefs') {
            return ['stage' => $this->allMust($ctx, 'prefs') === [] ? 'allocate' : 'prefs'];
        }
        return ['stage' => $this->allMust($ctx, 'alloc') === [] ? 'done' : 'allocate'];
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pot = (int) $ctx->params['pot'];
        $groups = self::groups($ctx);
        $recv = array_fill_keys($ctx->memberIds(), 0);
        $alloc = [];
        foreach ($ctx->memberIds() as $pid) {
            $tasks = self::tasks($ctx, $pid, $groups);
            $shares = $ctx->decision($pid, 'alloc')['shares'];
            foreach ($tasks as $i => [$type, $a, $b]) {
                $recv[$a] += $shares[$i];
                $recv[$b] += $pot - $shares[$i];
                $alloc[$pid][] = [$type, $a, $b, $shares[$i]];
            }
        }
        return ['payoffs' => $recv, 'outcome' => ['groups' => $groups, 'alloc' => $alloc, 'received' => $recv, 'rule' => 'minimal_group']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $p = $ctx->params;
        $v = ['pending' => $this->myPending($ctx, $pid), 'stage' => $ctx->state['stage'], 'pairs' => (int) $p['pairs'], 'pot' => (int) $p['pot'],
              'assignment' => $p['assignment'], 'unit' => $p['unit'], 'seed' => abs(crc32($ctx->seed . ':' . $pid)) % 100000];
        if (in_array($ctx->state['stage'], ['allocate', 'done'], true) || $outcome !== null) {
            $groups = $outcome['groups'] ?? self::groups($ctx);
            $groups = array_combine(array_map('intval', array_keys($groups)), array_values($groups));
            $ids = self::ids($ctx);
            $name = static fn ($o) => 'Integrante n.º ' . $ids[$o] . ' del grupo ' . ($groups[$o] === 'G' ? 'Geométrico' : 'Orgánico');
            $v['my_group'] = $groups[$pid];
            $v['my_id'] = $ids[$pid];
            $v['tasks'] = array_map(static fn ($t) => [$name($t[1]), $name($t[2])], self::tasks($ctx, $pid, $groups));
            $c = array_count_values($groups);
            $v['sizes'] = ['G' => $c['G'] ?? 0, 'O' => $c['O'] ?? 0];
        }
        if ($outcome !== null) {
            $v['outcome'] = !empty($outcome['excluded']) ? ['excluded' => true] : ['received' => $outcome['received'][$pid] ?? $outcome['received'][(string) $pid] ?? 0];
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['shares'][0]) ? (float) $payload['shares'][0] : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $pot = (int) $ctx->params['pot'];
        $prefs = $ctx->decision($pid, 'prefs')['prefs'] ?? [];
        $groups = $outcome['groups'] ?? null;
        $alloc = $outcome['alloc'][$pid] ?? $outcome['alloc'][(string) $pid] ?? [];
        $inShare = $inIn = $outOut = [];
        foreach ($alloc as [$type, $a, $b, $x]) {
            match ($type) {
                'in_out' => $inShare[] = 100 * $x / $pot,
                'out_in' => $inShare[] = 100 * ($pot - $x) / $pot,
                'in_in' => $inIn[] = abs(2 * $x - $pot),
                'out_out' => $outOut[] = abs(2 * $x - $pot),
                default => null,
            };
        }
        $mean = static fn ($v) => $v ? round(array_sum($v) / count($v), 2) : null;
        $g = $groups[$pid] ?? $groups[(string) $pid] ?? null;
        return [
            'assignment' => $ctx->params['assignment'],
            'my_group' => $g,
            'pref_geometric' => $prefs ? count(array_filter($prefs, static fn ($x) => $x === 'g')) : null,
            'group_size_own' => $groups ? count(array_filter($groups, static fn ($x) => $x === $g)) : null,
            'ingroup_share' => $mean($inShare), 'in_in_gap' => $mean($inIn), 'out_out_gap' => $mean($outOut),
            'received' => $outcome['received'][$pid] ?? $outcome['received'][(string) $pid] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new MinimalGroupBot($profileKey === 'default' ? 'fair' : $profileKey);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['ingroup_share'] !== null));
        $n = count($rows);
        $shares = array_map('floatval', array_column($rows, 'ingroup_share'));
        $favor = count(array_filter($shares, static fn ($x) => $x > 50));
        $bins = ['0–29' => 0, '30–44' => 0, '45–55' => 0, '56–70' => 0, '71–100' => 0];
        foreach ($shares as $s) {
            $k = $s < 30 ? '0–29' : ($s < 45 ? '30–44' : ($s <= 55 ? '45–55' : ($s <= 70 ? '56–70' : '71–100')));
            $bins[$k]++;
        }
        return [
            'kpis' => [
                self::kpi('Parte para el propio grupo', $n ? round(array_sum($shares) / $n, 1) . ' %' : '—', '50 % = sin favoritismo'),
                self::kpi('Favorecen a su grupo', ($a = self::pct($favor, $n)) === null ? '—' : $a . ' %', 'de los participantes'),
                self::kpi('Personas', $n, ''),
            ],
            'charts' => [
                ['title' => 'Parte asignada al propio grupo en repartos entre grupos', 'note' => 'Distribución de participantes según el porcentaje medio que dieron a alguien de su grupo frente a alguien del otro. Tajfel et al. (1971) observaron favoritismo aun con grupos formados por un criterio trivial.', 'kind' => 'bar',
                 'labels' => array_keys($bins), 'series' => [['label' => 'Participantes', 'data' => array_values($bins)]], 'x' => ['title' => '% para el propio grupo'], 'y' => ['title' => 'Personas', 'min' => 0, 'precision' => 0]],
            ],
            'table' => [
                self::stat('% para el propio grupo', $shares),
                self::stat('Diferencia en repartos dentro del propio grupo', array_column(array_filter($rows, static fn ($r) => $r['in_in_gap'] !== null), 'in_in_gap')),
                self::stat('Diferencia en repartos dentro del otro grupo', array_column(array_filter($rows, static fn ($r) => $r['out_out_gap'] !== null), 'out_out_gap')),
                self::stat('Puntos recibidos', array_column($rows, 'received')),
            ],
        ];
    }
}
