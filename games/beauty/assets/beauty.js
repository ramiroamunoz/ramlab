/* RAM LAB · Concurso de Belleza (p-medio) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function strip(all, upper, target, mine) {
    // Línea de 0 a máximo con las elecciones (anónimas), el objetivo y la propia.
    var pos = function (x) { return (x / upper * 100).toFixed(2) + '%'; };
    var dots = all.map(function (x) { return '<span style="position:absolute;left:' + pos(x) + ';top:10px;width:8px;height:8px;margin-left:-4px;border-radius:50%;background:#AFB5C0"></span>'; }).join('');
    return '<div style="position:relative;height:46px;margin:18px 6px 4px;border-bottom:2px solid #DDE2EA">' + dots +
      '<span title="Objetivo" style="position:absolute;left:' + pos(target) + ';top:0;bottom:-2px;width:3px;margin-left:-1px;background:var(--rl-accent)"></span>' +
      '<span title="Su número" style="position:absolute;left:' + pos(mine) + ';top:6px;width:14px;height:14px;margin-left:-7px;border-radius:50%;border:3px solid var(--rl-navy);background:#fff"></span></div>' +
      '<div class="row between small muted"><span>0</span><span>' + upper + '</span></div>' +
      '<p class="small muted" style="margin-top:6px"><span style="color:var(--rl-accent)">▍</span> objetivo · <span style="color:var(--rl-navy)">◯</span> su número · ● otras elecciones</p>';
  }

  window.RLGames.beauty = {
    renderDecision: function (stage, v, submit) {
      var val = Math.round(v.upper / 2);
      var stat = v.statistic === 'median' ? 'la mediana' : 'el promedio';
      stage.innerHTML = K.card('<h2>Elija un número entre 0 y ' + v.upper + '</h2>' +
        '<p class="muted">Gana quien más se acerque a <strong>' + RL.esc(v.p) + ' de ' + stat + '</strong> de los números del grupo (' + v.n + ' integrantes).</p>' +
        K.picker({ min: 0, max: v.upper, step: 1, value: val, label: 'Número' }) +
        '<button class="btn primary block big" data-send style="margin-top:8px">Confirmar número</button>');
      K.bindPicker(stage, { min: 0, max: v.upper, step: 1 }, function (x) { val = x; });
      stage.querySelector('[data-send]').addEventListener('click', function () { K.send(stage, submit, 'guess', { value: val }); });
    },
    renderWait: function (v) { return K.wait('', 'Eligió ' + v.mine + '. Esperando a los demás integrantes…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: o.won ? (o.winners > 1 ? 'Ganó (empate entre ' + o.winners + ')' : '¡Ganó esta ronda!') : 'No ganó esta ronda',
        good: o.won,
        line: (v.statistic === 'median' ? 'Mediana' : 'Promedio') + ': ' + K.num(o.stat) + ' · Objetivo: <strong>' + K.num(o.target) + '</strong> · Número ganador: ' + o.winning.join(', '),
        cells: [['Su número', String(o.mine)], ['Distancia al objetivo', K.num(o.distance)]],
        after: strip(o.all, v.upper, o.target, o.mine) + (o.won ? '<p style="margin:10px 0 0"><strong>Gana ' + K.money(o.prize_each, v.unit) + '</strong></p>' : '')
      });
    }
  };
})();
