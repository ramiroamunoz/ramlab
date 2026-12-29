<?php
use RamLab\Games\Traveler\TravelerGame;
$u = e($p['unit']); $rounds = (int) $p['rounds']; $R = (int) $p['reward']; $lo = (int) $p['min_claim']; $hi = (int) $p['max_claim'];
$a = min($hi, $lo + 60); $b = min($hi, $lo + 40);
?>
<p>Usted y otra persona viajaron con maletas idénticas que la aerolínea perdió. Cada uno, sin comunicarse, declara el valor de su maleta: un número entero entre <strong><?= $lo ?></strong> y <strong><?= $hi ?></strong> <?= $u ?>.</p>
<ul>
  <li>Si ambos reclaman lo mismo, cada uno recibe ese monto.</li>
  <li>Si los reclamos difieren, la aerolínea supone que el menor es el verdadero y paga ese monto a ambos, pero <strong>suma <?= $R ?></strong> a quien reclamó menos y <strong>resta <?= $R ?></strong> a quien reclamó más.</li>
</ul>
<p>Ejemplo: si usted reclama <?= $a ?> y la otra persona <?= $b ?>, usted recibe <?= TravelerGame::payoff($p, $a, $b) ?> y ella <?= TravelerGame::payoff($p, $b, $a) ?>.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Su pareja será la misma en todas las rondas.', 'perfect_stranger' => 'En cada ronda tendrá una pareja distinta, sin repetir.', default => 'En cada ronda su pareja se sorteará de nuevo.' } ?> Al final de cada ronda verá el reclamo de su pareja.<?php endif; ?></li>
  <li><?= $p['modality'] === 'individual' ? 'Su pareja será un agente programado por computadora.' : 'No sabrá quién es su pareja ni ella sabrá quién es usted.' ?></li>
</ul>
