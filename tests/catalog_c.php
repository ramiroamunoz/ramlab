<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.3 (categoría C: sesgos cognitivos): reglas, medidas y referencias
 * de cada juego, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/catalog_c.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Decoy\DecoyGame;
use RamLab\Games\Discounting\DiscountingGame;
use RamLab\Games\Endowment\EndowmentGame;
use RamLab\Games\Lotteries\LotteriesGame;
use RamLab\Games\Vignettes\VignettesGame;
use RamLab\Games\Wason\WasonGame;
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
function cfg(object $g, array $in): array
{
    [$p, $e] = $g->validateConfig($in);
    if ($e) {
        echo '  (config) ' . json_encode($e, JSON_UNESCAPED_UNICODE) . "\n";
    }
    return $p;
}




/* ---------------------------------------------------------- Loterías */
section('Allais, aversión a la pérdida y Ellsberg');
$g = new LotteriesGame();
$it = array_column(LotteriesGame::items('allais'), null, 'id');
check(abs(LotteriesGame::expectedValue($it['P1']['A']['outcomes']) - 2409) < 1e-9 && abs(LotteriesGame::expectedValue($it['P2']['B']['outcomes']) - 816) < 1e-9, 'Allais: valores esperados 2.409 (A del problema 1) y 816 (D del problema 2)');
foreach (LotteriesGame::items('allais') as $x) {
    foreach (['A', 'B'] as $o) {
        $sum = array_sum(array_column($x[$o]['outcomes'], 1));
        if (abs($sum - 1) > 1e-9) {
            check(false, "probabilidades de {$x['id']}{$o} suman 1");
        }
    }
}
check(true, 'todas las loterías de Allais suman probabilidad 1');
$m = LotteriesGame::measures('allais', ['P1' => 'B', 'P2' => 'A', 'P3' => 'B', 'P4' => 'A']);
check($m['common_consequence_violation'] === 1 && $m['common_ratio_violation'] === 1, 'el patrón mayoritario de Kahneman y Tversky (1979) cuenta como doble violación');
$m = LotteriesGame::measures('allais', ['P1' => 'B', 'P2' => 'B', 'P3' => 'A', 'P4' => 'A']);
check($m['common_consequence_violation'] === 0 && $m['common_ratio_violation'] === 0, 'elecciones coherentes con la utilidad esperada no son violaciones');
$m = LotteriesGame::measures('loss', ['L2' => 'A', 'L3' => 'A', 'L4' => 'B', 'L5' => 'B', 'L6' => 'B', 'L7' => 'B']);
check($m['la_max_loss'] === 3 && $m['la_lambda_upper'] == 2.0 && $m['la_consistent'] === 1 && $m['la_averse'] === 1, 'aceptar hasta perder 3: λ ≤ 2, monótono, con aversión a la pérdida');
$m = LotteriesGame::measures('loss', ['L2' => 'A', 'L3' => 'A', 'L4' => 'A', 'L5' => 'A', 'L6' => 'A', 'L7' => 'B']);
check($m['la_averse'] === 0 && $m['la_lambda_upper'] == 1.0, 'aceptar hasta perder 6 es neutral ante la pérdida (λ ≤ 1)');
$m = LotteriesGame::measures('loss', ['L2' => 'B', 'L3' => 'A', 'L4' => 'B', 'L5' => 'B', 'L6' => 'B', 'L7' => 'B']);
check($m['la_consistent'] === 0 && $m['la_max_loss'] === 3, 'se detectan elecciones no monótonas');
$m = LotteriesGame::measures('ellsberg', ['E1' => 'A', 'E2' => 'A', 'E3' => 'A', 'E4' => 'B']);
check($m['ambiguity_averse'] === 1 && $m['ellsberg_pattern'] === 1 && $m['ambiguity_seeking'] === 0, 'Ellsberg: urna conocida en ambas apuestas y patrón I-IV');
$u = LotteriesGame::urns(42);
check($u === LotteriesGame::urns(42) && $u['unknown_red'] >= 0 && $u['unknown_red'] <= 100 && $u['three_black'] <= 60, 'la composición de las urnas es fija para la semilla del experimento');
$red = 0;
for ($i = 0; $i < 2000; $i++) {
    $red += LotteriesGame::draw('known', $u, Prng::derive($i, 'x')) === 'red' ? 1 : 0;
}
check($red > 900 && $red < 1100, "la urna conocida da rojo cerca de la mitad de las veces ($red de 2000)");
$y = 0;
for ($i = 0; $i < 3000; $i++) {
    $y += LotteriesGame::draw('three', ['unknown_red' => 50, 'three_black' => 20], Prng::derive($i, 'y')) === 'yellow' ? 1 : 0;
}
check($y > 1200 && $y < 1470, "urna de tres colores con 20 negras: amarillo cerca de 40/90 ($y de 3000)");
$p = cfg($g, ['task' => 'loss', 'pay' => true, 'base' => 10, 'scale' => 1, 'shuffle' => false]);
$ch = ['L2' => 'A', 'L3' => 'A', 'L4' => 'A', 'L5' => 'A', 'L6' => 'A', 'L7' => 'A'];
$pays = [];
for ($i = 0; $i < 60; $i++) {
    $r = $g->resolveGroup(new GroupContext($p, $i + 1, 1, [1 => 'decider'], ['stage' => 'done'], [1 => ['choices' => ['choices' => $ch]]], 0.0, [], 5, []));
    $pays[$r['payoffs'][1]] = true;
}
check(isset($pays[16.0]) && count(array_filter(array_keys($pays), static fn ($x) => $x < 10)) > 0, 'pago: monto inicial 10 + 6 al ganar, o menos la pérdida al perder');
[, $err] = $g->validateAction(cx($p, [1 => 'decider'], ['stage' => 'choose']), 1, 'choices', ['choices' => ['L2' => 'A']]);
check($err !== null, 'se exigen todas las elecciones');

/* ---------------------------------------------------------- Descuento */
section('Descuento temporal y sesgo del presente');
$m = DiscountingGame::measure(['E', 'E', 'E', 'L', 'L', 'L', 'L', 'L', 'L', 'L', 'L']);
check($m['switch'] === 4 && abs($m['factor'] - 1.065) < 1e-9 && $m['monotone'], 'cambio en la fila 4: factor de indiferencia 1,065 (entre 1,05 y 1,08)');
check(DiscountingGame::measure(array_fill(0, 11, 'E'))['never'] && DiscountingGame::measure(array_fill(0, 11, 'L'))['factor'] == 1.0, 'nunca esperar y esperar siempre');
check(!DiscountingGame::measure(['L', 'E', 'L', 'L', 'L', 'L', 'L', 'L', 'L', 'L', 'L'])['monotone'], 'se detecta una lista no monótona');
$g = new DiscountingGame();
$p = cfg($g, ['design' => 'double', 'delay_days' => 30]);
$out = ['choices' => ['now' => array_map(static fn ($f) => $f >= 1.2 ? 'L' : 'E', DiscountingGame::FACTORS), 'future' => array_map(static fn ($f) => $f >= 1.05 ? 'L' : 'E', DiscountingGame::FACTORS)]];
$r = $g->analyticVariables(cx($p, [1 => 'decider'], ['stage' => 'done']), 1, $out);
check($r['present_biased'] === 1 && $r['future_biased'] === 0 && abs($r['indiff_factor'] - 1.175) < 1e-9 && abs($r['indiff_factor_future'] - 1.035) < 1e-9, 'exigir 20 % desde hoy y 5 % con espera previa es sesgo del presente');
check(abs($r['rate_annual'] - round((1.175 ** (365 / 30) - 1) * 100, 2)) < 1e-9, 'tasa anual equivalente con capitalización');
check(count(DiscountingGame::lists(cfg($g, ['design' => 'single']))) === 1, 'una sola lista en el diseño simple');

/* ---------------------------------------------------------- Dotación */
section('Efecto dotación');
$g = new EndowmentGame();
$p = cfg($g, []);
$pr = EndowmentGame::prices($p);
check(count($pr) === 19 && $pr[0] == 0.5 && end($pr) == 9.5, 'lista de 19 precios de 0,5 a 9,5');
$c = array_map(static fn ($x) => $x > 7 ? 'M' : 'O', $pr);
$m = EndowmentGame::measure($pr, $c);
check($m['valuation'] == 7.25 && $m['censored'] === 'none' && $m['consistent'], 'valoración en el punto medio del cambio (7,25)');
check(EndowmentGame::measure($pr, array_fill(0, 19, 'O'))['censored'] === 'high' && EndowmentGame::measure($pr, array_fill(0, 19, 'M'))['valuation'] == 0.25, 'valoraciones fuera de la lista');
$roles = [];
for ($i = 1; $i <= 300; $i++) {
    $roles[EndowmentGame::roleOf(cx($p, [$i => 'decider'], ['stage' => 'choose']), $i)][] = 1;
}
check(count($roles) === 3 && min(array_map('count', $roles)) > 70, 'los tres papeles se asignan al azar en proporciones parecidas');
$pB = cfg($g, ['role_mode' => 'buyer', 'bdm' => true]);
$r = $g->resolveGroup(new GroupContext($pB, 1, 1, [1 => 'decider'], ['stage' => 'done'], [1 => ['choices' => ['choices' => array_fill(0, 19, 'O')]]], 0.0, [], 9, []));
check($r['outcome']['role'] === 'buyer' && $r['outcome']['trade'] === true, 'BDM: un comprador que compra a todo precio siempre compra');
[, $e] = $g->validateConfig(['step' => 5, 'pmax' => 9.5]);
check(isset($e['step']), 'se exigen al menos tres precios');

/* ---------------------------------------------------------- Señuelo */
section('Efecto señuelo');
foreach (DecoyGame::SETS as $k => $s) {
    $ok = DecoyGame::dominates($s, $s['A'], $s['decoy_a']) && !DecoyGame::dominates($s, $s['B'], $s['decoy_a'])
        && DecoyGame::dominates($s, $s['B'], $s['decoy_b']) && !DecoyGame::dominates($s, $s['A'], $s['decoy_b'])
        && !DecoyGame::dominates($s, $s['A'], $s['B']) && !DecoyGame::dominates($s, $s['B'], $s['A']);
    check($ok, "$k: cada señuelo está dominado solo por su objetivo, y A y B no se dominan");
}
$g = new DecoyGame();
$p = cfg($g, []);
$cnt = [];
for ($i = 1; $i <= 300; $i++) {
    $cnt[DecoyGame::condition(cx($p, [$i => 'respondent'], ['stage' => 'choose']), $i, 'phone')][] = 1;
}
check(count($cnt) === 3 && min(array_map('count', $cnt)) > 70, 'las tres condiciones se asignan al azar');
$pA = cfg($g, ['condition' => 'decoy_a']);
check(count(DecoyGame::options(cx($pA, [1 => 'respondent'], ['stage' => 'choose']), 1, 'internet')) === 3 && count(DecoyGame::options(cx(cfg($g, ['condition' => 'core']), [1 => 'respondent'], ['stage' => 'choose']), 1, 'internet')) === 2, 'con señuelo hay tres opciones; sin señuelo, dos');
$r = $g->analyticVariables(cx($pA, [1 => 'respondent'], ['stage' => 'done']), 1, ['conds' => ['internet' => 'decoy_a', 'apartment' => 'decoy_a', 'phone' => 'decoy_a'], 'choices' => ['internet' => 'A', 'apartment' => 'B', 'phone' => 'A']]);
check($r['chose_dominating'] === 2 && $r['n_with_decoy'] === 3, 'cuenta las elecciones de la opción que domina al señuelo');
[, $err] = $g->validateAction(cx(cfg($g, ['condition' => 'core']), [1 => 'respondent'], ['stage' => 'choose']), 1, 'choices', ['choices' => ['internet' => 'D', 'apartment' => 'A', 'phone' => 'A']]);
check($err !== null, 'no se puede elegir un señuelo que no se mostró');

/* ---------------------------------------------------------- Wason */
section('Sesgo de confirmación (Wason)');
check(WasonGame::fits([1, 2, 3]) && WasonGame::fits([2, 4, 100]) && !WasonGame::fits([6, 4, 2]) && !WasonGame::fits([2, 2, 3]), 'la regla es «tres números en orden creciente»');
check(WasonGame::plus2([8, 10, 12]) && !WasonGame::plus2([1, 2, 3]), 'se reconocen las series que aumentan de 2 en 2');
$g = new WasonGame();
$p = cfg($g, ['max_tests' => 2]);
$m1 = [1 => 'respondent'];
$st = $g->initGroupState($p, $m1);
check($g->pendingActions(cx($p, $m1, $st)) === [[1, 'step1']], 'primero se prueban series');
$st = $g->applyAction(cx($p, $m1, $st), 1, 'step1', ['triple' => [8, 10, 12]]);
$st = $g->applyAction(cx($p, $m1, $st), 1, 'step2', ['triple' => [3, 2, 1]]);
check(count($st['tests']) === 2 && $st['tests'][0]['yes'] && !$st['tests'][1]['yes'], 'cada serie recibe «sí» o «no»');
[, $err] = $g->validateAction(cx($p, $m1, $st), 1, 'step3', ['triple' => [1, 2, 3]]);
check($err !== null, 'después del máximo solo se puede anunciar la regla');
[, $err] = $g->validateAction(cx($p, $m1, ['stage' => '246', 'tests' => [], 'k' => 1]), 1, 'step1', ['triple' => [1.5, 2, 3]]);
check($err !== null, 'solo se aceptan números enteros');
$st = $g->applyAction(cx($p, $m1, $st), 1, 'step3', ['rule' => 'plus2']);
check($st['stage'] === 'selection' && $g->pendingActions(cx($p, $m1, $st)) === [[1, 'select']], 'tras anunciar la regla se pasa a la tarea de selección');
$r = $g->analyticVariables(cx($p, $m1, ['stage' => 'done']), 1, ['tests' => $st['tests'], 'rule' => 'plus2', 'cards' => ['4', 'E']]);
check($r['n_tests'] === 2 && $r['n_no'] === 1 && $r['n_plus2'] === 1 && $r['rule_correct'] === 0 && $r['sel_matching'] === 1 && $r['sel_correct'] === 0, 'variables: series, regla incorrecta y respuesta confirmatoria E y 4');
check($g->analyticVariables(cx($p, $m1, ['stage' => 'done']), 1, ['tests' => [], 'rule' => 'ascending', 'cards' => ['7', 'E']])['sel_correct'] === 1, 'E y 7 es la respuesta correcta');

/* ---------------------------------------------------------- Viñetas */
section('Costos hundidos, opción por defecto y primacía');
$g = new VignettesGame();
$p = cfg($g, ['scenario' => 'default']);
$seen = [];
for ($i = 1; $i <= 300; $i++) {
    $seen[VignettesGame::conditionOf(cx($p, [$i => 'respondent'], ['stage' => 'answer']), $i)][] = 1;
}
check(count($seen) === 3 && min(array_map('count', $seen)) > 70, 'opción por defecto: tres condiciones al azar');
$pIn = cfg($g, ['scenario' => 'default', 'condition' => 'a']);
$r = $g->analyticVariables(cx($pIn, [1 => 'respondent'], ['stage' => 'done']), 1, ['condition' => 'opt_in', 'answers' => ['donor' => 'no']]);
check($r['donor'] === 0 && $r['kept_default'] === 1, 'con «no donante» marcado, no cambiarlo es conservar la opción por defecto');
$r = $g->analyticVariables(cx($pIn, [1 => 'respondent'], ['stage' => 'done']), 1, ['condition' => 'neutral', 'answers' => ['donor' => 'yes']]);
check($r['kept_default'] === null, 'sin opción marcada no hay opción por defecto que conservar');
[, $e] = $g->validateConfig(['scenario' => 'primacy', 'condition' => 'c']);
check(isset($e['condition']), 'la tercera condición solo existe en la opción por defecto');
$pP = cfg($g, ['scenario' => 'primacy', 'condition' => 'b']);
check($g->viewFor(cx($pP, [1 => 'respondent'], ['stage' => 'answer']), 1)['traits'][0] === 'envidiosa', 'con negativos primero la lista empieza por «envidiosa»');
$r = $g->analyticVariables(cx($pP, [1 => 'respondent'], ['stage' => 'done']), 1, ['condition' => 'neg_first', 'answers' => ['impression' => 3, 'generous' => 2, 'sociable' => 4, 'happy' => 3]]);
check($r['impression_index'] == 3.0, 'índice de impresión = media de las cuatro escalas');
$pS = cfg($g, ['scenario' => 'sunk_cost']);
[, $err] = $g->validateAction(cx($pS, [1 => 'respondent'], ['stage' => 'answer']), 1, 'answers', ['trip' => 'cheap']);
check($err !== null, 'costos hundidos: se exigen las dos respuestas');
$rows = [];
foreach ([['sunk', 1], ['sunk', 1], ['no_sunk', 0], ['no_sunk', 1]] as $i => [$cnd, $inv]) {
    $rows[] = ['excluded' => 0, 'scenario' => 'sunk_cost', 'arm' => $cnd, 'trip_expensive' => $i % 2, 'invest' => $inv, 'payoff' => 0];
}
$rep = $g->report($rows);
check($rep['charts'][0]['series'][0]['data'] === [100.0, 50.0], 'informe: porcentaje que invierte por condición');

/* ------------------------------------------------- Partidas completas */
section('Partidas completas de los once juegos nuevos');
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
    'allais_paradox' => [['pay' => true], 3, 'simple'],
    'loss_aversion' => [['pay' => true], 3, 'simple'],
    'ellsberg_paradox' => [['pay' => true], 3, 'simple'],
    'temporal_discounting' => [[], 3, 'simple'],
    'intertemporal_preference' => [[], 3, 'simple'],
    'endowment_effect' => [['bdm' => true], 4, 'simple'],
    'decoy_effect' => [[], 3, 'simple'],
    'confirmation_bias' => [['max_tests' => 4, 'task_246' => true, 'task_selection' => true], 3, 'simple'],
    'sunk_cost' => [[], 3, 'simple'],
    'default_effect' => [[], 4, 'simple'],
    'primacy_recency' => [[], 3, 'simple'],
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
