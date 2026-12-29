<?php
declare(strict_types=1);

/**
 * Pruebas de la población de agentes y del error de ejecución (Fase 7.12).
 * Uso (solo desarrollo): php tests/agents.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\EngineParams;
use RamLab\Engine\Registry;
use RamLab\Services\ExperimentService;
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

section('Campos del formulario');
$pg = Registry::manifest('public_goods');
$f = EngineParams::fields($pg);
check(isset($f['bot_mix'], $f['bot_noise']) && $f['bot_mix']['type'] === 'mix', 'los juegos con varios perfiles ofrecen población de agentes y error de ejecución');
$one = null;
foreach (Registry::manifests() as $k => $m) {
    if (count($m['bots']) === 1) {
        $one = $m;
        break;
    }
}
if ($one) {
    $f1 = EngineParams::fields($one);
    check(!isset($f1['bot_mix']) && isset($f1['bot_noise']), 'un juego con un solo perfil no ofrece mezcla (' . $one['key'] . ')');
}
[$v, $e] = EngineParams::normalize(['bot_mix' => $f['bot_mix']], ['bot_mix' => ['conditional' => '3', 'free_rider' => '1', 'full' => '', 'random' => '0']]);
check($v['bot_mix'] === ['conditional' => 3, 'free_rider' => 1] && $e === [], 'guarda solo los perfiles con peso');
[$v] = EngineParams::normalize(['bot_mix' => $f['bot_mix']], ['bot_mix' => ['conditional' => '5']]);
check($v['bot_mix'] === [], 'un solo perfil con peso equivale a no mezclar');
[, $e] = EngineParams::normalize(['bot_mix' => $f['bot_mix']], ['bot_mix' => ['conditional' => '11', 'free_rider' => 'x']]);
check(isset($e['bot_mix']), 'rechaza pesos fuera de 0 a 10');
[, $e] = EngineParams::normalize(['bot_noise' => $f['bot_noise']], ['bot_noise' => '70']);
check(isset($e['bot_noise']), 'el error de ejecución no puede superar 50 %');
[$v] = EngineParams::normalize($f, []);
check($v['bot_mix'] === [] && $v['bot_noise'] === 0, 'por defecto: sin mezcla y sin error');

section('Partidas con base de datos');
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
$exp = static function (array $engineIn, array $game = [], ?string $seed = null) use ($db, $uid): int {
    [$id, $err] = (new ExperimentService($db))->create($uid, ['title' => 'Agentes', 'game_key' => 'ultimatum', 'purpose' => 'teaching', 'seed' => $seed,
        'engine' => $engineIn + ['modality' => 'individual', 'rounds' => 3, 'decision_seconds' => 0, 'results_seconds' => 3, 'matching' => 'partner', 'role_assignment' => 'alternate', 'bot_profile' => 'fair'],
        'game' => $game + ['endowment' => 100, 'step' => 10, 'veto' => '1', 'elicitation' => 'direct', 'frame' => 'neutral']], $seed !== null);
    if (!$id) {
        throw new RuntimeException(json_encode($err, JSON_UNESCAPED_UNICODE));
    }
    return $id;
};
$play = static function (int $expId, int $n) use ($db, $uid, $engine): int {
    $sid = (new SessionService($db))->open($expId, $uid, null, 60);
    $code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]);
    $hs = [];
    for ($i = 0; $i < $n; $i++) {
        $j = (new SessionService($db))->join($code);
        (new SessionService($db))->confirm($j['participant']);
        $hs[] = $j['participant'];
    }
    $engine->start($sid);
    for ($r = 0; $r < 12; $r++) {
        foreach ($hs as $p) {
            $st = $engine->participantState($p);
            foreach ($st['view']['pending'] ?? [] as $t) {
                $engine->submit($p, $t, $t === 'offer' ? ['offer' => 40] : ['accept' => true], null, 1000);
            }
        }
        $inst = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sid]);
        $db->run("UPDATE rounds SET state_json = JSON_SET(state_json, '$.results_until', 0) WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
        $engine->tick($inst);
    }
    return $sid;
};
$profiles = static fn (int $sid) => $db->all('SELECT bp.base_strategy AS k, COUNT(*) AS n FROM participants p JOIN bot_profiles bp ON bp.id = p.bot_profile_id WHERE p.session_id = ? AND p.is_bot = 1 GROUP BY bp.base_strategy ORDER BY bp.base_strategy', [$sid]);

$e1 = $exp([]);
$s1 = $play($e1, 12);
$p1 = $profiles($s1);
check(count($p1) === 1 && $p1[0]['k'] === 'fair' && (int) $p1[0]['n'] === 12, 'sin mezcla, todos los agentes tienen el perfil elegido (12 agentes)');

$e2 = $exp(['bot_mix' => ['fair' => '1', 'rational' => '1']]);
$s2 = $play($e2, 30);
$p2 = array_column($profiles($s2), 'n', 'k');
check(array_keys($p2) === ['fair', 'rational'] && array_sum($p2) === 30, 'con mezcla 1:1 aparecen los dos perfiles y ningún otro (' . json_encode($p2) . ')');
check(min($p2) >= 8, 'la proporción se acerca a lo pedido (mínimo 8 de 30)');
$s2b = $play($e2, 6);
$sig = static fn (int $sid) => implode(',', array_column($db->all('SELECT bp.base_strategy k FROM participants p JOIN bot_profiles bp ON bp.id = p.bot_profile_id WHERE p.session_id = ? AND p.is_bot = 1 ORDER BY p.id', [$sid]), 'k'));
check($sig($s2) !== '' && $sig($s2b) !== '', 'cada sesión sortea su propia población');
$st = $db->one('SELECT params_json FROM experiment_games WHERE experiment_id = ?', [$e2]);
check(json_decode($st['params_json'], true)['engine']['bot_mix'] === ['fair' => 1, 'rational' => 1], 'la mezcla queda en la configuración congelada del experimento');
$rows = (new Engine($db))->analyticRows($e2, true);
$bp = array_unique(array_filter(array_column($rows, 'bot_profile')));
check(count($bp) >= 2, 'las filas analíticas de los agentes indican su perfil');

$e3 = $exp(['bot_noise' => '50']);
$s3 = $play($e3, 10);
$tremb = (int) $db->value("SELECT COUNT(*) FROM experiment_events WHERE session_id = ? AND event_type = 'bot_tremble'", [$s3]);
check($tremb > 0, "con 50 % de error se registran decisiones con otro perfil ($tremb eventos)");
check((int) $db->value("SELECT COUNT(*) FROM experiment_events WHERE session_id = ? AND event_type = 'bot_tremble'", [$s1]) === 0, 'sin error no se registra ninguno');
check($db->value('SELECT status FROM game_instances WHERE session_id = ?', [$s3]) === 'finished' && $db->value('SELECT status FROM game_instances WHERE session_id = ?', [$s2]) === 'finished', 'las partidas con mezcla y con error de ejecución terminan');

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
