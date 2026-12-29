/* RAM LAB · Efecto de escasez (Worchel, Lee y Adewole, 1975) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var ERR = '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p>';
  var POS = [[60, 168], [100, 170], [140, 168], [70, 140], [112, 142], [150, 140], [58, 114], [98, 116], [138, 114], [100, 90]];

  function jar(n) {
    var c = '';
    for (var i = 0; i < n; i++) {
      var p = POS[i];
      c += '<g transform="translate(' + p[0] + ',' + p[1] + ')"><circle r="17" fill="#C98F4E" stroke="#8A5A2B" stroke-width="1.5"/>' +
        '<circle cx="-6" cy="-5" r="2.6" fill="#4A2C17"/><circle cx="5" cy="-7" r="2.2" fill="#4A2C17"/><circle cx="7" cy="5" r="2.6" fill="#4A2C17"/><circle cx="-5" cy="7" r="2" fill="#4A2C17"/></g>';
    }
    return '<svg viewBox="0 0 200 210" width="180" height="190" role="img" aria-label="Frasco con ' + n + ' galletas" style="display:block;margin:8px auto">' +
      '<rect x="62" y="14" width="76" height="16" rx="4" fill="#8E9AAB"/><path d="M50 34h100q14 0 14 14v136q0 16-16 16H52q-16 0-16-16V48q0-14 14-14z" fill="#EAF2F8" stroke="#9FB2C4" stroke-width="2.5"/>' +
      c + '<path d="M52 52v120" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".7"/></svg>' +
      '<p class="muted small" style="text-align:center">' + n + ' galleta' + (n === 1 ? '' : 's') + ' en el frasco</p>';
  }
  function likert(key, q, lo, hi) {
    var b = '';
    for (var i = 1; i <= 7; i++) { b += '<label style="display:flex;flex-direction:column;align-items:center;gap:2px;font-size:.85em"><input type="radio" name="' + key + '" value="' + i + '" data-lk>' + i + '</label>'; }
    return '<fieldset style="margin:14px 0;border:0;padding:0"><legend style="font-weight:600;margin-bottom:6px">' + q + '</legend><div style="display:grid;grid-template-columns:repeat(7,1fr);gap:2px">' + b +
      '</div><div class="muted small" style="display:flex;justify-content:space-between"><span>1 = ' + lo + '</span><span>7 = ' + hi + '</span></div></fieldset>';
  }

  function form(stage, v, submit, msg) {
    stage.innerHTML = K.card('<h2>Las galletas</h2>' + (msg || '') + jar(v.end) +
      '<p class="muted">Son galletas artesanales con chips de chocolate, todas de la misma receta.</p>' +
      likert('desire', '¿Cuánto le gustaría comer una de estas galletas?', 'nada', 'muchísimo') +
      likert('attractive', '¿Qué tan atractivas le parecen?', 'nada', 'muchísimo') +
      '<label class="field"><span>¿Cuánto pagaría por una galleta? (' + RL.esc(v.currency) + ')</span><input type="number" min="0" max="1000" step="0.5" inputmode="decimal" data-price></label>' + ERR +
      '<button class="btn primary block big" data-send>Enviar</button>');
    stage.querySelector('[data-send]').addEventListener('click', function () {
      var d = stage.querySelector('input[name="desire"]:checked'), a = stage.querySelector('input[name="attractive"]:checked'), p = stage.querySelector('[data-price]').value;
      if (!d || !a || p === '' || +p < 0) { stage.querySelector('[data-err]').textContent = 'Responda las dos escalas e indique un precio.'; return; }
      K.send(stage, submit, 'rate', { desire: +d.value, attractive: +a.value, price: parseFloat(p) });
    });
  }

  window.RLGames.scarcity = {
    renderDecision: function (stage, v, submit) {
      if (v.pending.indexOf('rate') < 0) { return; }
      if (v.start === v.end) { form(stage, v, submit, '<p class="muted">Frente a usted hay un frasco de galletas.</p>'); return; }
      stage.innerHTML = K.card('<h2>Las galletas</h2><p class="muted">Frente a usted hay un frasco de galletas.</p>' + jar(v.start) +
        '<button class="btn primary block big" data-next>Continuar</button>');
      stage.querySelector('[data-next]').addEventListener('click', function () {
        var why = v.cause === 'demand'
          ? 'Un momento después, la persona a cargo cambia el frasco por otro: explica que las galletas tuvieron mucha demanda entre los participantes anteriores y que solo quedan estas.'
          : 'Un momento después, la persona a cargo cambia el frasco por otro: explica que, por un error, se entregó el frasco equivocado y que debe usar este.';
        form(stage, v, submit, '<p style="background:var(--rl-paper,#F3F5F8);padding:10px 12px;border-radius:8px">' + why + '</p>');
      });
    },
    renderWait: function () { return K.wait('Participante', 'Registrando sus respuestas…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        badge: 'Resultado', verdict: 'Condición: ' + RL.esc(o.condition), good: true,
        line: 'Otras personas vieron el frasco con otra cantidad de galletas. Al comparar las respuestas se observa si la escasez cambia la valoración de un mismo producto.',
        cells: [['Su deseo', o.desire + ' de 7'], ['Precio que pagaría', RL.esc(v.currency) + ' ' + RL.fmt(o.price, 2)]]
      });
    }
  };
})();
