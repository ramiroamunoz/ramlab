/* RAM LAB · Negociación salarial con chat y ofertas formales */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var typed = '', end = 0, sig = '';
  var NAME = { employer: 'la empleadora', candidate: 'el candidato' };

  function signature(v) { return JSON.stringify([v.offers, v.left_offers, v.pending && v.pending.length]); }
  function clock(stage) {
    var c = stage.querySelector('[data-clock]');
    if (!c) { return; }
    var s = Math.max(0, Math.round((end - Date.now()) / 1000));
    c.textContent = Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2);
  }

  window.RLGames.salary = {
    renderDecision: function (stage, v, submit) {
      sig = signature(v); end = Date.now() + v.left * 1000;
      var me = v.role === 'candidate' ? 'Usted es el candidato' : 'Usted representa a la empleadora';
      var lim = v.role === 'candidate' ? 'Su sueldo mínimo aceptable: ' : 'Lo máximo que puede pagar: ';
      var type = v.pending && v.pending[0];
      var last = v.offers.length ? v.offers[v.offers.length - 1] : null;
      var canAccept = last && !last.mine;
      var mustWait = !v.offers.length && v.first && v.first !== v.role;
      var hist = v.offers.length ? '<ol class="small" style="margin:6px 0 0;padding-left:20px">' + v.offers.map(function (o) { return '<li>' + (o.mine ? 'Usted' : 'La otra parte') + ' ofreció <strong>' + K.num(o.amount, 0) + '</strong></li>'; }).join('') + '</ol>' : '<p class="small muted" style="margin:6px 0 0">Todavía no hay ofertas formales.</p>';
      var firstNote = !v.offers.length && v.first ? '<p class="small">' + (v.first === v.role ? '<strong>Usted debe hacer la primera oferta formal.</strong>' : 'La primera oferta formal debe hacerla ' + NAME[v.first] + '. Mientras tanto, puede conversar.') + '</p>' : '';
      stage.innerHTML = K.card('<div class="row between"><span>' + K.badge(me) + '</span><strong data-clock></strong></div>' +
        '<p style="margin-top:10px">' + lim + '<strong>' + K.num(v.limit, 0) + '</strong> <span class="small muted">(privado)</span></p>' + firstNote +
        '<h3 style="margin:12px 0 0">Ofertas formales</h3>' + hist +
        (canAccept ? '<button class="btn navy block big" data-accept style="margin-top:12px">Aceptar ' + K.num(last.amount, 0) + '</button>' : '') +
        (v.left_offers > 0 && !mustWait ? '<label class="field" style="margin-top:12px"><span>Su oferta formal de sueldo (quedan ' + v.left_offers + ')</span><input type="number" min="0" max="100000" step="50" inputmode="numeric" data-offer style="max-width:180px"></label>' +
          '<button class="btn primary block" data-send>Enviar oferta</button>' : (v.left_offers <= 0 ? '<p class="small muted">Se agotaron las ofertas formales: solo puede aceptar la última de la otra parte.</p>' : '')) +
        '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><p class="small muted">Use el chat de abajo para conversar.</p>');
      var inp = stage.querySelector('[data-offer]');
      if (inp) { inp.value = typed; inp.addEventListener('input', function () { typed = inp.value; }); }
      var send = stage.querySelector('[data-send]');
      if (send) {
        send.addEventListener('click', function () {
          var a = inp.value;
          if (a === '' || +a < 0 || +a > 100000 || +a % 1) { stage.querySelector('[data-err]').textContent = 'Indique un sueldo válido.'; return; }
          typed = ''; K.send(stage, submit, type, { kind: 'offer', amount: +a });
        });
      }
      var acc = stage.querySelector('[data-accept]');
      if (acc) { acc.addEventListener('click', function () { K.send(stage, submit, type, { kind: 'accept' }); }); }
      clock(stage);
    },
    // Solo se redibuja cuando cambian las ofertas; mientras tanto se actualiza el reloj y se conserva lo escrito.
    updateDecision: function (stage, v, submit, phase) {
      if (phase !== 'decide' || signature(v) !== sig) { return false; }
      end = Date.now() + v.left * 1000; clock(stage); return true;
    },
    renderWait: function () { return K.wait('', 'Esperando…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = o.agreed ? 'Acordaron un sueldo de ' + K.num(o.salary, 0) + '. Su límite era ' + K.num(o.limit, 0) + ' y el de la otra parte, ' + K.num(o.other_limit, 0) + '.'
        : 'No hubo acuerdo. Su límite era ' + K.num(o.limit, 0) + ' y el de la otra parte, ' + K.num(o.other_limit, 0) + '.';
      return K.outcome({ verdict: o.agreed ? 'Hubo acuerdo' : 'Sin acuerdo', good: o.agreed, line: line, cells: [['Su pago', K.money(o.my_payoff, 'puntos')]] });
    }
  };
})();
