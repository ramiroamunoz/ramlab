<?php $u = e($p['unit']); $rounds = (int) $p['rounds']; $units = (int) $p['units']; $min = intdiv((int) $p['period_seconds'], 60); $sec = (int) $p['period_seconds'] % 60; ?>
<p>Participará en un <strong>mercado</strong> con compradores y vendedores. Al comenzar verá si es <strong>comprador</strong> o <strong>vendedor</strong>; el rol se mantiene en todos los períodos.</p>
<h3>Si es comprador</h3>
<ul>
  <li>Puede comprar hasta <?= $units ?> unidad<?= $units > 1 ? 'es' : '' ?>. Cada unidad tiene para usted un <strong>valor</strong> privado (la primera, el más alto).</li>
  <li>Su ganancia por unidad comprada = valor − precio pagado.</li>
</ul>
<h3>Si es vendedor</h3>
<ul>
  <li>Puede vender hasta <?= $units ?> unidad<?= $units > 1 ? 'es' : '' ?>. Cada unidad tiene un <strong>costo</strong> privado (la primera, el más bajo).</li>
  <li>Su ganancia por unidad vendida = precio cobrado − costo.</li>
</ul>
<h3>Cómo se comercia</h3>
<ul>
  <li>Los compradores publican <strong>ofertas de compra</strong>; cada nueva oferta debe superar la mejor vigente. Los vendedores publican <strong>ofertas de venta</strong>; cada nueva oferta debe ser menor que la mejor vigente.</li>
  <li>Quien <strong>acepta</strong> la mejor oferta del otro lado cierra una operación a ese precio. Si publica una oferta que la iguala o la mejora, también se cierra a ese precio.</li>
  <li>Después de cada operación se borran las ofertas vigentes y el comercio continúa.</li>
  <?php if ($p['no_loss']): ?><li>No se permiten operaciones con pérdida: un comprador no puede pagar más que su valor ni un vendedor cobrar menos que su costo.</li><?php endif; ?>
  <li>Las unidades que no intercambie no le dan ganancia ni pérdida.</li>
  <li>Nadie conoce los valores ni los costos de los demás. Todos ven las ofertas vigentes y los precios de las operaciones.</li>
</ul>
<h3>Duración</h3>
<ul>
  <li>Cada período de comercio dura <strong><?= $min ? $min . ' min' : '' ?><?= $sec ? ' ' . $sec . ' s' : '' ?></strong>. Se jugarán <strong><?= $rounds ?> período<?= $rounds > 1 ? 's' : '' ?></strong><?= $p['redraw'] ? ', con valores y costos nuevos en cada uno' : ', con los mismos valores y costos' ?>.</li>
  <li>Si el número de personas no alcanza, el sistema agrega operadores programados.</li>
</ul>
