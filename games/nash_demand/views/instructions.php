<?php
$u = e($p['unit']); $rounds = (int) $p['rounds']; $pie = (int) $p['pie']; $d1 = (int) $p['d_first']; $d2 = (int) $p['d_second'];
?>
<p>Participará en parejas: un <strong>Jugador 1</strong> y un <strong>Jugador 2</strong>. Hay <strong><?= $pie ?> <?= $u ?></strong> para repartir entre los dos.</p>
<ul>
  <li>Cada uno, sin conocer la decisión del otro, indica cuánto pide del monto (en múltiplos de <?= (int) $p['step'] ?>).</li>
  <li>Si lo que piden ambos <strong>no supera <?= $pie ?></strong>, cada uno recibe exactamente lo que pidió. Lo que sobre no se reparte.</li>
  <li>Si lo pedido <strong>supera <?= $pie ?></strong>, no hay acuerdo: el Jugador 1 recibe <?= $d1 ?> y el Jugador 2 recibe <?= $d2 ?> <?= $u ?>.</li>
</ul>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Su pareja será la misma en todas las rondas.', 'perfect_stranger' => 'En cada ronda tendrá una pareja distinta, sin repetir.', default => 'En cada ronda su pareja se sorteará de nuevo.' } ?><?php endif; ?></li>
  <li><?= $p['modality'] === 'individual' ? 'Su pareja será un agente programado por computadora.' : 'No sabrá quién es su pareja ni ella sabrá quién es usted.' ?></li>
</ul>
