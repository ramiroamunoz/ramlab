<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Lab;

use RamLab\Core\Audit;
use RamLab\Core\Auth;
use RamLab\Core\HttpException;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Http\Controllers\Controller;
use RamLab\Services\DesignLibrary;

/** Diseños: los de la biblioteca de RAM LAB y los que guardan y comparten los docentes. */
final class DesignsController extends Controller
{
    private function lib(): DesignLibrary
    {
        return new DesignLibrary($this->db());
    }

    /** Diseño por clave: «u{id}» para los de docentes; cualquier otra para los de la biblioteca. */
    private function find(string $key): array
    {
        if (preg_match('/^u\d+$/', $key)) {
            $d = $this->lib()->userDesign($key, (int) Auth::id(), Auth::hasRole('admin'));
        } else {
            $d = DesignLibrary::get($key);
        }
        return $this->lib()->withGames([$d])[0] ?? throw new HttpException(404, 'El juego de este diseño no está habilitado.');
    }

    public function index(Request $r): Response
    {
        $users = $this->lib()->withGames($this->lib()->userDesigns((int) Auth::id()));
        $uid = (int) Auth::id();
        return $this->view('lab/designs', [
            'designs' => $this->lib()->catalog(),
            'mine' => array_values(array_filter($users, static fn ($d) => $d['owner_id'] === $uid)),
            'shared' => array_values(array_filter($users, static fn ($d) => $d['owner_id'] !== $uid)),
        ]);
    }

    public function show(Request $r): Response
    {
        $d = $this->find((string) $r->param('key'));
        $canManage = !empty($d['user']) && ($d['owner_id'] === (int) Auth::id() || Auth::hasRole('admin'));
        return $this->view('lab/design', ['d' => $d, 'canManage' => $canManage]);
    }

    public function use(Request $r): Response
    {
        $key = (string) $r->param('key');
        $d = $this->find($key);
        [$id, $errors] = $this->lib()->instantiateDesign($d, (int) Auth::id(), Auth::hasAnyRole(['investigador']), (string) $r->input('title', ''));
        if (!$id) {
            Session::flash('error', 'No se pudo crear el experimento: ' . implode(' ', $errors));
            return Response::redirect('lab/disenos/' . rawurlencode($key));
        }
        if (!empty($d['user'])) {
            $this->lib()->countUse($d['id']);
        }
        Audit::log('experimento_desde_diseno', 'experiment', $id, null, ['design' => $key]);
        Session::flash('ok', 'Experimento creado a partir del diseño, con sus condiciones. Revíselo y abra una sesión cuando esté listo.');
        return Response::redirect("lab/experimentos/$id");
    }

    /** Guarda un experimento propio como diseño. */
    public function store(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        [$id, $errors] = $this->lib()->saveFromExperiment((int) $e['id'], (int) Auth::id(), $r->all());
        if (!$id) {
            Session::flash('error', 'No se pudo guardar el diseño: ' . implode(' ', $errors));
            return Response::redirect("lab/experimentos/{$e['id']}");
        }
        Audit::log('diseno_guardado', 'user_design', $id, null, ['experiment' => (int) $e['id'], 'visibility' => $r->input('visibility')]);
        Session::flash('ok', $r->input('visibility') === 'shared' ? 'Diseño guardado y compartido con los demás docentes.' : 'Diseño guardado. Solo usted puede verlo; puede compartirlo cuando quiera.');
        return Response::redirect("lab/disenos/u$id");
    }

    private function owned(string $key): array
    {
        $d = $this->lib()->userDesign($key, (int) Auth::id(), Auth::hasRole('admin'));
        if ($d['owner_id'] !== (int) Auth::id() && !Auth::hasRole('admin')) {
            throw new HttpException(403, 'Solo quien creó el diseño puede modificarlo.');
        }
        return $d;
    }

    public function visibility(Request $r): Response
    {
        $d = $this->owned((string) $r->param('key'));
        $v = $r->input('visibility') === 'shared' ? 'shared' : 'private';
        $this->lib()->setVisibility($d['id'], $v);
        Audit::log('diseno_visibilidad', 'user_design', $d['id'], null, ['visibility' => $v]);
        Session::flash('ok', $v === 'shared' ? 'El diseño ahora es visible para los demás docentes.' : 'El diseño ahora es privado.');
        return Response::redirect('lab/disenos/' . $d['key']);
    }

    public function delete(Request $r): Response
    {
        $d = $this->owned((string) $r->param('key'));
        $this->lib()->deleteUserDesign($d['id']);
        Audit::log('diseno_eliminado', 'user_design', $d['id']);
        Session::flash('ok', 'Diseño eliminado. Los experimentos creados con él no cambian.');
        return Response::redirect('lab/disenos');
    }
}
