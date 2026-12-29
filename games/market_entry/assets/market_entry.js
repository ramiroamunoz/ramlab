/* RAM LAB · Entrada al mercado */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.market_entry = {
    renderDecision: function (stage, v, submit) {
      stage.innerHTML = K.card('<div class="row between" style="align-items:flex-end"><div><div class="small muted">Capacidad del mercado</div>' +
        '<div class="bigvalue" style="font-size:3rem">' + v.c + '</div></div><div class="small muted" style="text-align:right">' + v.n + ' empresas en su grupo</div></div>' +
        '<h2 style="margin-top:12px">¿Entra al mercado?</h2>' +
        '<p class="muted">Fuera gana ' + K.money(v.k, v.unit, 0) + '. Dentro gana ' + v.k + ' + ' + v.r + ' × (' + v.c + ' − entrantes).</p>' +
        '<div class="choice" style="margin-top:16px"><button class="btn big ghost" data-y="0">Me quedo fuera</button><button class="btn big primary" data-y="1">Entro</button></div>');
      stage.querySelectorAll('[data-y]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'enter', { yes: b.dataset.y === '1' }); });
      });
    },
    renderWait: function (v) { return K.wait('', (v.mine ? 'Decidió entrar' : 'Decidió quedarse fuera') + '. Esperando a los demás…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: 'Entraron ' + o.entrants + ' de ' + v.n + ' (capacidad ' + o.c + ')',
        good: o.my_payoff >= v.k,
        line: 'Usted ' + (o.mine ? 'entró.' : 'se quedó fuera.'),
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 0)]]
      });
    }
  };
})();
