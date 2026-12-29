<?php
declare(strict_types=1);
/** Prepara (o inicia) una sesión de doble subasta para la prueba de carga. Solo desarrollo.
 *  php tests/load_setup.php crear  → imprime "código id_sesión"
 *  php tests/load_setup.php iniciar <id_sesión> */
use RamLab\Core\App;
use RamLab\Engine\Engine;
use RamLab\Services\ExperimentService;
use RamLab\Services\SessionService;

$root = dirname(__DIR__);
require $root . '/app/Core/Autoloader.php';
RamLab\Core\Autoloader::register($root);
App::boot($root);
$db = App::db();
if (($argv[1] ?? '') === 'iniciar') {
    (new Engine($db))->start((int) $argv[2]);
    echo "ok\n";
    exit;
}
$uid = (int) $db->value('SELECT id FROM users ORDER BY id LIMIT 1');
[$exp, $err] = (new ExperimentService($db))->create($uid, [
    'title' => 'Prueba de carga · doble subasta', 'game_key' => 'double_auction', 'purpose' => 'teaching',
    'engine' => ['modality' => 'pairs', 'rounds' => 1, 'results_seconds' => 5, 'bot_profile' => 'zic'],
    'game' => ['market_size' => 0, 'units' => 2, 'period_seconds' => 90, 'bot_delay' => 2, 'no_loss' => '1'],
], false);
if ($err) {
    fwrite(STDERR, json_encode($err) . "\n");
    exit(1);
}
$sid = (new SessionService($db))->open((int) $exp, $uid, null, 120);
echo $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]) . ' ' . $sid . "\n";
