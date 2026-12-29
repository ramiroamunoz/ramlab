/* RAM LAB · Juego Halcón-Paloma */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var NAME = { H: 'Halcón', D: 'Paloma' };

  function matrix(v) {
    var m = v.matrix;
    return '<div class="table-wrap"><table class="small"><thead><tr><th></th><th class="num">Pareja: halcón</th><th class="num">Pareja: paloma</th></tr></thead><tbody>' +
      '<tr><th>Usted: halcón</th><td class="num">' + K.num(m.HH[0], 1) + ' / ' + K.num(m.HH[1], 1) + '</td><td class="num">' + K.num(m.HD[0], 1) + ' / ' + K.num(m.HD[1], 1) + '</td></tr>' +
      '<tr><th>Usted: paloma</th><td class="num">' + K.num(m.DH[0], 1) + ' / ' + K.num(m.DH[1], 1) + '</td><td class="num">' + K.num(m.DD[0], 1) + ' / ' + K.num(m.DD[1], 1) + '</td></tr>' +
      '</tbody></table></div><p class="small muted" style="margin:6px 0 0">Su pago / pago de su pareja, en ' + RL.esc(v.unit) + '.</p>';
  }

  window.RLGames.hawk_dove = {
    renderDecision: function (stage, v, submit) {
      stage.innerHTML = K.card('<h2>¿Qué postura elige?</h2>' +
        (v.last_other ? '<p class="muted">En la ronda anterior su pareja eligió <strong>' + NAME[v.last_other].toLowerCase() + '</strong>.</p>' : '<p class="muted">Su pareja decide al mismo tiempo, sin conocer su elección.</p>') +
        '<div class="choice" style="margin:14px 0"><button class="btn big primary" data-a="H">Halcón</button><button class="btn big ghost" data-a="D">Paloma</button></div>' + matrix(v));
      stage.querySelectorAll('[data-a]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'choose', { choice: b.dataset.a }); });
      });
    },
    renderWait: function () { return K.wait('', 'Su elección fue registrada. Esperando a su pareja…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var verdict = o.me === 'H' && o.other === 'H' ? 'Hubo conflicto' : o.me === 'D' && o.other === 'D' ? 'Compartieron el recurso' : (o.me === 'H' ? 'Usted se quedó con el recurso' : 'Su pareja se quedó con el recurso');
      return K.outcome({
        verdict: verdict, good: o.my_payoff >= o.other_payoff,
        line: 'Usted eligió ' + NAME[o.me].toLowerCase() + ' y su pareja ' + NAME[o.other].toLowerCase() + '.',
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 1)], ['Su pareja gana', K.money(o.other_payoff, v.unit, 1)]]
      });
    }
  };
})();
