<?php \RamLab\Core\View::set('title', 'Participar'); ?>
<div class="card" style="margin-top:12px">
  <div class="eyebrow">Participante</div>
  <h1>Ingrese el código de la sesión</h1>
  <p class="muted">Su docente lo muestra en la pantalla. No necesita registrarse: recibirá un código anónimo.</p>
  <?php if (!empty($errors['code'])): ?><div class="flash error"><?= e($errors['code']) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('jugar')) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <div class="field">
      <label for="code">Código de 6 caracteres</label>
      <input id="code" name="code" type="text" maxlength="8" value="<?= e($code) ?>" required autocapitalize="characters" spellcheck="false"
             style="font-size:1.8rem;letter-spacing:.25em;text-align:center;font-weight:700;text-transform:uppercase" inputmode="text" autofocus>
    </div>
    <button class="btn primary block big" type="submit">Entrar a la sala</button>
  </form>
</div>
<?php if ($resume): ?>
<div class="card" style="margin-top:14px">
  <p style="margin:0 0 10px">Ya participa en una sesión activa como <strong class="mono"><?= e($resume['code']) ?></strong>.</p>
  <a class="btn navy block" href="<?= e(url('sala')) ?>">Volver a mi sala</a>
</div>
<?php endif; ?>
