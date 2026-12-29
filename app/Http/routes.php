<?php
declare(strict_types=1);

use RamLab\Core\Router;
use RamLab\Http\Controllers\Admin\AuditController;
use RamLab\Http\Controllers\Admin\GamesController;
use RamLab\Http\Controllers\Admin\SystemController;
use RamLab\Http\Controllers\Admin\UsersController;
use RamLab\Http\Controllers\AuthController;
use RamLab\Http\Controllers\HomeController;
use RamLab\Http\Controllers\Lab\AnalysisController;
use RamLab\Http\Controllers\Lab\ConditionsController;
use RamLab\Http\Controllers\Lab\DesignsController;
use RamLab\Http\Controllers\Lab\HelpController;
use RamLab\Http\Controllers\Lab\ExperimentsController;
use RamLab\Http\Controllers\Lab\LibraryController;
use RamLab\Http\Controllers\Lab\QuestionnairesController;
use RamLab\Http\Controllers\Lab\ResultsController;
use RamLab\Http\Controllers\Lab\SessionsController;
use RamLab\Http\Controllers\Play\PlayController;

return static function (Router $r): void {
    $lab = ['auth', 'role:docente,investigador'];
    $labPost = ['auth', 'csrf', 'role:docente,investigador'];
    $admin = ['auth', 'role:admin'];
    $adminPost = ['auth', 'csrf', 'role:admin'];

    // Público
    $r->get('/', [HomeController::class, 'index']);
    $r->get('/login', [AuthController::class, 'showLogin'], ['guest']);
    $r->post('/login', [AuthController::class, 'login'], ['guest', 'csrf']);
    $r->post('/logout', [AuthController::class, 'logout'], ['auth', 'csrf']);
    $r->get('/cuenta', [AuthController::class, 'account'], ['auth']);
    $r->post('/cuenta/clave', [AuthController::class, 'changePassword'], ['auth', 'csrf']);

    // Participante
    $r->get('/jugar', [PlayController::class, 'joinForm']);
    $r->post('/jugar', [PlayController::class, 'join'], ['csrf']);
    $r->get('/sala', [PlayController::class, 'room']);
    $r->post('/sala/confirmar', [PlayController::class, 'confirm'], ['csrf']);
    $r->get('/sala/salir', [PlayController::class, 'leave']);
    $r->get('/sala/cuestionario', [PlayController::class, 'questionnaire']);
    $r->post('/sala/cuestionario', [PlayController::class, 'saveQuestionnaire'], ['csrf']);
    $r->get('/api/play/state', [PlayController::class, 'state']);
    $r->post('/api/play/decision', [PlayController::class, 'decision'], ['csrf']);
    $r->get('/api/play/chat', [PlayController::class, 'chat']);
    $r->post('/api/play/chat', [PlayController::class, 'chatPost'], ['csrf']);
    $r->get('/game-assets/{module}/{file}', [PlayController::class, 'gameAsset']);

    // Laboratorio (docente / investigador)
    $r->get('/lab', [ExperimentsController::class, 'dashboard'], $lab);
    $r->get('/lab/biblioteca', [LibraryController::class, 'index'], $lab);
    $r->get('/lab/biblioteca/{key}', [LibraryController::class, 'show'], $lab);
    $r->get('/lab/ayuda', [HelpController::class, 'index'], $lab);
    $r->get('/lab/ayuda/manual.md', [HelpController::class, 'download'], $lab);
    $r->get('/lab/disenos', [DesignsController::class, 'index'], $lab);
    $r->get('/lab/disenos/{key}', [DesignsController::class, 'show'], $lab);
    $r->post('/lab/disenos/{key}/usar', [DesignsController::class, 'use'], $labPost);
    $r->post('/lab/disenos/{key}/visibilidad', [DesignsController::class, 'visibility'], $labPost);
    $r->post('/lab/disenos/{key}/eliminar', [DesignsController::class, 'delete'], $labPost);
    $r->post('/lab/experimentos/{id}/guardar-diseno', [DesignsController::class, 'store'], $labPost);
    $r->get('/lab/experimentos', [ExperimentsController::class, 'index'], $lab);
    $r->get('/lab/experimentos/nuevo/{key}', [ExperimentsController::class, 'create'], $lab);
    $r->post('/lab/experimentos', [ExperimentsController::class, 'store'], $labPost);
    $r->get('/lab/experimentos/{id}', [ExperimentsController::class, 'show'], $lab);
    $r->post('/lab/experimentos/{id}/duplicar', [ExperimentsController::class, 'duplicate'], $labPost);
    $r->post('/lab/experimentos/{id}/archivar', [ExperimentsController::class, 'archive'], $labPost);
    $r->post('/lab/experimentos/{id}/sesiones', [SessionsController::class, 'open'], $labPost);
    $r->get('/lab/experimentos/{id}/condiciones/nueva', [ConditionsController::class, 'form'], $lab);
    $r->post('/lab/experimentos/{id}/condiciones/nueva', [ConditionsController::class, 'save'], $labPost);
    $r->get('/lab/experimentos/{id}/condiciones/{cid}', [ConditionsController::class, 'form'], $lab);
    $r->post('/lab/experimentos/{id}/condiciones/{cid}', [ConditionsController::class, 'save'], $labPost);
    $r->post('/lab/experimentos/{id}/condiciones/{cid}/eliminar', [ConditionsController::class, 'delete'], $labPost);
    $r->post('/lab/experimentos/{id}/diseno', [ConditionsController::class, 'design'], $labPost);
    $r->post('/lab/experimentos/{id}/consentimiento', [ConditionsController::class, 'consent'], $labPost);
    $r->post('/lab/experimentos/{id}/cuestionarios', [ExperimentsController::class, 'attachQuestionnaire'], $labPost);
    $r->post('/lab/experimentos/{id}/cuestionarios/{eqid}/quitar', [ExperimentsController::class, 'detachQuestionnaire'], $labPost);
    $r->get('/lab/cuestionarios', [QuestionnairesController::class, 'index'], $lab);
    $r->post('/lab/cuestionarios', [QuestionnairesController::class, 'store'], $labPost);
    $r->get('/lab/cuestionarios/{id}', [QuestionnairesController::class, 'show'], $lab);
    $r->get('/lab/cuestionarios/{id}/vista-previa', [QuestionnairesController::class, 'preview'], $lab);
    $r->post('/lab/cuestionarios/{id}/duplicar', [QuestionnairesController::class, 'duplicate'], $labPost);
    $r->post('/lab/cuestionarios/{id}/preguntas', [QuestionnairesController::class, 'addQuestion'], $labPost);
    $r->post('/lab/cuestionarios/{id}/preguntas/{qid}/eliminar', [QuestionnairesController::class, 'deleteQuestion'], $labPost);
    $r->post('/lab/cuestionarios/{id}/preguntas/{qid}/mover', [QuestionnairesController::class, 'move'], $labPost);
    $r->get('/lab/sesiones/{id}', [SessionsController::class, 'show'], $lab);
    $r->get('/lab/sesiones/{id}/proyectar', [SessionsController::class, 'project'], $lab);
    $r->get('/lab/sesiones/{id}/mensajes.csv', [SessionsController::class, 'messages'], $lab);
    $r->post('/lab/sesiones/{id}/iniciar', [SessionsController::class, 'start'], $labPost);
    $r->post('/lab/sesiones/{id}/pausar', [SessionsController::class, 'pause'], $labPost);
    $r->post('/lab/sesiones/{id}/reanudar', [SessionsController::class, 'resume'], $labPost);
    $r->post('/lab/sesiones/{id}/cerrar', [SessionsController::class, 'close'], $labPost);
    $r->get('/api/lab/sesiones/{id}/monitor', [SessionsController::class, 'monitor'], $lab);
    $r->get('/lab/experimentos/{id}/resultados', [ResultsController::class, 'show'], $lab);
    $r->get('/api/lab/experimentos/{id}/resultados', [ResultsController::class, 'data'], $lab);
    $r->get('/lab/experimentos/{id}/analisis', [AnalysisController::class, 'show'], $lab);
    $r->get('/api/lab/experimentos/{id}/analisis', [AnalysisController::class, 'data'], $lab);
    $r->get('/lab/experimentos/{id}/analisis/guion.R', [AnalysisController::class, 'script'], $lab);
    $r->get('/lab/experimentos/{id}/exportar.csv', [ResultsController::class, 'csv'], $lab);
    $r->get('/lab/experimentos/{id}/diccionario.csv', [ResultsController::class, 'dictionary'], $lab);
    $r->get('/lab/experimentos/{id}/exportar/{fmt}', [ResultsController::class, 'export'], $lab);

    // Administración
    $r->get('/admin/usuarios', [UsersController::class, 'index'], $admin);
    $r->post('/admin/usuarios', [UsersController::class, 'store'], $adminPost);
    $r->post('/admin/usuarios/{id}/estado', [UsersController::class, 'toggle'], $adminPost);
    $r->post('/admin/usuarios/{id}/roles', [UsersController::class, 'roles'], $adminPost);
    $r->post('/admin/usuarios/{id}/clave', [UsersController::class, 'resetPassword'], $adminPost);
    $r->get('/admin/juegos', [GamesController::class, 'index'], $admin);
    $r->post('/admin/juegos/sincronizar', [GamesController::class, 'sync'], $adminPost);
    $r->post('/admin/juegos/{id}/estado', [GamesController::class, 'toggle'], $adminPost);
    $r->get('/admin/auditoria', [AuditController::class, 'index'], $admin);
    $r->get('/admin/sistema', [SystemController::class, 'index'], $admin);
    $r->post('/admin/sistema/actualizar', [SystemController::class, 'update'], $adminPost);
    $r->post('/admin/sistema/respaldo', [SystemController::class, 'backup'], $adminPost);
    $r->get('/admin/sistema/respaldo/descargar', [SystemController::class, 'download'], $admin);
    $r->post('/admin/sistema/respaldo/eliminar', [SystemController::class, 'delete'], $adminPost);
};
