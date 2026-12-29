/* RAM LAB · Paradoja de la elección (Iyengar y Lepper, 2000) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var ERR = '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p>';
  var COAT = { a: '#5A3A2B', l: '#9C6B4E', w: '#E9DCC4' };

  function likert(key, q, lo, hi) {
    var b = '';
    for (var i = 1; i <= 7; i++) {
      b += '<label style="display:flex;flex-direction:column;align-items:center;gap:2px;font-size:.85em"><input type="radio" name="' + key + '" value="' + i + '" data-lk>' + i + '</label>';
    }
    return '<fieldset style="margin:14px 0;border:0;padding:0"><legend style="font-weight:600;margin-bottom:6px">' + q + '</legend>' +
      '<div style="display:grid;grid-template-columns:repeat(7,1fr);gap:2px">' + b + '</div>' +
      '<div class="muted small" style="display:flex;justify-content:space-between"><span>1 = ' + lo + '</span><span>7 = ' + hi + '</span></div></fieldset>';
  }
  function read(stage, keys) {
    var out = {}, miss = false;
    keys.forEach(function (k) { var r = stage.querySelector('input[name="' + k + '"]:checked'); if (!r) { miss = true; } else { out[k] = parseInt(r.value, 10); } });
    return miss ? null : out;
  }

  window.RLGames.choice_overload = {
    renderDecision: function (stage, v, submit) {
      if (v.pending.indexOf('choose') >= 0) {
        var n = v.options.length;
        stage.innerHTML = K.card('<h2>Elija un bombón</h2><p class="muted">Hay ' + n + ' bombones artesanales distintos. Elija el que más le gustaría probar.</p>' +
          '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(' + (n > 6 ? 96 : 130) + 'px,1fr));gap:8px;margin-top:10px">' +
          v.options.map(function (o) {
            return '<button class="btn ghost" data-pick="' + o.code + '" style="display:flex;flex-direction:column;align-items:center;gap:6px;padding:10px 6px;height:auto;white-space:normal;text-align:center;font-size:.85em;line-height:1.2">' +
              '<svg viewBox="0 0 40 40" width="34" height="34" aria-hidden="true"><rect x="5" y="9" width="30" height="22" rx="8" fill="' + COAT[o.coat] + '" stroke="#3a2a20" stroke-width="1.2"/><path d="M10 16q10 6 20 0" fill="none" stroke="' + (o.coat === 'w' ? '#b99a73' : '#f2e3cc') + '" stroke-width="1.6"/></svg>' +
              RL.esc(o.name) + '</button>';
          }).join('') + '</div>');
        stage.querySelectorAll('[data-pick]').forEach(function (b) {
          b.addEventListener('click', function () { K.send(stage, submit, 'choose', { choice: b.dataset.pick }); });
        });
        return;
      }
      if (v.pending.indexOf('process') >= 0) {
        stage.innerHTML = K.card('<h2>Sobre la elección</h2><p class="muted">Eligió: <strong>' + RL.esc(v.chosen) + '</strong>.</p>' +
          likert('enjoyment', '¿Cuánto disfrutó al elegir?', 'nada', 'muchísimo') +
          likert('difficulty', '¿Qué tan difícil le resultó elegir?', 'nada difícil', 'muy difícil') +
          likert('frustration', '¿Qué tan frustrante le resultó elegir?', 'nada frustrante', 'muy frustrante') + ERR +
          '<button class="btn primary block big" data-send>Continuar</button>');
        stage.querySelector('[data-send]').addEventListener('click', function () {
          var d = read(stage, ['enjoyment', 'difficulty', 'frustration']);
          if (!d) { stage.querySelector('[data-err]').textContent = 'Responda las tres preguntas.'; return; }
          K.send(stage, submit, 'process', d);
        });
        return;
      }
      if (v.pending.indexOf('after') >= 0) {
        stage.innerHTML = K.card('<h2>Sobre su bombón</h2><p class="muted">Imagine que ya probó el bombón que eligió: <strong>' + RL.esc(v.chosen) + '</strong>.</p>' +
          likert('satisfaction', '¿Qué tan satisfecho está con el bombón que eligió?', 'nada', 'muchísimo') +
          likert('regret', '¿Cree que algún otro de los bombones le habría gustado más?', 'seguro que no', 'seguro que sí') +
          '<fieldset style="margin:14px 0;border:0;padding:0"><legend style="font-weight:600;margin-bottom:6px">Como compensación por participar, ¿qué preferiría?</legend><div class="optlist">' +
          '<label><input type="radio" name="take" value="product" data-take> Una caja de cuatro bombones de esta misma línea</label>' +
          '<label><input type="radio" name="take" value="cash" data-take> ' + RL.esc(v.currency) + ' ' + v.cash + ' en efectivo</label></div></fieldset>' + ERR +
          '<button class="btn primary block big" data-send>Terminar</button>');
        stage.querySelector('[data-send]').addEventListener('click', function () {
          var d = read(stage, ['satisfaction', 'regret']), t = stage.querySelector('input[name="take"]:checked');
          if (!d || !t) { stage.querySelector('[data-err]').textContent = 'Responda todas las preguntas.'; return; }
          d.take = t.value;
          K.send(stage, submit, 'after', d);
        });
      }
    },
    renderWait: function () { return K.wait('Participante', 'Registrando sus respuestas…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        badge: 'Resultado', verdict: 'Eligió entre ' + o.n + ' bombones', good: true,
        line: 'En el estudio original, quienes eligieron entre 6 bombones quedaron más satisfechos y prefirieron con más frecuencia la caja de bombones que quienes eligieron entre 30.',
        cells: [['Su elección', RL.esc(o.chosen)], ['Satisfacción', o.satisfaction + ' de 7'], ['Compensación', o.take === 'product' ? 'Caja de bombones' : 'Efectivo']]
      });
    }
  };
})();
