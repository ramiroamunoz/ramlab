<?php $u = e($p['unit']); $v = (int) $p['v']; $f = (int) $p['fixed_cost']; ?>
<p>Formará pareja con otra persona. Una será la <strong>Empresa</strong> y la otra el <strong>Trabajador</strong>; el rol se sortea.</p>
<ol>
  <li>La Empresa ofrece un <strong>salario</strong> entre <?= (int) $p['w_min'] ?> y <?= $v ?> <?= $u ?><?= $p['desired'] ? ' e indica qué esfuerzo desearía recibir (es solo un pedido: no obliga al Trabajador)' : '' ?>.</li>
  <li>El Trabajador ve la oferta y elige su <strong>esfuerzo</strong>, entre 0,1 y 1. Más esfuerzo le cuesta más al Trabajador y le rinde más a la Empresa.</li>
</ol>
<div class="table-wrap"><table class="small compact">
  <thead><tr><th>Esfuerzo</th><?php foreach (array_keys(RamLab\Games\GiftExchange\GiftExchangeGame::COST) as $e): ?><th class="num"><?= str_replace('.', ',', $e) ?></th><?php endforeach; ?></tr></thead>
  <tbody><tr><td>Costo</td><?php foreach (RamLab\Games\GiftExchange\GiftExchangeGame::COST as $c): ?><td class="num"><?= $c ?></td><?php endforeach; ?></tr></tbody>
</table></div>
<ul>
  <li>Ganancia de la Empresa = (<?= $v ?> − salario) × esfuerzo.</li>
  <li>Ganancia del Trabajador = salario − costo del esfuerzo − <?= $f ?>.</li>
</ul>
<p>Ejemplo: con un salario de 60 y un esfuerzo de 0,5, la Empresa gana (<?= $v ?> − 60) × 0,5 = <?= rtrim(rtrim(number_format(($v - 60) * 0.5, 1, ',', ''), '0'), ',') ?> y el Trabajador gana 60 − 6 − <?= $f ?> = <?= 60 - 6 - $f ?>.</p>
<p>Se jugarán <strong><?= (int) $p['rounds'] ?> ronda<?= (int) $p['rounds'] > 1 ? 's' : '' ?></strong>.</p>
