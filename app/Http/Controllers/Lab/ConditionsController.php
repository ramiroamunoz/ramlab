<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Lab;

use RamLab\Core\Audit;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Http\Controllers\Controller;
use RamLab\Services\ConditionService;

/** Constructor de tratamientos, modo de asignación, referencia ética y versiones del consentimiento. */
final class ConditionsController extends Controller
{
    /** Experimento en borrador; si ya está congelado devuelve la redirección con el aviso. */
    private function draft(Request $r): array|Response
    {
        $e = $this->experiment($r->param('id'));
        if ($e['status'] !== 'draft') {
            Session::flash('error', 'La configuración está congelada desde que se abrió la primera sesión. Duplique el experimento para cambiar sus tratamientos.');
            return Response::redirect("lab/experimentos/{$e['id']}");
        }
        return $e;
    }

    public function form(Request $r): Response
    {
        $e = $this->draft($r);
        if ($e instanceof Response) {
            return $e;
        }
        $svc = new ConditionService($this->db());
        $ctx = $svc->context((int) $e['id']);
        $cond = null;
        if ($r->param('cid')) {
            $cond = $this->db()->one('SELECT * FROM experiment_conditions WHERE id = ? AND experiment_id = ?', [(int) $r->param('cid'), $e['id']]);
            if (!$cond) {
                return Response::redirect("lab/experimentos/{$e['id']}");
            }
        }
        $current = array_replace($ctx['base'], $cond && $cond['params_override_json'] ? json_decode($cond['params_override_json'], true) : []);
        return $this->view('lab/condition_form', [
            'e' => $e, 'cond' => $cond, 'ctx' => $ctx, 'current' => $current, 'errors' => $this->errors(),
        ]);
    }

    public function save(Request $r): Response
    {
        $e = $this->draft($r);
        if ($e instanceof Response) {
            return $e;
        }
        $cid = $r->param('cid') ? (int) $r->param('cid') : null;
        [$id, $errors] = (new ConditionService($this->db()))->save((int) $e['id'], $cid, $r->all());
        if ($errors) {
            $old = [];
            foreach ($r->all() as $k => $v) {
                if (is_array($v)) {
                    foreach ($v as $k2 => $v2) {
                        $old["{$k}[{$k2}]"] = is_scalar($v2) ? (string) $v2 : '';
                    }
                } else {
                    $old[$k] = (string) $v;
                }
            }
            return $this->back('lab/experimentos/' . $e['id'] . '/condiciones/' . ($cid ?: 'nueva'), $errors, $old);
        }
        Audit::log($cid ? 'condicion_editada' : 'condicion_creada', 'experiment', (int) $e['id'], null, ['condition' => $id]);
        Session::flash('ok', $cid ? 'Condición actualizada.' : 'Condición agregada.');
        return Response::redirect("lab/experimentos/{$e['id']}#tratamientos");
    }

    public function delete(Request $r): Response
    {
        $e = $this->draft($r);
        if ($e instanceof Response) {
            return $e;
        }
        (new ConditionService($this->db()))->delete((int) $e['id'], (int) $r->param('cid'));
        Audit::log('condicion_eliminada', 'experiment', (int) $e['id'], null, ['condition' => (int) $r->param('cid')]);
        Session::flash('ok', 'Condición eliminada.');
        return Response::redirect("lab/experimentos/{$e['id']}#tratamientos");
    }

    public function design(Request $r): Response
    {
        $e = $this->draft($r);
        if ($e instanceof Response) {
            return $e;
        }
        $mode = (string) $r->input('assignment');
        if (!in_array($mode, ['block', 'simple', 'session'], true)) {
            $mode = 'block';
        }
        $ethics = mb_substr(trim((string) $r->input('ethics_ref', '')), 0, 160);
        $this->db()->update('experiments', ['assignment' => $mode, 'ethics_ref' => $ethics ?: null, 'updated_at' => $this->db()->now()], 'id = ?', [$e['id']]);
        Audit::log('diseno_actualizado', 'experiment', (int) $e['id'], null, ['assignment' => $mode]);
        Session::flash('ok', 'Diseño de asignación guardado.');
        return Response::redirect("lab/experimentos/{$e['id']}#tratamientos");
    }

    /**
     * Publica una versión nueva del consentimiento. Las anteriores se conservan: cada participante
     * queda vinculado a la versión exacta que aceptó. Se admite también después de congelar la
     * configuración, porque una enmienda del comité de ética no debe obligar a rehacer el estudio.
     */
    public function consent(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        if ($e['status'] === 'archived') {
            Session::flash('error', 'Restaure el experimento antes de modificar el consentimiento.');
            return Response::redirect("lab/experimentos/{$e['id']}");
        }
        $body = trim((string) $r->input('consent_text', ''));
        if (mb_strlen($body) < 40) {
            Session::flash('error', 'El consentimiento debe tener al menos 40 caracteres.');
            return Response::redirect("lab/experimentos/{$e['id']}#consentimiento");
        }
        $last = $this->db()->one('SELECT version, body_hash FROM consents WHERE experiment_id = ? ORDER BY version DESC, id DESC LIMIT 1', [$e['id']]);
        if ($last && $last['body_hash'] === hash('sha256', $body)) {
            Session::flash('error', 'El texto es idéntico a la versión vigente.');
            return Response::redirect("lab/experimentos/{$e['id']}#consentimiento");
        }
        $v = $last ? (int) $last['version'] + 1 : 1;
        $this->db()->insert('consents', [
            'experiment_id' => $e['id'], 'version' => $v, 'body' => $body, 'body_hash' => hash('sha256', $body),
            'created_by' => \RamLab\Core\Auth::id(), 'created_at' => $this->db()->now(),
        ]);
        Audit::log('consentimiento_version', 'experiment', (int) $e['id'], null, ['version' => $v]);
        Session::flash('ok', "Se publicó la versión $v del consentimiento. Quienes ingresen desde ahora verán este texto.");
        return Response::redirect("lab/experimentos/{$e['id']}#consentimiento");
    }
}
