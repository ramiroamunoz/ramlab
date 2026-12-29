<?php $s = (int) $p['scale']; $u = e($p['unit']); $f = static fn ($x) => number_format($x * $s, 2, ',', '.'); ?>
<p>En esta actividad tomará <strong>diez decisiones</strong>. En cada una elige entre dos loterías: la <strong>Opción A</strong> y la <strong>Opción B</strong>.</p>
<ul>
  <li>La Opción A paga <strong><?= $f(2.00) ?> <?= $u ?></strong> o <strong><?= $f(1.60) ?> <?= $u ?></strong>.</li>
  <li>La Opción B paga <strong><?= $f(3.85) ?> <?= $u ?></strong> o <strong><?= $f(0.10) ?> <?= $u ?></strong>.</li>
</ul>
<p>Lo que cambia entre filas es la probabilidad de obtener el premio mayor: en la fila 1 es de 1 en 10, en la fila 2 de 2 en 10, y así hasta la fila 10, donde el premio mayor es seguro.</p>
<h3>Cómo se paga</h3>
<ul>
  <li>Al terminar, el sistema sorteará <strong>una de las diez filas</strong>. Solo esa fila cuenta.</li>
  <li>Luego lanzará un dado de 10 caras. Si sale un número menor o igual que el número de la fila, recibe el premio mayor de la opción que eligió; si no, el menor.</li>
  <li>Como cualquier fila puede ser la elegida, conviene decidir cada una como si fuera la única.</li>
</ul>
<p>No hay respuestas correctas ni incorrectas: refleje sus preferencias reales.</p>
