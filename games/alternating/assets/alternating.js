/* RAM LAB · Negociación por ofertas alternadas */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function path(v) {
    return '<div class="table-wrap" style="margin-top:12px"><table class="small"><thead><tr><th>Propuesta</th><th>Propone</th><th class="num">Monto</th><th>Resultado</th></tr></thead><tbody>' +
      v.path.map(function (s) {
        var h = v.history.filter(function (x) { return x.k === s.k; })[0];
        var res = h ? (h.accepted === null ? 'Ofrece ' + h.give : (h.accepted ? 'Aceptada (' + h.give + ')' : 'Rechazada (' + h.give + ')')) : '';
        return '<tr' + (s.k === v.k ? ' style="font-weight:700"' : '') + '><td>' + s.k + '</td><td>' + (s.proposer === 'me' ? 'Usted' : 'La otra persona') + '</td><td class="num">' + s.pie + '</td><td>' + res + '</td></tr>';
      }).join('') + '</tbody></table></div>';
  }

  window.RLGames.alternating = {
    renderDecision: function (stage, v, submit) {
      var u = RL.esc(v.unit);
      if (v.pending.indexOf('offer' + v.k) >= 0) {
        var start = Math.round(v.pie / 2);
        stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">Propuesta ' + v.k + ' de ' + v.stages + ': ¿cuánto ofrece?</h2>' +
          '<p class="muted">Hay ' + v.pie + ' ' + u + ' para repartir. ' + (v.k < v.stages ? 'Si la otra persona rechaza, el monto se reduce y propondrá ella.' : 'Es la última propuesta: si la rechaza, ambos reciben cero.') + '</p>' +
          K.picker({ min: 0, max: v.pie, value: start, label: 'Oferta' }) + '<button class="btn primary block big" data-send>Enviar propuesta</button>' + path(v));
        var val = start;
        K.bindPicker(stage, { min: 0, max: v.pie, suffix: function (x) { return 'para la otra persona · ' + (v.pie - x) + ' para usted'; } }, function (x) { val = x; });
        stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'offer' + v.k, { give: val }); });
        return;
      }
      if (v.pending.indexOf('respond' + v.k) >= 0) {
        stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">Le ofrecen ' + v.offer + ' de ' + v.pie + ' ' + u + '</h2>' +
          '<p class="muted">' + (v.k < v.stages ? 'Si rechaza, en la propuesta ' + (v.k + 1) + ' usted propondrá cómo repartir ' + v.path[v.k].pie + ' ' + u + '.' : 'Es la última propuesta: si rechaza, ambos reciben cero.') + '</p>' +
          '<div class="choice" style="margin:14px 0"><button class="btn big ghost" data-y="0">Rechazar</button><button class="btn big primary" data-y="1">Aceptar</button></div>' + path(v));
        stage.querySelectorAll('[data-y]').forEach(function (b) {
          b.addEventListener('click', function () { K.send(stage, submit, 'respond' + v.k, { accept: b.dataset.y === '1' }); });
        });
      }
    },
    renderWait: function (v) {
      return K.wait(v.role_label, v.stage === 'respond' ? 'Esperando la respuesta de la otra persona…' : 'Esperando la propuesta de la otra persona…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        badge: v.role_label, verdict: o.agreed ? 'Acuerdo en la propuesta ' + o.agreed : 'No hubo acuerdo', good: !!o.agreed,
        line: o.agreed ? '' : 'Se rechazaron las ' + v.stages + ' propuestas; ambos reciben cero.',
        cells: [['Usted recibe', K.money(o.my_payoff, v.unit, 0)], ['La otra persona recibe', K.money(o.other_payoff, v.unit, 0)]]
      });
    }
  };
})();
