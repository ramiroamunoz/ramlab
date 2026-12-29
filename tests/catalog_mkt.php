<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.10 (preferencias declaradas y reveladas; mercado cultural): reglas, medidas y referencias
 * de cada juego, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/catalog_mkt.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\CulturalMarket\CulturalMarketGame;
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
/* ------------------------------------------------ Declarada frente a revelada (unidad) */
section('E-98 Preferencias declaradas frente a reveladas (lógica)');
$g = new PriceResearchGame();
$base = ['product' => 'Botella', 'description' => 'x', 'price_min' => 0, 'price_max' => 400, 'budget' => 400, 'real_product' => false, 'unit' => 'Bs'];
$ps = cfg($g, $base + ['method' => 'sr', 'order' => 'hyp_first']);
$m1 = [5 => 'respondent'];
$st = $g->initGroupState($ps, $m1);
check($g->pendingActions(cx($ps, $m1, $st)) === [[5, 'hyp']], 'primero la pregunta hipotética');
[$ok] = $g->validateAction(cx($ps, $m1, $st), 5, 'hyp', ['amount' => 150]);
check($ok === ['amount' => 150], 'acepta el monto hipotético');
[$bad] = $g->validateAction(cx($ps, $m1, $st), 5, 'hyp', ['amount' => 500]);
check($bad === null, 'rechaza montos fuera del rango');
$d = ['5:hyp' => ['amount' => 150]];
$st = $g->applyAction(cx($ps, $m1, $st, $d), 5, 'hyp', $ok);
check($st['stage'] === 'answer' && $g->pendingActions(cx($ps, $m1, $st, $d)) === [[5, 'wtp']], 'después la pregunta BDM');
$d['5:wtp'] = ['amount' => 100];
$st = $g->applyAction(cx($ps, $m1, $st, $d), 5, 'wtp', ['amount' => 100]);
check($g->isGroupComplete(cx($ps, $m1, $st, $d)), 'termina con las dos respuestas');
$r = $g->resolveGroup(cx($ps, $m1, $st, $d));
$o = $r['outcome'];
check($o['hyp'] === 150 && $o['wtp'] === 100 && $o['order'] === 'hyp_first' && $o['bought'] === ($o['price'] <= 100), 'el BDM usa solo la respuesta con consecuencias');
check($r['payoffs'][5] == 400 - ($o['bought'] ? $o['price'] : 0), 'pago: presupuesto menos el precio sorteado si compra');
$av = $g->analyticVariables(cx($ps, $m1, $st, $d), 5, $o);
check($av['wtp_hyp'] === 150 && $av['wtp'] === 100 && $av['hyp_ratio'] == 1.5 && $av['method'] === 'sr', 'variables: hipotética, BDM y cociente');
$pr = cfg($g, $base + ['method' => 'sr', 'order' => 'real_first']);
check($g->pendingActions(cx($pr, $m1, ['stage' => 'answer'])) === [[5, 'wtp']], 'con «BDM primero» empieza por la BDM');
$pz = cfg($g, $base + ['method' => 'sr', 'order' => 'random']);
$seen = [];
for ($i = 1; $i <= 30; $i++) {
    $seen[PriceResearchGame::orderOf(cx($pz, [$i => 'respondent'], ['stage' => 'answer']), $i)] = true;
}
check(count($seen) === 2, 'el orden al azar produce los dos órdenes');
[, $e] = $g->validateConfig(array_merge($base, ['method' => 'sr', 'order' => 'hyp_first', 'budget' => 100]));
check(isset($e['budget']), 'el presupuesto debe cubrir el precio máximo');
$pb = cfg($g, $base + ['method' => 'bdm']);
check($g->pendingActions(cx($pb, $m1, ['stage' => 'answer'])) === [[5, 'wtp']], 'el método BDM simple sigue igual');
$rep = $g->report([
    ['excluded' => 0, 'method' => 'sr', 'wtp' => 100, 'wtp_hyp' => 150, 'hyp_ratio' => 1.5, 'order' => 'hyp_first', 'bdm_price' => 50, 'bought' => 1, 'payoff' => 350],
    ['excluded' => 0, 'method' => 'sr', 'wtp' => 200, 'wtp_hyp' => 200, 'hyp_ratio' => 1.0, 'order' => 'real_first', 'bdm_price' => 300, 'bought' => 0, 'payoff' => 400],
    ['excluded' => 0, 'method' => 'sr', 'wtp' => 0, 'wtp_hyp' => 40, 'hyp_ratio' => null, 'order' => 'hyp_first', 'bdm_price' => 10, 'bought' => 0, 'payoff' => 400],
]);
check($rep['kpis'][1]['value'] === '1,25' && $rep['kpis'][2]['value'] === '66,7 %', 'informe: cociente mediano y porcentaje que declara más (' . $rep['kpis'][1]['value'] . ', ' . $rep['kpis'][2]['value'] . ')');
check(count($rep['charts'][0]['series']) === 2 && count($rep['charts'][1]['series'][0]['data']) === 3, 'curvas superpuestas y dispersión individual');
$b = $g->bot('typical');
$bh = $b->decide(cx($ps, $m1, ['stage' => 'answer']), 5, 'hyp', Prng::derive(4, 'b'))['amount'];
$bw = $b->decide(cx($ps, $m1, ['stage' => 'answer']), 5, 'wtp', Prng::derive(4, 'b'))['amount'];
check($bh > $bw, 'el agente típico declara más en la hipotética');
check(pub('stated_revealed')['no'] === 98 && pub('stated_revealed')['category'] === 'E', 'publicada como E-98');
check(str_contains(file_get_contents(dirname(__DIR__) . '/games/price_research/docs/ficha-stated_revealed.md'), '10.1023/A:1012791822804'), 'la ficha cita a List y Gallet (2001) con DOI');

/* ------------------------------------------------ Mercado cultural (unidad) */
section('C-49 Mercado cultural artificial (lógica)');
$g = new CulturalMarketGame();
check(count(CulturalMarketGame::ITEMS) === 16, 'dieciséis ideas');
check(CulturalMarketGame::gini([5, 5, 5, 5]) == 0.0 && CulturalMarketGame::gini([10, 0, 0, 0]) == 0.75, 'Gini: 0 con igualdad y (S−1)/S con todo en una idea');
$w1 = array_fill_keys(array_keys(CulturalMarketGame::ITEMS), 0);
$w2 = $w1;
$w1['i01'] = 10;
$w2['i02'] = 10;
check(CulturalMarketGame::unpredictability([$w1, $w2]) == round(2 / 16, 4) && CulturalMarketGame::unpredictability([$w1, $w1]) == 0.0, 'impredecibilidad: 0 si los mundos coinciden, máxima si difieren');
check(CulturalMarketGame::unpredictability([$w1]) === null, 'con un solo mundo no se calcula');
$pp = cfg($g, ['world_size' => 3, 'influence' => true, 'display' => 'ranked', 'max_support' => 3]);
$m = [1 => 'consumer', 2 => 'consumer', 3 => 'consumer'];
$st = $g->initGroupState($pp, $m);
check(count($g->pendingActions(cx($pp, $m, $st))) === 3, 'todos eligen a la vez');
[$bad] = $g->validateAction(cx($pp, $m, $st), 1, 'choose', ['supports' => ['i01', 'i02', 'i03', 'i04']]);
check($bad === null, 'no admite más apoyos que el máximo');
[$bad] = $g->validateAction(cx($pp, $m, $st), 1, 'choose', ['supports' => []]);
check($bad === null, 'exige al menos un apoyo');
[$ok] = $g->validateAction(cx($pp, $m, $st), 1, 'choose', ['supports' => ['i05', 'i02'], 'opened' => ['i05', 'zz']]);
check($ok === ['supports' => ['i02', 'i05'], 'opened' => ['i05']], 'normaliza los apoyos y descarta códigos inválidos');
$d = ['1:choose' => $ok];
$st = $g->applyAction(cx($pp, $m, $st, $d), 1, 'choose', $ok);
check($st['counts']['i02'] === 1 && $st['arrivals'][0]['leader_count'] === 0, 'suma los apoyos y registra la llegada');
check(array_slice(CulturalMarketGame::orderFor(cx($pp, $m, $st), 2), 0, 2) == ['i02', 'i05'] || array_slice(CulturalMarketGame::orderFor(cx($pp, $m, $st), 2), 0, 2) == ['i05', 'i02'], 'con orden por apoyos, las ideas apoyadas van primero');
$v = $g->viewFor(cx($pp, $m, $st), 2);
check($v['counts']['i05'] === 1, 'con influencia se ven los apoyos');
$pi = cfg($g, ['world_size' => 3, 'influence' => false, 'display' => 'ranked', 'max_support' => 3]);
check(!isset($g->viewFor(cx($pi, $m, $st), 2)['counts']), 'sin influencia no se ven los apoyos');
$d['2:choose'] = ['supports' => ['i05'], 'opened' => []];
$st = $g->applyAction(cx($pp, $m, $st, $d), 2, 'choose', $d['2:choose']);
$d['3:choose'] = ['supports' => ['i09'], 'opened' => []];
$st = $g->applyAction(cx($pp, $m, $st, $d), 3, 'choose', $d['3:choose']);
check($g->isGroupComplete(cx($pp, $m, $st, $d)), 'el mundo termina cuando todos eligieron');
$r = $g->resolveGroup(cx($pp, $m, $st, $d));
$a2 = $g->analyticVariables(cx($pp, $m, $st, $d), 2, $r['outcome']);
$a3 = $g->analyticVariables(cx($pp, $m, $st, $d), 3, $r['outcome']);
check($a2['arrival'] === 2 && $a2['chose_leader'] === 1 && $a2['leader_count'] === 1, 'la segunda persona apoyó una de las líderes');
check($a3['arrival'] === 3 && $a3['chose_leader'] === 0 && $a3['leader_count'] === 2, 'la tercera no apoyó a la líder (i05 con 2)');
check(str_starts_with($a2['world'], 'S-'), 'identificador del mundo con su condición');
$rep = $g->report([
    ['excluded' => 0, 'condition' => 'base', 'world' => 'S-1', 'influence' => 1, 'supports' => 'i01;i02', 'n_supported' => 2, 'n_opened' => 2, 'chose_leader' => null],
    ['excluded' => 0, 'condition' => 'base', 'world' => 'S-1', 'influence' => 1, 'supports' => 'i01', 'n_supported' => 1, 'n_opened' => 1, 'chose_leader' => 1],
    ['excluded' => 0, 'condition' => 'base', 'world' => 'S-2', 'influence' => 1, 'supports' => 'i03', 'n_supported' => 1, 'n_opened' => 1, 'chose_leader' => null],
    ['excluded' => 0, 'condition' => 'ctl', 'world' => 'I-3', 'influence' => 0, 'supports' => 'i04;i05', 'n_supported' => 2, 'n_opened' => 4, 'chose_leader' => 0],
]);
check($rep['kpis'][2]['value'] !== '—' && count($rep['charts'][0]['series']) === 3, 'informe: tres mundos y la impredecibilidad entre los dos con influencia');
check(pub('cultural_market')['no'] === 49 && pub('cultural_market')['also'] === [94], 'publicada como C-49 (también E-94)');
check(str_contains(file_get_contents(dirname(__DIR__) . '/games/cultural_market/docs/ficha-cultural_market.md'), '10.1126/science.1121066'), 'la ficha cita a Salganik, Dodds y Watts (2006) con DOI');

/* ------------------------------------------------ Correcciones 0.16.1 */
section('Van Westendorp: regla de orden y mensaje');
$gp = new PriceResearchGame();
$pv = cfg($gp, ['product' => 'Botella', 'description' => 'x', 'price_min' => 0, 'price_max' => 400, 'budget' => 400, 'real_product' => false, 'unit' => 'Bs', 'method' => 'psm']);
[$ok] = $gp->validateAction(cx($pv, [5 => 'respondent'], ['stage' => 'answer']), 5, 'prices', ['too_cheap' => 20, 'cheap' => 20, 'expensive' => 50, 'too_expensive' => 50]);
check($ok !== null, 'acepta precios iguales entre preguntas vecinas');
[$bad, $msg] = $gp->validateAction(cx($pv, [5 => 'respondent'], ['stage' => 'answer']), 5, 'prices', ['too_cheap' => 30, 'cheap' => 30, 'expensive' => 30, 'too_expensive' => 30]);
check($bad === null && str_contains((string) $msg, 'tiene que ser menor que «demasiado caro»'), 'rechaza cuatro precios iguales y el mensaje explica por qué');
[$bad] = $gp->validateAction(cx($pv, [5 => 'respondent'], ['stage' => 'answer']), 5, 'prices', ['too_cheap' => 30, 'cheap' => 20, 'expensive' => 40, 'too_expensive' => 50]);
check($bad === null, 'rechaza precios fuera de orden');
$js = file_get_contents(dirname(__DIR__) . '/public/assets/js/core/play.js');
$i = strpos($js, "toast((r.data && r.data.error)");
check($i !== false && !str_contains(substr($js, $i, 400), "renderedKey = ''"), 'tras un error de validación no se fuerza el redibujo del formulario');
check(str_contains(file_get_contents(dirname(__DIR__) . '/games/consumer/assets/consumer.js'), "addEventListener('pointerup', upd)"), 'el control de reparto acepta 50/50 con un toque');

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

[$exp, $sid, $h, $inst] = $mk('stated_revealed', $base + ['method' => 'sr', 'order' => 'hyp_first'], 2, 1, 'individual');
foreach ($h as $p) {
    $engine->submit($p, 'hyp', ['amount' => 180], null, 4000);
    $engine->submit($p, 'wtp', ['amount' => 120], null, 4000);
}
$rows = $engine->analyticRows($exp);
check(count($rows) === 2 && $rows[0]['wtp_hyp'] === 180 && $rows[0]['wtp'] === 120 && $rows[0]['hyp_ratio'] == 1.5, 'partidas de declarada y revelada registradas');

[$exp, $sid, $h, $inst] = $mk('cultural_market', ['world_size' => 4, 'influence' => true, 'display' => 'ranked', 'max_support' => 3], 4);
$s0 = $engine->participantState($h[0]);
check(count($s0['view']['items']) === 16 && isset($s0['view']['counts']), 'cada persona ve las 16 ideas y los apoyos');
$engine->submit($h[0], 'choose', ['supports' => ['i04', 'i07'], 'opened' => ['i04']], null, 9000);
$s1 = $engine->participantState($h[1]);
check($s1['view']['counts']['i04'] === 1 && $s1['view']['items'][0]['code'] === 'i04' || $s1['view']['items'][0]['code'] === 'i07', 'la siguiente persona ve los apoyos ya registrados, ordenados');
foreach (array_slice($h, 1) as $p) {
    $engine->submit($p, 'choose', ['supports' => ['i04'], 'opened' => []], null, 6000);
}
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'el mundo termina');
$rows = $engine->analyticRows($exp);
$byArr = array_column($rows, 'chose_leader', 'arrival');
check(count($rows) === 4 && $byArr[2] === 1 && $byArr[1] === null, 'orden de llegada y apoyo a la líder con datos reales');
check($g->report($rows)['kpis'][0]['value'] !== '—', 'el informe calcula el Gini con datos reales');

[$exp, $sid, $h, $inst] = $mk('cultural_market', ['world_size' => 6, 'influence' => true, 'display' => 'grid', 'max_support' => 2], 1, 1, 'individual');
$s = $engine->participantState($h[0]);
check(array_sum($s['view']['counts']) > 0, 'en la modalidad individual los agentes completan el mundo y deciden antes');
$engine->submit($h[0], 'choose', ['supports' => ['i01'], 'opened' => []], null, 5000);
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'el mundo con agentes termina');

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
