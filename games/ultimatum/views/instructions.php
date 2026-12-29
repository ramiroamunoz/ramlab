<?php
/** @var array $p parámetros efectivos  @var string $gameKey */
$E = (int) $p['endowment'];
$u = e($p['unit']);
$veto = (bool) $p['veto'];
$price = $p['frame'] === 'price';
$strategy = $veto && $p['elicitation'] === 'strategy';
$rounds = (int) $p['rounds'];
$individual = $p['modality'] === 'individual';
?>
<?php if (!$veto): ?>
  <p>En este juego participan dos personas: un <strong>Dictador</strong> y un <strong>Receptor</strong>. El sistema asigna los roles al azar.</p>
  <p>El Dictador recibe <strong><?= $E ?> <?= $u ?></strong> y decide cuánto entregar al Receptor, en múltiplos de <?= (int) $p['step'] ?>. El Receptor no puede rechazar: recibe lo que el Dictador decida y el Dictador se queda con el resto.</p>
<?php elseif ($price): ?>
  <p>En este juego participan dos personas: un <strong>Vendedor</strong> y un <strong>Comprador</strong>. El sistema asigna los roles al azar.</p>
  <p>Hay un bien que vale <strong><?= $E ?> <?= $u ?></strong> para el Comprador. El Vendedor fija un precio entre 0 y <?= $E ?>, en múltiplos de <?= (int) $p['step'] ?>.</p>
  <?php if ($strategy): ?>
    <p>Antes de conocer el precio, el Comprador indica el <strong>máximo precio</strong> que estaría dispuesto a pagar. Si el precio no supera ese máximo, la compra se realiza.</p>
  <?php else: ?>
    <p>El Comprador ve el precio y decide si compra o no.</p>
  <?php endif; ?>
  <p>Si hay compra, el Vendedor gana el precio y el Comprador gana <?= $E ?> menos el precio. Si no hay compra, ambos ganan cero.</p>
<?php else: ?>
  <p>En este juego participan dos personas: un <strong>Proponente</strong> y un <strong>Respondente</strong>. El sistema asigna los roles al azar.</p>
  <p>El Proponente recibe <strong><?= $E ?> <?= $u ?></strong> y propone cuánto entregar al Respondente, en múltiplos de <?= (int) $p['step'] ?>.</p>
  <?php if ($strategy): ?>
    <p>Al mismo tiempo, sin conocer la propuesta, el Respondente indica el <strong>monto mínimo</strong> que está dispuesto a aceptar. Si la propuesta alcanza ese mínimo, se acepta automáticamente.</p>
  <?php else: ?>
    <p>El Respondente ve la propuesta y decide si la acepta o la rechaza.</p>
  <?php endif; ?>
  <p>Si la propuesta se acepta, cada uno recibe lo acordado. Si se rechaza, <strong>ambos reciben cero</strong>.</p>
<?php endif; ?>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Su pareja será la misma en todas las rondas.', 'perfect_stranger' => 'En cada ronda tendrá una pareja distinta, sin repetir.', default => 'En cada ronda su pareja se sorteará de nuevo.' } ?><?php endif; ?></li>
  <li><?= $individual ? 'Su pareja será un agente programado por computadora.' : 'Su pareja es otra persona de la sala, pero no sabrá quién es ni ella sabrá quién es usted. Si el número de participantes es impar, alguien podría jugar con un agente programado.' ?></li>
  <?php if ((int) $p['decision_seconds'] > 0): ?><li>Tendrá <strong><?= (int) $p['decision_seconds'] ?> segundos</strong> para cada decisión. Si no decide a tiempo, <?= match ($p['timeout_policy']) { 'exclude' => 'su pareja y usted recibirán cero en esa ronda', 'default_action' => 'se aplicará una decisión por defecto', default => 'un agente programado decidirá por usted' } ?>.</li><?php endif; ?>
  <?php if ($rounds > 1): ?><li><?= match ($p['payment_rule']) { 'random_round' => 'Al final se sorteará una ronda y su resultado será el que cuente.', 'last_round' => 'Solo contará el resultado de la última ronda.', default => 'Contará la suma de todas las rondas.' } ?></li><?php endif; ?>
  <li>No hay respuestas correctas ni incorrectas: decida como lo haría realmente.</li>
</ul>
