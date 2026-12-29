/* RAM LAB · Sesgo de confirmación: tarea 2-4-6 y tarea de selección (Wason) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function history(v) {
    if (!v.tests.length) { return '<p class="small muted">Todavía no probó ninguna serie.</p>'; }
    return '<div class="table-wrap"><table><thead><tr><th>#</th><th>Serie</th><th>¿Cumple la regla?</th></tr></thead><tbody>' +
      v.tests.map(function (t, i) { return '<tr><td>' + (i + 1) + '</td><td>' + t.t.join(' – ') + '</td><td><strong>' + (t.yes ? 'Sí' : 'No') + '</strong></td></tr>'; }).join('') + '</tbody></table></div>';
  }

  function task246(stage, v, submit, act) {
    var left = v.max_tests - v.tests.length;
    var rules = v.rules.map(function (r) { return '<label><input type="radio" name="rule" value="' + r.key + '"> ' + RL.esc(r.text) + '</label>'; }).join('');
    stage.innerHTML = K.card('<h2>Descubra la regla</h2><p class="muted">La serie <strong>2 – 4 – 6</strong> cumple la regla. ' +
      (left > 0 ? 'Puede probar ' + left + ' serie' + (left === 1 ? '' : 's') + ' más.' : 'Ya usó todas sus pruebas: anuncie la regla.') + '</p>' + history(v) +
      (left > 0 ? '<div class="row" style="gap:6px;flex-wrap:nowrap;margin:12px 0">' +
        [0, 1, 2].map(function (i) { return '<input type="number" inputmode="numeric" step="1" style="min-width:0;flex:1" data-n="' + i + '" aria-label="Número ' + (i + 1) + '">'; }).join('') +
        '<button type="button" class="btn navy" data-test>Probar</button></div>' : '') +
      '<details' + (left > 0 ? '' : ' open') + ' data-rulebox style="margin-top:10px"><summary><strong>Ya sé la regla</strong></summary><div class="optlist">' + rules + '</div>' +
      '<button type="button" class="btn primary block big" data-announce>Anunciar esta regla</button></details>' +
      '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p>');
    var err = stage.querySelector('[data-err]');
    var t = stage.querySelector('[data-test]');
    if (t) {
      t.addEventListener('click', function () {
        var nums = [0, 1, 2].map(function (i) { return stage.querySelector('[data-n="' + i + '"]').value.trim(); });
        if (nums.some(function (x) { return !/^-?\d+$/.test(x); })) { err.textContent = 'Escriba tres números enteros.'; return; }
        K.send(stage, submit, act, { triple: nums.map(Number) });
      });
    }
    stage.querySelector('[data-announce]').addEventListener('click', function () {
      var r = stage.querySelector('input[name="rule"]:checked');
      if (!r) { err.textContent = 'Elija una regla de la lista.'; return; }
      K.send(stage, submit, act, { rule: r.value });
    });
  }

  function selection(stage, v, submit) {
    var cards = v.cards.map(function (c) {
      return '<button type="button" class="btn ghost big" style="height:84px;font-size:1.8rem" data-card="' + c + '" aria-pressed="false">' + c + '</button>';
    }).join('');
    stage.innerHTML = K.card('<h2>¿Qué tarjetas hay que dar vuelta?</h2>' +
      '<p>Cada tarjeta tiene una letra de un lado y un número del otro. La regla es:</p>' +
      '<p style="text-align:center"><strong>«Si una tarjeta tiene una vocal de un lado, entonces tiene un número par del otro lado.»</strong></p>' +
      '<p class="muted small">Toque las tarjetas que es <strong>necesario</strong> dar vuelta para saber si la regla se cumple en estas cuatro tarjetas, y solo esas.</p>' +
      '<div class="grid" style="grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;margin:12px 0">' + cards + '</div>' +
      '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Confirmar</button>');
    var on = {};
    stage.querySelectorAll('[data-card]').forEach(function (b) {
      b.addEventListener('click', function () {
        on[b.dataset.card] = !on[b.dataset.card];
        b.classList.toggle('navy', on[b.dataset.card]); b.classList.toggle('ghost', !on[b.dataset.card]);
        b.setAttribute('aria-pressed', on[b.dataset.card] ? 'true' : 'false');
      });
    });
    stage.querySelector('[data-send]').addEventListener('click', function () {
      var sel = v.cards.filter(function (c) { return on[c]; });
      if (!sel.length) { stage.querySelector('[data-err]').textContent = 'Elija al menos una tarjeta.'; return; }
      K.send(stage, submit, 'select', { cards: sel });
    });
  }

  window.RLGames.wason = {
    renderDecision: function (stage, v, submit) {
      var act = v.pending[0];
      if (act === 'select') { selection(stage, v, submit); } else { task246(stage, v, submit, act); }
    },
    renderWait: function () { return K.wait('', 'Respuesta registrada.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = '';
      if (o.rule) { line += o.rule_correct ? 'Anunció la regla correcta: cualquier serie creciente. ' : 'La regla era «cualquier serie de tres números en orden creciente». '; }
      if (o.cards) { line += o.sel_correct ? 'En las tarjetas eligió E y 7: correcto.' : 'En las tarjetas, la respuesta lógica era E y 7: solo esas pueden mostrar que la regla falla.'; }
      return K.outcome({ verdict: 'Gracias por participar', good: true, line: line, cells: [] });
    }
  };
})();
