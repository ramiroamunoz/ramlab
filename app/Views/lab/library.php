<?php
\RamLab\Core\View::set('title', 'Biblioteca');
\RamLab\Core\View::set('scripts', [asset('js/panels/library.js')]);
$total = array_sum(array_map('count', $byCat));
?>
<div class="pagehead"><div><div class="eyebrow">Biblioteca</div><h1>Juegos y experimentos disponibles</h1>
  <p>Cada juego tiene un código con la letra de su categoría y su número en el catálogo maestro de 125 títulos, un ícono propio y una ficha con fundamento teórico, variables y referencias.</p></div></div>

<div class="card libtools">
  <label class="searchbox"><?= icon('search') ?><input type="search" data-q placeholder="Buscar por nombre, número (p. ej., 26 o B-26) o tema" aria-label="Buscar juegos" autocomplete="off"></label>
  <div class="chips" role="group" aria-label="Filtrar por categoría">
    <button type="button" class="chip on" data-cat="">Todas</button>
    <?php foreach ($cats as $c): if (empty($byCat[$c['code']])) { continue; } ?>
      <button type="button" class="chip cat-<?= e($c['code']) ?>" data-cat="<?= e($c['code']) ?>" title="<?= e($c['name']) ?>"><?= e($c['code']) ?> · <?= e(mb_strimwidth($c['name'], 0, 28, '…')) ?></button>
    <?php endforeach; ?>
  </div>
  <div class="small muted" data-count><?= $total ?> juegos</div>
</div>

<?php foreach ($cats as $c): if (empty($byCat[$c['code']])) { continue; } ?>
<section data-section="<?= e($c['code']) ?>">
  <div class="cathead cat-<?= e($c['code']) ?>"><span class="gameicon"><?= cat_icon($c['code']) ?></span><h2><?= e($c['code']) ?>. <?= e($c['name']) ?></h2><span class="count"><?= count($byCat[$c['code']]) ?> juego<?= count($byCat[$c['code']]) === 1 ? '' : 's' ?></span></div>
  <div class="grid g3" style="margin-bottom:26px">
  <?php foreach ($byCat[$c['code']] as $g):
    $code = game_code($c['code'], $g['catalog_no']);
    $also = $g['catalog_also'] ? array_map('intval', explode(',', $g['catalog_also'])) : [];
    $search = mb_strtolower(implode(' ', [$g['title'], $g['summary'], $code, $g['catalog_no'], implode(' ', $also), $c['name'], $g['module_key']]));
  ?>
    <div class="card gamecard cat-<?= e($c['code']) ?>" data-game data-cat="<?= e($c['code']) ?>" data-search="<?= e($search) ?>">
      <div class="gamehead">
        <span class="gameicon"><?= icon($g['icon']) ?></span>
        <div><div class="gamecode"><?= e($code) ?><?php if ($also): ?> <span class="muted">· también n.º <?= e(implode(', ', $also)) ?></span><?php endif; ?></div>
          <h3><?= e($g['title']) ?><?php if (!empty($g['added_version']) && $g['added_version'] === \RamLab\Core\App::config('version')): ?> <span class="tag new">Nuevo</span><?php endif; ?></h3></div>
      </div>
      <p><?= e($g['summary']) ?></p>
      <div class="meta">
        <span class="tag <?= e($g['type']) ?>"><?= $g['type'] === 'classic' ? 'Clásico documentado' : 'Simulación didáctica' ?></span>
        <span class="tag">Familia <?= e($g['family']) ?></span>
        <span class="tag"><?= (int) $g['min_players'] ?><?= $g['max_players'] != $g['min_players'] ? '–' . (int) $g['max_players'] : '' ?> por grupo</span>
      </div>
      <div class="row">
        <a class="btn small primary" href="<?= e(url('lab/experimentos/nuevo/' . $g['game_key'])) ?>">Crear experimento</a>
        <a class="btn small ghost" href="<?= e(url('lab/biblioteca/' . $g['game_key'])) ?>">Ver ficha</a>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
</section>
<?php endforeach; ?>
<div class="card empty" data-none hidden>Ningún juego coincide con la búsqueda.</div>
<?php if (!$byCat): ?><div class="card empty">No hay juegos habilitados. Un administrador debe sincronizar el catálogo.</div><?php endif; ?>
