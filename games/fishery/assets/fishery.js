/* RAM LAB · Juego de Recursos Compartidos (pesquería) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function gauge(stock, cap) {
    var pct = Math.max(0, Math.min(100, stock / cap * 100));
    return '<div style="margin:12px 0"><div class="small muted">Unidades en el lago: <strong>' + K.num(stock, 1) + '</strong> de ' + cap + '</div>' +
      '<div style="height:14px;border-radius:7px;background:#E6EAF0;overflow:hidden;margin-top:6px"><div style="height:100%;width:' + pct + '%;background:' + (pct < 25 ? '#C8102E' : '#2D518B') + '"></div></div></div>';
  }

  window.RLGames.fishery = {
    renderDecision: function (stage, v, submit) {
      var start = Math.min(v.max, Math.round(v.msy / v.n));
      stage.innerHTML = K.card('<h2>Ronda ' + v.round + ' de ' + v.rounds + ': ¿cuántas unidades extrae?</h2>' + gauge(v.stock, v.capacity) +
        '<p class="muted">Cada unidad le da ' + K.num(v.price) + ' ' + RL.esc(v.unit) + '. Con medio lago, el recurso repone unas ' + K.num(v.msy, 1) + ' unidades por ronda para todo el grupo.</p>' +
        K.picker({ min: 0, max: v.max, value: start, label: 'Unidades' }) + '<button class="btn primary block big" data-send>Confirmar</button>' +
        '<details class="small" style="margin-top:12px"><summary>¿Cómo quedará el lago?</summary><div class="table-wrap"><table><thead><tr><th class="num">Si el grupo extrae</th><th class="num">La próxima ronda habrá</th></tr></thead><tbody>' +
        v.preview.map(function (r) { return '<tr><td class="num">' + K.num(r.group, 0) + '</td><td class="num">' + K.num(r.next, 1) + '</td></tr>'; }).join('') + '</tbody></table></div></details>');
      var val = start;
      K.bindPicker(stage, { min: 0, max: v.max, suffix: function () { return 'unidades'; } }, function (x) { val = x; });
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'harvest', { amount: val }); });
    },
    renderWait: function () { return K.wait('', 'Su decisión fue registrada. Esperando al resto del grupo…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var drop = o.stock_next < o.stock_start;
      return K.outcome({
        verdict: o.stock_next <= 0 ? 'El recurso se agotó' : (drop ? 'El lago quedó con menos unidades' : 'El lago se mantuvo o creció'),
        good: !drop,
        line: 'Pidió ' + o.request + ' y obtuvo ' + K.num(o.harvest, 1) + '. El grupo extrajo ' + K.num(o.group, 1) + ' de ' + K.num(o.stock_start, 1) + '; la próxima ronda habrá ' + K.num(o.stock_next, 1) + '.' + gauge(o.stock_next, v.capacity),
        cells: [['Su pago', K.money(o.my_payoff, v.unit)], ['Extracción del grupo', K.num(o.group, 1)]]
      });
    }
  };
})();
