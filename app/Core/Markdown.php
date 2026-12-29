<?php
declare(strict_types=1);

namespace RamLab\Core;

/**
 * Conversor Markdown mínimo y seguro para las fichas de juego.
 * Admite: #..####, párrafos, listas (- y 1.), **negrita**, *cursiva*, `código`,
 * [texto](https://...), tablas simples con |, y separadores ---.
 * Escapa todo el HTML de origen antes de dar formato.
 */
final class Markdown
{
    public static function render(string $md): string
    {
        $lines = preg_split('/\R/', $md) ?: [];
        $html = '';
        $para = [];
        $list = null;
        $table = [];
        $flushPara = function () use (&$para, &$html): void {
            if ($para) {
                $html .= '<p>' . self::inline(implode(' ', $para)) . "</p>\n";
                $para = [];
            }
        };
        $flushList = function () use (&$list, &$html): void {
            if ($list) {
                $html .= "<{$list['tag']}>" . implode('', array_map(fn ($i) => '<li>' . self::inline($i) . '</li>', $list['items'])) . "</{$list['tag']}>\n";
                $list = null;
            }
        };
        $flushTable = function () use (&$table, &$html): void {
            if (count($table) >= 2) {
                $rows = array_map(fn ($l) => array_map('trim', explode('|', trim($l, " |"))), $table);
                $head = array_shift($rows);
                array_shift($rows);
                $html .= '<div class="table-wrap"><table><thead><tr>' . implode('', array_map(fn ($c) => '<th>' . self::inline($c) . '</th>', $head)) . '</tr></thead><tbody>';
                foreach ($rows as $r) {
                    $html .= '<tr>' . implode('', array_map(fn ($c) => '<td>' . self::inline($c) . '</td>', $r)) . '</tr>';
                }
                $html .= "</tbody></table></div>\n";
            }
            $table = [];
        };
        foreach ($lines as $line) {
            $t = rtrim($line);
            if (str_starts_with(ltrim($t), '|')) {
                $flushPara();
                $flushList();
                $table[] = $t;
                continue;
            }
            $flushTable();
            if ($t === '') {
                $flushPara();
                $flushList();
            } elseif (preg_match('/^(#{1,4})\s+(.*)$/', $t, $m)) {
                $flushPara();
                $flushList();
                $lvl = strlen($m[1]) + 1;
                $html .= "<h$lvl>" . self::inline($m[2]) . "</h$lvl>\n";
            } elseif ($t === '---') {
                $flushPara();
                $flushList();
                $html .= "<hr>\n";
            } elseif (preg_match('/^\s*[-*]\s+(.*)$/', $t, $m)) {
                $flushPara();
                if ($list && $list['tag'] !== 'ul') {
                    $flushList();
                }
                $list ??= ['tag' => 'ul', 'items' => []];
                $list['items'][] = $m[1];
            } elseif (preg_match('/^\s*\d+\.\s+(.*)$/', $t, $m)) {
                $flushPara();
                if ($list && $list['tag'] !== 'ol') {
                    $flushList();
                }
                $list ??= ['tag' => 'ol', 'items' => []];
                $list['items'][] = $m[1];
            } elseif ($list && preg_match('/^\s{2,}(.*)$/', $t, $m)) {
                $list['items'][count($list['items']) - 1] .= ' ' . $m[1];
            } else {
                $flushList();
                $para[] = $t;
            }
        }
        $flushTable();
        $flushPara();
        $flushList();
        return $html;
    }

    private static function inline(string $s): string
    {
        $s = htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $s = preg_replace('/`([^`]+)`/', '<code>$1</code>', $s) ?? $s;
        $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s) ?? $s;
        $s = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/', '<em>$1</em>', $s) ?? $s;
        $s = preg_replace('/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/', '<a href="$2" target="_blank" rel="noopener">$1</a>', $s) ?? $s;
        $s = preg_replace('/(?<!href=")(https:\/\/doi\.org\/[^\s<]+)/', '<a href="$1" target="_blank" rel="noopener">$1</a>', $s) ?? $s;
        return $s;
    }
}
