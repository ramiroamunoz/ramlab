<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Lab;

use RamLab\Core\Audit;
use RamLab\Core\Auth;
use RamLab\Core\HttpException;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Engine\Engine;
use RamLab\Http\Controllers\Controller;
use RamLab\Services\SessionService;

final class SessionsController extends Controller
{
    public function open(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        if ($e['status'] === 'archived') {
            throw new HttpException(422, 'Restaure el experimento antes de abrir una sesión.');
        }
        $label = mb_substr(trim((string) $r->input('label', '')), 0, 160);
        $max = (int) $r->input('max_participants', 60);
        $id = (new SessionService($this->db()))->open((int) $e['id'], (int) Auth::id(), $label, $max, (int) $r->input('condition_id', 0) ?: null);
        Audit::log('sesion_abierta', 'session', $id, null, ['experiment' => (int) $e['id']]);
        return Response::redirect("lab/sesiones/$id");
    }

    public function show(Request $r): Response
    {
        $s = $this->session($r->param('id'));
        $eg = $this->db()->one(
            'SELECT eg.params_json, g.title AS game_title, gv.manifest_json FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id
             JOIN games g ON g.id = gv.game_id WHERE eg.experiment_id = ? ORDER BY eg.sort_order LIMIT 1',
            [$s['experiment_id']]
        );
        $chat = !empty(json_decode((string) $eg['manifest_json'], true)['chat']);
        return $this->view('lab/session', ['s' => $s, 'eg' => $eg, 'chat' => $chat, 'params' => json_decode($eg['params_json'], true), 'joinUrl' => $this->joinUrl()]);
    }

    public function project(Request $r): Response
    {
        $s = $this->session($r->param('id'));
        return Response::html(\RamLab\Core\View::render('lab/project', ['s' => $s, 'joinUrl' => $this->joinUrl(), 'user' => Auth::user(), 'flash' => []], 'layouts/bare'));
    }

    private function joinUrl(): string
    {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        return ($https ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url('jugar');
    }

    public function start(Request $r): Response
    {
        $s = $this->session($r->param('id'));
        try {
            (new Engine($this->db()))->start((int) $s['id']);
            Audit::log('partida_iniciada', 'session', (int) $s['id']);
            Session::flash('ok', 'La partida comenzó.');
        } catch (HttpException $e) {
            Session::flash('error', $e->getMessage());
        }
        return Response::redirect("lab/sesiones/{$s['id']}");
    }

    public function pause(Request $r): Response
    {
        return $this->control($r, 'pause', 'sesion_pausada', 'Sesión en pausa: los plazos se detienen.');
    }

    public function resume(Request $r): Response
    {
        return $this->control($r, 'resume', 'sesion_reanudada', 'Sesión reanudada.');
    }

    public function close(Request $r): Response
    {
        return $this->control($r, 'close', 'sesion_cerrada', 'Sesión cerrada. Los resultados quedan disponibles.');
    }

    private function control(Request $r, string $method, string $audit, string $msg): Response
    {
        $s = $this->session($r->param('id'));
        try {
            (new Engine($this->db()))->$method((int) $s['id']);
            Audit::log($audit, 'session', (int) $s['id']);
            Session::flash('ok', $msg);
        } catch (HttpException $e) {
            Session::flash('error', $e->getMessage());
        }
        return Response::redirect("lab/sesiones/{$s['id']}");
    }

    public function monitor(Request $r): Response
    {
        $s = $this->session($r->param('id'));
        return Response::json(['ok' => true] + (new Engine($this->db()))->monitor((int) $s['id']));
    }

    /** Descarga de los mensajes de la sesión (CSV con códigos anónimos). */
    public function messages(Request $r): Response
    {
        $s = $this->session($r->param('id'));
        $rows = (new \RamLab\Services\ChatService($this->db()))->export((int) $s['id']);
        \RamLab\Core\Audit::log('mensajes_exportados', 'session', (int) $s['id'], null, ['n' => count($rows)]);
        $body = \RamLab\Export\CsvWriter::toString($rows, ['session', 'round', 'group', 'channel', 'participant', 'sent_at', 'message']);
        return new Response($body, 200, ['Content-Type' => 'text/csv; charset=utf-8', 'Content-Disposition' => 'attachment; filename="mensajes_sesion_' . $s['access_code'] . '.csv"']);
    }
}
