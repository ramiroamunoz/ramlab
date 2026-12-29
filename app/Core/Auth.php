<?php
declare(strict_types=1);

namespace RamLab\Core;

final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            $id = Session::get('uid');
            if ($id) {
                $u = App::db()->one('SELECT id, name, email, status FROM users WHERE id = ?', [$id]);
                if ($u && $u['status'] === 'active') {
                    $u['roles'] = array_column(App::db()->all(
                        'SELECT r.slug FROM roles r JOIN role_user ru ON ru.role_id = r.id WHERE ru.user_id = ?',
                        [$id]
                    ), 'slug');
                    self::$user = $u;
                } else {
                    Session::forget('uid');
                }
            }
        }
        return self::$user;
    }

    public static function id(): ?int
    {
        return isset(self::user()['id']) ? (int) self::user()['id'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function hasRole(string $role): bool
    {
        return in_array($role, self::user()['roles'] ?? [], true);
    }

    public static function hasAnyRole(array $roles): bool
    {
        if (self::hasRole('admin')) {
            return true;
        }
        foreach ($roles as $r) {
            if (self::hasRole($r)) {
                return true;
            }
        }
        return false;
    }

    public static function attempt(string $email, string $password): bool
    {
        $u = App::db()->one('SELECT id, password_hash, status FROM users WHERE email = ?', [mb_strtolower(trim($email))]);
        // Verificación con costo constante aunque el usuario no exista.
        $hash = $u['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
        $ok = password_verify($password, $hash) && $u && $u['status'] === 'active';
        if (!$ok) {
            return false;
        }
        if (password_needs_rehash($u['password_hash'], self::algo())) {
            App::db()->update('users', ['password_hash' => self::hash($password)], 'id = ?', [$u['id']]);
        }
        Session::regenerate();
        Session::put('uid', (int) $u['id']);
        App::db()->update('users', ['last_login_at' => App::db()->now()], 'id = ?', [$u['id']]);
        self::$loaded = false;
        return true;
    }

    public static function logout(): void
    {
        Session::destroy();
        self::$user = null;
    }

    public static function algo(): string|int
    {
        return defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
    }

    public static function hash(string $password): string
    {
        return password_hash($password, self::algo());
    }
}
