<?php
/** Informe imprimible. El PDF lo genera el navegador (Imprimir > Guardar como PDF). */
$pv = $d->provenance;
$t = $pv['totals'];
$research = $pv['purpose'] === 'research';
$n = static fn ($x, int $dec = 2) => $x === null || $x === '' ? '—' : number_format((float) $x, $dec, ',', '.');
$modes = ['block' => 'Aleatorización por bloques permutados', 'simple' => 'Aleatorización simple ponderada', 'session' => 'Una condición por sesión'];
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Informe · <?= e($e['title']) ?></title>
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= e(asset('css/report.css')) ?>">
<script src="<?= e(asset('js/panels/report.js')) ?>" defer></script>
</head>
<body>
<div class="toolbar noprint">
  <button type="button" data-print>Imprimir o guardar como PDF</button>
  <span>El PDF lo genera su navegador: en el cuadro de impresión elija «Guardar como PDF» y tamaño Carta.</span>
</div>
<main>
<header class="rep-head">
  <img src="<?= e(asset('img/mark.svg')) ?>" alt="" width="44" height="44">
  <div><div class="brand">RAM LAB · Research, Analytics &amp; Behavioral Laboratory</div>
  <h1><?= e($e['title']) ?></h1>
  <div class="sub"><?= e((string) $game) ?> · Informe de resultados · <?= e(gmdate('d/m/Y H:i')) ?> UTC</div></div>
</header>

<p class="badge <?= $research ? 'research' : 'teaching' ?>"><?= $research ? 'Datos de investigación' : 'Datos de docencia' ?></p>
<p class="note"><?= e($pv['data_use']) ?></p>

<h2>1. Registro del diseño</h2>
<table class="kv">
  <tr><th>Experimento</th><td>id <?= (int) $e['id'] ?> · <?= e($pv['experiment']['module']) ?></td></tr>
  <tr><th>Semilla</th><td class="mono"><?= e($pv['seed']) ?></td></tr>
  <tr><th>Configuración congelada</th><td><?= e($pv['locked_at'] ? fmt_dt($pv['locked_at']) : 'sin congelar') ?><?php if ($pv['config_hash_sha256']): ?><br><span class="mono small"><?= e($pv['config_hash_sha256']) ?></span><?php endif; ?></td></tr>
  <tr><th>Asignación</th><td><?= e($modes[$pv['assignment']] ?? $pv['assignment']) ?></td></tr>
  <?php if ($research): ?><tr><th>Aprobación ética</th><td><?= e($pv['ethics_ref'] ?: 'no registrada') ?></td></tr><?php endif; ?>
  <tr><th>Datos incluidos</th><td><?= $humans ? 'Solo participantes humanos' : 'Participantes humanos y agentes programados' ?></td></tr>
</table>

<h3>Condiciones</h3>
<table>
  <thead><tr><th>Código</th><th>Rótulo</th><th class="num">Peso</th><th>Parámetros que cambia</th></tr></thead>
  <tbody><?php foreach ($pv['conditions'] as $c): ?>
    <tr><td class="mono"><?= e($c['code']) ?></td><td><?= e($c['label']) ?></td><td class="num"><?= (int) $c['weight'] ?></td>
      <td class="small"><?= $c['overrides'] ? e(implode('; ', array_map(static fn ($k, $v) => $k . ' = ' . (is_bool($v) ? ($v ? 'sí' : 'no') : (string) $v), array_keys((array) $c['overrides']), (array) $c['overrides']))) : 'ninguno (configuración base)' ?></td></tr>
  <?php endforeach; ?></tbody>
</table>

<?php if ($research && $pv['consent_versions']): ?>
<h3>Consentimiento informado</h3>
<table>
  <thead><tr><th class="num">Versión</th><th>Publicada</th><th class="num">Aceptada por</th><th>SHA-256 del texto</th></tr></thead>
  <tbody><?php foreach ($pv['consent_versions'] as $c): ?>
    <tr><td class="num"><?= (int) $c['version'] ?></td><td><?= e(fmt_dt($c['published_at'])) ?></td><td class="num"><?= (int) $c['accepted_by'] ?></td><td class="mono small"><?= e($c['sha256']) ?></td></tr>
  <?php endforeach; ?></tbody>
</table>
<?php endif; ?>

<h2>2. Totales de control</h2>
<p>Estos valores coinciden con el panel de resultados (con el mismo filtro) y con los archivos exportados; los guiones de SPSS y R los vuelven a calcular.</p>
<table class="kv">
  <tr><th>Observaciones (participante × ronda)</th><td class="num"><?= (int) $t['n_rows'] ?></td></tr>
  <tr><th>Participantes</th><td class="num"><?= (int) $t['n_participants'] ?></td></tr>
  <tr><th>Rondas</th><td class="num"><?= (int) $t['n_rounds'] ?></td></tr>
  <tr><th>Suma de pagos</th><td class="num"><?= $n($t['sum_payoff']) ?></td></tr>
  <tr><th>Pago medio por observación</th><td class="num"><?= $n($t['mean_payoff'], 3) ?></td></tr>
</table>

<?php if (count($conditions) > 1): ?>
<h2>3. Comparación descriptiva por condición</h2>
<table>
  <thead><tr><th>Condición</th><th class="num">Participantes</th><th class="num">Observaciones</th><th class="num">Pago medio</th><th class="num">Mediana</th><th class="num">DE</th></tr></thead>
  <tbody><?php foreach ($conditions as $c): ?>
    <tr><td class="mono"><?= e($c['condition']) ?></td><td class="num"><?= (int) $c['participants'] ?></td><td class="num"><?= (int) $c['rows'] ?></td><td class="num"><?= $n($c['mean']) ?></td><td class="num"><?= $n($c['median']) ?></td><td class="num"><?= $n($c['sd']) ?></td></tr>
  <?php endforeach; ?></tbody>
</table>
<p class="note">Comparación descriptiva. Antes de afirmar diferencias entre condiciones, estime el efecto y su intervalo de confianza en SPSS, Jamovi o R, considerando que las observaciones de una misma persona y de un mismo grupo no son independientes.</p>
<?php endif; ?>

<h2><?= count($conditions) > 1 ? '4' : '3' ?>. Estadística descriptiva del juego</h2>
<?php foreach ($tables as $title => $rows): if (!$rows) { continue; } ?>
<h3><?= e($title) ?></h3>
<table>
  <thead><tr><th>Variable</th><th class="num">n</th><th class="num">Media</th><th class="num">Mediana</th><th class="num">DE</th><th class="num">Mín.</th><th class="num">Máx.</th></tr></thead>
  <tbody><?php foreach ($rows as $s): if (!$s['n']) { continue; } ?>
    <tr><td><?= e($s['label']) ?></td><td class="num"><?= (int) $s['n'] ?></td><td class="num"><?= $n($s['mean']) ?></td><td class="num"><?= $n($s['median']) ?></td><td class="num"><?= $n($s['sd']) ?></td><td class="num"><?= $n($s['min']) ?></td><td class="num"><?= $n($s['max']) ?></td></tr>
  <?php endforeach; ?></tbody>
</table>
<?php endforeach; ?>

<h2><?= count($conditions) > 1 ? '5' : '4' ?>. Diccionario de variables</h2>
<table class="dict">
  <thead><tr><th>Variable</th><th>Etiqueta</th><th>Escala</th><th>Tipo</th><th>Valores</th></tr></thead>
  <tbody><?php foreach ($d->dictionaryRows() as $v): ?>
    <tr><td class="mono"><?= e($v['variable']) ?></td><td><?= e($v['etiqueta']) ?></td><td><?= e($v['escala']) ?></td><td><?= e($v['tipo']) ?></td><td class="small"><?= e($v['valores']) ?></td></tr>
  <?php endforeach; ?></tbody>
</table>

<footer>RAM LAB <?= e(\RamLab\Core\App::config('version', '')) ?> · Ramiro Muñoz-Arévalo · ramiromunoz.org</footer>
</main>
</body>
</html>
