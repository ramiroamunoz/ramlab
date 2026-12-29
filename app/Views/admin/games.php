<?php \RamLab\Core\View::set('title', 'Catálogo de juegos'); ?>
<div class="pagehead">
  <div><div class="eyebrow">Administración</div><h1>Catálogo de juegos</h1><p><?= (int) $modules ?> módulo(s) encontrados en la carpeta <code>games/</code>. Para agregar un juego, copie su carpeta y sincronice.</p></div>
  <form method="post" action="<?= e(url('admin/juegos/sincronizar')) ?>"><?= csrf_field() ?><button class="btn navy" type="submit">Sincronizar catálogo</button></form>
</div>
<div class="card">
  <div class="table-wrap"><table>
    <thead><tr><th>Juego</th><th>Categoría</th><th>Familia</th><th>Tipo</th><th>Módulo</th><th>Versión</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    <?php if (!$games): ?><tr><td colspan="8" class="empty">No hay juegos inscritos. Pulse «Sincronizar catálogo».</td></tr><?php endif; ?>
    <?php foreach ($games as $g): ?>
      <tr>
        <td><strong><?= e($g['title']) ?></strong><br><span class="small muted mono"><?= e($g['game_key']) ?></span></td>
        <td class="small"><?= e($g['cat_code']) ?>. <?= e($g['category']) ?></td>
        <td><?= e($g['family']) ?></td>
        <td><span class="tag <?= e($g['type']) ?>"><?= $g['type'] === 'classic' ? 'Clásico documentado' : 'Simulación didáctica' ?></span></td>
        <td class="mono small"><?= e($g['module_key']) ?></td>
        <td class="mono small"><?= e($g['semver']) ?> <span class="muted">(<?= (int) $g['versions'] ?>)</span></td>
        <td><span class="tag <?= e($g['status']) ?>"><?= $g['status'] === 'enabled' ? 'Habilitado' : 'Deshabilitado' ?></span></td>
        <td><form method="post" action="<?= e(url('admin/juegos/' . $g['id'] . '/estado')) ?>"><?= csrf_field() ?><button class="btn small ghost" type="submit"><?= $g['status'] === 'enabled' ? 'Deshabilitar' : 'Habilitar' ?></button></form></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<p class="small muted" style="margin-top:14px">Cada versión publicada de un juego queda congelada. Los experimentos existentes siguen usando la versión con la que se crearon, aunque el juego se actualice o se deshabilite.</p>
