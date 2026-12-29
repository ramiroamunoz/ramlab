<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.1 (catálogo A completo): reglas y pagos de cada juego
 * y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/expansion.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Alternating\AlternatingGame;
use RamLab\Games\Commons\CommonsGame;
use RamLab\Games\Fishery\FisheryGame;
use RamLab\Games\HawkDove\HawkDoveGame;
use RamLab\Games\Legislative\LegislativeGame;
use RamLab\Games\NashDemand\NashDemandGame;
use RamLab\Games\PublicGoods\PublicGoodsGame;
use RamLab\Games\ThirdParty\ThirdPartyGame;
use RamLab\Games\Traveler\TravelerGame;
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
    return new GroupContext($p, 1, 1, $m, $st, $d, $now, $hist, 99, $bots);
}
function cfg(object $g, array $in): array
{
    [$p, $e] = $g->validateConfig($in);
    if ($e) {
        echo '  (config) ' . json_encode($e, JSON_UNESCAPED_UNICODE) . "\n";
    }
    return $p;
}


/* ---------------------------------------------------------- Halcón-Paloma */
section('Halcón-Paloma');
$g = new HawkDoveGame();
$p = cfg($g, ['value' => 20, 'cost' => 30, 'base' => 10]);
check(HawkDoveGame::payoff($p, 'H', 'H') == 5.0 && HawkDoveGame::payoff($p, 'H', 'D') == 30.0 && HawkDoveGame::payoff($p, 'D', 'H') == 10.0 && HawkDoveGame::payoff($p, 'D', 'D') == 20.0, 'matriz de pagos con V = 20, C = 30 y base 10');
[, $e] = $g->validateConfig(['value' => 30, 'cost' => 20]);
check(isset($e['cost']), 'se exige C > V');
[, $e] = $g->validateConfig(['value' => 20, 'cost' => 60, 'base' => 5]);
check(isset($e['base']), 'el monto base debe evitar pagos negativos');
$m2 = [1 => 'player', 2 => 'player'];
$hits = 0;
for ($i = 0; $i < 600; $i++) {
    $hits += $g->bot('mixed')->decide(cx($p, $m2, ['stage' => 'choose']), 1, 'choose', Prng::derive($i, 'x'))['choice'] === 'H' ? 1 : 0;
}
check($hits > 360 && $hits < 440, "el agente mixto elige halcón cerca de 2/3 ($hits de 600)");

/* ---------------------------------------------------------------- Viajero */
section('Dilema del Viajero');
$g = new TravelerGame();
$p = cfg($g, ['min_claim' => 80, 'max_claim' => 200, 'reward' => 10]);
check(TravelerGame::payoff($p, 100, 100) === 100 && TravelerGame::payoff($p, 90, 150) === 100 && TravelerGame::payoff($p, 150, 90) === 80, 'iguales: su reclamo; distintos: el menor ± R');
[, $e] = $g->validateAction(cx($p, $m2, ['stage' => 'claim']), 1, 'claim', ['amount' => 79]);
check($e !== null, 'rechaza reclamos fuera del rango');
// Mejor respuesta: frente a cualquier reclamo c > mínimo, conviene c − 1.
$ok = true;
for ($c = 81; $c <= 200; $c++) {
    $best = 80;
    for ($x = 80; $x <= 200; $x++) {
        if (TravelerGame::payoff($p, $x, $c) > TravelerGame::payoff($p, $best, $c)) {
            $best = $x;
        }
    }
    $ok = $ok && $best === $c - 1;
}
check($ok, 'la mejor respuesta a c es c − 1: el único equilibrio es el mínimo');

/* ------------------------------------------------------- Castigo a terceros */
section('Castigo a terceros');
$g = new ThirdPartyGame();
$p = cfg($g, ['endowment' => 100, 'third_endowment' => 50, 'step' => 10, 'impact' => 3]);
check(ThirdPartyGame::levels($p) === [0, 10, 20, 30, 40, 50], 'transferencias 0 a 50 en escalones de 10');
$pay = ThirdPartyGame::payoffs($p, 10, 10);
check($pay['dictator'] === 60 && $pay['recipient'] === 10 && $pay['third'] === 40, 'diseño de Fehr y Fischbacher: 100 − 10 − 3·10, 10 y 50 − 10');
check(ThirdPartyGame::payoffs($p, 0, 50)['dictator'] === 0, 'el pago del dictador no baja de cero');
$m3 = [1 => 'dictator', 2 => 'recipient', 3 => 'third'];
$c = cx($p, $m3, ['stage' => 'both']);
check(count($g->pendingActions($c)) === 2, 'método de estrategia: A y C deciden a la vez; B no decide');
$plan = array_fill_keys(['0', '10', '20', '30', '40', '50'], 0);
$plan['20'] = 7;
$r = $g->resolveGroup(cx($p, $m3, ['stage' => 'done'], [1 => ['transfer' => ['amount' => 20]], 3 => ['plan' => ['plan' => $plan]]]));
check($r['outcome']['points'] === 7 && $r['payoffs'][1] === 59, 'se aplica el castigo planeado para la transferencia real');
[, $e] = $g->validateAction($c, 1, 'transfer', ['amount' => 15]);
check($e !== null, 'solo se aceptan transferencias del escalón');

/* ------------------------------------------------------- Castigo antisocial */
section('Castigo antisocial (bienes públicos)');
$g = new PublicGoodsGame();
$p = cfg($g, ['group_size' => 4, 'endowment' => 20, 'multiplier' => 1.6, 'punishment' => '1']);
$m4 = [1 => 'player', 2 => 'player', 3 => 'player', 4 => 'player'];
$d = [1 => ['contribute' => ['amount' => 10], 'punish' => ['points' => ['B' => 2, 'C' => 3, 'D' => 1]]],
      2 => ['contribute' => ['amount' => 20], 'punish' => ['points' => []]],
      3 => ['contribute' => ['amount' => 10], 'punish' => ['points' => []]],
      4 => ['contribute' => ['amount' => 0], 'punish' => ['points' => []]]];
$cc = cx($p, $m4, ['stage' => 'done'], $d);
$r = $g->resolveGroup($cc);
$av = $g->analyticVariables($cc, 1, $r['outcome']);
check($av['punish_antisocial'] === 5 && $av['punish_prosocial'] === 1, 'A castiga a B (aportó más) y a C (igual): 5 antisociales; a D (menos): 1 prosocial');
$pub = array_column(json_decode(file_get_contents($root . '/games/public_goods/manifest.json'), true)['publishes'], null, 'key');
check(($pub['antisocial_punishment']['fixed']['punishment'] ?? null) === true, 'la variante fija la etapa de castigo');

/* ------------------------------------------------------------ Bienes comunes */
section('Bienes comunes (Ostrom, Gardner y Walker)');
$g = new CommonsGame();
$p = cfg($g, ['group_size' => 8, 'tokens' => 25, 'a' => 23, 'b' => 0.25, 'outside' => 5]);
check(abs(CommonsGame::nash($p, 8) - 8) < 1e-9 && abs(CommonsGame::optimum($p) - 36) < 1e-9, 'Nash 8 por persona (X = 64) y óptimo X = 36, como en el diseño original');
check(CommonsGame::payoff($p, 8, 64) == 25 * 5 + 8 * (23 - 16) - 8 * 5 + 0 || abs(CommonsGame::payoff($p, 8, 64) - (17 * 5 + 8 * 7)) < 1e-9, 'pago: 17 fichas × 5 + 8 fichas × (23 − 0,25·64)');
check(abs(CommonsGame::rentPct($p, 64) - 39.51) < 0.01 && CommonsGame::rentPct($p, 36) == 100.0, 'renta: 39,5 % en Nash y 100 % en el óptimo');
// Mejor respuesta simétrica: con los demás en 8, invertir 8 es óptimo.
$best = 0;
for ($x = 0; $x <= 25; $x++) {
    if (CommonsGame::payoff($p, $x, $x + 56) > CommonsGame::payoff($p, $best, $best + 56)) {
        $best = $x;
    }
}
check($best === 8, 'si los otros siete invierten 8, la mejor respuesta es 8');

/* --------------------------------------------------------------- Pesquería */
section('Recursos compartidos (pesquería)');
$p = ['capacity' => 100, 'growth' => 0.5];
check(FisheryGame::regrow($p, 50) == 62.5 && FisheryGame::regrow($p, 100) == 100.0 && FisheryGame::regrow($p, 0) == 0.0, 'regeneración logística: 50 → 62,5; lleno y vacío no cambian');
$s = FisheryGame::sustainable($p, 50);
check(abs(FisheryGame::regrow($p, 50 - $s) - 50) < 0.02, 'la extracción sostenible deja el stock igual');
check(FisheryGame::allocate([1 => 10, 2 => 30], 20) == [1 => 5.0, 2 => 15.0], 'racionamiento proporcional si no alcanza el stock');
$g = new FisheryGame();
$pf = cfg($g, ['group_size' => 2, 'capacity' => 100, 'growth' => 0.5, 'max_harvest' => 30]) + ['rounds' => 3];
$hist = [1 => [['round' => 1, 'outcome' => ['stock_next' => 72.5], 'payoff' => 0]], 2 => [['round' => 1, 'outcome' => ['stock_next' => 72.5], 'payoff' => 0]]];
$c = new GroupContext($pf, 2, 1, [1 => 'player', 2 => 'player'], ['stage' => 'done'], [1 => ['harvest' => ['amount' => 30]], 2 => ['harvest' => ['amount' => 30]]], 0.0, $hist, 9);
$r = $g->resolveGroup($c);
check($r['outcome']['stock_start'] == 72.5 && $r['outcome']['left'] == 12.5 && $r['payoffs'][1] == 30.0, 'el stock pasa de una ronda a la siguiente');

/* --------------------------------------------------------- Demanda de Nash */
section('Negociación bilateral (demanda de Nash)');
$g = new NashDemandGame();
$p = cfg($g, ['pie' => 100, 'step' => 5, 'd_first' => 0, 'd_second' => 20]);
check(NashDemandGame::nashShare($p, 'first') == 40.0 && NashDemandGame::nashShare($p, 'second') == 60.0, 'solución de Nash: desacuerdo + mitad del excedente (40 y 60)');
$mf = [1 => 'first', 2 => 'second'];
$r = $g->resolveGroup(cx($p, $mf, ['stage' => 'done'], [1 => ['demand' => ['amount' => 40]], 2 => ['demand' => ['amount' => 55]]]));
check($r['outcome']['agreement'] && $r['payoffs'] == [1 => 40, 2 => 55], 'si la suma no supera el monto, cada uno recibe su demanda');
$r = $g->resolveGroup(cx($p, $mf, ['stage' => 'done'], [1 => ['demand' => ['amount' => 50]], 2 => ['demand' => ['amount' => 55]]]));
check(!$r['outcome']['agreement'] && $r['payoffs'] == [1 => 0, 2 => 20], 'si la supera, cada uno recibe su pago de desacuerdo');
[, $e] = $g->validateAction(cx($p, $mf, ['stage' => 'demand']), 1, 'demand', ['amount' => 42]);
check($e !== null, 'las demandas van en múltiplos del escalón');

/* ----------------------------------------------------- Ofertas alternadas */
section('Negociación secuencial (ofertas alternadas)');
$g = new AlternatingGame();
$p = cfg($g, ['pie' => 100, 'stages' => 3, 'delta' => 0.5]);
check([AlternatingGame::pieAt($p, 1), AlternatingGame::pieAt($p, 2), AlternatingGame::pieAt($p, 3)] === [100, 50, 25], 'el monto se reduce a la mitad tras cada rechazo');
check(AlternatingGame::speOffer($p, 1) === 25 && AlternatingGame::speOffer($p, 2) === 25 && AlternatingGame::speOffer($p, 3) === 0, 'equilibrio perfecto: ofrece 25, 25 y 0');
check(AlternatingGame::speOffer(cfg($g, ['pie' => 100, 'stages' => 2, 'delta' => 0.5]), 1) === 50, 'con dos propuestas y δ = 0,5 se ofrece 50');
$st = $g->initGroupState($p, $mf);
$c = cx($p, $mf, $st);
check($g->pendingActions($c) === [[1, 'offer1']], 'propone primero el Jugador 1');
$st = $g->applyAction($c, 1, 'offer1', ['give' => 30, 'k' => 1]);
$st = $g->applyAction(cx($p, $mf, $st), 2, 'respond1', ['accept' => false, 'k' => 1]);
check($st['stage'] === 'offer' && $st['k'] === 2 && $g->pendingActions(cx($p, $mf, $st)) === [[2, 'offer2']], 'tras el rechazo propone el Jugador 2');
$st = $g->applyAction(cx($p, $mf, $st), 2, 'offer2', ['give' => 30, 'k' => 2]);
$st = $g->applyAction(cx($p, $mf, $st), 1, 'respond2', ['accept' => true, 'k' => 2]);
$r = $g->resolveGroup(cx($p, $mf, $st));
check($r['payoffs'] == [1 => 30, 2 => 20], 'acuerdo en la 2.ª propuesta: 30 para el Jugador 1 y 20 para el 2');
$av = $g->analyticVariables(cx($p, $mf, $st), 2, $r['outcome']);
check($av['disadv_counter'] === 1, 'rechazar 30 y pedir 20 es una contraoferta desventajosa');

/* ---------------------------------------------------- Negociación legislativa */
section('Negociación multilateral (legislativa)');
$g = new LegislativeGame();
$p = cfg($g, ['group_size' => 5, 'budget' => 100, 'delta' => 0.8, 'max_stages' => 3]);
[, $e] = $g->validateConfig(['group_size' => 4]);
check(isset($e['group_size']), 'el comité debe tener un número impar de integrantes');
$m5 = array_fill_keys(range(1, 5), 'member');
$c = cx($p, $m5, $g->initGroupState($p, $m5));
$prop = LegislativeGame::proposer($c, 1);
check($g->pendingActions($c) === [[$prop, 'propose1']], 'un solo proponente sorteado');
check(LegislativeGame::proposer($c, 1) === $prop, 'el sorteo es reproducible');
[, $e] = $g->validateAction($c, $prop, 'propose1', ['alloc' => ['A' => 50, 'B' => 20, 'C' => 20, 'D' => 0, 'E' => 0]]);
check($e !== null, 'el reparto debe sumar exactamente el presupuesto');
$alloc = ['A' => 60, 'B' => 20, 'C' => 20, 'D' => 0, 'E' => 0];
$st = $g->applyAction($c, $prop, 'propose1', ['alloc' => $alloc, 'k' => 1]);
$dec = [];
foreach ([1 => true, 2 => true, 3 => false, 4 => false, 5 => false] as $pid => $y) {
    $dec[$pid]['vote1'] = ['yes' => $y, 'k' => 1];
    $st = $g->applyAction(cx($p, $m5, $st, $dec), $pid, 'vote1', ['yes' => $y, 'k' => 1]);
}
check($st['stage'] === 'propose' && $st['k'] === 2 && LegislativeGame::budgetAt($p, 2) === 80, 'con 2 de 5 votos se rechaza y el presupuesto baja a 80');
$prop2 = LegislativeGame::proposer(cx($p, $m5, $st), 2);
$alloc2 = ['A' => 40, 'B' => 20, 'C' => 20, 'D' => 0, 'E' => 0];
$st = $g->applyAction(cx($p, $m5, $st, $dec), $prop2, 'propose2', ['alloc' => $alloc2, 'k' => 2]);
foreach ([1 => true, 2 => true, 3 => true, 4 => false, 5 => false] as $pid => $y) {
    $dec[$pid]['vote2'] = ['yes' => $y, 'k' => 2];
    $st = $g->applyAction(cx($p, $m5, $st, $dec), $pid, 'vote2', ['yes' => $y, 'k' => 2]);
}
$r = $g->resolveGroup(cx($p, $m5, $st, $dec));
check($r['outcome']['passed'] === 2 && $r['payoffs'][1] === 40 && array_sum($r['payoffs']) === 80, 'con 3 de 5 votos se aprueba y se paga el reparto');

/* ------------------------------------------------- Partidas completas */
section('Partidas completas de los nueve juegos nuevos');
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
    'hawk_dove' => [[], 3, 'simple'],
    'travelers_dilemma' => [['reward' => 50], 3, 'simple'],
    'third_party_punishment' => [['elicitation' => 'strategy'], 4, 'simple'],
    'antisocial_punishment' => [['group_size' => 4], 5, 'simple'],
    'common_pool_resource' => [['group_size' => 4], 5, 'simple'],
    'shared_resources' => [['group_size' => 4], 5, 'simple'],
    'bilateral_bargaining' => [[], 3, 'simple'],
    'sequential_bargaining' => [['stages' => 3], 3, 'simple'],
    'multilateral_bargaining' => [['group_size' => 5], 6, 'simple'],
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
    $missing = array_diff(array_column($module->variableDictionary(), 'code'), array_keys($rows[0]));
    check($missing === [], "$key: variables del diccionario en la exportación" . ($missing ? ' (faltan ' . implode(', ', $missing) . ')' : ''));
    if ($key === 'social_conformity') {
        $deb = (int) $db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND is_bot = 0 AND debriefed_at IS NOT NULL', [$sid]);
        check($deb >= 1 && isset($fin['debriefing']), "conformidad: se registra la explicación posterior ($deb)");
    }
}

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
