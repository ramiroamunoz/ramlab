/* RAM LAB · Efecto compromiso */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function n(x) { return Number(x).toLocaleString('es-BO'); }
  var BTN = 'display:block;text-align:left;white-space:normal;height:auto;padding:12px;font-weight:400;width:100%';

  window.RLGames.compromise = {
    renderDecision: function (stage, v, submit) {
      var cur = RL.esc(v.currency);
      var html = v.sets.map(function (s, i) {
        var opts = s.options.map(function (o, j) {
          return '<button type="button" class="btn ghost" style="' + BTN + '" data-set="' + s.key + '" data-opt="' + o.key + '"><strong>Opción ' + (j + 1) + '</strong><br>' +
            RL.esc(s.p) + ': ' + n(o.price) + ' ' + cur + '<br>' + RL.esc(s.q) + ': ' + n(o.q) + ' ' + RL.esc(s.qu) + '</button>';
        }).join('');
        return '<div style="padding:12px 0;border-bottom:1px solid var(--rl-line)"><h3 style="margin:0 0 8px">' + (i + 1) + '. ' + RL.esc(s.name) + '</h3>' +
          '<div class="grid" style="gap:8px;grid-template-columns:repeat(auto-fit,minmax(200px,1fr))">' + opts + '</div></div>';
      }).join('');
      stage.innerHTML = K.card('<h2>¿Qué opción elegiría?</h2>' + html + '<p class="small muted" data-left style="margin:12px 0"></p><button class="btn primary block big" data-send disabled>Confirmar</button>');
      var ch = {}, send = stage.querySelector('[data-send]'), left = stage.querySelector('[data-left]');
      function upd() {
        var miss = v.sets.length - Object.keys(ch).length;
        send.disabled = miss > 0;
        left.textContent = miss ? 'Falta elegir en ' + miss + ' producto(s).' : 'Eligió en todos los productos.';
      }
      stage.querySelectorAll('[data-set]').forEach(function (b) {
        b.addEventListener('click', function () {
          ch[b.dataset.set] = b.dataset.opt;
          stage.querySelectorAll('[data-set="' + b.dataset.set + '"]').forEach(function (x) { x.classList.toggle('navy', x === b); x.classList.toggle('ghost', x !== b); });
          upd();
        });
      });
      upd();
      send.addEventListener('click', function () { K.send(stage, submit, 'choices', { choices: ch }); });
    },
    renderWait: function () { return K.wait('', 'Sus elecciones fueron registradas.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({ verdict: 'Gracias por responder', good: true, line: 'El docente mostrará los resultados del grupo y explicará el experimento.', cells: [] });
    }
  };
})();
