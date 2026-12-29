/* RAM LAB · Cadena de reproducción serial (rumores) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var draft = '';

  window.RLGames.serial_reproduction = {
    renderDecision: function (stage, v, submit) {
      var type = v.pending[0];
      if (type === 'read') {
        var end = Date.now() + v.read_seconds * 1000, done = false;
        stage.innerHTML = K.card('<div class="row between"><span>' + K.badge('Eslabón ' + v.position + ' de ' + v.n) + '</span><strong data-clock></strong></div>' +
          '<h2>Lea con atención</h2><p style="font-size:1.05rem;line-height:1.6;user-select:none" data-text>' + RL.esc(v.text) + '</p>' +
          '<button class="btn primary block big" data-send>Terminé de leer</button>');
        var finish = function () { if (!done) { done = true; K.send(stage, submit, 'read', { read: true }); } };
        var tick = function () {
          if (done) { return; }
          var s = Math.max(0, Math.round((end - Date.now()) / 1000));
          var c = stage.querySelector('[data-clock]');
          if (c) { c.textContent = Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2); }
          if (s <= 0) { finish(); } else { setTimeout(tick, 500); }
        };
        tick();
        stage.querySelector('[data-send]').addEventListener('click', finish);
        return;
      }
      stage.innerHTML = K.card('<p>' + K.badge('Eslabón ' + v.position + ' de ' + v.n) + '</p><h2>Escriba lo que recuerde</h2>' +
        '<p class="muted">La siguiente persona leerá solo su texto. Cuente el mensaje lo más completo que pueda.</p>' +
        '<textarea rows="8" maxlength="2000" data-write style="width:100%"></textarea>' +
        '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Pasar el mensaje</button>');
      var ta = stage.querySelector('[data-write]');
      ta.value = draft;
      ta.addEventListener('input', function () { draft = ta.value; });
      stage.querySelector('[data-send]').addEventListener('click', function () {
        if (!ta.value.trim()) { stage.querySelector('[data-err]').textContent = 'Escriba lo que recuerde del mensaje.'; return; }
        var t = ta.value; draft = '';
        K.send(stage, submit, 'write', { text: t });
      });
    },
    updateDecision: function (stage, v, submit, phase) { return phase === 'decide' && stage.querySelector('[data-write], [data-text]') && v.pending[0] === (stage.querySelector('[data-text]') ? 'read' : 'write') ? true : false; },
    renderWait: function (v) {
      return K.wait('', v.current > v.position ? 'Su versión ya pasó al siguiente eslabón. Esperando el final de la cadena (eslabón ' + Math.min(v.current, v.n) + ' de ' + v.n + ')…' : 'Usted es el eslabón ' + v.position + '. Ahora está el eslabón ' + v.current + ' de ' + v.n + '. Espere su turno…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.card('<h2>Cómo cambió el mensaje</h2><p class="small"><strong>Original:</strong> ' + RL.esc(o.original) + '</p>' +
        o.versions.map(function (t, i) { return '<p class="small"' + (i + 1 === v.position ? ' style="background:#E4ECF8;padding:6px;border-radius:6px"' : '') + '><strong>Eslabón ' + (i + 1) + (i + 1 === v.position ? ' (usted)' : '') + ':</strong> ' + RL.esc(t) + '</p>'; }).join(''));
    }
  };
})();
