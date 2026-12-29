/* RAM LAB · Competencia de precios (Bertrand) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.bertrand = {
    renderDecision: function (stage, v, submit) {
      var val = v.last_market !== undefined && v.last_market !== null ? v.last_market : Math.round((v.p_min + v.p_max) / 2);
      stage.innerHTML = K.card('<h2>¿Qué precio fija?</h2>' +
        '<p class="muted">Compite con ' + (v.n - 1) + ' empresa' + (v.n > 2 ? 's' : '') + '. Vende quien tenga el precio más bajo; costo unitario: ' + K.num(v.cost, 0) + '.' +
        (v.last_market !== undefined && v.last_market !== null ? ' Precio ganador de la ronda anterior: <strong>' + K.num(v.last_market, 0) + '</strong>.' : '') + '</p>' +
        K.picker({ min: v.p_min, max: v.p_max, step: 1, value: val, label: 'Precio' }) +
        '<p class="small" data-preview style="text-align:center"></p>' +
        '<button class="btn primary block big" data-send>Fijar precio</button>');
      var prev = stage.querySelector('[data-preview]');
      K.bindPicker(stage, { min: v.p_min, max: v.p_max, step: 1, suffix: function () { return v.unit; } }, function (x) {
        val = x;
        prev.textContent = 'Si es el precio más bajo, gana ' + K.num((x - v.cost) * v.demand, 0) + ' ' + v.unit + ' (o una parte si empata).';
      });
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'price', { price: val }); });
    },
    renderWait: function (v) { return K.wait('', 'Fijó ' + K.num(v.mine, 0) + '. Esperando los precios de las demás empresas…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: o.won ? (o.ties > 1 ? 'Empató con el precio más bajo' : 'Tuvo el precio más bajo') : 'Otra empresa fue más barata',
        good: o.won,
        line: 'Su precio: ' + K.num(o.mine, 0) + ' · Precio ganador: ' + K.num(o.market_price, 0) + (o.all ? ' · Precios del mercado: ' + o.all.map(function (x) { return K.num(x, 0); }).join(' · ') : ''),
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 2)]]
      });
    }
  };
})();
