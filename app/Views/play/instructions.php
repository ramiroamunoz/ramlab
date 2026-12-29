<?php \RamLab\Core\View::set('title', 'Instrucciones'); ?>
<div class="card">
  <div class="eyebrow"><?= e($game['title']) ?></div>
  <h1>Instrucciones</h1>
  <div class="instructions"><?= $instructions ?></div>
</div>
<?php if ($consent): ?>
<div class="card" style="margin-top:14px">
  <h2>Consentimiento informado</h2>
  <p class="small" style="white-space:pre-line"><?= e($consent) ?></p>
</div>
<?php endif; ?>
<div class="card" style="margin-top:14px">
  <form method="post" action="<?= e(url('sala/confirmar')) ?>">
    <?php if (!empty($consentId)): ?><input type="hidden" name="consent_id" value="<?= (int) $consentId ?>"><?php endif; ?>
    <?= csrf_field() ?>
    <label class="check" style="margin-bottom:16px">
      <input type="checkbox" name="accept" value="1" required>
      <span><?= $consent ? 'Leí las instrucciones y el consentimiento informado, y acepto participar de forma voluntaria y anónima.' : 'Leí las instrucciones y deseo participar.' ?></span>
    </label>
    <button class="btn primary block big" type="submit">Confirmar e ingresar a la sala</button>
  </form>
  <p class="small muted" style="margin:14px 0 0">Su código anónimo es <strong class="mono"><?= e($p['code']) ?></strong>. Nadie más verá sus decisiones asociadas a su nombre. <a href="<?= e(url('sala/salir')) ?>">No deseo participar</a>.</p>
</div>
