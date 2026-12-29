<?php
$u = e($p['unit']); $rounds = (int) $p['rounds']; $obs = (bool) $p['observable'];
$ph = (int) round((float) $p['p_high'] * 100); $pl = (int) round((float) $p['p_low'] * 100);
?>
<p>Participará en parejas: una persona será el <strong>principal</strong> (dueño de un proyecto) y la otra el <strong>agente</strong> (quien lo ejecuta).</p>
<ol>
  <li><strong>Contrato.</strong> El principal ofrece un salario fijo (0 a <?= (int) $p['wmax'] ?>) y un bono (0 a <?= (int) $p['bmax'] ?>) que se paga <?= $obs ? '<strong>si el agente se esfuerza</strong>' : '<strong>si el proyecto tiene éxito</strong>' ?>.</li>
  <li><strong>Aceptación.</strong> El agente acepta o rechaza. Si rechaza, el agente recibe <?= (int) $p['outside'] ?> <?= $u ?> y el principal 0.</li>
  <li><strong>Esfuerzo.</strong> Si acepta, el agente elige su esfuerzo. El esfuerzo alto le cuesta <?= (int) $p['effort_cost'] ?> <?= $u ?> y da éxito con probabilidad <?= $ph ?> %; el esfuerzo bajo no le cuesta nada y da éxito con probabilidad <?= $pl ?> %. <?= $obs ? 'El principal <strong>ve</strong> el esfuerzo.' : 'El principal <strong>no ve</strong> el esfuerzo: solo sabrá si el proyecto tuvo éxito.' ?></li>
</ol>
<p><strong>Pagos.</strong> Si el proyecto tiene éxito, el principal ingresa <?= (int) $p['value'] ?> <?= $u ?>; si fracasa, 0. El principal gana su ingreso menos el salario y el bono que pague. El agente gana el salario más el bono que reciba, menos el costo de su esfuerzo. Los pagos pueden ser negativos.</p>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= $p['matching'] === 'partner' ? 'La pareja será la misma en todas las rondas.' : 'Las parejas y los papeles se sortearán de nuevo en cada ronda.' ?><?php endif; ?></li>
  <li>El éxito del proyecto lo sortea el sistema con las probabilidades indicadas.</li>
</ul>
