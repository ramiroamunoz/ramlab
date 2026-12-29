<?php \RamLab\Core\View::set('title', 'Panel'); $st = ['open' => 'Abierta', 'running' => 'En curso', 'paused' => 'En pausa', 'closed' => 'Cerrada']; ?>
<div class="pagehead">
  <div><div class="eyebrow">Panel docente</div><h1>Hola, <?= e(explode(' ', $user['name'])[0]) ?></h1><p>Sus experimentos, sesiones activas y resultados recientes.</p></div>
  <a class="btn primary" href="<?= e(url('lab/biblioteca')) ?>">Nuevo experimento</a>
</div>

<div class="grid g5" style="margin-bottom:18px">
  <div class="card kpi"><div class="label">Experimentos</div><div class="value"><?= $stats['experiments'] ?></div><div class="sub">no archivados</div></div>
  <div class="card kpi"><div class="label">Sesiones activas</div><div class="value"><?= $stats['active'] ?></div><div class="sub">abiertas o en curso</div></div>
  <div class="card kpi"><div class="label">Participantes</div><div class="value"><?= $stats['participants'] ?></div><div class="sub">en todas sus sesiones</div></div>
  <div class="card kpi"><div class="label">Decisiones</div><div class="value"><?= $stats['decisions'] ?></div><div class="sub">tomadas por personas</div></div>
  <div class="card kpi"><div class="label">Juegos</div><div class="value"><?= $stats['games'] ?></div><div class="sub">en la biblioteca</div></div>
</div>

<div class="split">
  <div class="stack">
    <div class="card">
      <div class="cardhead"><h2>Sesiones activas</h2></div>
      <?php if (!$sessions): ?>
        <p class="muted" style="margin:0">No hay sesiones activas. Abra una desde la página de un experimento.</p>
      <?php else: ?>
      <div class="table-wrap"><table>
        <thead><tr><th>Código</th><th>Experimento</th><th>Estado</th><th class="num">Conectados</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($sessions as $s): ?>
          <tr>
            <td class="mono"><strong><?= e($s['access_code']) ?></strong></td>
            <td><span class="gamechip cat-<?= e($s['cat_code'] ?? '') ?>"><span class="gameicon xs"><?= icon($s['game_icon'] ?? null) ?></span><span><?= e($s['title']) ?></span></span><?= $s['label'] ? '<br><span class="small muted">' . e($s['label']) . '</span>' : '' ?></td>
            <td><span class="tag <?= e($s['status']) ?>"><?= e($st[$s['status']] ?? $s['status']) ?></span></td>
            <td class="num"><?= (int) $s['online'] ?> / <?= (int) $s['n'] ?></td>
            <td><a class="btn small navy" href="<?= e(url('lab/sesiones/' . $s['id'])) ?>">Supervisar</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php endif; ?>
    </div>
    <div class="card">
      <div class="cardhead"><h2>Experimentos recientes</h2><a class="small" href="<?= e(url('lab/experimentos')) ?>">Ver todos</a></div>
      <?php if (!$recent): ?>
        <div class="empty"><p>Todavía no creó experimentos.</p><a class="btn primary" href="<?= e(url('lab/biblioteca')) ?>">Elegir un juego de la biblioteca</a></div>
      <?php else: ?>
      <div class="table-wrap"><table>
        <thead><tr><th>Experimento</th><th>Juego</th><th>Propósito</th><th>Creado</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $x): ?>
          <tr>
            <td><a href="<?= e(url('lab/experimentos/' . $x['id'])) ?>"><strong><?= e($x['title']) ?></strong></a></td>
            <td class="small"><span class="gamechip cat-<?= e($x['cat_code'] ?? '') ?>"><span class="gameicon xs"><?= icon($x['game_icon'] ?? null) ?></span><?= e($x['game_title']) ?></span></td>
            <td><span class="tag <?= e($x['purpose']) ?>"><?= $x['purpose'] === 'research' ? 'Investigación' : 'Docencia' ?></span></td>
            <td class="small nowrap"><?= e(fmt_dt($x['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php endif; ?>
    </div>
  </div>
  <div class="card">
    <h2>Sesiones finalizadas</h2>
    <?php if (!$finished): ?><p class="muted" style="margin:0">Aún no hay sesiones cerradas.</p><?php endif; ?>
    <?php foreach ($finished as $f): ?>
      <div style="padding:10px 0;border-bottom:1px solid var(--rl-line)">
        <div class="row between"><strong class="mono"><?= e($f['access_code']) ?></strong><span class="small muted"><?= e(fmt_dt($f['closed_at'])) ?></span></div>
        <div class="small"><?= e($f['title']) ?></div>
        <a class="small" href="<?= e(url('lab/experimentos/' . $f['experiment_id'] . '/resultados')) ?>">Ver resultados</a>
      </div>
    <?php endforeach; ?>
  </div>
</div>
