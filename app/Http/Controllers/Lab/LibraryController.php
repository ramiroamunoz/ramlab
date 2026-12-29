<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Lab;

use RamLab\Core\HttpException;
use RamLab\Core\Markdown;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Engine\Registry;
use RamLab\Http\Controllers\Controller;

final class LibraryController extends Controller
{
    public function index(Request $r): Response
    {
        $cats = $this->db()->all('SELECT * FROM game_categories ORDER BY sort_order');
        $games = $this->db()->all("SELECT g.*, c.code AS cat_code FROM games g JOIN game_categories c ON c.id = g.category_id WHERE g.status = 'enabled' ORDER BY c.sort_order, g.catalog_no IS NULL, g.catalog_no, g.title");
        $byCat = [];
        foreach ($games as $g) {
            $byCat[$g['cat_code']][] = $g;
        }
        return $this->view('lab/library', ['cats' => $cats, 'byCat' => $byCat]);
    }

    public function show(Request $r): Response
    {
        $key = (string) $r->param('key');
        $g = $this->db()->one("SELECT g.*, c.name AS category, c.code AS cat_code FROM games g JOIN game_categories c ON c.id = g.category_id WHERE g.game_key = ? AND g.status = 'enabled'", [$key])
            ?? throw new HttpException(404, 'Juego no encontrado.');
        $file = Registry::gamesDir() . '/' . basename($g['module_key']) . '/docs/ficha-' . basename($key) . '.md';
        $ficha = is_file($file) ? Markdown::render((string) file_get_contents($file)) : '<p>La ficha de este juego está en preparación.</p>';
        $manifest = Registry::manifest($g['module_key']);
        $designs = array_values(array_filter(\RamLab\Services\DesignLibrary::all(), static fn ($d) => $d['game'] === $key));
        return $this->view('lab/game', ['game' => $g, 'ficha' => $ficha, 'manifest' => $manifest, 'designs' => $designs]);
    }
}
