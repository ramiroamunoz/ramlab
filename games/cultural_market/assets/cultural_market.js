/* RAM LAB · Mercado cultural artificial (Salganik, Dodds y Watts, 2006) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function countLabel(n) { return n + ' apoyo' + (n === 1 ? '' : 's'); }

  window.RLGames.cultural_market = {
    renderDecision: function (stage, v, submit) {
      if (v.pending.indexOf('choose') < 0) { return; }
      var chosen = {}, opened = {};
      stage.innerHTML = K.card('<h2>¿Qué ideas apoyaría?</h2><p class="muted">Lea las ideas de emprendimiento y apoye <strong>hasta ' + v.max + '</strong>: las que le gustaría ver funcionando en la ciudad. Toque el nombre para ver la descripción.' +
        (v.influence ? ' Junto a cada idea verá cuántas personas de su grupo ya la apoyaron.' : '') + '</p>' +
        '<div data-list>' + v.items.map(function (it) {
          return '<div class="cm-item" data-item="' + it.code + '" style="border-top:1px solid var(--rl-line,#e3e6ec);padding:10px 0;display:grid;grid-template-columns:1fr auto;gap:8px;align-items:center">' +
            '<div><button type="button" class="linklike" data-open="' + it.code + '" style="background:none;border:0;padding:0;font:inherit;font-weight:600;color:var(--rl-navy,#142B4F);text-align:left;cursor:pointer">' + RL.esc(it.name) + '</button>' +
            (v.influence ? ' <span class="muted small" data-count="' + it.code + '">· ' + countLabel(v.counts[it.code]) + '</span>' : '') +
            '<p class="small muted" data-pitch="' + it.code + '" hidden style="margin:4px 0 0">' + RL.esc(it.pitch) + '</p></div>' +
            '<button type="button" class="btn ghost" data-support="' + it.code + '" style="min-width:92px">Apoyar</button></div>';
        }).join('') + '</div>' +
        '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><p class="small muted" data-n>0 de ' + v.max + ' apoyos usados</p>' +
        '<button class="btn primary block big" data-send>Confirmar mis apoyos</button>');
      var nEl = stage.querySelector('[data-n]'), err = stage.querySelector('[data-err]');
      stage.querySelectorAll('[data-open]').forEach(function (b) {
        b.addEventListener('click', function () { var p = stage.querySelector('[data-pitch="' + b.dataset.open + '"]'); p.hidden = !p.hidden; opened[b.dataset.open] = true; });
      });
      stage.querySelectorAll('[data-support]').forEach(function (b) {
        b.addEventListener('click', function () {
          var c = b.dataset.support, n = Object.keys(chosen).length;
          if (chosen[c]) { delete chosen[c]; b.className = 'btn ghost'; b.textContent = 'Apoyar'; }
          else if (n >= v.max) { err.textContent = 'Ya usó sus ' + v.max + ' apoyos: quite uno para cambiarlo.'; return; }
          else { chosen[c] = true; b.className = 'btn primary'; b.textContent = 'Apoyada'; }
          err.textContent = '';
          nEl.textContent = Object.keys(chosen).length + ' de ' + v.max + ' apoyos usados';
        });
      });
      stage.querySelector('[data-send]').addEventListener('click', function () {
        var sel = Object.keys(chosen);
        if (!sel.length) { err.textContent = 'Apoye al menos una idea.'; return; }
        K.send(stage, submit, 'choose', { supports: sel, opened: Object.keys(opened) });
      });
    },
    // Los apoyos de los demás se actualizan en su lugar, sin reordenar ni borrar lo que la persona eligió.
    updateDecision: function (stage, v, submit, phase) {
      if (phase !== 'decide' || !stage.querySelector('[data-list]')) { return false; }
      if (v.influence) {
        Object.keys(v.counts).forEach(function (c) { var el = stage.querySelector('[data-count="' + c + '"]'); if (el) { el.textContent = '· ' + countLabel(v.counts[c]); } });
      }
      return true;
    },
    renderWait: function () { return K.wait('', 'Sus apoyos quedaron registrados. Esperando al resto del grupo…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: 'Ideas más apoyadas en su grupo', good: true,
        line: o.top.map(function (t, i) { return (i + 1) + '. ' + RL.esc(t[0]) + ' (' + t[1] + ')'; }).join(' · ') + '. Usted apoyó: ' + o.mine.map(RL.esc).join(', ') + '.',
        cells: [['Desigualdad del éxito (Gini)', o.gini === null ? '—' : RL.fmt(o.gini, 2)]]
      });
    }
  };
})();
