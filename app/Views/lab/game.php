<?php \RamLab\Core\View::set('title', $game['title']); ?>
<div class="pagehead cat-<?= e($game['cat_code']) ?>">
  <div class="gamehead gamecard cat-<?= e($game['cat_code']) ?>" style="border:0;box-shadow:none;padding:0;background:none"><span class="gameicon"><?= icon($game['icon']) ?></span><div><div class="eyebrow"><?= e(game_code($game['cat_code'], $game['catalog_no'])) ?> · <?= e($game['category']) ?><?= $game['catalog_also'] ? ' · también n.º ' . e(str_replace(',', ', ', $game['catalog_also'])) : '' ?></div><h1><?= e($game['title']) ?></h1>
    <div class="row" style="margin-top:6px">
      <span class="tag <?= e($game['type']) ?>"><?= $game['type'] === 'classic' ? 'Experimento clásico documentado' : 'Simulación didáctica' ?></span>
      <span class="tag">Familia <?= e($game['family']) ?></span>
      <span class="tag">Módulo <?= e($game['module_key']) ?> v<?= e($manifest['version']) ?></span>
    </div>
  </div></div>
  <a class="btn primary" href="<?= e(url('lab/experimentos/nuevo/' . $game['game_key'])) ?>">Crear experimento con este juego</a>
</div>
<div class="split">
  <article class="card ficha"><?= $ficha ?></article>
  <aside class="card">
    <?php if (!empty($designs)): ?>
      <h3>Diseños listos para usar</h3>
      <?php foreach ($designs as $d): ?><p class="small"><a href="<?= e(url('lab/disenos/' . $d['key'])) ?>"><?= e($d['title']) ?></a> · <?= count($d['conditions']) ?> condiciones</p><?php endforeach; ?>
      <h3 style="margin-top:18px">Agentes programados</h3>
    <?php else: ?>
    <h3>Agentes programados</h3>
    <?php endif; ?>
    <?php foreach ($manifest['bots'] as $b): ?>
      <p class="small"><strong><?= e($b['name']) ?>.</strong> <?= e($b['description']) ?></p>
    <?php endforeach; ?>
    <h3 style="margin-top:18px">Variables que registra</h3>
    <ul class="small" style="padding-left:1.1em">
      <?php foreach ($manifest['variables'] as $v): ?><li><code><?= e($v['code']) ?></code> — <?= e($v['label']) ?></li><?php endforeach; ?>
    </ul>
  </aside>
</div>
