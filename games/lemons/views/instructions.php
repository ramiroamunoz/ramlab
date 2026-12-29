<?php
use RamLab\Games\Lemons\LemonsGame;
$u = e($p['unit']); $rounds = (int) $p['rounds']; $info = $p['info'];
$names = [1 => 'Baja', 2 => 'Media', 3 => 'Alta'];
?>
<p>En cada mercado hay <strong><?= (int) $p['sellers'] ?> vendedores</strong> y <strong><?= (int) $p['buyers'] ?> compradores</strong>. Al comenzar sabrá qué papel le tocó. El producto puede tener tres calidades:</p>
<div class="table-wrap"><table>
  <thead><tr><th>Calidad</th><th class="num">Costo para el vendedor (1.ª unidad)</th><th class="num">Valor para el comprador</th></tr></thead>
  <tbody>
  <?php foreach ([1, 2, 3] as $g): ?>
    <tr><td><?= $names[$g] ?></td><td class="num"><?= LemonsGame::COST[$g] ?></td><td class="num"><?= LemonsGame::VALUE[$g] ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<p class="small muted">Cada unidad adicional que venda un vendedor le cuesta <?= LemonsGame::STEP ?> <?= $u ?> más que la anterior. Cada vendedor puede vender hasta <?= (int) $p['max_units'] ?> unidades; cada comprador compra como máximo una.</p>
<h3>Cómo se juega</h3>
<ol>
  <li><strong>Vendedores.</strong> Cada vendedor elige la calidad de su producto y su precio (entre 0 y <?= (int) $p['pmax'] ?>).<?php if ($info === 'certify'): ?> También puede pagar <?= (int) $p['cert_cost'] ?> <?= $u ?> para <strong>certificar</strong> la calidad: si lo hace, los compradores la verán.<?php endif; ?></li>
  <li><strong>Compradores.</strong> En un orden sorteado, cada comprador ve las ofertas disponibles y elige una o decide no comprar.
    <?= match ($info) {
        'full' => 'Los compradores ven el precio <strong>y la calidad</strong> de cada oferta.',
        'certify' => 'Los compradores ven el precio de todas las ofertas, pero <strong>solo ven la calidad de las certificadas</strong>.',
        default => 'Los compradores <strong>solo ven el precio</strong>; la calidad no se conoce al comprar.',
    } ?></li>
  <li><strong>Pagos.</strong> El vendedor gana el precio menos el costo de cada unidad vendida<?= $info === 'certify' ? ', menos la certificación si la pagó' : '' ?>. El comprador gana el valor de la calidad que recibió menos el precio que pagó (puede ser negativo). Quien no vende o no compra gana 0.</li>
</ol>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.</li>
  <li><?= $p['reveal_after'] ? 'Al final de cada ronda, cada comprador sabrá qué calidad recibió.' : 'Los compradores no sabrán qué calidad recibieron, salvo que la oferta fuera visible.' ?></li>
  <li>Si faltan personas para completar un mercado, el sistema agrega agentes programados.</li>
</ul>
