<?php
declare(strict_types=1);

namespace RamLab\Export;

/**
 * Guiones de lectura para SPSS (también PSPP) y R, generados desde el diccionario.
 *
 * Cada guion declara el tipo de cada variable (no deja que el programa lo adivine), aplica
 * etiquetas de variable y de valor, fija el nivel de medida y termina con un control que
 * vuelve a calcular los totales de la procedencia: si el archivo se alteró o se leyó mal,
 * el control lo informa.
 */
final class ScriptWriter
{
    public static function spss(Dataset $d, string $csvName = 'datos.csv'): string
    {
        $t = $d->provenance['totals'];
        $L = [];
        $L[] = '* RAM LAB · lectura de ' . $csvName . ' en SPSS o PSPP.';
        $L[] = '* Experimento: ' . self::flat($d->provenance['experiment']['title']) . ' (id ' . $d->provenance['experiment']['id'] . ').';
        $L[] = '* Propósito: ' . ($d->provenance['purpose'] === 'research' ? 'investigación' : 'docencia') . '. Generado: ' . $d->provenance['generated_at_utc'] . '.';
        $L[] = '* Uso: abra este archivo en la misma carpeta que ' . $csvName . ' y ejecute todo (Ejecutar > Todo).';
        $L[] = '* Si SPSS no encuentra el archivo, escriba la ruta completa en /FILE.';
        $L[] = '';
        $L[] = 'GET DATA';
        $L[] = '  /TYPE=TXT';
        $L[] = "  /FILE='" . $csvName . "'";
        $L[] = "  /ENCODING='UTF8'";
        $L[] = '  /ARRANGEMENT=DELIMITED';
        $L[] = '  /DELCASE=LINE';
        $L[] = '  /FIRSTCASE=2';
        $L[] = '  /DELIMITERS=","';
        $L[] = "  /QUALIFIER='\"'";
        $L[] = '  /VARIABLES=';
        foreach ($d->dictionary as $v) {
            $L[] = '    ' . $v['code'] . ' ' . self::spssFormat($v['type']);
        }
        $L[] = '.';
        $L[] = '';
        $L[] = 'VARIABLE LABELS';
        $labels = [];
        foreach ($d->dictionary as $v) {
            $labels[] = '  ' . $v['code'] . ' ' . self::q(mb_substr(self::flat($v['label']), 0, 250));
        }
        $L[] = implode("\n", $labels) . '.';
        foreach ($d->dictionary as $v) {
            if (empty($v['values'])) {
                continue;
            }
            $numeric = $v['type']['kind'] === 'numeric';
            $pairs = [];
            foreach ($v['values'] as $k => $lab) {
                if ($numeric && !is_numeric((string) $k)) {
                    continue 2;
                }
                $pairs[] = '  ' . ($numeric ? $k : self::q((string) $k)) . ' ' . self::q(mb_substr(self::flat((string) $lab), 0, 120));
            }
            $L[] = 'VALUE LABELS ' . $v['code'];
            $L[] = implode("\n", $pairs) . '.';
        }
        $levels = ['nominal' => [], 'ordinal' => [], 'scale' => []];
        foreach ($d->dictionary as $v) {
            $lv = match ($v['scale']) { 'ratio', 'interval' => 'scale', 'ordinal' => 'ordinal', default => 'nominal' };
            if ($lv === 'scale' && $v['type']['kind'] !== 'numeric') {
                $lv = 'nominal';
            }
            $levels[$lv][] = $v['code'];
        }
        $parts = [];
        foreach ($levels as $lv => $vars) {
            if ($vars) {
                $parts[] = implode(' ', $vars) . ' (' . strtoupper($lv) . ')';
            }
        }
        if ($parts) {
            $L[] = 'VARIABLE LEVEL ' . implode("\n  /", $parts) . '.';
        }
        $L[] = 'EXECUTE.';
        $L[] = '';
        $L[] = '* Control de integridad: deben coincidir con el panel de RAM LAB y con procedencia.json.';
        $L[] = sprintf('* Esperado: %d filas, %d participantes, suma de payoff = %s.', $t['n_rows'], $t['n_participants'], self::num($t['sum_payoff']));
        $L[] = 'DATASET NAME ramlab.';
        $L[] = 'COMPUTE rl_k = 1.';
        $L[] = 'AGGREGATE /OUTFILE=* MODE=ADDVARIABLES /BREAK=rl_k /rl_n=N /rl_sum=SUM(payoff).';
        $L[] = sprintf('COMPUTE rl_control = (rl_n = %d) AND (ABS(rl_sum - %s) < 0.005).', $t['n_rows'], self::num($t['sum_payoff']));
        $L[] = "VALUE LABELS rl_control 1 'Coincide con RAM LAB' 0 'NO coincide: revise el archivo'.";
        $L[] = 'FREQUENCIES VARIABLES=rl_control.';
        $L[] = 'DESCRIPTIVES VARIABLES=payoff /STATISTICS=MEAN SUM.';
        $L[] = 'DELETE VARIABLES rl_k rl_n rl_sum rl_control.';
        $L[] = '';
        return implode("\n", $L) . "\n";
    }

    public static function r(Dataset $d, string $csvName = 'datos.csv'): string
    {
        $t = $d->provenance['totals'];
        $classes = [];
        foreach ($d->dictionary as $v) {
            $classes[] = '  ' . self::rName($v['code']) . ' = "' . ($v['type']['kind'] === 'numeric' ? 'numeric' : 'character') . '"';
        }
        $L = [];
        $L[] = '# RAM LAB · lectura de ' . $csvName . ' en R';
        $L[] = '# Experimento: ' . self::flat($d->provenance['experiment']['title']) . ' (id ' . $d->provenance['experiment']['id'] . ')';
        $L[] = '# Propósito: ' . ($d->provenance['purpose'] === 'research' ? 'investigación' : 'docencia') . ' · Generado: ' . $d->provenance['generated_at_utc'];
        $L[] = '# Uso: setwd() a la carpeta descomprimida y luego source("leer_en_r.R", encoding = "UTF-8")';
        $L[] = '# Solo usa R base; no requiere paquetes.';
        $L[] = '';
        $L[] = 'tipos <- c(';
        $L[] = implode(",\n", $classes);
        $L[] = ')';
        $L[] = 'datos <- read.csv("' . $csvName . '", fileEncoding = "UTF-8-BOM", colClasses = tipos,';
        $L[] = '                  na.strings = "", check.names = FALSE, stringsAsFactors = FALSE)';
        $L[] = '';
        $L[] = '# Control de integridad: debe coincidir con el panel de RAM LAB y con procedencia.json';
        $L[] = sprintf('stopifnot(nrow(datos) == %d,', $t['n_rows']);
        $L[] = sprintf('          length(unique(paste(datos$session, datos$participant))) == %d,', $t['n_participants']);
        $L[] = sprintf('          abs(sum(datos$payoff, na.rm = TRUE) - %s) < 0.005)', self::num($t['sum_payoff']));
        $L[] = 'cat("Control superado:", nrow(datos), "filas;", sum(datos$payoff, na.rm = TRUE), "de pago total\n")';
        $L[] = 'print(aggregate(payoff ~ condition, data = datos, FUN = function(x) c(n = length(x), media = mean(x), suma = sum(x))))';
        $L[] = '';
        $L[] = '# Variables con valores codificados, como factores con etiqueta (se conserva el código en *_cod)';
        foreach ($d->dictionary as $v) {
            if (empty($v['values']) || count($v['values']) > 30) {
                continue;
            }
            $keys = array_keys($v['values']);
            $num = $v['type']['kind'] === 'numeric';
            $levels = implode(', ', array_map(static fn ($k) => $num && is_numeric((string) $k) ? (string) $k : self::rStr((string) $k), $keys));
            $labs = implode(', ', array_map(static fn ($l) => self::rStr(self::flat((string) $l)), array_values($v['values'])));
            $c = $v['code'];
            $L[] = 'datos[["' . $c . '_cod"]] <- datos[["' . $c . '"]]';
            $L[] = 'datos[["' . $c . '"]] <- factor(datos[["' . $c . '"]], levels = c(' . $levels . '), labels = c(' . $labs . '))';
        }
        $L[] = 'datos$condition <- factor(datos$condition)';
        $L[] = '# Etiquetas de variable (las muestra View() y las usan paquetes como labelled o haven)';
        foreach ($d->dictionary as $v) {
            $L[] = 'attr(datos[["' . $v['code'] . '"]], "label") <- ' . self::rStr(self::flat($v['label']));
        }
        $L[] = '';
        $L[] = 'str(datos)';
        $L[] = '';
        return implode("\n", $L) . "\n";
    }

    private static function spssFormat(array $type): string
    {
        if ($type['kind'] === 'numeric') {
            return $type['integer'] ? 'F10.0' : 'F14.4';
        }
        return 'A' . max(1, min(32767, (int) $type['width'] * 2));
    }

    private static function q(string $s): string
    {
        return "'" . str_replace("'", "''", $s) . "'";
    }

    private static function rStr(string $s): string
    {
        return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $s) . '"';
    }

    private static function rName(string $s): string
    {
        return preg_match('/^[A-Za-z.][A-Za-z0-9._]*$/', $s) ? $s : '`' . $s . '`';
    }

    private static function flat(string $s): string
    {
        return trim(preg_replace('/\s+/', ' ', $s) ?? '');
    }

    private static function num(float|int $x): string
    {
        return rtrim(rtrim(number_format((float) $x, 4, '.', ''), '0'), '.');
    }
}
