<?php
declare(strict_types=1);

namespace RamLab\Export;

/**
 * Archivo de datos de SPSS (.sav) sin comprimir, escrito directamente desde el diccionario.
 *
 * Lo abren IBM SPSS Statistics, PSPP y jamovi (que importa .sav con la biblioteca ReadStat) con los tipos,
 * etiquetas de variable, etiquetas de valor y niveles de medida ya aplicados, sin ejecutar ninguna sintaxis.
 * Se usa la codificación UTF-8 (registro 7.20) y nombres largos de variable (registro 7.13).
 *
 * Límites declarados: las cadenas se recortan a 255 bytes (el texto completo sigue en datos.csv) y las
 * etiquetas de valor de variables de texto solo se escriben si el valor ocupa hasta 8 bytes.
 * Cada recorte queda en warnings() para informarlo en la procedencia.
 */
final class SavWriter
{
    private const SYSMIS = -1.7976931348623157E+308;
    private array $warnings = [];

    public function __construct(private readonly Dataset $d)
    {
    }

    public function warnings(): array
    {
        return $this->warnings;
    }

    public function toString(): string
    {
        $vars = $this->variables();
        $segments = array_sum(array_map(static fn ($v) => $v['segments'], $vars));
        $label = mb_strcut('RAM LAB · ' . ($this->d->provenance['experiment']['title'] ?? ''), 0, 64, 'UTF-8');
        $now = time();
        $out = '$FL2' . str_pad('@(#) SPSS DATA FILE RAM LAB', 60)
            . pack('V', 2) . pack('V', $segments) . pack('V', 0) . pack('V', 0) . pack('V', count($this->d->rows))
            . pack('e', 100.0)
            . gmdate('d M y', $now) . gmdate('H:i:s', $now)
            . str_pad($label, 64) . str_repeat("\0", 3);

        // Registros de variables (tipo 2), con registros de continuación para cadenas de más de 8 bytes.
        foreach ($vars as $v) {
            $isStr = $v['width'] > 0;
            $fmt = $isStr ? (1 << 16) | ($v['width'] << 8) : (5 << 16) | ($v['integer'] ? (10 << 8) : (14 << 8) | 4);
            $hasLabel = $v['label'] !== '';
            $out .= pack('V', 2) . pack('l', $isStr ? $v['width'] : 0) . pack('V', $hasLabel ? 1 : 0) . pack('V', 0)
                . pack('V', $fmt) . pack('V', $fmt) . str_pad($v['short'], 8);
            if ($hasLabel) {
                $len = strlen($v['label']);
                $out .= pack('V', $len) . $v['label'] . str_repeat("\0", (4 - $len % 4) % 4);
            }
            for ($i = 1; $i < $v['segments']; $i++) {
                $out .= pack('V', 2) . pack('l', -1) . pack('V', 0) . pack('V', 0) . pack('V', 0) . pack('V', 0) . str_repeat(' ', 8);
            }
        }

        // Etiquetas de valor (tipos 3 y 4).
        foreach ($vars as $v) {
            if (!$v['values']) {
                continue;
            }
            $rec = pack('V', 3) . pack('V', count($v['values']));
            foreach ($v['values'] as $val => $lab) {
                $raw = $v['width'] > 0 ? str_pad((string) $val, 8) : pack('e', (float) $val);
                $lab = mb_strcut((string) $lab, 0, 120, 'UTF-8');
                $n = strlen($lab);
                $rec .= $raw . chr($n) . $lab . str_repeat(' ', (8 - (1 + $n) % 8) % 8);
            }
            $out .= $rec . pack('V', 4) . pack('V', 1) . pack('V', $v['index']);
        }

        // Información de la máquina: enteros (7.3) y reales (7.4).
        $out .= pack('V4', 7, 3, 4, 8) . pack('V*', 1, 0, 0) . pack('l', -1) . pack('V*', 1, 1, 2, 65001);
        $out .= pack('V4', 7, 4, 8, 3) . pack('e', self::SYSMIS) . pack('e', PHP_FLOAT_MAX) . pack('e', -PHP_FLOAT_MAX);
        // Nivel de medida, ancho de columna y alineación (7.11).
        $disp = '';
        foreach ($vars as $v) {
            $disp .= pack('V3', $v['measure'], $v['width'] > 0 ? min(40, max(8, $v['width'])) : 10, $v['width'] > 0 ? 0 : 1);
        }
        $out .= pack('V4', 7, 11, 4, 3 * count($vars)) . $disp;
        // Nombres largos (7.13) y codificación (7.20).
        $long = implode("\t", array_map(static fn ($v) => $v['short'] . '=' . $v['name'], $vars));
        $out .= pack('V4', 7, 13, 1, strlen($long)) . $long;
        $out .= pack('V4', 7, 20, 1, 5) . 'UTF-8';
        $out .= pack('V', 999) . pack('V', 0);

        // Datos: un caso por fila, sin compresión.
        foreach ($this->d->rows as $row) {
            foreach ($vars as $v) {
                $x = $row[$v['name']] ?? null;
                if ($v['width'] > 0) {
                    $s = $x === null ? '' : (string) $x;
                    if (strlen($s) > $v['width']) {
                        $s = mb_strcut($s, 0, $v['width'], 'UTF-8');
                    }
                    $out .= str_pad($s, 8 * $v['segments']);
                } else {
                    $out .= pack('e', ($x === null || $x === '') ? self::SYSMIS : (float) (is_bool($x) ? (int) $x : $x));
                }
            }
        }
        return $out;
    }

    /** Definición de cada variable: nombres, ancho en bytes, segmentos, etiquetas y nivel de medida. */
    private function variables(): array
    {
        $vars = [];
        $used = [];
        $index = 1;
        foreach ($this->d->dictionary as $v) {
            $name = $v['code'];
            $isStr = $v['type']['kind'] === 'string';
            $width = 0;
            if ($isStr) {
                $max = 1;
                foreach ($this->d->rows as $r) {
                    $max = max($max, strlen((string) ($r[$name] ?? '')));
                }
                if ($max > 255) {
                    $this->warnings[] = "La variable $name tiene textos de más de 255 bytes; en el .sav se recortan y el texto completo está en datos.csv.";
                }
                $width = min(255, $max);
            }
            $values = [];
            foreach ($v['values'] ?? [] as $val => $lab) {
                if ($isStr ? strlen((string) $val) <= 8 : is_numeric((string) $val)) {
                    $values[(string) $val] = (string) $lab;
                } elseif ($isStr) {
                    $this->warnings[] = "Las etiquetas de valor de $name no caben en el formato .sav (valores de más de 8 bytes); están en el diccionario.";
                    $values = [];
                    break;
                }
            }
            $vars[] = [
                'name' => $name, 'short' => self::shortName($name, $used), 'width' => $width, 'integer' => $v['type']['integer'] ?? false,
                'segments' => $isStr ? (int) ceil($width / 8) : 1, 'index' => $index,
                'label' => mb_strcut((string) ($v['label'] ?? ''), 0, 255, 'UTF-8'),
                'values' => $values,
                'measure' => match ($v['scale'] ?? 'nominal') { 'ordinal' => 2, 'interval', 'ratio' => $isStr ? 1 : 3, default => 1 },
            ];
            $index += $isStr ? (int) ceil($width / 8) : 1;
        }
        return $vars;
    }

    /** Nombre corto único de hasta 8 caracteres, en mayúsculas, que empieza con letra. */
    private static function shortName(string $name, array &$used): string
    {
        $base = strtoupper(preg_replace('/[^A-Za-z0-9_]/', '_', $name));
        if (!preg_match('/^[A-Z]/', $base)) {
            $base = 'V' . $base;
        }
        $s = substr($base, 0, 8);
        for ($i = 1; isset($used[$s]); $i++) {
            $suffix = (string) $i;
            $s = substr($base, 0, 8 - strlen($suffix)) . $suffix;
        }
        $used[$s] = true;
        return $s;
    }
}
