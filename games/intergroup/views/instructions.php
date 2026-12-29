<?php
$u = e($p['unit']); $n = (int) $p['team_size']; $E = (int) $p['endowment']; $k = str_replace('.', ',', (string) (float) $p['k']); $b = (int) $p['base'];
$single = $p['structure'] === 'single'; $rounds = (int) $p['rounds'];
?>
<?php if ($single): ?>
<p>Formará parte de un equipo de <?= $n ?> personas. En cada ronda, cada integrante decide si <strong>aporta</strong> o <strong>no aporta</strong>.</p>
<ul>
  <li>Si no aporta, se queda con <?= $E ?> <?= $u ?>. Si aporta, renuncia a esos <?= $E ?> <?= $u ?>.</li>
  <li>Cada aporte, incluido el suyo, suma <?= $k ?> <?= $u ?> a <strong>cada</strong> integrante de su equipo.</li>
  <li>Además, cada persona recibe <?= $b ?> <?= $u ?> fijos por ronda.</li>
</ul>
<?php else: ?>
<p>Formará parte de uno de dos equipos de <?= $n ?> personas, el equipo A y el equipo B, que compiten entre sí. En cada ronda, cada integrante decide si <strong>aporta</strong> a su equipo o <strong>no aporta</strong>.</p>
<ul>
  <li>Si no aporta, se queda con <?= $E ?> <?= $u ?>. Si aporta, renuncia a esos <?= $E ?> <?= $u ?>.</li>
  <li>Cada aporte de su equipo, incluido el suyo, suma <?= $k ?> <?= $u ?> a <strong>cada</strong> integrante de su equipo.</li>
  <li>Cada aporte del equipo rival resta <?= $k ?> <?= $u ?> a <strong>cada</strong> integrante de su equipo.</li>
  <li>Además, cada persona recibe <?= $b ?> <?= $u ?> fijos por ronda.</li>
</ul>
<?php endif; ?>
<p class="small muted">Todos deciden al mismo tiempo y sin comunicarse. Al final de cada ronda verá cuántas personas aportaron<?= $single ? '' : ' en cada equipo' ?>.</p>
<p>Se jugarán <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= $p['matching'] === 'partner' ? 'Los equipos serán los mismos en todas las rondas.' : 'Los equipos se sortearán de nuevo en cada ronda.' ?><?php endif; ?></p>
