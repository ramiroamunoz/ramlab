/* RAM LAB · Juego de demanda de Nash */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.nash_demand = {
    renderDecision: function (stage, v, submit) {
      var start = Math.round(v.pie / 2 / v.step) * v.step;
      stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">¿Cuánto pide de ' + v.pie + ' ' + RL.esc(v.unit) + '?</h2>' +
        '<p class="muted">Si entre los dos piden ' + v.pie + ' o menos, cada uno recibe lo que pidió. Si piden más, usted recibe ' + v.d_me + ' y su pareja ' + v.d_other + '.</p>' +
        K.picker({ min: 0, max: v.pie, step: v.step, value: start, label: 'Demanda' }) + '<button class="btn primary block big" data-send>Confirmar</button>');
      var val = start;
      K.bindPicker(stage, { min: 0, max: v.pie, step: v.step, suffix: function (x) { return 'para usted · deja ' + (v.pie - x); } }, function (x) { val = x; });
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'demand', { amount: val }); });
    },
    renderWait: function (v) { return K.wait(v.role_label, 'Su demanda fue registrada. Esperando a su pareja…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        badge: v.role_label, verdict: o.agreement ? 'Hubo acuerdo' : 'No hubo acuerdo', good: o.agreement,
        line: 'Usted pidió ' + o.me + ' y su pareja ' + o.other + ' (suma ' + (o.me + o.other) + ' de ' + v.pie + ').',
        cells: [['Usted recibe', K.money(o.my_payoff, v.unit, 0)], ['Su pareja recibe', K.money(o.other_payoff, v.unit, 0)]]
      });
    }
  };
})();
