<?php
$u = e($p['unit']); $sc = (int) $p['scale']; $rounds = (int) $p['rounds'];
$f = 5 * $sc; $hi = 9 * $sc; $lo = 1 * $sc;
?>
<p>Participará en grupos de cuatro personas con papeles distintos, que se sortean: A, B, C1 y C2.</p>
<h3>El reparto</h3>
<p>Hay dos repartos posibles de <?= 20 * $sc ?> <?= $u ?> entre las cuatro personas:</p>
<ul>
  <li><strong>Reparto justo</strong>: A <?= $f ?>, B <?= $f ?>, C1 <?= $f ?> y C2 <?= $f ?> <?= $u ?>.</li>
  <li><strong>Reparto injusto</strong>: A <?= $hi ?>, B <?= $hi ?>, C1 <?= $lo ?> y C2 <?= $lo ?> <?= $u ?>.</li>
</ul>
<p>La <strong>Persona A</strong> elige el reparto justo, el injusto, o <strong>delega</strong> la elección en la Persona B. Si A delega, B debe elegir uno de los dos repartos; no puede rechazar ni devolver la decisión. A y B ganan siempre lo mismo.</p>
<?php if (!empty($p['punishment'])): ?>
<h3>El castigo</h3>
<p>Las personas C1 y C2 indican de antemano, para cada una de las cuatro situaciones posibles (A elige el justo, A elige el injusto, A delega y B elige el justo, A delega y B elige el injusto), cuántos puntos de castigo asignarían a A, a B y al otro receptor: hasta 7 puntos en total por situación. Después se sortea cuál de los dos receptores castiga y se aplica su plan a la situación que realmente ocurrió.</p>
<p>Cada punto de castigo resta <?= $sc ?> <?= $u ?> a quien lo recibe (ningún pago baja de cero). Castigar le cuesta <?= $sc ?> <?= $u ?> al receptor sorteado, sin importar cuántos puntos asigne.</p>
<?php else: ?>
<p>En esta versión los receptores no toman decisiones.</p>
<?php endif; ?>
<h3>Cómo se juega</h3>
<ul>
  <li>Se jugará<?= $rounds > 1 ? 'n' : '' ?> <strong><?= $rounds ?> ronda<?= $rounds > 1 ? 's' : '' ?></strong>.<?php if ($rounds > 1): ?> <?= ($p['matching'] ?? '') === 'partner' ? 'El grupo y los papeles serán los mismos en todas las rondas.' : 'En cada ronda el grupo se sorteará de nuevo.' ?><?php endif; ?></li>
  <li><?= ($p['modality'] ?? '') === 'individual' ? 'Las otras tres personas serán agentes programados por computadora.' : 'Nadie sabrá quiénes integran su grupo.' ?></li>
</ul>
