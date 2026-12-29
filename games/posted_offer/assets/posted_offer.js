/* RAM LAB · Formación de precios (mercado de precios publicados) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.posted_offer = {
    renderDecision: function (stage, v, submit) {
      var start = v.last && v.last.mine ? v.last.mine.price : Math.round((v.costs[0] + v.values[0]) / 2);
      var prev = '';
      if (v.last && v.last.mine) {
        prev = '<p class="small muted">Ronda anterior: publicó ' + v.last.mine.price + ' y vendió ' + v.last.sold + ' unidad' + (v.last.sold === 1 ? '' : 'es') + '.' +
          (v.last.prices ? ' Precios de los demás: ' + v.last.prices.join(', ') + '.' : '') +
          (v.last.mean_price !== null ? ' Precio medio de venta: ' + K.num(v.last.mean_price) + '.' : '') + '</p>';
      }
      var costRows = v.costs.map(function (c, i) { return '<tr><td>' + (i + 1) + '.ª</td><td class="num">' + c + '</td><td class="num" data-m="' + i + '"></td></tr>'; }).join('');
      stage.innerHTML = K.card('<p>' + K.badge('Vendedor ' + v.me) + '</p><h2>Publique su precio</h2>' + prev +
        '<div class="table-wrap"><table><thead><tr><th>Unidad</th><th class="num">Costo</th><th class="num">Ganancia</th></tr></thead><tbody>' + costRows + '</tbody></table></div>' +
        '<p class="small muted">Valores de los compradores simulados: ' + v.values.join(', ') + '.</p>' +
        K.picker({ min: 0, max: v.pmax, value: start, label: 'Precio' }) +
        '<div class="field"><label>Unidades que ofrece a ese precio</label><input type="number" min="0" max="' + v.costs.length + '" value="' + v.costs.length + '" data-qty></div>' +
        '<button class="btn primary block big" data-send>Publicar</button>');
      var price = start, q = stage.querySelector('[data-qty]');
      function upd() {
        v.costs.forEach(function (c, i) { stage.querySelector('[data-m="' + i + '"]').textContent = price - c; });
      }
      K.bindPicker(stage, { min: 0, max: v.pmax, suffix: function () { return v.unit; } }, function (x) { price = x; upd(); });
      upd();
      stage.querySelector('[data-send]').addEventListener('click', function () {
        K.send(stage, submit, 'post', { price: price, qty: Math.max(0, Math.min(v.costs.length, parseInt(q.value, 10) || 0)) });
      });
    },
    renderWait: function () { return K.wait('', 'Su precio fue publicado. Esperando a los demás vendedores…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = 'Publicó ' + o.price + ' con ' + o.qty + ' unidad' + (o.qty === 1 ? '' : 'es') + ' y vendió ' + o.sold + '.';
      if (o.firms) { line += ' Mercado: ' + o.firms.map(function (f) { return RL.esc(f.letter) + (f.me ? ' (usted)' : '') + ' ' + f.price + ' → ' + f.sold; }).join(' · ') + '.'; }
      return K.outcome({ verdict: 'Ganó ' + K.money(o.my_payoff, v.unit), good: o.my_payoff > 0, line: line,
        cells: [['Su pago', K.money(o.my_payoff, v.unit)], ['Unidades vendidas en el mercado', o.units], ['Precio medio de venta', o.mean_price === null ? '—' : K.num(o.mean_price)]] });
    }
  };
})();
