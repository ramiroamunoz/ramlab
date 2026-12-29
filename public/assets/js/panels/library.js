/* RAM LAB · búsqueda y filtro de la biblioteca */
(function () {
  'use strict';
  var q = document.querySelector('[data-q]');
  if (!q) { return; }
  var chips = document.querySelectorAll('[data-cat].chip');
  var cards = document.querySelectorAll('[data-game]');
  var sections = document.querySelectorAll('[data-section]');
  var count = document.querySelector('[data-count]');
  var none = document.querySelector('[data-none]');
  var cat = '';

  function norm(s) { return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); }

  function apply() {
    var terms = norm(q.value.trim()).split(/\s+/).filter(Boolean);
    var shown = 0;
    cards.forEach(function (c) {
      var text = norm(c.dataset.search);
      var ok = (!cat || c.dataset.cat === cat) && terms.every(function (t) {
        // Un número solo coincide con números completos: «2» no debe traer el 26.
        if (/^\d+$/.test(t)) { return new RegExp('(^|[^0-9])0?' + t + '([^0-9]|$)').test(text); }
        return text.indexOf(t) >= 0;
      });
      c.hidden = !ok;
      if (ok) { shown++; }
    });
    sections.forEach(function (s) { s.hidden = !s.querySelector('[data-game]:not([hidden])'); });
    count.textContent = shown === 1 ? '1 juego' : shown + ' juegos';
    none.hidden = shown > 0;
  }

  chips.forEach(function (b) {
    b.addEventListener('click', function () {
      cat = b.dataset.cat;
      chips.forEach(function (x) { x.classList.toggle('on', x === b); });
      apply();
    });
  });
  q.addEventListener('input', apply);
  if (location.hash.length > 1) { q.value = decodeURIComponent(location.hash.slice(1)); apply(); }
})();
