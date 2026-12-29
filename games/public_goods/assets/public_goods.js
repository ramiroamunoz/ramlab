/* RAM LAB · Juego de Bienes Públicos */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.public_goods = {
    renderDecision: function (stage, v, submit) {
      if (v.pending.indexOf('contribute') >= 0) {
        var val = Math.round(v.endowment / 2);
        var lead = v.is_leader ? '<p class="muted"><strong>Usted es la persona líder:</strong> aporta primero y los demás verán su aporte antes de decidir.</p>'
          : (v.leader_contribution !== undefined ? '<p><strong>La persona líder (integrante ' + RL.esc(v.leader_letter) + ') aportó ' + K.money(v.leader_contribution, v.unit, 0) + '.</strong></p>' : '');
        stage.innerHTML = K.card(K.badge(v.is_leader ? 'Líder · integrante ' + v.me : 'Integrante ' + v.me) +
          '<h2 style="margin-top:12px">¿Cuánto aporta al fondo común?</h2>' + lead +
          '<p class="muted">Tiene ' + K.money(v.endowment, v.unit, 0) + '. El fondo se multiplica por ' + K.num(v.multiplier) + ' y se reparte entre los ' + v.n + ' integrantes.</p>' +
          K.picker({ min: 0, max: v.endowment, step: 1, value: val, label: 'Aporte' }) +
          '<div class="split-bar"><span class="keep" data-keep></span><span class="give" data-give></span></div>' +
          '<div class="row between small muted"><span>Cuenta privada</span><span>Fondo común</span></div>' +
          '<button class="btn primary block big" data-send style="margin-top:14px">Confirmar aporte</button>');
        var keep = stage.querySelector('[data-keep]'), give = stage.querySelector('[data-give]');
        K.bindPicker(stage, { min: 0, max: v.endowment, step: 1, suffix: function () { return v.unit + ' al fondo'; } }, function (x) {
          val = x;
          var E = v.endowment;
          keep.style.flexBasis = ((E - x) / E * 100) + '%'; keep.textContent = E - x > E * 0.12 ? E - x : '';
          give.style.flexBasis = (x / E * 100) + '%'; give.textContent = x > E * 0.12 ? x : '';
        });
        stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'contribute', { amount: val }); });
        return;
      }
      if (v.pending.indexOf('punish') >= 0) {
        var rows = v.others.map(function (o) {
          return '<tr' + (o.me ? ' style="font-weight:700"' : '') + '><td>Integrante ' + RL.esc(o.letter) + (o.me ? ' (usted)' : '') + '</td><td class="num">' + o.contribution + '</td><td class="num">' +
            (o.me ? '—' : '<input type="number" min="0" max="' + v.punish_max + '" value="0" data-l="' + RL.esc(o.letter) + '" style="max-width:90px;min-height:38px" inputmode="numeric">') + '</td></tr>';
        }).join('');
        stage.innerHTML = K.card(K.badge('Integrante ' + v.me) +
          '<h2 style="margin-top:12px">Etapa de castigo</h2>' +
          '<p class="muted">El grupo aportó ' + v.total + ' en total. Su ganancia hasta ahora es ' + K.money(v.stage1, v.unit) + '. Cada punto le cuesta ' + K.num(v.punish_cost) + ' y reduce en ' + K.num(v.punish_impact) + ' al castigado.</p>' +
          '<div class="table-wrap"><table><thead><tr><th>Integrante</th><th class="num">Aportó</th><th class="num">Puntos (0–' + v.punish_max + ')</th></tr></thead><tbody>' + rows + '</tbody></table></div>' +
          '<p class="small" data-cost style="margin:10px 0"></p>' +
          '<button class="btn primary block big" data-send>Confirmar</button>');
        var cost = stage.querySelector('[data-cost]');
        function read() {
          var out = {}, sum = 0;
          stage.querySelectorAll('[data-l]').forEach(function (i) {
            var x = Math.max(0, Math.min(v.punish_max, parseInt(i.value, 10) || 0));
            out[i.dataset.l] = x; sum += x;
          });
          cost.textContent = 'Costo para usted: ' + K.money(sum * v.punish_cost, v.unit);
          return out;
        }
        stage.addEventListener('input', read);
        read();
        stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'punish', { points: read() }); });
      }
    },
    renderWait: function (v) {
      if (v.stage === 'lead') { return K.wait('Integrante ' + v.me, 'La persona líder está decidiendo su aporte…'); }
      return K.wait('Integrante ' + v.me, v.stage === 'punish' ? 'Esperando que los demás terminen la etapa de castigo…' : 'Su aporte fue registrado. Esperando a los demás integrantes…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var list = o.members ? K.members('Aportes del grupo', o.members.map(function (m) {
        return [m.letter, m.contribution + (v.punishment ? ' · castigo recibido: ' + m.received : ''), m.me];
      }), v.unit) : '';
      var pun = v.punishment ? '<p class="small" style="margin-top:10px">Usted asignó ' + o.given + ' punto(s) y recibió ' + o.received + '. Ganancia antes del castigo: ' + K.money(o.stage1, v.unit) + '.</p>' : '';
      return K.outcome({
        badge: 'Integrante ' + v.me,
        verdict: 'El grupo aportó ' + o.total,
        good: true,
        line: 'Usted aportó ' + o.my_contribution + '. Cada integrante recibe ' + K.money(o.share, v.unit) + ' del fondo común.',
        cells: [['Usted gana', K.money(o.my_payoff, v.unit)]],
        after: list + pun
      });
    }
  };
})();
