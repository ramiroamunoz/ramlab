<?php $u = e($p['unit']); $q = $p['precision']; [$num, $den] = array_map('intval', explode('/', $q)); ?>
<p>Hay dos urnas con bolas marcadas <strong>a</strong> y <strong>b</strong>:</p>
<ul>
  <li><strong>Urna A:</strong> <?= $num ?> bolas «a» y <?= $den - $num ?> «b».</li>
  <li><strong>Urna B:</strong> <?= $den - $num ?> «a» y <?= $num ?> «b».</li>
</ul>
<p>Al comenzar cada ronda, el sistema elige al azar una de las dos urnas, con la misma probabilidad. Nadie sabe cuál es.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Cada integrante del grupo de <?= (int) $p['group_size'] ?> recibe en secreto una bola extraída de la urna elegida (y devuelta a la urna antes de la siguiente extracción). Esa bola es su <strong>pista privada</strong>.</li>
  <li>Luego, uno por uno y en un orden sorteado, cada integrante anuncia qué urna cree que es. Todos ven las predicciones anteriores, pero no las bolas de los demás.</li>
  <li>Quien acierta la urna gana <strong><?= (int) $p['prize'] ?> <?= $u ?></strong>. Quien no acierta, gana 0.</li>
  <li>Se jugarán <strong><?= (int) $p['rounds'] ?> ronda<?= (int) $p['rounds'] > 1 ? 's' : '' ?></strong>, con una urna nueva y un orden nuevo en cada una.</li>
</ul>
