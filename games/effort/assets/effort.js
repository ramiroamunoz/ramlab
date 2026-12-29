/* RAM LAB · Tarea real de esfuerzo (contar ceros) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function payText(v) {
    var u = RL.esc(v.unit);
    switch (v.scheme) {
      case 'fixed': return 'Cobra ' + K.num(v.wage, v.wage % 1 ? 2 : 0) + ' ' + u + ' fijos en esta ronda.';
      case 'piece': case 'large': return 'Cobra ' + K.num(v.rate, v.rate % 1 ? 2 : 0) + ' ' + u + ' por cada tabla correcta.';
      case 'small': return 'Cobra ' + K.num(v.small_rate, 2) + ' ' + u + ' por cada tabla correcta.';
      case 'tournament': return 'Quien resuelva más tablas gana ' + K.num(v.win, 0) + ' ' + u + '; quien resuelva menos, ' + K.num(v.lose, 0) + '.';
      default: return 'Esta tarea no tiene pago. Le pedimos que haga su mejor esfuerzo.';
    }
  }
  function grid(t, cols) {
    var h = '';
    for (var i = 0; i < t.length; i += cols) { h += t.slice(i, i + cols).split('').join(' ') + '\n'; }
    return '<pre style="font-family:ui-monospace,Menlo,Consolas,monospace;font-size:clamp(13px,3.6vw,17px);line-height:1.55;letter-spacing:.02em;background:var(--rl-bg,#F3F5F8);padding:10px;border-radius:8px;text-align:center;margin:8px 0;user-select:none">' + h + '</pre>';
  }

  window.RLGames.effort = {
    renderDecision: function (stage, v, submit) {
      var answers = [], k = 0, sent = false, timer = null, end = Date.now() + v.left * 1000;
      function finish() {
        if (sent) { return; }
        sent = true; clearInterval(timer);
        K.send(stage, submit, 'work', { answers: answers });
      }
      function draw() {
        if (k >= v.tables.length) { finish(); return; }
        stage.innerHTML = K.card('<div class="row between small"><span>' + K.badge(payText(v)) + '</span><strong data-clock></strong></div>' +
          '<p class="small muted" style="margin:8px 0 0">Tabla ' + (k + 1) + ' · respondidas: ' + answers.length + '</p>' + grid(v.tables[k], v.cols) +
          '<label class="field"><span>¿Cuántos ceros tiene la tabla?</span><input type="number" min="0" max="150" inputmode="numeric" data-zero style="max-width:140px"></label>' +
          '<div class="row" style="gap:8px;margin-top:8px"><button class="btn primary big" data-next>Siguiente tabla</button><button class="btn ghost" data-send>Terminar</button></div>');
        var inp = stage.querySelector('[data-zero]');
        inp.focus();
        var next = function () {
          if (inp.value === '' || +inp.value < 0 || +inp.value > 150) { inp.focus(); return; }
          answers.push(+inp.value); k++; draw();
        };
        stage.querySelector('[data-next]').addEventListener('click', next);
        inp.addEventListener('keydown', function (e) { if (e.key === 'Enter') { next(); } });
        stage.querySelector('[data-send]').addEventListener('click', finish);
        tick();
      }
      function tick() {
        var s = Math.max(0, Math.round((end - Date.now()) / 1000));
        var c = stage.querySelector('[data-clock]');
        if (c) { c.textContent = Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2); }
        if (s <= 0) { finish(); }
      }
      timer = setInterval(tick, 500);
      if (v.left <= 0) { finish(); return; }
      draw();
    },
    // El reloj y las respuestas viven en la pantalla: los sondeos no deben redibujarla.
    updateDecision: function (stage, v, submit, phase) { return phase === 'decide' ? true : false; },
    renderWait: function () { return K.wait('', 'Trabajo entregado. Esperando el resultado…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = 'Resolvió correctamente ' + o.score + ' de ' + o.attempted + ' tablas respondidas.';
      if (o.rival !== undefined) { line += ' La otra persona resolvió ' + o.rival + '.' + (o.tie ? ' Hubo empate y se decidió por sorteo.' : ''); }
      return K.outcome({ verdict: o.won === undefined ? 'Ronda terminada' : (o.won ? 'Ganó el torneo' : 'No ganó el torneo'), good: o.won !== false, line: line, cells: [['Su pago', K.money(o.my_payoff, v.unit)]] });
    }
  };
})();
