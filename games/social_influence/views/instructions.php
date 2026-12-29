<?php $r = (int) $p['rounds']; ?>
<p>Responderá varias veces la misma pregunta de estimación:</p>
<div class="card flat" style="padding:14px;margin:10px 0"><strong><?= e($p['question']) ?></strong> <span class="muted">(en <?= e($p['qunit']) ?>)</span></div>
<ul>
  <li>Se jugarán <strong><?= $r ?> ronda<?= $r > 1 ? 's' : '' ?></strong>. En cada una escribirá su mejor estimación, sin consultar fuentes externas.</li>
  <?php if ($p['info'] === 'mean'): ?><li>A partir de la segunda ronda verá el <strong>promedio</strong> de las estimaciones del grupo en la ronda anterior, y podrá cambiar o mantener su respuesta.</li>
  <?php elseif ($p['info'] === 'full'): ?><li>A partir de la segunda ronda verá <strong>todas las estimaciones</strong> del grupo en la ronda anterior (sin nombres), y podrá cambiar o mantener su respuesta.</li>
  <?php else: ?><li>Entre rondas solo verá su propia estimación anterior.</li><?php endif; ?>
  <li>En cada ronda puede ganar hasta <?= (int) $p['prize'] ?> <?= e($p['unit']) ?>: cuanto más cerca del valor verdadero, más gana. El valor verdadero y el total ganado se informarán al final.</li>
</ul>
