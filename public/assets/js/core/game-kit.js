/* RAM LAB · componentes de interfaz compartidos por los módulos de juego */
(function () {
  'use strict';
  var RL = window.RL;
  var K = window.RLKit = {};

  K.card = function (html, cls) { return '<div class="card' + (cls ? ' ' + cls : '') + '">' + html + '</div>'; };
  K.badge = function (text) { return '<span class="rolebadge">' + RL.esc(text) + '</span>'; };
  K.num = function (n, d) { return RL.fmt(n, d === undefined ? 2 : d); };
  K.money = function (n, unit, d) { return K.num(n, d) + ' ' + RL.esc(unit || ''); };

  /** Selector numérico con deslizador y botones − / +. Devuelve HTML; usar bindPicker después. */
  K.picker = function (opts) {
    return '<div class="field" style="margin-top:14px" data-picker>' +
      '<input type="range" min="' + opts.min + '" max="' + opts.max + '" step="' + (opts.step || 1) + '" value="' + opts.value + '" data-range aria-label="' + RL.esc(opts.label || 'Valor') + '">' +
      '<div class="row between" style="margin-top:4px;flex-wrap:nowrap">' +
      '<button type="button" class="btn small ghost" data-dec aria-label="Disminuir">−</button>' +
      '<div class="bigvalue" data-big style="font-size:2.4rem;flex:1"></div>' +
      '<button type="button" class="btn small ghost" data-inc aria-label="Aumentar">+</button></div>' +
      (opts.extra || '') + '</div>';
  };

  K.bindPicker = function (box, opts, onChange) {
    var r = box.querySelector('[data-range]');
    var big = box.querySelector('[data-big]');
    var step = opts.step || 1;
    function upd() {
      var x = parseInt(r.value, 10);
      big.innerHTML = RL.esc(K.num(x, 0)) + (opts.suffix ? ' <small>' + RL.esc(opts.suffix(x)) + '</small>' : '');
      onChange(x);
    }
    box.querySelector('[data-dec]').addEventListener('click', function () { r.value = Math.max(opts.min, parseInt(r.value, 10) - step); upd(); });
    box.querySelector('[data-inc]').addEventListener('click', function () { r.value = Math.min(opts.max, parseInt(r.value, 10) + step); upd(); });
    r.addEventListener('input', upd);
    upd();
  };

  /** Deshabilita los botones mientras se envía; los rehabilita si el envío falla. */
  K.send = function (stage, submit, action, payload) {
    var btns = stage.querySelectorAll('button');
    btns.forEach(function (b) { b.disabled = true; });
    return submit(action, payload).then(function (ok) {
      if (!ok) { btns.forEach(function (b) { b.disabled = false; }); }
      return ok;
    });
  };

  K.wait = function (badgeText, text) {
    return '<div class="card waitbox">' + (badgeText ? K.badge(badgeText) : '') +
      '<div class="spinner" style="margin-top:18px"></div><p class="muted" style="margin:0">' + RL.esc(text) + '</p></div>';
  };

  /** Bloque de resultado: veredicto, línea y cifras. */
  K.outcome = function (o) {
    return '<div class="card outcome">' + (o.badge ? K.badge(o.badge) : '') +
      (o.verdict ? '<div class="verdict ' + (o.good ? 'yes' : 'no') + '" style="margin-top:14px">' + RL.esc(o.verdict) + '</div>' : '') +
      (o.line ? '<p class="muted">' + o.line + '</p>' : '') +
      '<div class="grid g2" style="margin-top:12px">' + (o.cells || []).map(function (c, i) {
        return '<div><div class="small muted">' + RL.esc(c[0]) + '</div><div class="bigvalue" style="font-size:2rem' + (i ? ';color:var(--rl-muted)' : '') + '">' + RL.esc(c[1]) + '</div></div>';
      }).join('') + '</div>' + (o.after || '') + '</div>';
  };

  K.excluded = function () {
    return '<div class="card outcome"><div class="verdict no">Ronda sin resultado</div><p class="muted">No se decidió a tiempo; esta ronda cuenta como cero.</p></div>';
  };

  /** Tabla pequeña de miembros anónimos (A, B, C…). rows: [[letra, valor, esYo]] */
  K.members = function (title, rows, unit) {
    return '<div class="table-wrap" style="margin-top:12px"><table><thead><tr><th>' + RL.esc(title) + '</th><th class="num">' + RL.esc(unit || '') + '</th></tr></thead><tbody>' +
      rows.map(function (r) {
        return '<tr' + (r[2] ? ' style="font-weight:700"' : '') + '><td>Miembro ' + RL.esc(r[0]) + (r[2] ? ' (usted)' : '') + '</td><td class="num">' + RL.esc(r[1]) + '</td></tr>';
      }).join('') + '</tbody></table></div>';
  };
})();
