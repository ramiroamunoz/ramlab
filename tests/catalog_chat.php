<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.6 (canal de mensajes, polarización y negociación salarial): reglas, medidas y referencias
 * de cada juego, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/catalog_chat.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Polarization\PolarizationGame;
use RamLab\Games\Salary\SalaryGame;
use RamLab\Services\ChatService;
use RamLab\Services\ExperimentService;
use RamLab\Services\SessionService;

$root = dirname(__DIR__);
require $root . '/app/Core/Autoloader.php';
RamLab\Core\Autoloader::register($root);
App::boot($root);
require $root . '/database/seeds/Seeder.php';

$passed = 0;
$failed = [];
function check(bool $c, string $n): void
{
    global $passed, $failed;
    if ($c) {
        $passed++;
    } else {
        $failed[] = $n;
        echo "  FALLA: $n\n";
    }
}
function section(string $t): void
{
    echo "\n== $t\n";
}
function cx(array $p, array $m, array $st, array $d = [], float $now = 0.0, array $bots = [], array $hist = []): GroupContext
{
    return new GroupContext($p, 1, 1, $m, $st, nest($d), $now, $hist, 99, $bots);
}
/** Convierte decisiones escritas como 'pid:tipo' => payload al formato del motor [pid][tipo]. */
function nest(array $d): array
{
    $out = [];
    foreach ($d as $k => $v) {
        if (is_string($k) && str_contains($k, ':')) {
            [$pid, $t] = explode(':', $k, 2);
            $out[(int) $pid][$t] = $v;
        } else {
            $out[$k] = $v;
        }
    }
    return $out;
}
/** Publicación del catálogo leída del manifiesto. */
function pub(string $key): array
{
    foreach (glob(dirname(__DIR__) . '/games/*/manifest.json') as $f) {
        foreach (json_decode(file_get_contents($f), true)['publishes'] as $p) {
            if ($p['key'] === $key) {
                return $p;
            }
        }
    }
    return [];
}
function cfg(object $g, array $in): array
{
    [$p, $e] = $g->validateConfig($in);
    if ($e) {
        echo '  (config) ' . json_encode($e, JSON_UNESCAPED_UNICODE) . "\n";
    }
    return $p;
}
/* ------------------------------------------------ Polarización (unidad) */
section('D-74 Polarización de grupo (lógica)');
$g = new PolarizationGame();
$pp = cfg($g, ['group_size' => 3, 'discuss_seconds' => 120]);
$m3 = [1 => 'member', 2 => 'member', 3 => 'member'];
$pre = ['1:pre' => ['job' => 3, 'thesis' => 3, 'loan' => 5, 'match' => 7], '2:pre' => ['job' => 3, 'thesis' => 5, 'loan' => 3, 'match' => 9], '3:pre' => ['job' => 5, 'thesis' => 3, 'loan' => 3, 'match' => 9]];
$c = cx($pp, $m3, ['stage' => 'pre']);
check(count($g->pendingActions($c)) === 3 && $g->chatChannel($c, 1) === null, 'primero se responde solo y el chat está cerrado');
[$bad] = $g->validateAction($c, 1, 'pre', ['job' => 4, 'thesis' => 3, 'loan' => 3, 'match' => 3]);
check($bad === null, 'solo acepta valores de la escala 1, 3, 5, 7, 9 o 10');
$st = $g->applyAction(cx($pp, $m3, ['stage' => 'pre'], $pre, 1000.0), 3, 'pre', $pre['3:pre']);
check($st['stage'] === 'discuss' && $st['discuss_ends'] == 1120.0, 'con todas las respuestas empieza la discusión con su plazo');
$cd = cx($pp, $m3, $st, $pre, 1050.0);
check($g->chatChannel($cd, 2) === 'group' && $g->pendingActions($cd)[0][1] === 'done' && $g->wakeAt($cd) == 1120.0, 'durante la discusión el chat del grupo está abierto');
$cdl = cx($pp, $m3, $st, $pre, 1121.0);
check(PolarizationGame::stage($cdl) === 'post' && $g->chatChannel($cdl, 2) === null && $g->pendingActions($cdl)[0][1] === 'post', 'al vencer el plazo se cierra el chat y se pasa a la segunda respuesta');
$done = $pre + ['1:done' => ['done' => true], '2:done' => ['done' => true], '3:done' => ['done' => true]];
check(PolarizationGame::stage(cx($pp, $m3, $st, $done, 1060.0)) === 'post', 'también termina cuando todos cierran la discusión');
$post = $done + ['1:post' => ['job' => 1, 'thesis' => 3, 'loan' => 3, 'match' => 9], '2:post' => ['job' => 3, 'thesis' => 3, 'loan' => 3, 'match' => 9], '3:post' => ['job' => 3, 'thesis' => 3, 'loan' => 3, 'match' => 9]];
$cf = cx($pp, $m3, ['stage' => 'done'], $post, 1100.0);
$r = $g->resolveGroup($cf);
$av = $g->analyticVariables($cf, 1, $r['outcome']);
check($av['pre_mean'] == 4.5 && $av['post_mean'] == 4.0 && $av['shift'] == -0.5, 'cambio individual: después − antes');
check($av['toward_group'] === 3, 'cuenta los ítems en que se movió hacia la tendencia inicial del grupo (' . $av['toward_group'] . ')');
check(array_sum($r['payoffs']) == 0, 'sin pagos (tarea de opinión)');

/* ------------------------------------------------ Negociación salarial (unidad) */
section('F-101 Negociación salarial (lógica)');
$g = new SalaryGame();
$ps = cfg($g, ['first' => 'employer', 'minutes' => 8, 'max_offers' => 4, 'candidate_min' => 5000, 'employer_max' => 7000, 'step' => 100]);
$m2 = [1 => 'employer', 2 => 'candidate'];
$st = ['offers' => [], 'acts' => [], 'agreed' => null, 't0' => 0.0, 'ends_at' => 480.0];
$c = cx($ps, $m2, $st, [], 10.0);
[$no, $err] = $g->validateAction($c, 2, 'act1', ['kind' => 'offer', 'amount' => 7500]);
check($no === null && str_contains($err, 'primera oferta'), 'si la regla lo exige, el candidato no puede ofertar primero');
[$okA] = $g->validateAction($c, 1, 'act1', ['kind' => 'accept']);
check($okA === null, 'no se puede aceptar si no hay oferta de la otra parte');
$st = $g->applyAction($c, 1, 'act1', ['kind' => 'offer', 'amount' => 5500]);
$c = cx($ps, $m2, $st, [], 20.0);
[$self] = $g->validateAction($c, 1, 'act2', ['kind' => 'accept']);
[$acc] = $g->validateAction($c, 2, 'act1', ['kind' => 'accept']);
check($self === null && $acc === ['kind' => 'accept', 'amount' => 5500], 'solo se acepta la última oferta de la otra parte');
check($g->chatChannel($c, 2) === 'pair' && count($g->pendingActions($c)) === 2, 'mientras negocian, chat abierto y ambas partes pueden actuar');
$st2 = $g->applyAction($c, 2, 'act1', $acc);
$c2 = cx($ps, $m2, $st2, [], 30.0);
check($g->isGroupComplete($c2) && $g->chatChannel($c2, 1) === null, 'la aceptación cierra la negociación y el chat');
$r = $g->resolveGroup($c2);
check($r['payoffs'][2] == 5.0 && $r['payoffs'][1] == 15.0, 'pagos: candidato (5500 − 5000)/100 = 5; empleadora (7000 − 5500)/100 = 15');
$av = $g->analyticVariables($c2, 1, $r['outcome']);
check($av['first_by'] === 'employer' && $av['made_first'] === 1 && $av['surplus_share'] == 0.75 && $av['agreed'] === 1, 'variables: primera oferta y proporción del excedente');
$late = cx($ps, $m2, $st, [], 481.0);
check($g->isGroupComplete($late) && array_sum($g->resolveGroup($late)['payoffs']) == 0, 'al vencer el plazo sin acuerdo, ambos reciben 0');
$full = $st;
foreach ([6900, 5600, 6800] as $i => $a) {
    $full['offers'][] = ['by' => $i % 2 ? 'employer' : 'candidate', 'amount' => $a, 't' => 1];
}
[$noMore] = $g->validateAction(cx($ps, $m2, $full, [], 50.0), 1, 'act3', ['kind' => 'offer', 'amount' => 6000]);
check($noMore === null, 'agotadas las ofertas formales solo queda aceptar');
[, $e] = $g->validateConfig(['first' => 'free', 'minutes' => 5, 'max_offers' => 6, 'candidate_min' => 7000, 'employer_max' => 6000, 'step' => 100]);
check($e !== [], 'exige una zona de acuerdo positiva');
$pr = cfg($g, ['first' => 'random', 'minutes' => 5, 'max_offers' => 6, 'candidate_min' => 5000, 'employer_max' => 7000, 'step' => 100]);
$fr = ['employer' => 0, 'candidate' => 0];
for ($k = 1; $k <= 200; $k++) {
    $fr[SalaryGame::firstRole(new GroupContext($pr, 1, $k, $m2, $st, [], 0.0, [], 7, []))]++;
}
check(min($fr) > 70, 'la regla al azar reparte la primera oferta entre ambos papeles (' . implode('/', $fr) . ')');
// Dos agentes negocian entre sí y llegan a un acuerdo dentro de la zona.
$bot = $g->bot('splitter');
$sb = ['offers' => [], 'acts' => [], 'agreed' => null, 't0' => 0.0, 'ends_at' => 480.0];
$pb = cfg($g, ['first' => 'employer', 'minutes' => 8, 'max_offers' => 12, 'candidate_min' => 5000, 'employer_max' => 7000, 'step' => 100]);
$turn = 1;
for ($i = 0; $i < 30 && $sb['agreed'] === null; $i++) {
    $cb = cx($pb, $m2, $sb, [], 10.0 + $i);
    $d = $bot->decide($cb, $turn, 'act', Prng::derive($i, 'b'));
    [$okd] = $g->validateAction($cb, $turn, 'act', $d);
    if ($okd === null) {
        break;
    }
    $sb = $g->applyAction($cb, $turn, 'act', $okd);
    $turn = $turn === 1 ? 2 : 1;
}
check($sb['agreed'] !== null && $sb['agreed']['amount'] >= 5000 && $sb['agreed']['amount'] <= 7000, 'dos agentes llegan a un acuerdo dentro de la zona (' . ($sb['agreed']['amount'] ?? '—') . ')');

/* ------------------------------------------------ Con base de datos: canal de mensajes */
section('Canal de mensajes con base de datos');
$cfg = ['host' => 'localhost', 'port' => 3306, 'name' => 'ramlab_test', 'user' => 'ramlab', 'pass' => 'ramlab'];
$adm = new PDO('mysql:host=localhost', 'ramlab', 'ramlab');
$adm->exec('DROP DATABASE IF EXISTS ramlab_test');
$adm->exec('CREATE DATABASE ramlab_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$db = new Database($cfg);
App::setDb($db);
(new Migrator($db, $root . '/database/migrations'))->migrate();
Seeder::run($db);
$sync = Registry::sync($db);
check($sync['added'] === 85, "catálogo con 85 juegos (hay {$sync['added']})");
check((int) $db->value("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'ramlab_test' AND table_name = 'chat_messages'") === 1, 'tabla chat_messages creada');
$uid = $db->insert('users', ['name' => 'T', 'email' => 't@t.bo', 'password_hash' => 'x', 'created_at' => $db->now()]);
$engine = new Engine($db);
$chat = new ChatService($db);
$peek = Closure::bind(function (array $participant) {
    $inst = $this->decorate($this->db->one('SELECT gi.*, s.status AS session_status FROM game_instances gi JOIN sessions s ON s.id = gi.session_id WHERE gi.session_id = ? ORDER BY gi.id DESC LIMIT 1', [$participant['session_id']]));
    $round = $this->loadRound($inst['id'], (int) $inst['current_round']);
    $gk = $this->groupOf($round, (int) $participant['id']);
    $grp = $round['state']['groups'][$gk];
    return [$inst, $this->ctx($inst['params'], (int) $round['round_no'], (int) $gk, $grp, $this->loadDecisions((int) $round['id']), microtime(true), [], $inst['seed'])];
}, $engine, Engine::class);
$mk = static function (string $key, array $game, int $n, int $rounds = 1) use ($db, $uid, $engine) {
    $f = (new ExperimentService($db))->formFields($key);
    [$exp, $errs] = (new ExperimentService($db))->create($uid, [
        'title' => "Prueba $key", 'game_key' => $key, 'purpose' => 'teaching',
        'engine' => ['modality' => 'pairs', 'rounds' => $rounds, 'decision_seconds' => 0, 'results_seconds' => 3, 'matching' => 'partner', 'bot_profile' => array_key_first($f['manifest']['bots'])],
        'game' => $game,
    ], false);
    if ($errs) {
        throw new RuntimeException(implode(' ', $errs));
    }
    $sid = (new SessionService($db))->open((int) $exp, $uid, null, 60);
    $code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]);
    $hs = [];
    for ($i = 0; $i < $n; $i++) {
        $j = (new SessionService($db))->join($code);
        (new SessionService($db))->confirm($j['participant']);
        $hs[] = $j['participant'];
    }
    $engine->start($sid);
    return [(int) $exp, $sid, $hs, (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sid])];
};
$err = static function (callable $f): int {
    try {
        $f();
        return 0;
    } catch (\RamLab\Core\HttpException $e) {
        return $e->status;
    }
};

[$exp, $sid, $h, $inst] = $mk('group_polarization', ['group_size' => 3, 'discuss_seconds' => 300], 3);
check($chat->read($h[0], 0)['open'] === false, 'antes de la discusión el chat está cerrado');
check($err(fn () => $chat->post($h[0], 'hola')) === 409, 'escribir con el chat cerrado devuelve 409');
foreach ($h as $i => $p) {
    $engine->submit($p, 'pre', ['job' => 3, 'thesis' => 5, 'loan' => 3 + 2 * $i, 'match' => 9], null, 1000);
}
$r0 = $chat->read($h[0], 0);
check($r0['open'] === true && count($r0['members']) === 3, 'en la discusión el chat se abre para los tres integrantes');
$chat->post($h[0], '  Yo   recomendaría arriesgar en el empleo  ');
$r1 = $chat->read($h[1], 0);
check(count($r1['messages']) === 1 && $r1['messages'][0]['body'] === 'Yo recomendaría arriesgar en el empleo' && !$r1['messages'][0]['mine'], 'los demás ven el mensaje (espacios normalizados)');
check($chat->read($h[0], 0)['messages'][0]['mine'] === true, 'quien escribe lo ve como propio');
check($r1['messages'][0]['from'] !== '?' && preg_match('/^[A-F]$/', $r1['messages'][0]['from']) === 1, 'el remitente aparece con una letra anónima');
check($err(fn () => $chat->post($h[0], 'otra')) === 429, 'limita los mensajes demasiado seguidos');
check($err(fn () => $chat->post($h[1], str_repeat('a', 401))) === 422 && $err(fn () => $chat->post($h[1], '   ')) === 422, 'rechaza mensajes vacíos o de más de 400 caracteres');
usleep(850000);
$chat->post($h[1], '<b>De acuerdo</b>');
$r2 = $chat->read($h[2], $r1['messages'][0]['id']);
check(count($r2['messages']) === 1 && $r2['messages'][0]['body'] === '<b>De acuerdo</b>', 'lectura incremental desde el último mensaje; el texto se guarda tal cual y se escapa al mostrarlo');
foreach ($h as $p) {
    $engine->submit($p, 'done', ['done' => true], null, 500);
}
check($chat->read($h[0], 0)['open'] === false, 'al terminar la discusión el chat se cierra');
foreach ($h as $p) {
    $engine->submit($p, 'post', ['job' => 1, 'thesis' => 5, 'loan' => 3, 'match' => 9], null, 800);
}
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'la partida de polarización termina');
$rows = $engine->analyticRows($exp);
check(count($rows) === 3 && $rows[0]['shift'] !== null, 'filas analíticas con el cambio individual');
$ex = $chat->export($sid);
check(count($ex) === 2 && isset($ex[0]['participant'], $ex[0]['message'], $ex[0]['round']) && !isset($ex[0]['participant_id']), 'exportación de mensajes con códigos anónimos');

[$exp, $sid, $h, $inst] = $mk('salary_negotiation', ['first' => 'employer', 'minutes' => 8, 'max_offers' => 6, 'candidate_min' => 5000, 'employer_max' => 7000, 'step' => 100], 2);
$roleOf = [];
foreach ($h as $p) {
    [, $cc] = $peek($p);
    $roleOf[$cc->members[(int) $p['id']]] = $p;
}
$st = $engine->participantState($roleOf['candidate']);
check(($st['phase'] ?? '') === 'decide' && $chat->read($roleOf['candidate'], 0)['open'] === true, 'la negociación empieza con el chat abierto');
try {
    $rj = $engine->submit($roleOf['candidate'], $st['view']['pending'][0], ['kind' => 'offer', 'amount' => 7000], null, 100);
    $rejected = empty($rj['ok']);
} catch (Throwable $ex) {
    $rejected = true;
}
check($rejected && (int) $db->value("SELECT COUNT(*) FROM decisions d JOIN rounds r ON r.id = d.round_id WHERE r.game_instance_id = ?", [$inst]) === 0, 'el candidato no puede abrir con una oferta');
$se = $engine->participantState($roleOf['employer']);
$engine->submit($roleOf['employer'], $se['view']['pending'][0], ['kind' => 'offer', 'amount' => 6000], null, 100);
$chat->post($roleOf['candidate'], 'Puedo considerar algo más alto');
$sc = $engine->participantState($roleOf['candidate']);
check(count($sc['view']['offers']) === 1 && !$sc['view']['offers'][0]['mine'], 'el candidato ve la oferta de la empleadora');
$engine->submit($roleOf['candidate'], $sc['view']['pending'][0], ['kind' => 'accept'], null, 100);
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'la aceptación termina la negociación');
$rw = $db->all('SELECT participant_id, points FROM rewards');
$pts = [];
foreach ($db->all('SELECT rw.participant_id, rw.points FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ?', [$inst]) as $x) {
    $pts[(int) $x['participant_id']] = (float) $x['points'];
}
check($pts[(int) $roleOf['candidate']['id']] == 10 && $pts[(int) $roleOf['employer']['id']] == 10, 'pagos con acuerdo en 6000: 10 y 10 puntos');
check($chat->read($roleOf['employer'], 0)['open'] === false, 'tras el acuerdo el chat se cierra');

[$exp, $sid, $h, $inst] = $mk('salary_negotiation', ['first' => 'free', 'minutes' => 2, 'max_offers' => 6, 'candidate_min' => 5000, 'employer_max' => 7000, 'step' => 100], 2);
foreach ($db->all("SELECT id, state_json FROM rounds WHERE game_instance_id = ? AND status = 'open'", [$inst]) as $rr) {
    $rs = json_decode($rr['state_json'], true);
    foreach ($rs['groups'] as &$gr) {
        $gr['state']['ends_at'] = 1.0;
        $gr['state']['wake_at'] = 1.0;
    }
    unset($gr);
    $db->update('rounds', ['state_json' => json_encode($rs)], 'id = ?', [$rr['id']]);
}
$engine->tick($inst);
$res = (int) $db->value("SELECT COUNT(*) FROM rounds WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
check($res === 1 && (float) $db->value('SELECT SUM(rw.points) FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ?', [$inst]) == 0, 'al vencer el plazo sin acuerdo la ronda se resuelve con 0 para ambos');

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
