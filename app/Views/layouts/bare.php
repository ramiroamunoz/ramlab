<?php use RamLab\Core\App; ?><!doctype html>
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
<?= $content ?>
<script src="<?= e(asset('js/core/app.js')) ?>"></script>
<?php foreach ($scripts ?? [] as $s): ?><script src="<?= e($s) ?>"></script><?php endforeach; ?>
</body>
</html>
