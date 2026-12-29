/* RAM LAB · Exceso de confianza (Moore y Healy, 2008) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var ERR = '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em"></p>';

  function intervals(stage, v, submit) {
    stage.innerHTML = K.card('<h2>Intervalos del 90 %</h2><p class="muted">Para cada pregunta escriba un límite inferior y uno superior de modo que tenga un <strong>90 % de seguridad</strong> de que el valor verdadero está entre ambos. No busque las respuestas.</p>' +
      v.quantities.map(function (q, i) {
        return '<div style="border-top:1px solid var(--rl-line,#e3e6ec);padding:10px 0"><strong>' + (i + 1) + '.</strong> ' + RL.esc(q.q) + ' <span class="muted small">(' + RL.esc(q.unit) + ')</span>' +
          '<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin-top:6px">' +
          '<label class="small" style="display:flex;flex-direction:column;gap:3px">Desde<input type="number" inputmode="decimal" data-lo="' + i + '" style="width:100%;min-width:0"></label>' +
          '<label class="small" style="display:flex;flex-direction:column;gap:3px">Hasta<input type="number" inputmode="decimal" data-hi="' + i + '" style="width:100%;min-width:0"></label></div></div>';
      }).join('') + ERR + '<button class="btn primary block big" data-send>Confirmar intervalos</button>');
    stage.querySelector('[data-send]').addEventListener('click', function () {
      var lo = [], hi = [], bad = '';
      v.quantities.forEach(function (q, i) {
        var a = stage.querySelector('[data-lo="' + i + '"]').value, b = stage.querySelector('[data-hi="' + i + '"]').value;
        if (a === '' || b === '') { bad = bad || 'Complete ambos límites en la pregunta ' + (i + 1) + '.'; }
        else if (Number(a) > Number(b)) { bad = bad || 'En la pregunta ' + (i + 1) + ' el límite inferior es mayor que el superior.'; }
        lo.push(a); hi.push(b);
      });
      if (bad) { stage.querySelector('[data-err]').textContent = bad; return; }
      K.send(stage, submit, 'intervals', { lo: lo, hi: hi });
    });
  }

  function quiz(stage, v, submit) {
    stage.innerHTML = K.card('<h2>Cuestionario de conocimientos</h2><p class="muted">Elija una respuesta en cada pregunta. Si no sabe, elija la que le parezca más probable.</p>' +
      v.quiz.map(function (q, i) {
        return '<fieldset style="margin:12px 0"><legend><strong>' + (i + 1) + '.</strong> ' + RL.esc(q.q) + '</legend><div class="optlist">' +
          q.opts.map(function (o, j) { return '<label><input type="radio" name="q' + i + '" value="' + j + '" data-quiz> ' + RL.esc(o) + '</label>'; }).join('') + '</div></fieldset>';
      }).join('') + ERR + '<button class="btn primary block big" data-send>Entregar respuestas</button>');
    stage.querySelector('[data-send]').addEventListener('click', function () {
      var ans = [], miss = -1;
      v.quiz.forEach(function (q, i) {
        var r = stage.querySelector('input[name="q' + i + '"]:checked');
        if (!r && miss < 0) { miss = i; }
        ans.push(r ? parseInt(r.value, 10) : null);
      });
      if (miss >= 0) { stage.querySelector('[data-err]').textContent = 'Falta responder la pregunta ' + (miss + 1) + '.'; return; }
      K.send(stage, submit, 'quiz', { answers: ans });
    });
  }

  function estimate(stage, v, submit) {
    stage.innerHTML = K.card('<h2>¿Cómo le fue?</h2><p class="muted">Todavía no conoce su resultado.</p>' +
      '<label class="field"><span>¿Cuántas de las ' + v.n + ' preguntas cree que respondió bien?</span><input type="number" min="0" max="' + v.n + '" step="1" data-own></label>' +
      '<label class="field"><span>¿Cuántas cree que respondió bien, en promedio, el resto de los participantes? (puede usar decimales)</span><input type="number" min="0" max="' + v.n + '" step="0.1" data-others></label>' +
      ERR + '<button class="btn primary block big" data-send>Confirmar</button>');
    stage.querySelector('[data-send]').addEventListener('click', function () {
      var a = stage.querySelector('[data-own]').value, b = stage.querySelector('[data-others]').value;
      if (a === '' || b === '' || +a < 0 || +a > v.n || +b < 0 || +b > v.n || Math.round(+a) !== +a) {
        stage.querySelector('[data-err]').textContent = 'Indique un entero entre 0 y ' + v.n + ' para usted y un número entre 0 y ' + v.n + ' para los demás.'; return;
      }
      K.send(stage, submit, 'estimate', { own: parseInt(a, 10), others: parseFloat(b) });
    });
  }

  window.RLGames.overconfidence = {
    renderDecision: function (stage, v, submit) {
      if (v.pending.indexOf('intervals') >= 0) { intervals(stage, v, submit); }
      else if (v.pending.indexOf('quiz') >= 0) { quiz(stage, v, submit); }
      else if (v.pending.indexOf('estimate') >= 0) { estimate(stage, v, submit); }
    },
    renderWait: function () { return K.wait('Participante', 'Registrando sus respuestas…'); },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var cells = [];
      if (o.hits !== null) { cells.push(['Intervalos con el valor verdadero', o.hits + ' de 10 (calibración perfecta: 9)']); }
      if (o.score !== null) { cells.push(['Puntaje real', o.score + ' de ' + v.n]); cells.push(['Puntaje que estimó', String(o.own)]); }
      var line = '';
      if (o.hits !== null) {
        line = 'Valores verdaderos: ' + v.quantities.map(function (q, i) { return (i + 1) + ') ' + RL.fmt(o.truths[i], 0); }).join(' · ') + '.';
      }
      return K.outcome({
        badge: 'Resultado',
        verdict: o.hits !== null ? (o.hits >= 9 ? 'Sus intervalos estuvieron bien calibrados' : 'Sus intervalos fueron demasiado estrechos') : (o.own > o.score ? 'Sobreestimó su puntaje' : (o.own < o.score ? 'Subestimó su puntaje' : 'Estimó su puntaje con exactitud')),
        good: o.hits !== null ? o.hits >= 9 : o.own === o.score,
        line: line,
        cells: cells
      });
    }
  };
})();
