<?php use RamLab\Core\App; \RamLab\Core\View::set('title', 'Sistema'); ?>
<div class="pagehead">
  <div><div class="eyebrow">Administración</div><h1>Sistema</h1><p>Versión instalada, actualizaciones de la base de datos y copias de seguridad.</p></div>
</div>

<?php if ($pending): ?>
<div class="flash info">
  <strong>Hay una actualización pendiente.</strong> Subió archivos de una versión nueva y la base de datos necesita <?= count($pending) ?> cambio(s): <?= e(implode(', ', $pending)) ?>.
  Mientras tanto, docentes y participantes ven una página de mantenimiento.
</div>
<?php endif; ?>

<div class="split">
  <div class="stack">
    <div class="card">
      <div class="cardhead"><h2>Actualización</h2></div>
      <p class="muted">Antes de aplicar cambios se guarda automáticamente un respaldo completo de la base de datos. Después se sincroniza el catálogo de juegos.</p>
      <form method="post" action="<?= e(url('admin/sistema/actualizar')) ?>" <?= $pending ? 'data-confirm="Se guardará un respaldo y se aplicarán los cambios. ¿Continuar?"' : '' ?>>
        <?= csrf_field() ?>
        <button class="btn <?= $pending ? 'primary big' : 'ghost' ?>" type="submit"><?= $pending ? 'Aplicar actualización' : 'Verificar y sincronizar catálogo' ?></button>
      </form>
      <h3 style="margin-top:20px">Cambios aplicados</h3>
      <div class="table-wrap"><table>
        <thead><tr><th>Migración</th><th>Aplicada</th></tr></thead>
        <tbody>
        <?php foreach ($applied as $m): ?><tr><td class="mono small"><?= e($m['migration']) ?></td><td class="small"><?= e(fmt_dt($m['applied_at'])) ?></td></tr><?php endforeach; ?>
        <?php foreach ($pending as $m): ?><tr><td class="mono small"><?= e($m) ?></td><td><span class="tag paused">Pendiente</span></td></tr><?php endforeach; ?>
        </tbody>
      </table></div>
    </div>

    <div class="card">
      <div class="cardhead"><h2>Copias de seguridad</h2>
        <form method="post" action="<?= e(url('admin/sistema/respaldo')) ?>"><?= csrf_field() ?><button class="btn navy small" type="submit">Crear respaldo ahora</button></form>
      </div>
      <?php if (!$backups): ?>
        <p class="muted" style="margin:0">Todavía no hay respaldos.</p>
      <?php else: ?>
      <div class="table-wrap"><table>
        <thead><tr><th>Archivo</th><th class="num">Tamaño</th><th>Fecha</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($backups as $b): ?>
          <tr>
            <td class="mono small"><?= e($b['filename']) ?></td>
            <td class="num small"><?= number_format($b['size'] / 1024, 0, ',', '.') ?> KB</td>
            <td class="small nowrap"><?= e(date('d/m/Y H:i', $b['mtime'])) ?></td>
            <td class="nowrap">
              <a class="btn small ghost" href="<?= e(url('admin/sistema/respaldo/descargar?f=' . rawurlencode($b['filename']))) ?>">Descargar</a>
              <form class="inline" method="post" action="<?= e(url('admin/sistema/respaldo/eliminar')) ?>" data-confirm="¿Eliminar este respaldo del servidor?"><?= csrf_field() ?><input type="hidden" name="f" value="<?= e($b['filename']) ?>"><button class="btn small danger" type="submit">Eliminar</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php endif; ?>
      <p class="small muted" style="margin:12px 0 0">Para restaurar: descargue el archivo y use cPanel › phpMyAdmin › Importar sobre la base de RAM LAB. Conserve copias fuera del servidor.</p>
    </div>
  </div>
  <aside class="card">
    <h3>Instalación</h3>
    <dl class="kv small">
      <dt>RAM LAB</dt><dd><?= e(App::config('version')) ?></dd>
      <dt>PHP</dt><dd><?= e($php) ?></dd>
      <dt>MySQL</dt><dd><?= e($mysql) ?></dd>
      <dt>Módulos de juego</dt><dd><?= (int) $modules ?></dd>
      <dt>Zona horaria</dt><dd><?= e(date_default_timezone_get()) ?></dd>
    </dl>
    <h3 style="margin-top:18px">Cómo actualizar</h3>
    <ol class="small" style="padding-left:1.2em">
      <li>Cree un respaldo y descárguelo.</li>
      <li>Suba el ZIP nuevo y extráigalo sobre la carpeta <code>ramlab</code>, sin borrar <code>config/local.php</code> ni <code>storage/</code>.</li>
      <li>Vuelva a esta página y pulse «Aplicar actualización».</li>
    </ol>
  </aside>
</div>
