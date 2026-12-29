<?php
use RamLab\Games\Oligopoly\OligopolyGame;
$u = e($p['unit']); $rounds = (int) $p['rounds']; $n = (int) $p['group_size']; $mode = $p['mode'];
$f = static fn ($x) => str_replace('.', ',', (string) round((float) $x, 2));
?>
<?php if ($mode === 'differentiated'): ?>
<p>Usted dirige una empresa en un mercado con <?= $n ?> empresas. Cada una vende un producto parecido, pero no idéntico, al de las demás. En cada ronda <strong>usted fija el precio</strong> de su producto (entre 0 y <?= (int) $p['pmax'] ?>). Producir cada unidad le cuesta <?= $f($p['cost']) ?> <?= $u ?>.</p>
<p>Las unidades que vende dependen de su precio y del precio promedio de las demás:</p>
<p style="text-align:center"><strong>ventas = <?= $f($p['alpha']) ?> − <?= $f($p['beta']) ?> × (su precio) + <?= $f($p['gamma']) ?> × (precio promedio de las demás)</strong></p>
<p>Si sube su precio, vende menos; si las demás suben el suyo, usted vende más. Su ganancia es (su precio − <?= $f($p['cost']) ?>) × ventas.</p>
<div class="table-wrap"><table>
  <thead><tr><th class="num">Su precio</th><th class="num">Precio de las demás</th><th class="num">Sus ventas</th><th class="num">Su ganancia</th></tr></thead>
  <tbody>
  <?php foreach ([[20, 20], [20, 30], [30, 20], [30, 30], [40, 40]] as [$a, $o]):
      if ($a > (int) $p['pmax'] || $o > (int) $p['pmax']) { continue; }
      $q = max(0, (float) $p['alpha'] - (float) $p['beta'] * $a + (float) $p['gamma'] * $o); ?>
    <tr><td class="num"><?= $a ?></td><td class="num"><?= $o ?></td><td class="num"><?= $f($q) ?></td><td class="num"><?= $f(($a - (float) $p['cost']) * $q) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php else: ?>
<p>Usted dirige una empresa en un mercado con <?= $n ?> empresas que venden el mismo producto. En cada ronda cada empresa decide <strong>cuántas unidades produce</strong> (entre 0 y <?= (int) $p['qmax'] ?>). Producir cada unidad cuesta <?= $f($p['cost']) ?> <?= $u ?>.</p>
<p>El precio de mercado depende de la producción total de todas las empresas (Q):</p>
<p style="text-align:center"><strong>precio = <?= $f($p['a']) ?> − <?= $f($p['b']) ?> × Q</strong> (nunca menor que 0)</p>
<p>Todas las empresas venden todo lo que producen a ese precio. Su ganancia es (precio − <?= $f($p['cost']) ?>) × su producción. Cuanto más se produce en total, más baja el precio para todas.</p>
<?php if ($mode === 'stackelberg'): ?>
<p><strong>Orden de las decisiones.</strong> Una de las empresas es la <strong>líder</strong>: decide primero. Las demás son <strong>seguidoras</strong>: ven cuánto produjo la líder y después deciden, al mismo tiempo entre ellas. Al comenzar sabrá qué papel le tocó.</p>
<?php else: ?>
<p>Todas las empresas deciden <strong>al mismo tiempo</strong>, sin saber qué eligieron las demás.</p>
<?php endif; ?>
<?php endif; ?>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= $p['matching'] === 'partner' ? 'Competirá contra las mismas empresas en todas las rondas.' : 'Los mercados se sortearán de nuevo en cada ronda.' ?><?php endif; ?></li>
  <li><?= $p['show_others'] ? 'Al final de cada ronda verá lo que eligió cada empresa de su mercado.' : 'Al final de cada ronda verá el resultado del mercado y su ganancia, pero no la decisión de cada competidora.' ?></li>
  <li>Si faltan personas para completar un mercado, el sistema agrega empresas programadas.</li>
</ul>
