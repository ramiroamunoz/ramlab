<?php use RamLab\Core\App; ?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<meta name="theme-color" content="#142B4F">
<title><?= isset($title) ? e($title) . ' · ' : '' ?>RAM LAB</title>
<link rel="icon" href="<?= e(asset('img/favicon.ico')) ?>" sizes="48x48">
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<link rel="manifest" href="<?= e(url('site.webmanifest')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
<?php foreach ($styles ?? [] as $s): ?><link rel="stylesheet" href="<?= e($s) ?>"><?php endforeach; ?>
</head>
<body data-base="<?= e(App::baseUrl()) ?>">
<header class="playbar"><div class="inner">
  <span class="brand"><img class="mark" src="<?= e(asset('img/mark.svg')) ?>" alt="" width="24" height="26"><span>RAM LAB</span></span>
  <?php if (!empty($p['code'])): ?><span class="me" title="Su código anónimo"><?= e($p['code']) ?></span><?php endif; ?>
</div></header>
<main class="playwrap">
  <?php foreach ($flash as $f): ?><div class="flash <?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div><?php endforeach; ?>
  <?= $content ?>
</main>
<script src="<?= e(asset('js/core/app.js')) ?>"></script>
<?php foreach ($scripts ?? [] as $s): ?><script src="<?= e($s) ?>"></script><?php endforeach; ?>
</body>
</html>
