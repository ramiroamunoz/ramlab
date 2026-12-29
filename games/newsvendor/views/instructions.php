<?php $u = e($p['unit']); $M = (int) $p['demand_max']; $pr = (int) $p['price']; $c = $p['condition']; ?>
<p>Usted es gerente de una tienda que vende un producto perecedero. En cada ronda decide <strong>cuántas unidades pedir</strong> antes de saber cuántas pedirán los clientes.</p>
<ul>
  <li>Cada unidad se vende a <strong><?= $pr ?> <?= $u ?></strong>. Las unidades que no se venden se pierden; la demanda que no se atiende también.</li>
  <li>La demanda de cada ronda es un número al azar entre <strong>1 y <?= $M ?></strong>, y cualquier valor de ese rango es igual de probable. La demanda de una ronda no dice nada sobre la siguiente.</li>
  <li>Su beneficio en la ronda es: <?= $pr ?> × unidades vendidas − costo × unidades pedidas.</li>
  <?php if ($c === 'high' || $c === 'low'): ?>
  <li>Cada unidad le cuesta <strong><?= (int) ($c === 'high' ? $p['cost_high'] : $p['cost_low']) ?> <?= $u ?></strong>.</li>
  <?php else: ?>
  <li>En la mitad de las rondas el costo por unidad es <strong><?= (int) $p['cost_high'] ?> <?= $u ?></strong> y en la otra mitad, <strong><?= (int) $p['cost_low'] ?> <?= $u ?></strong>. En cada ronda verá cuál rige.</li>
  <?php endif; ?>
</ul>
<p class="small muted">Después de cada ronda verá la demanda, lo que vendió y su beneficio.</p>
