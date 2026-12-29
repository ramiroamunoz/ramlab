<?php $teams = $p['structure'] !== 'individuals'; $n = $teams ? (int) $p['team_size'] : 1; $pie = $n * (int) $p['per_member']; $u = e($p['unit']); $k = (int) $p['attempts']; ?>
<?php if ($teams): ?>
<p>Formará parte de un <strong>equipo de <?= $n ?> personas</strong>. Hay dos equipos: el <strong>proponente</strong> y el <strong>respondedor</strong>. Se le informará en cuál está.</p>
<ul>
  <li>El equipo proponente decide cuánto de <strong><?= $pie ?> <?= $u ?></strong> ofrece al equipo respondedor.</li>
  <li>El equipo respondedor decide si <strong>acepta</strong> o <strong>rechaza</strong>. Si acepta, cada equipo reparte su parte en partes iguales entre sus integrantes. Si rechaza, nadie recibe nada.</li>
  <li>Cada equipo conversa por su propio chat; el otro equipo no lo ve. Después, cada integrante registra la decisión del equipo.</li>
  <li>La decisión debe ser unánime. Si no coinciden, verán lo que registró cada uno y tendrán otro intento (hasta <?= $k ?>). Si al final no coinciden, se usa la mediana de las ofertas o la mayoría de los votos (un empate cuenta como rechazo).</li>
</ul>
<?php else: ?>
<p>Una persona (la <strong>proponente</strong>) decide cuánto de <strong><?= $pie ?> <?= $u ?></strong> ofrece a otra (la <strong>respondedora</strong>). Si la respondedora acepta, se reparte así; si rechaza, ninguna recibe nada. Se le informará su papel.</p>
<?php endif; ?>
<p class="small muted">No escriba su nombre ni datos personales en el chat.</p>
