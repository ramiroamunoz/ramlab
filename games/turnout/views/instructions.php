<?php $u = e($p['unit']); $a = (int) $p['team_a']; $b = (int) $p['team_b']; $c = (int) $p['cost']; $V = (int) $p['prize']; ?>
<p>Formará parte de uno de dos grupos de electores: el grupo A (<?= $a ?> persona<?= $a > 1 ? 's' : '' ?>) y el grupo B (<?= $b ?> persona<?= $b > 1 ? 's' : '' ?>). Cada grupo apoya una opción distinta. En cada ronda decide si <strong>vota</strong> o se <strong>abstiene</strong>.</p>
<ul>
  <li>Votar le cuesta <?= $c ?> <?= $u ?>: si se abstiene, los conserva.</li>
  <?php if ($p['rule'] === 'pr'): ?>
  <li>Cada integrante de un grupo recibe <?= $V ?> <?= $u ?> multiplicado por la proporción de votos que obtuvo su grupo. Si nadie vota, cada uno recibe la mitad.</li>
  <?php else: ?>
  <li>El grupo con más votos gana y <strong>cada uno de sus integrantes</strong> recibe <?= $V ?> <?= $u ?>, haya votado o no. Un empate se decide por sorteo.</li>
  <?php endif; ?>
</ul>
<p class="small muted">Todos deciden al mismo tiempo y sin comunicarse. Al final de cada ronda verá cuántos votaron en cada grupo.</p>
