/* RAM LAB · Efecto dotación */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function n(x) { return Number(x).toLocaleString('es-BO', { minimumFractionDigits: 0, maximumFractionDigits: 2 }); }
  var TXT = {
    seller: { badge: 'Vendedor', title: '¿A qué precios vendería su objeto?', intro: 'El objeto es suyo: ', o: 'Me lo quedo', m: function (p, u) { return 'Vendo por ' + p + ' ' + u; } },
    buyer: { badge: 'Comprador', title: '¿A qué precios compraría el objeto?', intro: 'El objeto se ofrece en venta: ', o: function (p, u) { return 'Compro por ' + p + ' ' + u; }, m: 'No compro' },
    chooser: { badge: 'Elector', title: '¿Prefiere el objeto o el dinero?', intro: 'Puede recibir el objeto o dinero: ', o: 'El objeto', m: function (p, u) { return 'Recibir ' + p + ' ' + u; } }
  };
  function lab(x, p, u) { return typeof x === 'function' ? x(p, u) : x; }

  window.RLGames.endowment = {
    renderDecision: function (stage, v, submit) {
      var t = TXT[v.role], u = RL.esc(v.unit);
      // El comprador ve primero la opción de comprar; los demás, la del dinero a la derecha.
      var rows = v.prices.map(function (p, i) {
        var a = { v: 'O', t: lab(t.o, n(p), u) }, b = { v: 'M', t: lab(t.m, n(p), u) };
        return '<div class="row between" style="padding:7px 0;border-bottom:1px solid var(--rl-line);flex-wrap:nowrap;gap:6px">' +
          '<span class="small muted" style="min-width:52px">' + n(p) + '</span>' +
          '<button type="button" class="btn ghost small" style="flex:1;white-space:normal;height:auto" data-i="' + i + '" data-v="' + a.v + '">' + a.t + '</button>' +
          '<button type="button" class="btn ghost small" style="flex:1;white-space:normal;height:auto" data-i="' + i + '" data-v="' + b.v + '">' + b.t + '</button></div>';
      }).join('');
      stage.innerHTML = K.card('<p>' + K.badge(t.badge) + '</p><h2>' + t.title + '</h2><p class="muted">' + t.intro + '<strong>' + RL.esc(v.object) + '</strong>.</p>' +
        '<button type="button" class="btn small ghost" data-fill style="margin:4px 0 6px">Completar desde un precio…</button>' +
        '<div class="field" data-fillbox hidden><label>Precio desde el cual ' + (v.role === 'buyer' ? 'ya no compra' : 'prefiere el dinero') + '</label><input type="number" step="any" min="0" data-from></div>' +
        rows + '<p class="small muted" data-left style="margin:12px 0"></p><button class="btn primary block big" data-send disabled>Confirmar</button>');
      var ch = [], send = stage.querySelector('[data-send]'), left = stage.querySelector('[data-left]');
      function paint() {
        stage.querySelectorAll('[data-i]').forEach(function (x) { var on = ch[+x.dataset.i] === x.dataset.v; x.classList.toggle('navy', on); x.classList.toggle('ghost', !on); });
        var miss = v.prices.length - ch.filter(function (x) { return x; }).length;
        send.disabled = miss > 0;
        left.textContent = miss ? 'Faltan ' + miss + ' fila(s).' : 'Todas las filas tienen una elección.';
      }
      stage.querySelectorAll('[data-i]').forEach(function (b) { b.addEventListener('click', function () { ch[+b.dataset.i] = b.dataset.v; paint(); }); });
      stage.querySelector('[data-fill]').addEventListener('click', function () { stage.querySelector('[data-fillbox]').hidden = false; });
      stage.querySelector('[data-from]').addEventListener('input', function (e) {
        var x = parseFloat(String(e.target.value).replace(',', '.'));
        if (isNaN(x)) { return; }
        v.prices.forEach(function (p, i) { ch[i] = p >= x ? 'M' : 'O'; });
        paint();
      });
      paint();
      send.addEventListener('click', function () { K.send(stage, submit, 'choices', { choices: ch }); });
    },
    renderWait: function () { return K.wait('', 'Sus respuestas fueron registradas.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var val = o.censored === 'high' ? 'más de ' + n(o.valuation) : (o.censored === 'low' ? 'menos de ' + n(v.prices[0]) : 'cerca de ' + n(o.valuation));
      var line = 'Su valoración del objeto: ' + val + ' ' + RL.esc(v.unit) + '.';
      if (o.bdm_price !== null && o.bdm_price !== undefined) {
        var deal = { seller: o.trade ? 'Vende el objeto y recibe ' : 'Se queda con el objeto; no recibe ', buyer: o.trade ? 'Compra el objeto y paga ' : 'No compra; no paga ', chooser: o.trade ? 'Recibe el dinero: ' : 'Recibe el objeto en lugar de ' }[v.role];
        line += ' Precio sorteado: ' + n(o.bdm_price) + '. ' + deal + n(o.bdm_price) + ' ' + RL.esc(v.unit) + '.';
      }
      return K.outcome({ verdict: 'Gracias por responder', good: true, line: line, cells: [] });
    }
  };
})();
