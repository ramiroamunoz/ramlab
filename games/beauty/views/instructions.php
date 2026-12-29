<?php
$U = (int) $p['upper']; $pp = $p['p']; $stat = $p['statistic'] === 'median' ? 'la mediana' : 'el promedio';
$rounds = (int) $p['rounds'];
?>
<p>Cada participante elige, en secreto, un <strong>número entero entre 0 y <?= $U ?></strong>.</p>
<p>Cuando todos hayan elegido, se calcula <?= $stat ?> de los números del grupo y se multiplica por <strong><?= e($pp) ?></strong>. Ese es el <strong>número objetivo</strong>.</p>
<p>Gana quien haya elegido el número <strong>más cercano al objetivo</strong> y recibe <?= (int) $p['prize'] ?> <?= e($p['unit']) ?>. Si hay empate, el premio se divide en partes iguales. Los demás reciben cero.</p>
<p class="small muted">Ejemplo: si <?= $stat ?> de los números elegidos fuera 60, el objetivo sería <?= e($pp) ?> × 60 = <?= rtrim(rtrim(number_format(\RamLab\Games\Beauty\BeautyGame::pValue($pp) * 60, 2, ',', ''), '0'), ',') ?>.</p>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>. Al final de cada una verá el objetivo, el número ganador y la distribución de las elecciones.</li>
  <li><?= (int) $p['group_size'] === 0 ? 'Todos los participantes de la sala forman un solo grupo.' : 'Los grupos son de ' . (int) $p['group_size'] . ' personas.' ?></li>
</ul>
