/* RAM LAB · Juego de Delegación (Bartling y Fischbacher, 2012) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var SIT = [['a_fair', 'A elige el reparto justo'], ['a_unfair', 'A elige el reparto injusto'], ['b_fair', 'A delega y B elige el justo'], ['b_unfair', 'A delega y B elige el injusto']];

  function amt(v) { return v.scale + ' ' + (v.scale === 1 && v.unit === 'puntos' ? 'punto' : RL.esc(v.unit)); }

  function allocs(v) {
    var u = RL.esc(v.unit);
    return '<div class="table-wrap"><table><thead><tr><th>Reparto</th><th class="num">A</th><th class="num">B</th><th class="num">C1</th><th class="num">C2</th></tr></thead><tbody>' +
      '<tr><td>Justo</td><td class="num">' + v.fair + '</td><td class="num">' + v.fair + '</td><td class="num">' + v.fair + '</td><td class="num">' + v.fair + '</td></tr>' +
      '<tr><td>Injusto</td><td class="num">' + v.hi + '</td><td class="num">' + v.hi + '</td><td class="num">' + v.lo + '</td><td class="num">' + v.lo + '</td></tr>' +
      '</tbody></table></div><p class="muted small">Montos en ' + u + '.</p>';
  }

  window.RLGames.delegation = {
    renderDecision: function (stage, v, submit) {
      if (v.pending.indexOf('choose') >= 0) {
        var isA = v.role === 'A';
        var opts = [['fair', 'Reparto justo'], ['unfair', 'Reparto injusto']];
        if (isA) { opts.push(['delegate', 'Delegar en B']); }
        stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">' + (isA ? '¿Qué reparto elige?' : 'A le delegó la decisión: ¿qué reparto elige?') + '</h2>' +
          allocs(v) + (isA ? '<p class="muted">Si delega, B elegirá uno de los dos repartos.' + (v.punishment ? ' Los receptores pueden castigar a A y a B.' : '') + '</p>' : (v.punishment ? '<p class="muted">Los receptores pueden castigar a A y a B.</p>' : '')) +
          '<div style="display:grid;grid-template-columns:repeat(' + opts.length + ',1fr);gap:8px;margin-top:14px">' +
          opts.map(function (o) { return '<button class="btn ghost" data-choice="' + o[0] + '">' + o[1] + '</button>'; }).join('') + '</div>');
        stage.querySelectorAll('[data-choice]').forEach(function (b) {
          b.addEventListener('click', function () { K.send(stage, submit, 'choose', { choice: b.dataset.choice }); });
        });
        return;
      }
      if (v.pending.indexOf('punish') >= 0) {
        stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">¿Cuánto castigaría en cada situación?</h2>' + allocs(v) +
          '<p class="muted">Hasta 7 puntos en total por situación. Cada punto resta ' + amt(v) + ' a quien lo recibe. Si usted es el receptor sorteado y castiga, le cuesta ' + amt(v) + ' en total.</p>' +
          SIT.map(function (s) {
            return '<div style="border-top:1px solid var(--rl-line,#e3e6ec);padding:10px 0"><strong>' + s[1] + '</strong>' +
              '<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-top:6px">' + [['A', 'A'], ['B', 'B'], ['C', 'Otro receptor']].map(function (t) {
                return '<label class="small" style="display:flex;flex-direction:column;gap:3px">' + t[1] + '<input type="number" inputmode="numeric" min="0" max="7" value="0" data-pun data-s="' + s[0] + '" data-t="' + t[0] + '" style="width:100%;min-width:0"></label>';
              }).join('') + '</div></div>';
          }).join('') + '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Confirmar plan</button>');
        stage.querySelector('[data-send]').addEventListener('click', function () {
          var plan = {}, bad = '';
          stage.querySelectorAll('[data-s]').forEach(function (i) {
            plan[i.dataset.s] = plan[i.dataset.s] || {};
            plan[i.dataset.s][i.dataset.t] = parseInt(i.value || '0', 10);
          });
          Object.keys(plan).forEach(function (k) { var x = plan[k]; if (x.A + x.B + x.C > 7) { bad = 'Cada situación admite como máximo 7 puntos.'; } });
          if (bad) { stage.querySelector('[data-err]').textContent = bad; return; }
          K.send(stage, submit, 'punish', { plan: plan });
        });
      }
    },
    renderWait: function (v) {
      return K.wait(v.role_label, 'Su decisión fue registrada o no le corresponde decidir ahora. Esperando al resto del grupo…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var who = o.a === 'delegate' ? 'A delegó y B eligió' : 'A eligió';
      var line = !o.punished ? 'No hubo castigo en esta versión.' : (o.punisher_me ? 'Usted fue el receptor sorteado: se aplicó su plan.' : 'Se aplicó el plan del receptor sorteado.');
      return K.outcome({
        badge: v.role_label,
        verdict: who + ' el reparto ' + (o.allocation === 'fair' ? 'justo' : 'injusto'),
        good: o.allocation === 'fair',
        line: line + (o.received ? ' Usted recibió ' + o.received + ' punto' + (o.received === 1 ? '' : 's') + ' de castigo.' : ''),
        cells: [['Su parte del reparto', K.money(o.my_payoff, v.unit, 0)], ['Castigo recibido', o.received + ' pts']]
      });
    }
  };
})();
