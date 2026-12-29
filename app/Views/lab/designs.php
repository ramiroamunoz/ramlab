<?php
\RamLab\Core\View::set('title', 'Diseños');
$card = static function (array $d): string {
    $g = $d['g'];
    ob_start(); ?>
  <div class="card gamecard cat-<?= e($g['cat_code']) ?>">
    <div class="gamehead"><span class="gameicon"><?= icon($g['icon']) ?></span>
      <div><div class="gamecode"><?= e(game_code($g['cat_code'], $g['catalog_no'])) ?> · <?= e($g['title']) ?></div><h3><?= e($d['title']) ?></h3></div></div>
    <p><strong><?= e($d['question']) ?></strong></p>
    <?php if (!empty($d['summary'])): ?><p class="small"><?= e($d['summary']) ?></p><?php endif; ?>
    <div class="meta">
      <span class="tag"><?= count($d['conditions']) ?> condicion<?= count($d['conditions']) === 1 ? '' : 'es' ?></span>
      <?php if (!empty($d['user'])): ?>
        <span class="tag"><?= e($d['author']) ?></span>
        <span class="tag <?= $d['visibility'] === 'shared' ? 'classic' : '' ?>"><?= $d['visibility'] === 'shared' ? 'Compartido' : 'Privado' ?></span>
        <?php if ($d['uses']): ?><span class="tag">Usado <?= (int) $d['uses'] ?> vez<?= $d['uses'] === 1 ? '' : 'es' ?></span><?php endif; ?>
      <?php else: foreach ($d['conditions'] as $c): ?><span class="tag"><?= e($c['title']) ?></span><?php endforeach; endif; ?>
    </div>
    <div class="row"><a class="btn small primary" href="<?= e(url('lab/disenos/' . $d['key'])) ?>">Ver diseño</a></div>
  </div>
<?php return (string) ob_get_clean();
};
?>
<div class="pagehead"><div><div class="eyebrow">Diseños</div><h1>Diseños de experimentos listos para usar</h1>
  <p>Cada diseño compara dos o más condiciones de un mismo juego. Al usarlo se crea un experimento en borrador con sus condiciones, que puede revisar y modificar antes de abrir la primera sesión. Para guardar un experimento propio como diseño, use «Guardar como diseño» en la página del experimento.</p></div></div>

<div class="cathead"><h2>Mis diseños</h2><span class="count"><?= count($mine) ?></span></div>
<?php if (!$mine): ?><div class="card empty" style="margin-bottom:26px">Todavía no guardó diseños propios. Abra un experimento suyo y use «Guardar como diseño».</div><?php else: ?>
<div class="grid g2" style="margin-bottom:26px"><?php foreach ($mine as $d) { echo $card($d); } ?></div><?php endif; ?>

<?php if ($shared): ?>
<div class="cathead"><h2>Compartidos por otros docentes</h2><span class="count"><?= count($shared) ?></span></div>
<p class="small muted">Los comparten docentes e investigadores de esta instalación. RAM LAB no revisa su contenido: verifique sus referencias antes de usarlos en investigación.</p>
<div class="grid g2" style="margin-bottom:26px"><?php foreach ($shared as $d) { echo $card($d); } ?></div>
<?php endif; ?>

<div class="cathead"><h2>Biblioteca de RAM LAB</h2><span class="count"><?= count($designs) ?></span></div>
<p class="small muted">Diseños revisados, con referencias verificadas en las fichas de cada juego.</p>
<div class="grid g2"><?php foreach ($designs as $d) { echo $card($d); } ?></div>
