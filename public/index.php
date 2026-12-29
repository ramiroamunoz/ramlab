<?php
declare(strict_types=1);

/**
 * RAM LAB · controlador frontal.
 * Ubicación esperada: <raíz>/public/index.php, con la raíz un nivel arriba.
 * Si el hosting obliga a dejar todo dentro de public_html, ajuste RAMLAB_ROOT
 * en public/root.php (lo genera el instalador cuando hace falta).
 */
$root = is_file(__DIR__ . '/root.php') ? require __DIR__ . '/root.php' : dirname(__DIR__);

if (PHP_VERSION_ID < 80100) {
    http_response_code(500);
    exit('RAM LAB requiere PHP 8.1 o superior (recomendado 8.3). Versión actual: ' . PHP_VERSION);
}

require $root . '/app/Core/Autoloader.php';
RamLab\Core\Autoloader::register($root);
RamLab\Core\App::boot($root);

if (!RamLab\Core\App::installed()) {
    header('Location: ' . RamLab\Core\App::baseUrl() . '/install/');
    exit;
}

RamLab\Core\App::handle();
