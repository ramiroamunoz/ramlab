/* RAM LAB · Elección bajo Riesgo (Holt y Laury, 2002) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function pct(k) { return k * 10 + ' %'; }

  window.RLGames.risk = {
    renderDecision: function (stage, v, submit) {
      var u = v.unit, r0 = v.rows[0];
      var f2 = function (x) { return Number(x).toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
      var head = '<div class="grid g2" style="gap:10px;margin:12px 0 6px">' +
        '<div class="card flat" style="padding:12px"><strong>Opción A</strong><div class="small muted">' + f2(r0.a[0]) + ' o ' + f2(r0.a[1]) + ' ' + RL.esc(u) + '</div></div>' +
        '<div class="card flat" style="padding:12px"><strong>Opción B</strong><div class="small muted">' + f2(r0.b[0]) + ' o ' + f2(r0.b[1]) + ' ' + RL.esc(u) + '</div></div></div>';
      var rows = v.rows.map(function (r) {
        return '<div class="row between" style="padding:9px 0;border-bottom:1px solid var(--rl-line);flex-wrap:nowrap">' +
          '<div style="min-width:0"><strong>Fila ' + r.k + '</strong><div class="small muted">Premio mayor: ' + pct(r.k) + ' de probabilidad</div></div>' +
          '<div class="row" style="gap:6px;flex-wrap:nowrap" role="radiogroup" aria-label="Fila ' + r.k + '">' +
          '<button type="button" class="btn ghost" data-row="' + r.k + '" data-v="A" style="min-width:52px">A</button>' +
          '<button type="button" class="btn ghost" data-row="' + r.k + '" data-v="B" style="min-width:52px">B</button></div></div>';
      }).join('');
      stage.innerHTML = K.card('<h2>Elija una opción en cada fila</h2>' +
        '<p class="muted small">Se pagará una fila sorteada al azar. En cada fila, ambas opciones tienen la misma probabilidad de premio mayor.</p>' + head + rows +
        '<p class="small muted" data-left style="margin:12px 0"></p>' +
        '<button class="btn primary block big" data-send disabled>Confirmar mis 10 elecciones</button>');
      var choice = {};
      var send = stage.querySelector('[data-send]');
      var left = stage.querySelector('[data-left]');
      function upd() {
        var missing = 10 - Object.keys(choice).length;
        send.disabled = missing > 0;
        left.textContent = missing ? 'Faltan ' + missing + ' fila(s).' : 'Todas las filas tienen una elección.';
      }
      stage.querySelectorAll('[data-row]').forEach(function (b) {
        b.addEventListener('click', function () {
          choice[b.dataset.row] = b.dataset.v;
          stage.querySelectorAll('[data-row="' + b.dataset.row + '"]').forEach(function (x) {
            x.className = 'btn ' + (x === b ? (x.dataset.v === 'A' ? 'navy' : 'primary') : 'ghost');
            x.setAttribute('aria-pressed', x === b ? 'true' : 'false');
          });
          upd();
        });
      });
      upd();
      send.addEventListener('click', function () {
        var out = [];
        for (var k = 1; k <= 10; k++) { out.push(choice[k]); }
        K.send(stage, submit, 'choices', { choices: out });
      });
    },
    renderWait: function () { return K.wait('', 'Sus elecciones fueron registradas.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: 'Fila sorteada: ' + o.row,
        good: o.high,
        line: 'Usted eligió la opción <strong>' + RL.esc(o.option) + '</strong>. El dado marcó ' + o.die + (o.high ? ' (≤ ' + o.row + '): premio mayor.' : ' (> ' + o.row + '): premio menor.'),
        cells: [['Usted gana', K.money(o.payoff, v.unit)]]
      });
    }
  };
})();
