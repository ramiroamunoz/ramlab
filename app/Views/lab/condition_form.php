<?php
use RamLab\Core\Session;
use RamLab\Core\View;
View::set('title', $cond ? 'Editar condición' : 'Nueva condición');
View::set('scripts', [asset('js/panels/experiment-form.js')]);
$action = url('lab/experimentos/' . $e['id'] . '/condiciones/' . ($cond ? $cond['id'] : 'nueva'));
$field = static function (string $key, array $def) use ($current, $errors): string {
    $def['default'] = $current[$key] ?? $def['default'];
    return View::partial('partials/param_field', ['group' => 'game', 'key' => $key, 'f' => $def, 'errors' => $errors]);
};
$err = static fn (string $k) => isset($errors[$k]) ? '<div class="err">' . e($errors[$k]) . '</div>' : '';
?>
<div class="pagehead">
  <div><div class="eyebrow"><?= e($e['title']) ?> · Tratamientos</div><h1><?= $cond ? 'Editar condición «' . e($cond['code']) . '»' : 'Nueva condición' ?></h1>
    <p>Cambie solo los parámetros que definen el tratamiento. El resto queda igual a la configuración base, y las rondas, el emparejamiento y los tiempos son comunes a todas las condiciones.</p></div>
  <a class="btn ghost" href="<?= e(url('lab/experimentos/' . $e['id'])) ?>">Volver al experimento</a>
</div>
<?php if ($errors): ?><div class="flash error">Revise los campos marcados: <?= e(array_values($errors)[0]) ?></div><?php endif; ?>
<form method="post" action="<?= e($action) ?>" id="expform" data-fixed="<?= e(json_encode((object) $ctx['fixed'])) ?>">
  <?= csrf_field() ?>
  <div class="split">
    <fieldset>
      <legend>Parámetros del juego en esta condición</legend>
      <?php foreach ($ctx['fields'] as $k => $def): ?><?= $field($k, $def) ?><?php endforeach; ?>
    </fieldset>
    <aside class="stack">
      <fieldset>
        <legend>Identificación</legend>
        <div class="field"><label for="code">Código (aparece en los datos exportados)</label>
          <input id="code" name="code" type="text" maxlength="30" value="<?= e(Session::old('code', $cond['code'] ?? '')) ?>" placeholder="p. ej., control" class="<?= isset($errors['code']) ? 'invalid' : '' ?>"><?= $err('code') ?></div>
        <div class="field"><label for="title">Rótulo</label>
          <input id="title" name="title" type="text" maxlength="160" value="<?= e(Session::old('title', $cond['label'] ?? '')) ?>" placeholder="p. ej., Con castigo" class="<?= isset($errors['title']) ? 'invalid' : '' ?>"><?= $err('title') ?></div>
        <div class="field"><label for="weight">Peso en la asignación</label>
          <input id="weight" name="weight" type="number" min="1" max="10" step="1" value="<?= e(Session::old('weight', (string) ($cond['weight'] ?? 1))) ?>" class="<?= isset($errors['weight']) ? 'invalid' : '' ?>">
          <div class="hint">Con pesos 1 y 1 la asignación es 50/50; con 2 y 1, dos de cada tres participantes reciben la primera condición.</div><?= $err('weight') ?></div>
        <?= $err('game') ?>
      </fieldset>
      <button class="btn primary" type="submit"><?= $cond ? 'Guardar cambios' : 'Agregar condición' ?></button>
    </aside>
  </div>
</form>
