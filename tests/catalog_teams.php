<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.7 (negociación de equipos y cadena de rumores): reglas, medidas y referencias
 * de cada juego, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/catalog_teams.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\SerialReproduction\SerialReproductionGame;
use RamLab\Games\TeamUltimatum\TeamUltimatumGame;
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
/* ------------------------------------------------ Ultimátum entre equipos (unidad) */
section('F-108 Negociación de equipos (lógica)');
$g = new TeamUltimatumGame();
$pt = cfg($g, ['structure' => 'teams', 'team_size' => 3, 'per_member' => 30, 'attempts' => 3]);
check($g->groupSize($pt) === 6 && TeamUltimatumGame::pie($pt) === 90, 'equipos de 3 y suma total 90 (30 por integrante)');
$m6 = [1 => 'proposer', 2 => 'proposer', 3 => 'proposer', 4 => 'responder', 5 => 'responder', 6 => 'responder'];
$st = $g->initGroupState($pt, $m6);
$c = cx($pt, $m6, $st);
check(array_column($g->pendingActions($c), 0) === [1, 2, 3] && $g->pendingActions($c)[0][1] === 'offer1', 'primero registran su oferta los tres proponentes');
check($g->chatChannel($c, 1) === 'team_proposer' && $g->chatChannel($c, 5) === 'team_responder', 'cada equipo tiene su propio canal de chat');
$d = ['1:offer1' => ['amount' => 30], '2:offer1' => ['amount' => 36], '3:offer1' => ['amount' => 30]];
$st2 = $g->applyAction(cx($pt, $m6, $st, $d), 3, 'offer1', ['amount' => 30]);
check($st2['stage'] === 'offer' && $st2['k'] === 2, 'si no hay unanimidad se pasa al segundo intento');
check(TeamUltimatumGame::median([30, 36, 30]) === 30 && TeamUltimatumGame::median([20, 30, 40, 50]) === 35, 'mediana para desempatar');
$d2 = $d + ['1:offer2' => ['amount' => 30], '2:offer2' => ['amount' => 30], '3:offer2' => ['amount' => 30]];
$st3 = $g->applyAction(cx($pt, $m6, $st2, $d2), 3, 'offer2', ['amount' => 30]);
check($st3['stage'] === 'vote' && $st3['offer'] === 30 && $st3['unanimous']['proposer'] === true && $st3['used']['proposer'] === 2, 'con unanimidad la oferta del equipo queda fijada');
$v = $g->viewFor(cx($pt, $m6, $st2, $d), 2);
check($v['prev'] === [30, 36, 30] && $v['k'] === 2, 'en el nuevo intento se muestran las propuestas anteriores');
$vote = $d2 + ['4:vote1' => ['accept' => true], '5:vote1' => ['accept' => false], '6:vote1' => ['accept' => true]];
$s4 = $st3;
foreach ([1, 2, 3] as $k) {
    $vv = $vote;
    for ($j = 2; $j <= $k; $j++) {
        $vv += ["4:vote$j" => ['accept' => true], "5:vote$j" => ['accept' => false], "6:vote$j" => ['accept' => true]];
    }
    $s4 = $g->applyAction(cx($pt, $m6, $s4, $vv), 6, "vote$k", ['accept' => true]);
}
check($s4['stage'] === 'done' && $s4['accepted'] === true && $s4['unanimous']['responder'] === false && $s4['used']['responder'] === 3, 'agotados los intentos decide la mayoría');
$r = $g->resolveGroup(cx($pt, $m6, $s4, $vv));
check($r['payoffs'][1] == 20 && $r['payoffs'][4] == 10, 'pagos: proponentes (90 − 30)/3 = 20; respondedores 30/3 = 10');
$av = $g->analyticVariables(cx($pt, $m6, $s4, $vv), 2, $r['outcome']);
check($av['offer_pct'] == 33.33 && $av['my_first'] === 36 && $av['unanimous'] === 1 && $av['attempts_used'] === 2, 'variables del proponente');
$tie = ['done' => 1];
$p2 = cfg($g, ['structure' => 'teams', 'team_size' => 2, 'per_member' => 30, 'attempts' => 1]);
$m4 = [1 => 'proposer', 2 => 'proposer', 3 => 'responder', 4 => 'responder'];
$s = ['stage' => 'vote', 'k' => 1, 'history' => [], 'offer' => 20, 'unanimous' => [], 'used' => []];
$s = $g->applyAction(cx($p2, $m4, $s, ['3:vote1' => ['accept' => true], '4:vote1' => ['accept' => false]]), 4, 'vote1', ['accept' => false]);
check($s['accepted'] === false, 'empate en la votación cuenta como rechazo');
$r = $g->resolveGroup(cx($p2, $m4, $s, []));
check(array_sum($r['payoffs']) == 0, 'si se rechaza, nadie recibe nada');
$pi = cfg($g, ['structure' => 'individuals', 'per_member' => 30]);
check($g->groupSize($pi) === 2 && TeamUltimatumGame::pie($pi) === 30 && $g->chatChannel(cx($pi, [1 => 'proposer', 2 => 'responder'], $g->initGroupState($pi, [])), 1) === null, 'control individual: dos personas, suma 30 y sin chat');
$bt = $g->bot('selfish');
check($bt->decide(cx($pt, $m6, $st), 1, 'offer1', Prng::derive(1, 'a'))['amount'] === 18 && $bt->decide(cx($pt, $m6, $st3), 4, 'vote1', Prng::derive(1, 'a'))['accept'] === true, 'agente interesado: ofrece 20 % y acepta lo positivo');
[$bad] = $g->validateAction($c, 1, 'offer1', ['amount' => 91]);
check($bad === null, 'rechaza ofertas mayores que la suma');

/* ------------------------------------------------ Cadena de rumores (unidad) */
section('D-76 Cadena de reproducción serial (lógica)');
$g = new SerialReproductionGame();
$ps = cfg($g, ['group_size' => 3, 'read_seconds' => 60, 'story' => 'market']);
$m3 = [1 => 'link', 2 => 'link', 3 => 'link'];
$st = $g->initGroupState($ps, $m3);
check($g->pendingActions(cx($ps, $m3, $st)) === [[1, 'read']], 'empieza leyendo el primer eslabón');
$v = $g->viewFor(cx($ps, $m3, $st), 1);
check(str_contains($v['text'], 'Mercado Los Pozos') && !isset($g->viewFor(cx($ps, $m3, $st), 2)['text']), 'solo el eslabón en turno ve el texto');
$cr = cx($ps, $m3, $st, ['1:read' => ['read' => true]]);
check($g->pendingActions($cr) === [[1, 'write']] && !isset($g->viewFor($cr, 1)['text']), 'tras la lectura el texto ya no se envía y toca escribir');
$st = $g->applyAction($cr, 1, 'write', ['text' => 'Un camión verde sin frenos chocó un puesto de frutas en el mercado Los Pozos; nadie salió herido.']);
check($st['pos'] === 1 && $g->pendingActions(cx($ps, $m3, $st, ['1:read' => ['read' => true]]))[0] === [2, 'read'], 'el mensaje pasa al segundo eslabón');
check(str_starts_with(SerialReproductionGame::input(cx($ps, $m3, $st), 1), 'Un camión verde'), 'el segundo eslabón recibe solo la versión del primero');
$st = $g->applyAction(cx($ps, $m3, $st), 2, 'write', ['text' => '', 'missing' => true]);
check(str_starts_with(SerialReproductionGame::input(cx($ps, $m3, $st), 2), 'Un camión verde'), 'si un eslabón no escribe, el siguiente recibe la última versión válida');
check(SerialReproductionGame::details('market', SerialReproductionGame::STORIES['market']['text']) === count(SerialReproductionGame::STORIES['market']['details']) && SerialReproductionGame::details('campus', SerialReproductionGame::STORIES['campus']['text']) === count(SerialReproductionGame::STORIES['campus']['details']), 'el original contiene todos sus detalles codificados');
check(SerialReproductionGame::details('market', 'Un camión verde sin frenos chocó un puesto de frutas en el mercado Los Pozos; nadie salió herido.') === 6, 'cuenta los detalles conservados (' . SerialReproductionGame::details('market', 'Un camión verde sin frenos chocó un puesto de frutas en el mercado Los Pozos; nadie salió herido.') . ')');
[$bad] = $g->validateAction(cx($ps, $m3, $st), 3, 'write', ['text' => '   ']);
check($bad === null, 'no acepta un texto vacío');
$st = $g->applyAction(cx($ps, $m3, $st), 3, 'write', ['text' => 'Hubo un accidente en el mercado.']);
check($g->isGroupComplete(cx($ps, $m3, $st)), 'la cadena termina con el último eslabón');
$r = $g->resolveGroup(cx($ps, $m3, $st));
$av = $g->analyticVariables(cx($ps, $m3, $st), 3, $r['outcome']);
check($av['position'] === 3 && $av['words_out'] === 6 && $av['details_out'] === 0 && $av['words_in'] === 18, 'variables del tercer eslabón (' . json_encode($av) . ')');
$b = $g->bot('leveler')->decide(cx($ps, $m3, $g->initGroupState($ps, $m3)), 1, 'write', Prng::derive(1, 'b'));
check(SerialReproductionGame::words($b['text']) < SerialReproductionGame::words(SerialReproductionGame::STORIES['market']['text']), 'el agente acorta el mensaje');

section('Partidas con base de datos');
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

[$exp, $sid, $h, $inst] = $mk('team_negotiation', ['structure' => 'teams', 'team_size' => 3, 'per_member' => 30, 'attempts' => 3], 6);
$side = [];
foreach ($h as $p) {
    [, $cc] = $peek($p);
    $side[$cc->members[(int) $p['id']]][] = $p;
}
$chat->post($side['proposer'][0], 'Ofrezcamos 30');
check(count($chat->read($side['proposer'][1], 0)['messages']) === 1 && count($chat->read($side['responder'][0], 0)['messages'] ?? []) === 0, 'el otro equipo no ve el chat del equipo proponente');
$chat->post($side['responder'][0], 'Aceptemos si es 30 o más');
check(count($chat->read($side['responder'][2], 0)['messages']) === 1 && count($chat->read($side['proposer'][2], 0)['messages']) === 1, 'cada equipo ve solo su conversación');
foreach ($side['proposer'] as $p) {
    $engine->submit($p, 'offer1', ['amount' => 30], null, 300);
}
foreach ($side['responder'] as $p) {
    $engine->submit($p, 'vote1', ['accept' => true], null, 300);
}
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'la negociación entre equipos termina');
$pts = array_map('floatval', $db->all('SELECT rw.points FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ? ORDER BY rw.participant_id', [$inst]) ? array_column($db->all('SELECT rw.points FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ?', [$inst]), 'points') : []);
check(count($pts) === 6 && array_sum($pts) == 90, 'se reparte la suma completa entre los seis (' . array_sum($pts) . ')');
$rows = $engine->analyticRows($exp);
check(count($rows) === 6 && $rows[0]['offer_pct'] !== null, 'filas analíticas de los seis integrantes');
check(count($chat->export($sid)) === 2, 'los mensajes de ambos equipos se exportan');

[$exp, $sid, $h, $inst] = $mk('rumor_chain', ['group_size' => 3, 'read_seconds' => 60, 'story' => 'campus'], 3);
$order = [];
foreach ($h as $p) {
    [, $cc] = $peek($p);
    $order[array_search((int) $p['id'], $cc->memberIds(), true)] = $p;
}
ksort($order);
foreach ($order as $i => $p) {
    $s0 = $engine->participantState($p);
    check(($s0['phase'] ?? '') === 'decide' && isset($s0['view']['text']), 'eslabón ' . ($i + 1) . ': recibe el texto para leer');
    $engine->submit($p, 'read', ['read' => true], null, 5000);
    $s1 = $engine->participantState($p);
    check(!isset($s1['view']['text']) && $s1['view']['pending'][0] === 'write', 'eslabón ' . ($i + 1) . ': después de leer ya no ve el texto');
    $engine->submit($p, 'write', ['text' => $i === 0 ? 'La biblioteca cierra tres semanas por remodelación; préstamos en el aula 204 del bloque B.' : 'La biblioteca cierra por obras.'], null, 9000);
}
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'la cadena de rumores termina');
$rows = $engine->analyticRows($exp);
usort($rows, static fn ($a, $b) => $a['position'] <=> $b['position']);
check(count($rows) === 3 && $rows[0]['details_out'] === 5 && $rows[2]['words_out'] === 5, 'filas por eslabón con palabras y detalles (' . $rows[0]['details_out'] . ', ' . $rows[2]['words_out'] . ')');

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
