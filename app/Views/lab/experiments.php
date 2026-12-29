<?php \RamLab\Core\View::set('title', 'Experimentos'); ?>
<div class="pagehead">
  <div><div class="eyebrow">Laboratorio</div><h1>Experimentos<?= $archived ? ' archivados' : '' ?></h1><p>Un experimento fija el juego y su configuración; cada vez que lo use en clase abre una sesión nueva.</p></div>
  <div class="row">
    <a class="btn ghost" href="<?= e(url('lab/experimentos' . ($archived ? '' : '?ver=archivados'))) ?>"><?= $archived ? 'Ver activos' : 'Ver archivados' ?></a>
    <a class="btn primary" href="<?= e(url('lab/biblioteca')) ?>">Nuevo experimento</a>
  </div>
</div>
<div class="card">
  <div class="table-wrap"><table>
    <thead><tr><th>Experimento</th><th>Juego</th><th>Propósito</th><th>Estado</th><th class="num">Sesiones</th><th class="num">Participantes</th><th>Creado</th><?php if (in_array('admin', $user['roles'], true)): ?><th>Responsable</th><?php endif; ?></tr></thead>
    <tbody>
    <?php if (!$rows): ?><tr><td colspan="8" class="empty"><?= $archived ? 'No hay experimentos archivados.' : 'Todavía no hay experimentos. Elija un juego en la biblioteca para crear el primero.' ?></td></tr><?php endif; ?>
    <?php foreach ($rows as $x): ?>
      <tr>
        <td><a href="<?= e(url('lab/experimentos/' . $x['id'])) ?>"><strong><?= e($x['title']) ?></strong></a></td>
        <td class="small"><span class="gamechip cat-<?= e($x['cat_code'] ?? '') ?>"><span class="gameicon xs"><?= icon($x['game_icon'] ?? null) ?></span><?= e($x['game_title']) ?></span></td>
        <td><span class="tag <?= e($x['purpose']) ?>"><?= $x['purpose'] === 'research' ? 'Investigación' : 'Docencia' ?></span></td>
        <td><span class="tag <?= e($x['status']) ?>"><?= ['draft' => 'Borrador', 'locked' => 'Configuración congelada', 'archived' => 'Archivado'][$x['status']] ?></span></td>
        <td class="num"><?= (int) $x['sessions'] ?></td>
        <td class="num"><?= (int) $x['participants'] ?></td>
        <td class="small nowrap"><?= e(fmt_dt($x['created_at'])) ?></td>
        <?php if (in_array('admin', $user['roles'], true)): ?><td class="small"><?= e($x['owner']) ?></td><?php endif; ?>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
