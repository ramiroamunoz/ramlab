<?php
use RamLab\Games\Fishery\FisheryGame;
$u = e($p['unit']); $rounds = (int) $p['rounds']; $K = (int) $p['capacity']; $g = (float) $p['growth']; $n = (int) $p['group_size']; $m = (int) $p['max_harvest'];
$f = static fn ($x) => str_replace('.', ',', (string) round((float) $x, 2));
?>
<p>Participará en un grupo de <?= $n ?> personas que comparte un recurso renovable, como un lago con peces. Al comenzar hay <strong><?= $K ?> unidades</strong>, que es también el máximo que el lago puede sostener.</p>
<ul>
  <li>En cada ronda, cada persona decide cuántas unidades extraer, de 0 a <?= $m ?>. Cada unidad le da <?= $f($p['price']) ?> <?= $u ?>.</li>
  <li>Si el grupo pide más de lo que hay, lo disponible se reparte en proporción a lo pedido.</li>
  <li>Lo que queda en el lago se <strong>reproduce</strong> antes de la ronda siguiente: crece más cuando el lago está a media capacidad y casi nada cuando está muy lleno o casi vacío. Si se agota, ya no se recupera.</li>
</ul>
<div class="table-wrap"><table>
  <thead><tr><th class="num">Unidades que quedan tras extraer</th><th class="num">Unidades al comenzar la ronda siguiente</th></tr></thead>
  <tbody>
  <?php foreach ([0.1, 0.25, 0.5, 0.75, 1.0] as $fr): $r = $K * $fr; ?>
    <tr><td class="num"><?= $f($r) ?></td><td class="num"><?= $f(FisheryGame::regrow($p, $r)) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<p class="small muted">Con <?= $f($K / 2) ?> unidades en el lago, el recurso repone lo máximo posible: unas <?= $f($g * $K / 4) ?> unidades por ronda para todo el grupo.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> rondas</strong> con el mismo grupo. Lo que gane en cada ronda se suma.</li>
  <li>Al comenzar cada ronda verá cuántas unidades hay en el lago; al terminarla, cuánto extrajo el grupo en total.</li>
  <li>Si faltan personas para completar un grupo, el sistema agrega agentes programados.</li>
</ul>
