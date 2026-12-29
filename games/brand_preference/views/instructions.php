<?php $b = RamLab\Games\BrandPreference\BrandPreferenceGame::brands($p); $d = $p['design']; ?>
<p>Evaluará <strong><?= count($b) ?> productos</strong> de la categoría <strong><?= e($p['category']) ?></strong>.</p>
<ul>
  <?php if ($d === 'within'): ?>
  <li>Primero los evaluará <strong>sin saber la marca</strong> (muestras identificadas con letras). Después, los evaluará de nuevo <strong>conociendo la marca</strong>.</li>
  <?php elseif ($d === 'between'): ?>
  <li>El sistema le indicará si evalúa los productos con su marca a la vista o identificados solo con letras. La asignación es al azar.</li>
  <?php elseif ($d === 'blind'): ?>
  <li>Evaluará los productos <strong>sin conocer la marca</strong>: estarán identificados con letras.</li>
  <?php else: ?>
  <li>Evaluará los productos con su <strong>marca a la vista</strong>.</li>
  <?php endif; ?>
  <li>Califique cada producto de 1 (no me gusta nada) a <?= (int) $p['scale'] ?> (me gusta muchísimo) y elija el que prefiere.</li>
  <li>No hay respuestas correctas: interesa su opinión sincera.</li>
</ul>
<p class="muted"><?= nl2br(e($p['stimulus_note'])) ?></p>
