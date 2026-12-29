/* RAM LAB · formulario de experimento: muestra solo los campos pertinentes */
(function () {
  'use strict';
  var form = document.getElementById('expform');
  if (!form) { return; }
  var q = function (s) { return form.querySelector(s); };
  var fixed = {};
  try { fixed = JSON.parse(form.getAttribute('data-fixed') || '{}'); } catch (e) { fixed = {}; }
  var norm = function (x) { return x === true ? '1' : x === false ? '0' : String(x); };

  function sync() {
    var purpose = q('[data-purpose]');
    var consent = q('[data-consent]');
    if (consent) { consent.hidden = !purpose || purpose.value !== 'research'; }

    // Campos condicionales declarados en el manifiesto: show_if {param: valor}
    form.querySelectorAll('[data-show-if]').forEach(function (f) {
      var cond = JSON.parse(f.getAttribute('data-show-if'));
      var ok = Object.keys(cond).every(function (k) {
        var el = form.querySelector('[name="game[' + k + ']"]') || form.querySelector('[name="engine[' + k + ']"]');
        var val;
        if (el) {
          val = el.type === 'checkbox' ? (el.checked ? '1' : '0') : el.value;
        } else if (Object.prototype.hasOwnProperty.call(fixed, k)) {
          val = norm(fixed[k]);   // parámetro fijado por la publicación (p. ej., subasta inglesa u holandesa)
        } else {
          return true;
        }
        var want = cond[k];
        return Array.isArray(want) ? want.map(norm).indexOf(val) >= 0 : norm(want) === val;
      });
      f.hidden = !ok;
    });

    var veto = q('[name="game[veto]"]');
    var elic = form.querySelector('[data-param="elicitation"]');
    if (veto && elic) { elic.hidden = !veto.checked; }

    var rounds = q('[name="engine[rounds]"]');
    var multi = rounds && parseInt(rounds.value, 10) > 1;
    ['matching', 'payment_rule', 'results_seconds'].forEach(function (k) {
      var f = form.querySelector('[data-param="' + k + '"]');
      if (f) { f.hidden = !multi; }
    });

    var ds = q('[name="engine[decision_seconds]"]');
    var tp = form.querySelector('[data-param="timeout_policy"]');
    if (tp && ds) { tp.hidden = parseInt(ds.value, 10) === 0; }

    var modality = q('[name="engine[modality]"]');
    var matching = form.querySelector('[data-param="matching"]');
    if (matching && modality && modality.value === 'individual') { matching.hidden = true; }
  }
  form.addEventListener('change', sync);
  form.addEventListener('input', sync);
  sync();
})();

// Vista previa de la población de agentes: porcentaje de cada perfil según los pesos.
(function () {
  'use strict';
  var inputs = document.querySelectorAll('[data-mix]'), out = document.querySelector('[data-mix-preview]');
  if (!inputs.length || !out) { return; }
  function upd() {
    var w = [], tot = 0;
    inputs.forEach(function (i) { var x = parseInt(i.value || '0', 10); if (x > 0) { w.push([i.closest('.field').querySelector('label').textContent, x]); tot += x; } });
    out.textContent = w.length > 1 ? 'Composición esperada: ' + w.map(function (p) { return p[0] + ' ' + Math.round(100 * p[1] / tot) + ' %'; }).join(' · ') : 'Sin mezcla: todos los agentes usarán el perfil elegido arriba.';
  }
  inputs.forEach(function (i) { i.addEventListener('input', upd); });
  upd();
})();
