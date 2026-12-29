<?php
use RamLab\Core\App;
use RamLab\Core\Auth;

$path = '/' . trim(substr(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', strlen(App::basePath())), '/');
$on = static fn (string $prefix) => str_starts_with($path, $prefix) ? 'on' : '';
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<title><?= isset($title) ? e($title) . ' · ' : '' ?>RAM LAB</title>
<link rel="icon" href="<?= e(asset('img/favicon.ico')) ?>" sizes="48x48">
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<link rel="manifest" href="<?= e(url('site.webmanifest')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body data-base="<?= e(App::baseUrl()) ?>">
<header class="topbar" id="topbar">
  <div class="inner">
    <a class="brand" href="<?= e(url($user ? 'lab' : '')) ?>">
      <img class="mark" src="<?= e(asset('img/mark.svg')) ?>" alt="" width="24" height="26">
      <span>RAM LAB<small>Research, Analytics &amp; Behavioral Laboratory</small></span>
    </a>
    <button class="menu-toggle" type="button" data-toggle-menu aria-label="Abrir menú">&#9776;</button>
    <?php if ($user): ?>
    <nav class="nav" aria-label="Principal">
      <?php if (Auth::hasAnyRole(['docente', 'investigador'])): ?>
        <a class="<?= $path === '/lab' ? 'on' : '' ?>" href="<?= e(url('lab')) ?>">Panel</a>
        <a class="<?= $on('/lab/biblioteca') ?>" href="<?= e(url('lab/biblioteca')) ?>">Biblioteca</a>
        <a class="<?= $on('/lab/disenos') ?>" href="<?= e(url('lab/disenos')) ?>">Diseños</a>
        <a class="<?= $on('/lab/experimentos') ?: $on('/lab/sesiones') ?>" href="<?= e(url('lab/experimentos')) ?>">Experimentos</a>
        <a class="<?= $on('/lab/cuestionarios') ?>" href="<?= e(url('lab/cuestionarios')) ?>">Cuestionarios</a>
        <a class="<?= $on('/lab/ayuda') ?>" href="<?= e(url('lab/ayuda')) ?>">Ayuda</a>
      <?php endif; ?>
      <?php if (Auth::hasRole('admin')): ?>
        <a class="<?= $on('/admin/usuarios') ?>" href="<?= e(url('admin/usuarios')) ?>">Usuarios</a>
        <a class="<?= $on('/admin/juegos') ?>" href="<?= e(url('admin/juegos')) ?>">Catálogo</a>
        <a class="<?= $on('/admin/auditoria') ?>" href="<?= e(url('admin/auditoria')) ?>">Auditoría</a>
        <a class="<?= $on('/admin/sistema') ?>" href="<?= e(url('admin/sistema')) ?>">Sistema</a>
      <?php endif; ?>
    </nav>
    <div class="usermenu">
      <a class="linkbtn" href="<?= e(url('cuenta')) ?>"><?= e($user['name']) ?></a>
      <form method="post" action="<?= e(url('logout')) ?>"><?= csrf_field() ?><button class="linkbtn" type="submit">Salir</button></form>
    </div>
    <?php else: ?>
    <nav class="nav"></nav>
    <div class="usermenu">
      <a class="linkbtn" href="<?= e(url('jugar')) ?>">Participar con código</a>
      <a class="btn small primary" href="<?= e(url('login')) ?>">Ingresar</a>
    </div>
    <?php endif; ?>
  </div>
</header>
<?php if (!empty($fullBleed)): ?>
<?php foreach ($flash as $f): ?><div class="wrap" style="padding-bottom:0"><div class="flash <?= e($f['type']) ?>"><?= e($f['message']) ?></div></div><?php endforeach; ?>
<?= $content ?>
<?php else: ?>
<main class="wrap<?= !empty($narrow) ? ' narrow' : '' ?>">
  <?php foreach ($flash as $f): ?><div class="flash <?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div><?php endforeach; ?>
  <?= $content ?>
</main>
<?php endif; ?>
<footer class="footer"><div class="inner"><span>RAM LAB <?= e(App::config('version')) ?> · Laboratorio de juegos y experimentos de comportamiento</span><span>Ramiro Muñoz-Arévalo · <a href="https://ramiromunoz.org" target="_blank" rel="noopener">ramiromunoz.org</a></span></div></footer>
<script src="<?= e(asset('js/core/app.js')) ?>"></script>
<?php foreach ($scripts ?? [] as $s): ?><script src="<?= e($s) ?>"></script><?php endforeach; ?>
</body>
</html>
