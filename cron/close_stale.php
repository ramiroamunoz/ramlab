<?php
declare(strict_types=1);

/**
 * Cierra sesiones abandonadas (sin actividad de participantes durante 6 horas).
 * cPanel › Trabajos de cron, cada 15 minutos:
 *   /usr/local/bin/php /home/USUARIO/ramlab/cron/close_stale.php
 * Es opcional: el motor no depende de este proceso para resolver las rondas.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
$root = dirname(__DIR__);
require $root . '/app/Core/Autoloader.php';
RamLab\Core\Autoloader::register($root);
RamLab\Core\App::boot($root);
if (!RamLab\Core\App::installed()) {
    exit(0);
}
$db = RamLab\Core\App::db();
$engine = new RamLab\Engine\Engine($db);
$stale = $db->all(
    "SELECT s.id FROM sessions s
     WHERE s.status IN ('open','running','paused')
       AND s.opened_at < UTC_TIMESTAMP() - INTERVAL 6 HOUR
       AND COALESCE((SELECT MAX(p.last_seen_at) FROM participants p WHERE p.session_id = s.id), s.opened_at) < UTC_TIMESTAMP() - INTERVAL 6 HOUR"
);
foreach ($stale as $s) {
    $engine->close((int) $s['id']);
    $engine->event((int) $s['id'], null, null, 'session_auto_closed', ['reason' => 'inactive_6h']);
}
echo count($stale) . " sesiones cerradas\n";
