<?php
declare(strict_types=1);

namespace RamLab\Engine;

/**
 * Forma los grupos de cada ronda y asigna las posiciones de rol.
 *
 * Protocolos: partner (grupo fijo), stranger (re-emparejamiento aleatorio),
 * perfect_stranger (minimiza repeticiones de compañeros).
 * Asignación de roles: random, fixed, alternate.
 */
final class Matcher
{
    /**
     * @param int[]       $pids           participantes activos, ordenados por id
     * @param array|null  $fixedGroups    grupos fijos (partner/individual): list<list<int>>
     * @param array       $prevSlots      participant_id => posición en la ronda anterior
     * @param array       $history        "a-b" => veces que a y b coincidieron
     * @return list<array<int,int>>       cada grupo: posición => participant_id
     */
    public static function form(
        array $pids,
        int $size,
        int $roundNo,
        string $protocol,
        string $roleMode,
        ?array $fixedGroups,
        array $prevSlots,
        array $history,
        Prng $prng
    ): array {
        if ($fixedGroups !== null) {
            return self::fixed($fixedGroups, $size, $roundNo, $roleMode, $prevSlots, $prng);
        }
        $slots = self::slots($pids, $size, $roundNo, $roleMode, $prevSlots, $prng);
        $pools = array_fill(0, $size, []);
        foreach ($pids as $pid) {
            $pools[$slots[$pid]][] = $pid;
        }
        $attempts = $protocol === 'perfect_stranger' ? 200 : 1;
        $best = null;
        $bestScore = PHP_INT_MAX;
        for ($a = 0; $a < $attempts; $a++) {
            $shuffled = array_map(static fn ($p) => $prng->shuffle($p), $pools);
            $groups = [];
            $n = count($shuffled[0]);
            for ($i = 0; $i < $n; $i++) {
                $g = [];
                for ($s = 0; $s < $size; $s++) {
                    $g[$s] = $shuffled[$s][$i];
                }
                $groups[] = $g;
            }
            $score = $protocol === 'perfect_stranger' ? self::repeats($groups, $history) : 0;
            if ($score < $bestScore) {
                $best = $groups;
                $bestScore = $score;
            }
            if ($score === 0) {
                break;
            }
        }
        return $best ?? [];
    }

    /** Grupos de membresía fija: solo se recalculan las posiciones. */
    private static function fixed(array $groups, int $size, int $roundNo, string $roleMode, array $prevSlots, Prng $prng): array
    {
        $out = [];
        foreach ($groups as $members) {
            $members = array_values($members);
            if ($roundNo === 1 || $roleMode === 'random' || !isset($prevSlots[$members[0]])) {
                $order = $prng->shuffle($members);
                $g = [];
                foreach ($order as $s => $pid) {
                    $g[$s] = $pid;
                }
            } else {
                $g = [];
                foreach ($members as $pid) {
                    $s = $prevSlots[$pid];
                    if ($roleMode === 'alternate') {
                        $s = ($s + 1) % $size;
                    }
                    $g[$s] = $pid;
                }
            }
            ksort($g);
            $out[] = $g;
        }
        return $out;
    }

    /** Posiciones equilibradas: el mismo número de participantes en cada rol. */
    private static function slots(array $pids, int $size, int $roundNo, string $roleMode, array $prevSlots, Prng $prng): array
    {
        $slots = [];
        $needFresh = $roundNo === 1 || $roleMode === 'random';
        foreach ($pids as $pid) {
            if (!isset($prevSlots[$pid])) {
                $needFresh = true;
            }
        }
        if ($needFresh) {
            foreach ($prng->shuffle($pids) as $i => $pid) {
                $slots[$pid] = $i % $size;
            }
            return $slots;
        }
        foreach ($pids as $pid) {
            $slots[$pid] = $roleMode === 'alternate' ? ($prevSlots[$pid] + 1) % $size : $prevSlots[$pid];
        }
        return $slots;
    }

    private static function repeats(array $groups, array $history): int
    {
        $n = 0;
        foreach ($groups as $g) {
            foreach (self::pairsOf($g) as $key) {
                $n += $history[$key] ?? 0;
            }
        }
        return $n;
    }

    /** @return string[] claves "menor-mayor" de cada par dentro del grupo */
    public static function pairsOf(array $group): array
    {
        $m = array_values($group);
        sort($m);
        $keys = [];
        for ($i = 0; $i < count($m); $i++) {
            for ($j = $i + 1; $j < count($m); $j++) {
                $keys[] = $m[$i] . '-' . $m[$j];
            }
        }
        return $keys;
    }
}
