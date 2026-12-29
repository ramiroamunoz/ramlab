/* RAM LAB · Juego de Castigo a Terceros */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.third_party = {
    renderDecision: function (stage, v, submit) {
      var u = RL.esc(v.unit);
      if (v.pending.indexOf('transfer') >= 0) {
        stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">¿Cuánto transfiere a la Persona B?</h2>' +
          '<p class="muted">Usted tiene ' + v.endowment + ' ' + u + '. La Persona C ' + (v.elicitation === 'strategy' ? 'ya decidió' : 'verá su decisión y decidirá') + ' cuántos puntos de castigo asignarle; cada punto le resta ' + v.impact + ' ' + u + '.</p>' +
          '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:14px">' +
          v.levels.map(function (t) { return '<button class="btn ghost" data-k="' + t + '">' + t + '</button>'; }).join('') + '</div>');
        stage.querySelectorAll('[data-k]').forEach(function (b) {
          b.addEventListener('click', function () { K.send(stage, submit, 'transfer', { amount: parseInt(b.dataset.k, 10) }); });
        });
        return;
      }
      if (v.pending.indexOf('punish') >= 0) {
        stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">La Persona A transfirió ' + v.transfer + ' ' + u + ' a B</h2>' +
          '<p class="muted">A se queda con ' + (v.endowment - v.transfer) + '. ¿Cuántos puntos de castigo le asigna? Cada punto le cuesta 1 ' + u + ' y resta ' + v.impact + ' a A.</p>' +
          K.picker({ min: 0, max: v.third_endowment, value: 0, label: 'Puntos' }) + '<button class="btn primary block big" data-send>Confirmar</button>');
        var pts = 0;
        K.bindPicker(stage, { min: 0, max: v.third_endowment, suffix: function () { return 'puntos'; } }, function (x) { pts = x; });
        stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'punish', { points: pts }); });
        return;
      }
      if (v.pending.indexOf('plan') >= 0) {
        stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">¿Cuánto castigaría a A en cada caso?</h2>' +
          '<p class="muted">Indique los puntos (0 a ' + v.third_endowment + ') para cada transferencia posible. Se aplicará el que corresponda a la decisión real de A. Cada punto le cuesta 1 ' + u + ' y resta ' + v.impact + ' a A.</p>' +
          '<div class="table-wrap"><table><thead><tr><th>Si A transfiere</th><th>A se queda con</th><th class="num">Puntos</th></tr></thead><tbody>' +
          v.levels.map(function (t) {
            return '<tr><td>' + t + ' ' + u + '</td><td>' + (v.endowment - t) + '</td><td class="num"><input type="number" min="0" max="' + v.third_endowment + '" value="0" data-l="' + t + '" style="max-width:90px"></td></tr>';
          }).join('') + '</tbody></table></div><button class="btn primary block big" data-send>Confirmar plan</button>');
        stage.querySelector('[data-send]').addEventListener('click', function () {
          var plan = {};
          stage.querySelectorAll('[data-l]').forEach(function (i) { plan[i.dataset.l] = parseInt(i.value || '0', 10); });
          K.send(stage, submit, 'plan', { plan: plan });
        });
      }
    },
    renderWait: function (v) {
      return K.wait(v.role_label, v.role === 'recipient' ? 'Usted no toma decisiones en esta ronda. Esperando a las Personas A y C…' : 'Su decisión fue registrada. Esperando al resto del grupo…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var u = v.unit;
      return K.outcome({
        badge: v.role_label,
        verdict: 'A transfirió ' + o.transfer + ' y recibió ' + o.points + ' punto' + (o.points === 1 ? '' : 's') + ' de castigo',
        good: o.points === 0,
        line: o.deduction ? 'El castigo redujo en ' + o.deduction + ' ' + RL.esc(u) + ' el pago de A.' : 'A no fue castigado.',
        cells: [['Usted recibe', K.money(o.my_payoff, u, 0)], ['A · B · C', o.pay.dictator + ' · ' + o.pay.recipient + ' · ' + o.pay.third]]
      });
    }
  };
})();
