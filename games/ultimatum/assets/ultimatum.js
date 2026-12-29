/* RAM LAB · interfaz del Juego del Ultimátum / Dictador */
(function () {
  'use strict';
  window.RLGames = window.RLGames || {};
  var RL = window.RL;

  function card(html) { return '<div class="card">' + html + '</div>'; }
  function badge(v) { return '<span class="rolebadge">' + RL.esc(v.role_label) + '</span>'; }
  function money(n, v) { return RL.fmt(n, 0) + ' ' + RL.esc(v.unit); }

  /** Selector con barra de reparto. mode: offer | price | threshold | maxprice */
  function slider(v, mode, initial) {
    var E = v.endowment, step = v.step;
    var labels = {
      offer: ['Usted se queda', 'Entrega'],
      price: ['Usted gana (precio)', 'El comprador gana'],
      threshold: ['Mínimo que acepta', ''],
      maxprice: ['Precio máximo que paga', '']
    }[mode];
    return '<div class="field" style="margin-top:16px">' +
      '<input type="range" min="0" max="' + E + '" step="' + step + '" value="' + initial + '" data-range aria-label="' + RL.esc(labels[0]) + '">' +
      '<div class="row between" style="margin-top:4px;flex-wrap:nowrap"><button type="button" class="btn small ghost" data-dec aria-label="Disminuir">−</button>' +
      '<div class="bigvalue" data-big style="font-size:2.4rem;flex:1"></div><button type="button" class="btn small ghost" data-inc aria-label="Aumentar">+</button></div>' +
      (mode === 'offer' || mode === 'price'
        ? '<div class="split-bar"><span class="keep" data-keep></span><span class="give" data-give></span></div>' +
          '<div class="row between small muted"><span>' + labels[0] + '</span><span>' + labels[1] + '</span></div>'
        : '') +
      '</div>';
  }

  function bindSlider(box, v, mode, onChange) {
    var r = box.querySelector('[data-range]');
    var big = box.querySelector('[data-big]');
    var keep = box.querySelector('[data-keep]');
    var give = box.querySelector('[data-give]');
    var E = v.endowment;
    function upd() {
      var x = parseInt(r.value, 10);
      if (mode === 'offer') {
        big.innerHTML = RL.fmt(x, 0) + ' <small>' + RL.esc(v.unit) + ' para la otra persona</small>';
        keep.style.flexBasis = ((E - x) / E * 100) + '%'; keep.textContent = E - x > E * 0.12 ? RL.fmt(E - x, 0) : '';
        give.style.flexBasis = (x / E * 100) + '%'; give.textContent = x > E * 0.12 ? RL.fmt(x, 0) : '';
      } else if (mode === 'price') {
        big.innerHTML = RL.fmt(x, 0) + ' <small>' + RL.esc(v.unit) + ' de precio</small>';
        keep.style.flexBasis = (x / E * 100) + '%'; keep.textContent = x > E * 0.12 ? RL.fmt(x, 0) : '';
        give.style.flexBasis = ((E - x) / E * 100) + '%'; give.textContent = E - x > E * 0.12 ? RL.fmt(E - x, 0) : '';
      } else if (mode === 'threshold') {
        big.innerHTML = RL.fmt(x, 0) + ' <small>' + RL.esc(v.unit) + ' como mínimo</small>';
      } else {
        big.innerHTML = RL.fmt(x, 0) + ' <small>' + RL.esc(v.unit) + ' como máximo</small>';
      }
      onChange(x);
    }
    box.querySelector('[data-dec]').addEventListener('click', function () { r.value = Math.max(0, parseInt(r.value, 10) - v.step); upd(); });
    box.querySelector('[data-inc]').addEventListener('click', function () { r.value = Math.min(E, parseInt(r.value, 10) + v.step); upd(); });
    r.addEventListener('input', upd);
    upd();
  }

  function mid(v) { return Math.round(v.endowment / 2 / v.step) * v.step; }

  window.RLGames.ultimatum = {
    renderDecision: function (stage, v, submit) {
      var pending = v.pending || [];
      var html = '';
      var priceFrame = v.frame === 'price';
      if (pending.indexOf('offer') >= 0) {
        var mode = priceFrame ? 'price' : 'offer';
        var title = !v.veto ? '¿Cuánto entrega al Receptor?' : priceFrame ? 'Fije el precio de venta' : '¿Cuánto ofrece a la otra persona?';
        var help = !v.veto ? 'Usted tiene ' + money(v.endowment, v) + '. Lo que entregue es definitivo: el Receptor no puede rechazar.'
          : priceFrame ? 'El bien vale ' + money(v.endowment, v) + ' para el comprador. Si compra, usted gana el precio.'
          : 'Usted tiene ' + money(v.endowment, v) + '. Si la otra persona rechaza, ambos reciben cero.';
        html = card(badge(v) + '<h2 style="margin-top:12px">' + title + '</h2><p class="muted">' + help + '</p>' +
          slider(v, mode, priceFrame ? mid(v) : mid(v)) +
          '<button class="btn primary block big" data-send>' + (priceFrame ? 'Confirmar precio' : 'Confirmar oferta') + '</button>');
        stage.innerHTML = html;
        var val = mid(v);
        bindSlider(stage, v, mode, function (x) { val = x; });
        stage.querySelector('[data-send]').addEventListener('click', function (ev) {
          ev.target.disabled = true;
          submit('offer', priceFrame ? { price: val } : { offer: val }).then(function (ok) { if (!ok) { ev.target.disabled = false; } });
        });
        return;
      }
      if (pending.indexOf('threshold') >= 0) {
        var tmode = priceFrame ? 'maxprice' : 'threshold';
        html = card(badge(v) + '<h2 style="margin-top:12px">' + (priceFrame ? '¿Hasta qué precio compraría?' : '¿Cuál es el mínimo que acepta?') + '</h2>' +
          '<p class="muted">' + (priceFrame
            ? 'Aún no conoce el precio. Si el precio que fije el vendedor no supera este máximo, la compra se realiza.'
            : 'Aún no conoce la oferta. Si la otra persona le ofrece al menos este monto, se acepta automáticamente; si ofrece menos, ambos reciben cero.') + '</p>' +
          slider(v, tmode, priceFrame ? mid(v) : Math.round(v.endowment * 0.3 / v.step) * v.step) +
          '<button class="btn primary block big" data-send>Confirmar</button>');
        stage.innerHTML = html;
        var t = 0;
        bindSlider(stage, v, tmode, function (x) { t = x; });
        stage.querySelector('[data-send]').addEventListener('click', function (ev) {
          ev.target.disabled = true;
          var threshold = priceFrame ? v.endowment - t : t;
          submit('threshold', { threshold: threshold }).then(function (ok) { if (!ok) { ev.target.disabled = false; } });
        });
        return;
      }
      if (pending.indexOf('respond') >= 0) {
        var E = v.endowment, o = v.offer;
        var desc = priceFrame
          ? 'El vendedor fijó un precio de <strong>' + money(E - o, v) + '</strong>. Si compra, usted gana ' + money(o, v) + ' y el vendedor ' + money(E - o, v) + '.'
          : 'La otra persona le ofrece <strong>' + money(o, v) + '</strong> y se queda con ' + money(E - o, v) + '.';
        html = card(badge(v) + '<h2 style="margin-top:12px">' + (priceFrame ? '¿Compra al precio propuesto?' : '¿Acepta la oferta?') + '</h2>' +
          '<div class="bigvalue" style="margin:14px 0">' + RL.fmt(priceFrame ? E - o : o, 0) + ' <small>' + RL.esc(v.unit) + (priceFrame ? ' de precio' : ' para usted') + '</small></div>' +
          '<p>' + desc + ' Si ' + (priceFrame ? 'no compra' : 'rechaza') + ', ambos reciben cero.</p>' +
          '<div class="choice"><button class="btn big ghost" data-no>' + (priceFrame ? 'No comprar' : 'Rechazar') + '</button>' +
          '<button class="btn big primary" data-yes>' + (priceFrame ? 'Comprar' : 'Aceptar') + '</button></div>');
        stage.innerHTML = html;
        var send = function (accept, btn) {
          stage.querySelectorAll('button').forEach(function (b) { b.disabled = true; });
          submit('respond', { accept: accept }).then(function (ok) {
            if (!ok) { stage.querySelectorAll('button').forEach(function (b) { b.disabled = false; }); }
          });
        };
        stage.querySelector('[data-yes]').addEventListener('click', function (e) { send(true, e.target); });
        stage.querySelector('[data-no]').addEventListener('click', function (e) { send(false, e.target); });
      }
    },

    renderWait: function (v) {
      var text = v.role === 'proposer'
        ? (v.my_offer !== undefined ? 'Su ' + (v.frame === 'price' ? 'precio' : 'oferta') + ' fue registrada. Esperando la respuesta…' : 'Esperando…')
        : (v.veto ? (v.my_threshold !== undefined ? 'Su mínimo fue registrado. Esperando la propuesta…' : 'La otra persona está preparando su propuesta…')
          : 'El Dictador está decidiendo cuánto entregarle…');
      return '<div class="card waitbox">' + badge(v) + '<div class="spinner" style="margin-top:18px"></div><p class="muted" style="margin:0">' + RL.esc(text) + '</p></div>';
    },

    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) {
        return '<div class="card outcome"><div class="verdict no">Ronda sin resultado</div><p class="muted">No se decidió a tiempo; esta ronda cuenta como cero.</p></div>';
      }
      var priceFrame = v.frame === 'price';
      var verdict = !v.veto ? 'Reparto realizado'
        : o.accepted ? (priceFrame ? 'Hubo compra' : 'Oferta aceptada')
        : (priceFrame ? 'No hubo compra' : 'Oferta rechazada');
      var line = priceFrame
        ? 'Precio: ' + money(v.endowment - o.offer, v)
        : (v.veto ? 'Oferta: ' : 'Entregado: ') + money(o.offer, v) + ' de ' + money(v.endowment, v);
      return '<div class="card outcome">' + badge(v) +
        '<div class="verdict ' + (o.accepted ? 'yes' : 'no') + '" style="margin-top:14px">' + verdict + '</div>' +
        '<p class="muted">' + line + (o.threshold !== undefined && o.threshold !== null
          ? ' · Su ' + (priceFrame ? 'precio máximo' : 'mínimo') + ': ' + money(priceFrame ? v.endowment - o.threshold : o.threshold, v) : '') + '</p>' +
        '<div class="grid g2" style="margin-top:12px"><div><div class="small muted">Usted gana</div><div class="bigvalue" style="font-size:2.2rem">' + RL.fmt(o.my_payoff, 0) + '</div></div>' +
        '<div><div class="small muted">La otra persona gana</div><div class="bigvalue" style="font-size:2.2rem;color:var(--rl-muted)">' + RL.fmt(o.other_payoff, 0) + '</div></div></div></div>';
    }
  };
})();
