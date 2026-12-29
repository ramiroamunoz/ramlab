<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Lab;

use RamLab\Core\App;
use RamLab\Core\Markdown;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Http\Controllers\Controller;

/** Ayuda: el manual del docente (docs/MANUAL_DOCENTE.md) dentro de la plataforma. */
final class HelpController extends Controller
{
    public function index(Request $r): Response
    {
        $file = App::root() . '/docs/MANUAL_DOCENTE.md';
        $md = is_file($file) ? (string) file_get_contents($file) : "# Manual del docente\n\nEl archivo docs/MANUAL_DOCENTE.md no está en esta instalación.";
        // El título y la firma del archivo van en el encabezado de la página.
        $md = (string) preg_replace('/\A#\s[^\n]*\n+[^\n]*\n+/u', '', $md, 1);
        return $this->view('lab/help', ['manual' => Markdown::render($md)]);
    }

    public function download(Request $r): Response
    {
        $file = App::root() . '/docs/MANUAL_DOCENTE.md';
        return new Response(is_file($file) ? (string) file_get_contents($file) : '', 200, [
            'Content-Type' => 'text/markdown; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="RAMLAB_Manual_del_docente.md"',
        ]);
    }
}
