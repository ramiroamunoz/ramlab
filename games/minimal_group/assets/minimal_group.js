/* RAM LAB · Identidad grupal (grupo mínimo) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var COLORS = ['#142B4F', '#FF246C', '#6B4FBB', '#E8A33D', '#9E005D', '#2D518B'];

  function rng(seed) {
    var s = seed >>> 0 || 1;
    return function () { s ^= s << 13; s ^= s >>> 17; s ^= s << 5; return ((s >>> 0) % 10000) / 10000; };
  }

  /** Composición abstracta original: geométrica (rectángulos y triángulos) u orgánica (curvas y círculos). */
  function art(style, seed) {
    var r = rng(seed), parts = ['<rect width="160" height="120" fill="#F3F5F8"/>'];
    for (var i = 0; i < 7; i++) {
      var c = COLORS[Math.floor(r() * COLORS.length)], x = r() * 140, y = r() * 100, w = 15 + r() * 55, h = 15 + r() * 45, o = (0.55 + r() * 0.4).toFixed(2);
      if (style === 'g') {
        parts.push(r() < 0.5
          ? '<rect x="' + x.toFixed(1) + '" y="' + y.toFixed(1) + '" width="' + w.toFixed(1) + '" height="' + h.toFixed(1) + '" fill="' + c + '" opacity="' + o + '"/>'
          : '<polygon points="' + x.toFixed(1) + ',' + (y + h).toFixed(1) + ' ' + (x + w).toFixed(1) + ',' + (y + h).toFixed(1) + ' ' + (x + w / 2).toFixed(1) + ',' + y.toFixed(1) + '" fill="' + c + '" opacity="' + o + '"/>');
      } else {
        parts.push(r() < 0.5
          ? '<circle cx="' + x.toFixed(1) + '" cy="' + y.toFixed(1) + '" r="' + (w / 2.5).toFixed(1) + '" fill="' + c + '" opacity="' + o + '"/>'
          : '<path d="M' + x.toFixed(1) + ' ' + y.toFixed(1) + ' C ' + (x + w).toFixed(1) + ' ' + (y - h).toFixed(1) + ', ' + (x + w).toFixed(1) + ' ' + (y + 2 * h).toFixed(1) + ', ' + (x + 2 * w).toFixed(1) + ' ' + (y + h / 2).toFixed(1) + '" stroke="' + c + '" stroke-width="' + (4 + r() * 8).toFixed(1) + '" fill="none" stroke-linecap="round" opacity="' + o + '"/>');
      }
    }
    return '<svg viewBox="0 0 160 120" width="100%" style="display:block;border-radius:8px">' + parts.join('') + '</svg>';
  }

  window.RLGames.minimal_group = {
    renderDecision: function (stage, v, submit) {
      if (v.pending.indexOf('prefs') >= 0) {
        var r = rng(v.seed + 7), prefs = [], html = '';
        for (var i = 0; i < v.pairs; i++) {
          var gLeft = r() < 0.5;
          var a = art(gLeft ? 'g' : 'o', v.seed * 31 + i * 2 + 1), b = art(gLeft ? 'o' : 'g', v.seed * 31 + i * 2 + 2);
          prefs.push(null);
          html += '<div style="margin:12px 0"><div class="small muted">Par ' + (i + 1) + ' de ' + v.pairs + '</div><div class="grid g2" style="gap:8px;grid-template-columns:1fr 1fr">' +
            '<button type="button" class="btn ghost" style="padding:4px;height:auto" data-p="' + i + '" data-s="' + (gLeft ? 'g' : 'o') + '">' + a + '</button>' +
            '<button type="button" class="btn ghost" style="padding:4px;height:auto" data-p="' + i + '" data-s="' + (gLeft ? 'o' : 'g') + '">' + b + '</button></div></div>';
        }
        stage.innerHTML = K.card('<h2>¿Qué imagen le gusta más?</h2><p class="small muted">Elija una imagen en cada par.</p>' + html +
          '<button class="btn primary block big" data-send disabled>Enviar mis preferencias</button>');
        var send = stage.querySelector('[data-send]');
        stage.querySelectorAll('[data-p]').forEach(function (bt) {
          bt.addEventListener('click', function () {
            prefs[+bt.dataset.p] = bt.dataset.s;
            stage.querySelectorAll('[data-p="' + bt.dataset.p + '"]').forEach(function (x) { x.style.outline = x === bt ? '3px solid var(--rl-accent)' : 'none'; });
            send.disabled = prefs.indexOf(null) >= 0;
          });
        });
        send.addEventListener('click', function () { K.send(stage, submit, 'prefs', { prefs: prefs }); });
        return;
      }
      var shares = v.tasks.map(function () { return v.pot / 2; });
      var gname = v.my_group === 'G' ? 'Geométrico' : 'Orgánico';
      stage.innerHTML = K.card(K.badge('Usted: n.º ' + v.my_id + ' del grupo ' + gname) +
        '<p class="small muted" style="margin-top:10px">Grupo Geométrico: ' + v.sizes.G + ' personas · Grupo Orgánico: ' + v.sizes.O + ' personas.</p>' +
        '<h2>Reparta ' + v.pot + ' ' + RL.esc(v.unit) + ' en cada decisión</h2>' +
        v.tasks.map(function (t, i) {
          return '<div style="margin:14px 0;padding-top:10px;border-top:1px solid var(--rl-line)"><div class="small muted">Decisión ' + (i + 1) + '</div>' +
            '<input type="range" min="0" max="' + v.pot + '" step="1" value="' + (v.pot / 2) + '" data-t="' + i + '" style="width:100%">' +
            '<div class="row between small" style="flex-wrap:nowrap;gap:8px"><span><strong data-a="' + i + '">' + (v.pot / 2) + '</strong> para ' + RL.esc(t[0]) + '</span>' +
            '<span style="text-align:right"><strong data-b="' + i + '">' + (v.pot / 2) + '</strong> para ' + RL.esc(t[1]) + '</span></div></div>';
        }).join('') + '<button class="btn primary block big" data-send>Confirmar repartos</button>');
      stage.querySelectorAll('input[data-t]').forEach(function (inp) {
        inp.addEventListener('input', function () {
          var i = +inp.dataset.t; shares[i] = +inp.value;
          stage.querySelector('[data-a="' + i + '"]').textContent = inp.value;
          stage.querySelector('[data-b="' + i + '"]').textContent = v.pot - inp.value;
        });
      });
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'alloc', { shares: shares }); });
    },
    renderWait: function (v) {
      return K.wait(v.my_group ? 'Grupo ' + (v.my_group === 'G' ? 'Geométrico' : 'Orgánico') : '', v.stage === 'prefs' ? 'Preferencias registradas. Esperando que todos terminen para formar los grupos…' : 'Repartos registrados. Esperando a los demás…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({ badge: 'Grupo ' + (v.my_group === 'G' ? 'Geométrico' : 'Orgánico'), verdict: 'Repartos completos', good: true,
        line: 'Los demás le asignaron en total:', cells: [['Usted recibe', K.money(o.received, v.unit, 0)]] });
    }
  };
})();
