<?php \RamLab\Core\View::set('title', 'Manual del docente'); ?>
<div class="pagehead"><div><div class="eyebrow">Ayuda</div><h1>Manual del docente</h1>
  <p>Cómo preparar, conducir y analizar un experimento en RAM LAB. Ramiro Muñoz-Arévalo.</p></div>
  <a class="btn ghost" href="<?= e(url('lab/ayuda/manual.md')) ?>">Descargar (Markdown)</a></div>
<article class="card ficha manual"><?= $manual ?></article>
