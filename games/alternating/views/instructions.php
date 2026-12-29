<?php
use RamLab\Games\Alternating\AlternatingGame;
$u = e($p['unit']); $rounds = (int) $p['rounds']; $T = (int) $p['stages'];
?>
<p>Participará en parejas: un <strong>Jugador 1</strong> y un <strong>Jugador 2</strong>. Deben acordar cómo repartir un monto que <strong>se reduce cada vez que se rechaza una propuesta</strong>.</p>
<ul>
  <li>Las propuestas se alternan: en la 1.ª propone el Jugador 1, en la 2.ª el Jugador 2, y así sucesivamente.</li>
  <li>Quien propone indica cuánto le da a la otra persona; el resto es para sí.</li>
  <li>Si la otra persona <strong>acepta</strong>, se reparte así y termina la negociación. Si <strong>rechaza</strong>, se pasa a la propuesta siguiente con un monto menor.</li>
  <li>Hay como máximo <?= $T ?> propuestas. Si se rechaza la última, ambos reciben cero.</li>
</ul>
<div class="table-wrap"><table>
  <thead><tr><th>Propuesta</th><th>Propone</th><th class="num">Monto a repartir</th></tr></thead>
  <tbody>
  <?php for ($k = 1; $k <= $T; $k++): ?>
    <tr><td><?= $k ?></td><td><?= AlternatingGame::proposer($k) === 'first' ? 'Jugador 1' : 'Jugador 2' ?></td><td class="num"><?= AlternatingGame::pieAt($p, $k) ?> <?= $u ?></td></tr>
  <?php endfor; ?>
  </tbody>
</table></div>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong> de negociación.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Su pareja será la misma en todas las rondas.', 'perfect_stranger' => 'En cada ronda tendrá una pareja distinta, sin repetir.', default => 'En cada ronda su pareja se sorteará de nuevo.' } ?><?php endif; ?></li>
  <li><?= $p['modality'] === 'individual' ? 'Su pareja será un agente programado por computadora.' : 'No sabrá quién es su pareja ni ella sabrá quién es usted.' ?></li>
</ul>
