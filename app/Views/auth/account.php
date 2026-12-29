<?php \RamLab\Core\View::set('title', 'Mi cuenta'); \RamLab\Core\View::set('narrow', true); ?>
<div class="pagehead"><div><div class="eyebrow">Mi cuenta</div><h1><?= e($user['name']) ?></h1><p><?= e($user['email']) ?> · <?= e(implode(', ', $user['roles'])) ?></p></div></div>
<div class="card">
  <h2>Cambiar contraseña</h2>
  <form method="post" action="<?= e(url('cuenta/clave')) ?>">
    <?= csrf_field() ?>
    <div class="field"><label for="current">Contraseña actual</label><input id="current" name="current" type="password" autocomplete="current-password" class="<?= isset($errors['current']) ? 'invalid' : '' ?>"><?php if (isset($errors['current'])): ?><div class="err"><?= e($errors['current']) ?></div><?php endif; ?></div>
    <div class="formgrid">
      <div class="field"><label for="password">Nueva contraseña</label><input id="password" name="password" type="password" autocomplete="new-password" class="<?= isset($errors['password']) ? 'invalid' : '' ?>"><div class="hint">Al menos 10 caracteres.</div><?php if (isset($errors['password'])): ?><div class="err"><?= e($errors['password']) ?></div><?php endif; ?></div>
      <div class="field"><label for="password_confirm">Repetir nueva contraseña</label><input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" class="<?= isset($errors['password_confirm']) ? 'invalid' : '' ?>"><?php if (isset($errors['password_confirm'])): ?><div class="err"><?= e($errors['password_confirm']) ?></div><?php endif; ?></div>
    </div>
    <button class="btn navy" type="submit">Guardar contraseña</button>
  </form>
</div>
