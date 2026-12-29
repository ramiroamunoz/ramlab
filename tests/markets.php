<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 3 (mercados y marketing): reglas y pagos de cada juego,
 * relojes y libro de órdenes con tiempo simulado, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/markets.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Anchoring\AnchoringGame;
use RamLab\Games\AuctionClock\AuctionClockGame;
use RamLab\Games\AuctionSealed\AuctionSealedGame;
use RamLab\Games\Bertrand\BertrandGame;
use RamLab\Games\BrandPreference\BrandPreferenceGame;
use RamLab\Games\DoubleAuction\DoubleAuctionGame;
use RamLab\Games\Framing\FramingGame;
use RamLab\Games\MarketEntry\MarketEntryGame;
use RamLab\Games\PriceResearch\PriceResearchGame;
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

/* ------------------------------------------------------- Sobre cerrado */
section('Subasta en sobre cerrado');
$g = new AuctionSealedGame();
$m = [1 => 'bidder', 2 => 'bidder', 3 => 'bidder'];
foreach (['first' => 60, 'second' => 50] as $fmt => $price) {
    $p = cfg($g, ['format' => $fmt, 'group_size' => 3, 'value_min' => 0, 'value_max' => 100, 'endowment' => 10, 'feedback' => 'bids']);
    $c = cx($p, $m, ['stage' => 'done'], [1 => ['bid' => ['amount' => 60]], 2 => ['bid' => ['amount' => 50]], 3 => ['bid' => ['amount' => 20]]]);
    $r = $g->resolveGroup($c);
    $v = AuctionSealedGame::values($c)[1];
    check($r['outcome']['winner'] === 1 && $r['outcome']['price'] === $price, "$fmt: gana la oferta más alta y paga $price");
    check($r['payoffs'][1] == 10 + $v - $price && $r['payoffs'][2] == 10, "$fmt: ganancia = saldo + valor − precio; los demás reciben el saldo");
}
$p = cfg($g, ['format' => 'first', 'group_size' => 4, 'value_min' => 0, 'value_max' => 100]);
check(AuctionSealedGame::eqBid($p, 80, 4) == 60.0, 'equilibrio de primer precio: (N−1)/N × valor = 60 con N = 4');
[, $e] = $g->validateAction(cx($p, $m, ['stage' => 'bid']), 1, 'bid', ['amount' => 101]);
check($e !== null, 'no admite ofertas fuera del rango');
$c = cx(cfg($g, ['format' => 'second', 'group_size' => 3]), $m, ['stage' => 'done'], [1 => ['bid' => ['amount' => 70]], 2 => ['bid' => ['amount' => 70]], 3 => ['bid' => ['amount' => 10]]]);
$r = $g->resolveGroup($c);
check(in_array($r['outcome']['winner'], [1, 2], true) && $r['outcome']['price'] === 70, 'empate: se sortea entre los empatados y paga la segunda oferta (igual)');

/* ---------------------------------------------------------- Relojes */
section('Subastas de reloj');
$g = new AuctionClockGame();
$st = ['stage' => 'clock', 't0' => 1000.0];
$pe = cfg($g, ['format' => 'english', 'group_size' => 3, 'value_min' => 0, 'value_max' => 100, 'step' => 5, 'tick_seconds' => 1, 'show_active' => 1]);
$t0 = 1000.0 + AuctionClockGame::LEAD;
$d = [2 => ['act' => ['limit' => 40]], 3 => ['act' => ['limit' => 60]]];
[$pl] = $g->validateAction(cx($pe, $m, $st, $d, $t0 + 3.5, [2, 3]), 1, 'act', []);
check($pl['price'] === 15, 'inglesa: el precio de retiro lo fija el servidor (paso 3 → 15)');
$d[1] = ['act' => $pl];
check(abs($g->wakeAt(cx($pe, $m, $st, $d, $t0 + 5, [2, 3])) - ($t0 + 8)) < 1e-6, 'inglesa: el motor se despierta cuando el agente debe retirarse (precio 40)');
$tl = AuctionClockGame::timeline(cx($pe, $m, $st, $d, $t0 + 8, [2, 3]), $t0 + 8);
check($tl['ended'] && $tl['winner'] === 3 && $tl['price'] === 40, 'inglesa: al quedar uno, gana y paga el precio del penúltimo retiro');
check(!AuctionClockGame::timeline(cx($pe, $m, $st, $d, $t0 + 7.9, [2, 3]), $t0 + 7.9)['ended'], 'inglesa: no termina antes del retiro');
$dCap = [2 => ['act' => ['limit' => 500]], 3 => ['act' => ['limit' => 500]]];
$cap = AuctionClockGame::timeline(cx($pe, $m, $st, $dCap, $t0 + 100, [2, 3]), $t0 + 100);
check($cap['ended'] && $cap['price'] === 100 && in_array($cap['winner'], [1, 2, 3], true), 'inglesa: al llegar al máximo se sortea entre los activos');
$dTie = [1 => ['act' => ['t' => $t0 + 1, 'price' => 5, 'tick' => 1]], 2 => ['act' => ['limit' => 50]], 3 => ['act' => ['limit' => 50]]];
$tie = AuctionClockGame::timeline(cx($pe, $m, $st, $dTie, $t0 + 20, [2, 3]), $t0 + 20);
check($tie['ended'] && in_array($tie['winner'], [2, 3], true) && $tie['price'] === 50, 'inglesa: si los dos últimos salen a la vez, se sortea y paga ese precio');
[, $e] = $g->validateAction(cx($pe, $m, $st, $d, $t0 + 9, [2, 3]), 1, 'act', []);
check($e !== null, 'inglesa: no se acepta una acción después del cierre');
$pd = cfg($g, ['format' => 'dutch', 'group_size' => 3, 'value_min' => 0, 'value_max' => 100, 'step' => 5, 'tick_seconds' => 1]);
$dd = [2 => ['act' => ['limit' => 40]], 3 => ['act' => ['limit' => 60]]];
[, $e] = $g->validateAction(cx($pd, $m, $st, $dd, $t0 - 1, [2, 3]), 1, 'act', []);
check($e !== null, 'holandesa: no se puede comprar antes de que arranque el reloj');
[$pl] = $g->validateAction(cx($pd, $m, $st, $dd, $t0 + 2.2, [2, 3]), 1, 'act', []);
$dd2 = $dd + [1 => ['act' => $pl]];
$tl = AuctionClockGame::timeline(cx($pd, $m, $st, $dd2, $t0 + 2.2, [2, 3]), $t0 + 2.2);
check($tl['ended'] && $tl['winner'] === 1 && $tl['price'] === 90, 'holandesa: compra el primero que acepta, al precio del reloj (90)');
$tl = AuctionClockGame::timeline(cx($pd, $m, $st, $dd, $t0 + 8, [2, 3]), $t0 + 8);
check($tl['winner'] === 3 && $tl['price'] === 60, 'holandesa: el agente compra al llegar a su precio límite (60)');
$none = AuctionClockGame::timeline(cx($pd, $m, $st, [], $t0 + 30, []), $t0 + 30);
check($none['ended'] && $none['winner'] === null, 'holandesa: sin compradores, el objeto no se vende al llegar al mínimo');
$r = $g->resolveGroup(cx($pd, $m, $st, [], $t0 + 30, []));
check(array_sum($r['payoffs']) === 0 && $r['outcome']['sold'] === false, 'holandesa: sin venta, nadie gana ni pierde');

/* ---------------------------------------------------- Doble subasta */
section('Doble subasta continua');
$g = new DoubleAuctionGame();
$eq = DoubleAuctionGame::equilibrium([1 => 'buyer', 2 => 'buyer', 3 => 'seller', 4 => 'seller'], [1 => [120, 80], 2 => [100, 60], 3 => [30, 70], 4 => [50, 90]]);
check($eq['q'] === 3 && $eq['lo'] === 70 && $eq['hi'] === 80 && $eq['surplus'] === 150, 'equilibrio competitivo: Q = 3, precio entre 70 y 80, excedente 150');
$pm = cfg($g, ['market_size' => 4, 'units' => 2, 'value_lo' => 60, 'value_hi' => 160, 'cost_lo' => 20, 'cost_hi' => 120, 'period_seconds' => 60, 'no_loss' => 1, 'bot_delay' => 5]);
$mm = [1 => 'buyer', 2 => 'seller', 3 => 'buyer', 4 => 'seller'];
$st = $g->initGroupState($pm, $mm) + ['t0' => 1000.0, 'ends_at' => 1060.0];
unset($st['ends_in']);
$c = cx($pm, $mm, $st, [], 1001.0, []);
$sched = DoubleAuctionGame::schedules($c);
check($sched[1][0] >= $sched[1][1] && $sched[2][0] <= $sched[2][1], 'valores decrecientes y costos crecientes por unidad');
check(DoubleAuctionGame::schedules($c) === $sched, 'valores reproducibles con la semilla');
$v1 = $sched[1][0];
[, $e] = $g->validateAction($c, 1, 'act1', ['op' => 'bid', 'price' => $v1 + 1]);
check($e !== null, 'sin pérdida: el comprador no puede ofrecer más que su valor');
[$pl] = $g->validateAction($c, 1, 'act1', ['op' => 'bid', 'price' => 10]);
$st1 = $g->applyAction($c->withDecision(1, 'act1', $pl), 1, 'act1', $pl);
check($st1['bid']['price'] === 10, 'la oferta de compra queda vigente');
$c1 = cx($pm, $mm, $st1, [1 => ['act1' => $pl]], 1002.0, []);
[, $e] = $g->validateAction($c1, 3, 'act1', ['op' => 'bid', 'price' => 10]);
check($e !== null, 'regla de mejora: una oferta de compra debe superar la vigente');
$c2s = $sched[2][0];
[$ask] = $g->validateAction($c1, 2, 'act1', ['op' => 'ask', 'price' => max($c2s, 11)]);
$st2 = $g->applyAction($c1->withDecision(2, 'act1', $ask), 2, 'act1', $ask);
$c2 = cx($pm, $mm, $st2, [1 => ['act1' => $pl], 2 => ['act1' => $ask]], 1003.0, []);
[$acc, $e] = $g->validateAction($c2, 1, 'act2', ['op' => 'accept']);
if ($e === null) {
    $st3 = $g->applyAction($c2->withDecision(1, 'act2', $acc), 1, 'act2', $acc);
    check(count($st3['trades']) === 1 && $st3['trades'][0]['price'] === $ask['price'] && $st3['bid'] === null && $st3['ask'] === null, 'aceptar cierra la operación al precio vigente y borra el libro');
    $c3 = cx($pm, $mm, $st3, [], 1100.0, []);
    $r = $g->resolveGroup($c3);
    check($r['payoffs'][1] === $v1 - $ask['price'] && $r['payoffs'][2] === $ask['price'] - $c2s, 'ganancias: valor − precio y precio − costo');
} else {
    check(false, 'aceptar la oferta vigente: ' . $e);
}
check($g->isGroupComplete(cx($pm, $mm, $st, [], 1060.0, [])), 'el período cierra al vencer el tiempo');
$cb = cx($pm, $mm, $st, [], 1006.0, [2, 4]);
$pend = array_column($g->pendingActions($cb), 0);
check(count(array_intersect($pend, [2, 4])) === 1, 'interviene un solo agente por turno');
check(abs($g->wakeAt(cx($pm, $mm, $st, [], 1001.0, [2, 4])) - 1005.0) < 1e-6, 'el motor se despierta en el turno del agente');

/* -------------------------------------------------------- Bertrand */
section('Competencia de precios');
$g = new BertrandGame();
$p = cfg($g, ['group_size' => 3, 'cost' => 0, 'p_min' => 2, 'p_max' => 100, 'demand' => 10]);
$r = $g->resolveGroup(cx($p, $m, ['stage' => 'done'], [1 => ['price' => ['price' => 30]], 2 => ['price' => ['price' => 30]], 3 => ['price' => ['price' => 50]]]));
check($r['payoffs'][1] == 150 && $r['payoffs'][2] == 150 && $r['payoffs'][3] == 0, 'empate en el precio mínimo: la demanda se reparte');
check(BertrandGame::nash(cfg($g, ['cost' => 10, 'p_min' => 2, 'p_max' => 100])) === 10, 'Nash: menor precio sin pérdida');

/* ---------------------------------------------------- Entrada al mercado */
section('Entrada al mercado');
$g = new MarketEntryGame();
$p = cfg($g, ['group_size' => 5, 'capacity_mode' => 'fixed', 'capacity' => 2, 'k' => 10, 'r' => 2]);
$m5 = [1 => 'player', 2 => 'player', 3 => 'player', 4 => 'player', 5 => 'player'];
$dec = [];
foreach ([1 => true, 2 => true, 3 => true, 4 => false, 5 => false] as $pid => $y) {
    $dec[$pid] = ['enter' => ['yes' => $y]];
}
$r = $g->resolveGroup(cx($p, $m5, ['stage' => 'done'], $dec));
check($r['payoffs'][1] === 8 && $r['payoffs'][4] === 10, 'entrar paga k + r(c − m) = 8; quedarse fuera, k = 10');
check(abs(MarketEntryGame::eqProb(3, 5) - 0.5) < 1e-9, 'equilibrio mixto: (c − 1)/(N − 1)');
$pr = cfg($g, ['group_size' => 5, 'capacity_mode' => 'random']);
$caps = [];
for ($k = 1; $k <= 20; $k++) {
    $caps[] = MarketEntryGame::capacity(new GroupContext($pr, $k, 1, $m5, [], [], 0.0, [], 7));
}
check(min($caps) >= 1 && max($caps) <= 4, 'capacidad sorteada entre 1 y N − 1');

/* ---------------------------------------------------- Precios */
section('Investigación de precios');
$cur = PriceResearchGame::psmCurves([
    ['too_cheap' => 10, 'cheap' => 20, 'expensive' => 40, 'too_expensive' => 50],
    ['too_cheap' => 20, 'cheap' => 30, 'expensive' => 50, 'too_expensive' => 60],
]);
$pts = $cur['points'];
check($pts['pmc'] !== null && $pts['opp'] !== null && $pts['ipp'] !== null && $pts['pme'] !== null, 'el medidor encuentra las cuatro intersecciones');
check($pts['pmc'] <= $pts['opp'] && $pts['opp'] <= $pts['pme'] && $pts['pmc'] <= $pts['ipp'] && $pts['ipp'] <= $pts['pme'], 'orden de los puntos: PMC ≤ OPP, IPP ≤ PME');
$g = new PriceResearchGame();
$p = cfg($g, ['method' => 'psm', 'price_min' => 0, 'price_max' => 400]);
[, $e] = $g->validateAction(cx($p, [1 => 'respondent'], ['stage' => 'answer']), 1, 'prices', ['too_cheap' => 50, 'cheap' => 40, 'expensive' => 80, 'too_expensive' => 90]);
check($e !== null, 'rechaza respuestas fuera de orden');
$p = cfg($g, ['method' => 'bdm', 'price_min' => 0, 'price_max' => 400, 'budget' => 400]);
$r = $g->resolveGroup(cx($p, [1 => 'respondent'], ['stage' => 'done'], [1 => ['wtp' => ['amount' => 200]]]));
$o = $r['outcome'];
check($o['bought'] === ($o['price'] <= 200) && $r['payoffs'][1] === 400 - ($o['bought'] ? $o['price'] : 0), 'BDM: compra si el precio sorteado no supera la DAP y paga el precio sorteado');
[, $e] = $g->validateConfig(['method' => 'bdm', 'price_max' => 500, 'budget' => 100]);
check(isset($e['budget']), 'BDM: el presupuesto debe cubrir el precio máximo');

/* ---------------------------------------------------- Marca, anclaje, encuadre */
section('Marca, anclaje y encuadre');
$g = new BrandPreferenceGame();
$p = cfg($g, ['brands' => "A\nB\nC", 'design' => 'within', 'scale' => '10']);
$c = cx($p, [1 => 'respondent'], ['stage' => 'rate']);
check($g->pendingActions($c) === [[1, 'blind']], 'intrasujeto: primero a ciegas');
$c = cx($p, [1 => 'respondent'], ['stage' => 'rate'], [1 => ['blind' => ['ratings' => [5, 6, 7], 'choice' => 3]]]);
check($g->pendingActions($c) === [[1, 'branded']], 'intrasujeto: luego con marca');
check($g->viewFor(cx($p, [1 => 'respondent'], ['stage' => 'rate']), 1)['labels'] === ['Muestra A', 'Muestra B', 'Muestra C'], 'a ciegas se muestran letras, no marcas');
[, $e] = $g->validateConfig(['brands' => "Solo una"]);
check(isset($e['brands']), 'exige entre 2 y 4 marcas');
$pb = cfg($g, ['brands' => "A\nB", 'design' => 'between']);
$conds = [];
for ($pid = 1; $pid <= 200; $pid++) {
    $conds[] = BrandPreferenceGame::condition(new GroupContext($pb, 1, 1, [$pid => 'respondent'], [], [], 0.0, [], 5), $pid);
}
$share = count(array_filter($conds, static fn ($x) => $x === 'blind')) / 200;
check($share > 0.35 && $share < 0.65, 'entre sujetos: asignación aleatoria cercana a la mitad (' . round($share * 100) . ' %)');
$g = new AnchoringGame();
$p = cfg($g, []);
check(count(AnchoringGame::items($p)) === 4, 'anclaje: las cuatro preguntas por defecto se leen bien');
[, $e] = $g->validateConfig(['items' => "Pregunta sin anclas | m"]);
check(isset($e['items']), 'anclaje: rechaza líneas mal formadas');
$rows = [];
foreach ([['low', 100], ['low', 120], ['high', 300], ['high', 340]] as $i => [$a, $est]) {
    $rows[] = ['excluded' => 0, 'n_items' => 1, 'estimate_1' => $est, 'anchor_1' => $a, 'anchor_value_1' => $a === 'low' ? 50 : 450];
}
$rep = $g->report($rows);
check($rep['kpis'][0]['value'] == 0.53, 'anclaje: índice = (320 − 110) / (450 − 50) = 0,53');
$g = new FramingGame();
$p = cfg($g, []);
[, $e] = $g->validateAction(cx($p, [1 => 'respondent'], ['stage' => 'answer']), 1, 'answers', ['risky' => 'safe']);
check($e !== null, 'encuadre: exige responder ambas situaciones');
[, $e] = $g->validateConfig(['risky' => '0', 'attribute' => '0']);
check(isset($e['risky']), 'encuadre: al menos una situación');

/* ------------------------------------------------- Partidas completas */
section('Partidas completas de los doce juegos nuevos');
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
    'auction_first_price' => [['group_size' => 3], 5, 'simple'],
    'auction_second_price' => [['group_size' => 3, 'feedback' => 'bids'], 5, 'simple'],
    'auction_english' => [['group_size' => 3, 'step' => 5, 'tick_seconds' => 1, 'show_active' => '1'], 4, 'clock'],
    'auction_dutch' => [['group_size' => 3, 'step' => 5, 'tick_seconds' => 1], 4, 'clock'],
    'double_auction' => [['market_size' => 6, 'units' => 2, 'period_seconds' => 60, 'bot_delay' => 2], 4, 'market'],
    'price_competition' => [['group_size' => 3], 5, 'simple'],
    'market_entry' => [['group_size' => 0, 'capacity_mode' => 'random'], 7, 'simple'],
    'price_sensitivity' => [[], 6, 'simple'],
    'willingness_to_pay' => [['budget' => 400], 6, 'simple'],
    'brand_preference' => [['design' => 'between'], 8, 'simple'],
    'anchoring_effect' => [[], 6, 'simple'],
    'framing_effect' => [['risky' => '1', 'attribute' => '1'], 8, 'simple'],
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
    if ($key === 'double_auction') {
        $trades = array_sum(array_map(static fn ($r) => (int) $r['market_trades'], array_filter($rows, static fn ($r) => $r['role'] === 'buyer')));
        check($trades > 0, "doble subasta: hubo operaciones ($trades registros de comprador)");
        $mk = $rows[0];
        check($mk['efficiency'] === null || ($mk['efficiency'] >= 0 && $mk['efficiency'] <= 100.0001), 'doble subasta: eficiencia entre 0 y 100 %');
        $sumPay = array_sum(array_column(array_filter($rows, static fn ($r) => $r['round'] === 1), 'payoff'));
        $surplus = 0;
        foreach (json_decode($db->value("SELECT state_json FROM rounds WHERE game_instance_id = ? AND round_no = 1", [$inst]), true)['groups'] as $gr) {
            foreach ($gr['outcome']['trades'] as $t) {
                $surplus += $t['value'] - $t['cost'];
            }
        }
        check(abs($sumPay - $surplus) < 0.01, 'doble subasta: la suma de ganancias es igual al excedente de las operaciones');
    }
}

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
