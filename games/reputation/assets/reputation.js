/* RAM LAB · Reputación (puntaje de imagen) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function infoHtml(v) {
    if (v.info === 'score') {
      return '<div class="card flat" style="padding:12px;text-align:center"><div class="small muted">Puntaje de imagen de la otra persona</div><div class="bigvalue" style="font-size:2.4rem">' +
        (v.their_score > 0 ? '+' : '') + v.their_score + '</div><div class="small muted">' + (v.their_n ? 'en ' + v.their_n + ' decisiones anteriores' : 'todavía no decidió') + '</div></div>';
    }
    if (v.info === 'history') {
      return '<div class="card flat" style="padding:12px"><div class="small muted">Últimas decisiones de la otra persona</div><div class="row" style="gap:6px;margin-top:6px">' +
        (v.their_last.length ? v.their_last.map(function (g) { return '<span class="tag ' + (g ? 'ok' : 'closed') + '">' + (g ? 'Ayudó' : 'No ayudó') + '</span>'; }).join('') : '<span class="small muted">Todavía no decidió.</span>') + '</div></div>';
    }
    return '';
  }

  window.RLGames.reputation = {
    renderDecision: function (stage, v, submit) {
      stage.innerHTML = K.card('<div class="row between small muted"><span>Ronda ' + v.round + '</span><span>Su puntaje: ' + (v.my_score > 0 ? '+' : '') + v.my_score + '</span></div>' +
        '<h2 style="margin-top:8px">¿Ayuda a esta persona?</h2>' + infoHtml(v) +
        '<p class="muted" style="margin-top:10px">Ayudar le cuesta ' + K.money(v.c, v.unit, 0) + ' y a ella le da ' + K.money(v.b, v.unit, 0) + '.</p>' +
        '<div class="choice"><button class="btn big ghost" data-y="0">No ayudo</button><button class="btn big primary" data-y="1">Ayudo</button></div>');
      stage.querySelectorAll('[data-y]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'give', { yes: b.dataset.y === '1' }); });
      });
    },
    renderWait: function (v) { return K.wait('', (v.mine ? 'Ayudó' : 'No ayudó') + '. Esperando a los demás…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: o.received ? 'Alguien lo ayudó' : 'Nadie lo ayudó esta ronda', good: o.received,
        line: 'Usted ' + (o.gave ? 'ayudó' : 'no ayudó') + ' a la persona asignada.',
        cells: [['Resultado de la ronda', K.money(o.my_payoff, v.unit, 0)]]
      });
    }
  };
})();
