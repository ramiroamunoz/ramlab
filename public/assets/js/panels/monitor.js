/* RAM LAB · monitor de sesión para el docente (y vista de proyección) */
(function () {
  'use strict';
  var root = document.getElementById('monitor');
  if (!root) { return; }
  var RL = window.RL;
  var initialStatus = root.dataset.status;
  var labels = { running: 'En curso', finished: 'Terminada', aborted: 'Interrumpida', waiting: 'En espera' };
  var $ = function (sel) { return root.querySelectorAll(sel); };
  var set = function (sel, val) { $(sel).forEach(function (n) { n.textContent = val; }); };

  function tick() {
    RL.api('GET', root.dataset.url).then(function (r) {
      if (r.status !== 200 || !r.data.ok) { return; }
      var d = r.data;
      var humans = d.participants.filter(function (p) { return !p.bot; });
      set('[data-online]', humans.filter(function (p) { return p.online; }).length);
      set('[data-confirmed]', humans.filter(function (p) { return p.confirmed; }).length);
      set('[data-total]', humans.length);

      var chips = root.querySelector('[data-chips]');
      if (chips) {
        chips.innerHTML = d.participants.length ? d.participants.map(function (p) {
          return '<span class="pchip' + (p.bot ? ' bot' : '') + (!p.confirmed ? ' unconfirmed' : '') + '" title="' + RL.esc(p.status) + '">' +
            '<span class="dot' + (p.online ? ' on' : '') + '"></span>' + RL.esc(p.code) + '</span>';
        }).join('') : '<span class="muted small">Esperando participantes…</span>';
      }

      if (d.game) {
        var g = d.game;
        var box = root.querySelector('[data-gamebox]') || root.querySelector('[data-gameline]');
        if (box) { box.hidden = false; }
        set('[data-round]', g.round);
        set('[data-rounds]', g.rounds);
        set('[data-resolved]', g.groups_resolved);
        set('[data-groups]', g.groups_total);
        set('[data-decisions]', g.decisions);
        var st = root.querySelector('[data-gamestatus]');
        if (st) { st.textContent = labels[g.status] || g.status; st.className = 'tag ' + g.status; }
        var pr = root.querySelector('[data-progress]');
        if (pr) {
          var done = (g.round - 1 + (g.groups_total ? g.groups_resolved / g.groups_total : 0)) / g.rounds;
          pr.style.width = Math.min(100, Math.round(done * 100)) + '%';
        }
      }
      if (d.session.status !== initialStatus) {
        var hint = root.querySelector('[data-reload-hint]');
        if (hint) { hint.hidden = false; }
      }
    }).catch(function () { /* reintento en el próximo ciclo */ });
  }
  tick();
  setInterval(tick, 3000);
})();
