/* RAM LAB · Influencia social en estimaciones */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function info(v) {
    if (v.prev_mine === undefined || v.prev_mine === null) { return ''; }
    var h = '<div class="card flat" style="padding:12px;margin:10px 0"><div class="small muted">Ronda anterior</div><div>Su estimación: <strong>' + K.num(v.prev_mine, 2) + ' ' + RL.esc(v.qunit) + '</strong></div>';
    if (v.prev_mean !== undefined) { h += '<div>Promedio del grupo: <strong>' + K.num(v.prev_mean, 2) + '</strong></div>'; }
    if (v.prev_all) {
      h += '<div class="small muted" style="margin-top:6px">Estimaciones del grupo, de menor a mayor:</div><div class="row" style="gap:4px;flex-wrap:wrap;margin-top:4px">' +
        v.prev_all.map(function (x) { return '<span class="tag">' + K.num(x, 0) + '</span>'; }).join('') + '</div>';
    }
    return h + '</div>';
  }

  window.RLGames.social_influence = {
    renderDecision: function (stage, v, submit) {
      stage.innerHTML = K.card('<div class="small muted">Ronda ' + v.round + '</div><h2 style="margin-top:4px">' + RL.esc(v.question) + '</h2>' + info(v) +
        '<div class="field"><label for="est">Su estimación (' + RL.esc(v.qunit) + ')</label><input type="number" id="est" data-est min="0" step="any" inputmode="decimal"' +
        (v.prev_mine ? ' value="' + v.prev_mine + '"' : '') + '></div>' +
        '<button class="btn primary block big" data-send>Enviar estimación</button>');
      var inp = stage.querySelector('[data-est]');
      stage.querySelector('[data-send]').addEventListener('click', function () {
        if (!inp.value || parseFloat(inp.value) <= 0) { inp.focus(); return; }
        K.send(stage, submit, 'estimate', { value: inp.value });
      });
    },
    renderWait: function (v) { return K.wait('', 'Estimó ' + K.num(v.mine, 2) + ' ' + v.qunit + '. Esperando al resto del grupo…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: 'Ronda registrada', good: true,
        line: 'Su estimación: ' + K.num(o.mine, 2) + ' ' + RL.esc(v.qunit) + (o.mean !== null ? ' · Promedio del grupo: ' + K.num(o.mean, 2) : '') +
          (o.final ? '. Valor verdadero: <strong>' + K.num(o.truth, 2) + ' ' + RL.esc(v.qunit) + '</strong>. Su pago suma la precisión de todas las rondas.' : '. El valor verdadero y el pago se conocerán al final.'),
        cells: []
      });
    }
  };
})();
