<?php
\RamLab\Core\View::set('title', 'Resultados · ' . $e['title']);
\RamLab\Core\View::set('scripts', [asset('js/vendor.chart.umd.min.js'), asset('js/panels/results.js')]);
$sel = (string) ($_GET['sesion'] ?? '');
?>
<div class="pagehead">
  <div><div class="eyebrow"><a href="<?= e(url('lab/experimentos/' . $e['id'])) ?>"><?= e($e['title']) ?></a></div><h1>Resultados</h1><p>Indicadores calculados en cada consulta a partir de los registros originales de decisiones.</p></div>
  <div class="row"><a class="btn ghost" href="<?= e(url('lab/experimentos/' . $e['id'] . '/analisis')) ?>">Análisis avanzado</a><a class="btn navy" href="#exportar">Exportar datos</a></div>
</div>

<div class="card flat" style="margin-bottom:18px">
  <form class="row" id="filters" data-url="<?= e(url('api/lab/experimentos/' . $e['id'] . '/resultados')) ?>">
    <label for="sesion" style="margin:0">Sesión</label>
    <select id="sesion" name="sesion" style="max-width:280px">
      <option value="">Todas las sesiones</option>
      <?php foreach ($sessions as $s): ?><option value="<?= e($s['access_code']) ?>" <?= $sel === $s['access_code'] ? 'selected' : '' ?>><?= e($s['access_code']) ?><?= $s['label'] ? ' · ' . e($s['label']) : '' ?></option><?php endforeach; ?>
    </select>
    <?php if (count($conditions) > 1): ?>
    <label for="condicion" style="margin:0 0 0 12px">Condición</label>
    <select id="condicion" name="condicion" style="max-width:220px">
      <option value="">Todas</option>
      <?php foreach ($conditions as $c): ?><option value="<?= e($c['code']) ?>"><?= e($c['code']) ?> · <?= e($c['label']) ?></option><?php endforeach; ?>
    </select>
    <?php endif; ?>
    <label class="check" style="margin:0 0 0 12px"><input type="checkbox" name="humanos" value="1" checked> Solo participantes humanos</label>
    <span class="small muted" data-updated style="margin-left:auto"></span>
  </form>
</div>

<div data-empty class="card empty" hidden>Todavía no hay rondas resueltas para mostrar.</div>
<div data-content hidden>
  <div class="grid g4" data-kpis style="margin-bottom:18px"></div>
  <div class="grid g2" data-charts></div>
  <div class="card" style="margin-top:18px">
    <h3>Estadística descriptiva</h3>
    <div class="table-wrap"><table>
      <thead><tr><th>Variable</th><th class="num">n</th><th class="num">Media</th><th class="num">Mediana</th><th class="num">DE</th><th class="num">Mín.</th><th class="num">Máx.</th></tr></thead>
      <tbody data-desc></tbody>
    </table></div>
    <p class="small muted" style="margin:12px 0 0">Las pruebas inferenciales no se calculan aquí: exporte los datos y analícelos en SPSS, Jamovi o R, donde puede verificar los supuestos de cada prueba.</p>
  </div>
  <div class="card" data-condcard hidden style="margin-top:18px">
    <h3>Comparación descriptiva por condición</h3>
    <div class="table-wrap"><table>
      <thead><tr><th>Condición</th><th class="num">Participantes</th><th class="num">Observaciones</th><th class="num">Pago medio</th><th class="num">Mediana</th><th class="num">DE</th></tr></thead>
      <tbody data-conds></tbody>
    </table></div>
    <p class="small muted" style="margin:12px 0 0">Observaciones de una misma persona y de un mismo grupo no son independientes: considérelo al elegir la prueba.</p>
  </div>
  <div class="card" style="margin-top:18px">
    <h3>Totales de control</h3>
    <p class="small muted" style="margin:0 0 8px">Los archivos exportados con el mismo filtro de agentes reproducen exactamente estos valores; los guiones de SPSS y R los verifican al abrir los datos.</p>
    <dl class="kv" data-totals></dl>
  </div>
</div>

<div class="card" id="exportar" style="margin-top:18px">
  <div class="cardhead"><h2>Exportar datos</h2><span class="tag <?= e($e['purpose']) ?>"><?= $e['purpose'] === 'research' ? 'Datos de investigación' : 'Datos de docencia' ?></span></div>
  <p class="small" style="margin-top:0"><?= $e['purpose'] === 'research'
    ? 'Los archivos incluyen la procedencia completa: semilla, hash de la configuración, condiciones, versiones del consentimiento aceptadas y referencia ética.'
    : 'Datos de una actividad de clase. Los archivos lo indican expresamente y no deben usarse en publicaciones ni mezclarse con datos de investigación.' ?></p>
  <label class="check small"><input type="checkbox" data-exp-humans checked> Exportar solo participantes humanos (sin agentes programados)</label>
  <div class="grid g3" style="margin-top:12px">
    <a class="btn primary" data-exp="paquete" href="<?= e(url('lab/experimentos/' . $e['id'] . '/exportar/paquete')) ?>">Paquete de análisis (ZIP)</a>
    <a class="btn navy" data-exp="sav" href="<?= e(url('lab/experimentos/' . $e['id'] . '/exportar/sav')) ?>">SPSS y jamovi (SAV)</a>
    <a class="btn ghost" data-exp="xlsx" href="<?= e(url('lab/experimentos/' . $e['id'] . '/exportar/xlsx')) ?>">Libro Excel (XLSX)</a>
    <a class="btn ghost" data-exp="informe" href="<?= e(url('lab/experimentos/' . $e['id'] . '/exportar/informe')) ?>" target="_blank" rel="noopener">Informe imprimible (PDF)</a>
    <a class="btn ghost" data-exp="csv" href="<?= e(url('lab/experimentos/' . $e['id'] . '/exportar/csv')) ?>">Datos (CSV)</a>
    <a class="btn ghost" data-exp="decisiones" href="<?= e(url('lab/experimentos/' . $e['id'] . '/exportar/decisiones')) ?>">Registro de decisiones (CSV)</a>
    <a class="btn ghost" data-exp="json" href="<?= e(url('lab/experimentos/' . $e['id'] . '/exportar/json')) ?>">Todo en JSON</a>
  </div>
  <p class="small muted" style="margin:12px 0 0">El archivo SAV se abre directamente en IBM SPSS, PSPP y jamovi con etiquetas, valores y niveles de medida. El paquete contiene además datos.csv, diccionario, registro de decisiones, bitácora de eventos, procedencia y guiones para SPSS (también PSPP) y R. El PDF lo genera su navegador desde el informe: Imprimir &gt; Guardar como PDF.</p>
  <?php if ($exports): ?>
  <details class="small" style="margin-top:12px"><summary>Exportaciones recientes</summary>
    <table><tbody><?php foreach ($exports as $x): ?><tr><td><?= e(fmt_dt($x['created_at'])) ?></td><td><?= e($x['name']) ?></td><td class="mono"><?= e($x['format']) ?></td><td class="num"><?= (int) $x['rows_count'] ?> filas</td></tr><?php endforeach; ?></tbody></table>
  </details>
  <?php endif; ?>
</div>
