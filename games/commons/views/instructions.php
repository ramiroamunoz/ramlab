<?php
use RamLab\Games\Commons\CommonsGame;
$u = e($p['unit']); $rounds = (int) $p['rounds']; $e = (int) $p['tokens']; $n = (int) $p['group_size'];
$f = static fn ($x) => str_replace('.', ',', (string) round((float) $x, 2));
?>
<p>Participará en un grupo de <?= $n ?> personas. En cada ronda recibe <strong><?= $e ?> fichas</strong> y decide cómo repartirlas entre dos mercados:</p>
<ul>
  <li><strong>Mercado seguro</strong>: cada ficha le rinde <?= $f($p['outside']) ?> <?= $u ?>, pase lo que pase.</li>
  <li><strong>Recurso común</strong>: todo el grupo invierte en él. Si el grupo invierte X fichas en total, el recurso produce <?= $f($p['a']) ?>·X − <?= $f($p['b']) ?>·X² <?= $u ?>, que se reparten en proporción a lo que invirtió cada uno. Por eso, <strong>cada ficha rinde <?= $f($p['a']) ?> − <?= $f($p['b']) ?>·X</strong>: cuanto más invierte el grupo, menos rinde cada ficha.</li>
</ul>
<div class="table-wrap"><table>
  <thead><tr><th class="num">Inversión total del grupo (X)</th><th class="num">Rendimiento por ficha en el recurso</th></tr></thead>
  <tbody>
  <?php foreach ([0.1, 0.2, 0.3, 0.4, 0.5, 0.7, 1.0] as $fr): $X = (int) round($n * $e * $fr); ?>
    <tr><td class="num"><?= $X ?></td><td class="num"><?= $f((float) $p['a'] - (float) $p['b'] * $X) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<p class="small muted">Si el rendimiento por ficha es menor que <?= $f($p['outside']) ?>, habría convenido dejar esas fichas en el mercado seguro. Puede ser negativo si el grupo sobreexplota el recurso.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= $p['matching'] === 'partner' ? 'Su grupo será el mismo en todas las rondas.' : 'Los grupos se sortearán de nuevo en cada ronda.' ?><?php endif; ?></li>
  <li><?= $p['show_total'] ? 'Al final de cada ronda verá la inversión total del grupo, pero no la de cada persona.' : 'Solo conocerá su propio pago.' ?></li>
  <li>Si faltan personas para completar un grupo, el sistema agrega agentes programados.</li>
</ul>
