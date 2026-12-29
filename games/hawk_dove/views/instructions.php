<?php
use RamLab\Games\HawkDove\HawkDoveGame;
$u = e($p['unit']); $rounds = (int) $p['rounds'];
$f = static fn ($x) => str_replace('.', ',', (string) round($x, 2));
?>
<p>Participará en parejas. En cada ronda usted y su pareja disputan un recurso que vale <strong><?= (int) $p['value'] ?> <?= $u ?></strong>. Cada uno elige, sin conocer la elección del otro, entre dos posturas:</p>
<ul>
  <li><strong>Halcón</strong>: pelear por el recurso.</li>
  <li><strong>Paloma</strong>: ceder o compartir.</li>
</ul>
<p>Si ambos eligen halcón, el conflicto cuesta <?= (int) $p['cost'] ?> <?= $u ?>, que se reparten entre los dos. A cada pago se suma un monto base de <?= (int) $p['base'] ?> <?= $u ?>.</p>
<div class="table-wrap"><table>
  <thead><tr><th></th><th class="num">La pareja elige halcón</th><th class="num">La pareja elige paloma</th></tr></thead>
  <tbody>
    <tr><th>Usted elige halcón</th><td class="num"><?= $f(HawkDoveGame::payoff($p, 'H', 'H')) ?> / <?= $f(HawkDoveGame::payoff($p, 'H', 'H')) ?></td><td class="num"><?= $f(HawkDoveGame::payoff($p, 'H', 'D')) ?> / <?= $f(HawkDoveGame::payoff($p, 'D', 'H')) ?></td></tr>
    <tr><th>Usted elige paloma</th><td class="num"><?= $f(HawkDoveGame::payoff($p, 'D', 'H')) ?> / <?= $f(HawkDoveGame::payoff($p, 'H', 'D')) ?></td><td class="num"><?= $f(HawkDoveGame::payoff($p, 'D', 'D')) ?> / <?= $f(HawkDoveGame::payoff($p, 'D', 'D')) ?></td></tr>
  </tbody>
</table></div>
<p class="small muted">En cada celda, el primer número es su pago y el segundo el de su pareja, en <?= $u ?>.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Su pareja será la misma en todas las rondas.', 'perfect_stranger' => 'En cada ronda tendrá una pareja distinta, sin repetir.', default => 'En cada ronda su pareja se sorteará de nuevo.' } ?><?php endif; ?></li>
  <li><?= $p['modality'] === 'individual' ? 'Su pareja será un agente programado por computadora.' : 'No sabrá quién es su pareja ni ella sabrá quién es usted.' ?></li>
</ul>
