<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.2 (categoría B: mercados e información): reglas, equilibrios y pagos
 * de cada juego, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/catalog_b.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Hotelling\HotellingGame;
use RamLab\Games\Lemons\LemonsGame;
use RamLab\Games\MoralHazard\MoralHazardGame;
use RamLab\Games\Oligopoly\OligopolyBot;
use RamLab\Games\Oligopoly\OligopolyGame;
use RamLab\Games\PostedOffer\PostedOfferGame;
use RamLab\Games\Signaling\SignalingGame;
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



/* ---------------------------------------------------------- Oligopolio */
section('Cournot, Stackelberg y competencia monopolística');
$g = new OligopolyGame();
$p = cfg($g, ['mode' => 'cournot']);
check(abs(OligopolyGame::cournotQ($p, 2) - 33.0) < 1e-9 && abs(OligopolyGame::cournotQ($p, 4) - 19.8) < 1e-9, 'Cournot (a = 100, c = 1): 33 por empresa en duopolio y 19,8 con cuatro');
$m = OligopolyGame::market($p, [1 => 33, 2 => 33]);
check($m['total'] == 66.0 && $m['price'][1] == 34.0 && $m['profit'][1] == 1089.0, 'mercado Cournot: Q = 66, P = 34, ganancia 1.089');
check(abs(OligopolyGame::collusiveChoice($p, 2) - 24.75) < 1e-9, 'colusión: 24,75 por empresa (mitad del monopolio)');
check(OligopolyGame::market($p, [1 => 80, 2 => 60])['price'][1] == 0.0, 'el precio nunca es negativo');
check(abs(OligopolyBot::reply($p, 33, 2) - 33.0) < 1e-9, 'la mejor respuesta a la cantidad de Cournot es la cantidad de Cournot');
[, $e] = $g->validateConfig(['mode' => 'cournot', 'a' => 10, 'cost' => 10]);
check(isset($e['cost']), 'se exige costo menor que el precio máximo');
$p = cfg($g, ['mode' => 'stackelberg']);
check(abs(OligopolyGame::leaderQ($p) - 49.5) < 1e-9 && abs(OligopolyGame::followerQ($p, 49.5, 1) - 24.75) < 1e-9, 'Stackelberg: líder 49,5 y seguidora 24,75');
check(abs(OligopolyGame::nashChoice($p, 'follower', 3) - 16.5) < 1e-9, 'Stackelberg con dos seguidoras: 16,5 cada una');
$mS = [1 => 'leader', 2 => 'follower', 3 => 'follower'];
$st = $g->initGroupState($p, $mS);
check($g->pendingActions(cx($p, $mS, $st)) === [[1, 'quantity']], 'primero decide solo la líder');
$dec = ['1:quantity' => ['value' => 49.5]];
$st = $g->applyAction(cx($p, $mS, $st, $dec), 1, 'quantity', ['value' => 49.5]);
$pend = $g->pendingActions(cx($p, $mS, $st, $dec));
check(count($pend) === 2 && $pend[0][0] === 2 && $pend[1][0] === 3, 'después deciden las dos seguidoras a la vez');
check($g->viewFor(cx($p, $mS, $st, $dec), 2)['leader_q'] == 49.5, 'la seguidora ve la cantidad de la líder');
$p = cfg($g, ['mode' => 'differentiated', 'cost' => 10]);
check(abs(OligopolyGame::nashPrice($p) - 80 / 3) < 1e-9 && abs(OligopolyGame::collusivePrice($p) - 35.0) < 1e-9, 'productos diferenciados (α = 60, β = 2, γ = 1, c = 10): Nash 26,67 y colusión 35');
$x = 80 / 3;
check(abs(OligopolyBot::reply($p, $x, 2) - $x) < 1e-9, 'el precio de Nash es mejor respuesta a sí mismo');
$m = OligopolyGame::market($p, [1 => 35, 2 => 35]);
check($m['sales'][1] == 25.0 && $m['profit'][1] == 625.0, 'colusión: 25 unidades y 625 de ganancia por empresa');
[, $e] = $g->validateConfig(['mode' => 'differentiated', 'beta' => 1, 'gamma' => 1]);
check(isset($e['gamma']), 'se exige γ < β');
$r = $g->analyticVariables(cx($p, [1 => 'firm', 2 => 'firm'], ['stage' => 'done']), 1, ['choices' => [1 => 30, 2 => 30], 'total' => 30, 'price' => [1 => 30, 2 => 30], 'sales' => [1 => 30, 2 => 30]]);
check($r['is_price'] === 1 && abs($r['nash_choice'] - 26.6667) < 1e-4, 'variables analíticas con precio y equilibrio');

/* ---------------------------------------------------------- Limones */
section('Mercado de los limones');
$g = new LemonsGame();
$p = cfg($g, []);
check($g->roles($p) === ['seller', 'seller', 'seller', 'buyer', 'buyer', 'buyer', 'buyer'] && $g->groupSize($p) === 7, 'tres vendedores y cuatro compradores');
check(LemonsGame::maxSurplus($p, 3, 4) == 158.0, 'excedente máximo: 3 × 42 + 32 = 158 (calidad media)');
$mL = [1 => 'seller', 2 => 'seller', 3 => 'buyer', 4 => 'buyer', 5 => 'buyer'];
$p = cfg($g, ['sellers' => 2, 'buyers' => 3, 'info' => 'full']);
$st = $g->initGroupState($p, $mL);
check(count($g->pendingActions(cx($p, $mL, $st))) === 2, 'primero publican los dos vendedores');
$dec = ['1:offer' => ['grade' => 2, 'price' => 70, 'certify' => false]];
$st = $g->applyAction(cx($p, $mL, $st, $dec), 1, 'offer', $dec['1:offer']);
$dec['2:offer'] = ['grade' => 1, 'price' => 30, 'certify' => false];
$st = $g->applyAction(cx($p, $mL, $st, $dec), 2, 'offer', $dec['2:offer']);
check($st['stage'] === 'shop' && count($st['order']) === 3, 'luego compran en un orden sorteado');
$b = $st['order'];
check($g->pendingActions(cx($p, $mL, $st, $dec)) === [[(int) $b[0], 'buy']], 'compra un comprador por vez');
$v = $g->viewFor(cx($p, $mL, $st, $dec), (int) $b[0]);
check($v['offers'][0]['grade'] === 2, 'con información completa el comprador ve la calidad');
foreach ([1, 1, 1] as $i => $s) {
    [$pl, $err] = $g->validateAction(cx($p, $mL, $st, $dec), (int) $b[$i], 'buy', ['seller' => $s]);
    if ($i === 2) {
        check($err !== null, 'no se puede comprar una oferta agotada');
        $pl = ['seller' => 2];
    }
    $dec[$b[$i] . ':buy'] = $pl;
    $st = $g->applyAction(cx($p, $mL, $st, $dec), (int) $b[$i], 'buy', $pl);
}
check($st['stage'] === 'done', 'la ronda termina cuando compró el último');
$r = $g->resolveGroup(cx($p, $mL, $st, $dec));
check($r['payoffs'][1] == 38.0 && $r['payoffs'][2] == 16.0 && $r['payoffs'][(int) $b[0]] == 18.0 && $r['payoffs'][(int) $b[2]] == 10.0, 'pagos: vendedor (70 − 46) + (70 − 56) = 38; comprador 88 − 70 = 18');
check(abs($r['outcome']['efficiency'] - round(100 * (42 + 32 + 26) / LemonsGame::maxSurplus($p, 2, 3), 2)) < 1e-9, 'eficiencia calculada sobre el máximo');
$p = cfg($g, ['info' => 'hidden']);
$st = ['stage' => 'shop', 'order' => [3], 'turn' => 0, 'sold' => []];
$dec = ['1:offer' => ['grade' => 2, 'price' => 70, 'certify' => false], '2:offer' => ['grade' => 1, 'price' => 30, 'certify' => false]];
$m2 = [1 => 'seller', 2 => 'seller', 3 => 'buyer'];
check($g->viewFor(cx($p, $m2, $st, $dec), 3)['offers'][0]['grade'] === null, 'con calidad oculta el comprador no la ve');
check($g->bot('rational')->decide(cx($p, $m2, $st, $dec), 3, 'buy', Prng::derive(1, 'x'))['seller'] === 2, 'el comprador racional solo paga lo que vale la calidad baja');
check($g->bot('rational')->decide(cx($p, $m2, ['stage' => 'offer']), 1, 'offer', Prng::derive(1, 'x'))['grade'] === 1, 'el vendedor racional ofrece calidad baja si no se ve');
$p = cfg($g, ['info' => 'certify', 'cert_cost' => 5]);
$dec['1:offer']['certify'] = true;
$st = ['stage' => 'done', 'order' => [3], 'turn' => 1, 'sold' => [1 => 1]];
$dec['3:buy'] = ['seller' => 1];
$r = $g->resolveGroup(cx($p, $m2, $st, $dec));
check($r['payoffs'][1] == 19.0 && $r['payoffs'][2] == 0.0, 'la certificación se descuenta al vendedor (70 − 46 − 5 = 19)');
check(LemonsGame::visible($p, ['certify' => true]) && !LemonsGame::visible($p, ['certify' => false]), 'solo la oferta certificada muestra la calidad');

/* ---------------------------------------------------------- Señalización */
section('Señalización');
$g = new SignalingGame();
$p = cfg($g, []);
check(SignalingGame::separatingLevel($p) === 3, 'el nivel separador con los valores iniciales es 3');
check(!SignalingGame::poolingQualified($p), 'sin información conviene el puesto no calificado (0 < 20)');
check(SignalingGame::payoffs($p, true, 3, true) === [120.0, 90.0] && SignalingGame::payoffs($p, false, 3, true) === [75.0, 10.0], 'pagos: alta con e = 3 gana 120; baja que imita gana 75 (< 90 sin estudiar)');
[, $e] = $g->validateConfig(['cost_low' => 10, 'cost_high' => 10]);
check(isset($e['cost_low']), 'estudiar debe costar más a la productividad baja');
$mW = [1 => 'worker', 2 => 'employer'];
$st = $g->initGroupState($p, $mW);
check($g->pendingActions(cx($p, $mW, $st)) === [[1, 'educate']], 'primero decide la trabajadora');
$st2 = $g->applyAction(cx($p, $mW, $st, ['1:educate' => ['level' => 3]]), 1, 'educate', ['level' => 3]);
check($g->pendingActions(cx($p, $mW, $st2)) === [[2, 'hire']] && $st2['high'] === SignalingGame::isHigh(cx($p, $mW, $st)), 'luego el empleador; el tipo sorteado se conserva');
check(!array_key_exists('high', $g->viewFor(cx($p, $mW, $st2, ['1:educate' => ['level' => 3]]), 2)), 'el empleador no ve la productividad');
$hi = 0;
for ($i = 0; $i < 400; $i++) {
    $hi += SignalingGame::isHigh(new GroupContext($p, $i + 1, 1, $mW, ['stage' => 'educ'], [], 0.0, [], 7, [])) ? 1 : 0;
}
check($hi > 160 && $hi < 240, "el tipo alto sale con probabilidad cercana a 0,5 ($hi de 400)");

/* ---------------------------------------------------------- Riesgo moral */
section('Riesgo moral');
$g = new MoralHazardGame();
$p = cfg($g, []);
check(abs(MoralHazardGame::minBonus($p) - 40.0) < 1e-9, 'bono mínimo con esfuerzo oculto: 20 / (0,8 − 0,3) = 40');
check(MoralHazardGame::optimalContract($p) === ['w' => 0, 'b' => 40, 'pi' => 48.0], 'contrato óptimo oculto: salario 0, bono 40, ganancia esperada 48');
$po = cfg($g, ['observable' => true]);
check(MoralHazardGame::minBonus($po) == 20.0 && MoralHazardGame::optimalContract($po) === ['w' => 10, 'b' => 20, 'pi' => 50.0], 'con esfuerzo observable: salario 10, bono 20, ganancia 50');
$mP = [1 => 'principal', 2 => 'agent'];
$dec = ['1:contract' => ['wage' => 5, 'bonus' => 50], '2:accept' => ['yes' => false]];
$r = $g->resolveGroup(cx($p, $mP, ['stage' => 'done'], $dec));
check($r['payoffs'] === [1 => 0.0, 2 => 10.0], 'si el agente rechaza: principal 0 y agente 10');
$dec['2:accept'] = ['yes' => true];
$dec['2:effort'] = ['effort' => 'high'];
$wins = 0;
for ($i = 0; $i < 500; $i++) {
    $c = new GroupContext($p, $i + 1, 1, $mP, ['stage' => 'done'], nest($dec), 0.0, [], 3, []);
    $r = $g->resolveGroup($c);
    $wins += $r['outcome']['success'] ? 1 : 0;
    if ($r['outcome']['success']) {
        $okS = $r['payoffs'] === [1 => 45.0, 2 => 35.0];
    } else {
        $okF = $r['payoffs'] === [1 => -5.0, 2 => -15.0];
    }
}
check($wins > 370 && $wins < 430 && ($okS ?? false) && ($okF ?? false), "esfuerzo alto: éxito cerca del 80 % ($wins de 500) y pagos correctos");
$c = new GroupContext($po, 1, 1, $mP, ['stage' => 'done'], nest($dec), 0.0, [], 3, []);
$r = $g->resolveGroup($c);
check($r['payoffs'][2] == 35.0, 'con esfuerzo observable el bono se paga por esforzarse, con o sin éxito');
$c = cx($p, $mP, ['stage' => 'effort'], ['1:contract' => ['wage' => 0, 'bonus' => 30], '2:accept' => ['yes' => true]]);
check($g->bot('optimal')->decide($c, 2, 'effort', Prng::derive(1, 'x'))['effort'] === 'low', 'con bono insuficiente el agente racional elige esfuerzo bajo');
check(!array_key_exists('effort', array_filter($g->viewFor(cx($p, $mP, ['stage' => 'done'], $dec), 1, ['wage' => 5, 'bonus' => 50, 'accepted' => true, 'effort' => 'high', 'success' => true, 'pay' => [1 => 45.0, 2 => 35.0]])['outcome'], static fn ($x) => $x !== null)), 'el principal no ve el esfuerzo oculto');

/* ---------------------------------------------------------- Hotelling */
section('Diferenciación de productos (Hotelling)');
check(HotellingGame::shares([1 => 30, 2 => 70]) === [1 => 0.5, 2 => 0.5] && HotellingGame::shares([1 => 20, 2 => 50]) === [1 => 0.35, 2 => 0.65], 'reparto del mercado entre dos empresas');
check(HotellingGame::shares([1 => 50, 2 => 50, 3 => 80]) === [1 => 0.325, 2 => 0.325, 3 => 0.35], 'empresas en el mismo punto se reparten su tramo');
check(HotellingGame::bestReply([30]) === 31 && HotellingGame::bestReply([50]) === 50, 'mejor respuesta: pegarse a la rival del lado más grande');
check(HotellingGame::meanTravel([25, 75]) == 12.5 && HotellingGame::meanTravel([50, 50]) == 25.0, 'recorrido medio: 12,5 en cuartiles y 25 en el centro');
$g = new HotellingGame();
$p = cfg($g, ['group_size' => 2]);
$r = $g->resolveGroup(cx($p, [1 => 'firm', 2 => 'firm'], ['stage' => 'done'], ['1:locate' => ['x' => 20], '2:locate' => ['x' => 50]]));
check($r['payoffs'] === [1 => 35.0, 2 => 65.0], 'pagos: 35 y 65 clientes');

/* ---------------------------------------------------------- Precios publicados */
section('Formación de precios (precios publicados)');
$g = new PostedOfferGame();
$p = cfg($g, []);
check(PostedOfferGame::costs($p, 1) === [25, 45, 65] && count(PostedOfferGame::values($p, 3)) === 12, 'costos del vendedor B y doce unidades demandadas');
check(PostedOfferGame::equilibrium($p, 3) === ['q' => 6, 'low' => 56.0, 'high' => 60.0, 'surplus' => 281.0], 'equilibrio competitivo: 6 unidades, precio entre 56 y 60, excedente 281');
$mS = [1 => 'seller', 2 => 'seller', 3 => 'seller'];
$dec = ['1:post' => ['price' => 58, 'qty' => 2], '2:post' => ['price' => 58, 'qty' => 2], '3:post' => ['price' => 58, 'qty' => 2]];
$r = $g->resolveGroup(cx($p, $mS, ['stage' => 'done'], $dec));
check($r['outcome']['units'] === 6 && $r['outcome']['efficiency'] == 100.0 && $r['payoffs'] === [1 => 56.0, 2 => 46.0, 3 => 36.0], 'al precio competitivo se venden 6 unidades con eficiencia 100 %');
$dec = ['1:post' => ['price' => 40, 'qty' => 3], '2:post' => ['price' => 90, 'qty' => 3], '3:post' => ['price' => 95, 'qty' => 3]];
$r = $g->resolveGroup(cx($p, $mS, ['stage' => 'done'], $dec));
check($r['outcome']['sold'] === [1 => 3, 2 => 0, 3 => 0] && $r['outcome']['units'] === 3, 'los compradores compran primero al precio más bajo y solo si su valor lo cubre');
check($r['payoffs'][1] == 0.0 && $r['outcome']['efficiency'] < 100, 'vender por debajo del costo de la tercera unidad deja pérdida en esa unidad');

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
    'cournot_competition' => [['group_size' => 3], 4, 'simple'],
    'stackelberg_leadership' => [['group_size' => 3], 4, 'simple'],
    'monopolistic_competition' => [[], 3, 'simple'],
    'lemons_market' => [[], 8, 'simple'],
    'asymmetric_information_market' => [['sellers' => 2, 'buyers' => 3], 5, 'simple'],
    'signaling_game' => [[], 3, 'simple'],
    'moral_hazard' => [[], 3, 'simple'],
    'product_differentiation' => [['group_size' => 3], 4, 'simple'],
    'price_formation' => [[], 4, 'simple'],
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
