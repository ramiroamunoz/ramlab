<?php
declare(strict_types=1);

/**
 * RAM LAB · instalador web.
 * Crea config/local.php, aplica las migraciones, carga los datos base,
 * inscribe los juegos y registra al administrador. Se bloquea al terminar.
 */
$root = is_file(dirname(__DIR__) . '/root.php') ? require dirname(__DIR__) . '/root.php' : dirname(__DIR__, 2);
require $root . '/app/Core/Autoloader.php';
RamLab\Core\Autoloader::register($root);
RamLab\Core\App::boot($root);
require $root . '/database/seeds/Seeder.php';

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Registry;

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
session_name('ramlab_install');
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

$lock = $root . '/storage/installed.lock';
$base = App::baseUrl();
$installed = is_file($lock);

$checks = [
    ['PHP 8.1 o superior (recomendado 8.3)', PHP_VERSION_ID >= 80100, 'Versión actual: ' . PHP_VERSION],
    ['Extensión PDO MySQL', extension_loaded('pdo_mysql'), 'Actívela en cPanel › Seleccionar versión de PHP'],
    ['Extensión mbstring', extension_loaded('mbstring'), ''],
    ['Extensión openssl', extension_loaded('openssl'), ''],
    ['Extensión json', extension_loaded('json'), ''],
    ['Carpeta config/ con permiso de escritura', is_writable($root . '/config'), 'Permisos 755 en cPanel › Administrador de archivos'],
    ['Carpeta storage/ con permiso de escritura', is_writable($root . '/storage') && is_writable($root . '/storage/logs'), 'Permisos 755 en storage/ y storage/logs/'],
    ['Reescritura de URL (.htaccess)', true, 'Se verifica al abrir la aplicación'],
];
$ok = !in_array(false, array_column($checks, 1), true);

$errors = [];
$done = false;
$v = static fn (string $k, string $d = '') => htmlspecialchars((string) ($_POST[$k] ?? $d), ENT_QUOTES, 'UTF-8');

if (!$installed && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        $errors[] = 'La sesión del formulario expiró. Recargue la página.';
    }
    $db = [
        'host' => trim((string) ($_POST['db_host'] ?? 'localhost')),
        'port' => (int) ($_POST['db_port'] ?? 3306),
        'name' => trim((string) ($_POST['db_name'] ?? '')),
        'user' => trim((string) ($_POST['db_user'] ?? '')),
        'pass' => (string) ($_POST['db_pass'] ?? ''),
    ];
    $adminName = trim((string) ($_POST['admin_name'] ?? ''));
    $adminEmail = mb_strtolower(trim((string) ($_POST['admin_email'] ?? '')));
    $adminPass = (string) ($_POST['admin_pass'] ?? '');
    if ($db['name'] === '' || $db['user'] === '') {
        $errors[] = 'Indique el nombre de la base de datos y el usuario.';
    }
    if ($adminName === '' || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Indique el nombre y un correo válido para el administrador.';
    }
    if (mb_strlen($adminPass) < 10) {
        $errors[] = 'La contraseña del administrador debe tener al menos 10 caracteres.';
    }
    if (!$ok) {
        $errors[] = 'Resuelva primero los requisitos marcados en rojo.';
    }
    if (!$errors) {
        try {
            $conn = new Database($db);
            App::setDb($conn);
            $conn->value('SELECT 1');
            $existing = (int) $conn->value('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = ? AND table_name = ?', [$db['name'], 'users']);
            if ($existing) {
                throw new RuntimeException('La base de datos ya contiene una instalación de RAM LAB. Use una base vacía.');
            }
            (new Migrator($conn, $root . '/database/migrations'))->migrate();
            Seeder::run($conn);
            Registry::sync($conn);
            $uid = $conn->insert('users', [
                'name' => $adminName, 'email' => $adminEmail,
                'password_hash' => password_hash($adminPass, defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT),
                'status' => 'active', 'created_at' => $conn->now(),
            ]);
            foreach (['admin', 'investigador'] as $role) {
                $rid = $conn->value('SELECT id FROM roles WHERE slug = ?', [$role]);
                $conn->insert('role_user', ['role_id' => $rid, 'user_id' => $uid]);
            }
            $config = "<?php\n// Generado por el instalador de RAM LAB el " . gmdate('Y-m-d H:i') . " UTC. No compartir.\nreturn " . var_export([
                'db' => $db,
                'app_key' => bin2hex(random_bytes(32)),
            ], true) . ";\n";
            if (file_put_contents($root . '/config/local.php', $config, LOCK_EX) === false) {
                throw new RuntimeException('No se pudo escribir config/local.php. Revise los permisos de la carpeta config/.');
            }
            @chmod($root . '/config/local.php', 0640);
            file_put_contents($lock, gmdate('c') . "\n");
            $done = true;
        } catch (Throwable $e) {
            $errors[] = $e instanceof PDOException
                ? 'No se pudo conectar o crear las tablas: ' . $e->getMessage()
                : $e->getMessage();
        }
    }
}
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Instalación · RAM LAB</title>
<link rel="icon" href="<?= htmlspecialchars($base) ?>/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/assets/css/app.css">
</head>
<body>
<header class="topbar"><div class="inner"><span class="brand"><img class="mark" src="<?= htmlspecialchars($base) ?>/assets/img/mark.svg" alt="" width="24" height="26"><span>RAM LAB<small>Instalación</small></span></span></div></header>
<main class="wrap narrow">
<?php if ($installed && !$done): ?>
  <div class="card">
    <h1>RAM LAB ya está instalado</h1>
    <p>El instalador quedó bloqueado. Para reinstalar, elimine <code>storage/installed.lock</code> y <code>config/local.php</code> desde el Administrador de archivos de cPanel y use una base de datos vacía.</p>
    <a class="btn primary" href="<?= htmlspecialchars($base) ?>/login">Ir al ingreso</a>
  </div>
<?php elseif ($done): ?>
  <div class="card">
    <div class="eyebrow">Listo</div>
    <h1>Instalación completada</h1>
    <p>Se crearon las tablas, los roles, el catálogo inicial (Ultimátum y Dictador) y su cuenta de administrador. El instalador quedó bloqueado.</p>
    <p class="small muted">Recomendación: configure en cPanel › Trabajos de cron la tarea <code>cron/close_stale.php</code> cada 15 minutos (opcional; cierra sesiones abandonadas).</p>
    <a class="btn primary big" href="<?= htmlspecialchars($base) ?>/login">Ingresar a RAM LAB</a>
  </div>
<?php else: ?>
  <div class="pagehead"><div><div class="eyebrow">Paso único</div><h1>Instalar RAM LAB</h1><p>Antes de continuar, cree en cPanel › Bases de datos MySQL una base vacía y un usuario con todos los privilegios sobre ella.</p></div></div>
  <div class="card" style="margin-bottom:18px">
    <h2>Requisitos del servidor</h2>
    <table><tbody>
    <?php foreach ($checks as [$label, $pass, $hint]): ?>
      <tr><td><?= htmlspecialchars($label) ?></td><td class="num"><span class="tag <?= $pass ? 'ok' : 'closed' ?>" style="<?= $pass ? '' : 'background:#FFF2F4;color:#9B0C24' ?>"><?= $pass ? 'Correcto' : 'Falta' ?></span></td></tr>
      <?php if (!$pass && $hint): ?><tr><td colspan="2" class="small muted"><?= htmlspecialchars($hint) ?></td></tr><?php endif; ?>
    <?php endforeach; ?>
    </tbody></table>
  </div>
  <?php foreach ($errors as $err): ?><div class="flash error"><?= htmlspecialchars($err) ?></div><?php endforeach; ?>
  <form method="post" class="card">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
    <h2>Base de datos</h2>
    <div class="formgrid">
      <div class="field"><label for="db_host">Servidor</label><input id="db_host" name="db_host" type="text" value="<?= $v('db_host', 'localhost') ?>"><div class="hint">En HostGator casi siempre es «localhost».</div></div>
      <div class="field"><label for="db_port">Puerto</label><input id="db_port" name="db_port" type="number" value="<?= $v('db_port', '3306') ?>"></div>
      <div class="field"><label for="db_name">Nombre de la base</label><input id="db_name" name="db_name" type="text" value="<?= $v('db_name') ?>" placeholder="usuariocpanel_ramlab"></div>
      <div class="field"><label for="db_user">Usuario de la base</label><input id="db_user" name="db_user" type="text" value="<?= $v('db_user') ?>" placeholder="usuariocpanel_ramlab"></div>
      <div class="field"><label for="db_pass">Contraseña de la base</label><input id="db_pass" name="db_pass" type="password" autocomplete="off"></div>
    </div>
    <h2 style="margin-top:10px">Administrador</h2>
    <div class="formgrid">
      <div class="field"><label for="admin_name">Nombre completo</label><input id="admin_name" name="admin_name" type="text" value="<?= $v('admin_name') ?>"></div>
      <div class="field"><label for="admin_email">Correo</label><input id="admin_email" name="admin_email" type="email" value="<?= $v('admin_email') ?>"></div>
      <div class="field"><label for="admin_pass">Contraseña (mínimo 10 caracteres)</label><input id="admin_pass" name="admin_pass" type="password" autocomplete="new-password"></div>
    </div>
    <button class="btn primary big block" type="submit" <?= $ok ? '' : 'disabled' ?>>Instalar</button>
  </form>
<?php endif; ?>
</main>
</body>
</html>
