/* RAM LAB · Doble subasta continua */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function unitsHtml(v) {
    var label = v.role === 'buyer' ? 'Valor' : 'Costo';
    return '<div class="table-wrap"><table class="small compact"><thead><tr><th>Unidad</th><th class="num">' + label + '</th><th class="num">Precio</th><th class="num">Ganancia</th></tr></thead><tbody>' +
      v.units.map(function (x, i) {
        var p = v.my_prices[i];
        var done = p !== undefined;
        var g = done ? (v.role === 'buyer' ? x - p : p - x) : null;
        var next = i === v.traded;
        return '<tr' + (next ? ' style="background:#FFF0F5;font-weight:700"' : '') + '><td>' + (i + 1) + (next ? ' · siguiente' : '') + '</td><td class="num">' + K.num(x, 0) +
          '</td><td class="num">' + (done ? K.num(p, 0) : '—') + '</td><td class="num">' + (done ? K.num(g, 0) : '—') + '</td></tr>';
      }).join('') + '</tbody></table></div>';
  }

  function quote(q, empty) {
    if (!q) { return '<span class="muted">' + empty + '</span>'; }
    return K.num(q.price, 0) + (q.mine ? ' <small>(suya)</small>' : '');
  }

  function boardHtml(v) {
    return '<div class="grid g2" style="gap:10px;margin:12px 0">' +
      '<div class="card flat" style="padding:12px;text-align:center"><div class="small muted">Mejor oferta de compra</div><div class="bigvalue" style="font-size:2rem" data-bid>' + quote(v.bid, 'ninguna') + '</div></div>' +
      '<div class="card flat" style="padding:12px;text-align:center"><div class="small muted">Mejor oferta de venta</div><div class="bigvalue" style="font-size:2rem" data-ask>' + quote(v.ask, 'ninguna') + '</div></div></div>';
  }

  function tapeHtml(v) {
    return '<div class="small muted" style="margin-top:12px">Operaciones del período: <strong data-ntr>' + v.n_trades + '</strong></div>' +
      '<div data-tape class="row" style="gap:6px;flex-wrap:wrap;margin-top:6px">' +
      (v.tape.length ? v.tape.map(function (p) { return '<span class="tag">' + K.num(p, 0) + '</span>'; }).join('') : '<span class="small muted">Todavía no hay operaciones.</span>') + '</div>';
  }

  function header(v) {
    return K.badge(v.role_label) + '<div class="small muted" style="margin-top:8px">' + v.buyers + ' compradores · ' + v.sellers + ' vendedores</div>';
  }

  window.RLGames.double_auction = {
    renderDecision: function (stage, v, submit) {
      var buyer = v.role === 'buyer';
      stage.innerHTML = K.card('<div data-cda>' + header(v) + boardHtml(v) +
        '<div class="row" style="gap:8px;flex-wrap:nowrap;align-items:stretch">' +
        '<input type="number" inputmode="numeric" min="1" max="' + v.cap + '" step="1" data-price placeholder="Precio" style="flex:1;min-width:0;font-size:1.2rem">' +
        '<button class="btn ' + (buyer ? 'navy' : 'primary') + '" data-quote>' + (buyer ? 'Ofrecer comprar' : 'Ofrecer vender') + '</button></div>' +
        '<button class="btn ghost block big" data-accept style="margin-top:10px"></button>' +
        '<p class="small muted" data-help style="margin:8px 0 0"></p>' +
        '<div data-units style="margin-top:12px">' + unitsHtml(v) + '</div>' +
        '<div data-tapebox>' + tapeHtml(v) + '</div></div>');
      var input = stage.querySelector('[data-price]');
      stage.querySelector('[data-quote]').addEventListener('click', function () {
        var x = parseInt(input.value, 10);
        if (!x) { input.focus(); return; }
        submit(stage._v.pending[0], { op: buyer ? 'bid' : 'ask', price: x }).then(function (ok) { if (ok) { input.value = ''; } });
      });
      stage.querySelector('[data-accept]').addEventListener('click', function () {
        submit(stage._v.pending[0], { op: 'accept' });
      });
      input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { stage.querySelector('[data-quote]').click(); } });
      this.updateDecision(stage, v, submit, 'decide');
    },
    updateDecision: function (stage, v, submit, phase) {
      if (phase !== 'decide' || !stage.querySelector('[data-cda]')) { return false; }
      stage._v = v;
      var buyer = v.role === 'buyer';
      stage.querySelector('[data-bid]').innerHTML = quote(v.bid, 'ninguna');
      stage.querySelector('[data-ask]').innerHTML = quote(v.ask, 'ninguna');
      stage.querySelector('[data-units]').innerHTML = unitsHtml(v);
      stage.querySelector('[data-tapebox]').innerHTML = tapeHtml(v);
      var next = v.units[v.traded];
      var other = buyer ? v.ask : v.bid;
      var acc = stage.querySelector('[data-accept]');
      var ok = other && !other.mine && (!v.no_loss || (buyer ? other.price <= next : other.price >= next));
      acc.disabled = !ok;
      acc.textContent = other ? (buyer ? 'Comprar a ' : 'Vender a ') + K.num(other.price, 0) : (buyer ? 'No hay ofertas de venta' : 'No hay ofertas de compra');
      var own = buyer ? v.bid : v.ask;
      stage.querySelector('[data-help]').textContent = (buyer ? 'Su siguiente unidad vale ' : 'Su siguiente unidad cuesta ') + K.num(next, 0) + ' ' + v.unit + '. ' +
        (own ? (buyer ? 'Una nueva oferta de compra debe superar ' : 'Una nueva oferta de venta debe ser menor que ') + K.num(own.price, 0) + '.' : '');
      return true;
    },
    renderWait: function (v) {
      return K.card(header(v) + '<p class="muted" style="margin:12px 0 0">Ya intercambió todas sus unidades. El mercado sigue abierto para los demás.</p>' +
        boardHtml(v) + unitsHtml(v) + tapeHtml(v));
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        badge: v.role_label,
        verdict: 'Período cerrado',
        good: o.profit > 0,
        line: 'Operaciones en el mercado: ' + o.n_trades + (o.mean_price !== null ? ' · Precio medio: ' + K.num(o.mean_price, 1) : '') +
          ' · Equilibrio competitivo: ' + o.eq_q + ' unidades a un precio entre ' + K.num(o.eq_lo, 0) + ' y ' + K.num(o.eq_hi, 0) + '.',
        cells: [['Su ganancia', K.money(o.profit, v.unit, 0)], ['Eficiencia del mercado', o.efficiency === null ? '—' : K.num(o.efficiency, 0) + ' %']],
        after: unitsHtml(v)
      });
    }
  };
})();
