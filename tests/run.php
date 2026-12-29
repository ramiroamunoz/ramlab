<?php
declare(strict_types=1);

/**
 * Pruebas del núcleo, del motor y del Ultimátum.
 * Uso (en el equipo de desarrollo, nunca en producción):
 *   RAMLAB_TEST_DB=ramlab_test RAMLAB_TEST_USER=... RAMLAB_TEST_PASS=... php tests/run.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\HttpException;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Matcher;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Ultimatum\UltimatumGame;
use RamLab\Services\ExperimentService;
use RamLab\Services\SessionService;

$root = dirname(__DIR__);
require $root . '/app/Core/Autoloader.php';
RamLab\Core\Autoloader::register($root);
App::boot($root);
require $root . '/database/seeds/Seeder.php';

$passed = 0;
$failed = [];
function check(bool $cond, string $name): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
    } else {
        $failed[] = $name;
        echo "  FALLA: $name\n";
    }
}
function section(string $t): void
{
    echo "\n== $t\n";
}

/* --------------------------------------------------------------------- PRNG */
section('Prng (xoshiro128**)');
$a = Prng::derive(42, 'x');
$b = Prng::derive(42, 'x');
$seqA = array_map(fn () => $a->nextUint32(), range(1, 20));
$seqB = array_map(fn () => $b->nextUint32(), range(1, 20));
check($seqA === $seqB, 'misma semilla, misma secuencia');
check(Prng::derive(42, 'y')->nextUint32() !== $seqA[0], 'otra etiqueta, otra secuencia');
$p = Prng::derive(7, 'dist');
$counts = array_fill(1, 6, 0);
for ($i = 0; $i < 60000; $i++) {
    $counts[$p->int(1, 6)]++;
}
check(min($counts) > 9500 && max($counts) < 10500, 'distribución uniforme aproximada en int(1,6)');
$f = Prng::derive(1, 'f');
$okRange = true;
for ($i = 0; $i < 10000; $i++) {
    $v = $f->float();
    $okRange = $okRange && $v >= 0 && $v < 1;
}
check($okRange, 'float() en [0,1)');

/* ------------------------------------------------------------------ Matcher */
section('Matcher');
$pids = range(1, 8);
$g = Matcher::form($pids, 2, 1, 'stranger', 'random', null, [], [], Prng::derive(1, 'm'));
$all = array_merge(...array_map('array_values', $g));
sort($all);
check(count($g) === 4 && $all === $pids, 'stranger: 4 parejas con todos los participantes');
check(count(array_filter($g, fn ($x) => isset($x[0], $x[1]))) === 4, 'cada pareja tiene una posición 0 y una 1');

$slots = [];
$history = [];
$repeat = false;
for ($r = 1; $r <= 4; $r++) {
    $groups = Matcher::form($pids, 2, $r, 'perfect_stranger', 'fixed', null, $slots, $history, Prng::derive(9, "r$r"));
    foreach ($groups as $grp) {
        foreach ($grp as $s => $pid) {
            if ($r > 1 && $slots[$pid] !== $s) {
                check(false, 'roles fijos se mantienen');
            }
            $slots[$pid] = $s;
        }
        foreach (Matcher::pairsOf($grp) as $k) {
            if (isset($history[$k])) {
                $repeat = true;
            }
            $history[$k] = ($history[$k] ?? 0) + 1;
        }
    }
}
check(!$repeat, 'perfect_stranger: 4 rondas con 8 participantes sin repetir compañero');

$fixed = [[1, 2], [3, 4]];
$r1 = Matcher::form([1, 2, 3, 4], 2, 1, 'partner', 'alternate', $fixed, [], [], Prng::derive(3, 'a'));
$prev = [];
foreach ($r1 as $grp) {
    foreach ($grp as $s => $pid) {
        $prev[$pid] = $s;
    }
}
$r2 = Matcher::form([1, 2, 3, 4], 2, 2, 'partner', 'alternate', $fixed, $prev, [], Prng::derive(3, 'b'));
$swapped = true;
foreach ($r2 as $grp) {
    foreach ($grp as $s => $pid) {
        $swapped = $swapped && $s === 1 - $prev[$pid];
    }
}
check($swapped, 'partner + alternate: los roles se intercambian en la ronda 2');

/* --------------------------------------------------------- Ultimátum (puro) */
section('Ultimátum: reglas y pagos');
$u = new UltimatumGame();
[$params, $err] = $u->validateConfig(['endowment' => 100, 'step' => 10, 'elicitation' => 'direct', 'veto' => '1', 'frame' => 'neutral', 'unit' => 'Bs']);
check($err === [], 'configuración válida sin errores');
[, $err2] = $u->validateConfig(['endowment' => 100, 'step' => 30]);
check(isset($err2['step']), 'rechaza dotación no múltiplo del incremento');
$params += ['rounds' => 1, 'decision_seconds' => 0];
$members = [10 => 'proposer', 11 => 'responder'];
$ctx = new GroupContext($params, 1, 1, $members, $u->initGroupState($params, $members), [], 0.0);
check($u->pendingActions($ctx) === [[10, 'offer']], 'directa: primero ofrece el proponente');
[, $e] = $u->validateAction($ctx, 10, 'offer', ['offer' => 35]);
check($e !== null, 'rechaza oferta que no es múltiplo del incremento');
[, $e] = $u->validateAction($ctx, 10, 'offer', ['offer' => 120]);
check($e !== null, 'rechaza oferta mayor que la dotación');
[, $e] = $u->validateAction($ctx, 11, 'offer', ['offer' => 30]);
check($e !== null, 'el respondente no puede ofrecer');
[$clean] = $u->validateAction($ctx, 10, 'offer', ['offer' => 30]);
$ctx2 = $ctx->withDecision(10, 'offer', $clean);
$ctx2 = $ctx2->withState($u->applyAction($ctx2, 10, 'offer', $clean));
check($ctx2->state['stage'] === 'respond', 'tras la oferta pasa a la etapa de respuesta');
check(($u->viewFor($ctx2, 11)['offer'] ?? null) === 30, 'el respondente ve la oferta en su etapa');
check(!isset($u->viewFor($ctx, 11)['offer']), 'el respondente no ve oferta antes de que exista');
$ctxA = $ctx2->withDecision(11, 'respond', ['accept' => true]);
$ctxA = $ctxA->withState($u->applyAction($ctxA, 11, 'respond', ['accept' => true]));
$res = $u->resolveGroup($ctxA);
check($res['payoffs'] === [10 => 70, 11 => 30], 'aceptada: 70 / 30');
$ctxR = $ctx2->withDecision(11, 'respond', ['accept' => false]);
$res = $u->resolveGroup($ctxR->withState(['stage' => 'done']));
check($res['payoffs'] === [10 => 0, 11 => 0], 'rechazada: 0 / 0');

[$ps] = $u->validateConfig(['endowment' => 100, 'step' => 10, 'elicitation' => 'strategy', 'veto' => '1', 'frame' => 'neutral']);
$c = new GroupContext($ps, 1, 1, $members, $u->initGroupState($ps, $members), [], 0.0);
check(count($u->pendingActions($c)) === 2, 'estrategia: oferta y umbral simultáneos');
$c = $c->withDecision(10, 'offer', ['offer' => 20])->withDecision(11, 'threshold', ['threshold' => 30]);
$res = $u->resolveGroup($c->withState(['stage' => 'done']));
check($res['outcome']['accepted'] === false && $res['payoffs'][11] === 0, 'estrategia: oferta 20 < umbral 30 se rechaza');
$view = $u->viewFor($c->withState(['stage' => 'done']), 10, $res['outcome']);
check(!isset($view['outcome']['threshold']), 'el proponente no conoce el umbral del respondente');

[$pd] = $u->validateConfig(['endowment' => 100, 'step' => 10, 'veto' => '0', 'elicitation' => 'strategy']);
check($pd['elicitation'] === 'direct', 'Dictador fuerza respuesta directa');
$c = new GroupContext($pd, 1, 1, $members, $u->initGroupState($pd, $members), [], 0.0);
$c = $c->withDecision(10, 'offer', ['offer' => 10]);
$c = $c->withState($u->applyAction($c, 10, 'offer', ['offer' => 10]));
check($u->isGroupComplete($c), 'Dictador: se resuelve tras la oferta');
check($u->resolveGroup($c)['payoffs'] === [10 => 90, 11 => 10], 'Dictador: 90 / 10');

[$pp] = $u->validateConfig(['endowment' => 100, 'step' => 10, 'veto' => '1', 'frame' => 'price']);
$c = new GroupContext($pp, 1, 1, $members, ['stage' => 'offer'], [], 0.0);
[$cl] = $u->validateAction($c, 10, 'offer', ['price' => 60]);
check($cl === ['offer' => 40, 'price' => 60], 'compraventa: precio 60 equivale a oferta 40');

foreach (['fair', 'rational', 'threshold', 'random'] as $bk) {
    $bot = $u->bot($bk);
    $bc = new GroupContext($params + ['bot_offer_pct' => 40, 'bot_accept_pct' => 30], 1, 1, $members, ['stage' => 'offer'], [], 0.0);
    $offer = $bot->decide($bc, 10, 'offer', Prng::derive(1, $bk));
    [, $e] = $u->validateAction($bc, 10, 'offer', $offer);
    check($e === null, "agente $bk produce ofertas válidas");
}
$bc = new GroupContext($params, 1, 1, $members, ['stage' => 'respond'], [10 => ['offer' => ['offer' => 30]]], 0.0);
check($u->bot('fair')->decide($bc, 11, 'respond', Prng::derive(1, 'r'))['accept'] === false, 'equitativo rechaza 30 de 100');
check($u->bot('rational')->decide($bc, 11, 'respond', Prng::derive(1, 'r'))['accept'] === true, 'racional acepta 30 de 100');

/* --------------------------------------------------------- Integración (BD) */
section('Integración con base de datos');
$cfg = [
    'host' => getenv('RAMLAB_TEST_HOST') ?: 'localhost',
    'port' => 3306,
    'name' => getenv('RAMLAB_TEST_DB') ?: 'ramlab_test',
    'user' => getenv('RAMLAB_TEST_USER') ?: 'ramlab',
    'pass' => getenv('RAMLAB_TEST_PASS') ?: 'ramlab',
];
$admin = new PDO("mysql:host={$cfg['host']}", $cfg['user'], $cfg['pass']);
$admin->exec("DROP DATABASE IF EXISTS `{$cfg['name']}`");
$admin->exec("CREATE DATABASE `{$cfg['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$db = new Database($cfg);
App::setDb($db);
$applied = (new Migrator($db, $root . '/database/migrations'))->migrate();
check(count($applied) === 23, 'veintitrés migraciones aplicadas');
$tables = (int) $db->value("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = ?", [$cfg['name']]);
check($tables === 39, "39 tablas creadas (hay $tables)");
Seeder::run($db);
$sync = Registry::sync($db);
check($sync['added'] === 85, 'catálogo: los 85 juegos inscritos');
$uid = $db->insert('users', ['name' => 'Prueba', 'email' => 't@t.bo', 'password_hash' => 'x', 'created_at' => $db->now()]);

function makeExperiment(Database $db, int $uid, array $engine, array $game, int $seed): int
{
    [$id, $errors] = (new ExperimentService($db))->create($uid, [
        'title' => 'Prueba', 'purpose' => 'research', 'consent_text' => str_repeat('Consiento participar en este estudio. ', 2),
        'seed' => (string) $seed, 'game_key' => 'ultimatum',
        'engine' => $engine, 'game' => $game,
    ], true);
    if ($errors) {
        print_r($errors);
    }
    return (int) $id;
}

function joinHumans(Database $db, int $sessionId, int $n): array
{
    $code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sessionId]);
    $svc = new SessionService($db);
    $out = [];
    for ($i = 0; $i < $n; $i++) {
        $j = $svc->join($code);
        $svc->confirm($j['participant']);
        $out[] = $db->one('SELECT * FROM participants WHERE id = ?', [$j['participant']['id']]);
    }
    return $out;
}

/** Juega todas las decisiones pendientes de los humanos con una regla simple. */
function playRound(Engine $eng, Database $db, array $humans): int
{
    $n = 0;
    foreach ([1, 2] as $pass) {
        foreach ($humans as $h) {
            $st = $eng->participantState($h);
            if (($st['phase'] ?? '') !== 'decide') {
                continue;
            }
            foreach ($st['view']['pending'] as $type) {
                $payload = match ($type) {
                    'offer' => ['offer' => 40],
                    'respond' => ['accept' => ($st['view']['offer'] ?? 0) >= 30],
                    'threshold' => ['threshold' => 30],
                };
                $r = $eng->submit($h, $type, $payload, sprintf('%08x-0000-4000-8000-%012x', crc32($h['code'] . $type . $st['round']), $h['id']), 1500);
                $n += empty($r['duplicate']) ? 1 : 0;
            }
        }
    }
    return $n;
}

$engine = new Engine($db);
$eParams = ['modality' => 'pairs', 'matching' => 'stranger', 'role_assignment' => 'random', 'rounds' => 3, 'decision_seconds' => 0, 'results_seconds' => 3, 'timeout_policy' => 'bot_substitute', 'bot_profile' => 'fair', 'payment_rule' => 'random_round'];
$gParams = ['endowment' => 100, 'step' => 10, 'elicitation' => 'direct', 'veto' => '1', 'frame' => 'neutral', 'unit' => 'Bs'];
$exp = makeExperiment($db, $uid, $eParams, $gParams, 12345);
check($exp > 0, 'experimento creado');
$sess = (new SessionService($db))->open($exp, $uid, 'Grupo A', 60);
check($db->value('SELECT status FROM experiments WHERE id = ?', [$exp]) === 'locked', 'la configuración se congela al abrir la sesión');
$hash = $db->value('SELECT config_hash FROM experiments WHERE id = ?', [$exp]);
check(hash('sha256', $db->value('SELECT config_snapshot_json FROM experiments WHERE id = ?', [$exp])) === $hash, 'hash SHA-256 coincide con la configuración congelada');

$humans = joinHumans($db, $sess, 7);
$engine->start($sess);
$bots = (int) $db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND is_bot = 1', [$sess]);
check($bots === 1, '7 humanos: se agrega 1 agente para completar parejas');
$roles = $db->all("SELECT pa.role, COUNT(*) n FROM pairings pa JOIN rounds r ON r.id = pa.round_id JOIN game_instances gi ON gi.id = r.game_instance_id WHERE gi.session_id = ? AND r.round_no = 1 GROUP BY pa.role", [$sess]);
check(count($roles) === 2 && (int) $roles[0]['n'] === 4 && (int) $roles[1]['n'] === 4, 'ronda 1: 4 proponentes y 4 respondentes');

$inst = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sess]);
$made = playRound($engine, $db, $humans);
$r1 = $db->one('SELECT status FROM rounds WHERE game_instance_id = ? AND round_no = 1', [$inst]);
check($r1['status'] === 'resolved', 'ronda 1 resuelta cuando todos decidieron');

// Decisión duplicada con la misma clave de idempotencia
$someone = $humans[0];
$dupKey = sprintf('%08x-0000-4000-8000-%012x', crc32($someone['code'] . 'offer' . 1), $someone['id']);
$exists = $db->value('SELECT COUNT(*) FROM decisions WHERE idempotency_key = ?', [$dupKey]);
if ($exists) {
    $r = $engine->submit($someone, 'offer', ['offer' => 40], $dupKey, 100);
    check(!empty($r['duplicate']), 'reenvío con la misma clave no duplica la decisión');
} else {
    check(true, 'reenvío idempotente (el participante no era proponente en la ronda 1)');
}

// Avanzar rondas: forzar fin del tiempo de resultados
for ($round = 2; $round <= 3; $round++) {
    $db->run("UPDATE rounds SET state_json = JSON_SET(state_json, '$.results_until', 0) WHERE game_instance_id = ? AND round_no = ?", [$inst, $round - 1]);
    $engine->tick($inst);
    check((int) $db->value('SELECT current_round FROM game_instances WHERE id = ?', [$inst]) === $round, "se abre la ronda $round");
    playRound($engine, $db, $humans);
}
$st = $db->one('SELECT status, state_json FROM game_instances WHERE id = ?', [$inst]);
check($st['status'] === 'finished', 'la partida termina tras la ronda 3');
$pr = json_decode($st['state_json'], true)['payment_round'];
check($pr >= 1 && $pr <= 3, 'se sorteó una ronda de pago');
$decisions = (int) $db->value('SELECT COUNT(*) FROM decisions d JOIN rounds r ON r.id = d.round_id WHERE r.game_instance_id = ?', [$inst]);
check($decisions === 3 * 8, "3 rondas × 4 parejas × 2 decisiones = 24 (hay $decisions)");
$dupes = (int) $db->value('SELECT COUNT(*) FROM (SELECT round_id, participant_id, action_type, COUNT(*) c FROM decisions GROUP BY 1,2,3 HAVING c > 1) x');
check($dupes === 0, 'sin decisiones duplicadas');
$rewards = (int) $db->value('SELECT COUNT(*) FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ?', [$inst]);
check($rewards === 24, 'un pago por participante y ronda (24)');
$sumOk = (int) $db->value('SELECT COUNT(*) FROM (SELECT rw.round_id, rw.group_key, SUM(points) s FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ? GROUP BY 1,2 HAVING s NOT IN (0,100)) x', [$inst]);
check($sumOk === 0, 'en cada pareja los pagos suman 100 (aceptada) o 0 (rechazada)');
$rows = $engine->analyticRows($exp);
check(count($rows) === 24, 'exportación: 24 filas (participante × ronda)');
check(isset($rows[0]['offer'], $rows[0]['payoff'], $rows[0]['role']), 'filas con oferta, pago y rol');
$fin = $engine->participantState($humans[0]);
check($fin['phase'] === 'finished' && isset($fin['payment']['points']), 'el participante ve el resumen final');

// Reproducibilidad: misma semilla, mismos emparejamientos y decisiones de agentes
section('Reproducibilidad');
$signature = function (int $sessionId) use ($db): string {
    $rows = $db->all('SELECT r.round_no, pa.group_key, pa.role, p.code LIKE "B-%" AS bot, (SELECT COUNT(*) FROM participants p2 WHERE p2.session_id = p.session_id AND p2.id < p.id) AS ord
        FROM pairings pa JOIN rounds r ON r.id = pa.round_id JOIN participants p ON p.id = pa.participant_id JOIN game_instances gi ON gi.id = r.game_instance_id
        WHERE gi.session_id = ? ORDER BY r.round_no, pa.group_key, pa.role', [$sessionId]);
    return md5(json_encode($rows));
};
$exp2 = makeExperiment($db, $uid, $eParams, $gParams, 12345);
$sess2 = (new SessionService($db))->open($exp2, $uid, 'Réplica', 60);
$humans2 = joinHumans($db, $sess2, 7);
$engine->start($sess2);
$inst2 = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sess2]);
playRound($engine, $db, $humans2);
for ($round = 2; $round <= 3; $round++) {
    $db->run("UPDATE rounds SET state_json = JSON_SET(state_json, '$.results_until', 0) WHERE game_instance_id = ? AND round_no = ?", [$inst2, $round - 1]);
    $engine->tick($inst2);
    playRound($engine, $db, $humans2);
}
check($signature($sess) === $signature($sess2), 'misma semilla y mismas decisiones: emparejamientos y roles idénticos');
$botDec = fn (int $s) => md5(json_encode($db->all("SELECT r.round_no, d.action_type, d.payload_json FROM decisions d JOIN rounds r ON r.id = d.round_id JOIN game_instances gi ON gi.id = r.game_instance_id WHERE gi.session_id = ? AND d.origin = 'bot' ORDER BY r.round_no, d.action_type", [$s])));
check($botDec($sess) === $botDec($sess2), 'decisiones de agentes idénticas');

// Plazos vencidos y modalidad individual
section('Plazos, pausa y modalidad individual');
$exp3 = makeExperiment($db, $uid, ['decision_seconds' => 1, 'rounds' => 1, 'timeout_policy' => 'default_action'] + $eParams, $gParams, 99);
$sess3 = (new SessionService($db))->open($exp3, $uid, null, 60);
$h3 = joinHumans($db, $sess3, 2);
$engine->start($sess3);
$inst3 = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sess3]);
usleep(1_150_000);
$engine->tick($inst3);
$engine->tick($inst3);
$to = (int) $db->value("SELECT COUNT(*) FROM decisions d JOIN rounds r ON r.id = d.round_id WHERE r.game_instance_id = ? AND d.origin = 'timeout'", [$inst3]);
check($to >= 1, 'al vencer el plazo se registra una decisión marcada como "timeout"');
try {
    $engine->submit($h3[0], 'offer', ['offer' => 10], null, 10);
    check(false, 'tras vencer el plazo se rechaza la decisión tardía');
} catch (HttpException) {
    check(true, 'tras vencer el plazo se rechaza la decisión tardía');
}

$exp4 = makeExperiment($db, $uid, ['modality' => 'individual', 'matching' => 'partner', 'role_assignment' => 'alternate', 'rounds' => 2] + $eParams, $gParams, 5);
$sess4 = (new SessionService($db))->open($exp4, $uid, null, 60);
$h4 = joinHumans($db, $sess4, 3);
$engine->start($sess4);
check((int) $db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND is_bot = 1', [$sess4]) === 3, 'individual: un agente por participante');
$mixed = (int) $db->value("SELECT COUNT(*) FROM (SELECT pa.group_key, SUM(p.is_bot) b FROM pairings pa JOIN participants p ON p.id = pa.participant_id JOIN rounds r ON r.id = pa.round_id JOIN game_instances gi ON gi.id = r.game_instance_id WHERE gi.session_id = ? GROUP BY r.id, pa.group_key HAVING b = 1) x", [$sess4]);
check($mixed === 3, 'individual: cada grupo tiene exactamente un humano y un agente');
$engine->pause($sess4);
$ps4 = $engine->participantState($h4[0]);
check($ps4['phase'] === 'paused', 'en pausa el participante ve el estado "pausa"');
try {
    $engine->submit($h4[0], 'offer', ['offer' => 10], null, 10);
    check(false, 'en pausa no se aceptan decisiones');
} catch (HttpException) {
    check(true, 'en pausa no se aceptan decisiones');
}
$engine->resume($sess4);
check($engine->participantState($h4[0])['phase'] !== 'paused', 'al reanudar se retoma la partida');
$engine->close($sess4);
check($db->value('SELECT status FROM sessions WHERE id = ?', [$sess4]) === 'closed', 'la sesión se cierra');

// Participante tardío
$exp5 = makeExperiment($db, $uid, $eParams, $gParams, 8);
$sess5 = (new SessionService($db))->open($exp5, $uid, null, 60);
$h5 = joinHumans($db, $sess5, 2);
$engine->start($sess5);
$late = joinHumans($db, $sess5, 1)[0];
check($engine->participantState($late)['phase'] === 'late', 'quien entra tarde queda en espera sin alterar la partida');

echo "\n" . ($failed ? 'RESULTADO: ' . count($failed) . " fallas, $passed correctas\n" : "RESULTADO: $passed pruebas correctas, 0 fallas\n");
exit($failed ? 1 : 0);
