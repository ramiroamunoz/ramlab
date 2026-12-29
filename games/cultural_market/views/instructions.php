<p>Usted forma parte de un grupo de <?= (int) $p['world_size'] ?> personas. Verá 16 ideas de emprendimiento para la ciudad y elegirá <strong>hasta <?= (int) $p['max_support'] ?></strong> que apoyaría.</p>
<ul>
  <li>Toque el nombre de cada idea para leer su descripción. Puede leer todas las que quiera.</li>
<?php if (!empty($p['influence'])): ?>
  <li>Junto a cada idea verá cuántas personas de su grupo la apoyaron hasta ese momento<?= ($p['display'] ?? 'ranked') === 'ranked' ? ', y las ideas aparecerán ordenadas de la más apoyada a la menos apoyada' : '' ?>. Esa información es solo orientativa: puede usarla o no.</li>
<?php endif; ?>
  <li>Apoye las ideas que de verdad le gustaría ver funcionando. No hay respuestas correctas.</li>
  <li>Al final verá cuáles fueron las ideas más apoyadas en su grupo.</li>
</ul>
