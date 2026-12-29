/* RAM LAB · Dilema del Prisionero */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function names(v) { return v.labels === 'neutral' ? { C: 'Opción A', D: 'Opción B' } : { C: 'Cooperar', D: 'No cooperar' }; }

  function matrix(v) {
    var n = names(v), m = v.m;
    return '<div class="table-wrap"><table><thead><tr><th>Usted \\ El otro</th><th>' + n.C + '</th><th>' + n.D + '</th></tr></thead><tbody>' +
      '<tr><th>' + n.C + '</th><td>' + m.R + ' / ' + m.R + '</td><td>' + m.S + ' / ' + m.T + '</td></tr>' +
      '<tr><th>' + n.D + '</th><td>' + m.T + ' / ' + m.S + '</td><td>' + m.P + ' / ' + m.P + '</td></tr></tbody></table></div>' +
      '<p class="small muted" style="margin:6px 0 0">En cada celda: su pago / pago del otro (' + RL.esc(v.unit) + ').</p>';
  }

  function past(v) {
    if (!v.past || !v.past.length) { return ''; }
    var n = names(v);
    return '<div class="table-wrap" style="margin-top:12px"><table><thead><tr><th>Ronda</th><th>Usted</th><th>El otro</th><th class="num">Ganó</th></tr></thead><tbody>' +
      v.past.map(function (h) {
        return '<tr><td>' + h.round + '</td><td>' + (n[h.me] || '—') + '</td><td>' + (n[h.other] || '—') + '</td><td class="num">' + K.num(h.payoff, 0) + '</td></tr>';
      }).join('') + '</tbody></table></div>';
  }

  window.RLGames.prisoners = {
    renderDecision: function (stage, v, submit) {
      var n = names(v);
      stage.innerHTML = K.card('<h2>¿Qué elige en esta ronda?</h2>' + matrix(v) +
        (v.noise > 0 ? '<p class="small muted" style="margin-top:8px">Con probabilidad ' + K.num(v.noise) + ' % cada acción se ejecuta al revés de lo elegido.</p>' : '') +
        '<div class="choice" style="margin-top:16px"><button class="btn big navy" data-a="C">' + n.C + '</button><button class="btn big primary" data-a="D">' + n.D + '</button></div>' +
        (v.past && v.past.length ? '<h3 style="margin-top:18px">Rondas anteriores</h3>' + past(v) : ''));
      stage.querySelectorAll('[data-a]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'choose', { action: b.dataset.a }); });
      });
    },
    renderWait: function (v) { return K.wait('', 'Su elección (' + (names(v)[v.mine] || '') + ') fue registrada. Esperando a la otra persona…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var n = names(v);
      var both = o.me === 'C' && o.other === 'C';
      return K.outcome({
        verdict: both ? 'Ambos eligieron ' + n.C : (o.me === 'D' && o.other === 'D' ? 'Ambos eligieron ' + n.D : 'Elecciones distintas'),
        good: both,
        line: 'Usted: <strong>' + n[o.me] + '</strong> · El otro: <strong>' + n[o.other] + '</strong>' +
          (o.intended && o.intended !== o.me ? '<br><span class="small">Usted eligió ' + n[o.intended] + ', pero por error se ejecutó ' + n[o.me] + '.</span>' : ''),
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 0)], ['El otro gana', K.money(o.other_payoff, v.unit, 0)]]
      });
    }
  };
})();
