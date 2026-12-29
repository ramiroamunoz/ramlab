<?php
$u = e($p['unit']); $rounds = (int) $p['rounds']; $E = (int) $p['endowment']; $TE = (int) $p['third_endowment']; $k = (int) $p['impact'];
$levels = \RamLab\Games\ThirdParty\ThirdPartyGame::levels($p);
?>
<p>Participará en grupos de tres personas con papeles distintos, que se sortean:</p>
<ul>
  <li><strong>Persona A (dictador)</strong>: recibe <?= $E ?> <?= $u ?> y decide cuánto transferir a la Persona B: <?= implode(', ', $levels) ?> <?= $u ?>.</li>
  <li><strong>Persona B (receptor)</strong>: no recibe dotación ni toma decisiones; recibe lo que A le transfiera.</li>
  <li><strong>Persona C (observador)</strong>: recibe <?= $TE ?> <?= $u ?>. No gana ni pierde por lo que A haga, pero puede asignar <strong>puntos de castigo</strong> a A. Cada punto le cuesta 1 <?= $u ?> a C y reduce en <?= $k ?> <?= $u ?> el pago de A (que nunca baja de cero).</li>
</ul>
<?php if ($p['elicitation'] === 'strategy'): ?>
<p><strong>Forma de decidir:</strong> A y C deciden al mismo tiempo. C indica de antemano cuántos puntos asignaría para <em>cada</em> transferencia posible; se aplica la que corresponde a lo que A realmente transfirió.</p>
<?php else: ?>
<p><strong>Forma de decidir:</strong> primero decide A; luego C ve la transferencia y decide cuántos puntos asignar.</p>
<?php endif; ?>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'El grupo y los papeles serán los mismos en todas las rondas.', 'perfect_stranger' => 'En cada ronda tendrá un grupo distinto, sin repetir.', default => 'En cada ronda el grupo se sorteará de nuevo.' } ?><?php endif; ?></li>
  <li><?= $p['modality'] === 'individual' ? 'Las otras dos personas serán agentes programados por computadora.' : 'Nadie sabrá quiénes integran su grupo.' ?></li>
</ul>
