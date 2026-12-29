/* RAM LAB · Juego del Ciempiés */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function path(v, current) {
    return '<div class="table-wrap"><table class="small"><thead><tr><th>Turno</th><th>Decide</th><th class="num">Usted</th><th class="num">Otro</th></tr></thead><tbody>' +
      v.path.map(function (s) {
        var mine = s.owner === v.role;
        return '<tr' + (s.node === current ? ' style="background:#FFF0F5;font-weight:700"' : '') + '><td>' + (s.node <= v.nodes ? s.node : 'Fin') + '</td><td>' +
          (s.owner ? (mine ? 'Usted' : 'El otro') : 'Nadie tomó') + '</td><td class="num">' + K.num(s.me, 0) + '</td><td class="num">' + K.num(s.other, 0) + '</td></tr>';
      }).join('') + '</tbody></table></div><p class="small muted" style="margin:6px 0 0">Montos en ' + RL.esc(v.unit) + ' si el juego termina en ese turno.</p>';
  }

  window.RLGames.centipede = {
    renderDecision: function (stage, v, submit) {
      var moveType = 'move' + v.node;
      if (v.pending.indexOf(moveType) >= 0) {
        var here = v.path[v.node - 1];
        stage.innerHTML = K.card(K.badge(v.role_label) +
          '<h2 style="margin-top:12px">Turno ' + v.node + ' de ' + v.nodes + ': ¿toma o pasa?</h2>' +
          '<p class="muted">Si toma ahora, usted recibe ' + K.money(here.me, v.unit, 0) + ' y la otra persona ' + K.num(here.other, 0) + '. Si pasa, las pilas crecen y decide la otra persona.</p>' +
          '<div class="choice" style="margin:14px 0"><button class="btn big ghost" data-t="0">Pasar</button><button class="btn big primary" data-t="1">Tomar</button></div>' + path(v, v.node));
        stage.querySelectorAll('[data-t]').forEach(function (b) {
          b.addEventListener('click', function () { K.send(stage, submit, moveType, { take: b.dataset.t === '1' }); });
        });
        return;
      }
      if (v.pending.indexOf('plan') >= 0) {
        var opts = v.own_nodes.map(function (k) { return '<button class="btn ghost" data-k="' + k + '">Tomar en el turno ' + k + '</button>'; }).join('') +
          '<button class="btn ghost" data-k="0">Nunca tomar</button>';
        stage.innerHTML = K.card(K.badge(v.role_label) +
          '<h2 style="margin-top:12px">¿En qué turno tomaría?</h2>' +
          '<p class="muted">Elija uno de sus turnos. El juego terminará en el primer turno elegido por cualquiera de los dos.</p>' +
          '<div style="display:grid;gap:8px;margin:14px 0">' + opts + '</div>' + path(v, null));
        stage.querySelectorAll('[data-k]').forEach(function (b) {
          b.addEventListener('click', function () { K.send(stage, submit, 'plan', { take_at: parseInt(b.dataset.k, 10) }); });
        });
      }
    },
    renderWait: function (v) {
      return K.wait(v.role_label, v.stage === 'plan' ? 'Su plan fue registrado. Esperando a la otra persona…' : 'Turno ' + (v.node || '') + ': decide la otra persona…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var verdict = o.taker ? (o.i_took ? 'Usted tomó en el turno ' + o.end : 'La otra persona tomó en el turno ' + o.end) : 'Nadie tomó';
      return K.outcome({
        badge: v.role_label,
        verdict: verdict,
        good: o.my_payoff >= o.other_payoff,
        line: o.taker ? 'Hubo ' + (o.end - 1) + ' pase(s) antes de terminar.' : 'Se pasó en los ' + v.nodes + ' turnos.',
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 0)], ['La otra persona gana', K.money(o.other_payoff, v.unit, 0)]]
      });
    }
  };
})();
