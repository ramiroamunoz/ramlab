/* RAM LAB · Juego de la Confianza */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.trust = {
    renderDecision: function (stage, v, submit) {
      var val = 0;
      if (v.pending.indexOf('send') >= 0) {
        var half = Math.round(v.endowment / 2 / v.step) * v.step;
        stage.innerHTML = K.card(K.badge(v.role_label) +
          '<h2 style="margin-top:12px">¿Cuánto envía al Fideicomisario?</h2>' +
          '<p class="muted">Tiene ' + K.money(v.endowment, v.unit, 0) + '. Lo que envíe se multiplica por ' + v.multiplier + '.</p>' +
          K.picker({ min: 0, max: v.endowment, step: v.step, value: half, label: 'Monto a enviar' }) +
          '<p class="small" data-preview style="text-align:center"></p>' +
          '<button class="btn primary block big" data-send>Confirmar envío</button>');
        var prev = stage.querySelector('[data-preview]');
        K.bindPicker(stage, { min: 0, max: v.endowment, step: v.step, suffix: function () { return v.unit + ' enviados'; } }, function (x) {
          val = x;
          prev.textContent = 'El Fideicomisario recibirá ' + K.num(x * v.multiplier, 0) + ' ' + v.unit + '. Usted conserva ' + K.num(v.endowment - x, 0) + '.';
        });
        stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'send', { amount: val }); });
        return;
      }
      if (v.pending.indexOf('return') >= 0) {
        var R = v.received;
        stage.innerHTML = K.card(K.badge(v.role_label) +
          '<h2 style="margin-top:12px">Recibió ' + K.money(R, v.unit, 0) + '</h2>' +
          '<p class="muted">El Inversor envió ' + K.num(R / v.multiplier, 0) + ', que se multiplicó por ' + v.multiplier + '. ¿Cuánto le devuelve?</p>' +
          K.picker({ min: 0, max: R, step: 1, value: Math.round(R / 3), label: 'Monto a devolver' }) +
          '<p class="small" data-preview style="text-align:center"></p>' +
          '<button class="btn primary block big" data-send>Confirmar devolución</button>');
        var pv = stage.querySelector('[data-preview]');
        var sent = R / v.multiplier;
        K.bindPicker(stage, { min: 0, max: R, step: 1, suffix: function () { return v.unit + ' devueltos'; } }, function (y) {
          val = y;
          pv.textContent = 'Usted terminará con ' + K.num(v.trustee_endowment + R - y, 0) + ' y el Inversor con ' + K.num(v.endowment - sent + y, 0) + '.';
        });
        stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'return', { amount: val }); });
      }
    },
    renderWait: function (v) {
      return K.wait(v.role_label, v.role === 'investor' ? 'Su envío fue registrado. Esperando la decisión del Fideicomisario…' : 'El Inversor está decidiendo cuánto enviar…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = o.sent === 0 ? 'El Inversor no envió nada.'
        : 'Enviado: ' + K.num(o.sent, 0) + ' · Recibido: ' + K.num(o.received, 0) + ' · Devuelto: ' + K.num(o.returned, 0);
      return K.outcome({
        badge: v.role_label,
        verdict: o.sent === 0 ? 'Sin envío' : (o.returned >= o.sent ? 'La confianza fue correspondida' : 'La confianza no fue correspondida'),
        good: o.sent > 0 && o.returned >= o.sent,
        line: line,
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 0)], ['La otra persona gana', K.money(o.other_payoff, v.unit, 0)]]
      });
    }
  };
})();
