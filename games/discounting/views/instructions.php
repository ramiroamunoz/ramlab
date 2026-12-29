<?php
use RamLab\Games\Discounting\DiscountingGame;
$u = e($p['unit']); $L = DiscountingGame::lists($p);
?>
<p>Va a elegir entre recibir un monto de dinero <strong>antes</strong> o un monto mayor <strong>después</strong>. Cada fila de la lista ofrece <?= (int) $p['amount'] ?> <?= $u ?> <?= e($L['now']['early']) ?> o un monto que va creciendo fila a fila <?= e($L['now']['late']) ?>.</p>
<?php if (isset($L['future'])): ?>
<p>Después verá una segunda lista con la misma diferencia de <?= (int) $p['delay_days'] ?> días entre las dos fechas, pero ambas fechas empiezan <?= e($L['future']['early']) ?>.</p>
<?php endif; ?>
<ul>
  <li>No hay respuestas correctas ni incorrectas: elija lo que realmente preferiría en cada fila.</li>
  <li>Las elecciones son hipotéticas: imagine que el pago es real y seguro en ambas fechas.</li>
  <li>Lo habitual es elegir el monto cercano en las primeras filas y pasar al monto posterior cuando la diferencia le parezca suficiente.</li>
</ul>
