/* RAM LAB · panel de resultados genérico (Chart.js local).
   El servidor entrega {kpis, charts, table}; cada juego define su contenido. */
(function () {
  'use strict';
  var form = document.getElementById('filters');
  if (!form || !window.Chart) { return; }
  var RL = window.RL;
  var charts = [];
  var PALETTE = ['#142B4F', '#FF246C', '#6B4FBB', '#E8A33D', '#1F8A5B', '#9E005D'];
  Chart.defaults.font.family = '"Inter Tight", system-ui, sans-serif';
  Chart.defaults.color = '#6A7383';

  // Los indicadores llegan como número o como texto («33.3 %», «94–97»); los decimales se muestran con coma.
  function fmt(v) {
    if (typeof v === 'number') { return RL.fmt(v); }
    return RL.esc(String(v).replace(/(\d)\.(\d)/g, '$1,$2'));
  }

  function renderKpis(list) {
    var box = document.querySelector('[data-kpis]');
    box.className = 'grid ' + (list.length >= 5 ? 'g5' : 'g4');
    box.innerHTML = list.map(function (k) {
      return '<div class="card kpi"><div class="label">' + RL.esc(k.label) + '</div><div class="value">' + fmt(k.value) + '</div>' +
        (k.sub ? '<div class="sub">' + RL.esc(k.sub) + '</div>' : '') + '</div>';
    }).join('');
  }

  function renderCharts(list) {
    charts.forEach(function (c) { c.destroy(); });
    charts = [];
    var box = document.querySelector('[data-charts]');
    box.innerHTML = list.map(function (c, i) {
      return '<div class="card"><h3>' + RL.esc(c.title) + '</h3>' + (c.note ? '<p class="small muted">' + RL.esc(c.note) + '</p>' : '') +
        '<div class="chartbox"><canvas id="ch' + i + '" aria-label="' + RL.esc(c.title) + '"></canvas></div></div>';
    }).join('');
    list.forEach(function (c, i) {
      var hasY2 = c.series.some(function (s) { return s.axis === 'y2'; });
      var datasets = c.series.map(function (s, j) {
        var color = s.color || PALETTE[j % PALETTE.length];
        if (c.kind === 'scatter') {
          return {
            type: 'scatter', label: s.label, data: s.data, backgroundColor: color, borderColor: color,
            showLine: !!s.line, pointRadius: s.line ? 0 : 4, borderWidth: s.line ? 2 : 1, borderDash: s.dash ? [6, 4] : undefined,
            stepped: s.stepped || false
          };
        }
        return {
          type: s.type || (c.kind === 'line' ? 'line' : 'bar'), label: s.label, data: s.data,
          yAxisID: s.axis === 'y2' ? 'y2' : 'y', backgroundColor: color, borderColor: color,
          borderRadius: 4, tension: s.stepped ? 0 : 0.2, spanGaps: true, stepped: s.stepped || false,
          borderDash: s.dash ? [6, 4] : undefined, pointRadius: s.stepped ? 0 : 3
        };
      });
      var y = c.y || {};
      var scales = {
        y: { beginAtZero: true, min: y.min, max: y.max, title: { display: !!y.title, text: y.title }, grid: { color: '#E6EAF0' }, ticks: { precision: y.precision } },
        x: { grid: { display: false }, title: { display: !!(c.x && c.x.title), text: c.x ? c.x.title : '' } }
      };
      if (c.kind === 'scatter') {
        scales.x = { type: 'linear', min: c.x && c.x.min, max: c.x && c.x.max, title: { display: !!(c.x && c.x.title), text: c.x ? c.x.title : '' }, grid: { color: '#F0F2F6' } };
        scales.y.beginAtZero = y.min === undefined;
      }
      if (hasY2) {
        var y2 = c.y2 || {};
        scales.y2 = { position: 'right', min: y2.min, max: y2.max, title: { display: !!y2.title, text: y2.title }, grid: { display: false } };
      }
      charts.push(new Chart(document.getElementById('ch' + i), {
        type: c.kind === 'scatter' ? 'scatter' : c.kind === 'line' ? 'line' : 'bar',
        data: c.kind === 'scatter' ? { datasets: datasets } : { labels: c.labels, datasets: datasets },
        options: { maintainAspectRatio: false, interaction: c.kind === 'scatter' ? { mode: 'nearest', intersect: true } : { mode: 'index', intersect: false }, scales: scales, plugins: { legend: { display: datasets.length > 1 } } }
      }));
    });
  }

  function renderTable(rows) {
    document.querySelector('[data-desc]').innerHTML = rows.filter(function (r) { return r.n > 0; }).map(function (s) {
      return '<tr><td>' + RL.esc(s.label) + '</td><td class="num">' + s.n + '</td><td class="num">' + RL.fmt(s.mean, 2) + '</td><td class="num">' +
        RL.fmt(s.median, 2) + '</td><td class="num">' + RL.fmt(s.sd, 2) + '</td><td class="num">' + RL.fmt(s.min, 2) + '</td><td class="num">' + RL.fmt(s.max, 2) + '</td></tr>';
    }).join('');
  }

  function renderExtras(d) {
    var t = d.totals;
    document.querySelector('[data-totals]').innerHTML =
      '<dt>Observaciones (participante × ronda)</dt><dd>' + t.n_rows + '</dd>' +
      '<dt>Participantes</dt><dd>' + t.n_participants + '</dd>' +
      '<dt>Suma de pagos</dt><dd>' + RL.fmt(t.sum_payoff, 2) + '</dd>' +
      '<dt>Pago medio por observación</dt><dd>' + RL.fmt(t.mean_payoff, 3) + '</dd>';
    var c = d.conditions || [];
    document.querySelector('[data-condcard]').hidden = c.length < 2;
    document.querySelector('[data-conds]').innerHTML = c.map(function (r) {
      return '<tr><td class="mono">' + RL.esc(r.condition) + '</td><td class="num">' + r.participants + '</td><td class="num">' + r.rows +
        '</td><td class="num">' + RL.fmt(r.mean, 2) + '</td><td class="num">' + RL.fmt(r.median, 2) + '</td><td class="num">' + RL.fmt(r.sd, 2) + '</td></tr>';
    }).join('');
  }

  // Los enlaces de exportación siguen la casilla de agentes.
  var expH = document.querySelector('[data-exp-humans]');
  function syncExports() {
    document.querySelectorAll('[data-exp]').forEach(function (a) {
      var u = a.getAttribute('href').split('?')[0];
      a.setAttribute('href', u + (expH.checked ? '?humanos=1' : ''));
    });
  }
  if (expH) { expH.addEventListener('change', syncExports); syncExports(); }

  function load() {
    var p = new URLSearchParams(new FormData(form));
    if (!form.humanos.checked) { p.set('humanos', '0'); }
    RL.api('GET', form.dataset.url + '?' + p.toString()).then(function (r) {
      if (r.status !== 200 || !r.data.ok) { return; }
      var d = r.data;
      document.querySelector('[data-empty]').hidden = !d.empty;
      document.querySelector('[data-content]').hidden = !!d.empty;
      document.querySelector('[data-updated]').textContent = 'Actualizado ' + new Date().toLocaleTimeString('es-BO');
      if (d.empty) { return; }
      renderKpis(d.kpis);
      var sig = JSON.stringify(d.charts);
      if (sig !== load._sig) { renderCharts(d.charts); load._sig = sig; }
      renderTable(d.table);
      renderExtras(d);
    });
  }
  form.addEventListener('change', function () { load._sig = null; load(); });
  form.addEventListener('submit', function (e) { e.preventDefault(); load(); });
  load();
  setInterval(load, 10000);
})();
