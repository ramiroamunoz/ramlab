/* RAM LAB · Descuento temporal y sesgo del presente */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function n(x) { return Number(x).toLocaleString('es-BO'); }

  function listHtml(key, L, v, title) {
    var rows = L.rows.map(function (r, i) {
      return '<div class="row between" style="padding:8px 0;border-bottom:1px solid var(--rl-line);flex-wrap:nowrap;gap:6px">' +
        '<span class="small muted" style="min-width:22px">' + (i + 1) + '</span>' +
        '<button type="button" class="btn ghost small" style="flex:1;white-space:normal;height:auto" data-l="' + key + '" data-i="' + i + '" data-v="E">' + n(v.amount) + ' ' + RL.esc(v.unit) + '</button>' +
        '<button type="button" class="btn ghost small" style="flex:1;white-space:normal;height:auto" data-l="' + key + '" data-i="' + i + '" data-v="L">' + n(r.later) + ' ' + RL.esc(v.unit) + '</button></div>';
    }).join('');
    return '<h3 style="margin-top:14px">' + title + '</h3>' +
      '<div class="row between small muted" style="flex-wrap:nowrap;gap:6px;padding:0 0 4px 28px"><span style="flex:1">' + RL.esc(L.early) + '</span><span style="flex:1">' + RL.esc(L.late) + '</span></div>' + rows;
  }

  window.RLGames.discounting = {
    renderDecision: function (stage, v, submit) {
      var keys = Object.keys(v.lists);
      stage.innerHTML = K.card('<h2>¿Antes o después?</h2><p class="muted small">Elija una opción en cada fila. Las elecciones son hipotéticas.</p>' +
        keys.map(function (k, i) { return listHtml(k, v.lists[k], v, keys.length > 1 ? 'Lista ' + (i + 1) : 'Lista de elecciones'); }).join('') +
        '<p class="small muted" data-left style="margin:12px 0"></p><button class="btn primary block big" data-send disabled>Confirmar</button>');
      var ch = {}, total = 0, send = stage.querySelector('[data-send]'), left = stage.querySelector('[data-left]');
      keys.forEach(function (k) { ch[k] = []; total += v.lists[k].rows.length; });
      function upd() {
        var done = 0;
        keys.forEach(function (k) { done += ch[k].filter(function (x) { return x; }).length; });
        send.disabled = done < total;
        left.textContent = done < total ? 'Faltan ' + (total - done) + ' fila(s).' : 'Todas las filas tienen una elección.';
      }
      stage.querySelectorAll('[data-l]').forEach(function (b) {
        b.addEventListener('click', function () {
          ch[b.dataset.l][+b.dataset.i] = b.dataset.v;
          stage.querySelectorAll('[data-l="' + b.dataset.l + '"][data-i="' + b.dataset.i + '"]').forEach(function (x) {
            x.classList.toggle('navy', x === b); x.classList.toggle('ghost', x !== b);
          });
          upd();
        });
      });
      upd();
      send.addEventListener('click', function () { K.send(stage, submit, 'choices', ch); });
    },
    renderWait: function () { return K.wait('', 'Sus elecciones fueron registradas.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = o.never ? 'No eligió esperar en ninguna fila: prefirió el monto cercano incluso frente al doble.'
        : 'Pasó a esperar cuando el monto posterior era cerca de ' + Math.round((o.factor - 1) * 100) + ' % mayor.';
      if (o.future !== undefined && o.future !== null) { line += ' En la lista con espera previa le bastó cerca de ' + Math.round((o.future - 1) * 100) + ' %.'; }
      return K.outcome({ verdict: 'Gracias por responder', good: true, line: line + ' El docente explicará qué revelan estas elecciones.', cells: [] });
    }
  };
})();
