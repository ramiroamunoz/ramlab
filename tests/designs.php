<?php
declare(strict_types=1);

/**
 * Pruebas de la biblioteca de diseños (Fase 7.11): cada diseño es válido, crea un experimento con sus
 * condiciones a través de los servicios normales y puede jugarse de punta a punta.
 * Uso (solo desarrollo): php tests/designs.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\Registry;
use RamLab\Services\ConditionService;
use RamLab\Services\DesignLibrary;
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

section('Archivos de diseño');
$designs = DesignLibrary::all();
check(count($designs) >= 10, 'hay al menos 10 diseños (' . count($designs) . ')');
check(count(array_unique(array_column($designs, 'key'))) === count($designs), 'las claves de diseño son únicas');
foreach ($designs as $d) {
    $k = $d['key'];
    $ok = isset($d['title'], $d['question'], $d['summary'], $d['expected'], $d['minimum'], $d['references']) && count($d['conditions']) >= 2;
    check($ok, "$k: tiene título, pregunta, resumen, resultado esperado, tamaño recomendado y al menos dos condiciones");
    $codes = array_column($d['conditions'], 'code');
    check(count(array_unique($codes)) === count($codes) && !array_filter($codes, static fn ($c) => !preg_match('/^[a-z][a-z0-9_]{0,29}$/', $c)), "$k: códigos de condición válidos y distintos");
    $refs = implode(' ', $d['references']);
    check($d['references'] !== [] && preg_match('/\(\d{4}\)\./', $refs) === 1, "$k: referencias en formato APA");
    $cites = preg_match_all('/([A-ZÁÉÍÓÚ][\p{L}\-]+)\s*\((\d{4})\)/u', $d['expected'], $mm, PREG_SET_ORDER);
    $all = true;
    foreach ($mm as $m) {
        $all = $all && str_contains($refs, $m[1]) && str_contains($refs, '(' . $m[2] . ')');
    }
    check($cites > 0 && $all, "$k: cada obra citada en «qué se espera» figura en las referencias");
}

section('Creación de experimentos desde cada diseño');
$cfg = ['host' => 'localhost', 'port' => 3306, 'name' => 'ramlab_test', 'user' => 'ramlab', 'pass' => 'ramlab'];
$adm = new PDO('mysql:host=localhost', 'ramlab', 'ramlab');
$adm->exec('DROP DATABASE IF EXISTS ramlab_test');
$adm->exec('CREATE DATABASE ramlab_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$db = new Database($cfg);
App::setDb($db);
(new Migrator($db, $root . '/database/migrations'))->migrate();
Seeder::run($db);
Registry::sync($db);
$uid = $db->insert('users', ['name' => 'T', 'email' => 't@t.bo', 'password_hash' => 'x', 'created_at' => $db->now()]);
$lib = new DesignLibrary($db);
check(count($lib->catalog()) === count($designs), 'todos los diseños apuntan a juegos habilitados');
$made = [];
foreach ($designs as $d) {
    $k = $d['key'];
    $manifest = Registry::manifest((string) $db->value('SELECT module_key FROM games WHERE game_key = ?', [$d['game']]));
    $unknown = [];
    foreach (array_merge([$d['params'] ?? []], array_column($d['conditions'], 'params')) as $ps) {
        foreach (array_keys($ps ?? []) as $p) {
            if (!isset($manifest['parameters'][$p])) {
                $unknown[] = $p;
            }
        }
    }
    check($unknown === [], "$k: todos los parámetros existen en el juego (" . implode(', ', $unknown) . ')');
    [$id, $err] = $lib->instantiate($k, $uid, false);
    check($id !== null, "$k: crea el experimento sin errores " . json_encode($err, JSON_UNESCAPED_UNICODE));
    if (!$id) {
        continue;
    }
    $made[$k] = $id;
    $conds = (new ConditionService($db))->all($id);
    check(array_column($conds, 'code') === array_column($d['conditions'], 'code'), "$k: condiciones creadas en orden, la primera reemplaza a la base");
    $ctx = (new ConditionService($db))->context($id);
    $okParams = true;
    foreach ($d['conditions'] as $i => $c) {
        $eff = array_replace($ctx['base'], $conds[$i]['overrides']);
        foreach ($c['params'] ?? [] as $p => $v) {
            $okParams = $okParams && (is_bool($v) ? (bool) $eff[$p] === $v : (string) $eff[$p] === (string) $v);
        }
    }
    check($okParams, "$k: cada condición tiene sus parámetros efectivos");
    check(array_sum(array_map(static fn ($c) => count($c['overrides']), array_slice($conds, 1))) > 0, "$k: las condiciones difieren de la primera");
    $e = $db->one('SELECT * FROM experiments WHERE id = ?', [$id]);
    check($e['status'] === 'draft' && $e['purpose'] === 'teaching' && str_contains((string) $e['description'], $d['title']), "$k: borrador de docencia con descripción del diseño");
}

section('Título propio y diseño inexistente');
[$id] = $lib->instantiate('ultimatum_vs_dictator', $uid, false, 'Mi clase de los martes');
check($db->value('SELECT title FROM experiments WHERE id = ?', [$id]) === 'Mi clase de los martes', 'acepta un título propio');
try {
    $lib->instantiate('no_existe', $uid, false);
    check(false, 'un diseño inexistente da 404');
} catch (RamLab\Core\HttpException $e) {
    check($e->getCode() === 404 || str_contains($e->getMessage(), 'no encontrado'), 'un diseño inexistente da 404');
}

section('Un diseño inválido no deja experimentos a medias');
$bad = DesignLibrary::dir() . '/99_prueba_invalida.json';
file_put_contents($bad, json_encode(['key' => 'prueba_invalida', 'order' => 99, 'title' => 'X', 'game' => 'ultimatum', 'question' => 'x', 'summary' => 'x', 'expected' => 'x', 'minimum' => 'x', 'references' => ['x'],
    'engine' => ['rounds' => 1, 'modality' => 'pairs'], 'params' => [], 'conditions' => [['code' => 'a', 'title' => 'A', 'params' => []], ['code' => 'b', 'title' => 'B', 'params' => ['endowment' => -5]]]]));
$before = (int) $db->value('SELECT COUNT(*) FROM experiments');
[$id, $err] = $lib->instantiate('prueba_invalida', $uid, false);
unlink($bad);
check($id === null && isset($err['design']) && (int) $db->value('SELECT COUNT(*) FROM experiments') === $before, 'si una condición es inválida, se informa y el borrador se descarta');

section('Diseños de los docentes');
$uid2 = $db->insert('users', ['name' => 'Otra Docente', 'email' => 'o@t.bo', 'password_hash' => 'x', 'created_at' => $db->now()]);
$src = $made['public_goods_punishment'];
$db->run("UPDATE experiment_games SET params_json = JSON_SET(params_json, '$.engine.bot_mix', JSON_OBJECT('conditional', 3, 'free_rider', 1)) WHERE experiment_id = ?", [$src]);
[$bad, $err] = $lib->saveFromExperiment($src, $uid, ['title' => 'Mi diseño', 'question' => 'corta']);
check($bad === null && isset($err['question']), 'exige una pregunta de al menos 10 caracteres');
[$udId, $err] = $lib->saveFromExperiment($src, $uid, ['title' => 'Castigo en mi clase', 'question' => '¿Sostiene el castigo la cooperación en mi curso?', 'summary' => 'Versión de clase', 'references' => "Fehr, E., & Gächter, S. (2000). Cooperation and punishment in public goods experiments.\n\n", 'visibility' => 'private']);
check($udId !== null, 'guarda un experimento propio como diseño');
$mine = $lib->userDesigns($uid);
check(count($mine) === 1 && $mine[0]['key'] === "u$udId" && $mine[0]['visibility'] === 'private' && count($mine[0]['references']) === 1, 'aparece entre los diseños propios, privado, con sus referencias');
check($lib->userDesigns($uid2) === [], 'un diseño privado no lo ve otro docente');
try {
    $lib->userDesign("u$udId", $uid2);
    check(false, 'otro docente no puede abrir un diseño privado');
} catch (RamLab\Core\HttpException $e) {
    check(true, 'otro docente no puede abrir un diseño privado');
}
check($lib->userDesign("u$udId", $uid2, true)['id'] === $udId, 'el administrador sí puede abrirlo');
$lib->setVisibility($udId, 'shared');
$seen = $lib->userDesigns($uid2);
check(count($seen) === 1 && $seen[0]['author'] === 'T', 'al compartirlo, otro docente lo ve con su autor');
$ud = $lib->userDesign("u$udId", $uid2);
check(array_column($ud['conditions'], 'code') === ['no_punishment', 'punishment'] && $ud['engine']['rounds'] === 10 && $ud['engine']['bot_mix'] === ['conditional' => 3, 'free_rider' => 1], 'conserva condiciones, rondas y población de agentes');
[$copy, $err] = $lib->instantiateDesign($ud, $uid2, false);
check($copy !== null, 'otro docente crea un experimento con el diseño compartido ' . json_encode($err, JSON_UNESCAPED_UNICODE));
$lib->countUse($udId);
check((int) $db->value('SELECT uses FROM user_designs WHERE id = ?', [$udId]) === 1, 'se cuenta el uso');
$cs = (new ConditionService($db))->all($copy);
$orig = (new ConditionService($db))->all($src);
check(array_column($cs, 'code') === array_column($orig, 'code') && array_column($cs, 'overrides') == array_column($orig, 'overrides'), 'la copia tiene las mismas condiciones y diferencias que el original');
$pc = json_decode((string) $db->value('SELECT params_json FROM experiment_games WHERE experiment_id = ?', [$copy]), true);
$po = json_decode((string) $db->value('SELECT params_json FROM experiment_games WHERE experiment_id = ?', [$src]), true);
check($pc['game'] == $po['game'] && $pc['engine']['rounds'] === 10 && $pc['engine']['bot_mix'] === ['conditional' => 3, 'free_rider' => 1], 'y los mismos parámetros del juego y del motor');
check((int) $db->value('SELECT owner_id FROM experiments WHERE id = ?', [$copy]) === $uid2 && str_contains((string) $db->value('SELECT description FROM experiments WHERE id = ?', [$copy]), 'compartido por T'), 'la copia pertenece a quien la creó y cita al autor del diseño');
$lib->deleteUserDesign($udId);
check($lib->userDesigns($uid) === [] && $db->value('SELECT id FROM experiments WHERE id = ?', [$copy]), 'eliminar el diseño no afecta a los experimentos creados con él');

section('Partida completa desde un diseño');
$engine = new Engine($db);
$exp = $made['ultimatum_vs_dictator'];
$sid = (new SessionService($db))->open($exp, $uid, null, 60);
$code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]);
$hs = [];
for ($i = 0; $i < 8; $i++) {
    $j = (new SessionService($db))->join($code);
    (new SessionService($db))->confirm($j['participant']);
    $hs[] = $j['participant'];
}
$engine->start($sid);
foreach ($hs as $p) {
    $st = $engine->participantState($p);
    foreach ($st['view']['pending'] ?? [] as $t) {
        $engine->submit($p, $t, $t === 'offer' ? ['offer' => 30] : ['accept' => true], null, 2000);
    }
}
foreach ($hs as $p) {
    $st = $engine->participantState($p);
    foreach ($st['view']['pending'] ?? [] as $t) {
        $engine->submit($p, $t, $t === 'offer' ? ['offer' => 30] : ['accept' => true], null, 2000);
    }
}
$byCond = $db->all('SELECT ec.code, COUNT(*) n FROM participants p JOIN experiment_conditions ec ON ec.id = p.condition_id WHERE p.session_id = ? AND p.is_bot = 0 GROUP BY ec.code', [$sid]);
check(count($byCond) === 2 && array_sum(array_column($byCond, 'n')) === 8, 'los participantes se reparten entre las dos condiciones del diseño');
check($db->value('SELECT status FROM game_instances WHERE session_id = ?', [$sid]) === 'finished', 'la partida termina con ambas condiciones');
$rows = $engine->analyticRows($exp);
$conds = array_unique(array_column($rows, 'condition'));
sort($conds);
check($conds === ['dictator', 'ultimatum'], 'las filas analíticas identifican la condición del diseño');

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
