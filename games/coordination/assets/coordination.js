/* RAM LAB · Coordinación de esfuerzo mínimo */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function payTable(v, highlight) {
    var head = '<tr><th>Usted \\ Mín.</th>' + [7, 6, 5, 4, 3, 2, 1].map(function (m) { return '<th class="num">' + m + '</th>'; }).join('') + '</tr>';
    var body = v.table.map(function (r) {
      return '<tr' + (r.own === highlight ? ' style="background:#FFF0F5"' : '') + '><th>' + r.own + '</th>' + r.pay.map(function (x) {
        return '<td class="num">' + (x === null ? '—' : x) + '</td>';
      }).join('') + '</tr>';
    }).join('');
    return '<div class="table-wrap"><table class="small compact"><thead>' + head + '</thead><tbody>' + body + '</tbody></table></div>';
  }

  window.RLGames.coordination = {
    renderDecision: function (stage, v, submit) {
      var btns = [1, 2, 3, 4, 5, 6, 7].map(function (e) { return '<button class="btn ghost big" data-e="' + e + '" style="min-width:0;padding:0">' + e + '</button>'; }).join('');
      stage.innerHTML = K.card(K.badge('Integrante ' + v.me) +
        '<h2 style="margin-top:12px">Elija su nivel de esfuerzo</h2>' +
        (v.last_min ? '<p class="muted">En la ronda anterior, el mínimo de su grupo fue <strong>' + v.last_min + '</strong>.</p>' : '<p class="muted">Su grupo tiene ' + v.n + ' integrantes.</p>') +
        '<div style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:4px;margin:14px 0">' + btns + '</div>' +
        '<button class="btn primary block big" data-send disabled>Elija un nivel</button>' +
        '<p class="small muted" style="margin-top:14px">Ganancias según su esfuerzo (filas) y el mínimo del grupo (columnas), en ' + RL.esc(v.unit) + ':</p>' + payTable(v));
      var chosen = null, send = stage.querySelector('[data-send]');
      stage.querySelectorAll('[data-e]').forEach(function (b) {
        b.addEventListener('click', function () {
          chosen = parseInt(b.dataset.e, 10);
          stage.querySelectorAll('[data-e]').forEach(function (x) { x.className = 'btn big ' + (x === b ? 'navy' : 'ghost'); x.style.padding = '0'; });
          send.disabled = false;
          send.textContent = 'Confirmar esfuerzo ' + chosen;
        });
      });
      send.addEventListener('click', function () { K.send(stage, submit, 'effort', { level: chosen }); });
    },
    renderWait: function (v) { return K.wait('Integrante ' + v.me, 'Eligió ' + v.mine + '. Esperando a los demás integrantes…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        badge: 'Integrante ' + v.me,
        verdict: 'Mínimo del grupo: ' + o.min,
        good: o.min >= o.mine,
        line: 'Usted eligió ' + o.mine + '.' + (o.mine > o.min ? ' Su esfuerzo superó el mínimo, por lo que pagó un costo sin beneficio adicional.' : ''),
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 0)]],
        after: o.efforts ? K.members('Esfuerzos del grupo', o.efforts.map(function (e) { return [e.letter, e.level, e.me]; }), 'Esfuerzo') : ''
      });
    }
  };
})();
