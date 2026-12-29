/* RAM LAB · cuestionario del participante: preguntas condicionales y tiempo de respuesta */
(function () {
  'use strict';
  var form = document.querySelector('form.questionnaire');
  if (!form) { return; }
  var started = Date.now();
  if (form.hasAttribute('data-preview')) {
    form.addEventListener('submit', function (e) { e.preventDefault(); });
  }
  function answer(code) {
    var els = form.querySelectorAll('[name="' + code + '"], [name="' + code + '[]"]');
    var vals = [];
    els.forEach(function (el) {
      if ((el.type === 'radio' || el.type === 'checkbox') && !el.checked) { return; }
      if (el.closest('fieldset') && el.closest('fieldset').hidden) { return; }
      if (el.value !== '') { vals.push(el.value); }
    });
    return vals;
  }
  function sync() {
    form.querySelectorAll('[data-show-if]').forEach(function (fs) {
      var c = JSON.parse(fs.getAttribute('data-show-if'));
      fs.hidden = answer(c.code).indexOf(String(c.equals)) < 0;
    });
  }
  form.addEventListener('change', sync);
  sync();
  form.addEventListener('submit', function () {
    var rt = form.querySelector('[name="rt_ms"]');
    if (rt) { rt.value = Date.now() - started; }
  });
})();
