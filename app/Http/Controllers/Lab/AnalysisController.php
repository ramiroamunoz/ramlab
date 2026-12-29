<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Lab;

use RamLab\Analytics\AnalysisService;
use RamLab\Core\Audit;
use RamLab\Core\HttpException;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Http\Controllers\Controller;

/** Panel de analítica avanzada: comparaciones, series por ronda, contingencia y asociación. */
final class AnalysisController extends Controller
{
    public function show(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        $svc = new AnalysisService($this->db(), (int) $e['id'], true);
        $sessions = $this->db()->all('SELECT access_code, label FROM sessions WHERE experiment_id = ? ORDER BY opened_at', [$e['id']]);
        return $this->view('lab/analysis', ['e' => $e, 'catalog' => $svc->catalog(), 'sessions' => $sessions, 'empty' => !$svc->rows]);
    }

    public function data(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        try {
            $res = $this->run($r, (int) $e['id']);
        } catch (HttpException $ex) {
            return Response::json(['ok' => false, 'error' => $ex->getMessage()], 422);
        }
        return Response::json(['ok' => true] + $res);
    }

    /** Descarga el guion de R que reproduce el análisis que está en pantalla. */
    public function script(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        $res = $this->run($r, (int) $e['id']);
        Audit::log('analisis_guion_r', 'experiment', (int) $e['id'], null, ['kind' => $res['kind']]);
        return Response::download($res['r'], sprintf('ramlab_exp%d_%s.R', $e['id'], $res['kind']), 'text/plain; charset=utf-8');
    }

    private function run(Request $r, int $experimentId): array
    {
        $svc = new AnalysisService($this->db(), $experimentId, $r->query('humanos', '1') === '1', (string) $r->query('sesion', ''));
        if (!$svc->rows) {
            throw new HttpException(422, 'Todavía no hay datos con este filtro.');
        }
        $unit = $r->query('unidad', 'participant') === 'observation' ? 'observation' : 'participant';
        $q = static fn (string $k) => preg_replace('/[^a-z0-9_]/', '', (string) $r->query($k, ''));
        return match ((string) $r->query('tipo', 'compare')) {
            'longitudinal' => $svc->longitudinal($q('var'), $q('por')),
            'crosstab' => $svc->crosstab($q('a'), $q('b'), $unit),
            'association' => $svc->association($q('x'), $q('y'), $unit),
            default => $svc->compare($q('var'), $q('por'), $unit),
        };
    }
}
