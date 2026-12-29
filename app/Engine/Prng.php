<?php
declare(strict_types=1);

namespace RamLab\Engine;

/**
 * Generador pseudoaleatorio xoshiro128** (Blackman & Vigna, 2018).
 * Determinista: con la misma semilla produce la misma secuencia en cualquier servidor.
 * Nunca se usa rand()/mt_rand() en el motor ni en los juegos.
 */
final class Prng
{
    private const M = 0xFFFFFFFF;
    private array $s;

    private function __construct(array $state)
    {
        $this->s = $state;
    }

    /** Deriva un generador a partir de una semilla madre y una etiqueta (p. ej. "round:3:matching"). */
    public static function derive(int|string $seed, string $label): self
    {
        $h = hash('sha256', $seed . '|' . $label, true);
        $w = array_values(unpack('N4', $h));
        if (($w[0] | $w[1] | $w[2] | $w[3]) === 0) {
            $w[0] = 1;
        }
        return new self($w);
    }

    /** Entero derivado (63 bits) para semillas hijas. */
    public static function childSeed(int|string $seed, string $label): int
    {
        $h = unpack('J', substr(hash('sha256', $seed . '|' . $label, true), 0, 8))[1];
        return $h & PHP_INT_MAX;
    }

    private static function rotl(int $x, int $k): int
    {
        return (($x << $k) | ($x >> (32 - $k))) & self::M;
    }

    public function nextUint32(): int
    {
        [$s0, $s1, $s2, $s3] = $this->s;
        $result = (self::rotl(($s1 * 5) & self::M, 7) * 9) & self::M;
        $t = ($s1 << 9) & self::M;
        $s2 ^= $s0;
        $s3 ^= $s1;
        $s1 ^= $s2;
        $s0 ^= $s3;
        $s2 ^= $t;
        $s3 = self::rotl($s3, 11);
        $this->s = [$s0 & self::M, $s1 & self::M, $s2 & self::M, $s3 & self::M];
        return $result;
    }

    /** Real uniforme en [0, 1). */
    public function float(): float
    {
        return $this->nextUint32() / 4294967296.0;
    }

    /** Entero uniforme en [min, max]. */
    public function int(int $min, int $max): int
    {
        if ($max <= $min) {
            return $min;
        }
        return $min + (int) floor($this->float() * ($max - $min + 1));
    }

    public function shuffle(array $items): array
    {
        $items = array_values($items);
        for ($i = count($items) - 1; $i > 0; $i--) {
            $j = $this->int(0, $i);
            [$items[$i], $items[$j]] = [$items[$j], $items[$i]];
        }
        return $items;
    }

    public function chance(float $p): bool
    {
        return $this->float() < $p;
    }
}
