/* RAM LAB · Dilema del Viajero */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.traveler = {
    renderDecision: function (stage, v, submit) {
      var start = Math.round((v.min + v.max) / 2);
      stage.innerHTML = K.card('<h2>¿Cuánto reclama?</h2>' +
        '<p class="muted">Entre ' + v.min + ' y ' + v.max + ' ' + RL.esc(v.unit) + '. Quien reclame menos recibe ' + v.reward + ' más; quien reclame más, ' + v.reward + ' menos.</p>' +
        K.picker({ min: v.min, max: v.max, value: start, label: 'Reclamo' }) +
        '<button class="btn primary block big" data-send>Confirmar reclamo</button>');
      var val = start;
      K.bindPicker(stage, { min: v.min, max: v.max, suffix: function () { return v.unit; } }, function (x) { val = x; });
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'claim', { amount: val }); });
    },
    renderWait: function () { return K.wait('', 'Su reclamo fue registrado. Esperando a la otra persona…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var verdict = o.me === o.other ? 'Reclamaron lo mismo' : (o.me < o.other ? 'Usted reclamó menos: recibe el premio' : 'Usted reclamó más: paga la multa');
      return K.outcome({
        verdict: verdict, good: o.me <= o.other,
        line: 'Usted reclamó ' + K.num(o.me, 0) + ' y la otra persona ' + K.num(o.other, 0) + '.',
        cells: [['Usted recibe', K.money(o.my_payoff, v.unit, 0)], ['La otra persona recibe', K.money(o.other_payoff, v.unit, 0)]]
      });
    }
  };
})();
