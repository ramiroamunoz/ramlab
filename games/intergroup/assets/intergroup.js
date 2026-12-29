/* RAM LAB · Cooperación intergrupal (dilema del prisionero entre equipos) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.intergroup = {
    renderDecision: function (stage, v, submit) {
      var u = RL.esc(v.unit), kk = K.num(v.k, v.k % 1 ? 2 : 0);
      var rule = v.single
        ? 'Si no aporta, conserva ' + v.E + ' ' + u + '. Cada aporte de su equipo suma ' + kk + ' ' + u + ' a cada integrante.'
        : 'Si no aporta, conserva ' + v.E + ' ' + u + '. Cada aporte de su equipo suma ' + kk + ' a cada integrante; cada aporte del equipo rival le resta ' + kk + '.';
      stage.innerHTML = K.card('<p>' + K.badge(v.single ? 'Su equipo' : 'Equipo ' + v.team) + '</p><h2>¿Aporta en esta ronda?</h2><p class="muted">' + rule + '</p>' +
        '<div class="choice"><button class="btn big navy" data-t="1">Aportar</button><button class="btn big primary" data-t="0">No aportar</button></div>');
      stage.querySelectorAll('[data-t]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'choose', { contribute: b.dataset.t === '1' }); });
      });
    },
    renderWait: function () { return K.wait('', 'Su decisión fue registrada. Esperando al resto…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = 'Usted ' + (o.me ? 'aportó' : 'no aportó') + '. En su equipo aportaron ' + o.mine + ' de ' + v.n + (o.rival === null ? '.' : '; en el equipo rival, ' + o.rival + ' de ' + v.n + '.');
      return K.outcome({ verdict: 'Ganó ' + K.money(o.my_payoff, v.unit), good: o.rival === null ? o.mine * 2 > v.n : o.mine >= o.rival, line: line, cells: [['Su pago', K.money(o.my_payoff, v.unit)]] });
    }
  };
})();
