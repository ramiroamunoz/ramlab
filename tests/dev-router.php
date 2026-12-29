<?php
// Enrutador para el servidor embebido de PHP (solo desarrollo).
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = __DIR__ . '/../public' . $uri;
if ($uri !== '/' && is_file($file)) { return false; }
if (str_starts_with($uri, '/install')) { $_SERVER['SCRIPT_NAME'] = '/install/index.php'; require __DIR__ . '/../public/install/index.php'; return true; }
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/../public/index.php';
