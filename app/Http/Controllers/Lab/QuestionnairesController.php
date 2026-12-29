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
use RamLab\Services\QuestionnaireService;

final class QuestionnairesController extends Controller
{
    private function svc(): QuestionnaireService
    {
        return new QuestionnaireService($this->db());
    }

    private function own(int|string|null $id): array
    {
        return $this->svc()->ensureOwner((int) $id, (int) Auth::id(), Auth::hasRole('admin'));
    }

    public function index(Request $r): Response
    {
        $w = Auth::hasRole('admin') ? '1 = 1' : 'q.owner_id = ' . (int) Auth::id();
        $rows = $this->db()->all(
            "SELECT q.*, (SELECT COUNT(*) FROM questions x WHERE x.questionnaire_id = q.id) AS n,
                    (SELECT COUNT(*) FROM experiment_questionnaires eq WHERE eq.questionnaire_id = q.id) AS used
             FROM questionnaires q WHERE $w ORDER BY q.created_at DESC"
        );
        return $this->view('lab/questionnaires', ['rows' => $rows, 'errors' => $this->errors()]);
    }

    public function store(Request $r): Response
    {
        $title = trim((string) $r->input('title', ''));
        if ($title === '' || mb_strlen($title) > 200) {
            return $this->back('lab/cuestionarios', ['title' => 'Escriba un título de hasta 200 caracteres.']);
        }
        $id = $this->db()->insert('questionnaires', [
            'owner_id' => Auth::id(), 'title' => $title,
            'description' => mb_substr(trim((string) $r->input('description', '')), 0, 2000) ?: null,
            'created_at' => $this->db()->now(),
        ]);
        Audit::log('cuestionario_creado', 'questionnaire', $id);
        return Response::redirect("lab/cuestionarios/$id");
    }

    public function show(Request $r): Response
    {
        $q = $this->own($r->param('id'));
        $svc = $this->svc();
        return $this->view('lab/questionnaire', [
            'q' => $q, 'questions' => $svc->questions((int) $q['id']), 'locked' => $svc->isLocked((int) $q['id']),
            'types' => QuestionnaireService::TYPES, 'errors' => $this->errors(),
        ]);
    }

    private function guardEditable(array $q): void
    {
        if ($this->svc()->isLocked((int) $q['id'])) {
            throw new HttpException(422, 'Este cuestionario ya se usa en un experimento con la configuración congelada. Duplíquelo para modificarlo.');
        }
    }

    public function addQuestion(Request $r): Response
    {
        $q = $this->own($r->param('id'));
        $this->guardEditable($q);
        [$row, $err] = $this->svc()->buildQuestion((int) $q['id'], $r->all());
        if ($err) {
            return $this->back("lab/cuestionarios/{$q['id']}", ['question' => $err], $r->all());
        }
        $this->db()->insert('questions', $row);
        $this->db()->update('questionnaires', ['updated_at' => $this->db()->now()], 'id = ?', [$q['id']]);
        Session::flash('ok', "Pregunta «{$row['code']}» agregada.");
        return Response::redirect("lab/cuestionarios/{$q['id']}");
    }

    public function deleteQuestion(Request $r): Response
    {
        $q = $this->own($r->param('id'));
        $this->guardEditable($q);
        $qid = (int) $r->param('qid');
        $code = $this->db()->value('SELECT code FROM questions WHERE id = ? AND questionnaire_id = ?', [$qid, $q['id']]);
        $dep = $this->db()->value("SELECT code FROM questions WHERE questionnaire_id = ? AND JSON_UNQUOTE(JSON_EXTRACT(show_if_json, '$.code')) = ?", [$q['id'], $code]);
        if ($dep) {
            Session::flash('error', "No se puede eliminar: la pregunta «{$dep}» depende de ella.");
        } else {
            $this->db()->run('DELETE FROM questions WHERE id = ? AND questionnaire_id = ?', [$qid, $q['id']]);
            Session::flash('ok', 'Pregunta eliminada.');
        }
        return Response::redirect("lab/cuestionarios/{$q['id']}");
    }

    public function move(Request $r): Response
    {
        $q = $this->own($r->param('id'));
        $this->guardEditable($q);
        $list = array_column($this->db()->all('SELECT id FROM questions WHERE questionnaire_id = ? ORDER BY sort_order, id', [$q['id']]), 'id');
        $i = array_search((int) $r->param('qid'), array_map('intval', $list), true);
        $j = $r->input('dir') === 'up' ? $i - 1 : $i + 1;
        if ($i !== false && isset($list[$j])) {
            [$list[$i], $list[$j]] = [$list[$j], $list[$i]];
            foreach ($list as $pos => $id) {
                $this->db()->update('questions', ['sort_order' => $pos + 1], 'id = ?', [$id]);
            }
        }
        return Response::redirect("lab/cuestionarios/{$q['id']}");
    }

    public function duplicate(Request $r): Response
    {
        $q = $this->own($r->param('id'));
        $id = $this->db()->transaction(function () use ($q): int {
            $id = $this->db()->insert('questionnaires', [
                'owner_id' => Auth::id(), 'title' => mb_substr('Copia de ' . $q['title'], 0, 200), 'description' => $q['description'],
                'version' => (int) $q['version'] + 1, 'created_at' => $this->db()->now(),
            ]);
            foreach ($this->db()->all('SELECT * FROM questions WHERE questionnaire_id = ? ORDER BY sort_order', [$q['id']]) as $row) {
                unset($row['id']);
                $row['questionnaire_id'] = $id;
                $this->db()->insert('questions', $row);
            }
            return $id;
        });
        Session::flash('ok', 'Se creó una copia editable.');
        return Response::redirect("lab/cuestionarios/$id");
    }

    public function preview(Request $r): Response
    {
        $q = $this->own($r->param('id'));
        return $this->view('lab/questionnaire_preview', ['q' => $q, 'questions' => $this->svc()->questions((int) $q['id'])]);
    }
}
