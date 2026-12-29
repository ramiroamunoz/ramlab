/* RAM LAB · Efecto anclaje */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.anchoring = {
    renderDecision: function (stage, v, submit) {
      var above = v.items.map(function () { return null; });
      stage.innerHTML = K.card('<h2>Estimaciones</h2>' + v.items.map(function (it, i) {
        return '<div style="margin:16px 0;padding-top:12px;border-top:1px solid var(--rl-line)"><div class="small muted">Pregunta ' + (i + 1) + ' de ' + v.items.length + '</div>' +
          '<p style="margin:4px 0 8px"><strong>' + RL.esc(it.q) + '</strong></p>' +
          '<p class="small" style="margin:0 0 6px">¿Es mayor o menor que <strong>' + K.num(it.anchor, 0) + ' ' + RL.esc(it.unit) + '</strong>?</p>' +
          '<div class="choice"><button type="button" class="btn ghost" data-a="' + i + '" data-v="0">Menor</button><button type="button" class="btn ghost" data-a="' + i + '" data-v="1">Mayor</button></div>' +
          '<div class="field" style="margin-top:8px"><label for="e' + i + '">Su estimación (' + RL.esc(it.unit) + ')</label><input type="number" id="e' + i + '" data-e="' + i + '" min="0" step="any" inputmode="decimal"></div></div>';
      }).join('') + '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Enviar respuestas</button>');
      stage.querySelectorAll('[data-a]').forEach(function (b) {
        b.addEventListener('click', function () {
          var i = +b.dataset.a;
          above[i] = b.dataset.v === '1';
          stage.querySelectorAll('[data-a="' + i + '"]').forEach(function (x) { x.className = 'btn ' + (x === b ? 'navy' : 'ghost'); });
        });
      });
      stage.querySelector('[data-send]').addEventListener('click', function () {
        var out = [], err = '';
        v.items.forEach(function (it, i) {
          var e = stage.querySelector('[data-e="' + i + '"]').value;
          if (above[i] === null || e === '') { err = err || 'Complete las dos partes de la pregunta ' + (i + 1) + '.'; }
          out.push({ above: above[i], estimate: e });
        });
        stage.querySelector('[data-err]').textContent = err;
        if (!err) { K.send(stage, submit, 'answers', { items: out }); }
      });
    },
    renderWait: function () { return K.wait('', 'Respuestas registradas.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({ verdict: 'Gracias por responder', good: true, line: 'El docente mostrará los resultados del grupo y explicará el experimento.', cells: [] });
    }
  };
})();
