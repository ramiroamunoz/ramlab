<?php
declare(strict_types=1);

namespace RamLab\Core;

/**
 * Enrutador por método y patrón. Los parámetros se escriben {nombre}
 * y solo admiten [A-Za-z0-9_-]. Cada ruta declara su lista de middleware.
 */
final class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler, array $mw = []): void
    {
        $this->add('GET', $pattern, $handler, $mw);
    }

    public function post(string $pattern, array $handler, array $mw = []): void
    {
        $this->add('POST', $pattern, $handler, $mw);
    }

    private function add(string $method, string $pattern, array $handler, array $mw): void
    {
        $regex = '#^' . preg_replace('#\{([a-z_]+)\}#', '(?P<$1>[A-Za-z0-9_-]+)', rtrim($pattern, '/') ?: '/') . '$#';
        $this->routes[] = compact('method', 'regex', 'handler', 'mw');
    }

    public function dispatch(Request $r): Response
    {
        $allowed = false;
        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $r->path, $m)) {
                continue;
            }
            $allowed = true;
            if ($route['method'] !== $r->method) {
                continue;
            }
            $r->params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            foreach ($route['mw'] as $mw) {
                $res = Middleware::run($mw, $r);
                if ($res instanceof Response) {
                    return $res;
                }
            }
            [$class, $method] = $route['handler'];
            return (new $class())->$method($r);
        }
        throw new HttpException($allowed ? 405 : 404);
    }
}
