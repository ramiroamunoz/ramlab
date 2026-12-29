<?php \RamLab\Core\View::set('title', 'Auditoría'); ?>
<div class="pagehead">
  <div><div class="eyebrow">Administración</div><h1>Auditoría</h1><p>Últimos 300 registros de actividad: ingresos, cambios de usuarios, experimentos, sesiones y exportaciones.</p></div>
  <form method="get" action="<?= e(url('admin/auditoria')) ?>" class="row">
    <select name="accion" aria-label="Filtrar por acción" style="min-width:220px">
      <option value="">Todas las acciones</option>
      <?php foreach ($actions as $a): ?><option value="<?= e($a) ?>" <?= $a === $current ? 'selected' : '' ?>><?= e($a) ?></option><?php endforeach; ?>
    </select>
    <button class="btn ghost" type="submit">Filtrar</button>
  </form>
</div>
<div class="card">
  <div class="table-wrap"><table>
    <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Entidad</th><th>Detalle</th><th>IP</th></tr></thead>
    <tbody>
    <?php if (!$logs): ?><tr><td colspan="6" class="empty">Sin registros.</td></tr><?php endif; ?>
    <?php foreach ($logs as $l): ?>
      <tr>
        <td class="small nowrap"><?= e(fmt_dt($l['created_at'])) ?></td>
        <td class="small"><?= e($l['user_name'] ?? '—') ?></td>
        <td><span class="tag"><?= e($l['action']) ?></span></td>
        <td class="small mono"><?= e($l['entity']) ?><?= $l['entity_id'] ? ' #' . (int) $l['entity_id'] : '' ?></td>
        <td class="small mono" style="max-width:340px;word-break:break-word"><?= e($l['after_json'] ?? '') ?></td>
        <td class="small mono"><?= e($l['ip']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
