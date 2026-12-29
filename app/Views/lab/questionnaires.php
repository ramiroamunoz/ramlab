<?php \RamLab\Core\View::set('title', 'Cuestionarios'); ?>
<div class="pagehead"><div><div class="eyebrow">Laboratorio</div><h1>Cuestionarios</h1><p>Instrumentos para aplicar antes o después de un juego. Las respuestas se exportan junto con las decisiones de cada participante.</p></div></div>
<div class="split">
  <div class="card">
    <div class="table-wrap"><table>
      <thead><tr><th>Cuestionario</th><th class="num">Preguntas</th><th class="num">Usado en</th><th>Creado</th></tr></thead>
      <tbody>
      <?php if (!$rows): ?><tr><td colspan="4" class="empty">Todavía no hay cuestionarios.</td></tr><?php endif; ?>
      <?php foreach ($rows as $q): ?>
        <tr>
          <td><a href="<?= e(url('lab/cuestionarios/' . $q['id'])) ?>"><strong><?= e($q['title']) ?></strong></a><?= $q['description'] ? '<br><span class="small muted">' . e(mb_strimwidth($q['description'], 0, 110, '…')) . '</span>' : '' ?></td>
          <td class="num"><?= (int) $q['n'] ?></td>
          <td class="num"><?= (int) $q['used'] ?> exp.</td>
          <td class="small nowrap"><?= e(fmt_dt($q['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
  <div class="card">
    <h2>Nuevo cuestionario</h2>
    <form method="post" action="<?= e(url('lab/cuestionarios')) ?>">
      <?= csrf_field() ?>
      <div class="field"><label for="title">Título</label><input id="title" name="title" type="text" maxlength="200" placeholder="Ej.: Datos sociodemográficos"><?php if (isset($errors['title'])): ?><div class="err"><?= e($errors['title']) ?></div><?php endif; ?></div>
      <div class="field"><label for="description">Descripción (opcional)</label><textarea id="description" name="description" rows="3" maxlength="2000"></textarea></div>
      <button class="btn primary block" type="submit">Crear y agregar preguntas</button>
    </form>
  </div>
</div>
