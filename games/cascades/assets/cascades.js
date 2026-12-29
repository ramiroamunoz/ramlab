/* RAM LAB · Cascadas de información */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function ball(s) {
    return '<span style="display:inline-grid;place-items:center;width:52px;height:52px;border-radius:50%;font-size:1.4rem;font-weight:700;color:#fff;background:' +
      (s === 'a' ? 'var(--rl-navy)' : 'var(--rl-accent)') + '">' + s + '</span>';
  }

  function seq(list, n, mine) {
    var out = [];
    for (var i = 0; i < n; i++) {
      var v = list[i];
      out.push('<span class="tag' + (v ? '' : ' closed') + '" style="font-size:.85rem' + (i === mine - 1 ? ';outline:2px solid var(--rl-accent)' : '') + '">' + (i + 1) + '. ' + (v ? 'Urna ' + v : '…') + '</span>');
    }
    return '<div class="row" style="gap:6px;flex-wrap:wrap;margin-top:8px">' + out.join('') + '</div>';
  }

  window.RLGames.cascades = {
    renderDecision: function (stage, v, submit) {
      stage.innerHTML = K.card('<div class="row between"><div><div class="small muted">Su pista privada</div>' + ball(v.signal) + '</div>' +
        '<div class="small muted" style="text-align:right">Su turno: ' + v.position + ' de ' + v.n + '</div></div>' +
        '<p class="small muted" style="margin-top:10px">Urna A: ' + v.num + ' de ' + v.den + ' bolas «a». Urna B: ' + v.num + ' de ' + v.den + ' bolas «b».</p>' +
        '<h3 style="margin-top:12px">Predicciones anteriores</h3>' + (v.previous.length ? seq(v.previous, v.previous.length, 0) : '<p class="small muted">Usted es el primero en predecir.</p>') +
        '<h2 style="margin-top:16px">¿Qué urna cree que es?</h2>' +
        '<div class="choice"><button class="btn big navy" data-u="A">Urna A</button><button class="btn big primary" data-u="B">Urna B</button></div>');
      stage.querySelectorAll('[data-u]').forEach(function (b) {
        b.addEventListener('click', function () { K.send(stage, submit, 'guess', { urn: b.dataset.u }); });
      });
    },
    renderWait: function (v) {
      return K.card('<div class="row between"><div><div class="small muted">Su pista privada</div>' + ball(v.signal) + '</div>' +
        '<div class="small muted" style="text-align:right">Su turno: ' + v.position + ' de ' + v.n + '</div></div>' +
        '<p class="muted" style="margin-top:12px">' + (v.mine ? 'Predijo la urna ' + v.mine + '. Esperando al resto del grupo…' : 'Esperando su turno…') + '</p>' +
        seq((v.previous || []).concat(v.mine ? [v.mine] : []), v.n, v.position));
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        verdict: o.mine === o.urn ? 'Acertó: era la urna ' + o.urn : 'Era la urna ' + o.urn,
        good: o.mine === o.urn,
        line: 'Su pista fue «' + v.signal + '» y predijo la urna ' + o.mine + '. Secuencia del grupo:',
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 0)]],
        after: seq(o.sequence, o.sequence.length, v.position)
      });
    }
  };
})();
