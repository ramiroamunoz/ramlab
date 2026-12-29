/* RAM LAB · Viñetas: costos hundidos, opción por defecto y primacía */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var BTN = 'display:block;text-align:left;white-space:normal;height:auto;padding:12px;font-weight:400;width:100%';

  function choice(key, opts) {
    return '<div class="grid g2" style="gap:8px;margin-top:8px">' + opts.map(function (o) {
      return '<button type="button" class="btn ghost" style="' + BTN + '" data-k="' + key + '" data-val="' + o[0] + '">' + o[1] + '</button>';
    }).join('') + '</div>';
  }
  function scale(key, q, l, r) {
    var b = '';
    for (var i = 1; i <= 7; i++) { b += '<button type="button" class="btn ghost small" style="padding:0;min-width:0" data-k="' + key + '" data-val="' + i + '">' + i + '</button>'; }
    return '<p class="small" style="margin:12px 0 0">' + q + '</p><div style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:3px;margin-top:6px">' + b + '</div><div class="row between small muted"><span>' + l + '</span><span>' + r + '</span></div>';
  }

  function sunkHtml(v) {
    var c = RL.esc(v.currency);
    var plane = v.condition === 'sunk'
      ? 'Usted preside una aerolínea y ya invirtió 10 millones de dólares en el desarrollo de un avión que los radares no pueden detectar. El proyecto está terminado en un 90 %. Una empresa rival acaba de lanzar un avión de ese mismo tipo, más rápido y más barato que el que su empresa está construyendo. ¿Invertiría el 10 % restante del presupuesto para terminar su avión?'
      : 'Usted preside una aerolínea. Un empleado le propone usar el último millón de dólares del fondo de investigación para desarrollar un avión que los radares no pueden detectar. Una empresa rival ya vende un avión de ese tipo, más rápido y más barato que el que podría construir su empresa. ¿Invertiría ese millón en el proyecto?';
    return '<h2>Situación 1</h2><p>Hace unas semanas pagó ' + c + ' 700 por un viaje de fin de semana a un destino turístico (viaje A). Días después encontró otro viaje (B) a ' + c + ' 350, que cree que va a disfrutar más, y también lo compró. Al guardar el segundo boleto se da cuenta de que los dos viajes son para el mismo fin de semana. Ya no puede venderlos ni devolverlos: debe usar uno y perder el otro. ¿A cuál viaje va?</p>' +
      choice('trip', [['expensive', 'Viaje A, de ' + c + ' 700'], ['cheap', 'Viaje B, de ' + c + ' 350']]) +
      '<h2 style="margin-top:22px">Situación 2</h2><p>' + plane + '</p>' + choice('invest', [['yes', 'Sí, invertiría'], ['no', 'No invertiría']]);
  }

  function defaultHtml(v) {
    var rule = { opt_in: 'En ese país, una persona <strong>no</strong> es donante de órganos salvo que indique lo contrario. Por eso, en el formulario ya está marcada la opción «No deseo ser donante». Puede dejarla así o cambiarla.',
      opt_out: 'En ese país, toda persona <strong>es</strong> donante de órganos salvo que indique lo contrario. Por eso, en el formulario ya está marcada la opción «Deseo ser donante». Puede dejarla así o cambiarla.',
      neutral: 'En ese país, cada persona debe indicar si desea ser donante de órganos. En el formulario no hay ninguna opción marcada: debe elegir una.' }[v.condition];
    var pre = { opt_in: 'no', opt_out: 'yes', neutral: '' }[v.condition];
    function radio(val, txt) { return '<label><input type="radio" name="donor" value="' + val + '"' + (pre === val ? ' checked' : '') + '> ' + txt + '</label>'; }
    return '<h2>Trámite de su licencia de conducir</h2><p>Imagine que acaba de mudarse a otro país y está completando el formulario de su licencia de conducir. ' + rule + '</p>' +
      '<div class="card flat" style="padding:12px;margin-top:8px"><strong>Donación de órganos</strong><div class="optlist">' + radio('yes', 'Deseo ser donante') + radio('no', 'No deseo ser donante') + '</div></div>';
  }

  function primacyHtml(v) {
    return '<h2>Una persona</h2><p>Lea esta descripción de una persona:</p><p style="text-align:center;font-size:1.1rem"><strong>' + v.traits.map(RL.esc).join(', ') + '</strong></p>' +
      scale('impression', '¿Qué impresión general le causa esta persona?', 'Muy desfavorable', 'Muy favorable') +
      scale('generous', '¿Qué tan probable es que sea generosa?', 'Nada probable', 'Muy probable') +
      scale('sociable', '¿Qué tan probable es que sea sociable?', 'Nada probable', 'Muy probable') +
      scale('happy', '¿Qué tan probable es que sea feliz?', 'Nada probable', 'Muy probable');
  }

  window.RLGames.vignettes = {
    renderDecision: function (stage, v, submit) {
      var body = v.scenario === 'sunk_cost' ? sunkHtml(v) : (v.scenario === 'default' ? defaultHtml(v) : primacyHtml(v));
      stage.innerHTML = K.card(body + '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Enviar respuestas</button>');
      var ans = {};
      stage.querySelectorAll('[data-k]').forEach(function (b) {
        b.addEventListener('click', function () {
          ans[b.dataset.k] = b.dataset.val;
          stage.querySelectorAll('[data-k="' + b.dataset.k + '"]').forEach(function (x) { x.classList.toggle('navy', x === b); x.classList.toggle('ghost', x !== b); });
        });
      });
      stage.querySelector('[data-send]').addEventListener('click', function () {
        var need = { sunk_cost: ['trip', 'invest'], default: [], primacy: ['impression', 'generous', 'sociable', 'happy'] }[v.scenario];
        if (v.scenario === 'default') {
          var r = stage.querySelector('input[name="donor"]:checked');
          if (r) { ans.donor = r.value; } else { need = ['donor']; }
        }
        var miss = need.some(function (k) { return !ans[k]; });
        stage.querySelector('[data-err]').textContent = miss ? 'Responda todas las preguntas.' : '';
        if (!miss) {
          ['impression', 'generous', 'sociable', 'happy'].forEach(function (k) { if (ans[k]) { ans[k] = +ans[k]; } });
          K.send(stage, submit, 'answers', ans);
        }
      });
    },
    renderWait: function () { return K.wait('', 'Respuestas registradas.'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      return K.outcome({ verdict: 'Gracias por responder', good: true, line: 'El docente mostrará los resultados del grupo y explicará el experimento.', cells: [] });
    }
  };
})();
