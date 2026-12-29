<?php $u = e($p['unit']); $pot = (int) $p['pot']; ?>
<p>La actividad tiene dos partes.</p>
<h3>1. Preferencias</h3>
<p>Verá <?= (int) $p['pairs'] ?> pares de imágenes abstractas y elegirá en cada par la que más le guste. No hay respuestas correctas.</p>
<?php if ($p['assignment'] === 'random'): ?>
<p>Luego el sistema le asignará <strong>al azar</strong> a uno de dos grupos: el grupo Geométrico o el grupo Orgánico.</p>
<?php else: ?>
<p>Según el estilo que prefiera con más frecuencia, formará parte del grupo <strong>Geométrico</strong> o del grupo <strong>Orgánico</strong>. Si uno de los grupos queda con muy pocos integrantes, algunas personas se reasignarán al azar.</p>
<?php endif; ?>
<h3>2. Repartos</h3>
<ul>
  <li>Decidirá cómo repartir <?= $pot ?> <?= $u ?> entre dos personas, varias veces. Solo sabrá su número y su grupo; nadie sabrá quién es quién.</li>
  <li>Nunca reparte puntos para usted mismo. Sus puntos son los que le asignen los demás en sus propios repartos.</li>
</ul>
