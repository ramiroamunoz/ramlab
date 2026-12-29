<?php use RamLab\Core\Session; \RamLab\Core\View::set('title', 'Ingresar'); \RamLab\Core\View::set('narrow', true); ?>
<div style="max-width:420px;margin:24px auto">
  <div class="card">
    <div class="eyebrow">Docentes e investigadores</div>
    <h1>Ingresar a RAM LAB</h1>
    <?php if (!empty($errors['email'])): ?><div class="flash error"><?= e($errors['email']) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('login')) ?>" novalidate>
      <?= csrf_field() ?>
      <div class="field">
        <label for="email">Correo electrónico</label>
        <input id="email" name="email" type="email" autocomplete="username" required value="<?= e(Session::old('email')) ?>">
      </div>
      <div class="field">
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
      </div>
      <button class="btn primary block" type="submit">Ingresar</button>
    </form>
    <p class="small muted" style="margin:16px 0 0">¿Es participante? <a href="<?= e(url('jugar')) ?>">Ingrese con el código de la sesión</a>. Las cuentas de docente las crea el administrador.</p>
  </div>
</div>
