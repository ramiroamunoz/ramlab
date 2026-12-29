/* RAM LAB · Riesgo moral (principal y agente) */
(function () {
  'use strict';
  var RL = window.RL, K = window.RLKit;
  window.RLGames = window.RLGames || {};

  function r2(x) { return Math.round(x * 100) / 100; }
  function expected(p, w, b) {
    if (p.observable) { return { high: w + b - p.effort_cost, low: w }; }
    return { high: w + p.p_high * b - p.effort_cost, low: w + p.p_low * b };
  }
  function pct(x) { return Math.round(x * 100) + ' %'; }

  window.RLGames.moral_hazard = {
    renderDecision: function (stage, v, submit) {
      var p = v.p, act = v.pending[0];
      if (act === 'contract') {
        stage.innerHTML = K.card('<p>' + K.badge('Principal') + '</p><h2>Ofrezca un contrato</h2>' +
          '<p class="muted">El bono se paga ' + (p.observable ? 'si el agente se esfuerza (usted lo verá).' : 'si el proyecto tiene éxito (usted no verá el esfuerzo).') + '</p>' +
          '<div class="field"><label>Salario fijo</label><input type="number" min="0" max="' + p.wmax + '" value="10" data-w></div>' +
          '<div class="field"><label>Bono</label><input type="number" min="0" max="' + p.bmax + '" value="30" data-b></div>' +
          '<p class="small" data-estimate></p>' +
          '<button class="btn primary block big" data-send>Ofrecer</button>');
        var w = stage.querySelector('[data-w]'), b = stage.querySelector('[data-b]'), est = stage.querySelector('[data-estimate]');
        var upd = function () {
          var W = parseInt(w.value, 10) || 0, B = parseInt(b.value, 10) || 0, e = expected(p, W, B);
          est.textContent = 'Pago esperado del agente: ' + r2(e.high) + ' con esfuerzo alto y ' + r2(e.low) + ' con esfuerzo bajo (si rechaza, ' + p.outside + ').';
        };
        w.addEventListener('input', upd); b.addEventListener('input', upd); upd();
        stage.querySelector('[data-send]').addEventListener('click', function () {
          K.send(stage, submit, 'contract', { wage: parseInt(w.value, 10) || 0, bonus: parseInt(b.value, 10) || 0 });
        });
        return;
      }
      var c = v.contract, e = expected(p, c.wage, c.bonus);
      var info = '<p class="muted">Contrato: salario fijo ' + c.wage + ' y bono ' + c.bonus + ' ' + (p.observable ? 'si se esfuerza' : 'si el proyecto tiene éxito') + '.</p>';
      if (act === 'accept') {
        stage.innerHTML = K.card('<p>' + K.badge('Agente') + '</p><h2>¿Acepta el contrato?</h2>' + info +
          '<p class="small">Pago esperado: ' + r2(e.high) + ' con esfuerzo alto (éxito ' + pct(p.p_high) + ') y ' + r2(e.low) + ' con esfuerzo bajo (éxito ' + pct(p.p_low) + '). Si rechaza recibe ' + p.outside + '.</p>' +
          '<div class="choice"><button class="btn big ghost" data-y="0">Rechazar</button><button class="btn big primary" data-y="1">Aceptar</button></div>');
        stage.querySelectorAll('[data-y]').forEach(function (bt) {
          bt.addEventListener('click', function () { K.send(stage, submit, 'accept', { yes: bt.getAttribute('data-y') === '1' }); });
        });
        return;
      }
      stage.innerHTML = K.card('<p>' + K.badge('Agente') + '</p><h2>Elija su esfuerzo</h2>' + info +
        '<div class="choice"><button class="btn big navy" data-ef="low">Bajo<br><span class="small">pago esperado ' + r2(e.low) + '</span></button>' +
        '<button class="btn big primary" data-ef="high">Alto<br><span class="small">pago esperado ' + r2(e.high) + '</span></button></div>');
      stage.querySelectorAll('[data-ef]').forEach(function (bt) {
        bt.addEventListener('click', function () { K.send(stage, submit, 'effort', { effort: bt.getAttribute('data-ef') }); });
      });
    },
    renderWait: function (v) {
      if (v && v.role === 'agent' && v.stage === 'contract') { return K.wait('', 'El principal está preparando el contrato…'); }
      if (v && v.role === 'principal' && v.stage === 'accept') { return K.wait('', 'El agente está decidiendo si acepta…'); }
      if (v && v.role === 'principal' && v.stage === 'effort') { return K.wait('', 'El agente aceptó y está trabajando en el proyecto…'); }
      return K.wait('', 'Esperando…');
    },
    renderOutcome: function (v) {
      var o = v.outcome;
      if (!o) { return ''; }
      if (o.excluded) { return K.excluded(); }
      var line = 'Contrato: salario ' + o.wage + ', bono ' + o.bonus + '. ';
      line += o.accepted ? ('El agente aceptó. ' + (o.effort ? 'Esfuerzo ' + (o.effort === 'high' ? 'alto' : 'bajo') + '. ' : '') + 'El proyecto ' + (o.success ? 'tuvo éxito.' : 'fracasó.')) : 'El agente rechazó el contrato.';
      return K.outcome({ verdict: 'Ganó ' + K.money(o.my_payoff, v.unit), good: o.my_payoff > 0, line: line, cells: [['Su pago', K.money(o.my_payoff, v.unit)]] });
    }
  };
})();
