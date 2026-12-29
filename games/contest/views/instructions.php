<?php $u = e($p['unit']); $n = (int) $p['group_size']; $E = (int) $p['endowment']; $V = (int) $p['prize']; ?>
<p>Usted y otras <?= $n - 1 ?> personas representan áreas de una organización que compiten por un <strong>premio de <?= $V ?> <?= $u ?></strong> (por ejemplo, un presupuesto adicional).</p>
<ul>
  <li>En cada ronda recibe <strong><?= $E ?> <?= $u ?></strong> y decide cuánto <strong>gastar</strong> en la disputa, de 0 a <?= $E ?>.</li>
  <li>Su probabilidad de ganar es su gasto dividido entre el gasto total del grupo. Si gasta 10 y el grupo gasta 40 en total, gana con 25 % de probabilidad. Si nadie gasta, el premio se sortea.</li>
  <li>Lo gastado se pierde, gane o no. Su pago es <?= $E ?> − su gasto, más <?= $V ?> si gana.</li>
</ul>
<p class="small muted">Todos deciden al mismo tiempo. Al final de cada ronda verá cuánto gastó cada uno y quién ganó.</p>
