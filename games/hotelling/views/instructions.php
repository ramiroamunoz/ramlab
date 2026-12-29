<?php
$u = e($p['unit']); $rounds = (int) $p['rounds']; $n = (int) $p['group_size'];
$f = static fn ($x) => str_replace('.', ',', (string) round((float) $x, 2));
?>
<p>Usted dirige una de las <?= $n ?> empresas de un mercado. Los gustos de los consumidores se ordenan en una línea de <strong>0 a 100</strong>: hay <?= (int) $p['consumers'] ?> consumidores repartidos de forma pareja a lo largo de la línea. En cada ronda usted elige <strong>dónde ubicar su producto</strong> en esa línea.</p>
<p>Todas las empresas cobran el mismo precio. Cada consumidor compra a la empresa <strong>más cercana</strong> a su gusto; si dos o más empresas eligen el mismo punto, se reparten esos clientes en partes iguales. Usted gana <?= $f($p['margin']) ?> <?= $u ?> por cada consumidor que le compre.</p>
<p class="small muted">Ejemplo con dos empresas: si una se ubica en 30 y la otra en 70, los consumidores de 0 a 50 compran a la primera y los de 50 a 100 a la segunda.</p>
<ul>
  <li>Todas las empresas deciden <strong>al mismo tiempo</strong>.</li>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= $p['matching'] === 'partner' ? 'Competirá contra las mismas empresas en todas las rondas.' : 'Los mercados se sortearán de nuevo en cada ronda.' ?><?php endif; ?></li>
  <li><?= $p['show_others'] ? 'Al final de cada ronda verá dónde se ubicó cada empresa.' : 'Al final de cada ronda solo verá su propia participación de mercado.' ?></li>
</ul>
