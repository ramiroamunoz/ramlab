/* RAM LAB · Loterías: Allais, aversión a la pérdida y Ellsberg */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function n(x) { return Number(x).toLocaleString('es-BO'); }
  function pct(p) { return (Math.round(p * 1000) / 10).toLocaleString('es-BO') + ' %'; }
  function lottery(o, u) {
    return o.outcomes.map(function (x) {
      return x[1] === 1 ? '<strong>' + n(x[0]) + ' ' + RL.esc(u) + '</strong> seguros' : n(x[0]) + ' ' + RL.esc(u) + ' con probabilidad ' + pct(x[1]);
    }).join('<br>');
  }
  var BTN = 'display:block;text-align:left;white-space:normal;height:auto;padding:12px;font-weight:400;width:100%';

  function itemHtml(it, i, v) {
    var body;
    if (v.task === 'loss') {
      var k = -it.A.outcomes[1][0];
      return '<div class="row between" style="padding:10px 0;border-bottom:1px solid var(--rl-line);flex-wrap:nowrap;gap:8px">' +
        '<div style="min-width:0"><strong>Lotería ' + (i + 1) + '</strong><div class="small muted">50 %: ganar 6 · 50 %: perder ' + k + '</div></div>' +
        '<div class="row" style="gap:6px;flex-wrap:nowrap"><button type="button" class="btn ghost small" data-it="' + it.id + '" data-v="A">Aceptar</button>' +
        '<button type="button" class="btn ghost small" data-it="' + it.id + '" data-v="B">Rechazar</button></div></div>';
    }
    if (v.task === 'ellsberg') {
      var ctx = { E1: 'Apuesta al <strong>rojo</strong>. ¿En qué urna prefiere apostar?', E2: 'Apuesta al <strong>negro</strong>. ¿En qué urna prefiere apostar?',
        E3: 'Urna de tres colores (30 rojas; 60 negras o amarillas). ¿A qué prefiere apostar?', E4: 'Urna de tres colores (30 rojas; 60 negras o amarillas). ¿A qué prefiere apostar?' }[it.id];
      body = '<p style="margin:4px 0 8px">' + ctx + '</p>' +
        '<div class="grid g2" style="gap:8px"><button type="button" class="btn ghost" style="' + BTN + '" data-it="' + it.id + '" data-v="A">' + RL.esc(it.A.label) + '</button>' +
        '<button type="button" class="btn ghost" style="' + BTN + '" data-it="' + it.id + '" data-v="B">' + RL.esc(it.B.label) + '</button></div>';
    } else {
      body = '<div class="grid g2" style="gap:8px;margin-top:6px"><button type="button" class="btn ghost" style="' + BTN + '" data-it="' + it.id + '" data-v="A"><strong>Opción ' + it.A.label + '</strong><br>' + lottery(it.A, v.unit) + '</button>' +
        '<button type="button" class="btn ghost" style="' + BTN + '" data-it="' + it.id + '" data-v="B"><strong>Opción ' + it.B.label + '</strong><br>' + lottery(it.B, v.unit) + '</button></div>';
    }
    return '<div style="padding:12px 0;border-bottom:1px solid var(--rl-line)"><strong>Situación ' + (i + 1) + '</strong>' + body + '</div>';
  }

  window.RLGames.lotteries = {
    renderDecision: function (stage, v, submit) {
      var title = { allais: 'Elija una opción en cada situación', loss: '¿Acepta o rechaza cada lotería?', ellsberg: 'Elija su apuesta en cada situación' }[v.task];
      stage.innerHTML = K.card('<h2>' + title + '</h2>' +
        '<p class="muted small">' + (v.pay ? 'Se jugará una elección sorteada al azar.' : 'Las elecciones son hipotéticas: imagine que los montos son reales.') + '</p>' +
        v.items.map(function (it, i) { return itemHtml(it, i, v); }).join('') +
        '<p class="small muted" data-left style="margin:12px 0"></p><button class="btn primary block big" data-send disabled>Confirmar</button>');
      var ch = {}, send = stage.querySelector('[data-send]'), left = stage.querySelector('[data-left]');
      function upd() {
        var miss = v.items.length - Object.keys(ch).length;
        send.disabled = miss > 0;
        left.textContent = miss ? 'Faltan ' + miss + ' elección(es).' : 'Todas las elecciones están hechas.';
      }
      stage.querySelectorAll('[data-it]').forEach(function (b) {
        b.addEventListener('click', function () {
          ch[b.dataset.it] = b.dataset.v;
          stage.querySelectorAll('[data-it="' + b.dataset.it + '"]').forEach(function (x) {
            x.classList.toggle('navy', x === b); x.classList.toggle('ghost', x !== b); x.setAttribute('aria-pressed', x === b ? 'true' : 'false');
          });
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
      if (!o.pay) { return K.outcome({ verdict: 'Gracias por responder', good: true, line: 'El docente mostrará los resultados del grupo y explicará el experimento.', cells: [] }); }
      var COL = { red: 'roja', black: 'negra', yellow: 'amarilla' };
      var line = 'Se sorteó la situación ' + RL.esc(o.item.replace(/^\D/, '')) + ', en la que usted eligió «' + RL.esc(o.option) + '». ' +
        (o.ball ? 'Salió una bolilla ' + COL[o.ball] + '. ' : '') + 'Resultado: ' + n(o.result) + '.';
      return K.outcome({ verdict: 'Ganó ' + K.money(o.my_payoff, v.unit), good: o.result > 0, line: line, cells: [['Su pago', K.money(o.my_payoff, v.unit)]] });
    }
  };
})();
