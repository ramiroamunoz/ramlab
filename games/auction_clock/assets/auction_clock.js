/* RAM LAB · Subastas de reloj (inglesa y holandesa) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function priceAt(c, fmt, k) {
    k = Math.max(0, k);
    return fmt === 'english' ? Math.min(c.max, c.min + k * c.step) : Math.max(c.min, c.max - k * c.step);
  }

  /** Anima el reloj en la tarjeta mientras siga en pantalla. */
  function runClock(stage, v, onTick) {
    var c = v.clock;
    var priceEl = stage.querySelector('[data-price]');
    var noteEl = stage.querySelector('[data-note]');
    var bar = stage.querySelector('[data-bar]');
    function step() {
      if (!document.body.contains(priceEl)) { clearInterval(timer); return; }
      var now = K.now ? K.now() : Date.now();
      var k = Math.floor((now - c.start_ms) / c.tick_ms);
      var p = priceAt(c, v.format, k);
      priceEl.textContent = K.num(p, 0);
      var frac = Math.min(1, Math.max(0, k / Math.max(1, c.last)));
      bar.style.width = Math.round((v.format === 'english' ? frac : 1 - frac) * 100) + '%';
      if (k < 0) {
        noteEl.textContent = 'El reloj comienza en ' + Math.ceil((c.start_ms - now) / 1000) + ' s';
      } else if (k > c.last) {
        noteEl.textContent = v.format === 'english' ? 'El reloj llegó al máximo.' : 'El reloj llegó al mínimo.';
      } else {
        noteEl.textContent = v.format === 'english' ? 'El precio sube' : 'El precio baja';
      }
      if (onTick) { onTick(k, p); }
    }
    var timer = setInterval(step, 100);
    step();
  }

  function clockCard(v, extra) {
    return K.card(
      '<div class="row between" style="align-items:flex-end"><div><div class="small muted">Su valor privado</div>' +
      '<div class="bigvalue" style="font-size:2rem">' + K.num(v.value, 0) + ' <small>' + RL.esc(v.unit) + '</small></div></div>' +
      '<div class="small muted" style="text-align:right">' + v.n + ' postores' + (v.active !== undefined ? '<br><strong>' + v.active + ' activos</strong>' : '') + '</div></div>' +
      '<div style="text-align:center;margin:18px 0 6px"><div class="small muted">Precio del reloj</div>' +
      '<div class="bigvalue" data-price style="font-size:4rem;line-height:1">—</div><div class="small muted" data-note></div></div>' +
      '<div style="height:6px;background:var(--rl-line);border-radius:3px;overflow:hidden;margin:10px 0 16px"><div data-bar style="height:100%;width:0;background:var(--rl-accent);transition:width .2s"></div></div>' +
      extra);
  }

  window.RLGames.auction_clock = {
    renderDecision: function (stage, v, submit) {
      var en = v.format === 'english';
      stage.innerHTML = clockCard(v,
        '<button class="btn ' + (en ? 'navy' : 'primary') + ' block big" data-act>' + (en ? 'Me retiro' : 'Compro') + '</button>' +
        '<p class="small muted" data-hint style="text-align:center;margin:10px 0 0"></p>');
      var btn = stage.querySelector('[data-act]');
      var hint = stage.querySelector('[data-hint]');
      runClock(stage, v, function (k, p) {
        if (!en) {
          btn.disabled = k < 0 || k > v.clock.last;
          btn.textContent = k < 0 ? 'Espere el inicio' : 'Compro a ' + K.num(p, 0);
          hint.textContent = k >= 0 ? 'Si compra ahora gana ' + K.num(v.value - p, 0) + ' ' + v.unit + '.' : '';
        } else {
          hint.textContent = p >= v.value ? 'El precio ya alcanzó su valor: si gana a este precio, no obtiene ganancia.' : 'Si gana ahora, su ganancia sería de hasta ' + K.num(v.value - p, 0) + ' ' + v.unit + '.';
        }
      });
      btn.addEventListener('click', function () { K.send(stage, submit, 'act', {}); });
    },
    renderWait: function (v) {
      var txt = v.format === 'english'
        ? 'Se retiró' + (v.mine !== undefined ? ' a ' + K.num(v.mine, 0) : '') + '. La subasta continúa' + (v.active !== undefined ? ' con ' + v.active + ' postores activos' : '') + '…'
        : 'Esperando el cierre de la subasta…';
      return K.wait('', txt);
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = !o.sold ? 'El reloj llegó al mínimo sin compradores: el objeto no se vendió.'
        : 'Su valor: ' + K.num(o.value, 0) + ' · Precio pagado por el ganador: ' + K.num(o.price, 0) +
          (o.mine !== null && o.mine !== undefined && !o.won ? ' · Usted se retiró a ' + K.num(o.mine, 0) : '');
      return K.outcome({
        verdict: o.won ? 'Ganó la subasta' : (o.sold ? 'No ganó' : 'Sin venta'),
        good: o.won && o.my_payoff >= (v.endowment || 0),
        line: line,
        cells: [['Usted gana', K.money(o.my_payoff, v.unit, 0)]]
      });
    }
  };
})();
