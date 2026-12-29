<?php
declare(strict_types=1);

namespace RamLab\Core;

use Throwable;

final class App
{
    private static string $root = '';
    private static array $config = [];
    private static ?Database $db = null;
    private static string $basePath = '';

    public static function boot(string $root): void
    {
        self::$root = $root;
        require_once $root . '/app/Core/helpers.php';
        $app = require $root . '/config/app.php';
        $local = is_file($root . '/config/local.php') ? require $root . '/config/local.php' : [];
        self::$config = array_replace_recursive($app, $local);
        date_default_timezone_set(self::$config['timezone'] ?? 'America/La_Paz');
        $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        self::$basePath = rtrim($script === '/' || $script === '.' ? '' : $script, '/');
        if (str_ends_with(self::$basePath, '/install')) {
            self::$basePath = substr(self::$basePath, 0, -8);
        }
    }

    public static function installed(): bool
    {
        return is_file(self::$root . '/config/local.php') && is_file(self::$root . '/storage/installed.lock');
    }

    public static function root(): string
    {
        return self::$root;
    }

    public static function config(string $key, mixed $default = null): mixed
    {
        $v = self::$config;
        foreach (explode('.', $key) as $k) {
            if (!is_array($v) || !array_key_exists($k, $v)) {
                return $default;
            }
            $v = $v[$k];
        }
        return $v;
    }

    public static function db(): Database
    {
        return self::$db ??= new Database(self::config('db'));
    }

    public static function setDb(Database $db): void
    {
        self::$db = $db;
    }

    public static function basePath(): string
    {
        return self::$basePath;
    }

    public static function baseUrl(): string
    {
        return self::$basePath;
    }

    public static function handle(): void
    {
        try {
            Session::start();
            $request = Request::capture(self::$basePath);
            if (self::schemaPending() && !preg_match('#^/(login|logout|admin/sistema|assets)#', $request->path)) {
                $response = Auth::hasRole('admin')
                    ? Response::redirect('admin/sistema')
                    : ($request->wantsJson()
                        ? Response::json(['ok' => false, 'error' => 'RAM LAB se está actualizando. Intente en unos minutos.'], 503)
                        : Response::html(View::render('errors/maintenance', ['user' => null, 'flash' => []], 'layouts/bare'), 503));
                $response->send();
                return;
            }
            $router = new Router();
            (require self::$root . '/app/Http/routes.php')($router);
            $response = $router->dispatch($request);
        } catch (HttpException $e) {
            $response = self::error($e->status, $e->getMessage(), $request ?? null);
        } catch (Throwable $e) {
            self::logError($e);
            $msg = self::config('debug') ? $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine() : 'Ocurrió un error inesperado. El incidente quedó registrado.';
            $response = self::error(500, $msg, $request ?? null);
        }
        $response->send();
    }

    private static function error(int $status, string $message, ?Request $r): Response
    {
        if ($r && $r->wantsJson()) {
            return Response::json(['ok' => false, 'error' => $message], $status);
        }
        try {
            return Response::html(View::render('errors/error', ['status' => $status, 'message' => $message, 'user' => null, 'flash' => []], 'layouts/bare'), $status);
        } catch (Throwable) {
            return Response::html('<h1>' . $status . '</h1><p>' . e($message) . '</p>', $status);
        }
    }

    /**
     * ¿Hay migraciones sin aplicar? Se consulta la base solo si cambió el último archivo
     * de migración respecto del registrado en storage/cache/schema.txt.
     */
    public static function schemaPending(): bool
    {
        $files = glob(self::$root . '/database/migrations/*.sql') ?: [];
        sort($files);
        $latest = $files ? basename((string) end($files)) : '';
        $cache = self::$root . '/storage/cache/schema.txt';
        if (is_file($cache) && trim((string) file_get_contents($cache)) === $latest) {
            return false;
        }
        $pending = (new Migrator(self::db(), self::$root . '/database/migrations'))->pending();
        if ($pending === []) {
            self::markSchemaCurrent();
            return false;
        }
        return true;
    }

    public static function markSchemaCurrent(): void
    {
        $files = glob(self::$root . '/database/migrations/*.sql') ?: [];
        sort($files);
        @file_put_contents(self::$root . '/storage/cache/schema.txt', $files ? basename((string) end($files)) : '');
    }

    public static function logError(Throwable $e): void
    {
        $line = sprintf("[%s] %s: %s in %s:%d\n%s\n\n", gmdate('c'), $e::class, $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString());
        @file_put_contents(self::$root . '/storage/logs/app-' . gmdate('Y-m') . '.log', $line, FILE_APPEND | LOCK_EX);
    }
}
