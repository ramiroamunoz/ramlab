/* RAM LAB · Efecto encuadre */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  // Redacción propia en español de los programas; las cifras son las del problema original (Tversky y Kahneman, 1981).
  function riskyHtml(gain) {
    var a = gain ? 'Se salvarán 200 personas.' : 'Morirán 400 personas.';
    var b = gain ? 'Hay 1/3 de probabilidad de que se salven las 600 personas y 2/3 de probabilidad de que no se salve ninguna.'
      : 'Hay 1/3 de probabilidad de que no muera nadie y 2/3 de probabilidad de que mueran las 600 personas.';
    return '<h2>Situación 1</h2><p>Un país se prepara para el brote de una enfermedad poco común que, según se espera, causará la muerte de 600 personas. Se proponen dos programas para enfrentarla. Las estimaciones científicas de sus consecuencias son las siguientes:</p>' +
      '<div class="grid g2" style="gap:10px"><button type="button" class="btn ghost" style="display:block;text-align:left;white-space:normal;height:auto;padding:12px;font-weight:400" data-r="safe"><strong>Programa ' + (gain ? 'A' : 'C') + '</strong><br>' + a + '</button>' +
      '<button type="button" class="btn ghost" style="display:block;text-align:left;white-space:normal;height:auto;padding:12px;font-weight:400" data-r="risky"><strong>Programa ' + (gain ? 'B' : 'D') + '</strong><br>' + b + '</button></div>' +
      '<p class="small muted" style="margin-top:6px">¿Cuál de los dos programas prefiere?</p>';
  }

  function scaleHtml(key, left, right) {
    var b = '';
    for (var i = 1; i <= 7; i++) { b += '<button type="button" class="btn ghost small" style="padding:0;min-width:0" data-s="' + key + '" data-v="' + i + '">' + i + '</button>'; }
    return '<div style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:3px;margin-top:6px">' + b + '</div><div class="row between small muted"><span>' + left + '</span><span>' + right + '</span></div>';
  }

  window.RLGames.framing = {
    renderDecision: function (stage, v, submit) {
      var ans = {};
      var html = '';
      if (v.risky) { html += riskyHtml(v.frame_risky === 'gain'); }
      if (v.attribute) {
        html += '<h2 style="margin-top:' + (v.risky ? '22px' : '0') + '">Situación ' + (v.risky ? 2 : 1) + '</h2>' +
          '<p>En el supermercado encuentra un paquete de <strong>' + RL.esc(v.product) + '</strong> con esta etiqueta: <strong>«' + RL.esc(v.description) + '»</strong>.</p>' +
          '<p class="small" style="margin:10px 0 0">¿Qué tan buena le parece su calidad?</p>' + scaleHtml('quality', 'Muy mala', 'Muy buena') +
          '<p class="small" style="margin:12px 0 0">¿Qué tan probable es que lo compre?</p>' + scaleHtml('buy', 'Nada probable', 'Muy probable');
      }
      stage.innerHTML = K.card(html + '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p><button class="btn primary block big" data-send>Enviar respuestas</button>');
      stage.querySelectorAll('[data-r]').forEach(function (b) {
        b.addEventListener('click', function () {
          ans.risky = b.dataset.r;
          stage.querySelectorAll('[data-r]').forEach(function (x) { x.classList.toggle('navy', x === b); x.classList.toggle('ghost', x !== b); });
        });
      });
      stage.querySelectorAll('[data-s]').forEach(function (b) {
        b.addEventListener('click', function () {
          ans[b.dataset.s] = +b.dataset.v;
          stage.querySelectorAll('[data-s="' + b.dataset.s + '"]').forEach(function (x) { x.classList.toggle('navy', x === b); x.classList.toggle('ghost', x !== b); });
        });
      });
      stage.querySelector('[data-send]').addEventListener('click', function () {
        var miss = (v.risky && !ans.risky) || (v.attribute && (!ans.quality || !ans.buy));
        stage.querySelector('[data-err]').textContent = miss ? 'Responda todas las preguntas.' : '';
        if (!miss) { K.send(stage, submit, 'answers', ans); }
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
