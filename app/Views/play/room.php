<?php
\RamLab\Core\View::set('title', $game['title']);
$chat = !empty($game['chat']);
\RamLab\Core\View::set('scripts', array_merge([asset('js/core/game-kit.js'), url('game-assets/' . $game['module_key'] . '/' . $game['module_key']), asset('js/core/play.js')], $chat ? [asset('js/core/chat.js')] : []));
?>
<div id="room"
     data-state-url="<?= e(url('api/play/state')) ?>"
     data-decision-url="<?= e(url('api/play/decision')) ?>"
     data-join-url="<?= e(url('jugar')) ?>"
     data-questionnaire-url="<?= e(url('sala/cuestionario')) ?>"
     data-module="<?= e($game['module_key']) ?>"
     data-active-ms="<?= (int) $polling['active_ms'] ?>"
     data-idle-ms="<?= (int) $polling['idle_ms'] ?>">
  <div class="roundbar" data-roundbar hidden>
    <span>Ronda <strong data-round>1</strong><span> de </span><span data-rounds>1</span></span>
    <div class="progress"><span data-rprogress style="width:0"></span></div>
    <span class="timer" data-timer></span>
  </div>
  <div data-stage>
    <div class="card waitbox"><div class="spinner"></div><p class="muted" style="margin:0">Conectando con la sala…</p></div>
  </div>
  <?php if ($chat): ?>
  <section class="card chatbox" data-chat data-chat-url="<?= e(url('api/play/chat')) ?>" hidden aria-live="polite">
    <div class="row between"><strong data-chat-title>Conversación</strong><span class="small muted" data-chat-who></span></div>
    <div class="chatlist" data-chat-list></div>
    <form class="chatform" data-chat-form autocomplete="off">
      <input type="text" maxlength="400" data-chat-input placeholder="Escriba un mensaje…" aria-label="Mensaje">
      <button class="btn primary" type="submit">Enviar</button>
    </form>
    <p class="small muted" style="margin:6px 0 0">Los mensajes son anónimos (se ve solo su letra) y quedan registrados para el análisis. No escriba su nombre ni datos personales.</p>
    <p class="small" data-chat-err style="color:var(--rl-carmine);margin:4px 0 0"></p>
  </section>
  <?php endif; ?>
  <div class="card" style="margin-top:14px" data-summary hidden>
    <div class="row between"><span class="small muted">Su acumulado</span><strong data-total>0</strong></div>
    <div class="history" data-history style="margin-top:8px"></div>
  </div>
  <details class="card" style="margin-top:14px">
    <summary style="cursor:pointer;font-weight:600;color:var(--rl-navy)">Ver instrucciones</summary>
    <div class="instructions" style="margin-top:12px"><?= $instructions ?></div>
  </details>
</div>
<div class="conn" data-conn hidden>Sin conexión. Reintentando…</div>
<div class="toast" data-toast hidden></div>
