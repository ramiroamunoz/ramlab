<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Admin;

use RamLab\Core\Audit;
use RamLab\Core\HttpException;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Engine\Registry;
use RamLab\Http\Controllers\Controller;

final class GamesController extends Controller
{
    public function index(Request $r): Response
    {
        $games = $this->db()->all(
            'SELECT g.*, c.code AS cat_code, c.name AS category,
                    (SELECT semver FROM game_versions v WHERE v.game_id = g.id ORDER BY v.id DESC LIMIT 1) AS semver,
                    (SELECT COUNT(*) FROM game_versions v WHERE v.game_id = g.id) AS versions
             FROM games g JOIN game_categories c ON c.id = g.category_id ORDER BY c.sort_order, g.title'
        );
        $found = count(Registry::manifests());
        return $this->view('admin/games', ['games' => $games, 'modules' => $found]);
    }

    public function sync(Request $r): Response
    {
        $res = Registry::sync($this->db());
        Audit::log('catalogo_sincronizado', 'games', null, null, $res);
        Session::flash('ok', "Catálogo sincronizado: {$res['added']} juegos nuevos, {$res['updated']} actualizados.");
        return Response::redirect('admin/juegos');
    }

    public function toggle(Request $r): Response
    {
        $g = $this->db()->one('SELECT id, status, title FROM games WHERE id = ?', [(int) $r->param('id')]) ?? throw new HttpException(404);
        $new = $g['status'] === 'enabled' ? 'disabled' : 'enabled';
        $this->db()->update('games', ['status' => $new, 'updated_at' => $this->db()->now()], 'id = ?', [$g['id']]);
        Audit::log('juego_estado', 'game', (int) $g['id'], ['status' => $g['status']], ['status' => $new]);
        Session::flash('ok', "«{$g['title']}» " . ($new === 'enabled' ? 'habilitado.' : 'deshabilitado. Los experimentos existentes no se ven afectados.'));
        return Response::redirect('admin/juegos');
    }
}
