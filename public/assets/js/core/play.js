/* RAM LAB · sala del participante
   Consulta el estado por polling (304 si no hubo cambios), muestra la fase
   y delega la interfaz de decisión en el módulo del juego (window.RLGames[modulo]). */
(function () {
  'use strict';
  var root = document.getElementById('room');
  if (!root) { return; }

  var RL = window.RL;
  var cfg = {
    stateUrl: root.dataset.stateUrl,
    decisionUrl: root.dataset.decisionUrl,
    joinUrl: root.dataset.joinUrl,
    questionnaireUrl: root.dataset.questionnaireUrl,
    module: root.dataset.module,
    activeMs: parseInt(root.dataset.activeMs, 10) || 2000,
    idleMs: parseInt(root.dataset.idleMs, 10) || 5000
  };
  var game = (window.RLGames || {})[cfg.module];
  var el = {
    stage: root.querySelector('[data-stage]'),
    roundbar: root.querySelector('[data-roundbar]'),
    round: root.querySelector('[data-round]'),
    rounds: root.querySelector('[data-rounds]'),
    rprogress: root.querySelector('[data-rprogress]'),
    timer: root.querySelector('[data-timer]'),
    summary: root.querySelector('[data-summary]'),
    total: root.querySelector('[data-total]'),
    history: root.querySelector('[data-history]'),
    conn: document.querySelector('[data-conn]'),
    toast: document.querySelector('[data-toast]')
  };

  var version = '';
  var state = null;
  var renderedKey = '';
  var offset = 0;           // diferencia reloj servidor - cliente (ms)
  var shownAt = 0;          // cuándo se mostró la decisión actual (para el tiempo de respuesta)
  var pollTimer = null;
  var failures = 0;
  var sending = false;
  var lastPhase = '';
  var lastRound = 0;

  function now() { return Date.now() + offset; }
  if (window.RLKit) { window.RLKit.now = now; }

  function toast(msg) {
    el.toast.textContent = msg;
    el.toast.hidden = false;
    clearTimeout(toast._t);
    toast._t = setTimeout(function () { el.toast.hidden = true; }, 3500);
  }

  function schedule(ms) {
    clearTimeout(pollTimer);
    pollTimer = setTimeout(poll, ms);
  }

  function poll() {
    RL.api('GET', cfg.stateUrl + '?v=' + encodeURIComponent(version)).then(function (r) {
      failures = 0;
      el.conn.hidden = true;
      if (r.status === 401) { window.location.href = cfg.joinUrl; return; }
      if (r.status === 304) { schedule(interval()); return; }
      if (r.status !== 200 || !r.data || !r.data.ok) { schedule(cfg.idleMs); return; }
      state = r.data;
      version = state.v;
      offset = state.server_now - Date.now();
      render();
      schedule(interval());
    }).catch(function () {
      failures++;
      if (failures >= 2) { el.conn.hidden = false; }
      schedule(Math.min(10000, cfg.activeMs * Math.pow(1.5, failures)));
    });
  }

  function interval() {
    if (!state) { return cfg.idleMs; }
    return ['decide', 'wait', 'group_done', 'results'].indexOf(state.phase) >= 0 ? cfg.activeMs : cfg.idleMs;
  }

  function waitBox(title, text) {
    return '<div class="card waitbox"><div class="spinner"></div><h2>' + RL.esc(title) + '</h2><p class="muted" style="margin:0">' + RL.esc(text) + '</p></div>';
  }

  function messageBox(title, text) {
    return '<div class="card waitbox"><h2>' + RL.esc(title) + '</h2><p class="muted" style="margin:0">' + RL.esc(text) + '</p></div>';
  }

  function render() {
    var s = state;
    var inGame = s.round !== undefined;
    el.roundbar.hidden = !inGame || s.phase === 'finished';
    el.summary.hidden = !inGame || !s.history || s.history.length === 0;
    if (inGame) {
      el.round.textContent = s.round;
      el.rounds.textContent = s.rounds_hidden ? '' : s.rounds;
      el.rounds.previousSibling.textContent = s.rounds_hidden ? '' : ' de ';
      el.rprogress.parentNode.hidden = !!s.rounds_hidden;
      el.rprogress.style.width = Math.round(((s.round - (s.phase === 'results' || s.phase === 'finished' ? 0 : 1)) / s.rounds) * 100) + '%';
      el.total.textContent = RL.fmt(s.total, 2) + ' ' + (s.unit || '');
      el.history.innerHTML = (s.history || []).map(function (h) {
        return '<span>R' + h.round + ': ' + RL.fmt(h.points, 2) + '</span>';
      }).join('');
    }

    // Evita redibujar la decisión en curso si el estado relevante no cambió.
    var key = [s.phase, s.round, s.view ? JSON.stringify(s.view) : '', s.session].join('|');
    if (key === renderedKey) { return; }
    // Juegos continuos (mercados): actualizan la pantalla en lugar de redibujarla, para no perder lo que se está escribiendo.
    var cont = (s.phase === 'decide' || s.phase === 'wait') && (lastPhase === 'decide' || lastPhase === 'wait') && s.round === lastRound;
    renderedKey = key;
    if (cont && game.updateDecision && game.updateDecision(el.stage, s.view, submit, s.phase) !== false) {
      lastPhase = s.phase;
      return;
    }
    lastPhase = s.phase;
    lastRound = s.round;

    switch (s.phase) {
      case 'lobby':
        el.stage.innerHTML = waitBox('Está en la sala', 'La partida comenzará cuando el docente la inicie. Mantenga esta pantalla abierta.');
        break;
      case 'late':
        el.stage.innerHTML = messageBox('La partida ya comenzó', 'Ingresó cuando los grupos ya estaban formados. Espere indicaciones del docente.');
        break;
      case 'closed':
        el.stage.innerHTML = messageBox('Sesión cerrada', 'Gracias por participar.');
        break;
      case 'paused':
        el.stage.innerHTML = waitBox('Sesión en pausa', 'El docente pausó la partida. Los tiempos se reanudarán al continuar.');
        break;
      case 'decide':
        shownAt = Date.now();
        el.stage.innerHTML = '';
        game.renderDecision(el.stage, s.view, submit);
        break;
      case 'wait':
        el.stage.innerHTML = game.renderWait ? game.renderWait(s.view) : waitBox('Esperando', 'La otra persona está decidiendo.');
        break;
      case 'group_done':
      case 'results':
        el.stage.innerHTML = game.renderOutcome(s.view, s) +
          (s.phase === 'group_done'
            ? '<p class="muted small" style="text-align:center;margin-top:12px">Esperando que terminen los demás grupos…</p>'
            : (s.round < s.rounds ? '<p class="muted small" style="text-align:center;margin-top:12px">La siguiente ronda comenzará en unos segundos.</p>' : ''));
        break;
      case 'finished':
        el.stage.innerHTML = (s.view && s.view.outcome ? game.renderOutcome(s.view, s) : '') + finalBox(s);
        break;
      default:
        el.stage.innerHTML = waitBox('Conectando', '');
    }
  }

  function finalBox(s) {
    var p = s.payment || {};
    var rule = p.rule === 'random_round' ? 'Ronda sorteada para el pago: ' + p.round
      : p.rule === 'last_round' ? 'Cuenta la última ronda' : 'Suma de todas las rondas';
    return '<div class="card outcome" style="margin-top:14px">' +
      '<div class="eyebrow">' + (s.aborted ? 'Partida interrumpida' : 'Partida terminada') + '</div>' +
      '<div class="bigvalue">' + RL.fmt(p.points, 2) + ' <small>' + RL.esc(s.unit || '') + '</small></div>' +
      '<p class="muted" style="margin:6px 0 0">' + RL.esc(rule) + '</p>' +
      (s.debriefing ? '<div class="card flat" style="margin-top:14px;padding:14px;text-align:left;border-left:4px solid var(--rl-violet)"><strong>Sobre este experimento</strong><p style="margin:6px 0 0">' + RL.esc(s.debriefing) + '</p></div>' : '') +
      (s.post_pending
        ? '<p style="margin:16px 0 10px">Falta un breve cuestionario final.</p><a class="btn primary block big" href="' + cfg.questionnaireUrl + '">Responder el cuestionario</a></div>'
        : '<p style="margin:16px 0 0">Gracias por participar. Ya puede cerrar esta pantalla.</p></div>');
  }

  function submit(action, payload) {
    if (sending) { return Promise.resolve(false); }
    sending = true;
    var key = RL.uuid();
    var body = { action: action, payload: payload, idempotency_key: key, rt_ms: Date.now() - shownAt };
    var attempt = function (n) {
      return RL.api('POST', cfg.decisionUrl, body).then(function (r) {
        if (r.status === 200 && r.data && r.data.ok) {
          version = '';
          renderedKey = '';
          schedule(150);
          return true;
        }
        toast((r.data && r.data.error) || 'No se pudo registrar la decisión.');
        // Se vuelve a consultar el estado, pero no se fuerza el redibujo: si la pantalla no cambió en el servidor,
        // el formulario queda como estaba y la persona no pierde lo que escribió.
        version = '';
        schedule(300);
        return false;
      }).catch(function () {
        // Reintento con la misma clave: el servidor no duplica la decisión.
        if (n < 4) {
          return new Promise(function (res) { setTimeout(res, 800 * (n + 1)); }).then(function () { return attempt(n + 1); });
        }
        toast('Sin conexión. Su decisión se reintentará al recuperar la red.');
        return false;
      });
    };
    return attempt(0).then(function (ok) { sending = false; return ok; });
  }

  // Temporizador local sincronizado con el reloj del servidor
  setInterval(function () {
    if (!state || state.phase !== 'decide' && state.phase !== 'wait' || !state.deadline) {
      el.timer.textContent = '';
      return;
    }
    var left = Math.max(0, Math.ceil((state.deadline - now()) / 1000));
    el.timer.textContent = left + ' s';
    el.timer.className = 'timer' + (left <= 5 ? ' late' : left <= 15 ? ' warn' : '');
    if (left === 0) { schedule(400); }
  }, 250);

  document.addEventListener('visibilitychange', function () {
    if (!document.hidden) { schedule(50); }
  });

  if (!game) {
    el.stage.innerHTML = messageBox('Error de carga', 'No se pudo cargar la interfaz del juego. Recargue la página.');
    return;
  }
  poll();
})();
