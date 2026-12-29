<?php
use RamLab\Core\Session;
\RamLab\Core\View::set('title', $q['title']);
\RamLab\Core\View::set('scripts', [asset('js/panels/questionnaire-builder.js')]);
$typeNames = $types;
?>
<div class="pagehead">
  <div><div class="eyebrow"><a href="<?= e(url('lab/cuestionarios')) ?>">Cuestionarios</a></div><h1><?= e($q['title']) ?></h1><p><?= e($q['description'] ?? '') ?></p></div>
  <div class="row">
    <a class="btn ghost" href="<?= e(url('lab/cuestionarios/' . $q['id'] . '/vista-previa')) ?>">Vista previa</a>
    <form class="inline" method="post" action="<?= e(url('lab/cuestionarios/' . $q['id'] . '/duplicar')) ?>"><?= csrf_field() ?><button class="btn ghost" type="submit">Duplicar</button></form>
  </div>
</div>
<?php if ($locked): ?><div class="flash info">Este cuestionario se usa en un experimento con la configuración congelada, por eso no puede modificarse. Duplíquelo para crear una versión editable.</div><?php endif; ?>
<?php if (isset($errors['question'])): ?><div class="flash error"><?= e($errors['question']) ?></div><?php endif; ?>

<div class="split">
  <div class="card">
    <h2>Preguntas</h2>
    <?php if (!$questions): ?><p class="muted">Agregue la primera pregunta con el formulario de la derecha.</p><?php endif; ?>
    <?php foreach ($questions as $i => $x): ?>
      <div style="padding:12px 0;border-bottom:1px solid var(--rl-line)">
        <div class="row between" style="align-items:flex-start">
          <div style="flex:1;min-width:220px">
            <div class="small muted"><span class="mono"><?= e($x['code']) ?></span> · <?= e($typeNames[$x['type']]) ?><?= $x['required'] ? '' : ' · opcional' ?><?= $x['randomize'] ? ' · orden aleatorio' : '' ?></div>
            <strong><?= ($i + 1) . '. ' . e($x['prompt']) ?></strong>
            <?php if (!empty($x['options']['options'])): ?><div class="small muted"><?= e(implode(' · ', array_map(static fn ($o) => $o['value'] . ' = ' . $o['label'], $x['options']['options']))) ?></div><?php endif; ?>
            <?php if (!empty($x['options']['items'])): ?><div class="small muted">Ítems: <?= e(implode(' · ', array_column($x['options']['items'], 'label'))) ?></div><?php endif; ?>
            <?php if (!empty($x['options']['points'])): ?><div class="small muted">Escala 1–<?= (int) $x['options']['points'] ?>: <?= e($x['options']['left']) ?> … <?= e($x['options']['right']) ?></div><?php endif; ?>
            <?php if ($x['show_if']): ?><div class="small" style="color:var(--rl-violet)">Se muestra si «<?= e($x['show_if']['code']) ?>» = <?= e($x['show_if']['equals']) ?></div><?php endif; ?>
          </div>
          <?php if (!$locked): ?>
          <div class="row" style="gap:6px">
            <form class="inline" method="post" action="<?= e(url('lab/cuestionarios/' . $q['id'] . '/preguntas/' . $x['id'] . '/mover')) ?>"><?= csrf_field() ?><input type="hidden" name="dir" value="up"><button class="btn small ghost" type="submit" aria-label="Subir" <?= $i === 0 ? 'disabled' : '' ?>>↑</button></form>
            <form class="inline" method="post" action="<?= e(url('lab/cuestionarios/' . $q['id'] . '/preguntas/' . $x['id'] . '/mover')) ?>"><?= csrf_field() ?><input type="hidden" name="dir" value="down"><button class="btn small ghost" type="submit" aria-label="Bajar" <?= $i === count($questions) - 1 ? 'disabled' : '' ?>>↓</button></form>
            <form class="inline" method="post" action="<?= e(url('lab/cuestionarios/' . $q['id'] . '/preguntas/' . $x['id'] . '/eliminar')) ?>" data-confirm="¿Eliminar la pregunta «<?= e($x['code']) ?>»?"><?= csrf_field() ?><button class="btn small danger" type="submit">Eliminar</button></form>
          </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (!$locked): ?>
  <div class="card" style="position:sticky;top:80px">
    <h2>Agregar pregunta</h2>
    <form method="post" action="<?= e(url('lab/cuestionarios/' . $q['id'] . '/preguntas')) ?>" id="qbuilder">
      <?= csrf_field() ?>
      <div class="field"><label for="type">Tipo</label>
        <select id="type" name="type"><?php foreach ($types as $k => $label): ?><option value="<?= e($k) ?>" <?= Session::old('type', 'single') === $k ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="prompt">Enunciado</label><textarea id="prompt" name="prompt" rows="2" maxlength="2000"><?= e(Session::old('prompt')) ?></textarea></div>
      <div class="field" data-for="single multiple"><label for="options">Alternativas (una por línea)</label><textarea id="options" name="options" rows="4"><?= e(Session::old('options')) ?></textarea><div class="hint">Se codifican 1, 2, 3… en el orden escrito.</div></div>
      <div class="field" data-for="matrix"><label for="items">Ítems de la matriz (uno por línea)</label><textarea id="items" name="items" rows="4"><?= e(Session::old('items')) ?></textarea></div>
      <div class="formgrid" data-for="likert matrix">
        <div class="field"><label for="points">Puntos de la escala</label><select id="points" name="points"><option value="5">5</option><option value="7">7</option></select></div>
        <div class="field"></div>
        <div class="field"><label for="left">Etiqueta del 1</label><input id="left" name="left" type="text" value="<?= e(Session::old('left', 'Totalmente en desacuerdo')) ?>"></div>
        <div class="field"><label for="right">Etiqueta del máximo</label><input id="right" name="right" type="text" value="<?= e(Session::old('right', 'Totalmente de acuerdo')) ?>"></div>
      </div>
      <div class="formgrid" data-for="number">
        <div class="field"><label for="min">Mínimo (opcional)</label><input id="min" name="min" type="number" step="any"></div>
        <div class="field"><label for="max">Máximo (opcional)</label><input id="max" name="max" type="number" step="any"></div>
      </div>
      <div class="formgrid">
        <div class="field"><label for="code">Código de variable</label><input id="code" name="code" type="text" maxlength="40" placeholder="Automático (q1, q2…)" value="<?= e(Session::old('code')) ?>"></div>
        <div class="field"></div>
      </div>
      <label class="check" data-for="single multiple matrix"><input type="checkbox" name="randomize" value="1"> Presentar alternativas en orden aleatorio</label>
      <label class="check" style="margin:10px 0 14px"><input type="checkbox" name="optional" value="1"> Respuesta opcional</label>
      <details style="margin-bottom:14px"><summary class="small" style="cursor:pointer">Mostrar solo si se cumple una condición</summary>
        <div class="formgrid" style="margin-top:10px">
          <div class="field"><label for="show_if_code">Código de una pregunta anterior</label><input id="show_if_code" name="show_if_code" type="text" maxlength="40"></div>
          <div class="field"><label for="show_if_value">Valor de respuesta</label><input id="show_if_value" name="show_if_value" type="text" maxlength="40" placeholder="Ej.: 1"></div>
        </div>
      </details>
      <button class="btn primary block" type="submit">Agregar pregunta</button>
    </form>
  </div>
  <?php endif; ?>
</div>
