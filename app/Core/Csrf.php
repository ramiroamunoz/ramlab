<?php
declare(strict_types=1);

namespace RamLab\Core;

final class Csrf
{
    public static function token(): string
    {
        $t = Session::get('_csrf');
        if (!is_string($t) || strlen($t) !== 64) {
            $t = bin2hex(random_bytes(32));
            Session::put('_csrf', $t);
        }
        return $t;
    }

    public static function check(Request $r): void
    {
        $sent = $r->header('X-CSRF-Token') ?? (string) $r->input('_csrf', '');
        if (!is_string($sent) || !hash_equals(self::token(), $sent)) {
            throw new HttpException(419);
        }
    }
}
