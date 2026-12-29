<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers;

use RamLab\Core\App;
use RamLab\Core\Auth;
use RamLab\Core\Database;
use RamLab\Core\HttpException;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Core\View;

abstract class Controller
{
    protected function db(): Database
    {
        return App::db();
    }

    protected function view(string $template, array $data = [], int $status = 200): Response
    {
        return View::page($template, $data, $status);
    }

    protected function back(string $to, array $errors = [], array $old = []): Response
    {
        if ($errors) {
            Session::put('_errors', $errors);
            Session::setOld($old);
        }
        return Response::redirect($to);
    }

    protected function errors(): array
    {
        $e = Session::get('_errors', []);
        Session::forget('_errors');
        return $e;
    }

    /** Experimento visible para el usuario actual (propio, o cualquiera si es administrador). */
    protected function experiment(int|string|null $id): array
    {
        $e = $this->db()->one('SELECT * FROM experiments WHERE id = ?', [(int) $id]);
        if (!$e || ((int) $e['owner_id'] !== Auth::id() && !Auth::hasRole('admin'))) {
            throw new HttpException(404, 'Experimento no encontrado.');
        }
        return $e;
    }

    protected function session(int|string|null $id): array
    {
        $s = $this->db()->one('SELECT * FROM sessions WHERE id = ?', [(int) $id]);
        if (!$s) {
            throw new HttpException(404, 'Sesión no encontrada.');
        }
        $s['experiment'] = $this->experiment($s['experiment_id']);
        return $s;
    }
}
