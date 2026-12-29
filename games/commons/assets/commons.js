/* RAM LAB · Juego de Bienes Comunes */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.commons = {
    renderDecision: function (stage, v, submit) {
      var start = Math.round(v.tokens / 2);
      stage.innerHTML = K.card('<h2>¿Cuántas fichas invierte en el recurso común?</h2>' +
        '<p class="muted">Tiene ' + v.tokens + ' fichas. Las que no invierta rinden ' + K.num(v.outside) + ' ' + RL.esc(v.unit) + ' cada una en el mercado seguro.' +
        (v.last_total !== undefined ? ' En la ronda anterior el grupo invirtió ' + v.last_total + ' fichas en total.' : '') + '</p>' +
        K.picker({ min: 0, max: v.tokens, value: start, label: 'Fichas al recurso' }) +
        '<button class="btn primary block big" data-send>Confirmar</button>' +
        '<details class="small" style="margin-top:12px"><summary>Rendimiento por ficha según la inversión total del grupo</summary><div class="table-wrap"><table><thead><tr><th class="num">Total del grupo</th><th class="num">Rinde por ficha</th></tr></thead><tbody>' +
        v.table.map(function (r) { return '<tr><td class="num">' + r.X + '</td><td class="num">' + K.num(r.per_token) + '</td></tr>'; }).join('') + '</tbody></table></div></details>');
      var val = start;
      K.bindPicker(stage, { min: 0, max: v.tokens, suffix: function (x) { return 'al recurso · ' + (v.tokens - x) + ' al mercado seguro'; } }, function (x) { val = x; });
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'invest', { amount: val }); });
    },
    renderWait: function () { return K.wait('', 'Su decisión fue registrada. Esperando al resto del grupo…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: 'Ganó ' + K.money(o.my_payoff, v.unit), good: o.per_token === null || o.per_token >= v.outside,
        line: 'Usted invirtió ' + o.mine + ' fichas en el recurso.' + (o.total !== null ? ' El grupo invirtió ' + o.total + ' en total; cada ficha rindió ' + K.num(o.per_token) + ' ' + RL.esc(v.unit) + '.' : ''),
        cells: [['Su pago', K.money(o.my_payoff, v.unit)], ['Mercado seguro por ficha', K.money(v.outside, v.unit)]]
      });
    }
  };
})();
