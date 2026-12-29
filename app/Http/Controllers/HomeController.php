<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers;

use RamLab\Core\Auth;
use RamLab\Core\Request;
use RamLab\Core\Response;

final class HomeController extends Controller
{
    public function index(Request $r): Response
    {
        if (Auth::check()) {
            return Response::redirect('lab');
        }
        $cats = $this->db()->all('SELECT code, name FROM game_categories ORDER BY sort_order');
        $games = $this->db()->all("SELECT g.title, g.summary, g.type, g.icon, g.catalog_no, c.code AS cat_code FROM games g JOIN game_categories c ON c.id = g.category_id
            WHERE g.status = 'enabled' ORDER BY c.sort_order, g.catalog_no IS NULL, g.catalog_no, g.title");
        $byCat = [];
        foreach ($games as $g) {
            $byCat[$g['cat_code']][] = $g;
        }
        return $this->view('home', ['cats' => $cats, 'byCat' => $byCat, 'total' => count($games)]);
    }
}
