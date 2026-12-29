<?php
use RamLab\Engine\EngineParams;
\RamLab\Core\View::set('title', $e['title']);
$en = $params['engine'];
$g = $params['game'];
$gp = $manifest['parameters'];
$sst = ['open' => 'Abierta', 'running' => 'En curso', 'paused' => 'En pausa', 'closed' => 'Cerrada', 'archived' => 'Archivada'];
$val = static fn (array $def, $v) => match ($def['type']) {
    'enum' => $def['values'][$v] ?? $v,
    'bool' => $v ? 'Sí' : 'No',
    'mix' => $v ? implode(' · ', array_map(static fn ($k, $w) => ($def['values'][$k] ?? $k) . ' ' . round(100 * $w / array_sum($v)) . ' %', array_keys($v), $v)) : 'Un solo perfil',
    default => (string) $v,
};
?>
<div class="pagehead">
  <div>
    <div class="eyebrow"><?= e($eg['game_title']) ?> · v<?= e($eg['semver']) ?></div>
    <h1><?= e($e['title']) ?></h1>
    <div class="row" style="margin-top:6px">
      <span class="tag <?= e($e['purpose']) ?>"><?= $e['purpose'] === 'research' ? 'Investigación' : 'Docencia' ?></span>
      <span class="tag <?= e($e['status']) ?>"><?= ['draft' => 'Borrador editable', 'locked' => 'Configuración congelada', 'archived' => 'Archivado'][$e['status']] ?></span>
      <span class="tag <?= e($eg['type']) ?>"><?= $eg['type'] === 'classic' ? 'Clásico documentado' : 'Simulación didáctica' ?></span>
    </div>
  </div>
  <div class="row">
    <a class="btn ghost" href="<?= e(url('lab/experimentos/' . $e['id'] . '/resultados')) ?>">Resultados</a>
    <a class="btn ghost" href="<?= e(url('lab/experimentos/' . $e['id'] . '/analisis')) ?>">Análisis</a>
    <form class="inline" method="post" action="<?= e(url('lab/experimentos/' . $e['id'] . '/duplicar')) ?>"><?= csrf_field() ?><button class="btn ghost" type="submit">Duplicar</button></form>
    <form class="inline" method="post" action="<?= e(url('lab/experimentos/' . $e['id'] . '/archivar')) ?>" <?= $e['status'] !== 'archived' ? 'data-confirm="El experimento dejará de aparecer en la lista principal. Sus datos se conservan. ¿Archivar?"' : '' ?>><?= csrf_field() ?><button class="btn ghost" type="submit"><?= $e['status'] === 'archived' ? 'Restaurar' : 'Archivar' ?></button></form>
  </div>
</div>

<div class="split">
  <div class="stack">
    <div class="card">
      <div class="cardhead"><h2>Sesiones</h2></div>
      <?php if ($e['status'] !== 'archived'): ?>
      <form method="post" action="<?= e(url('lab/experimentos/' . $e['id'] . '/sesiones')) ?>" class="row" style="margin-bottom:16px;align-items:flex-end">
        <?= csrf_field() ?>
        <div style="flex:2;min-width:200px"><label for="label">Etiqueta de la sesión (opcional)</label><input id="label" name="label" type="text" maxlength="160" placeholder="Ej.: Grupo JC · 8 de diciembre"></div>
        <div style="flex:1;min-width:120px"><label for="max_participants">Máximo de participantes</label><input id="max_participants" name="max_participants" type="number" min="2" max="200" value="60"></div>
        <?php if ($e['assignment'] === 'session' && count($conditions) > 1): ?>
        <div style="flex:1;min-width:160px"><label for="condition_id">Condición de esta sesión</label><select id="condition_id" name="condition_id"><?php foreach ($conditions as $c): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['code']) ?> · <?= e($c['label']) ?></option><?php endforeach; ?></select></div>
        <?php endif; ?>
        <button class="btn primary" type="submit">Abrir sesión nueva</button>
      </form>
      <?php endif; ?>
      <?php if (!$sessions): ?>
        <p class="muted" style="margin:0">Aún no abrió sesiones. Al abrir la primera, la configuración queda congelada y se genera un código de acceso.</p>
      <?php else: ?>
      <div class="table-wrap"><table>
        <thead><tr><th>Código</th><th>Etiqueta</th><?php if ($e['assignment'] === 'session'): ?><th>Condición</th><?php endif; ?><th>Estado</th><th class="num">Participantes</th><th>Apertura</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($sessions as $s): ?>
          <tr>
            <td class="mono"><strong><?= e($s['access_code']) ?></strong></td>
            <td class="small"><?= e($s['label'] ?? '—') ?></td>
            <?php if ($e['assignment'] === 'session'): ?><td class="mono small"><?= e($s['cond_code'] ?? '—') ?></td><?php endif; ?>
            <td><span class="tag <?= e($s['status']) ?>"><?= e($sst[$s['status']]) ?></span></td>
            <td class="num"><?= (int) $s['n'] ?></td>
            <td class="small nowrap"><?= e(fmt_dt($s['opened_at'])) ?></td>
            <td><a class="btn small navy" href="<?= e(url('lab/sesiones/' . $s['id'])) ?>"><?= in_array($s['status'], ['open', 'running', 'paused'], true) ? 'Supervisar' : 'Ver' ?></a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php endif; ?>
    </div>


    <div class="card" id="tratamientos">
      <div class="cardhead"><h2>Tratamientos y asignación</h2>
        <?php if ($e['status'] === 'draft'): ?><a class="btn small navy" href="<?= e(url('lab/experimentos/' . $e['id'] . '/condiciones/nueva')) ?>">Agregar condición</a><?php endif; ?></div>
      <div class="table-wrap"><table>
        <thead><tr><th>Código</th><th>Rótulo</th><th>Qué cambia</th><th class="num">Peso</th><th class="num">Asignados</th><?php if ($e['status'] === 'draft'): ?><th></th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($conditions as $c): ?>
          <tr>
            <td class="mono"><strong><?= e($c['code']) ?></strong></td>
            <td class="small"><?= e($c['label']) ?></td>
            <td class="small"><?= e($c['describe']) ?></td>
            <td class="num"><?= (int) $c['weight'] ?></td>
            <td class="num"><?= (int) $c['n'] ?></td>
            <?php if ($e['status'] === 'draft'): ?>
            <td class="nowrap"><a class="btn small ghost" href="<?= e(url('lab/experimentos/' . $e['id'] . '/condiciones/' . $c['id'])) ?>">Editar</a>
              <?php if (count($conditions) > 1): ?><form class="inline" method="post" action="<?= e(url('lab/experimentos/' . $e['id'] . '/condiciones/' . $c['id'] . '/eliminar')) ?>" data-confirm="¿Eliminar la condición «<?= e($c['code']) ?>»?"><?= csrf_field() ?><button class="btn small ghost" type="submit">Eliminar</button></form><?php endif; ?></td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php $modes = ['block' => 'Aleatorización por bloques permutados (recomendada)', 'simple' => 'Aleatorización simple ponderada', 'session' => 'Una condición por sesión (la elige al abrirla)']; ?>
      <?php if ($e['status'] === 'draft'): ?>
      <form method="post" action="<?= e(url('lab/experimentos/' . $e['id'] . '/diseno')) ?>" class="row" style="margin-top:16px;align-items:flex-end">
        <?= csrf_field() ?>
        <div style="flex:2;min-width:240px"><label for="assignment">Asignación de participantes a condiciones</label>
          <select id="assignment" name="assignment"><?php foreach ($modes as $k => $l): ?><option value="<?= $k ?>" <?= $e['assignment'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
        <div style="flex:2;min-width:200px"><label for="ethics_ref">Aprobación ética (n.º de resolución o protocolo, opcional)</label>
          <input id="ethics_ref" name="ethics_ref" type="text" maxlength="160" value="<?= e($e['ethics_ref'] ?? '') ?>" placeholder="Ej.: CEI-UTEPSA 014/2026"></div>
        <button class="btn navy" type="submit">Guardar</button>
      </form>
      <?php else: ?>
        <p class="small" style="margin:14px 0 0"><strong>Asignación:</strong> <?= e($modes[$e['assignment']]) ?><?= $e['ethics_ref'] ? ' · <strong>Aprobación ética:</strong> ' . e($e['ethics_ref']) : '' ?></p>
      <?php endif; ?>
      <p class="small muted" style="margin:12px 0 0">Con bloques permutados, cada bloque contiene cada condición tantas veces como su peso y se baraja con la semilla del experimento, de modo que los grupos quedan equilibrados a medida que ingresan las personas y la secuencia puede reconstruirse. Las personas de condiciones distintas nunca juegan en el mismo grupo; si una condición no completa un grupo, lo completan agentes programados.</p>
    </div>
    <div class="card">
      <div class="cardhead"><h2>Cuestionarios</h2><a class="small" href="<?= e(url('lab/cuestionarios')) ?>">Administrar cuestionarios</a></div>
      <?php if (!$attached): ?><p class="muted">Sin cuestionarios. Puede agregar uno antes del juego (por ejemplo, datos sociodemográficos) y otro al final (percepciones o escalas).</p><?php endif; ?>
      <?php foreach ($attached as $a): ?>
        <div class="row between" style="padding:8px 0;border-bottom:1px solid var(--rl-line)">
          <span><span class="tag <?= $a['moment'] === 'pre' ? 'teaching' : 'research' ?>"><?= $a['moment'] === 'pre' ? 'Antes del juego' : 'Después del juego' ?></span> <a href="<?= e(url('lab/cuestionarios/' . $a['qid'])) ?>"><?= e($a['title']) ?></a> <span class="small muted">(<?= (int) $a['n'] ?> preguntas)</span></span>
          <?php if ($e['status'] === 'draft'): ?>
            <form class="inline" method="post" action="<?= e(url('lab/experimentos/' . $e['id'] . '/cuestionarios/' . $a['id'] . '/quitar')) ?>"><?= csrf_field() ?><button class="btn small ghost" type="submit">Quitar</button></form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if ($e['status'] === 'draft'): ?>
        <?php if ($available): ?>
        <form method="post" action="<?= e(url('lab/experimentos/' . $e['id'] . '/cuestionarios')) ?>" class="row" style="margin-top:14px;align-items:flex-end">
          <?= csrf_field() ?>
          <div style="flex:2;min-width:200px"><label for="questionnaire_id">Cuestionario</label><select id="questionnaire_id" name="questionnaire_id"><?php foreach ($available as $q): ?><option value="<?= (int) $q['id'] ?>"><?= e($q['title']) ?></option><?php endforeach; ?></select></div>
          <div style="flex:1;min-width:150px"><label for="moment">Momento</label><select id="moment" name="moment"><option value="pre">Antes del juego</option><option value="post">Después del juego</option></select></div>
          <button class="btn navy" type="submit">Agregar</button>
        </form>
        <?php else: ?>
          <p class="small muted" style="margin:12px 0 0">Primero <a href="<?= e(url('lab/cuestionarios')) ?>">cree un cuestionario</a>.</p>
        <?php endif; ?>
      <?php else: ?>
        <p class="small muted" style="margin:12px 0 0">La configuración está congelada; para cambiar los cuestionarios, duplique el experimento.</p>
      <?php endif; ?>
    </div>

    <div class="card">
      <h2>Configuración</h2>
      <div class="grid g2">
        <dl class="kv">
          <?php foreach ($g as $k => $v): if (!isset($gp[$k]) || (in_array($k, ['bot_offer_pct', 'bot_accept_pct'], true) && $en['bot_profile'] !== 'threshold')) { continue; } ?>
            <dt><?= e($gp[$k]['label']) ?></dt><dd><?= e($val($gp[$k], $v)) ?></dd>
          <?php endforeach; ?>
        </dl>
        <dl class="kv">
          <?php foreach ($en as $k => $v): if (!isset($engineFields[$k])) { continue; } ?>
            <dt><?= e($engineFields[$k]['label']) ?></dt><dd><?= e($val($engineFields[$k], $v)) ?><?= $k === 'decision_seconds' && (int) $v === 0 ? ' (sin límite)' : '' ?></dd>
          <?php endforeach; ?>
        </dl>
      </div>
      <?php if (!empty($mixRules)): ?>
        <p class="small muted" style="margin:14px 0 4px"><strong>Reglas de los agentes de la población:</strong></p>
        <ul class="small muted" style="padding-left:1.1em;margin:0"><?php foreach ($mixRules as $n => $rule): ?><li><strong><?= e($n) ?>:</strong> <?= e($rule) ?></li><?php endforeach; ?></ul>
        <p class="small muted" style="margin:6px 0 0"><strong>Sustituto por vencimiento de plazo:</strong> <?= e($botRule) ?></p>
      <?php else: ?>
      <p class="small muted" style="margin:14px 0 0"><strong>Regla del agente:</strong> <?= e($botRule) ?></p>
      <?php endif; ?>
    </div>
  </div>

  <aside class="stack">
    <div class="card">
      <h3>Registro del diseño</h3>
      <dl class="kv small">
        <dt>Creado</dt><dd><?= e(fmt_dt($e['created_at'])) ?></dd>
        <dt>Congelado</dt><dd><?= e(fmt_dt($e['locked_at'])) ?></dd>
        <dt>Semilla</dt><dd class="mono"><?= e((string) $e['seed']) ?></dd>
        <?php if ($e['config_hash']): ?><dt>Hash SHA-256</dt><dd class="mono" style="word-break:break-all;font-weight:400"><?= e($e['config_hash']) ?></dd><?php endif; ?>
      </dl>
    </div>
    <div class="card" id="consentimiento">
      <h3>Consentimiento informado</h3>
      <?php if ($consents): $cur = $consents[0]; ?>
        <p class="small muted" style="margin:0 0 6px">Versión vigente: <?= (int) $cur['version'] ?> · <?= e(fmt_dt($cur['created_at'])) ?> · aceptada por <?= (int) $cur['n'] ?></p>
        <p class="small" style="white-space:pre-line;margin:0"><?= e($cur['body']) ?></p>
        <?php if (count($consents) > 1): ?>
          <details class="small" style="margin-top:10px"><summary>Versiones anteriores (<?= count($consents) - 1 ?>)</summary>
          <?php foreach (array_slice($consents, 1) as $c): ?>
            <div style="border-top:1px solid var(--rl-line);margin-top:8px;padding-top:8px"><strong>Versión <?= (int) $c['version'] ?></strong> · <?= e(fmt_dt($c['created_at'])) ?> · aceptada por <?= (int) $c['n'] ?><div style="white-space:pre-line"><?= e($c['body']) ?></div></div>
          <?php endforeach; ?></details>
        <?php endif; ?>
      <?php else: ?>
        <p class="small muted" style="margin:0">Sin texto de consentimiento. <?= $e['purpose'] === 'research' ? 'Un experimento de investigación debería tenerlo.' : 'En actividades docentes es opcional.' ?></p>
      <?php endif; ?>
      <?php if ($e['status'] !== 'archived'): ?>
      <details style="margin-top:12px"><summary class="small"><?= $consents ? 'Publicar una versión nueva' : 'Agregar consentimiento' ?></summary>
        <form method="post" action="<?= e(url('lab/experimentos/' . $e['id'] . '/consentimiento')) ?>" style="margin-top:8px"><?= csrf_field() ?>
          <textarea name="consent_text" rows="7" maxlength="8000"><?= e($consent ?? '') ?></textarea>
          <p class="small muted">Las versiones anteriores se conservan y cada participante queda vinculado a la que aceptó.</p>
          <button class="btn small navy" type="submit">Publicar versión</button></form></details>
      <?php endif; ?>
    </div>
    <?php if ($e['description']): ?><div class="card"><h3>Objetivo</h3><p class="small" style="white-space:pre-line;margin:0"><?= e($e['description']) ?></p></div><?php endif; ?>
    <div class="card">
      <h3>Guardar como diseño</h3>
      <p class="small muted">Guarde el juego, los parámetros y las condiciones de este experimento para reutilizarlos o compartirlos con otros docentes. No se copian sesiones, datos, cuestionarios ni consentimiento.</p>
      <details><summary class="small"><strong>Completar y guardar</strong></summary>
      <form method="post" action="<?= e(url('lab/experimentos/' . $e['id'] . '/guardar-diseno')) ?>" style="margin-top:10px"><?= csrf_field() ?>
        <div class="field"><label for="d_title">Título</label><input id="d_title" name="title" maxlength="200" value="<?= e($e['title']) ?>" required></div>
        <div class="field"><label for="d_question">Pregunta que responde</label><textarea id="d_question" name="question" rows="2" maxlength="400" required placeholder="¿Cambia la oferta si…?"></textarea></div>
        <div class="field"><label for="d_summary">Resumen (opcional)</label><textarea id="d_summary" name="summary" rows="2" maxlength="1200"><?= e((string) $e['description']) ?></textarea></div>
        <div class="field"><label for="d_expected">Qué se espera observar (opcional)</label><textarea id="d_expected" name="expected" rows="2" maxlength="1200"></textarea></div>
        <div class="field"><label for="d_minimum">Participantes recomendados (opcional)</label><input id="d_minimum" name="minimum" maxlength="400"></div>
        <div class="field"><label for="d_notes">Recomendaciones (opcional, una por línea)</label><textarea id="d_notes" name="notes" rows="2" maxlength="2000"></textarea></div>
        <div class="field"><label for="d_refs">Referencias en APA 7 (opcional, una por línea)</label><textarea id="d_refs" name="references" rows="3" maxlength="3000"></textarea></div>
        <div class="field"><label for="d_vis">Visibilidad</label><select id="d_vis" name="visibility"><option value="private">Privado (solo yo)</option><option value="shared">Compartido con los demás docentes</option></select></div>
        <button class="btn small navy" type="submit">Guardar diseño</button>
      </form></details>
    </div>
  </aside>
</div>
