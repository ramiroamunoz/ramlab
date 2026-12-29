/* RAM LAB · Viñetas de comportamiento del consumidor */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var BTN = 'display:block;text-align:left;white-space:normal;height:auto;padding:12px;font-weight:400;width:100%';

  function choice(key, opts) {
    return '<div class="grid g2" style="gap:8px;margin-top:8px">' + opts.map(function (o) {
      return '<button type="button" class="btn ghost" style="' + BTN + '" data-k="' + key + '" data-val="' + o[0] + '">' + o[1] + '</button>';
    }).join('') + '</div>';
  }
  function scale(key, q, l, r) {
    var b = '';
    for (var i = 1; i <= 7; i++) { b += '<button type="button" class="btn ghost small" style="padding:0;min-width:0" data-k="' + key + '" data-val="' + i + '">' + i + '</button>'; }
    return '<p class="small" style="margin:12px 0 0">' + q + '</p><div style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:3px;margin-top:6px">' + b + '</div><div class="row between small muted"><span>' + l + '</span><span>' + r + '</span></div>';
  }
  function money(key, label, cur) {
    return '<label class="field" style="margin-top:10px"><span>' + label + '</span><div class="row" style="gap:6px;align-items:center"><span>' + cur + '</span>' +
      '<input type="number" min="0" max="100000" step="0.5" inputmode="decimal" data-num="' + key + '" style="max-width:160px"></div></label>';
  }

  var VAJ_A = '8 platos llanos, 8 platos hondos y 8 platos de postre: 24 piezas, todas en perfecto estado.';
  var VAJ_B = '8 platos llanos, 8 platos hondos, 8 platos de postre, 8 tazas y 8 platillos: 40 piezas. Todos los platos están en perfecto estado, pero 2 tazas y 7 platillos están rotos.';

  var BODY = {
    beer: function (v, c) {
      var place = v.condition === 'hotel' ? 'el único lugar cercano que vende bebidas: el bar de un hotel de lujo' : 'el único lugar cercano que vende bebidas: un almacén de barrio pequeño y algo descuidado';
      return '<h2>En la playa</h2><p>Es un día de mucho calor y está descansando en la playa. Lleva un rato pensando en lo bien que le caería una bebida bien fría de su marca preferida. Un amigo se levanta para hacer una llamada y se ofrece a traerle una de ' + place + '. Le advierte que puede costar caro y le pregunta cuánto está dispuesto a pagar: si el precio es igual o menor al que usted diga, la comprará; si es mayor, volverá sin ella. Confía en su amigo y no puede negociar con el vendedor.</p>' +
        money('wtp', '¿Cuál es el precio máximo que pagaría por la bebida?', c);
    },
    discount_frame: function (v, c) {
      var pl = v.condition === 'pct_low';
      return '<h2>Dos ofertas</h2><p><strong>Oferta 1.</strong> Un cuaderno universitario que cuesta ' + c + ' 40 tiene ' + (pl ? 'un <strong>25 % de descuento</strong>' : 'un descuento de <strong>' + c + ' 10</strong>') + '.</p>' +
        scale('attract_low', '¿Qué tan atractiva le parece esta oferta?', 'Nada atractiva', 'Muy atractiva') +
        '<p style="margin-top:20px"><strong>Oferta 2.</strong> Una laptop que cuesta ' + c + ' 6.000 tiene ' + (pl ? 'un descuento de <strong>' + c + ' 600</strong>' : 'un <strong>10 % de descuento</strong>') + '.</p>' +
        scale('attract_high', '¿Qué tan atractiva le parece esta oferta?', 'Nada atractiva', 'Muy atractiva');
    },
    psych_pricing: function (v, c) {
      var price = v.condition.slice(1);
      return '<h2>Un producto</h2><p>En una tienda de electrónica ve unos audífonos inalámbricos de una marca que no conoce, con estuche de carga y micrófono. El precio es:</p>' +
        '<p style="text-align:center;font-size:2rem;margin:8px 0"><strong>' + c + ' ' + price + '</strong></p>' +
        scale('expensive', '¿Qué tan caros le parecen?', 'Muy baratos', 'Muy caros') + scale('buy', '¿Qué tan probable es que los compre si los necesitara?', 'Nada probable', 'Muy probable');
    },
    bundle: function (v, c) {
      var intro = '<h2>Vajillas en liquidación</h2><p>Una tienda liquida vajillas de porcelana. Usted está buscando una vajilla y no tiene otra referencia de precio.</p>';
      if (v.condition === 'sep_a') { return intro + '<p><strong>Vajilla:</strong> ' + VAJ_A + '</p>' + money('wtp_a', '¿Cuánto pagaría como máximo por esta vajilla?', c); }
      if (v.condition === 'sep_b') { return intro + '<p><strong>Vajilla:</strong> ' + VAJ_B + '</p>' + money('wtp_b', '¿Cuánto pagaría como máximo por esta vajilla?', c); }
      return intro + '<p><strong>Vajilla A:</strong> ' + VAJ_A + '</p>' + money('wtp_a', '¿Cuánto pagaría como máximo por la vajilla A?', c) +
        '<p style="margin-top:16px"><strong>Vajilla B:</strong> ' + VAJ_B + '</p>' + money('wtp_b', '¿Cuánto pagaría como máximo por la vajilla B?', c);
    },
    portfolio: function (v) {
      return '<h2>Su ahorro para la jubilación</h2><p>Su empleador le ofrece un plan de ahorro para la jubilación con dos fondos. El fondo de acciones tiene mayor rendimiento esperado y mayor riesgo; el de bonos, menor rendimiento y menor riesgo.</p>' +
        '<p><strong>Fondo 1:</strong> ' + RL.esc(v.funds[0]) + '<br><strong>Fondo 2:</strong> ' + RL.esc(v.funds[1]) + '</p>' +
        '<p class="small">¿Qué porcentaje de sus aportes destina al fondo 1? El resto va al fondo 2.</p>' +
        '<input type="range" min="0" max="100" step="5" value="50" data-range="alloc_a" style="width:100%">' +
        '<p style="text-align:center" data-show>Fondo 1: — · Fondo 2: —</p><p class="small muted" style="text-align:center">Toque o deslice el control para indicar su reparto. Si prefiere 50 % y 50 %, toque el control sin moverlo.</p>';
    },
    mental_accounting: function (v, c) {
      var p = v.condition.split('_'), bill = p[0] === 'bill', low = p[1] === 'low';
      var q1 = bill ? 'Decidió ir a un concierto cuya entrada cuesta ' + c + ' 70. Al llegar a la boletería descubre que perdió un billete de ' + c + ' 70. ¿Pagaría ' + c + ' 70 por la entrada?'
        : 'Decidió ir a un concierto y compró la entrada por ' + c + ' 70. Al llegar a la puerta descubre que perdió la entrada. No hay registro de su compra. ¿Pagaría otros ' + c + ' 70 por una entrada nueva?';
      var calc = low ? 100 : 850, jacket = low ? 850 : 100;
      var q2 = 'Va a comprar una chaqueta de ' + c + ' ' + jacket + ' y una calculadora de ' + c + ' ' + calc + '. El vendedor le cuenta que la misma calculadora cuesta ' + c + ' ' + (calc - 35) + ' en otra sucursal, a 20 minutos en auto. ¿Iría a la otra sucursal a comprar la calculadora?';
      return '<h2>Situación 1</h2><p>' + q1 + '</p>' + choice('buy_ticket', [['yes', 'Sí, la pagaría'], ['no', 'No la pagaría']]) +
        '<h2 style="margin-top:22px">Situación 2</h2><p>' + q2 + '</p>' + choice('travel', [['yes', 'Sí, iría'], ['no', 'No, la compro aquí']]);
    }
  };
  var NEED = { beer: ['wtp'], discount_frame: ['attract_low', 'attract_high'], psych_pricing: ['expensive', 'buy'], portfolio: ['alloc_a'], mental_accounting: ['buy_ticket', 'travel'] };

  window.RLGames.consumer = {
    renderDecision: function (stage, v, submit) {
      stage.innerHTML = K.card(BODY[v.scenario](v, RL.esc(v.currency)) + '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Enviar respuestas</button>');
      var ans = {};
      stage.querySelectorAll('[data-k]').forEach(function (b) {
        b.addEventListener('click', function () {
          ans[b.dataset.k] = b.dataset.val;
          stage.querySelectorAll('[data-k="' + b.dataset.k + '"]').forEach(function (x) { x.classList.toggle('navy', x === b); x.classList.toggle('ghost', x !== b); });
        });
      });
      var rg = stage.querySelector('[data-range]');
      if (rg) {
        var show = stage.querySelector('[data-show]');
        var upd = function () { ans.alloc_a = +rg.value; show.textContent = 'Fondo 1: ' + rg.value + ' % · Fondo 2: ' + (100 - rg.value) + ' %'; };
        rg.addEventListener('input', upd);
        rg.addEventListener('change', upd);
        // Tocar el control sin moverlo (por ejemplo, para quedarse en 50/50) también cuenta como elección.
        rg.addEventListener('pointerup', upd);
        rg.addEventListener('keyup', upd);
      }
      stage.querySelector('[data-send]').addEventListener('click', function () {
        stage.querySelectorAll('[data-num]').forEach(function (i) { ans[i.dataset.num] = i.value === '' ? '' : +i.value; });
        var need = NEED[v.scenario] || (v.condition === 'sep_a' ? ['wtp_a'] : v.condition === 'sep_b' ? ['wtp_b'] : ['wtp_a', 'wtp_b']);
        var miss = need.some(function (k) { return ans[k] === undefined || ans[k] === '' || (typeof ans[k] === 'number' && (isNaN(ans[k]) || ans[k] < 0)); });
        stage.querySelector('[data-err]').textContent = miss ? (v.scenario === 'portfolio' ? 'Toque o deslice el control para indicar su reparto.' : 'Responda todas las preguntas.') : '';
        if (!miss) {
          ['attract_low', 'attract_high', 'expensive', 'buy'].forEach(function (k) { if (ans[k]) { ans[k] = +ans[k]; } });
          K.send(stage, submit, 'answers', ans);
        }
      });
    },
    renderWait: function () { return K.wait('', 'Respuestas registradas.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({ verdict: 'Gracias por responder', good: true, line: 'El docente mostrará los resultados del grupo y explicará el experimento.', cells: [] });
    }
  };
})();
