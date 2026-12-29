/* RAM LAB · Diferenciación de productos (Hotelling) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  // Línea 0–100 con marcas de ubicación.
  function line(marks) {
    var dots = marks.map(function (m) {
      var x = 20 + m.x * 5.6;
      return '<circle cx="' + x + '" cy="30" r="8" fill="' + (m.me ? '#FF246C' : '#142B4F') + '" opacity=".9"></circle>' +
        '<text x="' + x + '" y="56" text-anchor="middle" font-size="12" fill="#303846">' + RL.esc(m.label) + '</text>';
    }).join('');
    var ticks = [0, 25, 50, 75, 100].map(function (t) {
      return '<text x="' + (20 + t * 5.6) + '" y="12" text-anchor="middle" font-size="11" fill="#6A7383">' + t + '</text>';
    }).join('');
    return '<svg viewBox="0 0 600 64" style="width:100%;height:auto;margin:6px 0" role="img" aria-label="Línea de preferencias">' +
      '<line x1="20" y1="30" x2="580" y2="30" stroke="#AFB5C0" stroke-width="3" stroke-linecap="round"></line>' + ticks + dots + '</svg>';
  }

  window.RLGames.hotelling = {
    renderDecision: function (stage, v, submit) {
      var start = v.last ? v.last.mine : 50;
      var prev = '';
      if (v.last) {
        var marks = [{ x: v.last.mine, me: true, label: 'Usted' }];
        (v.last.others || []).forEach(function (x) { marks.push({ x: x, me: false, label: String(x) }); });
        prev = '<p class="small muted">Ronda anterior: usted se ubicó en ' + v.last.mine + ' y atendió el ' + K.num(v.last.share) + ' % del mercado.</p>' + line(marks);
      }
      stage.innerHTML = K.card('<p>' + K.badge('Empresa ' + v.me) + '</p><h2>¿Dónde ubica su producto?</h2>' +
        '<p class="muted">Los consumidores compran a la empresa más cercana a su gusto. Hay ' + v.n + ' empresas en su mercado.</p>' + prev +
        K.picker({ min: 0, max: 100, value: start, label: 'Ubicación' }) +
        '<button class="btn primary block big" data-send>Confirmar</button>');
      var val = start;
      K.bindPicker(stage, { min: 0, max: 100, suffix: function () { return 'en la línea'; } }, function (x) { val = x; });
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'locate', { x: val }); });
    },
    renderWait: function () { return K.wait('', 'Su ubicación fue registrada. Esperando a las demás empresas…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var pic = o.firms ? line(o.firms.map(function (f) { return { x: f.x, me: f.me, label: (f.me ? 'Usted' : f.letter) + ' · ' + Math.round(f.share) + ' %' }; })) : '';
      return K.outcome({
        verdict: 'Ganó ' + K.money(o.my_payoff, v.unit), good: o.share >= 100 / v.n - 0.01,
        line: 'Se ubicó en ' + o.mine + ' y atendió el ' + K.num(o.share) + ' % del mercado.' + pic,
        cells: [['Su pago', K.money(o.my_payoff, v.unit)], ['Participación', K.num(o.share) + ' %']]
      });
    }
  };
})();
