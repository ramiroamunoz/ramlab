<?php
$u = e($p['unit']); $rounds = (int) $p['rounds'];
$pct = (int) round((float) $p['p_high'] * 100);
?>
<p>Participará en parejas: una persona será la <strong>trabajadora</strong> y la otra el <strong>empleador</strong>. Al comenzar cada ronda sabrá qué papel le tocó.</p>
<ol>
  <li>El sistema sortea la productividad de la trabajadora: <strong>alta</strong> con probabilidad <?= $pct ?> % y <strong>baja</strong> con probabilidad <?= 100 - $pct ?> %. Solo la trabajadora conoce el resultado.</li>
  <li>La trabajadora elige un nivel de educación entre 0 y <?= (int) $p['emax'] ?>. La educación <strong>no cambia su productividad</strong>, pero cuesta: <?= (int) $p['cost_high'] ?> <?= $u ?> por nivel si su productividad es alta y <?= (int) $p['cost_low'] ?> <?= $u ?> por nivel si es baja.</li>
  <li>El empleador ve el nivel de educación (no la productividad) y asigna un puesto.</li>
</ol>
<div class="table-wrap"><table>
  <thead><tr><th>Puesto</th><th class="num">Salario de la trabajadora</th><th class="num">Producción si es alta</th><th class="num">Producción si es baja</th></tr></thead>
  <tbody>
    <tr><td>Calificado</td><td class="num"><?= (int) $p['wage_q'] ?></td><td class="num"><?= (int) $p['prod_hq'] ?></td><td class="num"><?= (int) $p['prod_lq'] ?></td></tr>
    <tr><td>No calificado</td><td class="num"><?= (int) $p['wage_u'] ?></td><td class="num"><?= (int) $p['prod_u'] ?></td><td class="num"><?= (int) $p['prod_u'] ?></td></tr>
  </tbody>
</table></div>
<p><strong>Pagos.</strong> Cada persona recibe <?= (int) $p['base'] ?> <?= $u ?> por ronda. La trabajadora suma el salario y resta el costo de su educación. El empleador suma la producción y resta el salario. Los pagos pueden ser negativos.</p>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= $p['matching'] === 'partner' ? 'La pareja será la misma en todas las rondas, pero la productividad se sortea cada vez.' : 'Las parejas y los papeles se sortearán de nuevo en cada ronda.' ?><?php endif; ?></li>
  <li><?= $p['reveal_type'] ? 'Al final de cada ronda, el empleador sabrá cuál era la productividad de su trabajadora.' : 'El empleador no conocerá la productividad de su trabajadora.' ?></li>
</ul>
