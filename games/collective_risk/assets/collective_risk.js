/* RAM LAB · Dilema de riesgo colectivo */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function progress(v, total) {
    var pct = Math.min(100, Math.round(100 * total / Math.max(1, v.target)));
    return '<div class="row between small" style="margin-top:6px"><span>Cuenta común: <strong>' + K.num(total, 0) + '</strong> de ' + K.num(v.target, 0) + '</span><span>' + pct + ' %</span></div>' +
      '<div style="height:10px;background:var(--rl-line);border-radius:5px;overflow:hidden;margin-top:4px"><div style="height:100%;width:' + pct + '%;background:' + (pct >= 100 ? '#1F8A5B' : 'var(--rl-accent)') + '"></div></div>';
  }

  function members(v) {
    if (!v.members || (!v.members[0].by_round.length && !v.members.some(function (m) { return m.pledge !== null && m.pledge !== undefined; }))) { return ''; }
    var pl = v.members.some(function (m) { return m.pledge !== null && m.pledge !== undefined; });
    var rl = v.members.some(function (m) { return m.role !== 'player'; });
    return '<div class="table-wrap" style="margin-top:12px"><table class="small compact"><thead><tr><th>Integrante</th>' + (pl ? '<th class="num">Promesa</th>' : '') +
      v.members[0].by_round.map(function (_, i) { return '<th class="num">R' + (i + 1) + '</th>'; }).join('') + '<th class="num">Total</th></tr></thead><tbody>' +
      v.members.map(function (m) {
        return '<tr' + (m.me ? ' style="font-weight:700"' : '') + '><td>' + m.label + (rl ? ' · ' + (m.role === 'rich' ? 'rico' : 'pobre') : '') + (m.me ? ' (usted)' : '') + '</td>' +
          (pl ? '<td class="num">' + (m.pledge === null ? '—' : m.pledge) + '</td>' : '') +
          m.by_round.map(function (x) { return '<td class="num">' + x + '</td>'; }).join('') + '<td class="num">' + m.total + '</td></tr>';
      }).join('') + '</tbody></table></div>';
  }

  window.RLGames.collective_risk = {
    renderDecision: function (stage, v, submit) {
      var badge = v.role === 'player' ? '' : '<p>' + K.badge(v.role === 'rich' ? 'País rico · dotación ' + v.endowment : 'País pobre · dotación ' + v.endowment) + '</p>';
      if (v.pledging) {
        stage.innerHTML = K.card(badge + '<h2>Antes de empezar: su promesa</h2><p>El grupo necesita reunir <strong>' + K.num(v.target, 0) + '</strong> en ' + v.rounds + ' rondas. ' +
          'Anuncie cuánto piensa aportar <strong>en total</strong>. Los demás verán su promesa, pero no está obligado a cumplirla.</p>' +
          '<label class="field"><span>Aporte total que piensa hacer (0 a ' + v.endowment + ')</span><input type="number" min="0" max="' + v.endowment + '" step="1" inputmode="numeric" data-num="pledge" style="max-width:160px"></label>' +
          '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Anunciar</button>');
        stage.querySelector('[data-send]').addEventListener('click', function () {
          var x = stage.querySelector('[data-num]').value;
          if (x === '' || +x < 0 || +x > v.endowment || +x % 1) { stage.querySelector('[data-err]').textContent = 'Indique un número entero entre 0 y ' + v.endowment + '.'; return; }
          K.send(stage, submit, 'pledge', { amount: +x });
        });
        return;
      }
      stage.innerHTML = K.card(badge + '<div class="row between small muted"><span>Ronda ' + v.round + ' de ' + v.rounds + '</span><span>Riesgo si no se llega: ' + v.risk + ' %</span></div>' +
        progress(v, v.group_total) +
        '<p style="margin-top:12px">Le quedan <strong>' + K.money(v.left, v.unit, 0) + '</strong> en su cuenta privada.</p>' +
        '<h2>¿Cuánto aporta a la cuenta común?</h2>' +
        '<div class="grid g3" style="gap:8px;grid-template-columns:repeat(3,minmax(0,1fr))">' +
        v.options.map(function (x) { return '<button class="btn big ' + (x === 0 ? 'ghost' : x === v.options[1] ? 'navy' : 'primary') + '" data-g="' + x + '"' + (x > v.left ? ' disabled' : '') + '>' + x + '</button>'; }).join('') + '</div>' +
        members(v));
      stage.querySelectorAll('[data-g]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'give', { amount: +b.dataset.g }); });
      });
    },
    renderWait: function (v) { return K.wait('', v.mine === undefined ? 'Promesa registrada. Esperando al resto del grupo…' : 'Aportó ' + v.mine + '. Esperando al resto del grupo…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var verdict = !o.final ? 'Ronda ' + v.round + ' registrada' : (o.reached ? 'El grupo alcanzó la meta' : (o.disaster ? 'No se alcanzó la meta y ocurrió la pérdida' : 'No se alcanzó la meta, pero no ocurrió la pérdida'));
      return K.outcome({
        verdict: verdict, good: !o.final || !o.disaster,
        line: 'Usted aportó ' + o.mine + ' en esta ronda.' + progress(v, o.group_total),
        cells: o.final ? [['Usted gana', K.money(o.my_payoff, v.unit, 0)]] : [['Conserva en su cuenta', K.money(o.kept, v.unit, 0)]]
      });
    }
  };
})();
