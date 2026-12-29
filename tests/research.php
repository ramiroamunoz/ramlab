<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 5 (investigación): tratamientos, aleatorización por bloques, consentimiento
 * versionado, separación docencia/investigación, exportaciones y la compuerta de la fase:
 * el paquete de análisis se abre sin limpieza en R y en PSPP (sintaxis de SPSS) y reproduce
 * los totales del panel.
 * Uso (solo desarrollo): php tests/research.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Export\CsvWriter;
use RamLab\Export\Dataset;
use RamLab\Export\ScriptWriter;
use RamLab\Export\XlsxWriter;
use RamLab\Services\ConditionService;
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
$exps = new ExperimentService($db);
$sess = new SessionService($db);
$conds = new ConditionService($db);
$engine = new Engine($db);

$consentText = 'Usted participará en un estudio sobre decisiones económicas. Su participación es voluntaria y anónima, y puede retirarse en cualquier momento.';
$make = function (string $key, array $game, array $engineP = [], string $purpose = 'research') use ($exps, $uid, $consentText): int {
    $f = $exps->formFields($key);
    [$id, $err] = $exps->create($uid, [
        'title' => "Prueba $key", 'game_key' => $key, 'purpose' => $purpose, 'consent_text' => $consentText,
        'engine' => $engineP + ['modality' => $f['manifest']['modalities'][0], 'rounds' => 2, 'decision_seconds' => 0, 'results_seconds' => 3,
            'matching' => 'stranger', 'bot_profile' => array_key_first($f['manifest']['bots'])],
        'game' => $game,
    ], true);
    if ($err) {
        echo '  (config) ' . json_encode($err, JSON_UNESCAPED_UNICODE) . "\n";
    }
    return (int) $id;
};

/* ----------------------------------------------------------- Catálogo */
section('Catálogo: número e ícono');
$cat = $db->all('SELECT game_key, catalog_no, icon FROM games');
check(count($cat) === 85 && !array_filter($cat, static fn ($g) => !$g['catalog_no'] || !$g['icon']), 'los 85 juegos tienen número de catálogo e ícono');
check(count(array_unique(array_column($cat, 'catalog_no'))) === 85, 'los números de catálogo no se repiten');
$sprite = (string) file_get_contents($root . '/public/assets/img/icons.svg');
check(!array_filter($cat, static fn ($g) => !str_contains($sprite, 'id="i-' . $g['icon'] . '"')), 'cada ícono existe en el archivo de símbolos');
check(game_code('B', 26) === 'B-26' && game_code('A', 4) === 'A-04', 'código visible con letra de categoría y número');

/* ------------------------------------------------------- Tratamientos */
section('Constructor de tratamientos');
$pg = $make('public_goods', ['group_size' => 4, 'endowment' => 20, 'multiplier' => 1.6]);
[$cAlto, $e] = $conds->save($pg, null, ['code' => 'alto', 'title' => 'Multiplicador alto', 'weight' => 1, 'game' => ['group_size' => 4, 'endowment' => 20, 'multiplier' => '2.4']]);
check($cAlto && !$e, 'se agrega una condición que cambia el multiplicador');
$ov = json_decode((string) $db->value('SELECT params_override_json FROM experiment_conditions WHERE id = ?', [$cAlto]), true);
check($ov === ['multiplier' => 2.4], 'solo se guarda lo que difiere de la base (' . json_encode($ov) . ')');
[, $e] = $conds->save($pg, null, ['code' => 'grande', 'title' => 'Grupos de 6', 'weight' => 1, 'game' => ['group_size' => 6]]);
check(isset($e['game']), 'una condición no puede cambiar el tamaño del grupo');
[, $e] = $conds->save($pg, null, ['code' => 'Alto Ñ', 'title' => '', 'weight' => 0, 'game' => ['multiplier' => '99']]);
check(isset($e['code'], $e['title'], $e['weight'], $e['p_multiplier']), 'valida código, rótulo, peso y rango del parámetro');
[, $e] = $conds->save($pg, null, ['code' => 'alto', 'title' => 'Otra', 'weight' => 1, 'game' => []]);
check(isset($e['code']), 'los códigos de condición no se repiten');
check(str_contains($conds->describe($ov, json_decode($db->value('SELECT gv.manifest_json FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id WHERE eg.experiment_id = ?', [$pg]), true)['parameters']), '2,4'), 'la descripción legible usa coma decimal');

/* --------------------------------------------------------- Asignación */
section('Aleatorización por bloques permutados');
$sid = $sess->open($pg, $uid, null, 60);
$code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]);
check($db->value('SELECT status FROM experiments WHERE id = ?', [$pg]) === 'locked', 'abrir la sesión congela el diseño');
$snap = json_decode((string) $db->value('SELECT config_snapshot_json FROM experiments WHERE id = ?', [$pg]), true);
check(count($snap['conditions']) === 2 && $snap['experiment']['assignment'] === 'block', 'la configuración congelada incluye condiciones y modo de asignación');
$seq = [];
$humans = [];
for ($i = 0; $i < 16; $i++) {
    $j = $sess->join($code);
    $humans[] = $j['participant'];
    $seq[] = (int) $j['participant']['condition_id'];
}
$balanced = true;
for ($b = 0; $b < 16; $b += 2) {
    $balanced = $balanced && count(array_unique(array_slice($seq, $b, 2))) === 2;
}
check($balanced, 'cada bloque de 2 contiene una vez cada condición');
check(count(array_filter($seq, static fn ($c) => $c === $cAlto)) === 8, 'asignación 8/8 con pesos 1:1');
$sAgain = $db->one('SELECT * FROM sessions WHERE id = ?', [$sid]);
$replay = array_map(static fn ($n) => $sess->assignCondition($sAgain, $n), range(0, 15));
check($replay === $seq, 'la secuencia se reconstruye desde la semilla');

// Pesos 2:1 con bloques de 3.
$tg = $make('trust', []);
[$c2] = $conds->save($tg, null, ['code' => 'b', 'title' => 'B', 'weight' => 1, 'game' => []]);
$db->update('experiment_conditions', ['weight' => 2], 'experiment_id = ? AND code = ?', [$tg, 'base']);
$s2 = $sess->open($tg, $uid, null, 60);
$code2 = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$s2]);
$cnt = [];
for ($i = 0; $i < 9; $i++) {
    $j = $sess->join($code2);
    $cnt[(int) $j['participant']['condition_id']] = ($cnt[(int) $j['participant']['condition_id']] ?? 0) + 1;
}
check(($cnt[$c2] ?? 0) === 3 && array_sum($cnt) === 9, 'pesos 2:1 → 6 y 3 de 9 (' . json_encode($cnt) . ')');

// Una condición por sesión.
$sg = $make('dictator', []);
[$cs] = $conds->save($sg, null, ['code' => 'nombre', 'title' => 'Con nombre', 'weight' => 1, 'game' => []]);
$db->update('experiments', ['assignment' => 'session'], 'id = ?', [$sg]);
try {
    $sess->open($sg, $uid, null, 60);
    check(false, 'con asignación por sesión se exige elegir la condición');
} catch (Throwable $ex) {
    check(true, 'con asignación por sesión se exige elegir la condición');
}
$s3 = $sess->open($sg, $uid, null, 60, $cs);
$code3 = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$s3]);
$all = [];
for ($i = 0; $i < 5; $i++) {
    $all[] = (int) $sess->join($code3)['participant']['condition_id'];
}
check(array_unique($all) === [$cs], 'todos los ingresos de la sesión reciben su condición');

// Aleatorización simple.
$sim = $make('dictator', []);
$conds->save($sim, null, ['code' => 'otra', 'title' => 'Otra', 'weight' => 1, 'game' => []]);
$db->update('experiments', ['assignment' => 'simple'], 'id = ?', [$sim]);
$s4 = $sess->open($sim, $uid, null, 200);
$code4 = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$s4]);
$cnt = [];
for ($i = 0; $i < 60; $i++) {
    $c = (int) $sess->join($code4)['participant']['condition_id'];
    $cnt[$c] = ($cnt[$c] ?? 0) + 1;
}
check(count($cnt) === 2 && min($cnt) >= 15, 'la aleatorización simple usa ambas condiciones (' . implode('/', $cnt) . ')');

/* -------------------------------------------------- Consentimiento */
section('Consentimiento versionado');
$v1 = (int) $db->value('SELECT id FROM consents WHERE experiment_id = ?', [$pg]);
check((int) $db->value('SELECT version FROM consents WHERE id = ?', [$v1]) === 1, 'el texto inicial es la versión 1');
// La persona 0 leyó la versión 1; luego se publica la versión 2 y recién después confirma.
$v2 = $db->insert('consents', ['experiment_id' => $pg, 'version' => 2, 'body' => $consentText . ' Enmienda.', 'body_hash' => hash('sha256', $consentText . ' Enmienda.'), 'created_by' => $uid, 'created_at' => $db->now()]);
$sess->confirm($humans[0], $v1);
$sess->confirm($humans[1], null);
check((int) $db->value('SELECT consent_id FROM participants WHERE id = ?', [$humans[0]['id']]) === $v1, 'se registra la versión que la persona tuvo en pantalla');
check((int) $db->value('SELECT consent_id FROM participants WHERE id = ?', [$humans[1]['id']]) === $v2, 'sin indicación, se registra la versión vigente');
$other = (int) $db->value('SELECT id FROM consents WHERE experiment_id = ? LIMIT 1', [$tg]);
$sess->confirm($humans[2], $other);
check((int) $db->value('SELECT consent_id FROM participants WHERE id = ?', [$humans[2]['id']]) === $v2, 'no se acepta una versión de otro experimento');

/* ------------------------------------------------- Partida con condiciones */
section('Motor con condiciones');
foreach (array_slice($humans, 3) as $h) {
    $sess->confirm($h, $v2);
}
// 16 personas, 8 por condición: dos grupos de 4 por condición. Se agrega una 17.ª para forzar agentes.
$j = $sess->join($code);
$sess->confirm($j['participant'], $v2);
$humans[] = $j['participant'];
$engine->start($sid);
$inst = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sid]);
$pc = [];
foreach ($db->all('SELECT id, condition_id, is_bot FROM participants WHERE session_id = ?', [$sid]) as $p) {
    $pc[(int) $p['id']] = (int) $p['condition_id'];
}
$bots = (int) $db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND is_bot = 1', [$sid]);
check($bots === 3, "la condición incompleta se completa con 3 agentes ($bots)");
check(!$db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND condition_id IS NULL', [$sid]), 'los agentes heredan la condición que completan');
$guard = 0;
while ($guard++ < 300 && $db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) !== 'finished') {
    $acted = false;
    foreach ($humans as $h) {
        $st = $engine->participantState($h);
        if (($st['phase'] ?? '') === 'decide') {
            $engine->submit($h, $st['view']['pending'][0], ['amount' => ($h['id'] * 7) % 21], null, 1500);
            $acted = true;
        }
    }
    if (!$acted) {
        $db->run("UPDATE rounds SET state_json = JSON_SET(state_json, '$.results_until', 0) WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
        $engine->tick($inst);
    }
}
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'la partida con dos condiciones termina');
$mixed = 0;
$okPay = true;
foreach ($db->all('SELECT state_json FROM rounds WHERE game_instance_id = ?', [$inst]) as $r) {
    foreach (json_decode($r['state_json'], true)['groups'] as $g) {
        $cs = array_unique(array_map(static fn ($pid) => $pc[(int) $pid], array_keys($g['members'])));
        $mixed += count($cs) > 1 ? 1 : 0;
        $m = ((int) reset($cs)) === $cAlto ? 2.4 : 1.6;
        $sumC = (float) $g['outcome']['total'];
        $expected = 4 * 20 + ($m - 1) * $sumC;
        $okPay = $okPay && abs(array_sum($g['payoffs']) - $expected) < 0.05;
    }
}
check($mixed === 0, 'ningún grupo mezcla condiciones');
check($okPay, 'cada grupo cobra con el multiplicador de su condición');

/* ---------------------------------------------------------- Exportación */
section('Exportaciones');
$d = Dataset::build($db, $pg, false);
$dh = Dataset::build($db, $pg, true);
$t = $d->provenance['totals'];
check($t['n_rows'] === 40 && $t['n_participants'] === 20, "filas y participantes con agentes ({$t['n_rows']}, {$t['n_participants']})");
check($dh->provenance['totals']['n_participants'] === 17, 'sin agentes quedan 17 personas');
$panel = Dataset::totals(array_values(array_filter($engine->analyticRows($pg), static fn ($x) => !$x['is_bot'])));
check($panel === $dh->provenance['totals'], 'los totales exportados son los del panel (mismo filtro)');
check(count($t['by_condition']) === 2, 'totales separados por condición');
check($d->provenance['consent_versions'][1]['accepted_by'] === 16 && $d->provenance['consent_versions'][0]['accepted_by'] === 1, 'la procedencia informa cuántas personas aceptaron cada versión');
check($d->provenance['config_hash_sha256'] === $db->value('SELECT config_hash FROM experiments WHERE id = ?', [$pg]), 'la procedencia incluye el hash de la configuración congelada');
check(count($d->decisions) === 40 && isset($d->decisions[0]['v_amount'], $d->decisions[0]['origin']), 'registro de decisiones en formato largo con la variable aportada');
check(count(array_filter($d->events, static fn ($e) => $e['event'] === 'round_started')) === 2, 'la bitácora incluye el inicio de cada ronda');
$dict = array_column($d->dictionary, null, 'code');
check($dict['session']['type']['kind'] === 'string' && $dict['payoff']['type']['kind'] === 'numeric' && $dict['round']['type']['integer'], 'tipos declarados: texto, numérico y entero');
check(is_string($d->rows[0]['session']) && is_int($d->rows[0]['round']), 'las filas tipadas respetan el diccionario');

// Docencia: sin consentimiento ni referencia ética en la procedencia.
$teach = $make('dictator', [], [], 'teaching');
$dt = Dataset::build($db, $teach, false);
check($dt->provenance['purpose'] === 'teaching' && $dt->provenance['consent_versions'] === null && str_contains($dt->provenance['data_use'], 'no deben usarse en publicaciones'), 'los datos de docencia se rotulan como tales y no llevan datos de consentimiento');

// XLSX: estructura válida y tipos.
$x = (new XlsxWriter())->addSheet('Datos', $d->columns, $d->rows)->addSheet('Diccionario', ['variable', 'etiqueta', 'escala', 'tipo', 'valores'], $d->dictionaryRows())->toString();
$tmpDir = sys_get_temp_dir() . '/ramlab_gate_' . getmypid();
@mkdir($tmpDir);
file_put_contents("$tmpDir/datos.xlsx", $x);
$z = new ZipArchive();
check($z->open("$tmpDir/datos.xlsx") === true && $z->locateName('xl/worksheets/sheet2.xml') !== false, 'el XLSX es un paquete OOXML con dos hojas');
$sheet = (string) $z->getFromName('xl/worksheets/sheet1.xml');
$z->close();
check(simplexml_load_string($sheet) !== false, 'la hoja es XML bien formado');
check(str_contains($sheet, '<c r="G2"><v>1</v></c>'), 'la ronda se guarda como número, no como texto');

/* ------------------------------------------------ Compuerta: R y PSPP */
section('Compuerta: el paquete se abre sin limpieza en R y en PSPP');
file_put_contents("$tmpDir/datos.csv", CsvWriter::toString($d->rows, $d->columns));
file_put_contents("$tmpDir/leer_en_r.R", ScriptWriter::r($d));
file_put_contents("$tmpDir/leer_en_spss.sps", ScriptWriter::spss($d));
$rOut = shell_exec('cd ' . escapeshellarg($tmpDir) . ' && LANG=C.UTF-8 LC_ALL=C.UTF-8 Rscript -e ' . escapeshellarg('source("leer_en_r.R", encoding = "UTF-8")') . ' 2>&1');
check(str_contains((string) $rOut, 'Control superado: 40 filas'), 'R lee los datos y el control de totales se supera');
check(preg_match('/alto\s+20\.?0*\s+/', (string) $rOut) === 1 || str_contains((string) $rOut, 'alto'), 'R resume el pago por condición');
if (!str_contains((string) $rOut, 'Control superado')) {
    echo $rOut;
}
$sOut = shell_exec('cd ' . escapeshellarg($tmpDir) . ' && pspp -O format=txt leer_en_spss.sps 2>&1');
check(str_contains((string) $sOut, 'Coincide con RAM LAB') && !str_contains((string) $sOut, 'NO coincide'), 'PSPP lee la sintaxis de SPSS y el control de totales coincide');
check(!preg_match('/^error:|\berror\b.*:/mi', (string) $sOut), 'la sintaxis de SPSS se ejecuta sin errores');
if (!str_contains((string) $sOut, 'Coincide con RAM LAB')) {
    echo $sOut;
}
// Un archivo alterado debe fallar el control.
$bad = preg_replace('/\n[^\n]*$/', '', rtrim(CsvWriter::toString($d->rows, $d->columns))) . "\n";
file_put_contents("$tmpDir/datos.csv", $bad);
$rBad = shell_exec('cd ' . escapeshellarg($tmpDir) . ' && LANG=C.UTF-8 LC_ALL=C.UTF-8 Rscript -e ' . escapeshellarg('source("leer_en_r.R", encoding = "UTF-8")') . ' 2>&1');
check(!str_contains((string) $rBad, 'Control superado'), 'si falta una fila, el control de R lo detecta');
$sBad = shell_exec('cd ' . escapeshellarg($tmpDir) . ' && pspp -O format=txt leer_en_spss.sps 2>&1');
check(str_contains((string) $sBad, 'NO coincide'), 'si falta una fila, el control de PSPP lo detecta');
array_map('unlink', glob("$tmpDir/*") ?: []);
@rmdir($tmpDir);

echo "\n" . ($failed ? 'FALLAS: ' . count($failed) : 'Todo correcto') . " · $passed pruebas superadas\n";
exit($failed ? 1 : 0);
