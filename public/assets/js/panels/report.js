/* RAM LAB · informe imprimible */
document.addEventListener('DOMContentLoaded', function () {
  var b = document.querySelector('[data-print]');
  if (b) { b.addEventListener('click', function () { window.print(); }); }
});
