<?php
$u = e($p['unit']); $E = (int) $p['endowment']; $N = (int) $p['group_size']; $m = (float) $p['multiplier'];
$f = static fn ($x) => rtrim(rtrim(number_format($x, 2, ',', '.'), '0'), ',');
$rounds = (int) $p['rounds'];
?>
<p>Participará en un grupo de <strong><?= $N ?> personas</strong>. En cada ronda, cada integrante recibe <strong><?= $E ?> <?= $u ?></strong> y decide cuántas aportar a un <strong>fondo común</strong>; el resto queda en su cuenta privada.</p>
<ul>
  <li>Lo que queda en su cuenta privada es solo suyo.</li>
  <li>El total del fondo común se <strong>multiplica por <?= $f($m) ?></strong> y se reparte <strong>en partes iguales</strong> entre los <?= $N ?> integrantes, hayan aportado o no.</li>
  <li>Cada ficha que usted aporta le devuelve <?= $f($m / $N) ?> a usted y lo mismo a cada uno de los demás.</li>
</ul>
<p class="small muted">Ejemplo: si todos aportan <?= $E ?>, el fondo suma <?= $E * $N ?>, se multiplica a <?= $f($E * $N * $m) ?> y cada uno recibe <?= $f($E * $m) ?>. Si usted no aporta y los demás aportan todo, usted recibe <?= $f($E + $E * ($N - 1) * $m / $N) ?>.</p>
<?php if ($p['punishment']): ?>
<h3>Etapa de castigo</h3>
<p>Después de aportar, verá cuánto aportó cada integrante (identificados solo con una letra). Podrá asignar a cada uno de 0 a <?= (int) $p['punish_max'] ?> puntos de castigo. Cada punto que asigne le cuesta <?= $f((float) $p['punish_cost']) ?> <?= $u ?> y reduce en <?= $f((float) $p['punish_impact']) ?> la ganancia del castigado (sin dejarla por debajo de cero).</p>
<?php endif; ?>
<?php if (!empty($p['leader'])): ?>
<p><strong>Liderazgo.</strong> En cada ronda, una persona del grupo, sorteada, es la <strong>líder</strong>: decide su aporte primero. Las demás ven cuánto aportó la líder y después deciden su propio aporte, al mismo tiempo entre ellas.</p>
<?php endif; ?>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Su grupo será el mismo en todas las rondas.', 'perfect_stranger' => 'Su grupo cambiará en cada ronda, procurando no repetir integrantes.', default => 'Los grupos se sortearán de nuevo en cada ronda.' } ?><?php endif; ?></li>
  <li>Al final de cada ronda verá <?= $p['info'] === 'individual' ? 'cuánto aportó cada integrante, sin saber quién es quién' : 'el aporte total de su grupo' ?>.</li>
  <li>Si faltan personas para completar un grupo, el sistema agrega agentes programados.</li>
</ul>
