<?php \RamLab\Core\View::set('title', 'Cuestionario'); \RamLab\Core\View::set('scripts', [asset('js/core/questionnaire.js')]); ?>
<div class="card" style="margin-bottom:14px">
  <div class="eyebrow"><?= $moment === 'pre' ? 'Antes de comenzar' : 'Para terminar' ?></div>
  <h1><?= $moment === 'pre' ? 'Algunas preguntas antes del juego' : 'Algunas preguntas finales' ?></h1>
  <p class="muted" style="margin:0">Sus respuestas son anónimas y se asocian solo a su código <strong class="mono"><?= e($p['code']) ?></strong>.</p>
</div>
<form class="card questionnaire" method="post" action="<?= e(url('sala/cuestionario')) ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="rt_ms" value="">
  <?= \RamLab\Core\View::partial('partials/questionnaire_form', ['questions' => $questions, 'pid' => (int) $p['id'], 'errors' => $errors, 'old' => $old]) ?>
  <button class="btn primary block big" type="submit" style="margin-top:16px"><?= $moment === 'pre' ? 'Enviar e ingresar a la sala' : 'Enviar respuestas' ?></button>
</form>
