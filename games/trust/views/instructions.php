<?php $u = e($p['unit']); $E = (int) $p['endowment']; $m = (int) $p['multiplier']; $Ef = (int) $p['trustee_endowment']; $rounds = (int) $p['rounds']; ?>
<p>Participará en parejas con dos roles: <strong>Inversor</strong> y <strong>Fideicomisario</strong>. El sistema asigna los roles al azar.</p>
<ol>
  <li>El Inversor recibe <strong><?= $E ?> <?= $u ?></strong> y decide cuánto enviar al Fideicomisario (de 0 a <?= $E ?>, en múltiplos de <?= (int) $p['step'] ?>).</li>
  <li>Lo enviado se <strong>multiplica por <?= $m ?></strong> antes de llegar al Fideicomisario.</li>
  <li>El Fideicomisario decide cuánto de lo recibido devolver al Inversor (desde 0 hasta todo).</li>
</ol>
<p>El Inversor gana lo que no envió más lo que le devuelvan. El Fideicomisario gana <?= $Ef > 0 ? "su propia dotación de $Ef $u, más " : '' ?>lo recibido menos lo que devuelva. Nadie está obligado a enviar ni a devolver.</p>
<?php $x = (int) (round($E / 2 / (int) $p['step']) * (int) $p['step']); $y = (int) round($x * $m / 2); ?>
<p class="small muted">Ejemplo: si el Inversor envía <?= $x ?>, el Fideicomisario recibe <?= $x * $m ?>. Si devuelve <?= $y ?>, el Inversor termina con <?= $E - $x + $y ?> y el Fideicomisario con <?= $Ef + $x * $m - $y ?>.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Su pareja será la misma en todas las rondas.', 'perfect_stranger' => 'En cada ronda tendrá una pareja distinta, sin repetir.', default => 'En cada ronda su pareja se sorteará de nuevo.' } ?><?php endif; ?></li>
  <li><?= $p['modality'] === 'individual' ? 'Su pareja será un agente programado por computadora.' : 'No sabrá quién es su pareja ni ella sabrá quién es usted.' ?></li>
</ul>
