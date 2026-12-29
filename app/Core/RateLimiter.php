<?php
declare(strict_types=1);

namespace RamLab\Core;

/** Limitador por clave en base de datos (no requiere Redis ni APCu). */
final class RateLimiter
{
    public static function tooMany(string $key, int $max, int $windowSeconds): bool
    {
        $db = App::db();
        $row = $db->one('SELECT hits, window_start FROM rate_limits WHERE rl_key = ?', [$key]);
        $now = time();
        if (!$row || $now - strtotime($row['window_start'] . ' UTC') > $windowSeconds) {
            return false;
        }
        return (int) $row['hits'] >= $max;
    }

    public static function hit(string $key, int $windowSeconds): void
    {
        $db = App::db();
        $row = $db->one('SELECT hits, window_start FROM rate_limits WHERE rl_key = ?', [$key]);
        $now = $db->now();
        if (!$row) {
            $db->insert('rate_limits', ['rl_key' => $key, 'hits' => 1, 'window_start' => $now]);
        } elseif (time() - strtotime($row['window_start'] . ' UTC') > $windowSeconds) {
            $db->update('rate_limits', ['hits' => 1, 'window_start' => $now], 'rl_key = ?', [$key]);
        } else {
            $db->run('UPDATE rate_limits SET hits = hits + 1 WHERE rl_key = ?', [$key]);
        }
    }

    public static function clear(string $key): void
    {
        App::db()->run('DELETE FROM rate_limits WHERE rl_key = ?', [$key]);
    }
}
