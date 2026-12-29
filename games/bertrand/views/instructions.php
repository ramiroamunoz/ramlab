<?php $u = e($p['unit']); $rounds = (int) $p['rounds']; $c = (int) $p['cost']; $D = (int) $p['demand']; ?>
<p>Usted dirige una empresa que vende un producto <strong>idéntico</strong> al de <?= (int) $p['group_size'] - 1 ?> empresa<?= (int) $p['group_size'] > 2 ? 's' : '' ?> competidora<?= (int) $p['group_size'] > 2 ? 's' : '' ?>.</p>
<ul>
  <li>En cada ronda, todas las empresas fijan su precio al mismo tiempo y en secreto, entre <?= (int) $p['p_min'] ?> y <?= (int) $p['p_max'] ?> <?= $u ?>.</li>
  <li>Los consumidores compran <?= $D ?> unidad<?= $D > 1 ? 'es' : '' ?> y solo a la empresa con el <strong>precio más bajo</strong>. Si varias empatan en el precio más bajo, se reparten las ventas en partes iguales.</li>
  <li>Su ganancia = (precio − costo de <?= $c ?>) × unidades vendidas. Si no vende, gana 0.</li>
</ul>
<h3>Ejemplo</h3>
<p>Dos empresas fijan 40 y 55. La primera vende <?= $D ?> unidad<?= $D > 1 ? 'es' : '' ?> y gana <?= (40 - $c) * $D ?>; la segunda no vende. Si ambas fijan 40, cada una gana <?= rtrim(rtrim(number_format((40 - $c) * $D / 2, 2, ',', ''), '0'), ',') ?>.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Sus competidores serán los mismos en todas las rondas.', 'perfect_stranger' => 'Sus competidores cambiarán en cada ronda, procurando no repetir.', default => 'Los mercados se sortearán de nuevo en cada ronda.' } ?><?php endif; ?></li>
  <li>Al final de cada ronda verá el precio ganador<?= $p['feedback'] === 'all' ? ' y los precios de todas las empresas de su mercado, sin identificarlas' : '' ?>.</li>
</ul>
