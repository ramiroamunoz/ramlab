<?php $u = e($p['unit']); ?>
<p>Este ejercicio trata sobre <strong><?= e($p['object']) ?></strong>. Al comenzar sabrá qué papel le tocó al azar:</p>
<ul>
  <li><strong>Vendedor:</strong> el objeto es suyo. Para cada precio de la lista, indique si lo vendería a ese precio o si prefiere quedárselo.</li>
  <li><strong>Comprador:</strong> para cada precio, indique si compraría el objeto a ese precio o no.</li>
  <?php if ($p['role_mode'] === 'random3' || $p['role_mode'] === 'chooser'): ?>
  <li><strong>Elector:</strong> para cada monto, indique si prefiere recibir ese dinero o recibir el objeto.</li>
  <?php endif; ?>
</ul>
<p>Los precios van de <?= str_replace('.', ',', (string) $p['step']) ?> a <?= str_replace('.', ',', (string) $p['pmax']) ?> <?= $u ?>.</p>
<?php if ($p['bdm']): ?>
<p><strong>Cómo se decide el intercambio.</strong> Al final se sorteará un precio de la lista y se cumplirá lo que usted eligió para ese precio. Como el precio se sortea y no depende de sus respuestas, lo mejor para usted es responder con sinceridad en cada fila.</p>
<?php else: ?>
<p>Responda como si el intercambio fuera a realizarse de verdad.</p>
<?php endif; ?>
