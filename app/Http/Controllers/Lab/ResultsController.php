<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Lab;

use RamLab\Analytics\Descriptives;
use RamLab\Core\Audit;
use RamLab\Core\Auth;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Engine\Engine;
use RamLab\Engine\Registry;
use RamLab\Export\CsvWriter;
use RamLab\Export\Dataset;
use RamLab\Export\SavWriter;
use RamLab\Export\ScriptWriter;
use RamLab\Export\XlsxWriter;
use RamLab\Http\Controllers\Controller;

final class ResultsController extends Controller
{
    public function show(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        $this->thirdParty($e);
        $sessions = $this->db()->all('SELECT id, access_code, label, status FROM sessions WHERE experiment_id = ? ORDER BY opened_at', [$e['id']]);
        $conditions = $this->db()->all('SELECT code, label FROM experiment_conditions WHERE experiment_id = ? ORDER BY id', [$e['id']]);
        $exports = $this->db()->all('SELECT x.format, x.rows_count, x.created_at, u.name FROM exports x JOIN users u ON u.id = x.user_id WHERE x.experiment_id = ? ORDER BY x.id DESC LIMIT 8', [$e['id']]);
        return $this->view('lab/results', ['e' => $e, 'sessions' => $sessions, 'conditions' => $conditions, 'exports' => $exports]);
    }

    /** Agregados para el panel. Se calculan desde los registros originales en cada consulta. */
    public function data(Request $r): Response
    {
        $e = $this->experiment($r->param('id'));
        $rows = (new Engine($this->db()))->analyticRows((int) $e['id']);
        $session = (string) $r->query('sesion', '');
        $cond = (string) $r->query('condicion', '');
        $humansOnly = $r->query('humanos', '1') === '1';
        $rows = array_values(array_filter($rows, static fn ($x) => ($session === '' || $x['session'] === $session) && ($cond === '' || $x['condition'] === $cond) && (!$humansOnly || !$x['is_bot'])));
        if ($rows === []) {
            return Response::json(['ok' => true, 'empty' => true]);
        }
        $module = Registry::module($this->moduleKey((int) $e['id']));
        $rt = array_values(array_filter(array_column($rows, 'rt_ms'), static fn ($v) => $v !== null));
        $common = [
            ['label' => 'Participantes', 'value' => count(array_unique(array_map(static fn ($r) => $r['session'] . '|' . $r['participant'], $rows))), 'sub' => $humansOnly ? 'personas' : 'incluye agentes'],
            ['label' => 'Rondas', 'value' => count(array_unique(array_column($rows, 'round'))), 'sub' => 'resueltas'],
        ];
        $tail = [['label' => 'Tiempo de respuesta', 'value' => $rt ? round(Descriptives::summary($rt)['median'] / 1000, 1) : '—', 'sub' => 'mediana, segundos']];
        $rep = $module->report($rows);
        $rep['kpis'] = array_merge($common, $rep['kpis'], $tail);
        $rep['totals'] = Dataset::totals($rows);
        $rep['conditions'] = $this->compareConditions($rows);
        return Response::json(['ok' => true, 'empty' => false] + $rep);
    }

    /** Comparación descriptiva por condición: personas, observaciones y pago (sin pruebas inferenciales). */
    private function compareConditions(array $rows): array
    {
        $by = [];
        foreach ($rows as $x) {
            $by[$x['condition']][] = $x;
        }
        ksort($by);
        $out = [];
        foreach ($by as $c => $list) {
            $pay = array_map(static fn ($x) => (float) $x['payoff'], $list);
            $sm = Descriptives::summary($pay);
            $out[] = [
                'condition' => (string) $c,
                'participants' => count(array_unique(array_map(static fn ($x) => $x['session'] . '|' . $x['participant'], $list))),
                'rows' => count($list), 'mean' => $sm['mean'], 'median' => $sm['median'], 'sd' => $sm['sd'],
            ];
        }
        return $out;
    }

    public function csv(Request $r): Response
    {
        return $this->export($r, 'csv');
    }

    public function dictionary(Request $r): Response
    {
        return $this->export($r, 'diccionario');
    }

    /**
     * Exportaciones. Todas parten del mismo Dataset, de modo que el CSV, el libro XLSX, el JSON,
     * los guiones y el informe reproducen los mismos totales. Cada descarga queda registrada con
     * su formato, filtros, propósito (docencia o investigación), número de filas y huella SHA-256.
     */
    public function export(Request $r, ?string $fmt = null): Response
    {
        $e = $this->experiment($r->param('id'));
        $fmt ??= (string) $r->param('fmt');
        $humans = $r->query('humanos', '0') === '1';
        $d = Dataset::build($this->db(), (int) $e['id'], $humans);
        $base = sprintf('ramlab_exp%d%s', $e['id'], $humans ? '_personas' : '');
        $stamp = gmdate('Ymd_His');
        switch ($fmt) {
            case 'csv':
                [$body, $name, $mime] = [CsvWriter::toString($d->rows, $d->columns), "{$base}_{$stamp}.csv", 'text/csv; charset=utf-8'];
                break;
            case 'diccionario':
                [$body, $name, $mime] = [CsvWriter::toString($d->dictionaryRows(), ['variable', 'etiqueta', 'escala', 'tipo', 'valores']), "{$base}_diccionario.csv", 'text/csv; charset=utf-8'];
                break;
            case 'decisiones':
                [$body, $name, $mime] = [CsvWriter::toString($d->decisions, Dataset::columnsOf($d->decisions) ?: ['session']), "{$base}_decisiones_{$stamp}.csv", 'text/csv; charset=utf-8'];
                break;
            case 'sav':
                $body = (new SavWriter($d))->toString();
                [$name, $mime] = ["{$base}_{$stamp}.sav", 'application/x-spss-sav'];
                break;
            case 'xlsx':
                $body = $this->xlsx($d);
                [$name, $mime] = ["{$base}_{$stamp}.xlsx", 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
                break;
            case 'json':
                $body = json_encode([
                    'provenance' => $d->provenance, 'dictionary' => $d->dictionary, 'data' => $d->rows,
                    'decisions' => $d->decisions, 'events' => $d->events,
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_PRESERVE_ZERO_FRACTION);
                [$name, $mime] = ["{$base}_{$stamp}.json", 'application/json; charset=utf-8'];
                break;
            case 'paquete':
                $body = $this->package($d);
                [$name, $mime] = ["{$base}_analisis_{$stamp}.zip", 'application/zip'];
                break;
            case 'informe':
                $this->record($e, 'report', $d, $humans, hash('sha256', json_encode($d->provenance['totals'])));
                $raw = array_values(array_filter((new Engine($this->db()))->analyticRows((int) $e['id']), static fn ($x) => !$humans || !$x['is_bot']));
                $module = Registry::module($this->moduleKey((int) $e['id']));
                $tables = ['Todas las condiciones' => $module->report($raw)['table'] ?? []];
                $conds = array_unique(array_column($raw, 'condition'));
                if (count($conds) > 1) {
                    sort($conds);
                    foreach ($conds as $c) {
                        $tables['Condición ' . $c] = $module->report(array_values(array_filter($raw, static fn ($x) => $x['condition'] === $c)))['table'] ?? [];
                    }
                }
                return Response::html(\RamLab\Core\View::render('lab/report', [
                    'e' => $e, 'd' => $d, 'humans' => $humans, 'tables' => $tables, 'conditions' => $this->compareConditions($raw),
                    'game' => $this->db()->value('SELECT g.title FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id JOIN games g ON g.id = gv.game_id WHERE eg.experiment_id = ? LIMIT 1', [$e['id']]),
                ], null));
            default:
                throw new \RamLab\Core\HttpException(404, 'Formato de exportación desconocido.');
        }
        $this->record($e, $fmt, $d, $humans, hash('sha256', $body));
        return Response::download($body, $name, $mime);
    }

    private function record(array $e, string $fmt, Dataset $d, bool $humans, string $checksum): void
    {
        $this->thirdParty($e);
        $this->db()->insert('exports', [
            'user_id' => Auth::id(), 'experiment_id' => $e['id'], 'format' => mb_substr($fmt, 0, 10), 'purpose' => $e['purpose'],
            'filters_json' => json_encode(['humans_only' => $humans]), 'rows_count' => count($d->rows),
            'checksum' => $checksum, 'created_at' => $this->db()->now(),
        ]);
        Audit::log('exportacion_' . $fmt, 'experiment', (int) $e['id'], null, ['rows' => count($d->rows), 'purpose' => $e['purpose'], 'humans_only' => $humans]);
    }

    /** Un administrador puede ver datos de investigación ajenos, pero el acceso queda auditado. */
    private function thirdParty(array $e): void
    {
        if ($e['purpose'] === 'research' && (int) $e['owner_id'] !== Auth::id()) {
            Audit::log('acceso_datos_investigacion_ajenos', 'experiment', (int) $e['id'], null, ['owner' => (int) $e['owner_id']]);
        }
    }

    private function xlsx(Dataset $d): string
    {
        $prov = [];
        foreach ($this->flattenProv($d->provenance) as $k => $v) {
            $prov[] = ['campo' => $k, 'valor' => $v];
        }
        return (new XlsxWriter())
            ->addSheet('Datos', $d->columns, $d->rows)
            ->addSheet('Diccionario', ['variable', 'etiqueta', 'escala', 'tipo', 'valores'], $d->dictionaryRows())
            ->addSheet('Decisiones', Dataset::columnsOf($d->decisions) ?: ['session'], $d->decisions)
            ->addSheet('Eventos', ['session', 'participant', 'event', 'occurred_at', 'payload'], $d->events)
            ->addSheet('Procedencia', ['campo', 'valor'], $prov)
            ->toString();
    }

    private function flattenProv(array $a, string $prefix = ''): array
    {
        $out = [];
        foreach ($a as $k => $v) {
            $key = $prefix === '' ? (string) $k : "$prefix.$k";
            if (is_array($v) && $v !== [] ) {
                $out += $this->flattenProv($v, $key);
            } else {
                $out[$key] = is_bool($v) ? ($v ? 'sí' : 'no') : (is_scalar($v) || $v === null ? $v : json_encode($v, JSON_UNESCAPED_UNICODE));
            }
        }
        return $out;
    }

    /** Paquete de análisis: datos, diccionario, bitácoras, procedencia y guiones de SPSS y R. */
    private function package(Dataset $d): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'pkg');
        $zip = new \ZipArchive();
        $zip->open($tmp, \ZipArchive::OVERWRITE);
        $research = $d->provenance['purpose'] === 'research';
        $t = $d->provenance['totals'];
        $files = [
            'datos.csv' => CsvWriter::toString($d->rows, $d->columns),
            'diccionario.csv' => CsvWriter::toString($d->dictionaryRows(), ['variable', 'etiqueta', 'escala', 'tipo', 'valores']),
            'decisiones.csv' => CsvWriter::toString($d->decisions, Dataset::columnsOf($d->decisions) ?: ['session']),
            'eventos.csv' => CsvWriter::toString($d->events, ['session', 'participant', 'event', 'occurred_at', 'payload']),
            'procedencia.json' => json_encode($d->provenance, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_PRESERVE_ZERO_FRACTION),
            'datos.sav' => ($sav = new SavWriter($d))->toString(),
            'leer_en_spss.sps' => ScriptWriter::spss($d),
            'leer_en_r.R' => ScriptWriter::r($d),
        ];
        $sums = [];
        foreach ($files as $n => $c) {
            $sums[] = hash('sha256', $c) . '  ' . $n;
        }
        $files['LEEME.txt'] = implode("\r\n", [
            'RAM LAB - Paquete de análisis',
            'Experimento: ' . $d->provenance['experiment']['title'] . ' (id ' . $d->provenance['experiment']['id'] . ')',
            'Generado (UTC): ' . $d->provenance['generated_at_utc'],
            'Propósito: ' . ($research ? 'INVESTIGACIÓN' : 'DOCENCIA'),
            $d->provenance['data_use'],
            '',
            'Contenido',
            '  datos.sav          Los mismos datos para SPSS, PSPP y jamovi: se abren con doble clic o Archivo > Abrir, con etiquetas, valores y niveles de medida.',
            '  datos.csv          Una fila por participante y ronda. UTF-8, coma como separador, punto decimal, celdas vacías = dato faltante.',
            '  diccionario.csv    Etiqueta, escala, tipo y valores codificados de cada variable de datos.csv.',
            '  decisiones.csv     Una fila por decisión registrada (formato largo), con origen y tiempo de respuesta.',
            '  eventos.csv        Bitácora del motor: ingresos, rondas, pausas, exclusiones.',
            '  procedencia.json   Semilla, hash de la configuración congelada, condiciones, consentimientos y totales de control.',
            '  leer_en_spss.sps   Lee datos.csv en SPSS o PSPP con tipos, etiquetas y niveles de medida, y verifica los totales.',
            '  leer_en_r.R        Lo mismo en R base (sin paquetes).',
            '',
            'SPSS y PSPP: abra datos.sav (recomendado) o ejecute leer_en_spss.sps, que lee datos.csv y comprueba los totales.',
            'jamovi: menú (tres rayas) > Abrir > Examinar > datos.sav. Las etiquetas de valor y los niveles de medida se importan solos.',
            ...array_map(static fn ($w) => 'Aviso: ' . $w, $sav->warnings()),
            '',
            sprintf('Totales de control: %d filas; %d participantes; suma de payoff = %s; media de payoff = %s.', $t['n_rows'], $t['n_participants'], $t['sum_payoff'], $t['mean_payoff']),
            'Deben coincidir con el panel de resultados de RAM LAB con el mismo filtro (' . ($d->provenance['includes_bots'] ? 'incluye agentes programados' : 'solo personas') . ').',
            '',
            'Huellas SHA-256 de los archivos:',
            ...$sums,
            '',
        ]);
        foreach ($files as $n => $c) {
            $zip->addFromString($n, $c);
        }
        $zip->close();
        $out = (string) file_get_contents($tmp);
        @unlink($tmp);
        return $out;
    }

    private function moduleKey(int $experimentId): string
    {
        return (string) $this->db()->value(
            'SELECT g.module_key FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id JOIN games g ON g.id = gv.game_id WHERE eg.experiment_id = ? LIMIT 1',
            [$experimentId]
        );
    }

    private function columns(array $rows): array
    {
        $cols = [];
        foreach ($rows as $row) {
            foreach (array_keys($row) as $k) {
                $cols[$k] = true;
            }
        }
        return $cols ? array_keys($cols) : ['session', 'participant', 'round', 'role', 'payoff'];
    }
}
