<?php
use RamLab\Games\Coordination\CoordinationGame;
$u = e($p['unit']); $rounds = (int) $p['rounds'];
?>
<p>Participará en un grupo de <strong><?= (int) $p['group_size'] ?> personas</strong>. En cada ronda, cada integrante elige en secreto un <strong>nivel de esfuerzo del 1 al 7</strong>.</p>
<p>Su ganancia depende de dos cosas: el <strong>esfuerzo más bajo</strong> elegido en su grupo (el mínimo) y su propio esfuerzo. Un mínimo alto beneficia a todos, pero cada nivel de esfuerzo propio tiene un costo.</p>
<p>Ganancia = <?= (int) $p['a'] ?> × mínimo del grupo − <?= (int) $p['b'] ?> × su esfuerzo + <?= (int) $p['c'] ?> (en <?= $u ?>).</p>
<div class="table-wrap"><table>
  <thead><tr><th>Su esfuerzo</th><?php for ($m = 7; $m >= 1; $m--): ?><th class="num">Mín. <?= $m ?></th><?php endfor; ?></tr></thead>
  <tbody>
  <?php for ($own = 7; $own >= 1; $own--): ?>
    <tr><th><?= $own ?></th><?php for ($m = 7; $m >= 1; $m--): ?><td class="num"><?= $m > $own ? '—' : CoordinationGame::payoff($p, $m, $own) ?></td><?php endfor; ?></tr>
  <?php endfor; ?>
  </tbody>
</table></div>
<p class="small muted">El mínimo nunca puede ser mayor que su propio esfuerzo, por eso algunas celdas están vacías.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= $p['matching'] === 'partner' ? 'Su grupo será el mismo en todas las rondas.' : 'Los grupos se sortearán de nuevo en cada ronda.' ?><?php endif; ?></li>
  <li>Al final de cada ronda verá <?= $p['feedback'] === 'all' ? 'el mínimo del grupo y los esfuerzos de todos (sin saber quién es quién)' : 'el esfuerzo mínimo de su grupo' ?>.</li>
  <li>Si faltan personas para completar un grupo, el sistema agrega agentes programados.</li>
</ul>
