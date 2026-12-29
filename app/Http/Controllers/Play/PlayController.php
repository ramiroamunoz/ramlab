<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Play;

use RamLab\Core\App;
use RamLab\Core\HttpException;
use RamLab\Core\RateLimiter;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Core\View;
use RamLab\Engine\Engine;
use RamLab\Engine\Registry;
use RamLab\Http\Controllers\Controller;
use RamLab\Services\QuestionnaireService;
use RamLab\Services\ChatService;
use RamLab\Services\SessionService;

final class PlayController extends Controller
{
    private const COOKIE = 'ramlab_pt';

    private function token(): ?string
    {
        $t = $_COOKIE[self::COOKIE] ?? null;
        return is_string($t) ? $t : null;
    }

    private function setToken(string $token): void
    {
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        setcookie(self::COOKIE, $token, [
            'expires'  => time() + 3600 * (int) App::config('participant_cookie_hours', 12),
            'path'     => App::basePath() ?: '/',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private function participant(): ?array
    {
        return (new SessionService($this->db()))->byToken($this->token());
    }

    private function bare(string $template, array $data = []): Response
    {
        $data += ['flash' => Session::pullFlash(), 'user' => null];
        return Response::html(View::render($template, $data, 'layouts/play'));
    }

    public function joinForm(Request $r): Response
    {
        $p = $this->participant();
        $active = $p ? $this->db()->value("SELECT status FROM sessions WHERE id = ?", [$p['session_id']]) : null;
        $errors = Session::get('_errors', []);
        Session::forget('_errors');
        return $this->bare('play/join', [
            'resume' => $p && in_array($active, ['open', 'running', 'paused'], true) ? $p : null,
            'code' => strtoupper((string) $r->query('c', '')),
            'errors' => $errors,
        ]);
    }

    public function join(Request $r): Response
    {
        // Solo cuentan los códigos incorrectos: en un aula, todos los teléfonos comparten la IP pública del wifi.
        $key = 'join-fail:' . $r->ip();
        if (RateLimiter::tooMany($key, 40, 300)) {
            return $this->back('jugar', ['code' => 'Demasiados códigos incorrectos desde esta red. Espere unos minutos.']);
        }
        $code = (string) $r->input('code', '');
        $current = $this->participant();
        if ($current) {
            $sameSession = $this->db()->value('SELECT access_code FROM sessions WHERE id = ?', [$current['session_id']]);
            if ($sameSession === strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code) ?? '')) {
                return Response::redirect('sala');
            }
        }
        try {
            $j = (new SessionService($this->db()))->join($code);
        } catch (HttpException $e) {
            RateLimiter::hit($key, 300);
            return $this->back('jugar', ['code' => $e->getMessage()]);
        }
        $this->setToken($j['token']);
        return Response::redirect('sala');
    }

    public function room(Request $r): Response
    {
        $p = $this->participant();
        if (!$p) {
            return Response::redirect('jugar');
        }
        $s = $this->db()->one('SELECT * FROM sessions WHERE id = ?', [$p['session_id']]);
        $eg = $this->db()->one(
            'SELECT eg.params_json, g.title, g.module_key, g.game_key, gv.manifest_json FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id
             JOIN games g ON g.id = gv.game_id WHERE eg.experiment_id = ? ORDER BY eg.sort_order LIMIT 1',
            [$s['experiment_id']]
        );
        $eg['chat'] = !empty(json_decode((string) $eg['manifest_json'], true)['chat']);
        unset($eg['manifest_json']);
        $stored = json_decode($eg['params_json'], true);
        $params = $stored['engine'] + $stored['game'];
        // Las instrucciones muestran los parámetros de la condición asignada a esta persona.
        $ovr = $p['condition_id'] ? $this->db()->value('SELECT params_override_json FROM experiment_conditions WHERE id = ?', [$p['condition_id']]) : null;
        if ($ovr) {
            $params = array_replace($params, json_decode($ovr, true));
        }
        $exp = $this->db()->one('SELECT title, purpose FROM experiments WHERE id = ?', [$s['experiment_id']]);
        $instructions = View::partial('games/' . $eg['module_key'] . '::instructions', ['p' => $params, 'gameKey' => $eg['game_key']]);
        if ($p['consent_at'] === null) {
            $c = $this->db()->one('SELECT id, body FROM consents WHERE experiment_id = ? ORDER BY version DESC, id DESC LIMIT 1', [$s['experiment_id']]);
            return $this->bare('play/instructions', ['p' => $p, 'game' => $eg, 'instructions' => $instructions, 'consent' => $c['body'] ?? null, 'consentId' => $c['id'] ?? null, 'exp' => $exp]);
        }
        if ($p['pre_done_at'] === null) {
            return Response::redirect('sala/cuestionario');
        }
        return $this->bare('play/room', [
            'p' => $p, 'game' => $eg, 'instructions' => $instructions,
            'polling' => App::config('polling'),
        ]);
    }

    public function confirm(Request $r): Response
    {
        $p = $this->participant() ?? throw new HttpException(403, 'Ingrese primero con el código de la sesión.');
        if (!$r->input('accept')) {
            Session::flash('error', 'Para participar debe confirmar que leyó las instrucciones.');
            return Response::redirect('sala');
        }
        (new SessionService($this->db()))->confirm($p, (int) $r->input('consent_id', 0) ?: null);
        (new Engine($this->db()))->event((int) $p['session_id'], null, (int) $p['id'], 'participant_confirmed', null);
        return Response::redirect('sala');
    }

    /** Momento de cuestionario pendiente para el participante: pre, post o null. */
    private function pendingMoment(array $p): ?string
    {
        if ($p['consent_at'] === null) {
            return null;
        }
        if ($p['pre_done_at'] === null) {
            return 'pre';
        }
        $finished = $this->db()->value("SELECT COUNT(*) FROM game_instances WHERE session_id = ? AND status IN ('finished','aborted')", [$p['session_id']]);
        $expId = (int) $this->db()->value('SELECT experiment_id FROM sessions WHERE id = ?', [$p['session_id']]);
        if ($finished && $p['post_done_at'] === null && (new QuestionnaireService($this->db()))->hasMoment($expId, 'post')) {
            return 'post';
        }
        return null;
    }

    public function questionnaire(Request $r): Response
    {
        $p = $this->participant();
        if (!$p) {
            return Response::redirect('jugar');
        }
        $moment = $this->pendingMoment($p);
        if ($moment === null) {
            return Response::redirect('sala');
        }
        $expId = (int) $this->db()->value('SELECT experiment_id FROM sessions WHERE id = ?', [$p['session_id']]);
        $errors = Session::get('_qerrors', []);
        $old = Session::get('_qold', []);
        Session::forget('_qerrors');
        Session::forget('_qold');
        return $this->bare('play/questionnaire', [
            'p' => $p, 'moment' => $moment, 'questions' => (new QuestionnaireService($this->db()))->forExperiment($expId, $moment),
            'errors' => $errors, 'old' => $old,
        ]);
    }

    public function saveQuestionnaire(Request $r): Response
    {
        $p = $this->participant() ?? throw new HttpException(403, 'Ingrese primero con el código de la sesión.');
        $moment = $this->pendingMoment($p);
        if ($moment === null) {
            return Response::redirect('sala');
        }
        $rt = filter_var($r->input('rt_ms'), FILTER_VALIDATE_INT);
        $errors = (new QuestionnaireService($this->db()))->save($p, $moment, $r->all(), $rt === false ? null : min($rt, 86_400_000));
        if ($errors) {
            Session::put('_qerrors', $errors);
            $old = $r->all();
            unset($old['_csrf']);
            Session::put('_qold', $old);
            Session::flash('error', 'Revise las preguntas marcadas.');
            return Response::redirect('sala/cuestionario');
        }
        (new Engine($this->db()))->event((int) $p['session_id'], null, (int) $p['id'], 'questionnaire_' . $moment . '_done', null);
        return Response::redirect('sala');
    }

    public function leave(Request $r): Response
    {
        setcookie(self::COOKIE, '', ['expires' => time() - 3600, 'path' => App::basePath() ?: '/']);
        return Response::redirect('jugar');
    }

    /** Polling: responde 304 si la versión del estado no cambió. */
    public function state(Request $r): Response
    {
        $p = $this->participant() ?? throw new HttpException(401, 'Su participación no está identificada. Ingrese de nuevo con el código.');
        $svc = new SessionService($this->db());
        $svc->touch($p);
        $state = (new Engine($this->db()))->participantState($p);
        if ((string) $r->query('v', '') === $state['v']) {
            return Response::notModified();
        }
        return Response::json(['ok' => true] + $state);
    }

    public function decision(Request $r): Response
    {
        $p = $this->participant() ?? throw new HttpException(401, 'Su participación no está identificada.');
        $type = (string) $r->input('action', '');
        $payload = (array) $r->input('payload', []);
        $rt = filter_var($r->input('rt_ms'), FILTER_VALIDATE_INT);
        $rt = ($rt === false || $rt < 0 || $rt > 3_600_000) ? null : $rt;
        $res = (new Engine($this->db()))->submit($p, $type, $payload, (string) $r->input('idempotency_key', '') ?: null, $rt);
        return Response::json($res);
    }

    /** Canal de mensajes: lectura incremental (solo si el juego abrió la conversación). */
    public function chat(Request $r): Response
    {
        $p = $this->participant() ?? throw new HttpException(401, 'Su participación no está identificada.');
        return Response::json(['ok' => true] + (new ChatService($this->db()))->read($p, (int) $r->query('after', 0)));
    }

    public function chatPost(Request $r): Response
    {
        $p = $this->participant() ?? throw new HttpException(401, 'Su participación no está identificada.');
        return Response::json((new ChatService($this->db()))->post($p, (string) $r->input('body', '')));
    }

    /** Sirve JS/CSS de games/<modulo>/assets sin exponer el resto de la carpeta. */
    public function gameAsset(Request $r): Response
    {
        $module = basename((string) $r->param('module'));
        $file = basename((string) $r->param('file'));
        if (!preg_match('/^[a-z0-9_-]+$/', $file)) {
            throw new HttpException(404);
        }
        foreach (['js' => 'application/javascript; charset=utf-8', 'css' => 'text/css; charset=utf-8'] as $ext => $mime) {
            $path = Registry::gamesDir() . "/$module/assets/$file.$ext";
            if (is_file($path)) {
                return new Response((string) file_get_contents($path), 200, ['Content-Type' => $mime, 'Cache-Control' => 'public, max-age=300']);
            }
        }
        throw new HttpException(404);
    }
}
