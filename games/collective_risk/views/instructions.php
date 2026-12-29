<?php $u = e($p['unit']); $E = (int) $p['endowment']; $m = (int) $p['max_give']; $n = (int) $p['group_size']; $R = (int) $p['rounds'];
$T = RamLab\Games\CollectiveRisk\CollectiveRiskGame::target($p, $n); ?>
<?php if (!empty($p['inequality'])): $Ep = $E - (int) $p['poor_gap']; ?>
<p>Formará parte de un grupo de <strong><?= $n ?> personas</strong> que representan países. La mitad son <strong>ricos</strong> y empiezan con <strong><?= $E ?> <?= $u ?></strong>; la otra mitad son <strong>pobres</strong> y empiezan con <strong><?= $Ep ?> <?= $u ?></strong>. Se le informará cuál es su caso.</p>
<?php else: ?>
<p>Formará parte de un grupo de <strong><?= $n ?> personas</strong>. Cada una empieza con <strong><?= $E ?> <?= $u ?></strong> en su cuenta privada.</p>
<?php endif; ?>
<?php if (!empty($p['pledge'])): ?><p>Antes de la primera ronda, cada integrante anunciará cuánto piensa aportar en total. Todos verán esas promesas, pero nadie está obligado a cumplirlas.</p><?php endif; ?>
<ul>
  <li>Durante <strong><?= $R ?> rondas</strong>, en cada una decide cuánto pasar de su cuenta a una <strong>cuenta común</strong>: 0, <?= intdiv($m, 2) ?> o <?= $m ?>.</li>
  <li>Al final, la cuenta común debe sumar al menos <strong><?= $T ?> <?= $u ?></strong> (la meta).</li>
  <li>Si el grupo alcanza la meta, cada persona se queda con lo que conservó en su cuenta privada.</li>
  <li>Si no la alcanza, con una probabilidad de <strong><?= (int) $p['risk'] ?> %</strong> todos pierden lo que conservaron y se quedan con 0.</li>
  <li>Lo aportado a la cuenta común no se devuelve. Si todos aportan por igual, cada uno debe aportar <?= round($T / max(1, $n), 1) ?> en total para llegar a la meta.</li>
  <?php if ($p['show_members']): ?><li>Después de cada ronda verá cuánto aportó cada integrante, identificado solo con una letra.</li><?php endif; ?>
  <li>El pago se calcula en la última ronda.</li>
</ul>
