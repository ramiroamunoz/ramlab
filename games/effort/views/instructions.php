<?php
$u = e($p['unit']); $d = (int) $p['duration']; $s = $p['scheme'];
$f = static fn ($x) => str_replace('.', ',', (string) (float) $x);
?>
<p>Va a realizar una tarea simple durante <strong><?= $d ?> segundos</strong>: en la pantalla aparecerá una tabla de ceros y unos, y debe <strong>contar cuántos ceros tiene</strong>. Escriba el número y pase a la tabla siguiente. Una tabla cuenta como resuelta solo si el número es exacto.</p>
<?php if ($s === 'fixed'): ?>
<p>Recibirá <strong><?= $f($p['wage']) ?> <?= $u ?></strong> por ronda, cualquiera sea el número de tablas que resuelva.</p>
<?php elseif ($s === 'piece'): ?>
<p>Recibirá <strong><?= $f($p['rate']) ?> <?= $u ?></strong> por cada tabla resuelta correctamente.</p>
<?php elseif ($s === 'tournament'): ?>
<p>Competirá con otra persona que hace la misma tarea al mismo tiempo. Quien resuelva más tablas recibe <strong><?= $f($p['prize_win']) ?> <?= $u ?></strong>; quien resuelva menos, <strong><?= $f($p['prize_lose']) ?> <?= $u ?></strong>. Un empate se decide por sorteo.</p>
<?php elseif ($s === 'none'): ?>
<p>Le pedimos que haga su mejor esfuerzo. Esta tarea no tiene pago.</p>
<?php else: ?>
<p>Antes de empezar verá cómo se paga su trabajo en esta actividad.</p>
<?php endif; ?>
<p class="small muted">El reloj empieza cuando aparece la primera tabla. Si se acaba el tiempo, se envía automáticamente lo que haya respondido.</p>
