<?php
use RamLab\Games\Centipede\CentipedeGame;
$n = (int) $p['nodes']; $u = e($p['unit']); $rounds = (int) $p['rounds'];
?>
<p>Participará en parejas: un <strong>Jugador 1</strong> y un <strong>Jugador 2</strong>. Hay dos pilas de <?= $u ?>: una mayor y una menor.</p>
<ul>
  <li>Los jugadores se turnan. En cada turno, quien decide puede <strong>tomar</strong> o <strong>pasar</strong>.</li>
  <li>Si <strong>toma</strong>, se queda con la pila mayor, la otra persona recibe la menor y el juego termina.</li>
  <li>Si <strong>pasa</strong>, ambas pilas se multiplican por <?= (int) $p['growth'] ?> y el turno pasa a la otra persona.</li>
  <li>Hay <?= $n ?> turnos. Si nadie toma, al final la pila mayor va al Jugador <?= $n % 2 === 0 ? 1 : 2 ?>.</li>
</ul>
<div class="table-wrap"><table>
  <thead><tr><th>Turno</th><th>Decide</th><th class="num">Jugador 1 recibe si toma aquí</th><th class="num">Jugador 2 recibe</th></tr></thead>
  <tbody>
  <?php for ($k = 1; $k <= $n + 1; $k++): $pay = CentipedeGame::payoffsAt($p, $k); ?>
    <tr><td><?= $k <= $n ? $k : 'Fin' ?></td><td><?= $k <= $n ? (CentipedeGame::owner($k) === 'first' ? 'Jugador 1' : 'Jugador 2') : 'Nadie tomó' ?></td><td class="num"><?= $pay['first'] ?></td><td class="num"><?= $pay['second'] ?></td></tr>
  <?php endfor; ?>
  </tbody>
</table></div>
<?php if ($p['elicitation'] === 'strategy'): ?>
<p><strong>Forma de decidir:</strong> cada jugador indica de antemano en cuál de sus turnos tomaría (o que nunca tomaría). El juego termina en el primer turno elegido por cualquiera de los dos.</p>
<?php endif; ?>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Su pareja será la misma en todas las rondas.', 'perfect_stranger' => 'En cada ronda tendrá una pareja distinta, sin repetir.', default => 'En cada ronda su pareja se sorteará de nuevo.' } ?><?php endif; ?></li>
  <li><?= $p['modality'] === 'individual' ? 'Su pareja será un agente programado por computadora.' : 'No sabrá quién es su pareja ni ella sabrá quién es usted.' ?></li>
</ul>
