/* RAM LAB · Oligopolio: Cournot, Stackelberg y productos diferenciados */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function isPrice(v) { return v.mode === 'differentiated'; }

  // Ganancia estimada propia para una decisión y un supuesto sobre las demás.
  function profit(v, mine, othersAvg) {
    if (isPrice(v)) {
      var q = Math.max(0, v.alpha - v.beta * mine + v.gamma * othersAvg);
      return (mine - v.cost) * q;
    }
    var P = Math.max(0, v.a - v.b * (mine + othersAvg * (v.n - 1)));
    return (P - v.cost) * mine;
  }

  window.RLGames.oligopoly = {
    renderDecision: function (stage, v, submit) {
      var price = isPrice(v), max = price ? v.pmax : v.qmax;
      var guess, ctx = '';
      if (v.leader_q !== undefined) {
        ctx = 'La empresa líder produjo <strong>' + K.num(v.leader_q) + '</strong> unidades. ';
        guess = null;
      } else if (v.last) {
        ctx = 'En la ronda anterior usted eligió ' + K.num(v.last.mine) + (price ? '; el precio promedio del mercado fue ' + K.num(v.last.total) : '; el mercado produjo ' + K.num(v.last.total) + ' unidades en total') + '. ';
      }
      var start = Math.round(max / (price ? 2 : (v.n + 1)));
      if (v.last) { start = Math.round(v.last.mine); }
      var help = price
        ? 'Ganancia estimada si las demás cobran en promedio'
        : (v.leader_q !== undefined ? 'Ganancia estimada si cada otra seguidora produce' : 'Ganancia estimada si cada competidora produce');
      stage.innerHTML = K.card('<p>' + K.badge(v.role_label) + '</p>' +
        '<h2>' + (price ? '¿Qué precio fija para su producto?' : '¿Cuántas unidades produce?') + '</h2>' +
        '<p class="muted">' + ctx + 'Costo por unidad: ' + K.money(v.cost, v.unit) + '.</p>' +
        K.picker({ min: 0, max: max, value: start, label: price ? 'Precio' : 'Cantidad' }) +
        '<div class="field"><label>' + help + '</label><input type="number" min="0" max="' + max + '" value="' + start + '" data-guess></div>' +
        '<p class="small" data-estimate></p>' +
        '<button class="btn primary block big" data-send>Confirmar</button>');
      var val = start, est = stage.querySelector('[data-estimate]'), g = stage.querySelector('[data-guess]');
      function upd() {
        var o = parseFloat(g.value) || 0, pi;
        if (v.leader_q !== undefined) {
          var Q = v.leader_q + val + o * Math.max(0, v.n - 2), P = Math.max(0, v.a - v.b * Q);
          pi = (P - v.cost) * val;
        } else { pi = profit(v, val, o); }
        est.textContent = 'Con ese supuesto, su ganancia sería ' + K.num(Math.round(pi * 100) / 100) + ' ' + v.unit + '.';
      }
      K.bindPicker(stage, { min: 0, max: max, suffix: function () { return price ? 'de precio' : 'unidades'; } }, function (x) { val = x; upd(); });
      g.addEventListener('input', upd);
      upd();
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, price ? 'price' : 'quantity', { value: val }); });
    },
    renderWait: function (v) {
      if (v && v.stage === 'leader') { return K.wait('', 'Esperando la decisión de la empresa líder…'); }
      return K.wait('', 'Su decisión fue registrada. Esperando al resto del mercado…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var price = isPrice(v);
      var cells = price
        ? [['Su precio', K.num(o.mine)], ['Unidades vendidas', K.num(o.sales)], ['Precio promedio del mercado', K.num(o.total)]]
        : [['Su producción', K.num(o.mine)], ['Producción total', K.num(o.total)], ['Precio de mercado', K.num(o.price)]];
      var line = o.others ? 'Decisiones del mercado: ' + o.others.map(function (x) { return 'Empresa ' + RL.esc(x.letter) + (x.me ? ' (usted)' : '') + ': ' + K.num(x.value); }).join(' · ') : '';
      return K.outcome({ verdict: 'Ganó ' + K.money(o.my_payoff, v.unit), good: o.my_payoff > 0, line: line, cells: cells });
    }
  };
})();
