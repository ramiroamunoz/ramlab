/* RAM LAB · Conformidad social (paradigma de Asch) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function linesSvg(t) {
    var W = 320, H = 210, maxL = Math.max.apply(null, t.lines.concat([t.std]));
    var scale = 170 / Math.max(maxL, 1);
    var base = 190, x0 = 40, gap = 70;
    var parts = ['<line x1="' + x0 + '" y1="' + base + '" x2="' + x0 + '" y2="' + (base - t.std * scale) + '" stroke="#142B4F" stroke-width="7" stroke-linecap="round"/>',
      '<text x="' + x0 + '" y="' + (base + 18) + '" text-anchor="middle" font-size="12" fill="#6A7383">Referencia</text>',
      '<line x1="' + (x0 + 40) + '" y1="20" x2="' + (x0 + 40) + '" y2="' + (base + 4) + '" stroke="#E6EAF0" stroke-width="1"/>'];
    t.lines.forEach(function (L, i) {
      var x = x0 + 100 + i * gap;
      parts.push('<line x1="' + x + '" y1="' + base + '" x2="' + x + '" y2="' + (base - L * scale) + '" stroke="#303846" stroke-width="7" stroke-linecap="round"/>');
      parts.push('<text x="' + x + '" y="' + (base + 18) + '" text-anchor="middle" font-size="14" font-weight="700" fill="#142B4F">' + (i + 1) + '</text>');
    });
    return '<svg viewBox="0 0 ' + W + ' ' + H + '" width="100%" style="max-width:420px;display:block;margin:8px auto">' + parts.join('') + '</svg>';
  }

  window.RLGames.conformity = {
    renderDecision: function (stage, v, submit) {
      var t = v.trial;
      var others = '';
      if (v.group && t.majority !== undefined) {
        var tags = [];
        for (var i = 0; i < v.majority_n; i++) {
          tags.push('<span class="tag">Integrante ' + String.fromCharCode(65 + i) + ': línea ' + (t.majority + 1) + '</span>');
        }
        others = '<div class="small muted" style="margin-top:6px">Respuestas de los demás integrantes:</div><div class="row" style="gap:6px;flex-wrap:wrap;margin-top:6px" data-others>' + tags.join('') + '</div>';
      }
      stage.innerHTML = K.card('<div class="row between"><strong>Ensayo ' + t.no + ' de ' + v.n + '</strong></div>' + linesSvg(t) + others +
        '<h3 style="margin-top:14px">¿Qué línea (1, 2 o 3) mide lo mismo que la de referencia?</h3>' +
        '<div class="grid g3" style="gap:8px;grid-template-columns:repeat(3,minmax(0,1fr))">' +
        [0, 1, 2].map(function (i) { return '<button class="btn big ghost" data-c="' + i + '" aria-label="Línea ' + (i + 1) + '">' + (i + 1) + '</button>'; }).join('') + '</div>');
      stage.querySelectorAll('[data-c]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, v.pending[0], { choice: +b.dataset.c }); });
      });
    },
    renderWait: function () { return K.wait('', 'Respuestas registradas.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({ verdict: 'Tarea terminada', good: true, line: 'Gracias por participar. Al final de la partida verá una explicación del experimento.', cells: [] });
    }
  };
})();
