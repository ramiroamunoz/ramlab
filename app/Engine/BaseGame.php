<?php
declare(strict_types=1);

namespace RamLab\Engine;

use RamLab\Analytics\Descriptives;
use RamLab\Engine\Contracts\GameModule;

/**
 * Comportamiento común de los módulos de juego: lectura del manifiesto,
 * normalización de parámetros, diccionario de variables y valores por defecto.
 * Cada juego sobrescribe solo lo que su protocolo necesita.
 */
abstract class BaseGame implements GameModule
{
    private ?array $manifestCache = null;

    /** Carpeta del módulo (la de la clase hija). */
    abstract protected function dir(): string;

    protected function manifest(): array
    {
        return $this->manifestCache ??= json_decode((string) file_get_contents($this->dir() . '/manifest.json'), true);
    }

    public function key(): string
    {
        return $this->manifest()['key'];
    }

    public function validateConfig(array $params): array
    {
        return EngineParams::normalize($this->manifest()['parameters'], $params);
    }

    public function variableDictionary(): array
    {
        return $this->manifest()['variables'];
    }

    public function continues(array $params, int $roundNo, Prng $prng): bool
    {
        return true;
    }

    /**
     * Texto de la explicación posterior (debriefing) si el juego usa engaño, por ejemplo una
     * mayoría simulada. El motor registra cuándo cada participante la vio. null si no corresponde.
     */
    public function debriefing(array $params): ?string
    {
        return $this->manifest()['debriefing']['es'] ?? null;
    }

    public function wakeAt(GroupContext $ctx): ?float
    {
        return null;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        $v = reset($payload);
        return is_numeric($v) ? (float) $v : (is_bool($v) ? (float) $v : null);
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return $this->bot('default')->decide($ctx, $pid, $type, $ctx->prng("default:$pid:$type"));
    }

    /** Acciones pendientes del participante dentro de las del grupo. */
    protected function myPending(GroupContext $ctx, int $pid): array
    {
        $out = [];
        foreach ($this->pendingActions($ctx) as [$who, $type]) {
            if ($who === $pid) {
                $out[] = $type;
            }
        }
        return $out;
    }

    /** Todos los miembros deben realizar $type una vez (decisión simultánea). */
    protected function allMust(GroupContext $ctx, string $type): array
    {
        $out = [];
        foreach ($ctx->memberIds() as $pid) {
            if ($ctx->decision($pid, $type) === null) {
                $out[] = [$pid, $type];
            }
        }
        return $out;
    }

    protected static function intIn(mixed $v, int $min, int $max): ?int
    {
        $i = filter_var($v, FILTER_VALIDATE_INT);
        return ($i === false || $i < $min || $i > $max) ? null : $i;
    }

    /* ---------- Utilidades para report() ---------- */

    protected static function kpi(string $label, mixed $value, string $sub = ''): array
    {
        return ['label' => $label, 'value' => $value, 'sub' => $sub];
    }

    protected static function stat(string $label, array $values): array
    {
        return ['label' => $label] + Descriptives::summary($values);
    }

    /** Media por ronda de una columna. @return array{labels: string[], data: float[]} */
    protected static function byRound(array $rows, string $col, float $scale = 1.0): array
    {
        $acc = [];
        foreach ($rows as $r) {
            if ($r[$col] === null || $r[$col] === '') {
                continue;
            }
            $acc[$r['round']][] = (float) $r[$col] * $scale;
        }
        ksort($acc);
        return [
            'labels' => array_map(static fn ($k) => 'Ronda ' . $k, array_keys($acc)),
            'data'   => array_map(static fn ($v) => round(array_sum($v) / count($v), 2), array_values($acc)),
        ];
    }

    /** Frecuencias de una columna sobre categorías fijas. */
    protected static function freq(array $rows, string $col, array $cats): array
    {
        $out = array_fill_keys(array_map('strval', $cats), 0);
        foreach ($rows as $r) {
            $k = (string) $r[$col];
            if (array_key_exists($k, $out)) {
                $out[$k]++;
            }
        }
        return array_values($out);
    }

    protected static function pct(int|float $part, int|float $whole): ?float
    {
        return $whole > 0 ? round($part / $whole * 100, 1) : null;
    }
}
