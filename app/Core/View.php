<?php
declare(strict_types=1);

namespace RamLab\Core;

/** Plantillas PHP simples con layout. */
final class View
{
    private static array $shared = [];

    /** Una plantilla puede fijar variables del layout: título, scripts, estilos. */
    public static function set(string $key, mixed $value): void
    {
        self::$shared[$key] = $value;
    }

    public static function render(string $template, array $data = [], ?string $layout = 'layouts/app'): string
    {
        self::$shared = [];
        $content = self::partial($template, $data);
        if ($layout === null) {
            return $content;
        }
        return self::partial($layout, self::$shared + $data + ['content' => $content]);
    }

    public static function partial(string $template, array $data = []): string
    {
        $file = self::resolve($template);
        if (!is_file($file)) {
            throw new HttpException(500, "Vista no encontrada: $template");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        include $file;
        return (string) ob_get_clean();
    }

    /** "games/ultimatum::results" busca en la carpeta del juego. */
    private static function resolve(string $template): string
    {
        if (str_contains($template, '::')) {
            [$ns, $name] = explode('::', $template, 2);
            return App::root() . '/' . $ns . '/views/' . $name . '.php';
        }
        return App::root() . '/app/Views/' . $template . '.php';
    }

    public static function page(string $template, array $data = [], int $status = 200): Response
    {
        $data['flash'] = Session::pullFlash();
        $data['user'] = Auth::user();
        $html = self::render($template, $data);
        Session::clearOld();
        return Response::html($html, $status);
    }
}
