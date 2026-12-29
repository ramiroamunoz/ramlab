<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.5 (categorías F y G: organizaciones y decisiones públicas): reglas, medidas y referencias
 * de cada juego, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/catalog_fg.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\CollectiveRisk\CollectiveRiskGame;
use RamLab\Games\Contest\ContestGame;
use RamLab\Games\Effort\EffortGame;
use RamLab\Games\Newsvendor\NewsvendorGame;
use RamLab\Games\Turnout\TurnoutGame;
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
/* ------------------------------------------------ Tarea de esfuerzo */
section('F-102, F-103 y F-114 Tarea real de esfuerzo (contar ceros)');
$g = new EffortGame();
$pf = cfg($g, ['scheme' => 'random_fp', 'duration' => 120, 'wage' => 20, 'rate' => 2, 'small_rate' => 0.2, 'prize_win' => 40, 'prize_lose' => 10]);
$c = cx($pf, [5 => 'worker'], ['stage' => 'work', 't0' => 100.0], [], 150.0);
$t = EffortGame::table($c, 5, 0);
check(strlen($t) === 150 && strspn($t, '01') === 150, 'cada tabla tiene 150 dígitos 0/1');
check($t === EffortGame::table($c, 5, 0) && $t !== EffortGame::table($c, 5, 1) && $t !== EffortGame::table($c, 6, 0), 'las tablas son reproducibles y distintas por tabla y participante');
$z = array_map(fn ($k) => EffortGame::zeros(EffortGame::table($c, 5, $k)), range(0, 39));
check(min($z) > 50 && max($z) < 100, 'el número de ceros ronda 75 (' . min($z) . '–' . max($z) . ')');
$ans = [$z[0], $z[1], $z[2] + 1, $z[3]];
[$pay] = $g->validateAction($c, 5, 'work', ['answers' => $ans]);
check($pay !== null && empty($pay['late']), 'acepta respuestas dentro del plazo');
check(EffortGame::score($c, 5, $ans) === ['score' => 3, 'attempted' => 4, 'errors' => 1], 'puntaje: solo cuentan las tablas exactas');
[$late] = $g->validateAction(cx($pf, [5 => 'worker'], ['stage' => 'work', 't0' => 100.0], [], 100.0 + 120 + 21), 5, 'work', ['answers' => $ans]);
check(!empty($late['late']), 'marca como tardía una entrega fuera del plazo y el margen');
[$bad] = $g->validateAction($c, 5, 'work', ['answers' => array_fill(0, 41, 70)]);
[$bad2] = $g->validateAction($c, 5, 'work', ['answers' => [200]]);
check($bad === null && $bad2 === null, 'rechaza más de 40 respuestas o valores imposibles');
$cnt = ['fixed' => 0, 'piece' => 0];
for ($pid = 1; $pid <= 200; $pid++) {
    $cnt[EffortGame::schemeOf(cx($pf, [$pid => 'worker'], []), $pid)]++;
}
check(min($cnt) > 70, 'salario fijo y pago por pieza se asignan al azar (' . implode('/', $cnt) . ')');
check(EffortGame::payFor($pf, 'fixed', 3, null) == 20 && EffortGame::payFor($pf, 'piece', 7, null) == 14 && EffortGame::payFor($pf, 'small', 7, null) == 1.4 && EffortGame::payFor($pf, 'none', 9, null) == 0, 'pagos de cada esquema');
$pm = cfg($g, ['scheme' => 'random_motiv', 'duration' => 120, 'rate' => 2, 'small_rate' => 0.2]);
$seen = [];
for ($pid = 1; $pid <= 90; $pid++) {
    $seen[EffortGame::schemeOf(cx($pm, [$pid => 'worker'], []), $pid)] = true;
}
check(array_keys($seen) == array_keys(array_flip(['none', 'small', 'large'])) || count($seen) === 3, 'motivación: sin pago, pequeño y alto');
[, $e] = $g->validateConfig(['scheme' => 'random_motiv', 'duration' => 120, 'rate' => 1, 'small_rate' => 1]);
check($e !== [], 'rechaza un pago pequeño que no es menor que el alto');
$pt = cfg($g, ['scheme' => 'tournament', 'duration' => 60, 'prize_win' => 40, 'prize_lose' => 10]);
check($g->groupSize($pt) === 2 && $g->groupSize($pf) === 1, 'el torneo forma parejas; los demás esquemas son individuales');
$mt = [1 => 'worker', 2 => 'worker'];
$a1 = array_map(fn ($k) => EffortGame::zeros(EffortGame::table(cx($pt, $mt, []), 1, $k)), range(0, 5));
$a2 = array_map(fn ($k) => EffortGame::zeros(EffortGame::table(cx($pt, $mt, []), 2, $k)), range(0, 3));
$r = $g->resolveGroup(cx($pt, $mt, ['stage' => 'done'], ['1:work' => ['answers' => $a1], '2:work' => ['answers' => $a2]]));
check($r['payoffs'][1] == 40 && $r['payoffs'][2] == 10, 'torneo: quien resuelve más gana el premio mayor');
$av = $g->analyticVariables(cx($pt, $mt, ['stage' => 'done'], ['1:work' => ['answers' => $a1], '2:work' => ['answers' => $a2]]), 2, $r['outcome']);
check($av['score'] === 4 && $av['rival_score'] === 6 && $av['won'] === 0 && $av['scheme'] === 'tournament', 'variables del torneo');
$tie = $g->resolveGroup(cx($pt, $mt, ['stage' => 'done'], ['1:work' => ['answers' => []], '2:work' => ['answers' => []]]));
check($tie['outcome']['tie'] && array_sum($tie['payoffs']) == 50, 'empate: se sortea un ganador');
check($g->validateEngine(['decision_seconds' => 100], $pf) !== [] && $g->validateEngine(['decision_seconds' => 140], $pf) === [] && $g->validateEngine(['decision_seconds' => 0], $pf) === [], 'el plazo por decisión debe cubrir la duración más 20 s (o ser 0)');
$b = $g->bot('strong')->decide(cx($pt, $mt, []), 1, 'work', Prng::derive(1, 's'));
check(EffortGame::score(cx($pt, $mt, []), 1, $b['answers'])['score'] >= 13, 'el agente de rendimiento alto resuelve al menos 13 tablas');

/* ------------------------------------------------ Canillita */
section('F-115 Problema del canillita');
$g = new NewsvendorGame();
$pn = cfg($g, ['condition' => 'high_first', 'price' => 12, 'cost_high' => 3, 'cost_low' => 9, 'demand_max' => 300, 'rounds' => 10]);
check(NewsvendorGame::optimal($pn, 'high') === 225 && NewsvendorGame::optimal($pn, 'low') === 75, 'óptimos de Schweitzer y Cachon: 225 y 75');
check(NewsvendorGame::profit($pn, 'high', 200, 150) == 12 * 150 - 3 * 200 && NewsvendorGame::profit($pn, 'low', 100, 250) == 12 * 100 - 9 * 100, 'beneficio: p · min(q, D) − c · q');
$mk = static fn (array $p, int $round, int $pid = 1) => new GroupContext($p, $round, 1, [$pid => 'manager'], ['stage' => 'order'], [], 0.0, [], 42, []);
check(NewsvendorGame::margin($mk($pn, 5), 1) === 'high' && NewsvendorGame::margin($mk($pn, 6), 1) === 'low', 'bloques: margen alto en las rondas 1–5 y bajo en las 6–10');
$ds = [];
for ($r = 1; $r <= 400; $r++) {
    $ds[] = NewsvendorGame::demand($mk($pn, $r));
}
check(min($ds) >= 1 && max($ds) <= 300 && abs(array_sum($ds) / 400 - 150.5) < 15, 'demanda uniforme entre 1 y 300 (media ' . round(array_sum($ds) / 400, 1) . ')');
check(NewsvendorGame::demand($mk($pn, 3, 1)) === NewsvendorGame::demand($mk($pn, 3, 2)), 'la demanda de una ronda es la misma para todos en la sesión');
$cd = new GroupContext($pn, 2, 1, [1 => 'manager'], ['stage' => 'done'], nest(['1:order' => ['qty' => 180]]), 0.0, [], 42, []);
$r = $g->resolveGroup($cd);
$av = $g->analyticVariables($cd, 1, $r['outcome']);
check($av['optimal'] === 225 && $av['deviation'] === -45 && abs($av['toward_center'] - 45 / 74.5) < 0.001, 'variables: desvío y atracción al centro');
[$bad] = $g->validateAction($cd, 1, 'order', ['qty' => 301]);
check($bad === null, 'rechaza pedidos mayores que la demanda máxima');
[, $e] = $g->validateConfig(['condition' => 'high', 'price' => 12, 'cost_high' => 9, 'cost_low' => 3, 'demand_max' => 300]);
check($e !== [], 'rechaza costos invertidos');
$bp = $g->bot('pull')->decide($mk($pn, 1), 1, 'order', Prng::derive(1, 'p'));
check($bp['qty'] === 188, 'el agente atraído al centro pide entre el óptimo y la media (188)');
$f = pub('newsvendor');
check(($f['engine_defaults']['rounds'] ?? null) === 10, 'la publicación propone 10 rondas');

/* ------------------------------------------------ Tullock */
section('F-106 Concurso de Tullock');
$g = new ContestGame();
$pc = cfg($g, ['group_size' => 4, 'endowment' => 80, 'prize' => 60]);
check(ContestGame::nash($pc) == 11.25, 'equilibrio con n = 4 y V = 60: 11,25');
$mc = [1 => 'player', 2 => 'player', 3 => 'player', 4 => 'player'];
$wins = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
for ($s = 1; $s <= 2000; $s++) {
    $r = $g->resolveGroup(new GroupContext($pc, 1, 1, $mc, ['stage' => 'done'], nest(['1:bid' => ['amount' => 30], '2:bid' => ['amount' => 10], '3:bid' => ['amount' => 0], '4:bid' => ['amount' => 20]]), 0.0, [], $s, []));
    $wins[$r['outcome']['winner']]++;
}
check(abs($wins[1] / 2000 - 0.5) < 0.04 && $wins[3] === 0 && abs($wins[4] / 2000 - 1 / 3) < 0.04, 'la probabilidad de ganar es el gasto propio sobre el total (' . implode('/', $wins) . ')');
check($r['payoffs'][3] == 80 && array_sum($r['payoffs']) == 4 * 80 - 60 + 60, 'pagos: dotación − gasto + premio');
$z = $g->resolveGroup(new GroupContext($pc, 1, 1, $mc, ['stage' => 'done'], nest(['1:bid' => ['amount' => 0], '2:bid' => ['amount' => 0], '3:bid' => ['amount' => 0], '4:bid' => ['amount' => 0]]), 0.0, [], 7, []));
check(array_sum($z['payoffs']) == 4 * 80 + 60, 'si nadie gasta, el premio igual se sortea');
$av = $g->analyticVariables(cx($pc, $mc, ['stage' => 'done']), 1, $r['outcome']);
check($av['bid'] === 30 && $av['win_prob'] == 0.5 && $av['nash_bid'] == 11.25, 'variables analíticas');
[$bad] = $g->validateAction(cx($pc, $mc, ['stage' => 'bid']), 1, 'bid', ['amount' => 81]);
check($bad === null, 'rechaza un gasto mayor que la dotación');
$rows = [];
foreach ([20, 20, 25, 25] as $i => $b) {
    $rows[] = ['excluded' => false, 'bid' => $b, 'group_bids' => 90, 'nash_bid' => 11.25, 'group_size' => 4, 'session' => 1, 'group' => 1, 'round' => 1, 'payoff' => 0];
}
$rep = $g->report($rows);
check($rep['kpis'][1]['value'] === '100 %' && $rep['kpis'][2]['value'] === '150 %', 'informe: sobregasto 100 % y disipación 150 %');

/* ------------------------------------------------ Voto */
section('G-117 Juego de participación (voto)');
$g = new TurnoutGame();
$pv = cfg($g, ['team_a' => 3, 'team_b' => 3, 'rule' => 'wta', 'cost' => 10, 'prize' => 25]);
check($g->groupSize($pv) === 6 && count(array_keys($g->roles($pv), 'team_b', true)) === 3, 'dos grupos de tres');
$mv = [1 => 'team_a', 2 => 'team_a', 3 => 'team_a', 4 => 'team_b', 5 => 'team_b', 6 => 'team_b'];
$dec = [];
foreach ([1 => 1, 2 => 1, 3 => 0, 4 => 1, 5 => 0, 6 => 0] as $pid => $x) {
    $dec["$pid:vote"] = ['vote' => (bool) $x];
}
$r = $g->resolveGroup(cx($pv, $mv, ['stage' => 'done'], $dec));
check($r['outcome']['winner'] === 'team_a' && $r['payoffs'][1] == 25 && $r['payoffs'][3] == 35 && $r['payoffs'][4] == 0 && $r['payoffs'][5] == 10, 'mayoría: el grupo con más votos gana; quien se abstiene conserva el costo');
$pp = cfg($g, ['team_a' => 3, 'team_b' => 3, 'rule' => 'pr', 'cost' => 10, 'prize' => 30]);
$r = $g->resolveGroup(cx($pp, $mv, ['stage' => 'done'], $dec));
check($r['payoffs'][1] == 20 && $r['payoffs'][3] == 30 && $r['payoffs'][4] == 10 && $r['payoffs'][6] == 20, 'proporcional: premio × proporción de votos');
$none = [];
foreach ($mv as $pid => $t) {
    $none["$pid:vote"] = ['vote' => false];
}
$r = $g->resolveGroup(cx($pp, $mv, ['stage' => 'done'], $none));
check($r['payoffs'][1] == 25, 'proporcional sin votos: la mitad del premio');
$ties = 0;
for ($s = 1; $s <= 400; $s++) {
    $ties += $g->resolveGroup(new GroupContext($pv, 1, 1, $mv, ['stage' => 'done'], nest($none), 0.0, [], $s, []))['outcome']['winner'] === 'team_a' ? 1 : 0;
}
check($ties > 160 && $ties < 240, 'el empate se sortea (' . $ties . '/400 para A)');
$av = $g->analyticVariables(cx($pv, $mv, ['stage' => 'done'], $dec), 4, $g->resolveGroup(cx($pv, $mv, ['stage' => 'done'], $dec))['outcome']);
check($av['team'] === 'B' && $av['vote'] === 1 && $av['team_votes'] === 1 && $av['rival_votes'] === 2 && $av['won'] === 0 && $av['share'] == round(1 / 3, 4), 'variables analíticas');
$bot = $g->bot('adaptive');
$hist = [['role' => 'team_a', 'outcome' => ['votes' => [1 => true], 'winner' => 'team_b']]];
$bc = new GroupContext($pv, 2, 1, $mv, ['stage' => 'vote'], [], 0.0, [1 => $hist], 9, []);
check($bot->decide($bc, 1, 'vote', Prng::derive(1, 'v'))['vote'] === false, 'el adaptativo cambia su decisión si su grupo perdió');

/* ------------------------------------------------ Negociación climática */
section('G-124 Negociación ambiental (desigualdad y promesas)');
$g = new CollectiveRiskGame();
$pk = cfg($g, ['group_size' => 6, 'endowment' => 40, 'max_give' => 4, 'target_pct' => 41, 'risk' => 50, 'inequality' => true, 'poor_gap' => 12, 'pledge' => true, 'rounds' => 7, 'show_members' => true]);
check($g->roles($pk) === ['rich', 'rich', 'rich', 'poor', 'poor', 'poor'], 'tres ricos y tres pobres');
check(CollectiveRiskGame::endow($pk, 'rich') === 40 && CollectiveRiskGame::endow($pk, 'poor') === 28, 'dotaciones 40 y 28 (Tavoni et al., 2011)');
check(CollectiveRiskGame::target($pk, 6) === 84, 'meta de 84 (41 % de 204)');
$mk6 = [1 => 'rich', 2 => 'rich', 3 => 'rich', 4 => 'poor', 5 => 'poor', 6 => 'poor'];
$c1 = new GroupContext($pk, 1, 1, $mk6, ['stage' => 'give'], [], 0.0, [], 5, []);
check(count($g->pendingActions($c1)) === 6 && $g->pendingActions($c1)[0][1] === 'pledge', 'en la ronda 1 primero se anuncian las promesas');
[$okp] = $g->validateAction($c1, 4, 'pledge', ['amount' => 28]);
[$badp] = $g->validateAction($c1, 4, 'pledge', ['amount' => 29]);
check($okp !== null && $badp === null, 'la promesa no puede superar la dotación propia');
$pl = [];
foreach ($mk6 as $pid => $role) {
    $pl["$pid:pledge"] = ['amount' => 14];
}
$c2 = new GroupContext($pk, 1, 1, $mk6, ['stage' => 'give'], nest($pl), 0.0, [], 5, []);
check($g->pendingActions($c2)[0][1] === 'give' && count($g->pendingActions($c2)) === 6, 'con todas las promesas se pasa a los aportes');
$v = $g->viewFor($c2, 2);
check($v['members'][0]['pledge'] === 14 && $v['role'] === 'rich' && $v['endowment'] === 40 && !$v['pledging'], 'la vista muestra promesas, posición y dotación');
$all = $pl;
foreach ($mk6 as $pid => $role) {
    $all["$pid:give"] = ['amount' => 4];
}
$c3 = new GroupContext($pk, 1, 1, $mk6, ['stage' => 'done'], nest($all), 0.0, [], 5, []);
$r = $g->resolveGroup($c3);
check(($r['outcome']['pledges'][1] ?? null) === 14 && $r['outcome']['group_total'] === 24, 'el resultado de la ronda 1 guarda las promesas');
$hist = [];
foreach ($mk6 as $pid => $role) {
    $hist[$pid] = [['round' => 1, 'role' => $role, 'payoff' => 0, 'outcome' => json_decode(json_encode($r['outcome']), true)]];
}
$c4 = new GroupContext($pk, 2, 1, $mk6, ['stage' => 'give'], [], 0.0, $hist, 5, []);
check($g->pendingActions($c4)[0][1] === 'give' && CollectiveRiskGame::pledges($c4)[3] === 14, 'en la ronda 2 no hay promesas nuevas y se recuperan del historial');
$av = $g->analyticVariables($c4, 5, null);
check($av['role'] === 'poor' && $av['endowment'] === 28 && $av['pledge'] === 14, 'variables: posición, dotación y promesa');
$p0 = cfg($g, ['group_size' => 6, 'endowment' => 40, 'max_give' => 4, 'target_pct' => 50, 'risk' => 90, 'rounds' => 10, 'show_members' => true]);
check($g->roles($p0) === ['player'] && CollectiveRiskGame::target($p0, 6) === 120 && CollectiveRiskGame::endow($p0, 'player') === 40, 'sin la variante, el juego de Milinski no cambia (meta 120)');
[, $e] = $g->validateConfig(['group_size' => 5, 'endowment' => 40, 'max_give' => 4, 'target_pct' => 50, 'risk' => 90, 'inequality' => true, 'poor_gap' => 12]);
check($e !== [], 'con desigualdad exige un grupo par');
$f = pub('climate_negotiation');
check(($f['engine_defaults']['rounds'] ?? null) === 7 && ($f['defaults']['risk'] ?? null) === 50 && ($f['fixed']['inequality'] ?? null) === true, 'la publicación propone 7 rondas, riesgo 50 % y desigualdad');

section('Partidas completas de los siete juegos nuevos');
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
    return [$inst, $this->ctx($inst['params'], (int) $round['round_no'], (int) $gk, $grp, $this->loadDecisions((int) $round['id']), microtime(true), $this->loadHistory($inst['id'], (int) $round['round_no']), $inst['seed'], $this->botProfiles((int) $inst['session_id']))];
}, $engine, Engine::class);

/** Simula que pasan $s segundos: retrasa todos los relojes de la ronda abierta. */
$travel = static function (int $inst, float $s) use ($db): void {
    foreach ($db->all("SELECT id, state_json FROM rounds WHERE game_instance_id = ? AND status = 'open'", [$inst]) as $r) {
        $rs = json_decode($r['state_json'], true);
        foreach ($rs['groups'] as &$gr) {
            $gr['stage_started'] -= $s;
            foreach (['t0', 'wake_at', 'ends_at', 'bot_next'] as $k) {
                if (isset($gr['state'][$k])) {
                    $gr['state'][$k] -= $s;
                }
            }
            foreach ($gr['state']['trades'] ?? [] as $i => $t) {
                $gr['state']['trades'][$i]['t'] -= $s;
            }
        }
        unset($gr);
        $db->update('rounds', ['state_json' => json_encode($rs, JSON_UNESCAPED_UNICODE)], 'id = ?', [$r['id']]);
    }
    // Las decisiones humanas de los relojes guardan su instante: también se desplazan.
    foreach ($db->all("SELECT d.id, d.payload_json FROM decisions d JOIN rounds r ON r.id = d.round_id WHERE r.game_instance_id = ? AND r.status = 'open'", [$inst]) as $d) {
        $pl = json_decode($d['payload_json'], true);
        if (isset($pl['t'])) {
            $pl['t'] -= $s;
            $db->update('decisions', ['payload_json' => json_encode($pl)], 'id = ?', [$d['id']]);
        }
    }
};

$games = [
    'labor_incentives' => [[], 3, 'simple'],
    'effort_tournament' => [[], 2, 'simple'],
    'pay_enough' => [[], 3, 'simple'],
    'newsvendor' => [[], 2, 'simple'],
    'rent_seeking_contest' => [[], 4, 'simple'],
    'participation_game' => [[], 6, 'simple'],
    'climate_negotiation' => [[], 6, 'simple'],
];
foreach ($games as $key => [$gp, $nHumans, $kind]) {
    $f = (new ExperimentService($db))->formFields($key);
    $modality = $f['manifest']['modalities'][0];
    [$exp, $errs] = (new ExperimentService($db))->create($uid, [
        'title' => "Prueba $key", 'game_key' => $key, 'purpose' => 'teaching',
        'engine' => ['modality' => $modality, 'rounds' => 2, 'decision_seconds' => 0, 'results_seconds' => 3, 'matching' => $f['manifest']['matching'][0], 'bot_profile' => array_key_first($f['manifest']['bots'])],
        'game' => $gp,
    ], false);
    if ($errs) {
        check(false, "$key: configuración válida (" . implode(' ', $errs) . ')');
        continue;
    }
    $sid = (new SessionService($db))->open((int) $exp, $uid, null, 60);
    $code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]);
    $humans = [];
    for ($i = 0; $i < $nHumans; $i++) {
        $j = (new SessionService($db))->join($code);
        (new SessionService($db))->confirm($j['participant']);
        $humans[] = $j['participant'];
    }
    $engine->start($sid);
    $inst = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sid]);
    $module = Registry::module($f['manifest']['key']);
    $guard = 0;
    $humanActs = 0;
    while ($guard++ < 400) {
        if ($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished') {
            break;
        }
        $acted = false;
        foreach ($humans as $hi => $h) {
            $st = $engine->participantState($h);
            if (($st['phase'] ?? '') !== 'decide') {
                continue;
            }
            [, $c] = $peek($h);
            $type = $st['view']['pending'][0];
            if ($kind === 'clock') {
                // El primer humano actúa al tercer paso del reloj; los demás esperan.
                if ($hi !== 0 || $guard % 3 !== 0) {
                    continue;
                }
                $payload = [];
            } elseif ($kind === 'market') {
                $v = $st['view'];
                $unit = $v['units'][$v['traded']];
                $other = $v['role'] === 'buyer' ? $v['ask'] : $v['bid'];
                if ($other && !$other['mine'] && ($v['role'] === 'buyer' ? $other['price'] <= $unit : $other['price'] >= $unit)) {
                    $payload = ['op' => 'accept'];
                } else {
                    $own = $v['role'] === 'buyer' ? $v['bid'] : $v['ask'];
                    $price = $v['role'] === 'buyer' ? min($unit, ($own['price'] ?? 0) + 3) : max($unit, ($own['price'] ?? 999) - 3);
                    if (($own && ($v['role'] === 'buyer' ? $price <= $own['price'] : $price >= $own['price'])) || $guard % 2) {
                        continue;
                    }
                    $payload = ['op' => $v['role'] === 'buyer' ? 'bid' : 'ask', 'price' => $price];
                }
            } else {
                $payload = $module->bot(array_key_first($f['manifest']['bots']))->decide($c, (int) $h['id'], $type, Prng::derive($h['id'] . $guard, $type));
            }
            try {
                $engine->submit($h, $type, $payload, null, 900 + $guard);
                $humanActs++;
                $acted = true;
            } catch (Throwable $ex) {
                // Una acción tardía (reloj ya cerrado) se rechaza; se sigue simulando.
            }
            break;
        }
        if (!$acted) {
            if (in_array($kind, ['clock', 'market'], true)) {
                $travel($inst, $kind === 'clock' ? 1.0 : 2.5);
            }
            $db->run("UPDATE rounds SET state_json = JSON_SET(state_json, '$.results_until', 0) WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
            $engine->tick($inst);
        }
    }
    $played = (int) $db->value("SELECT COUNT(*) FROM rounds WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
    check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished' && $played === 2, "$key: la partida termina con 2 rondas ($played)");
    check($humanActs > 0, "$key: hubo decisiones humanas ($humanActs)");
    $parts = (int) $db->value("SELECT COUNT(*) FROM participants WHERE session_id = ? AND status = 'finished'", [$sid]);
    $rewards = (int) $db->value('SELECT COUNT(*) FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ?', [$inst]);
    check($rewards === $parts * $played, "$key: un pago por participante y ronda ($rewards = $parts × $played)");
    $dup = (int) $db->value('SELECT COUNT(*) FROM (SELECT round_id, participant_id, action_type, COUNT(*) c FROM decisions GROUP BY 1,2,3 HAVING c > 1) x');
    check($dup === 0, "$key: sin decisiones duplicadas");
    $rows = $engine->analyticRows((int) $exp);
    check(count($rows) === $parts * $played, "$key: filas analíticas = participantes × rondas");
    $rep = $module->report(array_values(array_filter($rows, static fn ($r) => !$r['is_bot'])));
    check(isset($rep['kpis'], $rep['charts'], $rep['table']) && count($rep['charts']) >= 1, "$key: informe con indicadores y gráficos");
    $json = json_encode($rep);
    check($json !== false && !str_contains($json, 'NAN') && !str_contains($json, 'INF'), "$key: informe serializable");
    $fin = $engine->participantState($humans[0]);
    check($fin['phase'] === 'finished' && isset($fin['view']['outcome']), "$key: el participante ve el resultado final");
    $fixed = array_values($f['publication']['fixed'] ?? []);
    $dict = array_filter($module->variableDictionary(), static fn ($v) => !isset($v['task']) || in_array($v['task'], $fixed, true));
    $missing = array_diff(array_column($dict, 'code'), array_keys($rows[0]));
    check($missing === [], "$key: variables del diccionario en la exportación" . ($missing ? ' (faltan ' . implode(', ', $missing) . ')' : ''));
    if ($key === 'social_conformity') {
        $deb = (int) $db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND is_bot = 0 AND debriefed_at IS NOT NULL', [$sid]);
        check($deb >= 1 && isset($fin['debriefing']), "conformidad: se registra la explicación posterior ($deb)");
    }
}

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
