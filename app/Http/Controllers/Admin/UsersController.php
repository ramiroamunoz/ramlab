<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Admin;

use RamLab\Core\Audit;
use RamLab\Core\Auth;
use RamLab\Core\HttpException;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Core\Validator;
use RamLab\Http\Controllers\Controller;
use RamLab\Services\SessionService;

final class UsersController extends Controller
{
    public function index(Request $r): Response
    {
        $users = $this->db()->all(
            "SELECT u.*, GROUP_CONCAT(r.slug ORDER BY r.id) AS roles,
                    (SELECT COUNT(*) FROM experiments e WHERE e.owner_id = u.id) AS experiments
             FROM users u LEFT JOIN role_user ru ON ru.user_id = u.id LEFT JOIN roles r ON r.id = ru.role_id
             GROUP BY u.id ORDER BY u.name"
        );
        $roles = $this->db()->all('SELECT * FROM roles ORDER BY id');
        return $this->view('admin/users', ['users' => $users, 'roles' => $roles, 'errors' => $this->errors()]);
    }

    public function store(Request $r): Response
    {
        $data = $r->all();
        $v = new Validator($data, [
            'name' => 'required|max:120',
            'email' => 'required|email|max:190',
            'password' => 'required|min:10|max:200',
            'role' => 'required|in:admin,docente,investigador',
        ], ['name' => 'Nombre', 'email' => 'Correo', 'password' => 'Contraseña inicial', 'role' => 'Rol']);
        $email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        if (!$v->fails() && $this->db()->value('SELECT id FROM users WHERE email = ?', [$email])) {
            $v->errors['email'] = 'Ya existe un usuario con ese correo.';
        }
        if ($v->fails()) {
            return $this->back('admin/usuarios', $v->errors, $data);
        }
        $id = $this->db()->transaction(function () use ($data, $email): int {
            $id = $this->db()->insert('users', [
                'name' => trim($data['name']), 'email' => $email, 'password_hash' => Auth::hash($data['password']),
                'status' => 'active', 'created_at' => $this->db()->now(),
            ]);
            $rid = $this->db()->value('SELECT id FROM roles WHERE slug = ?', [$data['role']]);
            $this->db()->insert('role_user', ['role_id' => $rid, 'user_id' => $id]);
            return $id;
        });
        Audit::log('usuario_creado', 'user', $id, null, ['email' => $email, 'role' => $data['role']]);
        Session::flash('ok', 'Usuario creado. Comunique la contraseña inicial por un canal seguro.');
        return Response::redirect('admin/usuarios');
    }

    public function toggle(Request $r): Response
    {
        $id = (int) $r->param('id');
        if ($id === Auth::id()) {
            throw new HttpException(422, 'No puede deshabilitar su propia cuenta.');
        }
        $u = $this->db()->one('SELECT id, status FROM users WHERE id = ?', [$id]) ?? throw new HttpException(404);
        $new = $u['status'] === 'active' ? 'disabled' : 'active';
        $this->db()->update('users', ['status' => $new, 'updated_at' => $this->db()->now()], 'id = ?', [$id]);
        Audit::log('usuario_estado', 'user', $id, ['status' => $u['status']], ['status' => $new]);
        Session::flash('ok', $new === 'active' ? 'Usuario habilitado.' : 'Usuario deshabilitado.');
        return Response::redirect('admin/usuarios');
    }

    public function roles(Request $r): Response
    {
        $id = (int) $r->param('id');
        $wanted = array_values(array_intersect((array) $r->input('roles', []), ['admin', 'docente', 'investigador']));
        if ($wanted === []) {
            Session::flash('error', 'Cada usuario necesita al menos un rol.');
            return Response::redirect('admin/usuarios');
        }
        if ($id === Auth::id() && !in_array('admin', $wanted, true)) {
            Session::flash('error', 'No puede quitarse a sí mismo el rol de administrador.');
            return Response::redirect('admin/usuarios');
        }
        $before = array_column($this->db()->all('SELECT r.slug FROM roles r JOIN role_user ru ON ru.role_id = r.id WHERE ru.user_id = ?', [$id]), 'slug');
        $this->db()->transaction(function () use ($id, $wanted): void {
            $this->db()->run('DELETE FROM role_user WHERE user_id = ?', [$id]);
            foreach ($wanted as $slug) {
                $rid = $this->db()->value('SELECT id FROM roles WHERE slug = ?', [$slug]);
                $this->db()->insert('role_user', ['role_id' => $rid, 'user_id' => $id]);
            }
        });
        Audit::log('usuario_roles', 'user', $id, ['roles' => $before], ['roles' => $wanted]);
        Session::flash('ok', 'Roles actualizados.');
        return Response::redirect('admin/usuarios');
    }

    public function resetPassword(Request $r): Response
    {
        $id = (int) $r->param('id');
        $this->db()->one('SELECT id FROM users WHERE id = ?', [$id]) ?? throw new HttpException(404);
        $temp = SessionService::randomCode(4) . '-' . SessionService::randomCode(4) . '-' . SessionService::randomCode(4);
        $this->db()->update('users', ['password_hash' => Auth::hash($temp), 'updated_at' => $this->db()->now()], 'id = ?', [$id]);
        Audit::log('usuario_clave_restablecida', 'user', $id);
        Session::flash('ok', "Contraseña temporal: $temp — se muestra una sola vez. Pida al usuario que la cambie en «Mi cuenta».");
        return Response::redirect('admin/usuarios');
    }
}
