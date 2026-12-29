<?php
declare(strict_types=1);

use RamLab\Core\App;
use RamLab\Core\Csrf;

/** Escapa texto para HTML (protección XSS). */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL absoluta dentro de la aplicación, respetando la subcarpeta de instalación. */
function url(string $path = ''): string
{
    return App::baseUrl() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = App::root() . '/public/assets/' . ltrim($path, '/');
    $v = is_file($file) ? substr((string) filemtime($file), -6) : '1';
    return url('assets/' . ltrim($path, '/')) . '?v=' . $v;
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

function csrf_token(): string
{
    return Csrf::token();
}

/** Cadenas de interfaz (preparado para inglés en el futuro). */
function t(string $key, array $replace = []): string
{
    static $lang = null;
    if ($lang === null) {
        $file = App::root() . '/lang/es/ui.php';
        $lang = is_file($file) ? require $file : [];
    }
    $text = $lang[$key] ?? $key;
    foreach ($replace as $k => $v) {
        $text = str_replace(':' . $k, (string) $v, $text);
    }
    return $text;
}

function fmt_dt(?string $dt): string
{
    if (!$dt) {
        return '—';
    }
    try {
        $d = new DateTimeImmutable($dt, new DateTimeZone('UTC'));
        return $d->setTimezone(new DateTimeZone(date_default_timezone_get()))->format('d/m/Y H:i');
    } catch (Throwable) {
        return '—';
    }
}

function now_ms(): string
{
    return (new DateTimeImmutable('now'))->format('Y-m-d H:i:s.v');
}

/** Ícono del juego (símbolo del archivo icons.svg). */
function icon(?string $name, string $class = 'ico'): string
{
    $name = preg_replace('/[^a-z-]/', '', (string) $name) ?: 'target';
    return '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"><use href="' . e(asset('img/icons.svg')) . '#i-' . $name . '"></use></svg>';
}

/** Ícono representativo de cada categoría del catálogo. */
function cat_icon(?string $code): string
{
    return icon(['A' => 'matrix', 'B' => 'storefront', 'C' => 'magnifier', 'D' => 'crowd', 'E' => 'tag', 'F' => 'briefcase', 'G' => 'globe'][$code ?? ''] ?? 'target');
}

/** Código visible de un juego en el catálogo: letra de categoría y número (p. ej., B-26). */
function game_code(?string $category, $no): string
{
    return $no ? sprintf('%s-%02d', $category ?? '', (int) $no) : '';
}
