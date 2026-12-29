<?php
declare(strict_types=1);

namespace RamLab\Core;

/**
 * Middleware disponibles:
 *  auth            sesión iniciada
 *  role:a,b        uno de los roles indicados (el administrador pasa siempre)
 *  csrf            token CSRF válido en POST
 *  guest           solo sin sesión
 */
final class Middleware
{
    public static function run(string $spec, Request $r): ?Response
    {
        [$name, $arg] = array_pad(explode(':', $spec, 2), 2, '');
        switch ($name) {
            case 'auth':
                if (!Auth::check()) {
                    if ($r->wantsJson()) {
                        throw new HttpException(401, 'Sesión no iniciada.');
                    }
                    Session::put('_intended', $r->path);
                    return Response::redirect('login');
                }
                return null;
            case 'guest':
                return Auth::check() ? Response::redirect('lab') : null;
            case 'role':
                $roles = array_filter(explode(',', $arg));
                if (!Auth::hasAnyRole($roles)) {
                    Audit::log('acceso_denegado', 'ruta', null, null, ['path' => $r->path]);
                    throw new HttpException(403);
                }
                return null;
            case 'csrf':
                if ($r->method === 'POST') {
                    Csrf::check($r);
                }
                return null;
        }
        throw new HttpException(500, "Middleware desconocido: $name");
    }
}
