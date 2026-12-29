<?php
use RamLab\Games\Legislative\LegislativeGame;
$u = e($p['unit']); $rounds = (int) $p['rounds']; $n = (int) $p['group_size']; $T = (int) $p['max_stages']; $need = intdiv($n, 2) + 1;
?>
<p>Participará en un comité de <strong><?= $n ?> integrantes</strong> que debe repartir un presupuesto de <strong><?= (int) $p['budget'] ?> <?= $u ?></strong>. Cada integrante se identifica con una letra.</p>
<ul>
  <li>En cada votación se sortea a un integrante para que <strong>proponga un reparto</strong> del presupuesto entre todos (puede dar cero a algunos).</li>
  <li>Todos votan a favor o en contra. La propuesta se aprueba con <strong><?= $need ?> votos a favor</strong> o más, y se paga.</li>
  <li>Si se rechaza, se sortea de nuevo quién propone<?= (float) $p['delta'] < 1 ? ' y el presupuesto se reduce' : '' ?>.</li>
  <li>Hay como máximo <?= $T ?> votaciones. Si ninguna se aprueba, todos reciben cero.</li>
</ul>
<?php if ((float) $p['delta'] < 1): ?>
<div class="table-wrap"><table>
  <thead><tr><th>Votación</th><th class="num">Presupuesto</th></tr></thead>
  <tbody><?php for ($k = 1; $k <= $T; $k++): ?><tr><td><?= $k ?></td><td class="num"><?= LegislativeGame::budgetAt($p, $k) ?> <?= $u ?></td></tr><?php endfor; ?></tbody>
</table></div>
<?php endif; ?>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= $p['matching'] === 'partner' ? 'El comité será el mismo en todas las rondas.' : 'Los comités se sortearán de nuevo en cada ronda.' ?><?php endif; ?></li>
  <li>Verá cada propuesta con las letras de los integrantes, sin saber quién es quién. Si faltan personas, el sistema agrega agentes programados.</li>
</ul>
