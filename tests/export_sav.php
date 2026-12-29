<?php
declare(strict_types=1);

/**
 * Pruebas del archivo .sav (Fase 8): se escribe desde datos reales y sintéticos y se verifica leyéndolo con
 * herramientas independientes: ReadStat (la biblioteca con la que jamovi importa .sav, vía pyreadstat) y PSPP.
 * Uso (solo desarrollo): php tests/export_sav.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\Registry;
use RamLab\Export\CsvWriter;
use RamLab\Export\Dataset;
use RamLab\Export\SavWriter;
use RamLab\Export\ScriptWriter;
use RamLab\Services\DesignLibrary;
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
$dir = sys_get_temp_dir() . '/ramlab_sav';
@mkdir($dir);
array_map('unlink', glob("$dir/*") ?: []);

/** Lee el .sav con ReadStat (pyreadstat) y devuelve datos y metadatos como JSON. */
function readstat(string $file): ?array
{
    $py = <<<'PY'
import json, sys, math, pyreadstat
df, m = pyreadstat.read_sav(sys.argv[1])
rows = []
for r in df.itertuples(index=False):
    rows.append([None if (isinstance(x, float) and math.isnan(x)) else x for x in r])
print(json.dumps({"cols": list(df.columns), "rows": rows, "labels": m.column_names_to_labels,
  "values": {k: {str(kk): vv for kk, vv in v.items()} for k, v in m.variable_value_labels.items()},
  "measure": m.variable_measure, "types": m.readstat_variable_types, "n": m.number_rows, "enc": m.file_encoding, "flabel": m.file_label}, default=str))
PY;
    file_put_contents(sys_get_temp_dir() . '/ramlab_sav/read.py', $py);
    $out = shell_exec('python3 -I ' . escapeshellarg(sys_get_temp_dir() . '/ramlab_sav/read.py') . ' ' . escapeshellarg($file) . ' 2>&1');
    $j = json_decode((string) $out, true);
    if (!is_array($j)) {
        echo "  ReadStat: $out\n";
    }
    return is_array($j) ? $j : null;
}

/** Ejecuta sintaxis en PSPP y devuelve la salida de texto. */
function pspp(string $syntax): string
{
    $f = sys_get_temp_dir() . '/ramlab_sav/run.sps';
    file_put_contents($f, $syntax);
    return (string) shell_exec('cd ' . escapeshellarg(dirname($f)) . ' && pspp -o ' . escapeshellarg(dirname($f) . '/out.txt') . ' ' . escapeshellarg($f) . ' 2>&1; cat ' . escapeshellarg(dirname($f) . '/out.txt'));
}

function compareAll(Dataset $d, array $rs, string $tag): void
{
    $names = array_column($d->dictionary, 'code');
    check($rs['cols'] === $names, "$tag: mismas variables y en el mismo orden");
    check($rs['n'] === count($d->rows), "$tag: mismo número de casos ({$rs['n']})");
    $bad = 0;
    foreach ($d->rows as $i => $row) {
        foreach ($d->dictionary as $j => $v) {
            $a = $row[$v['code']] ?? null;
            $b = $rs['rows'][$i][$j] ?? null;
            if ($v['type']['kind'] === 'string') {
                $a = $a === null ? '' : mb_strcut((string) $a, 0, 255, 'UTF-8');
                $b = $b ?? '';
                $ok = rtrim((string) $a) === rtrim((string) $b);
            } else {
                $ok = ($a === null || $a === '') ? $b === null : abs((float) $a - (float) $b) < 1e-9;
            }
            if (!$ok) {
                $bad++;
                if ($bad < 4) {
                    echo "    diferencia en fila $i, {$v['code']}: " . json_encode($a, JSON_UNESCAPED_UNICODE) . ' ≠ ' . json_encode($b, JSON_UNESCAPED_UNICODE) . "\n";
                }
            }
        }
    }
    check($bad === 0, "$tag: todos los valores coinciden con datos.csv ($bad diferencias)");
    $lbl = 0;
    foreach ($d->dictionary as $v) {
        $lbl += (int) (($rs['labels'][$v['code']] ?? null) === mb_strcut((string) $v['label'], 0, 255, 'UTF-8'));
    }
    check($lbl === count($d->dictionary), "$tag: etiquetas de variable con tildes intactas ($lbl/" . count($d->dictionary) . ')');
    $mOk = true;
    foreach ($d->dictionary as $v) {
        $want = match ($v['scale']) { 'ordinal' => 'ordinal', 'interval', 'ratio' => $v['type']['kind'] === 'string' ? 'nominal' : 'scale', default => 'nominal' };
        $mOk = $mOk && ($rs['measure'][$v['code']] ?? '') === $want;
    }
    check($mOk, "$tag: niveles de medida según el diccionario");
}

section('Datos sintéticos con casos difíciles');
$d = (new ReflectionClass(Dataset::class))->newInstanceWithoutConstructor();
$long = str_repeat('Respuesta larga con eñes y tildes: ñandú, acción. ', 8);
$d->dictionary = [
    ['code' => 'session', 'label' => 'Código de acceso de la sesión', 'scale' => 'nominal', 'type' => ['kind' => 'string', 'width' => 6]],
    ['code' => 'participant', 'label' => 'Código anónimo', 'scale' => 'nominal', 'type' => ['kind' => 'string', 'width' => 5]],
    ['code' => 'is_bot', 'label' => 'Agente programado', 'scale' => 'nominal', 'values' => ['1' => 'Sí', '0' => 'No'], 'type' => ['kind' => 'numeric', 'integer' => true]],
    ['code' => 'role', 'label' => 'Rol', 'scale' => 'nominal', 'values' => ['A' => 'Persona A (decide o delega)', 'C1' => 'Receptor 1'], 'type' => ['kind' => 'string', 'width' => 2]],
    ['code' => 'pun_A_delegated_unfair', 'label' => 'Estrategia del receptor: castigo a A si A delega y B elige el injusto', 'scale' => 'ratio', 'type' => ['kind' => 'numeric', 'integer' => true]],
    ['code' => 'pun_A_direct_unfair', 'label' => 'Castigo a A directo', 'scale' => 'ratio', 'type' => ['kind' => 'numeric', 'integer' => true]],
    ['code' => 'hit_rate', 'label' => 'Proporción de aciertos (0–1)', 'scale' => 'ratio', 'type' => ['kind' => 'numeric', 'integer' => false]],
    ['code' => 'satisfaction', 'label' => 'Satisfacción (1 a 7)', 'scale' => 'ordinal', 'type' => ['kind' => 'numeric', 'integer' => true]],
    ['code' => 'q_open', 'label' => '¿Qué aprendió? «respuesta abierta»', 'scale' => 'nominal', 'type' => ['kind' => 'string', 'width' => 400]],
];
$d->rows = [
    ['session' => '000123', 'participant' => 'P-001', 'is_bot' => 0, 'role' => 'A', 'pun_A_delegated_unfair' => 2, 'pun_A_direct_unfair' => 6, 'hit_rate' => 0.4, 'satisfaction' => 6, 'q_open' => 'Que el castigo cambia todo, ¿no?'],
    ['session' => '000123', 'participant' => 'B-001', 'is_bot' => 1, 'role' => 'C1', 'pun_A_delegated_unfair' => null, 'pun_A_direct_unfair' => 0, 'hit_rate' => -1.25, 'satisfaction' => null, 'q_open' => $long],
    ['session' => 'XY9Z', 'participant' => 'P-002', 'is_bot' => 0, 'role' => null, 'pun_A_delegated_unfair' => 7, 'pun_A_direct_unfair' => 7, 'hit_rate' => 1234567.8912, 'satisfaction' => 1, 'q_open' => ''],
];
$d->columns = array_column($d->dictionary, 'code');
$d->provenance = ['experiment' => ['id' => 1, 'title' => 'Prueba con ñ y tildes: Delegación'], 'totals' => ['n_rows' => 3]];
$w = new SavWriter($d);
file_put_contents("$dir/sint.sav", $w->toString());
check(count($w->warnings()) === 1 && str_contains($w->warnings()[0], 'q_open'), 'avisa que q_open supera 255 bytes');
$rs = readstat("$dir/sint.sav");
check($rs !== null, 'ReadStat abre el archivo');
if ($rs) {
    compareAll($d, $rs, 'sintéticos');
    check($rs['enc'] === 'UTF-8', 'codificación UTF-8 declarada');
    check(in_array('pun_A_delegated_unfair', $rs['cols'], true) && in_array('pun_A_direct_unfair', $rs['cols'], true), 'nombres largos que comparten los primeros 8 caracteres se conservan distintos');
    check(($rs['values']['is_bot'] ?? []) == ['0.0' => 'No', '1.0' => 'Sí'] || ($rs['values']['is_bot'] ?? []) == ['0' => 'No', '1' => 'Sí'], 'etiquetas de valor numéricas con tilde: ' . json_encode($rs['values']['is_bot'] ?? null, JSON_UNESCAPED_UNICODE));
    check(($rs['values']['role'] ?? []) == ['A' => 'Persona A (decide o delega)', 'C1' => 'Receptor 1'], 'etiquetas de valor de texto');
    check($rs['rows'][1][8] === mb_strcut($long, 0, 255, 'UTF-8'), 'el texto largo se recorta a 255 bytes sin cortar un carácter');
    check(str_starts_with((string) $rs['flabel'], 'RAM LAB'), 'etiqueta del archivo');
}
$out = pspp("GET FILE='sint.sav'.\nDISPLAY DICTIONARY.\nLIST.\nDESCRIPTIVES /VARIABLES=pun_A_direct_unfair hit_rate.\n");
check(str_contains($out, 'pun_A_delegated_unfair') && str_contains($out, 'Persona A (decide o delega)') && !preg_match('/error/i', $out), 'PSPP lee el diccionario sin errores');
check(str_contains($out, '¿Qué') && str_contains($out, 'aprendió?') && str_contains($out, 'A255'), 'PSPP muestra las etiquetas con tildes y la cadena de 255 bytes');
check(preg_match('/pun_A_direct_unfair\s*\|?\s*3\s*\|?\s*4[,.]33/u', $out) === 1 || str_contains($out, '4.33') || str_contains($out, '4,33'), 'PSPP calcula la media correcta (4,33)');

section('Datos reales de varios juegos');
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
$engine = new Engine($db);
$lib = new DesignLibrary($db);
$runBots = static function (int $exp, int $n) use ($db, $uid, $engine): void {
    $sid = (new SessionService($db))->open($exp, $uid, null, 60);
    $code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]);
    $ids = [];
    for ($i = 0; $i < $n; $i++) {
        $j = (new SessionService($db))->join($code);
        (new SessionService($db))->confirm($j['participant']);
        $ids[] = (int) $j['participant']['id'];
    }
    $engine->start($sid);
    // Las personas no deciden: vence el plazo y decide el agente sustituto, como en una clase real con ausentes.
    for ($k = 0; $k < 40; $k++) {
        $inst = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sid]);
        if ($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished') {
            break;
        }
        $db->run("UPDATE rounds SET state_json = JSON_SET(state_json, '$.results_until', 0) WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
        usleep(1100000);
        $engine->tick($inst);
    }
};
foreach (['ultimatum_vs_dictator' => 8, 'cultural_market_worlds' => 9, 'scarcity_four_conditions' => 8, 'public_goods_punishment' => 8] as $key => $n) {
    [$exp] = $lib->instantiate($key, $uid, false);
    $db->run("UPDATE experiment_games SET params_json = JSON_SET(params_json, '$.engine.decision_seconds', 1, '$.engine.timeout_policy', 'bot_substitute', '$.engine.rounds', 2) WHERE experiment_id = ?", [$exp]);
    $runBots($exp, $n);
    $d = Dataset::build($db, $exp);
    check(count($d->rows) > 0, "$key: hay datos para exportar (" . count($d->rows) . ' filas)');
    file_put_contents("$dir/$key.sav", (new SavWriter($d))->toString());
    file_put_contents("$dir/datos.csv", CsvWriter::toString($d->rows, $d->columns));
    file_put_contents("$dir/leer.sps", ScriptWriter::spss($d, 'datos.csv'));
    $rs = readstat("$dir/$key.sav");
    check($rs !== null, "$key: ReadStat (jamovi) abre el .sav");
    if ($rs) {
        compareAll($d, $rs, $key);
    }
    $t = $d->provenance['totals'];
    $o = pspp("GET FILE='$key.sav'.\nDESCRIPTIVES /VARIABLES=payoff /STATISTICS=MEAN SUM.\n");
    $sum = (string) $t['sum_payoff'];
    check(str_contains(str_replace(',', '.', $o), number_format((float) $sum, 2, '.', '')) || str_contains($o, $sum), "$key: PSPP reproduce la suma de payoff de la procedencia ($sum)");
    $o2 = pspp(file_get_contents("$dir/leer.sps"));
    check(!preg_match('/\berror\b/i', $o2), "$key: la sintaxis leer_en_spss.sps sigue funcionando en PSPP");
}

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
