<?php
use RamLab\Games\PostedOffer\PostedOfferGame;
$u = e($p['unit']); $rounds = (int) $p['rounds']; $n = (int) $p['group_size'];
$vals = PostedOfferGame::values($p, $n);
?>
<p>Usted es uno de los <?= $n ?> vendedores de un mercado. Puede vender hasta <strong><?= (int) $p['units'] ?> unidades</strong> por ronda; cada unidad le cuesta más que la anterior (verá sus costos al decidir). Solo paga el costo de las unidades que vende.</p>
<p>En cada ronda, todos los vendedores <strong>publican al mismo tiempo</strong> un precio (entre 0 y <?= (int) $p['pmax'] ?>) y la cantidad máxima que están dispuestos a vender a ese precio. Ese precio no se puede negociar.</p>
<p>Luego compran <strong>compradores simulados</strong> por computadora. En total quieren <?= count($vals) ?> unidades, valoradas entre <?= max($vals) ?> y <?= min($vals) ?> <?= $u ?>. Empezando por quien más valora el producto, cada comprador compra una unidad al precio más bajo disponible, siempre que ese precio no supere su valor. Si dos vendedores publican el mismo precio, el orden entre ellos se sortea.</p>
<p>Su ganancia es, por cada unidad vendida, el precio menos el costo de esa unidad.</p>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= $p['matching'] === 'partner' ? 'Competirá contra los mismos vendedores en todas las rondas.' : 'Los mercados se sortearán de nuevo en cada ronda.' ?><?php endif; ?></li>
  <li><?= $p['show_prices'] ? 'Al final de cada ronda verá el precio que publicó cada vendedor y cuántas unidades vendió.' : 'Al final de cada ronda verá cuántas unidades vendió y el precio medio de venta del mercado.' ?></li>
</ul>
