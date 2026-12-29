<?php
declare(strict_types=1);

namespace RamLab\Core;

/**
 * Autoloader PSR-4 mínimo. Evita depender de Composer en el servidor.
 *  RamLab\           -> app/
 *  RamLab\Games\X\   -> games/<x en snake_case>/
 */
final class Autoloader
{
    public static function register(string $root): void
    {
        spl_autoload_register(static function (string $class) use ($root): void {
            if (str_starts_with($class, 'RamLab\\Games\\')) {
                $rest  = substr($class, strlen('RamLab\\Games\\'));
                $parts = explode('\\', $rest);
                $dir   = strtolower((string) preg_replace('/(?<!^)[A-Z]/', '_$0', array_shift($parts)));
                $file  = $root . '/games/' . $dir . '/' . implode('/', $parts) . '.php';
            } elseif (str_starts_with($class, 'RamLab\\')) {
                $file = $root . '/app/' . str_replace('\\', '/', substr($class, strlen('RamLab\\'))) . '.php';
            } else {
                return;
            }
            if (is_file($file)) {
                require $file;
            }
        });
    }
}
