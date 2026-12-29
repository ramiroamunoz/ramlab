<?php
$u = e($p['unit']);
$neutral = $p['labels'] === 'neutral';
$A = $neutral ? 'Opción A' : 'Cooperar';
$B = $neutral ? 'Opción B' : 'No cooperar';
$rounds = (int) $p['rounds'];
?>
<p>Participará en parejas. En cada ronda, usted y la otra persona eligen <strong>al mismo tiempo</strong> entre <strong><?= $A ?></strong> y <strong><?= $B ?></strong>, sin conocer la elección del otro.</p>
<div class="table-wrap"><table>
  <thead><tr><th></th><th>El otro elige <?= $A ?></th><th>El otro elige <?= $B ?></th></tr></thead>
  <tbody>
    <tr><th>Usted elige <?= $A ?></th><td>Usted <?= (int) $p['R'] ?>, el otro <?= (int) $p['R'] ?></td><td>Usted <?= (int) $p['S'] ?>, el otro <?= (int) $p['T'] ?></td></tr>
    <tr><th>Usted elige <?= $B ?></th><td>Usted <?= (int) $p['T'] ?>, el otro <?= (int) $p['S'] ?></td><td>Usted <?= (int) $p['P'] ?>, el otro <?= (int) $p['P'] ?></td></tr>
  </tbody>
</table></div>
<p class="small muted">Montos en <?= $u ?>.</p>
<h3>Cómo se juega</h3>
<ul>
  <?php if ($p['horizon'] === 'random'): ?>
    <li>Después de cada ronda, se juega otra con una probabilidad de <strong><?= (int) $p['delta'] ?> %</strong>. Nadie sabe de antemano cuántas rondas habrá.</li>
  <?php else: ?>
    <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.</li>
  <?php endif; ?>
  <?php if ($rounds > 1 || $p['horizon'] === 'random'): ?><li><?= match ($p['matching']) { 'partner' => 'Su pareja será la misma en todas las rondas.', 'perfect_stranger' => 'En cada ronda tendrá una pareja distinta, sin repetir.', default => 'En cada ronda su pareja se sorteará de nuevo.' } ?></li><?php endif; ?>
  <li><?= $p['modality'] === 'individual' ? 'Su pareja será un agente programado por computadora.' : 'No sabrá quién es su pareja ni ella sabrá quién es usted.' ?></li>
  <?php if ((float) ($p['noise'] ?? 0) > 0): ?>
  <li><strong>Puede haber errores.</strong> En cada ronda, con una probabilidad de <?= str_replace('.', ',', (string) (float) $p['noise']) ?> %, la acción de cada persona se ejecuta al revés de lo que eligió. Los pagos se calculan con las acciones ejecutadas.</li>
  <li>Al final de cada ronda verá la acción ejecutada de la otra persona (no sabrá si fue un error) y la suya, con lo que ganó cada uno.</li>
  <?php else: ?>
  <li>Al final de cada ronda verá lo que eligió la otra persona y lo que ganó cada uno.</li>
  <?php endif; ?>
</ul>
