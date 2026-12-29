/* RAM LAB · utilidades comunes (sin dependencias) */
(function () {
  'use strict';

  var RL = window.RL = window.RL || {};
  var meta = document.querySelector('meta[name="csrf-token"]');
  RL.csrf = meta ? meta.getAttribute('content') : '';

  /** Petición JSON con CSRF. Devuelve {status, data}. */
  RL.api = function (method, url, body) {
    var opts = {
      method: method,
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json', 'X-CSRF-Token': RL.csrf },
      cache: 'no-store'
    };
    if (body !== undefined) {
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(body);
    }
    return fetch(url, opts).then(function (res) {
      if (res.status === 304) { return { status: 304, data: null }; }
      return res.json().catch(function () { return {}; }).then(function (data) {
        return { status: res.status, data: data };
      });
    });
  };

  RL.uuid = function () {
    if (window.crypto && crypto.randomUUID) { return crypto.randomUUID(); }
    var b = new Uint8Array(16);
    (window.crypto || window.msCrypto).getRandomValues(b);
    b[6] = (b[6] & 0x0f) | 0x40; b[8] = (b[8] & 0x3f) | 0x80;
    var h = Array.prototype.map.call(b, function (x) { return ('0' + x.toString(16)).slice(-2); }).join('');
    return h.slice(0, 8) + '-' + h.slice(8, 12) + '-' + h.slice(12, 16) + '-' + h.slice(16, 20) + '-' + h.slice(20);
  };

  RL.esc = function (s) {
    return String(s === null || s === undefined ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  };

  RL.fmt = function (n, d) {
    if (n === null || n === undefined || n === '') { return '—'; }
    return Number(n).toLocaleString('es-BO', { maximumFractionDigits: d === undefined ? 1 : d });
  };

  // Menú en móvil
  document.addEventListener('click', function (ev) {
    var t = ev.target.closest('[data-toggle-menu]');
    if (t) { document.getElementById('topbar').classList.toggle('open'); }
  });

  // Confirmación antes de enviar formularios sensibles
  document.addEventListener('submit', function (ev) {
    var f = ev.target;
    var msg = f.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) { ev.preventDefault(); return; }
    var btn = f.querySelector('button[type=submit]');
    if (btn && !f.hasAttribute('data-no-lock')) {
      setTimeout(function () { btn.disabled = true; }, 0);
    }
  });
})();
