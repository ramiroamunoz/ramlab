<?php
declare(strict_types=1);

namespace RamLab\Export;

use ZipArchive;

/**
 * Libro XLSX (Office Open XML) sin dependencias externas: solo ZipArchive, que el hosting
 * compartido incluye. Los números se guardan como celdas numéricas y el texto como cadenas
 * en línea, de modo que Excel, LibreOffice, SPSS, Jamovi y R (readxl) leen los tipos
 * correctos sin conversión. La primera fila de cada hoja lleva los nombres de variable,
 * queda fija y con filtro.
 */
final class XlsxWriter
{
    /** @var list<array{name:string, columns:list<string>, rows:list<array>}> */
    private array $sheets = [];

    public function addSheet(string $name, array $columns, array $rows): self
    {
        $name = mb_substr(preg_replace('/[\\\\\/\?\*\[\]:]/', ' ', $name) ?? 'Hoja', 0, 31);
        $this->sheets[] = ['name' => $name, 'columns' => array_values($columns), 'rows' => $rows];
        return $this;
    }

    public function toString(): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('No se pudo crear el archivo XLSX.');
        }
        $n = count($this->sheets);
        $zip->addFromString('[Content_Types].xml', $this->contentTypes($n));
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '</Relationships>');
        $zip->addFromString('docProps/core.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:creator>RAM LAB</dc:creator><dcterms:created xsi:type="dcterms:W3CDTF">' . gmdate('Y-m-d\TH:i:s\Z') . '</dcterms:created></cp:coreProperties>');
        $sheetsXml = '';
        $rels = '';
        foreach ($this->sheets as $i => $s) {
            $id = $i + 1;
            $sheetsXml .= '<sheet name="' . $this->x($s['name']) . '" sheetId="' . $id . '" r:id="rId' . $id . '"/>';
            $rels .= '<Relationship Id="rId' . $id . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $id . '.xml"/>';
            $zip->addFromString("xl/worksheets/sheet$id.xml", $this->sheetXml($s));
        }
        $rels .= '<Relationship Id="rId' . ($n + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $sheetsXml . '</sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $rels . '</Relationships>');
        // Estilo 1: encabezado en negrita sobre gris claro.
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE4E8EE"/><bgColor indexed="64"/></patternFill></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>');
        $zip->close();
        $out = (string) file_get_contents($tmp);
        @unlink($tmp);
        return $out;
    }

    private function sheetXml(array $s): string
    {
        $cols = $s['columns'];
        $last = $this->col(max(1, count($cols)) - 1);
        $rowsXml = '<row r="1">';
        foreach ($cols as $c => $name) {
            $rowsXml .= '<c r="' . $this->col($c) . '1" t="inlineStr" s="1"><is><t>' . $this->x((string) $name) . '</t></is></c>';
        }
        $rowsXml .= '</row>';
        $r = 1;
        foreach ($s['rows'] as $row) {
            $r++;
            $rowsXml .= '<row r="' . $r . '">';
            foreach ($cols as $c => $name) {
                $v = $row[$name] ?? null;
                if ($v === null || $v === '') {
                    continue;
                }
                $ref = $this->col($c) . $r;
                if (is_bool($v)) {
                    $v = (int) $v;
                }
                if (is_int($v) || is_float($v)) {
                    $rowsXml .= '<c r="' . $ref . '"><v>' . (is_float($v) ? rtrim(rtrim(sprintf('%.10F', $v), '0'), '.') : $v) . '</v></c>';
                } else {
                    $rowsXml .= '<c r="' . $ref . '" t="inlineStr"><is><t xml:space="preserve">' . $this->x((string) $v) . '</t></is></c>';
                }
            }
            $rowsXml .= '</row>';
        }
        $widths = '';
        foreach ($cols as $c => $name) {
            $w = min(60, max(8, mb_strlen((string) $name) + 2));
            $widths .= '<col min="' . ($c + 1) . '" max="' . ($c + 1) . '" width="' . $w . '" customWidth="1"/>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<cols>' . $widths . '</cols>'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . ($r > 1 ? '<autoFilter ref="A1:' . $last . $r . '"/>' : '')
            . '</worksheet>';
    }

    private function contentTypes(int $n): string
    {
        $over = '';
        for ($i = 1; $i <= $n; $i++) {
            $over .= '<Override PartName="/xl/worksheets/sheet' . $i . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
            . $over . '</Types>';
    }

    private function col(int $i): string
    {
        $s = '';
        for ($i++; $i > 0; $i = intdiv($i - 1, 26)) {
            $s = chr(65 + ($i - 1) % 26) . $s;
        }
        return $s;
    }

    private function x(string $s): string
    {
        // Quita caracteres de control que el XML no admite.
        $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $s) ?? '';
        return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
