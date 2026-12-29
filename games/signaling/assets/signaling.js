/* RAM LAB · Juego de señalización */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.signaling = {
    renderDecision: function (stage, v, submit) {
      var p = v.p;
      if (v.pending[0] === 'educate') {
        var c = v.high ? p.cost_high : p.cost_low;
        var rows = '';
        for (var e = 0; e <= p.emax; e++) {
          rows += '<tr><td class="num">' + e + '</td><td class="num">' + (p.base + p.wage_q - e * c) + '</td><td class="num">' + (p.base + p.wage_u - e * c) + '</td></tr>';
        }
        stage.innerHTML = K.card('<p>' + K.badge('Trabajadora · productividad ' + (v.high ? 'alta' : 'baja')) + '</p>' +
          '<h2>¿Cuánta educación adquiere?</h2><p class="muted">Cada nivel le cuesta ' + c + ' ' + RL.esc(v.unit) + '. El empleador verá su nivel, no su productividad. La tabla muestra su pago según el puesto que reciba.</p>' +
          '<div class="table-wrap"><table><thead><tr><th class="num">Nivel</th><th class="num">Si<br>calificado</th><th class="num">Si no<br>calificado</th></tr></thead><tbody>' + rows + '</tbody></table></div>' +
          K.picker({ min: 0, max: p.emax, value: 0, label: 'Educación' }) +
          '<button class="btn primary block big" data-send>Confirmar</button>');
        var val = 0;
        K.bindPicker(stage, { min: 0, max: p.emax, suffix: function () { return 'nivel'; } }, function (x) { val = x; });
        stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'educate', { level: val }); });
        return;
      }
      stage.innerHTML = K.card('<p>' + K.badge('Empleador') + '</p>' +
        '<h2>La trabajadora tiene educación ' + v.education + '</h2>' +
        '<p class="muted">Su pago: ' + p.base + ' + producción − salario. Puesto calificado: ' + (p.base + p.prod_hq - p.wage_q) + ' si es alta, ' + (p.base + p.prod_lq - p.wage_q) + ' si es baja. Puesto no calificado: ' + (p.base + p.prod_u - p.wage_u) + ' en cualquier caso.</p>' +
        '<div class="choice"><button class="btn big navy" data-j="U">No calificado</button><button class="btn big primary" data-j="Q">Calificado</button></div>');
      stage.querySelectorAll('[data-j]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'hire', { job: b.getAttribute('data-j') }); });
      });
    },
    renderWait: function (v) {
      if (v && v.stage === 'educ' && v.role === 'employer') { return K.wait('', 'La trabajadora está eligiendo su nivel de educación…'); }
      if (v && v.stage === 'job' && v.role === 'worker') { return K.wait('', 'El empleador está decidiendo qué puesto asignarle…'); }
      return K.wait('', 'Esperando…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = 'Educación: ' + o.education + '. Puesto: ' + (o.qualified ? 'calificado' : 'no calificado') + '.' +
        (o.high === null ? '' : ' Productividad de la trabajadora: ' + (o.high ? 'alta' : 'baja') + '.');
      return K.outcome({ verdict: 'Ganó ' + K.money(o.my_payoff, v.unit), good: o.my_payoff >= v.p.base, line: line, cells: [['Su pago', K.money(o.my_payoff, v.unit)]] });
    }
  };
})();
