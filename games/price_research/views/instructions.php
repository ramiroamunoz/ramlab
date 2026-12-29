<?php $u = e($p['unit']); $sr = $p['method'] === 'sr'; $bdm = $p['method'] === 'bdm' || $sr; ?>
<p>Le presentaremos un producto y le haremos <?= $sr ? 'dos preguntas' : ($bdm ? 'una pregunta' : 'cuatro preguntas') ?> sobre su precio. No hay respuestas correctas ni incorrectas: interesa su percepción.</p>
<div class="card flat" style="padding:14px;margin:12px 0"><strong><?= e($p['product']) ?></strong><p class="muted" style="margin:6px 0 0"><?= nl2br(e($p['description'])) ?></p></div>
<?php if ($bdm): ?>
<?php if ($sr): ?>
<p>Una de las preguntas es <strong>hipotética</strong>: dirá cuánto pagaría si el producto estuviera a la venta, sin ninguna consecuencia. La otra usa el <strong>mecanismo de compra</strong> que se explica a continuación, donde su respuesta sí cuenta.</p>
<?php endif; ?>
<h3>Cómo funciona la compra</h3>
<ul>
  <li>Tiene un presupuesto de <strong><?= (int) $p['budget'] ?> <?= $u ?></strong>. Indicará el <strong>precio máximo</strong> que estaría dispuesto a pagar por el producto.</li>
  <li>Después, el sistema <strong>sortea un precio</strong> al azar entre <?= (int) $p['price_min'] ?> y <?= (int) $p['price_max'] ?> <?= $u ?>.</li>
  <li>Si el precio sorteado es <strong>igual o menor</strong> que su máximo, compra el producto a ese precio sorteado (no a su máximo) y conserva el resto del presupuesto. Si es mayor, no compra y conserva todo el presupuesto.</li>
  <li><?= $p['real_product'] ? 'Quien compre recibirá el producto.' : 'La compra es simulada: responda como si el producto y el dinero fueran reales.' ?></li>
</ul>
<p><strong>Lo que más le conviene es indicar exactamente su máximo verdadero.</strong> Si declara menos, puede quedarse sin un producto que habría comprado con gusto a ese precio; si declara más, puede terminar pagando más de lo que el producto vale para usted. Lo que declare no cambia el precio que se sortea.</p>
<?php else: ?>
<h3>Las preguntas</h3>
<ul>
  <li>¿A qué precio le parecería <strong>tan barato</strong> que dudaría de su calidad?</li>
  <li>¿A qué precio le parecería <strong>barato</strong>, una buena compra?</li>
  <li>¿A qué precio empezaría a parecerle <strong>caro</strong>, aunque todavía lo pensaría?</li>
  <li>¿A qué precio le parecería <strong>demasiado caro</strong> para comprarlo?</li>
</ul>
<p>Las respuestas deben ir de menor a mayor. Puede repetir un precio entre preguntas vecinas, pero «demasiado barato» tiene que ser menor que «demasiado caro». Al final, el docente mostrará las curvas del grupo.</p>
<?php endif; ?>
