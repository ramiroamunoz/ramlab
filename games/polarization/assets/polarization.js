/* RAM LAB · Polarización de grupo (dilemas de elección) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};
  var ITEMS = [
    ['job', 'Empleo', 'Daniela tiene un empleo estable en un banco, con sueldo seguro y poca proyección. Le ofrecen unirse a una empresa nueva de tecnología que le pagaría el doble y le daría acciones, pero que podría quebrar en el primer año.'],
    ['thesis', 'Tesis', 'Jorge debe elegir el tema de su tesis de maestría. Puede hacer un estudio sencillo que seguramente terminará a tiempo, o uno ambicioso que tendría un gran impacto pero que podría no dar resultados concluyentes y obligarlo a empezar de nuevo.'],
    ['loan', 'Préstamo', 'Rosa tiene una panadería que le da ingresos modestos y seguros. Podría pedir un préstamo grande para abrir una segunda sucursal en una zona que crece: si funciona, triplicaría sus ingresos; si no, tendría que vender el negocio para pagar la deuda.'],
    ['match', 'Partido', 'Faltan segundos para terminar la final universitaria y el equipo de Marcos va empatado. El empate obliga a jugar un tiempo extra parejo. Marcos puede intentar una jugada difícil: si sale bien, ganan el campeonato; si sale mal, el rival contraataca y casi seguro pierden.']
  ];
  var LAB = { 1: '1 de 10', 3: '3 de 10', 5: '5 de 10', 7: '7 de 10', 9: '9 de 10', 10: 'Solo si es segura' };

  function form(stage, v, submit, type) {
    var h = '<h2>' + (type === 'pre' ? 'Su opinión antes de conversar' : 'Su opinión después de conversar') + '</h2>' +
      '<p class="muted">¿Cuál es la probabilidad mínima de que la opción arriesgada salga bien para que usted la recomiende? Cuanto más bajo el número, más riesgo acepta.</p>';
    ITEMS.forEach(function (it) {
      h += '<div style="margin-top:16px"><p style="margin:0 0 6px"><strong>' + it[1] + '.</strong> ' + it[2] + '</p>' +
        (type === 'post' && v.mine_pre ? '<p class="small muted" style="margin:0 0 4px">Antes respondió: ' + LAB[v.mine_pre[it[0]]] + '</p>' : '') +
        '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(88px,1fr));gap:6px">' +
        [1, 3, 5, 7, 9, 10].map(function (x) { return '<button type="button" class="btn ghost small" style="white-space:normal;height:auto;padding:8px 4px" data-k="' + it[0] + '" data-val="' + x + '">' + LAB[x] + '</button>'; }).join('') + '</div></div>';
    });
    stage.innerHTML = K.card(h + '<p class="small" data-err style="color:var(--rl-carmine);min-height:1.2em;margin-top:12px"></p><button class="btn primary block big" data-send>Enviar respuestas</button>');
    var ans = {};
    stage.querySelectorAll('[data-k]').forEach(function (b) {
      b.addEventListener('click', function () {
        ans[b.dataset.k] = +b.dataset.val;
        stage.querySelectorAll('[data-k="' + b.dataset.k + '"]').forEach(function (x) { x.classList.toggle('navy', x === b); x.classList.toggle('ghost', x !== b); });
      });
    });
    stage.querySelector('[data-send]').addEventListener('click', function () {
      if (ITEMS.some(function (it) { return !ans[it[0]]; })) { stage.querySelector('[data-err]').textContent = 'Responda las cuatro situaciones.'; return; }
      K.send(stage, submit, type, ans);
    });
  }

  window.RLGames.polarization = {
    renderDecision: function (stage, v, submit) {
      if (v.stage === 'discuss') {
        var end = Date.now() + (v.left || 0) * 1000, sent = false;
        var mine = v.mine_pre ? ITEMS.map(function (it) { return '<li>' + it[1] + ': ' + LAB[v.mine_pre[it[0]]] + '</li>'; }).join('') : '';
        stage.innerHTML = K.card('<div class="row between"><h2 style="margin:0">Converse con su grupo</h2><strong data-clock></strong></div>' +
          '<p class="muted">Use el chat de abajo para comentar las cuatro situaciones: qué recomendaría y por qué. No es necesario llegar a un acuerdo.</p>' +
          '<details><summary class="small" style="cursor:pointer">Ver las situaciones y sus respuestas</summary><ul class="small">' + mine + '</ul>' +
          ITEMS.map(function (it) { return '<p class="small"><strong>' + it[1] + '.</strong> ' + it[2] + '</p>'; }).join('') + '</details>' +
          '<button class="btn ghost block" data-send style="margin-top:10px">Terminé de conversar</button>');
        var clock = stage.querySelector('[data-clock]');
        var tick = function () {
          var s = Math.max(0, Math.round((end - Date.now()) / 1000));
          clock.textContent = Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2);
          if (s > 0) { setTimeout(tick, 500); }
        };
        tick();
        stage.querySelector('[data-send]').addEventListener('click', function () { if (!sent) { sent = true; K.send(stage, submit, 'done', { done: true }); } });
        return;
      }
      form(stage, v, submit, v.stage === 'post' ? 'post' : 'pre');
    },
    updateDecision: function (stage, v, submit, phase) { return phase === 'decide' && v.stage === 'discuss' && stage.querySelector('[data-clock]') ? true : false; },
    renderWait: function (v) {
      return K.wait('', v.stage === 'discuss' ? 'Puede seguir leyendo el chat. Se pasará a la última pregunta cuando todos terminen o venza el tiempo.' : 'Respuestas registradas. Esperando al resto del grupo…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var rows = ITEMS.map(function (it) {
        return '<tr><td>' + it[1] + '</td><td class="num">' + o.pre[it[0]] + ' → ' + o.post[it[0]] + '</td><td class="num">' + K.num(o.group_pre[it[0]], 1) + ' → ' + K.num(o.group_post[it[0]], 1) + '</td></tr>';
      }).join('');
      return K.card('<h2>Antes y después de conversar</h2><div class="table-wrap"><table class="small"><thead><tr><th>Situación</th><th class="num">Usted</th><th class="num">Promedio del grupo</th></tr></thead><tbody>' + rows + '</tbody></table></div>' +
        '<p class="small muted">Números más bajos = más disposición al riesgo. ¿Su grupo se movió hacia donde ya se inclinaba?</p>');
    }
  };
})();
