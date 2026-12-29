<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 6 (analítica avanzada) y su compuerta: cada cifra del panel de análisis se
 * reproduce en R base a partir de datos.csv del paquete exportado, con el guion que ofrece el panel.
 * Uso (solo desarrollo): php tests/analytics.php
 */

use RamLab\Analytics\AnalysisService;
use RamLab\Analytics\Stats;
use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\Registry;
use RamLab\Export\CsvWriter;
use RamLab\Export\Dataset;
use RamLab\Services\ConditionService;
use RamLab\Services\ExperimentService;
use RamLab\Services\QuestionnaireService;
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
function near($a, $b, float $tol = 1e-6): bool
{
    if ($a === null || $a === '' || $a === 'NA') {
        return $b === null || $b === '' || $b === 'NA';
    }
    return $b !== null && $b !== 'NA' && $b !== '' && abs((float) $a - (float) $b) <= $tol * max(1, abs((float) $a));
}

/* ------------------------------------------------- Estadística contra valores de R */
section('Definiciones estadísticas (valores de referencia calculados en R)');
$x = [2, 4, 4, 4, 5, 5, 7, 9];
check(near(Stats::sd($x), 2.138089935299395), 'sd() con n − 1');
check(near(Stats::quantile($x, 0.25), 4.0) && near(Stats::quantile($x, 0.75), 5.5) && near(Stats::quantile([1, 2, 3, 4], 0.25), 1.75), 'cuantiles de tipo 7');
check(Stats::ranks([10, 20, 20, 30]) === [1.0, 2.5, 2.5, 4.0], 'rangos con empates promediados');
check(near(Stats::spearman([1, 2, 3, 4, 5], [2, 1, 4, 3, 5]), 0.8), 'Spearman');
check(near(Stats::pearson([1, 2, 3, 4], [2, 4, 5, 9]), 0.9647638212377322), 'Pearson');
[$a, $b] = Stats::ols([1, 2, 3, 4], [2, 4, 5, 9]);
check(near($a, -0.5) && near($b, 2.2), 'recta de mínimos cuadrados');
check(near(Stats::cohenD([1, 2, 3], [2, 3, 4, 5]), -1.267731382092775), 'd de Cohen con DE combinada');

/* --------------------------------------------------------------- Escenario */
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
$engine = new Engine($db);
$qs = new QuestionnaireService($db);

[$eid, $err] = $exps->create($uid, [
    'title' => 'Analítica', 'game_key' => 'public_goods', 'purpose' => 'research',
    'consent_text' => 'Participación voluntaria y anónima en un estudio sobre cooperación; puede retirarse cuando quiera.',
    'engine' => ['modality' => 'pairs', 'rounds' => 4, 'decision_seconds' => 0, 'results_seconds' => 3, 'matching' => 'partner', 'bot_profile' => 'conditional'],
    'game' => ['group_size' => 4, 'endowment' => 20, 'multiplier' => 1.6],
], true);
$eid = (int) $eid;
check($eid > 0 && !$err, 'experimento creado' . ($err ? ' ' . json_encode($err) : ''));
[$cAlto] = (new ConditionService($db))->save($eid, null, ['code' => 'alto', 'title' => 'Alto', 'weight' => 1, 'game' => ['group_size' => 4, 'endowment' => 20, 'multiplier' => '2.4']]);
$qid = $db->insert('questionnaires', ['owner_id' => $uid, 'title' => 'Final', 'created_at' => $db->now()]);
foreach ([
    ['type' => 'single', 'prompt' => 'Sexo', 'code' => 'sexo', 'options' => "Mujer\nHombre"],
    ['type' => 'likert', 'prompt' => 'Confío en los demás', 'code' => 'confianza', 'points' => '7'],
    ['type' => 'matrix', 'prompt' => 'Actitud cooperativa', 'code' => 'coop', 'points' => '5', 'items' => "Ayudo\nComparto\nConfío"],
] as $sp) {
    [$row, $e] = $qs->buildQuestion($qid, $sp);
    $db->insert('questions', $row);
}
$db->insert('experiment_questionnaires', ['experiment_id' => $eid, 'questionnaire_id' => $qid, 'moment' => 'post', 'sort_order' => 1]);
$sid = $sess->open($eid, $uid, 'S1', 60);
$code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]);
$hum = [];
for ($i = 0; $i < 16; $i++) {
    $j = $sess->join($code);
    $sess->confirm($j['participant']);
    $hum[] = $j['participant'];
}
$engine->start($sid);
$inst = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sid]);
$alto = static fn ($p) => (int) $db->value('SELECT condition_id FROM participants WHERE id = ?', [$p['id']]) === $cAlto;
for ($g = 0; $g < 400 && $db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) !== 'finished'; $g++) {
    $acted = false;
    foreach ($hum as $i => $h) {
        $st = $engine->participantState($h);
        if (($st['phase'] ?? '') === 'decide') {
            $round = (int) $db->value("SELECT MAX(round_no) FROM rounds WHERE game_instance_id = ?", [$inst]);
            // Aportes que cambian con la ronda y difieren por persona; los de «alto» tienden a subir.
            $amt = max(0, min(20, ($i * 3) % 13 + ($alto($h) ? 2 * $round : -$round)));
            $engine->submit($h, $st['view']['pending'][0], ['amount' => $amt], null, 900 + 37 * $i + 11 * $round);
            $acted = true;
        }
    }
    if (!$acted) {
        $db->run("UPDATE rounds SET state_json = JSON_SET(state_json, '$.results_until', 0) WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
        $engine->tick($inst);
    }
}
check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished', 'partida de 4 rondas terminada');
foreach ($hum as $i => $h) {
    $p = $db->one('SELECT * FROM participants WHERE id = ?', [$h['id']]);
    $errs = $qs->save($p, 'post', ['sexo' => (string) (1 + $i % 2), 'confianza' => (string) (1 + ($i * 5) % 7), 'coop' => ['1' => (string) (1 + $i % 5), '2' => (string) (1 + ($i * 2) % 5), '3' => (string) (1 + ($i * 3) % 5)]], 3000);
    if ($errs) {
        echo '  ' . json_encode($errs) . "\n";
    }
}

/* -------------------------------------------------------------- Catálogo */
section('Catálogo de variables');
$svc = new AnalysisService($db, $eid, true);
$cat = $svc->catalog();
$oc = array_column($cat['outcomes'], 'code');
$fc = array_column($cat['factors'], null, 'code');
check(count($svc->rows) === 64, 'filas: 16 personas × 4 rondas (' . count($svc->rows) . ')');
check(in_array('payoff', $oc, true) && in_array('contribution', $oc, true) && in_array('coop_media', $oc, true) && in_array('confianza', $oc, true), 'resultados: pago, aporte, índice de la matriz y Likert');
check(!in_array('round', $oc, true) && !in_array('is_bot', $oc, true), 'ronda e indicador de agente no son resultados');
check(isset($fc['condition'], $fc['sexo'], $fc['round']) && !isset($fc['participant']), 'factores: condición, sexo y ronda; el código de participante no');
check($fc['condition']['byParticipant'] && !$fc['round']['byParticipant'], 'la ronda solo sirve para agrupar observaciones');
$r0 = $svc->rows[0];
check(near($r0['coop_media'], ($r0['coop_1'] + $r0['coop_2'] + $r0['coop_3']) / 3), 'el índice de la matriz es el promedio de sus ítems');

/* -------------------------------------------------------------- Resultados */
section('Resultados en PHP');
$cmp = $svc->compare('payoff', 'condition', 'participant');
check(array_sum(array_column($cmp['table'], 'n')) === 16 && count($cmp['table']) === 2, 'comparación por participante: 16 personas en 2 condiciones');
$cmpObs = $svc->compare('payoff', 'condition', 'observation');
check(array_sum(array_column($cmpObs['table'], 'n')) === 64, 'comparación por observación: 64 filas');
check(near(array_sum(array_map(static fn ($r) => $r['mean'] * $r['n'], $cmpObs['table'])), Dataset::totals(array_values(array_filter($engine->analyticRows($eid), static fn ($r) => !$r['is_bot'])))['sum_payoff'], 1e-9), 'la suma de pagos coincide con los totales del panel');
try {
    $svc->compare('payoff', 'round', 'participant');
    check(false, 'agrupar participantes por ronda se rechaza');
} catch (\RamLab\Core\HttpException) {
    check(true, 'agrupar participantes por ronda se rechaza');
}
$lon = $svc->longitudinal('contribution', 'condition');
$altoS = array_values(array_filter($lon['series'], static fn ($s) => $s['level'] === 'alto'))[0];
$baseS = array_values(array_filter($lon['series'], static fn ($s) => $s['level'] === 'base'))[0];
check(count($altoS['rounds']) === 4 && $altoS['slope'] > 0 && $baseS['slope'] < 0, 'pendientes: sube en «alto», baja en «base»');
check($altoS['within']['n'] === 8, 'cambio intra con las 8 personas de la condición');
check(count($lon['trajectories']) === 16, 'trayectorias individuales');
$ct = $svc->crosstab('condition', 'sexo', 'participant');
check($ct['total'] === 16 && $ct['rows'][0]['cells'][0]['row_pct'] !== null, 'tabla de contingencia por participante');
check(str_contains($ct['cols'][0]['label'], 'Mujer'), 'los niveles se rotulan con las etiquetas del cuestionario');
$as = $svc->association('coop_media', 'contribution', 'participant');
check($as['n'] === 16 && $as['pearson'] !== null && $as['spearman'] !== null, 'asociación cuestionario–juego por participante');
$sv2 = new AnalysisService($db, $eid, true, (string) $code);
check(count($sv2->rows) === 64 && count((new AnalysisService($db, $eid, true, 'ZZZZZZ'))->rows) === 0, 'filtro por sesión');

/* ------------------------------------------------- Compuerta: reproducción en R */
section('Compuerta: cada cifra se reproduce en R desde datos.csv');
$dir = sys_get_temp_dir() . '/ramlab_f6_' . getmypid();
@mkdir($dir);
$d = Dataset::build($db, $eid, true);
file_put_contents("$dir/datos.csv", CsvWriter::toString($d->rows, $d->columns));
$runR = static function (string $script, array $objects) use ($dir): array {
    $tail = '';
    foreach ($objects as $o) {
        $tail .= "if (exists(\"$o\")) write.csv($o, \"out_$o.csv\")\n";
    }
    file_put_contents("$dir/a.R", $script . $tail);
    $log = shell_exec('cd ' . escapeshellarg($dir) . ' && LANG=C.UTF-8 LC_ALL=C.UTF-8 Rscript a.R 2>&1');
    $res = [];
    foreach ($objects as $o) {
        $f = "$dir/out_$o.csv";
        if (!is_file($f)) {
            echo "  (R) $log\n";
            continue;
        }
        $lines = array_map('str_getcsv', file($f, FILE_IGNORE_NEW_LINES));
        $head = array_shift($lines);
        foreach ($lines as $l) {
            $res[$o][$l[0]] = array_combine(array_slice($head, 1), array_slice($l, 1)) ?: [];
        }
        unlink($f);
    }
    return $res;
};
$cmpCheck = static function (array $php, string $name) use ($runR): void {
    $r = $runR($php['r'], ['resultado'])['resultado'] ?? [];
    $ok = count($r) === count($php['table']);
    foreach ($php['table'] as $row) {
        $x = $r[$row['by'] ?? $row['level']] ?? null;
        $ok = $ok && $x !== null && (int) $x['n'] === $row['n'];
        foreach (['mean' => 'media', 'sd' => 'de', 'min' => 'min', 'q1' => 'q1', 'median' => 'mediana', 'q3' => 'q3', 'max' => 'max'] as $k => $rk) {
            $ok = $ok && near($row[$k], $x[$rk] ?? null);
        }
        if ($php['by'] !== '') {
            $ok = $ok && ($row['level'] === $php['reference'] ? near(0, $x['dif']) : near($row['diff'], $x['dif']) && near($row['d'], $x['d']));
        }
    }
    check($ok, "R reproduce: $name");
};
$cmpCheck($cmp, 'pago por condición (participante)');
$cmpCheck($cmpObs, 'pago por condición (observación)');
$cmpCheck($svc->compare('contribution', 'sexo', 'participant'), 'aporte por sexo (factor del cuestionario)');
$cmpCheck($svc->compare('coop_media', 'condition', 'participant'), 'índice de la matriz por condición');
$cmpCheck($svc->compare('contribution', 'round', 'observation'), 'aporte por ronda (observación)');
$cmpCheck($svc->compare('rt_ms', '', 'participant'), 'tiempo de respuesta sin agrupar');

$r = $runR($lon['r'], ['resultado', 'pendientes', 'cambios']);
$ok = true;
$cnt = 0;
foreach ($lon['series'] as $s) {
    foreach ($s['rounds'] as $rr) {
        $x = $r['resultado'][$s['level'] . '.' . $rr['round']] ?? null;
        $cnt++;
        $ok = $ok && $x && (int) $x['n'] === $rr['n'] && near($rr['mean'], $x['media']) && near($rr['sd'], $x['de']);
    }
}
check($ok && $cnt === count($r['resultado'] ?? []), 'R reproduce la serie por ronda y condición (n, media, DE)');
check(near($altoS['slope'], $r['pendientes']['alto']['x'] ?? null) && near($baseS['slope'], $r['pendientes']['base']['x'] ?? null), 'R reproduce las pendientes por condición');
$cm = array_column($r['cambios'] ?? [], 'cambio', 'g');
check(near($altoS['within']['mean'], $cm['alto'] ?? null) && near($baseS['within']['mean'], $cm['base'] ?? null), 'R reproduce el cambio dentro de la persona');

foreach ([['condition', 'sexo', 'participant'], ['round', 'condition', 'observation']] as [$fa, $fb, $un]) {
    $ct = $svc->crosstab($fa, $fb, $un);
    $r = $runR($ct['r'], ['resultado'])['resultado'] ?? [];
    $ok = count($r) === count($ct['rows']);
    foreach ($ct['rows'] as $row) {
        foreach ($row['cells'] as $i => $c) {
            $ok = $ok && (int) ($r[$row['level']][$ct['cols'][$i]['level']] ?? -1) === $c['n'];
        }
    }
    check($ok, "R reproduce la tabla $fa × $fb");
}
foreach ([['coop_media', 'contribution', 'participant'], ['confianza', 'payoff', 'observation'], ['contribution', 'payoff', 'participant']] as [$vx, $vy, $un]) {
    $as = $svc->association($vx, $vy, $un);
    $x = $runR($as['r'], ['resultado'])['resultado']['asociacion'] ?? [];
    check((int) ($x['n'] ?? -1) === $as['n'] && near($as['pearson'], $x['pearson'] ?? null) && near($as['spearman'], $x['spearman'] ?? null)
        && near($as['intercept'], $x['intercepto'] ?? null) && near($as['slope'], $x['pendiente'] ?? null), "R reproduce la asociación {$vx}–{$vy} ({$un})");
}
// Con filtro de sesión, el guion filtra igual.
$c2 = $sv2->compare('payoff', 'condition', 'participant');
check(str_contains($c2['r'], 'datos$session == "' . $code . '"'), 'el guion incluye el filtro de sesión');
$cmpCheck($c2, 'pago por condición con filtro de sesión');
array_map('unlink', glob("$dir/*") ?: []);
@rmdir($dir);

echo "\n" . ($failed ? 'FALLAS: ' . count($failed) : 'Todo correcto') . " · $passed pruebas superadas\n";
exit($failed ? 1 : 0);
