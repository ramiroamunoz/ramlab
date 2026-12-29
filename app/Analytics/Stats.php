<?php
declare(strict_types=1);

namespace RamLab\Analytics;

/**
 * Estadística descriptiva con las mismas definiciones que R base, para que cualquier cifra del
 * panel pueda reproducirse con el guion que lo acompaña:
 * - desviación estándar muestral (denominador n − 1), como sd();
 * - cuantiles de tipo 7, como quantile(type = 7), el predeterminado de R;
 * - Spearman como correlación de Pearson de los rangos con empates promediados, como
 *   cor(method = "spearman");
 * - pendiente por mínimos cuadrados ordinarios, como coef(lm(y ~ x)).
 * Ningún resultado de esta clase es una prueba de hipótesis.
 */
final class Stats
{
    /** @param list<float|int|null> $x */
    public static function clean(array $x): array
    {
        return array_values(array_map('floatval', array_filter($x, static fn ($v) => $v !== null && $v !== '' && is_numeric($v))));
    }

    public static function mean(array $x): ?float
    {
        return $x ? array_sum($x) / count($x) : null;
    }

    public static function sd(array $x): ?float
    {
        $n = count($x);
        if ($n < 2) {
            return null;
        }
        $m = self::mean($x);
        return sqrt(array_sum(array_map(static fn ($v) => ($v - $m) ** 2, $x)) / ($n - 1));
    }

    /** Cuantil de tipo 7 (Hyndman y Fan, 1996), el predeterminado de R. */
    public static function quantile(array $x, float $p): ?float
    {
        $n = count($x);
        if ($n === 0) {
            return null;
        }
        sort($x);
        $h = ($n - 1) * $p;
        $lo = (int) floor($h);
        $hi = min($n - 1, $lo + 1);
        return $x[$lo] + ($h - $lo) * ($x[$hi] - $x[$lo]);
    }

    public static function summary(array $values): array
    {
        $x = self::clean($values);
        $n = count($x);
        $sd = self::sd($x);
        return [
            'n' => $n,
            'mean' => self::mean($x),
            'sd' => $sd,
            'se' => $sd !== null ? $sd / sqrt($n) : null,
            'min' => $n ? min($x) : null,
            'q1' => self::quantile($x, 0.25),
            'median' => self::quantile($x, 0.5),
            'q3' => self::quantile($x, 0.75),
            'max' => $n ? max($x) : null,
        ];
    }

    /** d de Cohen con desviación estándar combinada (descriptivo). */
    public static function cohenD(array $a, array $b): ?float
    {
        $na = count($a);
        $nb = count($b);
        if ($na < 2 || $nb < 2) {
            return null;
        }
        $sp = sqrt((($na - 1) * self::sd($a) ** 2 + ($nb - 1) * self::sd($b) ** 2) / ($na + $nb - 2));
        return $sp > 0 ? (self::mean($a) - self::mean($b)) / $sp : null;
    }

    public static function pearson(array $x, array $y): ?float
    {
        $n = count($x);
        if ($n < 3) {
            return null;
        }
        $mx = self::mean($x);
        $my = self::mean($y);
        $sxy = $sxx = $syy = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $dx = $x[$i] - $mx;
            $dy = $y[$i] - $my;
            $sxy += $dx * $dy;
            $sxx += $dx * $dx;
            $syy += $dy * $dy;
        }
        return $sxx > 0 && $syy > 0 ? $sxy / sqrt($sxx * $syy) : null;
    }

    public static function spearman(array $x, array $y): ?float
    {
        return self::pearson(self::ranks($x), self::ranks($y));
    }

    /** Rangos con empates promediados (como rank() en R). */
    public static function ranks(array $x): array
    {
        $idx = array_keys($x);
        usort($idx, static fn ($a, $b) => $x[$a] <=> $x[$b]);
        $r = [];
        $n = count($idx);
        for ($i = 0; $i < $n;) {
            $j = $i;
            while ($j + 1 < $n && $x[$idx[$j + 1]] == $x[$idx[$i]]) {
                $j++;
            }
            $avg = ($i + $j) / 2 + 1.0;
            for ($k = $i; $k <= $j; $k++) {
                $r[$idx[$k]] = $avg;
            }
            $i = $j + 1;
        }
        ksort($r);
        return array_values($r);
    }

    /** @return array{0:?float,1:?float} [intercepto, pendiente] por mínimos cuadrados. */
    public static function ols(array $x, array $y): array
    {
        $n = count($x);
        if ($n < 2) {
            return [null, null];
        }
        $mx = self::mean($x);
        $my = self::mean($y);
        $sxy = $sxx = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $sxy += ($x[$i] - $mx) * ($y[$i] - $my);
            $sxx += ($x[$i] - $mx) ** 2;
        }
        if ($sxx == 0.0) {
            return [null, null];
        }
        $b = $sxy / $sxx;
        return [$my - $b * $mx, $b];
    }
}
