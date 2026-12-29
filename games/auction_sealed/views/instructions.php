<?php $u = e($p['unit']); $second = $p['format'] === 'second'; $rounds = (int) $p['rounds']; ?>
<p>Participará en una subasta con <strong><?= (int) $p['group_size'] ?> postores</strong>. En cada ronda se subasta un objeto ficticio.</p>
<ul>
  <li>Al comenzar la ronda recibirá su <strong>valor privado</strong>: lo que el objeto vale para usted, un número entre <?= (int) $p['value_min'] ?> y <?= (int) $p['value_max'] ?> <?= $u ?>. Cada postor recibe un valor distinto, sorteado al azar, y nadie conoce el valor de los demás.</li>
  <li>Cada postor entrega una <strong>oferta secreta</strong>, al mismo tiempo que los demás.</li>
  <li>Gana la oferta más alta. Si hay empate, se sortea el ganador.</li>
  <?php if ($second): ?>
  <li>El ganador <strong>paga la segunda oferta más alta</strong>, no la suya.</li>
  <?php else: ?>
  <li>El ganador <strong>paga lo que ofreció</strong>.</li>
  <?php endif; ?>
  <li>Ganancia del ganador = su valor − el precio pagado<?= (int) $p['endowment'] > 0 ? ' + un saldo de ' . (int) $p['endowment'] . ' ' . $u : '' ?>. Los demás reciben <?= (int) $p['endowment'] > 0 ? 'el saldo de ' . (int) $p['endowment'] : '0' ?>. Si paga más de lo que vale el objeto, pierde.</li>
</ul>
<h3>Ejemplo</h3>
<p>Su valor es 70. Ofrece 60 y la segunda oferta más alta es 50. Usted gana y <?= $second ? 'paga 50: gana 70 − 50 = 20' : 'paga 60: gana 70 − 60 = 10' ?>.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>, con un valor nuevo en cada una.</li>
  <li>Al final de cada ronda verá si ganó y el precio pagado<?= $p['feedback'] === 'bids' ? ', además de todas las ofertas del grupo sin identificar a sus autores' : '' ?>.</li>
  <li>Si faltan personas para completar una subasta, el sistema agrega agentes programados.</li>
</ul>
