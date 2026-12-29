/* RAM LAB · editor de preguntas: muestra solo los campos del tipo elegido */
(function () {
  'use strict';
  var form = document.getElementById('qbuilder');
  if (!form) { return; }
  function sync() {
    var t = form.type.value;
    form.querySelectorAll('[data-for]').forEach(function (el) {
      el.hidden = el.getAttribute('data-for').split(' ').indexOf(t) < 0;
    });
  }
  form.type.addEventListener('change', sync);
  sync();
})();
