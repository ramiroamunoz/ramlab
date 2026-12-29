<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Lab;

use RamLab\Core\Audit;
use RamLab\Core\Auth;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Engine\EngineParams;
use RamLab\Engine\Registry;
use RamLab\Http\Controllers\Controller;
use RamLab\Services\ExperimentService;

final class ExperimentsController extends Controller
{
    private function scope(): array
    {
        return Auth::hasRole('admin') ? ['1 = 1', []] : ['e.owner_id = ?', [Auth::id()]];
    }

    public function dashboard(Request $r): Response
    {
        [$w, $p] = $this->scope();
        $stats = [
            'experiments' => (int) $this->db()->value("SELECT COUNT(*) FROM experiments e WHERE $w AND e.status <> 'archived'", $p),
            'active'      => (int) $this->db()->value("SELECT COUNT(*) FROM sessions s JOIN experiments e ON e.id = s.experiment_id WHERE $w AND s.status IN ('open','running','paused')", $p),
            'participants' => (int) $this->db()->value("SELECT COUNT(*) FROM participants pa JOIN sessions s ON s.id = pa.session_id JOIN experiments e ON e.id = s.experiment_id WHERE $w AND pa.is_bot = 0", $p),
            'decisions'   => (int) $this->db()->value("SELECT COUNT(*) FROM decisions d JOIN participants pa ON pa.id = d.participant_id JOIN sessions s ON s.id = pa.session_id JOIN experiments e ON e.id = s.experiment_id WHERE $w AND d.origin = 'human'", $p),
            'games'       => (int) $this->db()->value("SELECT COUNT(*) FROM games WHERE status = 'enabled'"),
        ];
        $sessions = $this->db()->all(
            "SELECT s.*, e.title, (SELECT g.icon FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id JOIN games g ON g.id = gv.game_id WHERE eg.experiment_id = e.id AND eg.sort_order = 1) AS game_icon,
                    (SELECT c.code FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id JOIN games g ON g.id = gv.game_id JOIN game_categories c ON c.id = g.category_id WHERE eg.experiment_id = e.id AND eg.sort_order = 1) AS cat_code,
                    (SELECT COUNT(*) FROM participants pa WHERE pa.session_id = s.id AND pa.is_bot = 0) AS n,
                    (SELECT COUNT(*) FROM participants pa WHERE pa.session_id = s.id AND pa.is_bot = 0 AND pa.last_seen_at >= UTC_TIMESTAMP() - INTERVAL 20 SECOND) AS online
             FROM sessions s JOIN experiments e ON e.id = s.experiment_id
             WHERE $w AND s.status IN ('open','running','paused') ORDER BY s.opened_at DESC",
            $p
        );
        $recent = $this->db()->all(
            "SELECT e.*, g.title AS game_title, g.icon AS game_icon, (SELECT c.code FROM game_categories c WHERE c.id = g.category_id) AS cat_code FROM experiments e
             JOIN experiment_games eg ON eg.experiment_id = e.id AND eg.sort_order = 1
             JOIN game_versions gv ON gv.id = eg.game_version_id JOIN games g ON g.id = gv.game_id
             WHERE $w AND e.status <> 'archived' ORDER BY e.created_at DESC LIMIT 6",
            $p
        );
        $finished = $this->db()->all(
            "SELECT s.*, e.title FROM sessions s JOIN experiments e ON e.id = s.experiment_id
             WHERE $w AND s.status = 'closed' ORDER BY s.closed_at DESC LIMIT 5",
            $p
        );
        return $this->view('lab/dashboard', compact('stats', 'sessions', 'recent', 'finished'));
    }

    public function index(Request $r): Response
    {
        [$w, $p] = $this->scope();
        $show = $r->query('ver') === 'archivados' ? "e.status = 'archived'" : "e.status <> 'archived'";
        $rows = $this->db()->all(
            "SELECT e.*, g.title AS game_title, g.icon AS game_icon, (SELECT c.code FROM game_categories c WHERE c.id = g.category_id) AS cat_code, u.name AS owner,
                    (SELECT COUNT(*) FROM sessions s WHERE s.experiment_id = e.id) AS sessions,
                    (SELECT COUNT(*) FROM participants pa JOIN sessions s ON s.id = pa.session_id WHERE s.experiment_id = e.id AND pa.is_bot = 0) AS participants
             FROM experiments e
             JOIN users u ON u.id = e.owner_id
             JOIN experiment_games eg ON eg.experiment_id = e.id AND eg.sort_order = 1
             JOIN game_versions gv ON gv.id = eg.game_version_id JOIN games g ON g.id = gv.game_id
             WHERE $w AND $show ORDER BY e.created_at DESC",
            $p
        );
        return $this->view('lab/experiments', ['rows' => $rows, 'archived' => $r->query('ver') === 'archivados']);
    }

    public function create(Request $r): Response
    {
        $svc = new ExperimentService($this->db());
        $f = $svc->formFields((string) $r->param('key'));
        return $this->view('lab/experiment_form', [
            'f' => $f,
            'errors' => $this->errors(),
            'canResearch' => Auth::hasAnyRole(['investigador']),
            'bots' => $f['manifest']['bots'],
        ]);
    }

    public function store(Request $r): Response
    {
        $svc = new ExperimentService($this->db());
        $input = $r->all();
        [$id, $errors] = $svc->create((int) Auth::id(), $input, Auth::hasAnyRole(['investigador']));
        if ($errors) {
            return $this->back('lab/experimentos/nuevo/' . rawurlencode((string) ($input['game_key'] ?? '')), $errors, $this->flatten($input));
        }
        Audit::log('experimento_creado', 'experiment', $id);
        Session::flash('ok', 'Experimento creado. Abra una sesión para que los participantes ingresen.');
        return Response::redirect("lab/experimentos/$id");
    }

    private function flatten(array $input): array
    {
        $out = [];
        foreach ($input as $k => $v) {
            if (is_array($v)) {
                foreach ($v as $k2 => $v2) {
                    $out["{$k}[{$k2}]"] = is_scalar($v2) ? (string) $v2 : '';
                }
            } else {
                $out[$k] = (string) $v;
            }
        }
        return $out;
    }

    public function show(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        $eg = $this->db()->one(
            'SELECT eg.*, gv.semver, gv.manifest_json, g.title AS game_title, g.game_key, g.type FROM experiment_games eg
             JOIN game_versions gv ON gv.id = eg.game_version_id JOIN games g ON g.id = gv.game_id
             WHERE eg.experiment_id = ? ORDER BY eg.sort_order LIMIT 1',
            [$e['id']]
        );
        $params = json_decode($eg['params_json'], true);
        $manifest = json_decode($eg['manifest_json'], true);
        $sessions = $this->db()->all(
            'SELECT s.*, ec.code AS cond_code, (SELECT COUNT(*) FROM participants p WHERE p.session_id = s.id AND p.is_bot = 0) AS n
             FROM sessions s LEFT JOIN experiment_conditions ec ON ec.id = s.condition_id WHERE s.experiment_id = ? ORDER BY s.opened_at DESC',
            [$e['id']]
        );
        $consents = $this->db()->all(
            'SELECT c.*, (SELECT COUNT(*) FROM participants p WHERE p.consent_id = c.id) AS n FROM consents c WHERE c.experiment_id = ? ORDER BY c.version DESC, c.id DESC',
            [$e['id']]
        );
        $consent = $consents[0]['body'] ?? null;
        $csvc = new \RamLab\Services\ConditionService($this->db());
        $conditions = $csvc->all((int) $e['id']);
        foreach ($conditions as &$c) {
            $c['describe'] = $csvc->describe($c['overrides'], $manifest['parameters']);
        }
        unset($c);
        $bot = Registry::module($manifest['key'])->bot($params['engine']['bot_profile']);
        $mixRules = [];
        foreach (array_keys($params['engine']['bot_mix'] ?? []) as $bk) {
            $mixRules[$manifest['bots'][$bk]['name'] ?? $bk] = Registry::module($manifest['key'])->bot((string) $bk)->describe($params['game']);
        }
        $attached = $this->db()->all(
            'SELECT eq.id, eq.moment, q.id AS qid, q.title, (SELECT COUNT(*) FROM questions x WHERE x.questionnaire_id = q.id) AS n
             FROM experiment_questionnaires eq JOIN questionnaires q ON q.id = eq.questionnaire_id WHERE eq.experiment_id = ? ORDER BY eq.moment DESC, eq.sort_order',
            [$e['id']]
        );
        $available = $this->db()->all(
            'SELECT id, title FROM questionnaires WHERE ' . (Auth::hasRole('admin') ? '1 = 1' : 'owner_id = ' . (int) Auth::id()) . ' ORDER BY created_at DESC'
        );
        return $this->view('lab/experiment', [
            'e' => $e, 'eg' => $eg, 'params' => $params, 'manifest' => $manifest, 'sessions' => $sessions,
            'consent' => $consent, 'consents' => $consents, 'conditions' => $conditions, 'engineFields' => EngineParams::fields($manifest), 'botRule' => $bot->describe($params['game']), 'mixRules' => $mixRules,
            'errors' => $this->errors(), 'attached' => $attached, 'available' => $available,
        ]);
    }

    public function attachQuestionnaire(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        if ($e['status'] !== 'draft') {
            Session::flash('error', 'La configuración está congelada: duplique el experimento para cambiar sus cuestionarios.');
            return Response::redirect("lab/experimentos/{$e['id']}");
        }
        $qid = (int) $r->input('questionnaire_id');
        $moment = $r->input('moment') === 'post' ? 'post' : 'pre';
        (new \RamLab\Services\QuestionnaireService($this->db()))->ensureOwner($qid, (int) Auth::id(), Auth::hasRole('admin'));
        if (!(int) $this->db()->value('SELECT COUNT(*) FROM questions WHERE questionnaire_id = ?', [$qid])) {
            Session::flash('error', 'El cuestionario no tiene preguntas.');
            return Response::redirect("lab/experimentos/{$e['id']}");
        }
        $order = (int) $this->db()->value('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM experiment_questionnaires WHERE experiment_id = ?', [$e['id']]);
        $this->db()->run('INSERT IGNORE INTO experiment_questionnaires (experiment_id, questionnaire_id, moment, sort_order) VALUES (?, ?, ?, ?)', [$e['id'], $qid, $moment, $order]);
        Audit::log('cuestionario_adjuntado', 'experiment', (int) $e['id'], null, ['questionnaire' => $qid, 'moment' => $moment]);
        Session::flash('ok', $moment === 'pre' ? 'Cuestionario previo agregado.' : 'Cuestionario posterior agregado.');
        return Response::redirect("lab/experimentos/{$e['id']}");
    }

    public function detachQuestionnaire(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        if ($e['status'] !== 'draft') {
            Session::flash('error', 'La configuración está congelada.');
        } else {
            $this->db()->run('DELETE FROM experiment_questionnaires WHERE id = ? AND experiment_id = ?', [(int) $r->param('eqid'), $e['id']]);
            Session::flash('ok', 'Cuestionario quitado del experimento.');
        }
        return Response::redirect("lab/experimentos/{$e['id']}");
    }

    public function duplicate(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        $id = (new ExperimentService($this->db()))->duplicate((int) $e['id'], (int) Auth::id());
        Audit::log('experimento_duplicado', 'experiment', $id, null, ['from' => (int) $e['id']]);
        Session::flash('ok', 'Se creó una copia editable con una semilla nueva.');
        return Response::redirect("lab/experimentos/$id");
    }

    public function archive(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        $active = (int) $this->db()->value("SELECT COUNT(*) FROM sessions WHERE experiment_id = ? AND status IN ('open','running','paused')", [$e['id']]);
        if ($active) {
            Session::flash('error', 'Cierre primero las sesiones activas de este experimento.');
            return Response::redirect("lab/experimentos/{$e['id']}");
        }
        $new = $e['status'] === 'archived' ? ($e['locked_at'] ? 'locked' : 'draft') : 'archived';
        $this->db()->update('experiments', ['status' => $new, 'updated_at' => $this->db()->now()], 'id = ?', [$e['id']]);
        Audit::log($new === 'archived' ? 'experimento_archivado' : 'experimento_restaurado', 'experiment', (int) $e['id']);
        Session::flash('ok', $new === 'archived' ? 'Experimento archivado. Sus datos se conservan.' : 'Experimento restaurado.');
        return Response::redirect("lab/experimentos/{$e['id']}");
    }
}
