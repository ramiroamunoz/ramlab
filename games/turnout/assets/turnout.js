/* RAM LAB · Juego de participación (voto) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.turnout = {
    renderDecision: function (stage, v, submit) {
      var u = RL.esc(v.unit);
      var rule = v.rule === 'pr' ? 'Su grupo recibe ' + v.prize + ' ' + u + ' por integrante, multiplicado por su proporción de votos.' : 'Si su grupo obtiene más votos, cada integrante recibe ' + v.prize + ' ' + u + ', haya votado o no.';
      stage.innerHTML = K.card('<p>' + K.badge('Grupo ' + v.team + ' · ' + v.mine_n + ' contra ' + v.rival_n) + '</p><h2>¿Vota en esta ronda?</h2><p class="muted">Votar cuesta ' + v.cost + ' ' + u + '. ' + rule + '</p>' +
        '<div class="choice"><button class="btn big navy" data-t="1">Votar</button><button class="btn big primary" data-t="0">Abstenerse</button></div>');
      stage.querySelectorAll('[data-t]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'vote', { vote: b.dataset.t === '1' }); });
      });
    },
    renderWait: function () { return K.wait('', 'Decisión registrada. Esperando al resto…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = 'Usted ' + (o.me ? 'votó' : 'se abstuvo') + '. Su grupo obtuvo ' + o.mine + ' voto' + (o.mine === 1 ? '' : 's') + ' y el otro, ' + o.rival + '.' + (v.rule === 'wta' && o.tie ? ' Hubo empate y se sorteó.' : '');
      var verdict = v.rule === 'pr' ? 'Resultado proporcional' : (o.won ? 'Su grupo ganó' : 'Su grupo perdió');
      return K.outcome({ verdict: verdict, good: v.rule === 'pr' ? o.mine >= o.rival : o.won, line: line, cells: [['Su pago', K.money(o.my_payoff, v.unit)]] });
    }
  };
})();
