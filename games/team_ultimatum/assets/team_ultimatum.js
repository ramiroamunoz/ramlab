/* RAM LAB · Ultimátum entre equipos */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  window.RLGames.team_ultimatum = {
    renderDecision: function (stage, v, submit) {
      var u = RL.esc(v.unit), type = v.pending[0];
      var who = v.teams ? (v.role === 'proposer' ? 'Equipo proponente' : 'Equipo respondedor') : (v.role === 'proposer' ? 'Usted propone' : 'Usted responde');
      var att = v.teams && v.max > 1 ? '<p class="small muted">Intento ' + v.k + ' de ' + v.max + '. La decisión del equipo debe ser unánime.</p>' : '';
      var prev = v.prev ? '<p class="small" style="color:var(--rl-carmine)">En el intento anterior no coincidieron: ' + v.prev.map(function (x) { return v.role === 'proposer' ? x : (x ? 'aceptar' : 'rechazar'); }).join(' · ') + '. Pónganse de acuerdo en el chat.</p>' : '';
      if (v.stage === 'offer') {
        stage.innerHTML = K.card('<p>' + K.badge(who) + '</p><h2>¿Cuánto ofrecen al otro ' + (v.teams ? 'equipo' : 'jugador') + '?</h2><p class="muted">Total a repartir: ' + v.pie + ' ' + u + '.' + (v.teams ? ' Cada equipo reparte su parte entre sus ' + v.n + ' integrantes.' : '') + '</p>' + att + prev +
          '<label class="field"><span>Oferta (0 a ' + v.pie + ')</span><input type="number" min="0" max="' + v.pie + '" step="1" inputmode="numeric" data-bid style="max-width:160px"></label>' +
          '<p class="small muted" data-prev></p><p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Registrar la oferta</button>' +
          (v.teams ? '<p class="small muted">Converse con su equipo en el chat de abajo antes de registrar.</p>' : ''));
        var inp = stage.querySelector('[data-bid]');
        inp.addEventListener('input', function () {
          var x = +inp.value;
          stage.querySelector('[data-prev]').textContent = inp.value === '' ? '' : (v.teams ? 'Si aceptan, cada integrante de su equipo recibe ' + K.num((v.pie - x) / v.n, 1) + ' y cada integrante del otro, ' + K.num(x / v.n, 1) + '.' : 'Si acepta, usted recibe ' + (v.pie - x) + ' y la otra persona ' + x + '.');
        });
        stage.querySelector('[data-send]').addEventListener('click', function () {
          var x = inp.value;
          if (x === '' || +x < 0 || +x > v.pie || +x % 1) { stage.querySelector('[data-err]').textContent = 'Indique un número entero entre 0 y ' + v.pie + '.'; return; }
          K.send(stage, submit, type, { amount: +x });
        });
        return;
      }
      stage.innerHTML = K.card('<p>' + K.badge(who) + '</p><h2>El otro ' + (v.teams ? 'equipo' : 'jugador') + ' ofrece ' + v.offer + ' de ' + v.pie + '</h2>' +
        '<p class="muted">Si aceptan, ' + (v.teams ? 'cada integrante de su equipo recibe ' + K.num(v.offer / v.n, 1) + ' ' + u + '.' : 'usted recibe ' + v.offer + ' ' + u + '.') + ' Si rechazan, nadie recibe nada.</p>' + att + prev +
        '<div class="choice"><button class="btn big navy" data-t="1">Aceptar</button><button class="btn big primary" data-t="0">Rechazar</button></div>');
      stage.querySelectorAll('[data-t]').forEach(function (b) { b.addEventListener('click', function () { K.send(stage, submit, type, { accept: b.dataset.t === '1' }); }); });
    },
    renderWait: function (v) {
      var mine = (v.stage === 'offer' && v.role === 'proposer') || (v.stage === 'vote' && v.role === 'responder');
      return K.wait('', mine ? 'Registrado. Esperando al resto de su equipo…' : (v.stage === 'offer' ? 'El otro ' + (v.teams ? 'equipo' : 'jugador') + ' está decidiendo su oferta…' : 'El otro ' + (v.teams ? 'equipo' : 'jugador') + ' está decidiendo si acepta…'));
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({ verdict: o.accepted ? 'Oferta aceptada' : 'Oferta rechazada', good: o.accepted, line: 'La oferta fue ' + o.offer + ' de ' + o.pie + '.', cells: [['Su pago', K.money(o.my_payoff, v.unit)]] });
    }
  };
})();
