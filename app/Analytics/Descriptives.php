<?php
declare(strict_types=1);

namespace RamLab\Analytics;

/** Estadística descriptiva calculada a partir de las filas analíticas originales. */
final class Descriptives
{
    public static function summary(array $values): array
    {
        $v = array_values(array_filter($values, static fn ($x) => $x !== null && $x !== ''));
        $n = count($v);
        if ($n === 0) {
            return ['n' => 0, 'mean' => null, 'median' => null, 'sd' => null, 'min' => null, 'max' => null];
        }
        sort($v);
        $mean = array_sum($v) / $n;
        $median = $n % 2 ? $v[intdiv($n, 2)] : ($v[$n / 2 - 1] + $v[$n / 2]) / 2;
        $sd = $n > 1 ? sqrt(array_sum(array_map(static fn ($x) => ($x - $mean) ** 2, $v)) / ($n - 1)) : null;
        return [
            'n' => $n, 'mean' => round($mean, 3), 'median' => round((float) $median, 3),
            'sd' => $sd === null ? null : round($sd, 3), 'min' => $v[0], 'max' => $v[$n - 1],
        ];
    }
}
