<div class="projector" style="min-height:100vh">
  <div class="eyebrow" style="color:var(--rl-accent)">Error <?= (int) $status ?></div>
  <h1 style="color:#fff;font-size:2rem;max-width:640px"><?= e($message) ?></h1>
  <p style="margin-top:24px"><a class="btn primary" href="<?= e(url('')) ?>">Volver al inicio</a></p>
</div>
