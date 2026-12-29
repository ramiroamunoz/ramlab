/* RAM LAB · Investigación de precios (Van Westendorp y BDM) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  var Q = [
    ['too_cheap', 'Tan barato que dudaría de su calidad'],
    ['cheap', 'Barato, una buena compra'],
    ['expensive', 'Empieza a ser caro, pero lo pensaría'],
    ['too_expensive', 'Demasiado caro para comprarlo']
  ];

  function product(v) {
    return '<div class="card flat" style="padding:12px;margin:10px 0"><strong>' + RL.esc(v.product) + '</strong><p class="small muted" style="margin:4px 0 0">' + RL.esc(v.description) + '</p></div>';
  }

  window.RLGames.price_research = {
    renderDecision: function (stage, v, submit) {
      if (v.method === 'sr' && v.pending.indexOf('hyp') >= 0) {
        var hv = Math.round((v.price_min + v.price_max) / 2);
        stage.innerHTML = K.card(K.badge('Pregunta hipotética') + '<h2 style="margin-top:12px">Si este producto estuviera a la venta, ¿cuánto es lo máximo que pagaría por él?</h2>' + product(v) +
          '<p class="muted small">Esta pregunta no tiene consecuencias: no se compra nada ni se usa su presupuesto.</p>' +
          K.picker({ min: v.price_min, max: v.price_max, step: 1, value: hv, label: 'Precio máximo' }) +
          '<button class="btn primary block big" data-send>Confirmar</button>');
        K.bindPicker(stage, { min: v.price_min, max: v.price_max, step: 1, suffix: function () { return v.unit; } }, function (x) { hv = x; });
        stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'hyp', { amount: hv }); });
        return;
      }
      if (v.method === 'bdm' || v.method === 'sr') {
        var val = Math.round((v.price_min + v.price_max) / 2);
        stage.innerHTML = K.card((v.method === 'sr' ? K.badge('Compra con el mecanismo BDM') : '') + '<h2' + (v.method === 'sr' ? ' style="margin-top:12px"' : '') + '>¿Cuánto es lo máximo que pagaría?</h2>' + product(v) +
          (v.method === 'sr' ? '<p class="muted small">Esta vez su respuesta cuenta: se sorteará un precio y, si no supera su máximo, comprará a ese precio con su presupuesto de ' + K.money(v.budget, v.unit, 0) + '.</p>' : '') +
          K.picker({ min: v.price_min, max: v.price_max, step: 1, value: val, label: 'Disposición a pagar' }) +
          '<p class="small muted" data-preview style="text-align:center"></p>' +
          '<button class="btn primary block big" data-send>Confirmar mi máximo</button>');
        var prev = stage.querySelector('[data-preview]');
        K.bindPicker(stage, { min: v.price_min, max: v.price_max, step: 1, suffix: function () { return v.unit; } }, function (x) {
          val = x;
          prev.textContent = 'Comprará si el precio sorteado es de ' + K.num(x, 0) + ' ' + v.unit + ' o menos, y pagará el precio sorteado.';
        });
        stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'wtp', { amount: val }); });
        return;
      }
      stage.innerHTML = K.card('<h2>¿Qué precio le parece…?</h2>' + product(v) +
        Q.map(function (q) {
          return '<div class="field" style="margin-top:10px"><label for="q_' + q[0] + '">' + q[1] + ' (' + RL.esc(v.unit) + ')</label>' +
            '<input type="number" id="q_' + q[0] + '" data-q="' + q[0] + '" min="' + v.price_min + '" max="' + v.price_max + '" step="1" inputmode="numeric"></div>';
        }).join('') +
        '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p>' +
        '<button class="btn primary block big" data-send>Enviar respuestas</button>');
      var err = stage.querySelector('[data-err]');
      stage.querySelector('[data-send]').addEventListener('click', function () {
        var out = {}, prev = -Infinity, okOrder = true, missing = false;
        Q.forEach(function (q) {
          var x = parseInt(stage.querySelector('[data-q="' + q[0] + '"]').value, 10);
          if (isNaN(x)) { missing = true; }
          if (x < prev) { okOrder = false; }
          prev = x;
          out[q[0]] = x;
        });
        if (missing) { err.textContent = 'Responda las cuatro preguntas.'; return; }
        if (!okOrder) { err.textContent = 'Revise el orden: demasiado barato ≤ barato ≤ caro ≤ demasiado caro.'; return; }
        if (out.too_cheap >= out.too_expensive) { err.textContent = 'Puede repetir un precio entre preguntas vecinas, pero «demasiado barato» tiene que ser menor que «demasiado caro».'; return; }
        err.textContent = '';
        K.send(stage, submit, 'prices', out);
      });
    },
    renderWait: function () { return K.wait('', 'Respuesta registrada.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      if (v.method === 'bdm' || v.method === 'sr') {
        return K.outcome({
          verdict: o.bought ? 'Compró el producto' : 'No compró',
          good: o.bought,
          line: (v.method === 'sr' ? 'En la pregunta hipotética dijo ' + K.num(o.hyp, 0) + '; con el BDM declaró ' + K.num(o.wtp, 0) + '. ' : 'Su máximo: ' + K.num(o.wtp, 0) + ' · ') + 'Precio sorteado: ' + K.num(o.price, 0) + '. ' + (o.bought ? 'Pagó el precio sorteado.' : 'El precio sorteado superó su máximo.'),
          cells: [['Presupuesto restante', K.money(v.budget - (o.bought ? o.price : 0), v.unit, 0)]]
        });
      }
      var a = o.answers;
      return K.outcome({
        verdict: 'Gracias por responder',
        good: true,
        line: 'Demasiado barato: ' + K.num(a.too_cheap, 0) + ' · Barato: ' + K.num(a.cheap, 0) + ' · Caro: ' + K.num(a.expensive, 0) + ' · Demasiado caro: ' + K.num(a.too_expensive, 0) + ' ' + RL.esc(v.unit) + '.',
        cells: []
      });
    }
  };
})();
