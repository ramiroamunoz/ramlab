<?php \RamLab\Core\View::set('title', 'Vista previa · ' . $q['title']); \RamLab\Core\View::set('narrow', true); \RamLab\Core\View::set('scripts', [asset('js/core/questionnaire.js')]); ?>
<div class="pagehead"><div><div class="eyebrow">Vista previa</div><h1><?= e($q['title']) ?></h1><p>Así verá el participante el cuestionario (sin guardar respuestas).</p></div>
  <a class="btn ghost" href="<?= e(url('lab/cuestionarios/' . $q['id'])) ?>">Volver al editor</a></div>
<form class="card questionnaire" action="#" data-preview>
  <?= \RamLab\Core\View::partial('partials/questionnaire_form', ['questions' => $questions, 'pid' => 1, 'errors' => [], 'old' => []]) ?>
</form>
