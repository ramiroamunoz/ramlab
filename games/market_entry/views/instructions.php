<?php $u = e($p['unit']); $k = (int) $p['k']; $r = (int) $p['r']; $rounds = (int) $p['rounds']; ?>
<p>Usted forma parte de un grupo de posibles empresas. En cada ronda decide, en secreto y al mismo tiempo que los demás, si <strong>entra a un mercado</strong> o <strong>se queda fuera</strong>.</p>
<ul>
  <li>Antes de decidir verá la <strong>capacidad del mercado</strong> (c): cuántas empresas puede sostener<?= $p['capacity_mode'] === 'random' ? '. Cambia en cada ronda' : '' ?>.</li>
  <li>Si se queda fuera, gana <strong><?= $k ?> <?= $u ?></strong> seguros.</li>
  <li>Si entra, gana <?= $k ?> + <?= $r ?> × (c − número de entrantes). Si entran menos empresas que la capacidad, gana más que quedándose fuera; si entran más, gana menos y puede perder.</li>
</ul>
<h3>Ejemplo</h3>
<p>La capacidad es 5. Si entran 3 empresas, cada una gana <?= $k ?> + <?= $r ?> × (5 − 3) = <?= $k + $r * 2 ?>. Si entran 8, cada una gana <?= $k ?> + <?= $r ?> × (5 − 8) = <?= $k - 3 * $r ?>. Quienes se quedan fuera ganan <?= $k ?>.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>. No hay comunicación entre los integrantes.</li>
  <li>Al final de cada ronda verá cuántas empresas entraron, sin saber cuáles.</li>
</ul>
