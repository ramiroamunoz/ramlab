/* RAM LAB · Negociación legislativa */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function allocTable(v, alloc, proposer) {
    return '<div class="table-wrap" style="margin-top:10px"><table><thead><tr><th>Integrante</th><th class="num">Recibe</th></tr></thead><tbody>' +
      v.letters.map(function (l) {
        return '<tr' + (l === v.me ? ' style="font-weight:700"' : '') + '><td>' + l + (l === v.me ? ' (usted)' : '') + (l === proposer ? ' · propone' : '') + '</td><td class="num">' + alloc[l] + '</td></tr>';
      }).join('') + '</tbody></table></div>';
  }

  function history(v) {
    var done = v.history.filter(function (h) { return h.complete; });
    if (!done.length) { return ''; }
    return '<details class="small" style="margin-top:12px"><summary>Votaciones anteriores (' + done.length + ')</summary>' + done.map(function (h) {
      return '<p style="margin:8px 0 2px"><strong>Votación ' + h.k + '</strong>: propuso ' + h.proposer + '; ' + h.yes + ' voto(s) a favor.</p>' + allocTable(v, h.alloc, h.proposer);
    }).join('') + '</details>';
  }

  window.RLGames.legislative = {
    renderDecision: function (stage, v, submit) {
      var u = RL.esc(v.unit);
      if (v.pending.indexOf('propose' + v.k) >= 0) {
        stage.innerHTML = K.card(K.badge('Integrante ' + v.me) + '<h2 style="margin-top:12px">Votación ' + v.k + ' de ' + v.max + ': usted propone</h2>' +
          '<p class="muted">Reparta ' + v.budget + ' ' + u + '. Se necesitan ' + (Math.floor(v.n / 2) + 1) + ' votos a favor.</p>' +
          '<div class="table-wrap"><table><tbody>' + v.letters.map(function (l) {
            return '<tr><td>' + l + (l === v.me ? ' (usted)' : '') + '</td><td class="num"><input type="number" min="0" max="' + v.budget + '" value="' + (l === v.me ? v.budget : 0) + '" data-l="' + l + '" style="max-width:110px"></td></tr>';
          }).join('') + '</tbody></table></div><p class="small" data-sum></p><button class="btn primary block big" data-send>Enviar propuesta</button>' + history(v));
        var inputs = stage.querySelectorAll('[data-l]');
        var sumBox = stage.querySelector('[data-sum]');
        var send = stage.querySelector('[data-send]');
        function check() {
          var s = 0; inputs.forEach(function (i) { s += parseInt(i.value || '0', 10); });
          sumBox.textContent = 'Asignado: ' + s + ' de ' + v.budget + (s === v.budget ? '' : ' (debe sumar exactamente ' + v.budget + ')');
          send.disabled = s !== v.budget;
        }
        inputs.forEach(function (i) { i.addEventListener('input', check); });
        check();
        send.addEventListener('click', function () {
          var alloc = {}; inputs.forEach(function (i) { alloc[i.dataset.l] = parseInt(i.value || '0', 10); });
          K.send(stage, submit, 'propose' + v.k, { alloc: alloc });
        });
        return;
      }
      if (v.pending.indexOf('vote' + v.k) >= 0) {
        stage.innerHTML = K.card(K.badge('Integrante ' + v.me) + '<h2 style="margin-top:12px">Votación ' + v.k + ' de ' + v.max + '</h2>' +
          '<p class="muted">Propuesta de ' + v.proposal.proposer + ' para repartir ' + v.budget + ' ' + u + '. ' + (v.k < v.max ? 'Si se rechaza, se sortea otra persona' + (v.next_budget < v.budget ? ' y el presupuesto baja a ' + v.next_budget : '') + '.' : 'Es la última votación: si se rechaza, todos reciben cero.') + '</p>' +
          allocTable(v, v.proposal.alloc, v.proposal.proposer) +
          '<div class="choice" style="margin:14px 0"><button class="btn big ghost" data-y="0">En contra</button><button class="btn big primary" data-y="1">A favor</button></div>' + history(v));
        stage.querySelectorAll('[data-y]').forEach(function (b) {
          b.addEventListener('click', function () { K.send(stage, submit, 'vote' + v.k, { yes: b.dataset.y === '1' }); });
        });
      }
    },
    renderWait: function (v) {
      return K.wait('Integrante ' + v.me, v.stage === 'propose' ? 'Votación ' + v.k + ': propone el integrante ' + v.proposer + '…' : 'Su voto fue registrado. Esperando al resto del comité…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({
        badge: 'Integrante ' + v.me, verdict: o.passed ? 'Se aprobó la propuesta de ' + o.proposer + ' en la votación ' + o.passed : 'No se aprobó ningún reparto', good: o.my_payoff > 0,
        line: o.alloc ? allocTable(v, o.alloc, o.proposer) : 'Todos reciben cero.',
        cells: [['Usted recibe', K.money(o.my_payoff, v.unit, 0)], ['Presupuesto', String(v.budget)]]
      });
    }
  };
})();
