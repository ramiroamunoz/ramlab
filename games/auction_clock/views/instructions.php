<?php $u = e($p['unit']); $en = $p['format'] === 'english'; $rounds = (int) $p['rounds']; $min = (int) $p['value_min']; $max = (int) $p['value_max']; $step = (int) $p['step']; $tick = rtrim(rtrim(number_format((float) $p['tick_seconds'], 1, ',', ''), '0'), ','); ?>
<p>Participará en una subasta con <strong><?= (int) $p['group_size'] ?> postores</strong>. En cada ronda se subasta un objeto ficticio.</p>
<ul>
  <li>Al comenzar recibirá su <strong>valor privado</strong>: lo que el objeto vale para usted, entre <?= $min ?> y <?= $max ?> <?= $u ?>. Cada postor recibe un valor distinto y nadie conoce el de los demás.</li>
  <?php if ($en): ?>
  <li>Un <strong>reloj de precios sube</strong> desde <?= $min ?>: aumenta <?= $step ?> <?= $u ?> cada <?= $tick ?> segundo(s).</li>
  <li>Todos empiezan como compradores activos. Cuando no quiera seguir, pulse <strong>«Me retiro»</strong>; no podrá volver a entrar.</li>
  <li>Cuando queda <strong>un solo postor</strong>, el reloj se detiene: esa persona gana y paga el precio al que se retiró el penúltimo.</li>
  <li>Si el precio llega a <?= $max ?> con varios postores activos, se sortea el ganador entre ellos y paga <?= $max ?>.</li>
  <?php else: ?>
  <li>Un <strong>reloj de precios baja</strong> desde <?= $max ?>: disminuye <?= $step ?> <?= $u ?> cada <?= $tick ?> segundo(s).</li>
  <li>La primera persona que pulse <strong>«Compro»</strong> se lleva el objeto al precio que muestra el reloj en ese momento, y la subasta termina.</li>
  <li>Si el precio llega a <?= $min ?> sin que nadie compre, el objeto no se vende.</li>
  <?php endif; ?>
  <li>Ganancia del ganador = su valor − el precio<?= (int) $p['endowment'] > 0 ? ' + un saldo de ' . (int) $p['endowment'] . ' ' . $u : '' ?>. Los demás reciben <?= (int) $p['endowment'] > 0 ? 'el saldo' : '0' ?>. Si paga más de lo que vale el objeto, pierde.</li>
</ul>
<h3>Cómo se juega</h3>
<ul>
  <li>El reloj comienza unos segundos después de mostrarse su valor.</li>
  <li>El precio válido es el que registra el servidor al recibir su decisión; con una conexión lenta puede diferir en un paso del que vio en pantalla.</li>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>, con un valor nuevo en cada una. Si faltan personas, el sistema agrega agentes programados.</li>
</ul>
