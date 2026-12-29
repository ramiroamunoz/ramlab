/* RAM LAB · analítica avanzada (Chart.js local) */
(function () {
  'use strict';
  var form = document.getElementById('analysis');
  if (!form || !window.Chart) { return; }
  var RL = window.RL;
  var out = document.querySelector('[data-out]');
  var errBox = document.querySelector('[data-error]');
  var rBox = document.querySelector('[data-r]');
  var dl = document.querySelector('[data-dl]');
  var charts = [];
  var PALETTE = ['#142B4F', '#FF246C', '#6B4FBB', '#E8A33D', '#1F8A5B', '#9E005D', '#3C7DD9', '#807560', '#C8102E', '#2BA8A0', '#5D6675', '#B5651D'];
  Chart.defaults.font.family = '"Inter Tight", system-ui, sans-serif';
  Chart.defaults.color = '#6A7383';
  var pctMode = 'row';
  var last = null;

  function n(v, d) { return RL.fmt(v, d === undefined ? 2 : d); }
  function tipo() { return form.elements.tipo.value; }

  function params() {
    var p = new URLSearchParams();
    p.set('tipo', tipo());
    ['var', 'por', 'a', 'b', 'x', 'y', 'unidad', 'sesion'].forEach(function (k) { p.set(k, form.elements[k].value); });
    p.set('humanos', form.elements.humanos.checked ? '1' : '0');
    return p.toString();
  }

  function showFields() {
    form.querySelectorAll('[data-for]').forEach(function (el) {
      el.hidden = el.getAttribute('data-for').split(' ').indexOf(tipo()) < 0;
    });
  }

  function canvas(id, title, note) {
    return '<div class="card"><h3>' + RL.esc(title) + '</h3>' + (note ? '<p class="small muted">' + RL.esc(note) + '</p>' : '') +
      '<div class="chartbox"><canvas id="' + id + '"></canvas></div></div>';
  }

  function label(sel) {
    var o = form.elements[sel].selectedOptions[0];
    return o ? o.textContent.replace(/^[^·]+· /, '') : '';
  }

  function unitText(u) { return u === 'observation' ? 'observaciones (participante × ronda)' : 'participantes (promedio de sus rondas)'; }

  function load() {
    errBox.hidden = true;
    dl.setAttribute('href', form.getAttribute('data-script') + '?' + params());
    RL.api('GET', form.getAttribute('data-url') + '?' + params()).then(function (res) {
      var d = res.data || {};
      charts.forEach(function (c) { c.destroy(); });
      charts = [];
      document.querySelector('[data-rcard]').hidden = !d.ok;
      if (!d.ok) { errBox.textContent = d.error || 'No se pudo calcular.'; errBox.hidden = false; out.innerHTML = ''; rBox.textContent = ''; return; }
      if (d.ok === undefined) { return; }
      last = d;
      rBox.textContent = d.r;
      ({ compare: compare, longitudinal: longitudinal, crosstab: crosstab, association: association })[d.kind](d);
    }).catch(function () {
      errBox.textContent = 'No se pudo conectar con el servidor.';
      errBox.hidden = false;
    });
  }

  /* --------------------------------------------------------------- Comparar */
  function compare(d) {
    var t = d.table;
    var head = '<tr><th>Grupo</th><th class="num">n</th><th class="num">Media</th><th class="num">DE</th><th class="num">Mín.</th><th class="num">Q1</th><th class="num">Mediana</th><th class="num">Q3</th><th class="num">Máx.</th>' +
      (d.by ? '<th class="num">Dif. con ref.</th><th class="num">d de Cohen</th>' : '') + '</tr>';
    var body = t.map(function (r) {
      return '<tr><td>' + RL.esc(r.label) + (d.by && r.level === d.reference ? ' <span class="tag">referencia</span>' : '') + '</td><td class="num">' + r.n + '</td><td class="num">' + n(r.mean) + '</td><td class="num">' + n(r.sd) +
        '</td><td class="num">' + n(r.min) + '</td><td class="num">' + n(r.q1) + '</td><td class="num">' + n(r.median) + '</td><td class="num">' + n(r.q3) + '</td><td class="num">' + n(r.max) + '</td>' +
        (d.by ? '<td class="num">' + n(r.diff) + '</td><td class="num">' + n(r.d) + '</td>' : '') + '</tr>';
    }).join('');
    out.innerHTML = '<div class="card"><h3>' + RL.esc(label('var')) + (d.by ? ' según ' + RL.esc(label('por')) : '') + '</h3>' +
      '<p class="small muted">Unidad: ' + unitText(d.unit) + (d.missing ? ' · ' + d.missing + ' sin dato excluidos' : '') + '</p>' +
      '<div class="table-wrap"><table><thead>' + head + '</thead><tbody>' + body + '</tbody></table></div></div>' +
      canvas('c1', 'Distribución por grupo', 'Caja: del primer al tercer cuartil; línea fina: mínimo a máximo; raya: mediana; rombo: media.');
    var labels = t.map(function (r) { return r.label; });
    charts.push(new Chart(document.getElementById('c1'), {
      data: {
        labels: labels,
        datasets: [
          { type: 'line', label: 'Media', order: 1, data: t.map(function (r) { return r.mean; }), showLine: false, pointStyle: 'rectRot', pointRadius: 6, backgroundColor: '#FF246C', borderColor: '#FF246C' },
          { type: 'line', label: 'Mediana', order: 2, data: t.map(function (r) { return r.median; }), showLine: false, pointStyle: 'line', pointRadius: 36, pointBorderWidth: 3, borderColor: '#142B4F', backgroundColor: '#142B4F' },
          { type: 'bar', label: 'Q1–Q3', order: 3, data: t.map(function (r) { return [r.q1, r.q3]; }), backgroundColor: '#DCD3F3', borderColor: '#6B4FBB', borderWidth: 1.5, maxBarThickness: 72, barPercentage: 0.5, grouped: false },
          { type: 'bar', label: 'Mín.–máx.', order: 4, data: t.map(function (r) { return [r.min, r.max]; }), backgroundColor: '#8C93A1', barThickness: 2, grouped: false }
        ]
      },
      options: { maintainAspectRatio: false, scales: { y: { grid: { color: '#E6EAF0' } }, x: { grid: { display: false } } }, plugins: { legend: { position: 'bottom' } } }
    }));
  }

  /* ----------------------------------------------------------- Longitudinal */
  function longitudinal(d) {
    var rounds = {};
    d.series.forEach(function (s) { s.rounds.forEach(function (r) { rounds[r.round] = true; }); });
    var xs = Object.keys(rounds).map(Number).sort(function (a, b) { return a - b; });
    var rows = d.series.map(function (s) {
      return '<tr><td>' + RL.esc(s.label) + '</td><td class="num">' + n(s.first) + '</td><td class="num">' + n(s.last) + '</td><td class="num">' + n(s.last !== null && s.first !== null ? s.last - s.first : null) +
        '</td><td class="num">' + n(s.slope, 3) + '</td><td class="num">' + (s.within.n || '—') + '</td><td class="num">' + n(s.within.mean) + '</td><td class="num">' + n(s.within.sd) + '</td></tr>';
    }).join('');
    var detail = d.series.map(function (s) {
      return s.rounds.map(function (r) {
        return '<tr><td>' + RL.esc(s.label) + '</td><td class="num">' + r.round + '</td><td class="num">' + r.n + '</td><td class="num">' + n(r.mean) + '</td><td class="num">' + n(r.sd) + '</td><td class="num">' + n(r.se) + '</td><td class="num">' + n(r.median) + '</td></tr>';
      }).join('');
    }).join('');
    out.innerHTML = '<div class="card"><h3>Evolución de ' + RL.esc(label('var')) + '</h3>' +
      '<p class="small muted">Rondas ' + d.first_round + ' a ' + d.last_round + '. La pendiente es el cambio medio por ronda de una recta de mínimos cuadrados sobre todas las observaciones; el cambio dentro de la persona compara a cada participante consigo mismo entre la primera y la última ronda.</p>' +
      '<div class="table-wrap"><table><thead><tr><th>Grupo</th><th class="num">Media 1.ª ronda</th><th class="num">Media última</th><th class="num">Diferencia</th><th class="num">Pendiente por ronda</th><th class="num">n intra</th><th class="num">Cambio intra (media)</th><th class="num">DE</th></tr></thead><tbody>' + rows + '</tbody></table></div></div>' +
      '<div class="grid g2">' + canvas('c1', 'Media por ronda', 'Las barras verticales indican ± 1 error estándar.') + canvas('c2', 'Trayectorias individuales', d.trajectories.length >= 60 ? 'Se muestran las primeras 60 personas.' : 'Cada línea es una persona.') + '</div>' +
      '<div class="card"><details><summary>Detalle por ronda</summary><div class="table-wrap"><table><thead><tr><th>Grupo</th><th class="num">Ronda</th><th class="num">n</th><th class="num">Media</th><th class="num">DE</th><th class="num">EE</th><th class="num">Mediana</th></tr></thead><tbody>' + detail + '</tbody></table></div></details></div>';
    var ds = [];
    d.series.forEach(function (s, i) {
      var color = PALETTE[i % PALETTE.length];
      var by = {};
      s.rounds.forEach(function (r) { by[r.round] = r; });
      ds.push({ type: 'line', label: s.label, data: xs.map(function (x) { return by[x] ? by[x].mean : null; }), borderColor: color, backgroundColor: color, tension: 0.15, spanGaps: true, pointRadius: 3 });
      ds.push({ type: 'bar', label: s.label + ' ± EE', data: xs.map(function (x) { var r = by[x]; return r && r.se !== null ? [r.mean - r.se, r.mean + r.se] : null; }), backgroundColor: color, barPercentage: 0.04, categoryPercentage: 1, grouped: false });
    });
    charts.push(new Chart(document.getElementById('c1'), {
      data: { labels: xs, datasets: ds },
      options: { maintainAspectRatio: false, scales: { x: { title: { display: true, text: 'Ronda' }, grid: { display: false } }, y: { grid: { color: '#E6EAF0' } } },
        plugins: { legend: { position: 'bottom', labels: { filter: function (it) { return it.text.indexOf('± EE') < 0; } } } } }
    }));
    charts.push(new Chart(document.getElementById('c2'), {
      type: 'scatter',
      data: { datasets: d.trajectories.map(function (t) { return { label: t.label, data: t.points, showLine: true, borderColor: 'rgba(20,43,79,.22)', backgroundColor: 'rgba(20,43,79,.35)', pointRadius: 1.5, borderWidth: 1.2 }; }) },
      options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { type: 'linear', ticks: { stepSize: 1 }, title: { display: true, text: 'Ronda' } }, y: { grid: { color: '#E6EAF0' } } } }
    }));
  }

  /* -------------------------------------------------------- Contingencia */
  function crosstab(d) {
    var key = pctMode === 'row' ? 'row_pct' : 'col_pct';
    var head = '<tr><th>' + RL.esc(label('a')) + ' \\ ' + RL.esc(label('b')) + '</th>' + d.cols.map(function (c) { return '<th class="num">' + RL.esc(c.label) + '</th>'; }).join('') + '<th class="num">Total</th></tr>';
    var body = d.rows.map(function (r) {
      return '<tr><td>' + RL.esc(r.label) + '</td>' + r.cells.map(function (c) {
        return '<td class="num">' + c.n + ' <span class="muted small">(' + n(c[key], 1) + ' %)</span></td>';
      }).join('') + '<td class="num"><strong>' + r.total + '</strong></td></tr>';
    }).join('') + '<tr><td><strong>Total</strong></td>' + d.cols.map(function (c) { return '<td class="num"><strong>' + c.total + '</strong></td>'; }).join('') + '<td class="num"><strong>' + d.total + '</strong></td></tr>';
    out.innerHTML = '<div class="card"><div class="cardhead"><h3>Frecuencias</h3><div class="chips"><button type="button" class="chip' + (pctMode === 'row' ? ' on' : '') + '" data-pct="row">% por fila</button><button type="button" class="chip' + (pctMode === 'col' ? ' on' : '') + '" data-pct="col">% por columna</button></div></div>' +
      '<p class="small muted">Unidad: ' + unitText(d.unit) + (d.missing ? ' · ' + d.missing + ' sin dato excluidos' : '') + '. Tabla descriptiva: no incluye pruebas de independencia.</p>' +
      '<div class="table-wrap"><table><thead>' + head + '</thead><tbody>' + body + '</tbody></table></div></div>' +
      canvas('c1', 'Composición porcentual por ' + (pctMode === 'row' ? 'fila' : 'columna'));
    out.querySelectorAll('[data-pct]').forEach(function (b) { b.addEventListener('click', function () { pctMode = b.getAttribute('data-pct'); crosstab(last); }); });
    var byRow = pctMode === 'row';
    var labels = byRow ? d.rows.map(function (r) { return r.label; }) : d.cols.map(function (c) { return c.label; });
    var stacks = byRow ? d.cols : d.rows;
    charts.forEach(function (c) { c.destroy(); });
    charts = [new Chart(document.getElementById('c1'), {
      type: 'bar',
      data: { labels: labels, datasets: stacks.map(function (s, i) {
        return { label: s.label, backgroundColor: PALETTE[i % PALETTE.length], data: byRow ? d.rows.map(function (r) { return r.cells[i].row_pct; }) : d.cols.map(function (c, j) { return d.rows[i].cells[j].col_pct; }) };
      }) },
      options: { indexAxis: 'y', maintainAspectRatio: false, scales: { x: { stacked: true, max: 100, title: { display: true, text: '%' } }, y: { stacked: true, grid: { display: false } } }, plugins: { legend: { position: 'bottom' } } }
    })];
  }

  /* ---------------------------------------------------------- Asociación */
  function association(d) {
    var xs = d.points.map(function (p) { return p.x; });
    var lo = Math.min.apply(null, xs);
    var hi = Math.max.apply(null, xs);
    out.innerHTML = '<div class="grid g4">' +
      '<div class="card kpi"><div class="label">Casos con ambos datos</div><div class="value">' + d.n + '</div><div class="sub">' + unitText(d.unit) + '</div></div>' +
      '<div class="card kpi"><div class="label">r de Pearson</div><div class="value">' + n(d.pearson, 3) + '</div><div class="sub">relación lineal</div></div>' +
      '<div class="card kpi"><div class="label">Rho de Spearman</div><div class="value">' + n(d.spearman, 3) + '</div><div class="sub">relación monótona (rangos)</div></div>' +
      '<div class="card kpi"><div class="label">Pendiente</div><div class="value">' + n(d.slope, 3) + '</div><div class="sub">cambio en Y por unidad de X</div></div></div>' +
      canvas('c1', label('y') + ' según ' + label('x'), 'Cada punto es un ' + (d.unit === 'observation' ? 'participante en una ronda' : 'participante') + '; la recta es la de mínimos cuadrados. Correlación no implica causalidad.');
    var ds = [{ type: 'scatter', label: 'Casos', data: d.points, backgroundColor: 'rgba(107,79,187,.55)', pointRadius: 4 }];
    if (d.slope !== null && isFinite(lo)) {
      ds.push({ type: 'scatter', label: 'Recta', data: [{ x: lo, y: d.intercept + d.slope * lo }, { x: hi, y: d.intercept + d.slope * hi }], showLine: true, borderColor: '#FF246C', pointRadius: 0, borderWidth: 2 });
    }
    charts.push(new Chart(document.getElementById('c1'), {
      data: { datasets: ds },
      options: { maintainAspectRatio: false, plugins: { legend: { display: false } },
        scales: { x: { type: 'linear', title: { display: true, text: label('x') } }, y: { title: { display: true, text: label('y') }, grid: { color: '#E6EAF0' } } } }
    }));
  }

  form.querySelectorAll('[data-tipo]').forEach(function (b) {
    b.addEventListener('click', function () {
      form.querySelectorAll('[data-tipo]').forEach(function (x) { x.classList.toggle('on', x === b); });
      form.elements.tipo.value = b.getAttribute('data-tipo');
      showFields();
      load();
    });
  });
  form.addEventListener('change', load);
  // Valores iniciales razonables: pago por condición; en contingencia, dos factores distintos; en asociación, el último resultado del cuestionario frente al pago.
  if (form.elements.var.querySelector('option[value="payoff"]')) { form.elements.var.value = 'payoff'; }
  if (form.elements.por.querySelector('option[value="condition"]')) { form.elements.por.value = 'condition'; }
  if (form.elements.b.options.length > 1) { form.elements.b.selectedIndex = 1; }
  var xo = form.elements.x.options;
  if (xo.length > 1) { form.elements.y.value = 'payoff'; form.elements.x.selectedIndex = xo.length - 1; }
  showFields();
  load();
})();
