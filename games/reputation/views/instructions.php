<?php $u = e($p['unit']); $b = (int) $p['benefit']; $c = (int) $p['cost']; ?>
<p>En cada ronda el sistema le asigna al azar <strong>otra persona</strong> del grupo, a quien puede <strong>ayudar o no</strong>. Al mismo tiempo, alguien distinto decide si lo ayuda a usted.</p>
<ul>
  <li>Si ayuda, usted paga <?= $c ?> <?= $u ?> y la otra persona recibe <?= $b ?> <?= $u ?>.</li>
  <li>La persona a quien ayuda no es la misma que decide sobre usted en esa ronda: no puede devolverle el favor directamente.</li>
  <?php if ($p['info'] === 'score'): ?><li>Antes de decidir verá el <strong>puntaje de imagen</strong> de la otra persona: cuántas veces ayudó menos cuántas veces no ayudó en las rondas anteriores. Los demás verán también el suyo.</li>
  <?php elseif ($p['info'] === 'history'): ?><li>Antes de decidir verá las <strong>últimas tres decisiones</strong> de la otra persona cuando le tocó ayudar. Los demás verán también las suyas.</li>
  <?php else: ?><li>No verá información sobre las decisiones anteriores de la otra persona.</li><?php endif; ?>
  <li>Recibe un saldo inicial de <?= (int) $p['endowment'] ?> <?= $u ?> en la primera ronda. Se jugarán <strong><?= (int) $p['rounds'] ?> rondas</strong>; todo es anónimo.</li>
</ul>
