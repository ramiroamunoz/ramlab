/* RAM LAB · Concurso de Tullock */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.contest = {
    renderDecision: function (stage, v, submit) {
      var u = RL.esc(v.unit);
      stage.innerHTML = K.card('<h2>¿Cuánto gasta en la disputa?</h2><p class="muted">Premio: ' + v.V + ' ' + u + '. Dispone de ' + v.E + ' ' + u + '. Lo gastado se pierde, gane o no.</p>' +
        '<label class="field"><span>Gasto (0 a ' + v.E + ')</span><input type="number" min="0" max="' + v.E + '" step="1" inputmode="numeric" data-bid style="max-width:160px"></label>' +
        '<p class="small muted" data-prev></p><p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Confirmar</button>');
      var inp = stage.querySelector('[data-bid]'), prev = stage.querySelector('[data-prev]');
      inp.addEventListener('input', function () {
        var b = +inp.value;
        prev.textContent = inp.value === '' ? '' : 'Si gana: ' + K.num(v.E - b + v.V, 0) + ' ' + v.unit + '. Si pierde: ' + K.num(v.E - b, 0) + '.';
      });
      stage.querySelector('[data-send]').addEventListener('click', function () {
        var b = inp.value;
        if (b === '' || +b < 0 || +b > v.E || +b % 1) { stage.querySelector('[data-err]').textContent = 'Indique un número entero entre 0 y ' + v.E + '.'; return; }
        K.send(stage, submit, 'bid', { amount: +b });
      });
    },
    renderWait: function () { return K.wait('', 'Gasto registrado. Esperando al resto…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = 'Usted gastó ' + o.mine + '; los demás gastaron ' + o.others.join(', ') + '. Gasto total: ' + o.total + '. Su probabilidad de ganar era ' + K.num(o.prob, 1) + ' %.';
      return K.outcome({ verdict: o.won ? 'Ganó el premio' : 'No ganó el premio', good: o.won, line: line, cells: [['Su pago', K.money(o.my_payoff, v.unit, 0)]] });
    }
  };
})();
