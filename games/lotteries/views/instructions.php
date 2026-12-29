<?php
$u = e($p['unit']); $task = $p['task'];
$f = static fn ($x) => str_replace('.', ',', (string) $x);
?>
<?php if ($task === 'ellsberg'): ?>
<p>Va a elegir en qué apostar en cuatro situaciones con urnas que contienen bolillas de colores. Si la bolilla que se saque es del color al que apostó, gana el premio de <?= (int) $p['prize'] ?> <?= $u ?>; si no, no gana nada.</p>
<ul>
  <li><strong>Urna conocida:</strong> tiene 50 bolillas rojas y 50 negras.</li>
  <li><strong>Urna desconocida:</strong> tiene 100 bolillas rojas y negras, en una proporción que usted no conoce. La composición se sorteó al preparar el experimento y es la misma para todos.</li>
  <li><strong>Urna de tres colores:</strong> tiene 90 bolillas: 30 rojas y 60 negras o amarillas, en una proporción que usted no conoce.</li>
</ul>
<?php elseif ($task === 'loss'): ?>
<p>Se le ofrecerán seis loterías. En cada una se lanza una moneda: si sale cara, usted <strong>gana 6 <?= $u ?></strong>; si sale sello, <strong>pierde</strong> un monto que va de 2 a 7 <?= $u ?> según la lotería. Para cada lotería decida si la <strong>acepta</strong> (juega) o la <strong>rechaza</strong> (no gana ni pierde nada).</p>
<?php else: ?>
<p>Va a elegir entre dos opciones en cuatro situaciones. Cada opción es una lotería: indica qué monto puede recibir y con qué probabilidad. Algunas opciones dan un monto seguro.</p>
<p class="small muted">Las cifras están en <?= $u ?> y reproducen las de un estudio clásico.</p>
<?php endif; ?>
<ul>
  <li>No hay respuestas correctas ni incorrectas: elija lo que realmente preferiría.</li>
  <?php if ($p['pay']): ?>
  <li>Al final se sorteará <strong>una</strong> de sus elecciones y se jugará la opción que eligió. Su pago será <?= (int) $p['base'] > 0 ? (int) $p['base'] . ' ' . $u . ' más ' : '' ?>el resultado<?= (float) $p['scale'] != 1.0 ? ' multiplicado por ' . $f($p['scale']) : '' ?>.</li>
  <?php else: ?>
  <li>Las elecciones son hipotéticas: imagine que los montos son reales.</li>
  <?php endif; ?>
</ul>
