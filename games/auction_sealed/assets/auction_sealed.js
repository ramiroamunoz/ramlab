/* RAM LAB · Subasta en sobre cerrado (primer y segundo precio) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.auction_sealed = {
    renderDecision: function (stage, v, submit) {
      var val = Math.round(v.value * (v.format === 'second' ? 1 : 0.8));
      stage.innerHTML = K.card(
        '<div class="row between" style="align-items:flex-end"><div><div class="small muted">Su valor privado</div>' +
        '<div class="bigvalue" style="font-size:2.6rem">' + K.num(v.value, 0) + ' <small>' + RL.esc(v.unit) + '</small></div></div>' +
        '<div class="small muted" style="text-align:right">' + v.n + ' postores<br>' + (v.format === 'second' ? 'Paga la 2.ª oferta' : 'Paga su oferta') + '</div></div>' +
        '<h2 style="margin-top:14px">¿Cuánto ofrece?</h2>' +
        K.picker({ min: 0, max: v.value_max, step: 1, value: val, label: 'Oferta' }) +
        '<p class="small" data-preview style="text-align:center"></p>' +
        '<button class="btn primary block big" data-send>Entregar oferta secreta</button>');
      var prev = stage.querySelector('[data-preview]');
      K.bindPicker(stage, { min: 0, max: v.value_max, step: 1, suffix: function () { return v.unit; } }, function (x) {
        val = x;
        prev.textContent = v.format === 'second'
          ? (x > v.value ? 'Su oferta supera su valor: si gana y la segunda oferta también lo supera, perderá.' : 'Si gana, pagará la segunda oferta más alta, que nunca supera la suya.')
          : 'Si gana, su ganancia será ' + K.num(v.value - x, 0) + ' ' + v.unit + '.';
      });
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'bid', { amount: val }); });
    },
    renderWait: function (v) { return K.wait('', 'Ofreció ' + K.num(v.mine, 0) + ' ' + v.unit + '. Esperando las ofertas de los demás postores…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var after = o.all_bids ? '<p class="small muted" style="margin-top:12px">Ofertas del grupo, de mayor a menor: ' + o.all_bids.map(function (b) { return K.num(b, 0); }).join(' · ') + '</p>' : '';
      return K.outcome({
        verdict: o.won ? 'Ganó la subasta' : 'No ganó',
        good: o.won && o.my_payoff >= (v.endowment || 0),
        line: 'Su valor: ' + K.num(o.value, 0) + ' · Su oferta: ' + K.num(o.bid, 0) + ' · Precio pagado por el ganador: ' + K.num(o.price, 0),
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 0)]],
        after: after
      });
    }
  };
})();
