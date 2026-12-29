/* RAM LAB · Intercambio de regalos */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var E = ['0.1', '0.2', '0.3', '0.4', '0.5', '0.6', '0.7', '0.8', '0.9', '1.0'];
  function fe(e) { return String(e).replace('.', ','); }

  function effortButtons(attr, extra) {
    return '<div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:4px;margin-top:8px">' +
      E.map(function (e) { return '<button type="button" class="btn ghost" style="padding:6px 0;min-width:0" ' + attr + '="' + e + '">' + fe(e) + (extra ? '<br><small class="muted">' + extra(e) + '</small>' : '') + '</button>'; }).join('') + '</div>';
  }

  window.RLGames.gift_exchange = {
    renderDecision: function (stage, v, submit) {
      if (v.pending.indexOf('offer') >= 0) {
        var wage = Math.round((v.w_min + v.v) / 2), desired = null;
        stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">¿Qué salario ofrece?</h2>' +
          K.picker({ min: v.w_min, max: v.v, step: 1, value: wage, label: 'Salario' }) +
          (v.desired_on ? '<h3 style="margin-top:12px">Esfuerzo que desearía (no obliga)</h3>' + effortButtons('data-d') : '') +
          '<p class="small" data-preview style="text-align:center"></p><button class="btn primary block big" data-send' + (v.desired_on ? ' disabled' : '') + '>Ofrecer salario</button>');
        var prev = stage.querySelector('[data-preview]'), send = stage.querySelector('[data-send]');
        function upd() {
          var e = desired ? parseFloat(desired) : 0.5;
          prev.textContent = 'Si el Trabajador elige ' + fe(e.toFixed(1)) + ', usted gana ' + K.num((v.v - wage) * e, 1) + ' y él ' + K.num(wage - v.costs[e.toFixed(1)] - v.fixed, 0) + '.';
        }
        K.bindPicker(stage, { min: v.w_min, max: v.v, step: 1, suffix: function () { return v.unit; } }, function (x) { wage = x; upd(); });
        stage.querySelectorAll('[data-d]').forEach(function (b) {
          b.addEventListener('click', function () {
            desired = b.dataset.d; send.disabled = false;
            stage.querySelectorAll('[data-d]').forEach(function (x) { x.className = 'btn ' + (x === b ? 'navy' : 'ghost'); x.style.padding = '6px 0'; x.style.minWidth = '0'; });
            upd();
          });
        });
        send.addEventListener('click', function () { K.send(stage, submit, 'offer', { wage: wage, desired: desired ? parseFloat(desired) : 0.1 }); });
        return;
      }
      stage.innerHTML = K.card(K.badge(v.role_label) + '<h2 style="margin-top:12px">La Empresa le ofrece ' + K.money(v.wage, v.unit, 0) + '</h2>' +
        (v.desired ? '<p class="muted">Desearía un esfuerzo de ' + fe(v.desired.toFixed(1)) + '.</p>' : '') +
        '<h3>Elija su esfuerzo</h3><p class="small muted">Debajo de cada nivel: su ganancia / la de la Empresa.</p>' +
        effortButtons('data-e', function (e) { var c = v.costs[e]; return K.num(v.wage - c - v.fixed, 0) + ' / ' + K.num((v.v - v.wage) * parseFloat(e), 0); }));
      stage.querySelectorAll('[data-e]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'effort', { effort: parseFloat(b.dataset.e) }); });
      });
    },
    renderWait: function (v) {
      return K.wait(v.role_label, v.role === 'employer' ? (v.wage !== undefined ? 'Ofreció ' + v.wage + '. Esperando el esfuerzo del Trabajador…' : 'Esperando…') : 'La Empresa está decidiendo el salario…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        badge: v.role_label,
        verdict: 'Salario ' + o.wage + ' · esfuerzo ' + fe(o.effort.toFixed(1)), good: o.my_payoff > 0,
        line: 'La Empresa gana ' + K.num(o.employer, 1) + ' y el Trabajador ' + K.num(o.worker, 0) + '.',
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 1)]]
      });
    }
  };
})();
