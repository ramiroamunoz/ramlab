/* RAM LAB · Dilema del Voluntario */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.volunteer = {
    renderDecision: function (stage, v, submit) {
      stage.innerHTML = K.card('<h2>¿Se ofrece como voluntario?</h2>' +
        '<p class="muted">Su grupo tiene ' + v.n + ' integrantes. Si al menos uno se ofrece, todos reciben ' + K.money(v.U, v.unit, 0) +
        '; cada voluntario paga ' + K.num(v.K, 0) + '. Si nadie se ofrece, todos reciben 0.</p>' +
        '<div class="choice" style="margin-top:16px"><button class="btn big ghost" data-y="0">No me ofrezco</button><button class="btn big primary" data-y="1">Me ofrezco</button></div>');
      stage.querySelectorAll('[data-y]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'volunteer', { yes: b.dataset.y === '1' }); });
      });
    },
    renderWait: function (v) { return K.wait('', (v.mine ? 'Se ofreció' : 'No se ofreció') + '. Esperando a los demás integrantes…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: o.provided ? (o.volunteers === 1 ? 'Hubo 1 voluntario' : 'Hubo ' + o.volunteers + ' voluntarios') : 'Nadie se ofreció',
        good: o.provided,
        line: 'Usted ' + (o.mine ? 'se ofreció.' : 'no se ofreció.'),
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 0)]]
      });
    }
  };
})();
