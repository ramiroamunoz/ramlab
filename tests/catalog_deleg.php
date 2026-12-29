<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.8 (delegación y exceso de confianza): reglas, medidas y referencias
 * de cada juego, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/catalog_deleg.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Delegation\DelegationGame;
use RamLab\Games\Overconfidence\OverconfidenceGame;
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
/* ------------------------------------------------ Delegación (unidad) */
section('F-104 Delegación (lógica)');
$g = new DelegationGame();
$pp = cfg($g, ['punishment' => true, 'scale' => 1, 'unit' => 'puntos']);
$m = [1 => 'A', 2 => 'B', 3 => 'C1', 4 => 'C2'];
$st = $g->initGroupState($pp, $m);
check($g->groupSize($pp) === 4 && $g->roles($pp) === ['A', 'B', 'C1', 'C2'], 'cuatro papeles: A, B, C1 y C2');
check($g->pendingActions(cx($pp, $m, $st)) === [[1, 'choose'], [3, 'punish'], [4, 'punish']], 'A decide mientras los receptores declaran su plan de castigo');
check(DelegationGame::alloc('fair', 'C1', 1) === 5 && DelegationGame::alloc('unfair', 'A', 1) === 9 && DelegationGame::alloc('unfair', 'C2', 1) === 1, 'repartos del diseño original: 5-5-5-5 y 9-9-1-1');
[$bad] = $g->validateAction(cx($pp, $m, $st), 2, 'choose', ['choice' => 'delegate']);
check($bad === null, 'B no puede volver a delegar');
$zero = ['A' => 0, 'B' => 0, 'C' => 0];
$plan = ['a_fair' => $zero, 'a_unfair' => ['A' => 6, 'B' => 0, 'C' => 0], 'b_fair' => $zero, 'b_unfair' => ['A' => 2, 'B' => 5, 'C' => 0]];
[$bad] = $g->validateAction(cx($pp, $m, $st), 3, 'punish', ['plan' => ['a_unfair' => ['A' => 5, 'B' => 3, 'C' => 0]] + $plan]);
check($bad === null, 'no admite más de 7 puntos por situación');
[$ok] = $g->validateAction(cx($pp, $m, $st), 3, 'punish', ['plan' => $plan]);
check($ok !== null && $ok['plan']['b_unfair']['B'] === 5, 'acepta un plan válido');
$d = ['1:choose' => ['choice' => 'delegate'], '3:punish' => ['plan' => $plan], '4:punish' => ['plan' => $plan]];
check($g->pendingActions(cx($pp, $m, $st, $d)) === [[2, 'choose']], 'si A delega, le toca a B');
$d['2:choose'] = ['choice' => 'unfair'];
$st2 = $g->applyAction(cx($pp, $m, $st, $d), 2, 'choose', ['choice' => 'unfair']);
check($g->isGroupComplete(cx($pp, $m, $st2, $d)), 'con todas las decisiones el grupo termina');
$r = $g->resolveGroup(cx($pp, $m, $st2, $d));
$pun = $r['outcome']['punisher'];
check(in_array($pun, [3, 4], true) && $r['outcome']['situation'] === 'b_unfair', 'se sortea un receptor y se aplica la situación ocurrida');
check($r['payoffs'][1] == 7 && $r['payoffs'][2] == 4 && $r['payoffs'][$pun] == 0 && $r['payoffs'][$pun === 3 ? 4 : 3] == 1, 'pagos: A 9 − 2 = 7, B 9 − 5 = 4, el que castiga 1 − 1 = 0, el otro receptor 1');
$av = $g->analyticVariables(cx($pp, $m, $st2, $d), 1, $r['outcome']);
check($av['delegated'] === 1 && $av['chooser'] === 'B' && $av['received_punishment'] === 2 && $av['allocation'] === 'unfair', 'variables de A');
$avc = $g->analyticVariables(cx($pp, $m, $st2, $d), 3, $r['outcome']);
check($avc['pun_A_direct_unfair'] === 6 && $avc['pun_A_delegated_unfair'] === 2 && $avc['pun_B_delegated_unfair'] === 5, 'variables de la estrategia del receptor');
$big = ['a_fair' => $zero, 'a_unfair' => ['A' => 7, 'B' => 0, 'C' => 0], 'b_fair' => $zero, 'b_unfair' => $zero];
$dd = ['1:choose' => ['choice' => 'unfair'], '3:punish' => ['plan' => $big], '4:punish' => ['plan' => $big]];
$r = $g->resolveGroup(cx($pp, $m, ['stage' => 'done'], $dd));
check($r['payoffs'][1] == 2 && $r['payoffs'][2] == 9, 'A elige el injusto y recibe 7 puntos: 9 − 7 = 2');
$dd = ['1:choose' => ['choice' => 'fair'], '3:punish' => ['plan' => $plan], '4:punish' => ['plan' => $plan]];
$r = $g->resolveGroup(cx($pp, $m, ['stage' => 'done'], $dd));
check(array_sum($r['payoffs']) == 20, 'reparto justo sin castigo: 20 puntos en total');
$pn = cfg($g, ['punishment' => false, 'scale' => 10, 'unit' => 'Bs']);
$stn = $g->initGroupState($pn, $m);
check($g->pendingActions(cx($pn, $m, $stn)) === [[1, 'choose']], 'sin castigo solo decide A');
$r = $g->resolveGroup(cx($pn, $m, ['stage' => 'done'], ['1:choose' => ['choice' => 'unfair']]));
check($r['payoffs'][1] == 90 && $r['payoffs'][3] == 10 && $r['outcome']['punisher'] === null, 'multiplicador 10: 90-90-10-10 y sin castigo');
$b = $g->bot('strategic');
check($b->decide(cx($pp, $m, $st), 1, 'choose', Prng::derive(1, 'a'))['choice'] === 'delegate' && $b->decide(cx($pp, $m, $st), 2, 'choose', Prng::derive(1, 'a'))['choice'] === 'unfair', 'agente estratégico: A delega, B elige el injusto');
$rep = $g->report([
    ['excluded' => 0, 'role' => 'A', 'punishment' => 1, 'delegated' => 1, 'allocation' => 'unfair', 'pun_A_direct_unfair' => null],
    ['excluded' => 0, 'role' => 'A', 'punishment' => 1, 'delegated' => 0, 'allocation' => 'fair', 'pun_A_direct_unfair' => null],
    ['excluded' => 0, 'role' => 'C1', 'punishment' => 1, 'delegated' => 1, 'allocation' => 'unfair', 'pun_A_direct_unfair' => 6, 'pun_A_delegated_unfair' => 2, 'pun_B_delegated_unfair' => 5],
]);
check($rep['kpis'][0]['value'] === '50 %' && $rep['charts'][0]['series'][0]['data'] === [6.0, 2.0], 'informe: tasa de delegación y castigo previsto (' . $rep['kpis'][0]['value'] . ')');
check(str_contains(file_get_contents(dirname(__DIR__) . '/games/delegation/docs/ficha-blame_shifting.md'), '10.1093/restud/rdr023'), 'la ficha cita a Bartling y Fischbacher (2012) con DOI');
check(pub('blame_shifting')['no'] === 104 && pub('blame_shifting')['category'] === 'F', 'publicada como F-104');

/* ------------------------------------------------ Exceso de confianza (unidad) */
section('C-46 Exceso de confianza (lógica)');
$g = new OverconfidenceGame();
$po = cfg($g, ['intervals' => true, 'quiz' => true]);
[, $e] = $g->validateConfig(['intervals' => false, 'quiz' => false]);
check(isset($e['quiz']), 'exige al menos una tarea');
$m1 = [1 => 'respondent'];
$st = $g->initGroupState($po, $m1);
check($g->pendingActions(cx($po, $m1, $st)) === [[1, 'intervals']], 'empieza por los intervalos');
$truth = array_column(OverconfidenceGame::QUANTITIES, 1);
$lo = $hi = [];
foreach ($truth as $i => $t) {
    $lo[] = $i < 4 ? $t - 1 : $t + 1;
    $hi[] = $i < 4 ? $t + 1 : $t + 2;
}
[$ci] = $g->validateAction(cx($po, $m1, $st), 1, 'intervals', ['lo' => $lo, 'hi' => $hi]);
check($ci !== null && OverconfidenceGame::hits($ci['ci'])[0] === 4, 'cuenta los intervalos que contienen el valor verdadero (4 de 10)');
[$bad] = $g->validateAction(cx($po, $m1, $st), 1, 'intervals', ['lo' => array_replace($lo, [0 => 99999]), 'hi' => $hi]);
check($bad === null, 'rechaza un límite inferior mayor que el superior');
[$bad] = $g->validateAction(cx($po, $m1, $st), 1, 'intervals', ['lo' => array_replace($lo, [3 => '']), 'hi' => $hi]);
check($bad === null, 'rechaza intervalos incompletos');
[$ok] = $g->validateAction(cx($po, $m1, $st), 1, 'intervals', ['lo' => array_replace($lo, [3 => '384 000']), 'hi' => array_replace($hi, [3 => '390 000'])]);
check($ok !== null && $ok['ci'][3] === [384000.0, 390000.0], 'acepta números con espacios de miles');
$st = $g->applyAction(cx($po, $m1, $st), 1, 'intervals', $ci);
check($st['stage'] === 'quiz', 'luego el cuestionario');
$right = array_column(OverconfidenceGame::QUIZ, 2);
$ans = $right;
$ans[0] = ($ans[0] + 1) % 4;
$ans[5] = ($ans[5] + 1) % 4;
check(OverconfidenceGame::score($right) === 10 && OverconfidenceGame::score($ans) === 8, 'puntaje del cuestionario');
[$bad] = $g->validateAction(cx($po, $m1, $st), 1, 'quiz', ['answers' => array_slice($ans, 0, 9)]);
check($bad === null, 'exige responder las diez preguntas');
$st = $g->applyAction(cx($po, $m1, $st), 1, 'quiz', ['answers' => $ans]);
check($st['stage'] === 'estimate', 'después las estimaciones');
[$bad] = $g->validateAction(cx($po, $m1, $st), 1, 'estimate', ['own' => 11, 'others' => 5]);
check($bad === null, 'el puntaje estimado no puede pasar de 10');
$st = $g->applyAction(cx($po, $m1, $st), 1, 'estimate', ['own' => 9, 'others' => 6.5]);
$d = ['1:intervals' => $ci, '1:quiz' => ['answers' => $ans], '1:estimate' => ['own' => 9, 'others' => 6.5]];
check($g->isGroupComplete(cx($po, $m1, $st, $d)), 'termina tras las estimaciones');
$r = $g->resolveGroup(cx($po, $m1, $st, $d));
$av = $g->analyticVariables(cx($po, $m1, $st, $d), 1, $r['outcome']);
check($av['hits'] === 4 && $av['hit_rate'] == 0.4 && $av['score'] === 8 && $av['overestimation'] === 1 && $av['placement_belief'] == 2.5, 'variables: aciertos, puntaje, sobreestimación y ubicación creída');
$pq = cfg($g, ['intervals' => false, 'quiz' => true]);
check($g->initGroupState($pq, $m1)['stage'] === 'quiz', 'sin intervalos empieza por el cuestionario');
$pi = cfg($g, ['intervals' => true, 'quiz' => false]);
check($g->applyAction(cx($pi, $m1, ['stage' => 'intervals']), 1, 'intervals', $ci)['stage'] === 'done', 'solo intervalos: termina tras ellos');
$rep = $g->report([
    ['excluded' => 0, 'hits' => 4, 'median_width' => 0.1, 'score' => 8, 'est_own' => 9, 'est_others' => 6, 'overestimation' => 1],
    ['excluded' => 0, 'hits' => 6, 'median_width' => 0.3, 'score' => 4, 'est_own' => 6, 'est_others' => 6, 'overestimation' => 2],
]);
check($rep['kpis'][0]['value'] === '50 %' && $rep['kpis'][2]['value'] === '1,5', 'informe: aciertos de los intervalos y sobreestimación media');
check($rep['table'][5]['n'] === 2 && abs($rep['table'][5]['mean'] - 1.5) < 1e-9, 'sobreubicación contra el puntaje real de los demás: ((3 − 4) + (0 + 4))/2 = 1,5');
$b = $g->bot('calibrated');
$x = $b->decide(cx($po, $m1, ['stage' => 'intervals']), 1, 'intervals', Prng::derive(3, 'x'));
check(count($x['lo']) === 10 && $x['lo'][0] < $x['hi'][0], 'el agente produce intervalos válidos');
check(str_contains(file_get_contents(dirname(__DIR__) . '/games/overconfidence/docs/ficha-overconfidence.md'), '10.1037/0033-295X.115.2.502'), 'la ficha cita a Moore y Healy (2008) con DOI');
check(pub('overconfidence')['no'] === 46, 'publicada como C-46');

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
$uid = $db->insert('users', ['name' => 'T', 'email' => 't@t.bo', 'password_hash' => 'x', 'created_at' => $db->now()]);
$engine = new Engine($db);
$peek = Closure::bind(function (array $participant) {
    $inst = $this->decorate($this->db->one('SELECT gi.*, s.status AS session_status FROM game_instances gi JOIN sessions s ON s.id = gi.session_id WHERE gi.session_id = ? ORDER BY gi.id DESC LIMIT 1', [$participant['session_id']]));
    $round = $this->loadRound($inst['id'], (int) $inst['current_round']);
    $gk = $this->groupOf($round, (int) $participant['id']);
    $grp = $round['state']['groups'][$gk];
    return [$inst, $this->ctx($inst['params'], (int) $round['round_no'], (int) $gk, $grp, $this->loadDecisions((int) $round['id']), microtime(true), [], $inst['seed'])];
}, $engine, Engine::class);
$mk = static function (string $key, array $game, int $n, int $rounds = 1, string $mod = 'pairs') use ($db, $uid, $engine) {
    $f = (new ExperimentService($db))->formFields($key);
    [$exp, $errs] = (new ExperimentService($db))->create($uid, [
        'title' => "Prueba $key", 'game_key' => $key, 'purpose' => 'teaching',
        'engine' => ['modality' => $mod, 'rounds' => $rounds, 'decision_seconds' => 0, 'results_seconds' => 3, 'matching' => 'partner', 'bot_profile' => array_key_first($f['manifest']['bots'])],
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

[$exp, $sid, $h, $inst] = $mk('blame_shifting', ['punishment' => true, 'scale' => 1, 'unit' => 'puntos'], 4);
$byRole = [];
foreach ($h as $p) {
    [, $cc] = $peek($p);
    $byRole[$cc->members[(int) $p['id']]] = $p;
}
$plan = ['a_fair' => $zero, 'a_unfair' => ['A' => 6, 'B' => 0, 'C' => 0], 'b_fair' => $zero, 'b_unfair' => ['A' => 1, 'B' => 4, 'C' => 0]];
$engine->submit($byRole['C1'], 'punish', ['plan' => $plan], null, 4000);
$engine->submit($byRole['C2'], 'punish', ['plan' => $plan], null, 4000);
$engine->submit($byRole['A'], 'choose', ['choice' => 'delegate'], null, 2000);
check(($engine->participantState($byRole['B'])['view']['pending'] ?? []) === ['choose'], 'B recibe la decisión delegada');
$engine->submit($byRole['B'], 'choose', ['choice' => 'unfair'], null, 2000);
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'la partida de delegación termina');
$pts = array_map('floatval', array_column($db->all('SELECT rw.points FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ?', [$inst]), 'points'));
check(count($pts) === 4 && array_sum($pts) == 20 - 5 - 1, 'pagos totales: 20 menos 5 de castigo y 1 de costo (' . array_sum($pts) . ')');
$rows = $engine->analyticRows($exp);
$ra = array_values(array_filter($rows, static fn ($r) => $r['role'] === 'A'))[0];
check($ra['delegated'] === 1 && $ra['received_punishment'] === 1, 'filas analíticas de la delegación');

[$exp, $sid, $h, $inst] = $mk('blame_shifting', ['punishment' => true, 'scale' => 1, 'unit' => 'puntos'], 1, 1, 'individual');
$s0 = $engine->participantState($h[0]);
$role = $s0['view']['role'] ?? '';
if (in_array($role, ['A', 'B'], true)) {
    if (($s0['view']['pending'] ?? []) === ['choose']) {
        $engine->submit($h[0], 'choose', ['choice' => 'fair'], null, 1000);
    }
} else {
    $engine->submit($h[0], 'punish', ['plan' => $plan], null, 1000);
}
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'modalidad individual: los agentes completan el grupo (papel ' . $role . ')');

[$exp, $sid, $h, $inst] = $mk('overconfidence', ['intervals' => true, 'quiz' => true], 2, 1, 'individual');
foreach ($h as $k => $p) {
    $engine->submit($p, 'intervals', ['lo' => $lo, 'hi' => $hi], null, 30000);
    $engine->submit($p, 'quiz', ['answers' => $k ? $right : $ans], null, 30000);
    $engine->submit($p, 'estimate', ['own' => 9, 'others' => 7], null, 5000);
}
check($db->value('SELECT COUNT(*) FROM game_instances WHERE session_id = ? AND status = ?', [$sid, 'finished']) == 1, 'la sesión de exceso de confianza termina');
$rows = $engine->analyticRows($exp);
check(count($rows) === 2 && $rows[0]['hits'] === 4 && in_array($rows[0]['score'], [8, 10], true), 'filas analíticas de los dos participantes');
$rep = $g->report($rows);
check($rep['table'][5]['n'] === 2, 'el informe calcula la sobreubicación con la sesión');

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
