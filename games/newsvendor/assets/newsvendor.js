/* RAM LAB · Problema del canillita */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function hist(v) {
    if (!v.history || !v.history.length) { return ''; }
    return '<div class="table-wrap" style="margin-top:12px"><table class="small compact"><thead><tr><th>Ronda</th><th>Costo</th><th class="num">Pidió</th><th class="num">Demanda</th><th class="num">Beneficio</th></tr></thead><tbody>' +
      v.history.map(function (h) { return '<tr><td>' + h.round + '</td><td>' + (h.margin === 'high' ? 'bajo' : 'alto') + '</td><td class="num">' + h.qty + '</td><td class="num">' + h.demand + '</td><td class="num">' + K.num(h.profit, 0) + '</td></tr>'; }).join('') +
      '</tbody></table></div>';
  }

  window.RLGames.newsvendor = {
    renderDecision: function (stage, v, submit) {
      var u = RL.esc(v.unit);
      stage.innerHTML = K.card('<p>' + K.badge('Ronda ' + v.round + ' · costo por unidad: ' + v.cost + ' ' + v.unit) + '</p>' +
        '<h2>¿Cuántas unidades pide?</h2><p class="muted">Precio de venta: ' + v.price + ' ' + u + '. Costo: ' + v.cost + ' ' + u + '. Demanda: un número al azar entre 1 y ' + v.max + '.</p>' +
        '<label class="field"><span>Unidades (0 a ' + v.max + ')</span><input type="number" min="0" max="' + v.max + '" step="1" inputmode="numeric" data-qty style="max-width:160px"></label>' +
        '<p class="small muted" data-prev></p><p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Hacer el pedido</button>' + hist(v));
      var inp = stage.querySelector('[data-qty]'), prev = stage.querySelector('[data-prev]');
      inp.addEventListener('input', function () {
        var q = +inp.value;
        prev.textContent = inp.value === '' ? '' : 'Si la demanda supera ' + q + ', gana ' + K.num((v.price - v.cost) * q, 0) + ' ' + v.unit + '. Si la demanda fuera de 1 sola unidad, su resultado sería ' + K.num(v.price * Math.min(1, q) - v.cost * q, 0) + '.';
      });
      stage.querySelector('[data-send]').addEventListener('click', function () {
        var q = inp.value;
        if (q === '' || +q < 0 || +q > v.max || +q % 1) { stage.querySelector('[data-err]').textContent = 'Indique un número entero entre 0 y ' + v.max + '.'; return; }
        K.send(stage, submit, 'order', { qty: +q });
      });
    },
    renderWait: function () { return K.wait('', 'Pedido registrado.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = 'Pidió ' + o.qty + ' y la demanda fue ' + o.demand + '. Vendió ' + o.sales + (o.left ? '; le sobraron ' + o.left + '.' : (o.missed ? '; le faltaron ' + o.missed + '.' : '.'));
      return K.outcome({ verdict: 'Beneficio: ' + K.money(o.my_payoff, v.unit, 0), good: o.my_payoff >= 0, line: line, cells: [['Beneficio de la ronda', K.money(o.my_payoff, v.unit, 0)]] });
    }
  };
})();
