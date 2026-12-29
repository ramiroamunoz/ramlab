<?php
\RamLab\Core\View::set('title', 'Sesión ' . $s['access_code']);
\RamLab\Core\View::set('scripts', [asset('js/panels/monitor.js')]);
$st = $s['status'];
?>
<div class="pagehead">
  <div>
    <div class="eyebrow"><a href="<?= e(url('lab/experimentos/' . $s['experiment_id'])) ?>"><?= e($s['experiment']['title']) ?></a></div>
    <h1>Sesión <span class="mono"><?= e($s['access_code']) ?></span><?= $s['label'] ? ' · ' . e($s['label']) : '' ?></h1>
    <p><?= e($eg['game_title']) ?> · <?= (int) $params['engine']['rounds'] ?> ronda(s) · <?= $params['engine']['modality'] === 'individual' ? 'contra agente' : 'entre participantes' ?></p>
  </div>
  <div class="row">
    <a class="btn ghost" href="<?= e(url('lab/sesiones/' . $s['id'] . '/proyectar')) ?>" target="_blank" rel="noopener">Proyectar código</a>
    <a class="btn ghost" href="<?= e(url('lab/experimentos/' . $s['experiment_id'] . '/resultados?sesion=' . $s['access_code'])) ?>">Resultados</a>
    <?php if (!empty($chat)): ?><a class="btn ghost" href="<?= e(url('lab/sesiones/' . $s['id'] . '/mensajes.csv')) ?>">Mensajes (CSV)</a><?php endif; ?>
  </div>
</div>

<div class="split" id="monitor" data-url="<?= e(url('api/lab/sesiones/' . $s['id'] . '/monitor')) ?>" data-status="<?= e($st) ?>">
  <div class="stack">
    <div class="card">
      <div class="cardhead">
        <h2>Participantes</h2>
        <span class="small muted"><span data-online>0</span> conectados · <span data-confirmed>0</span> confirmados · <span data-total>0</span> en total</span>
      </div>
      <div class="chips" data-chips><span class="muted small">Esperando participantes…</span></div>
      <p class="small muted" style="margin:14px 0 0"><span class="dot on"></span> conectado en los últimos 20 s · borde punteado: aún no confirmó las instrucciones · violeta: agente programado.</p>
    </div>
    <div class="card" data-gamebox hidden>
      <div class="cardhead"><h2>Partida</h2><span class="tag" data-gamestatus></span></div>
      <div class="grid g3">
        <div><div class="small muted">Ronda</div><div class="bigvalue" style="text-align:left;font-size:2rem"><span data-round>0</span><small> / <span data-rounds>0</span></small></div></div>
        <div><div class="small muted">Grupos resueltos en la ronda</div><div class="bigvalue" style="text-align:left;font-size:2rem"><span data-resolved>0</span><small> / <span data-groups>0</span></small></div></div>
        <div><div class="small muted">Decisiones registradas</div><div class="bigvalue" style="text-align:left;font-size:2rem" data-decisions>0</div></div>
      </div>
      <div class="progress" style="margin-top:14px"><span data-progress style="width:0"></span></div>
    </div>
  </div>
  <aside class="stack">
    <div class="codebox">
      <div class="lbl">Código de acceso</div>
      <div class="code"><?= e($s['access_code']) ?></div>
      <div class="url"><?= e($joinUrl) ?></div>
    </div>
    <div class="card">
      <h3>Control de la sesión</h3>
      <?php if ($st === 'open'): ?>
        <p class="small muted">Cuando los participantes hayan confirmado las instrucciones, inicie la partida. Quien llegue después quedará en espera.</p>
        <form method="post" action="<?= e(url('lab/sesiones/' . $s['id'] . '/iniciar')) ?>" data-confirm="Se formarán los grupos con los participantes confirmados. ¿Iniciar la partida?"><?= csrf_field() ?><button class="btn primary block big" type="submit">Iniciar partida</button></form>
      <?php elseif ($st === 'running'): ?>
        <form method="post" action="<?= e(url('lab/sesiones/' . $s['id'] . '/pausar')) ?>"><?= csrf_field() ?><button class="btn ghost block" type="submit">Pausar</button></form>
      <?php elseif ($st === 'paused'): ?>
        <form method="post" action="<?= e(url('lab/sesiones/' . $s['id'] . '/reanudar')) ?>"><?= csrf_field() ?><button class="btn primary block" type="submit">Reanudar</button></form>
      <?php endif; ?>
      <?php if (in_array($st, ['open', 'running', 'paused'], true)): ?>
        <form method="post" action="<?= e(url('lab/sesiones/' . $s['id'] . '/cerrar')) ?>" style="margin-top:10px" data-confirm="Cerrar la sesión termina la partida para todos. Los datos registrados se conservan. ¿Cerrar?"><?= csrf_field() ?><button class="btn danger block" type="submit">Cerrar sesión</button></form>
      <?php else: ?>
        <p class="small muted" style="margin:0">Sesión cerrada el <?= e(fmt_dt($s['closed_at'])) ?>.</p>
      <?php endif; ?>
      <p class="small muted" data-reload-hint hidden style="margin:12px 0 0">El estado cambió. <a href="">Actualizar la página</a> para ver los controles.</p>
    </div>
  </aside>
</div>
