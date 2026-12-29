<?php $u = e($p['unit']); $U = (int) $p['U']; $K = (int) $p['K']; $rounds = (int) $p['rounds']; ?>
<p>Participará en un grupo de <strong><?= (int) $p['group_size'] ?> personas</strong>. En cada ronda, cada integrante decide en secreto si se <strong>ofrece como voluntario</strong>.</p>
<ul>
  <li>Si <strong>al menos una persona</strong> se ofrece, todos los integrantes reciben <?= $U ?> <?= $u ?>. Cada voluntario paga un costo de <?= $K ?>, por lo que gana <?= $U - $K ?>.</li>
  <li>Si <strong>nadie</strong> se ofrece, todos reciben 0.</li>
</ul>
<div class="table-wrap"><table>
  <thead><tr><th></th><th>Al menos otro se ofrece</th><th>Nadie más se ofrece</th></tr></thead>
  <tbody>
    <tr><th>Usted se ofrece</th><td><?= $U - $K ?></td><td><?= $U - $K ?></td></tr>
    <tr><th>Usted no se ofrece</th><td><?= $U ?></td><td>0</td></tr>
  </tbody>
</table></div>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= match ($p['matching']) { 'partner' => 'Su grupo será el mismo en todas las rondas.', 'perfect_stranger' => 'Su grupo cambiará en cada ronda, procurando no repetir integrantes.', default => 'Los grupos se sortearán de nuevo en cada ronda.' } ?><?php endif; ?></li>
  <li>Al final de cada ronda verá cuántas personas se ofrecieron, sin saber quiénes.</li>
  <li>Si faltan personas para completar un grupo, el sistema agrega agentes programados.</li>
</ul>
