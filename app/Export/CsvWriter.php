<?php
declare(strict_types=1);

namespace RamLab\Export;

/**
 * CSV en UTF-8 con BOM (Excel lo abre con acentos correctos), separador coma
 * y punto decimal: SPSS, Jamovi y R lo leen sin conversión.
 */
final class CsvWriter
{
    public static function toString(array $rows, array $columns): string
    {
        $fh = fopen('php://temp', 'w+');
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, $columns, ',', '"', '');
        foreach ($rows as $row) {
            $line = [];
            foreach ($columns as $c) {
                $v = $row[$c] ?? '';
                if (is_bool($v)) {
                    $v = $v ? 1 : 0;
                } elseif (is_float($v)) {
                    $v = rtrim(rtrim(number_format($v, 6, '.', ''), '0'), '.');
                }
                // Evita la inyección de fórmulas al abrir en hojas de cálculo.
                if (is_string($v) && $v !== '' && in_array($v[0], ['=', '+', '-', '@'], true) && !is_numeric($v)) {
                    $v = "'" . $v;
                }
                $line[] = $v ?? '';
            }
            fputcsv($fh, $line, ',', '"', '');
        }
        rewind($fh);
        $out = (string) stream_get_contents($fh);
        fclose($fh);
        return $out;
    }
}
