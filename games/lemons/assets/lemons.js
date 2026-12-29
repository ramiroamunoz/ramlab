/* RAM LAB · Mercado de los limones */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  var NAMES = { 1: 'Baja', 2: 'Media', 3: 'Alta' };
  window.RLGames = window.RLGames || {};

  function sellerForm(stage, v, submit) {
    var rows = [1, 2, 3].map(function (g) {
      return '<label><input type="radio" name="grade" value="' + g + '"' + (g === 2 ? ' checked' : '') + '> <strong>' + NAMES[g] + '</strong>' +
        ' <span class="muted small">costo ' + v.cost[g] + (v.max_units > 1 ? ' (+' + v.step + ' por unidad adicional)' : '') + ' · valor para el comprador ' + v.value[g] + '</span></label>';
    }).join('');
    stage.innerHTML = K.card('<p>' + K.badge(v.role_label) + '</p><h2>Su oferta</h2>' +
      '<p class="muted">Elija la calidad de su producto y el precio. ' +
      (v.info === 'full' ? 'Los compradores verán la calidad.' : v.info === 'certify' ? 'Los compradores solo verán la calidad si la certifica.' : 'Los compradores solo verán el precio.') + '</p>' +
      '<div class="optlist">' + rows + '</div>' +
      K.picker({ min: 0, max: v.pmax, value: 60, label: 'Precio' }) +
      (v.info === 'certify' ? '<div class="optlist"><label><input type="checkbox" data-cert> Certificar la calidad (cuesta ' + K.money(v.cert_cost, v.unit) + ')</label></div>' : '') +
      '<button class="btn primary block big" data-send>Publicar oferta</button>');
    var price = 60;
    K.bindPicker(stage, { min: 0, max: v.pmax, suffix: function () { return v.unit; } }, function (x) { price = x; });
    stage.querySelector('[data-send]').addEventListener('click', function () {
      var g = stage.querySelector('input[name="grade"]:checked');
      var c = stage.querySelector('[data-cert]');
      K.send(stage, submit, 'offer', { grade: g ? parseInt(g.value, 10) : 0, price: price, certify: !!(c && c.checked) });
    });
  }

  function buyerForm(stage, v, submit) {
    var offers = v.offers.filter(function (o) { return o.left > 0; });
    var rows = offers.map(function (o) {
      return '<tr><td>Vendedor ' + RL.esc(o.letter) + (o.certified ? ' ' + K.badge('certificada') : '') + '</td><td class="num">' + o.price + '</td>' +
        '<td>' + (o.grade ? NAMES[o.grade] + ' (valor ' + v.value[o.grade] + ')' : '<span class="muted">desconocida</span>') + '</td><td class="num">' + o.left + '</td>' +
        '<td><button class="btn small" data-buy="' + o.seller + '">Comprar</button></td></tr>';
    }).join('');
    stage.innerHTML = K.card('<p>' + K.badge(v.role_label) + '</p><h2>Es su turno de comprar</h2>' +
      '<p class="muted">Usted es el comprador ' + v.my_turn + ' de ' + v.n_buyers + '. Recuerde: la calidad baja vale ' + v.value[1] + ' para usted, la media ' + v.value[2] + ' y la alta ' + v.value[3] + '.</p>' +
      '<div class="table-wrap"><table><thead><tr><th>Oferta</th><th class="num">Precio</th><th>Calidad</th><th class="num">Quedan</th><th></th></tr></thead><tbody>' + rows + '</tbody></table></div>' +
      '<button class="btn block" data-buy="0">No comprar</button>');
    stage.querySelectorAll('[data-buy]').forEach(function (b) {
      b.addEventListener('click', function () { K.send(stage, submit, 'buy', { seller: parseInt(b.getAttribute('data-buy'), 10) }); });
    });
  }

  window.RLGames.lemons = {
    renderDecision: function (stage, v, submit) {
      if (v.pending[0] === 'offer') { sellerForm(stage, v, submit); } else { buyerForm(stage, v, submit); }
    },
    renderWait: function (v) {
      if (v && v.stage === 'offer') { return K.wait('', v.role === 'seller' ? 'Su oferta fue registrada. Esperando a los demás vendedores…' : 'Los vendedores están preparando sus ofertas…'); }
      if (v && v.stage === 'shop') { return K.wait('', v.role === 'buyer' && v.my_turn ? 'Compra el comprador ' + v.turn + ' de ' + v.n_buyers + '. Usted es el ' + v.my_turn + '.' : 'Los compradores están eligiendo…'); }
      return K.wait('', 'Esperando al resto del mercado…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line, cells = [['Su pago', K.money(o.my_payoff, v.unit)], ['Eficiencia del mercado', o.efficiency === null ? '—' : K.num(o.efficiency) + ' %']];
      if (v.role === 'seller') {
        line = 'Ofreció calidad ' + NAMES[o.grade].toLowerCase() + ' a ' + o.price + (o.certified ? ', certificada' : '') + ' y vendió ' + o.sold + ' unidad' + (o.sold === 1 ? '' : 'es') + '.';
      } else if (o.bought) {
        line = 'Compró al vendedor ' + RL.esc(o.from) + ' a ' + o.price + '. ' + (o.grade ? 'La calidad era ' + NAMES[o.grade].toLowerCase() + '.' : '');
      } else {
        line = 'No compró en esta ronda.';
      }
      return K.outcome({ verdict: 'Ganó ' + K.money(o.my_payoff, v.unit), good: o.my_payoff >= 0, line: line, cells: cells });
    }
  };
})();
