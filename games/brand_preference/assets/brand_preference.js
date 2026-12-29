/* RAM LAB · Preferencia de marca (a ciegas y con marca) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.brand_preference = {
    renderDecision: function (stage, v, submit) {
      var blind = v.mode === 'blind';
      var ratings = v.labels.map(function () { return null; });
      var choice = null;
      var scale = [];
      for (var i = 1; i <= v.scale; i++) { scale.push(i); }
      stage.innerHTML = K.card(
        (v.within ? K.badge(blind ? 'Paso 1 de 2 · a ciegas' : 'Paso 2 de 2 · con marca') : K.badge(blind ? 'Evaluación a ciegas' : 'Evaluación con marca')) +
        '<h2 style="margin-top:12px">Califique cada producto</h2><p class="small muted">' + RL.esc(v.note) + '</p>' +
        v.labels.map(function (l, i) {
          return '<div style="margin:14px 0"><div class="row between"><strong>' + RL.esc(l) + '</strong><span class="small muted" data-show="' + i + '"></span></div>' +
            '<div style="display:grid;grid-template-columns:repeat(' + v.scale + ',minmax(0,1fr));gap:3px;margin-top:6px">' +
            scale.map(function (x) { return '<button type="button" class="btn ghost small" style="padding:0;min-width:0" data-r="' + i + '" data-v="' + x + '">' + x + '</button>'; }).join('') + '</div></div>';
        }).join('') +
        '<h3 style="margin-top:18px">¿Cuál prefiere?</h3><div class="row" style="gap:6px;flex-wrap:wrap">' +
        v.labels.map(function (l, i) { return '<button type="button" class="btn ghost" data-c="' + (i + 1) + '">' + RL.esc(l) + '</button>'; }).join('') + '</div>' +
        '<button class="btn primary block big" data-send style="margin-top:16px" disabled>Enviar evaluación</button>');
      var send = stage.querySelector('[data-send]');
      function upd() { send.disabled = choice === null || ratings.indexOf(null) >= 0; }
      stage.querySelectorAll('[data-r]').forEach(function (b) {
        b.addEventListener('click', function () {
          var i = +b.dataset.r;
          ratings[i] = +b.dataset.v;
          stage.querySelectorAll('[data-r="' + i + '"]').forEach(function (x) { x.className = 'btn small ' + (x === b ? 'navy' : 'ghost'); x.style.padding = '0'; x.style.minWidth = '0'; });
          upd();
        });
      });
      stage.querySelectorAll('[data-c]').forEach(function (b) {
        b.addEventListener('click', function () {
          choice = +b.dataset.c;
          stage.querySelectorAll('[data-c]').forEach(function (x) { x.className = 'btn ' + (x === b ? 'primary' : 'ghost'); });
          upd();
        });
      });
      send.addEventListener('click', function () { K.send(stage, submit, v.mode, { ratings: ratings, choice: choice }); });
    },
    renderWait: function () { return K.wait('', 'Evaluación registrada.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var rows = o.brands.map(function (b, i) {
        return '<tr><td>' + (o.blind ? 'Muestra ' + String.fromCharCode(65 + i) + ' = ' : '') + RL.esc(b) + '</td>' +
          (o.blind ? '<td class="num">' + o.blind.ratings[i] + '</td>' : '') + (o.branded ? '<td class="num">' + o.branded.ratings[i] + '</td>' : '') + '</tr>';
      }).join('');
      return K.outcome({
        verdict: 'Gracias por su evaluación', good: true,
        line: o.blind ? 'Las muestras correspondían a estas marcas:' : 'Sus calificaciones:',
        cells: [],
        after: '<div class="table-wrap" style="margin-top:8px"><table><thead><tr><th>Producto</th>' + (o.blind ? '<th class="num">A ciegas</th>' : '') + (o.branded ? '<th class="num">Con marca</th>' : '') + '</tr></thead><tbody>' + rows + '</tbody></table></div>'
      });
    }
  };
})();
