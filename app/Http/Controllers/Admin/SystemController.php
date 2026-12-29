<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Admin;

use RamLab\Core\App;
use RamLab\Core\Audit;
use RamLab\Core\Auth;
use RamLab\Core\HttpException;
use RamLab\Core\Migrator;
use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Core\Session;
use RamLab\Engine\Registry;
use RamLab\Http\Controllers\Controller;
use RamLab\Services\BackupService;
use Throwable;

/** Mantenimiento: versión, actualización de la base de datos, catálogo y respaldos. */
final class SystemController extends Controller
{
    private function migrator(): Migrator
    {
        return new Migrator($this->db(), App::root() . '/database/migrations');
    }

    public function index(Request $r): Response
    {
        $pending = array_map('basename', $this->migrator()->pending());
        $applied = $this->db()->all('SELECT migration, applied_at FROM schema_migrations ORDER BY migration');
        return $this->view('admin/system', [
            'pending' => $pending,
            'applied' => $applied,
            'backups' => BackupService::list(),
            'php' => PHP_VERSION,
            'mysql' => (string) $this->db()->value('SELECT VERSION()'),
            'modules' => count(Registry::manifests()),
        ]);
    }

    /** Respaldo automático, migraciones pendientes y sincronización del catálogo. */
    public function update(Request $r): Response
    {
        try {
            $pending = $this->migrator()->pending();
            if ($pending) {
                (new BackupService($this->db()))->create(Auth::id(), 'antes-de-actualizar');
            }
            $applied = $this->migrator()->migrate();
            $sync = Registry::sync($this->db());
            App::markSchemaCurrent();
            Audit::log('sistema_actualizado', 'system', null, null, ['migrations' => $applied, 'catalog' => $sync]);
            Session::flash('ok', $applied
                ? 'Actualización aplicada (' . implode(', ', $applied) . '). Se guardó un respaldo previo. Catálogo: ' . $sync['added'] . ' juegos nuevos.'
                : 'La base de datos ya estaba al día. Catálogo sincronizado: ' . $sync['added'] . ' juegos nuevos.');
        } catch (Throwable $e) {
            App::logError($e);
            Session::flash('error', 'La actualización se detuvo: ' . $e->getMessage() . ' Puede restaurar el respaldo con phpMyAdmin › Importar.');
        }
        return Response::redirect('admin/sistema');
    }

    public function backup(Request $r): Response
    {
        try {
            $b = (new BackupService($this->db()))->create(Auth::id(), 'manual');
            Audit::log('respaldo_creado', 'system', null, null, $b);
            Session::flash('ok', 'Respaldo creado: ' . $b['filename'] . ' (' . number_format($b['size'] / 1024, 0, ',', '.') . ' KB).');
        } catch (Throwable $e) {
            App::logError($e);
            Session::flash('error', $e->getMessage());
        }
        return Response::redirect('admin/sistema');
    }

    public function download(Request $r): Response
    {
        $path = BackupService::path((string) $r->query('f', '')) ?? throw new HttpException(404, 'Respaldo no encontrado.');
        Audit::log('respaldo_descargado', 'system', null, null, ['file' => basename($path)]);
        return Response::download((string) file_get_contents($path), basename($path), 'application/gzip');
    }

    public function delete(Request $r): Response
    {
        $path = BackupService::path((string) $r->input('f', '')) ?? throw new HttpException(404, 'Respaldo no encontrado.');
        @unlink($path);
        Audit::log('respaldo_eliminado', 'system', null, null, ['file' => basename($path)]);
        Session::flash('ok', 'Respaldo eliminado.');
        return Response::redirect('admin/sistema');
    }
}
