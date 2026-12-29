<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers;

use RamLab\Core\Audit;
use RamLab\Core\Auth;
use RamLab\Core\RateLimiter;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Core\Validator;

final class AuthController extends Controller
{
    public function showLogin(Request $r): Response
    {
        return $this->view('auth/login', ['errors' => $this->errors()]);
    }

    public function login(Request $r): Response
    {
        $email = mb_strtolower(trim((string) $r->input('email', '')));
        $key = 'login:' . $r->ip();
        if (RateLimiter::tooMany($key, 8, 600)) {
            return $this->back('login', ['email' => 'Demasiados intentos fallidos. Espere 10 minutos.'], ['email' => $email]);
        }
        if (!Auth::attempt($email, (string) $r->input('password', ''))) {
            RateLimiter::hit($key, 600);
            Audit::log('login_fallido', 'user', null, null, ['email' => $email]);
            return $this->back('login', ['email' => 'Correo o contraseña incorrectos.'], ['email' => $email]);
        }
        RateLimiter::clear($key);
        Audit::log('login', 'user', Auth::id());
        $to = Session::get('_intended', 'lab');
        Session::forget('_intended');
        return Response::redirect(ltrim((string) $to, '/'));
    }

    public function logout(Request $r): Response
    {
        Audit::log('logout', 'user', Auth::id());
        Auth::logout();
        return Response::redirect('login');
    }

    public function account(Request $r): Response
    {
        return $this->view('auth/account', ['errors' => $this->errors()]);
    }

    public function changePassword(Request $r): Response
    {
        $v = new Validator($r->all(), [
            'current' => 'required',
            'password' => 'required|min:10|max:200',
            'password_confirm' => 'required|same:password',
        ], ['current' => 'Contraseña actual', 'password' => 'Nueva contraseña', 'password_confirm' => 'Confirmación']);
        if ($v->fails()) {
            return $this->back('cuenta', $v->errors);
        }
        $hash = $this->db()->value('SELECT password_hash FROM users WHERE id = ?', [Auth::id()]);
        if (!password_verify((string) $r->input('current'), (string) $hash)) {
            return $this->back('cuenta', ['current' => 'La contraseña actual no es correcta.']);
        }
        $this->db()->update('users', ['password_hash' => Auth::hash((string) $r->input('password')), 'updated_at' => $this->db()->now()], 'id = ?', [Auth::id()]);
        Audit::log('cambio_clave', 'user', Auth::id());
        Session::flash('ok', 'La contraseña se actualizó.');
        return Response::redirect('cuenta');
    }
}
