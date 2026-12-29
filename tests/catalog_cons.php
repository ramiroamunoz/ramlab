<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.9 (sobrecarga de opciones y escasez): reglas, medidas y referencias
 * de cada juego, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/catalog_cons.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\ChoiceOverload\ChoiceOverloadGame;
use RamLab\Games\Scarcity\ScarcityGame;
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
/* ------------------------------------------------ Nombres reservados */
section('Variables de juego sin choque con columnas del motor');
$reserved = ['session', 'participant', 'is_bot', 'bot_profile', 'condition', 'game', 'round', 'group', 'role', 'excluded', 'payoff', 'decision_origin', 'rt_ms'];
$clash = [];
foreach (glob(dirname(__DIR__) . '/games/*/manifest.json') as $mf) {
    foreach (json_decode(file_get_contents($mf), true)['variables'] ?? [] as $var) {
        if (in_array($var['code'], $reserved, true) && $var['code'] !== 'role') {
            $clash[] = basename(dirname($mf)) . ':' . $var['code'];
        }
    }
}
check($clash === [], 'ningún juego declara una variable con el nombre de una columna del motor (' . implode(', ', $clash) . ')');

/* ------------------------------------------------ Sobrecarga de opciones (unidad) */
section('C-52 Paradoja de la elección (lógica)');
$g = new ChoiceOverloadGame();
check(count(ChoiceOverloadGame::catalog()) === 30, 'el surtido extenso tiene 30 bombones');
$m1 = [7 => 'chooser'];
$ps = cfg($g, ['condition' => 'small', 'cash' => 35, 'currency' => 'Bs']);
$pl = cfg($g, ['condition' => 'large', 'cash' => 35, 'currency' => 'Bs']);
$small = ChoiceOverloadGame::optionsFor(cx($ps, $m1, []), 7);
check(count($small) === 6 && count(array_unique($small)) === 6, 'el surtido limitado tiene 6 bombones distintos');
check(count(array_unique(array_map(static fn ($c) => substr($c, 2), $small))) === 6, 'en el surtido limitado no se repite el relleno');
$cc = array_count_values(array_map(static fn ($c) => $c[0], $small));
check($cc === ['a' => 2, 'l' => 2, 'w' => 2] || (count($cc) === 3 && max($cc) === 2), 'dos bombones de cada cobertura');
check(count(ChoiceOverloadGame::optionsFor(cx($pl, $m1, []), 7)) === 30, 'el surtido extenso muestra los 30');
check(ChoiceOverloadGame::optionsFor(cx($ps, $m1, []), 7) === $small, 'el surtido es reproducible con la misma semilla');
$pr = cfg($g, ['condition' => 'random', 'cash' => 35, 'currency' => 'Bs']);
$seen = [];
for ($i = 1; $i <= 40; $i++) {
    $seen[ChoiceOverloadGame::conditionOf(cx($pr, [$i => 'chooser'], []), $i)] = true;
}
check(count($seen) === 2, 'la asignación al azar produce ambas condiciones');
$st = $g->initGroupState($ps, $m1);
check($g->pendingActions(cx($ps, $m1, $st)) === [[7, 'choose']], 'empieza por la elección');
$big = ChoiceOverloadGame::optionsFor(cx($pl, $m1, []), 7);
$outside = array_values(array_diff($big, $small))[0];
[$bad] = $g->validateAction(cx($ps, $m1, $st), 7, 'choose', ['choice' => $outside]);
check($bad === null, 'no acepta un bombón que no estaba en su surtido');
[$ok] = $g->validateAction(cx($ps, $m1, $st), 7, 'choose', ['choice' => $small[2]]);
check($ok !== null, 'acepta un bombón de su surtido');
$st = $g->applyAction(cx($ps, $m1, $st), 7, 'choose', $ok);
check($st['stage'] === 'process', 'luego valora el proceso');
[$bad] = $g->validateAction(cx($ps, $m1, $st), 7, 'process', ['enjoyment' => 8, 'difficulty' => 3, 'frustration' => 2]);
check($bad === null, 'las escalas van de 1 a 7');
$st = $g->applyAction(cx($ps, $m1, $st), 7, 'process', ['enjoyment' => 5, 'difficulty' => 2, 'frustration' => 1]);
[$bad] = $g->validateAction(cx($ps, $m1, $st), 7, 'after', ['satisfaction' => 6, 'regret' => 2]);
check($bad === null, 'exige elegir la compensación');
$st = $g->applyAction(cx($ps, $m1, $st), 7, 'after', ['satisfaction' => 6, 'regret' => 2, 'take' => 'product']);
$d = ['7:choose' => $ok, '7:process' => ['enjoyment' => 5, 'difficulty' => 2, 'frustration' => 1], '7:after' => ['satisfaction' => 6, 'regret' => 2, 'take' => 'product']];
check($g->isGroupComplete(cx($ps, $m1, $st, $d)), 'termina tras las tres pantallas');
$r = $g->resolveGroup(cx($ps, $m1, $st, $d));
$av = $g->analyticVariables(cx($ps, $m1, $st, $d), 7, $r['outcome']);
check($av['assortment'] === 'small' && $av['n_options'] === 6 && $av['took_product'] === 1 && $av['satisfaction'] === 6 && $av['difficulty'] === 2, 'variables analíticas');
$rep = $g->report([
    ['excluded' => 0, 'assortment' => 'small', 'took_product' => 1, 'enjoyment' => 5, 'difficulty' => 2, 'frustration' => 1, 'satisfaction' => 6, 'regret' => 2],
    ['excluded' => 0, 'assortment' => 'large', 'took_product' => 0, 'enjoyment' => 6, 'difficulty' => 5, 'frustration' => 4, 'satisfaction' => 4, 'regret' => 5],
    ['excluded' => 0, 'assortment' => 'large', 'took_product' => 1, 'enjoyment' => 6, 'difficulty' => 5, 'frustration' => 4, 'satisfaction' => 5, 'regret' => 5],
]);
check($rep['kpis'][0]['value'] === '100 %' && $rep['kpis'][1]['value'] === '50 %' && $rep['charts'][0]['series'][1]['data'][3] == 4.5, 'informe por surtido');
$b = $g->bot('overloaded');
check($b->decide(cx($pl, $m1, []), 7, 'after', Prng::derive(1, 'b'))['take'] === 'cash', 'el agente abrumado prefiere dinero con 30 opciones');
check(str_contains(file_get_contents(dirname(__DIR__) . '/games/choice_overload/docs/ficha-choice_overload.md'), '10.1086/651235'), 'la ficha cita el metaanálisis de Scheibehenne et al. (2010)');
check(pub('choice_overload')['no'] === 52, 'publicada como C-52');

/* ------------------------------------------------ Escasez (unidad) */
section('C-53 Efecto de escasez (lógica)');
$g = new ScarcityGame();
$m1 = [3 => 'rater'];
$pp = static fn (string $c) => cfg($g, ['condition' => $c, 'currency' => 'Bs']);
$v = $g->viewFor(cx($pp('drop_demand'), $m1, ['stage' => 'rate']), 3);
check($v['start'] === 10 && $v['end'] === 2 && $v['cause'] === 'demand', 'escasez por demanda: de 10 a 2');
$v = $g->viewFor(cx($pp('drop_accident'), $m1, ['stage' => 'rate']), 3);
check($v['cause'] === 'accident', 'escasez por accidente');
$v = $g->viewFor(cx($pp('abundant'), $m1, ['stage' => 'rate']), 3);
check($v['start'] === 10 && $v['end'] === 10 && $v['cause'] === null, 'abundancia constante: 10');
$seen = [];
for ($i = 1; $i <= 60; $i++) {
    $seen[ScarcityGame::conditionOf(cx($pp('random'), [$i => 'rater'], []), $i)] = true;
}
check(count($seen) === 4, 'la asignación al azar usa las cuatro condiciones');
[$bad] = $g->validateAction(cx($pp('scarce'), $m1, ['stage' => 'rate']), 3, 'rate', ['desire' => 5, 'attractive' => 0, 'price' => 3]);
check($bad === null, 'rechaza escalas fuera de rango');
[$bad] = $g->validateAction(cx($pp('scarce'), $m1, ['stage' => 'rate']), 3, 'rate', ['desire' => 5, 'attractive' => 5, 'price' => -1]);
check($bad === null, 'rechaza precios negativos');
[$ok] = $g->validateAction(cx($pp('scarce'), $m1, ['stage' => 'rate']), 3, 'rate', ['desire' => 6, 'attractive' => 5, 'price' => '4.5']);
check($ok === ['desire' => 6, 'attractive' => 5, 'price' => 4.5], 'acepta una valoración válida');
$st = $g->applyAction(cx($pp('scarce'), $m1, ['stage' => 'rate']), 3, 'rate', $ok);
$r = $g->resolveGroup(cx($pp('scarce'), $m1, $st, ['3:rate' => $ok]));
$av = $g->analyticVariables(cx($pp('scarce'), $m1, $st), 3, $r['outcome']);
check($av === ['supply' => 'scarce', 'final_count' => 2, 'desire' => 6, 'attractive' => 5, 'price' => 4.5], 'variables analíticas');
$rep = $g->report([
    ['excluded' => 0, 'supply' => 'scarce', 'desire' => 6, 'attractive' => 5, 'price' => 4],
    ['excluded' => 0, 'supply' => 'abundant', 'desire' => 4, 'attractive' => 4, 'price' => 3],
    ['excluded' => 0, 'supply' => 'drop_demand', 'desire' => 7, 'attractive' => 6, 'price' => 5],
]);
check($rep['kpis'][0]['value'] === '2' && $rep['charts'][0]['series'][0]['data'] === [4.0, 6.0, 7.0, null], 'informe: diferencia de deseo y medias por condición');
check(pub('scarcity')['no'] === 53, 'publicada como C-53');
check(str_contains(file_get_contents(dirname(__DIR__) . '/games/scarcity/docs/ficha-scarcity.md'), '10.1037/0022-3514.32.5.906'), 'la ficha cita a Worchel, Lee y Adewole (1975) con DOI');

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

[$exp, $sid, $h, $inst] = $mk('choice_overload', ['condition' => 'random', 'cash' => 35, 'currency' => 'Bs'], 2, 1, 'individual');
foreach ($h as $p) {
    $s = $engine->participantState($p);
    $engine->submit($p, 'choose', ['choice' => $s['view']['options'][0]['code']], null, 9000);
    $engine->submit($p, 'process', ['enjoyment' => 5, 'difficulty' => 3, 'frustration' => 2], null, 5000);
    $engine->submit($p, 'after', ['satisfaction' => 6, 'regret' => 2, 'take' => 'cash'], null, 5000);
}
$rows = $engine->analyticRows($exp);
check(count($rows) === 2 && $rows[0]['took_product'] === 0 && in_array($rows[0]['n_options'], [6, 30], true), 'partidas de sobrecarga de opciones registradas');

[$exp, $sid, $h, $inst] = $mk('scarcity', ['condition' => 'random', 'currency' => 'Bs'], 3, 1, 'individual');
foreach ($h as $p) {
    $engine->submit($p, 'rate', ['desire' => 5, 'attractive' => 4, 'price' => 3], null, 7000);
}
$rows = $engine->analyticRows($exp);
check(count($rows) === 3 && $rows[0]['desire'] === 5 && isset(ScarcityGame::CONDITIONS[$rows[0]['supply']]), 'partidas de escasez registradas');
check(count($g->report($rows)['charts'][0]['labels']) === 4, 'el informe de escasez se genera con datos reales');

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
