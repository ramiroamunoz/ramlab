<?php
\RamLab\Core\View::set('title', 'Análisis · ' . $e['title']);
\RamLab\Core\View::set('scripts', [asset('js/vendor.chart.umd.min.js'), asset('js/panels/analysis.js')]);
$opt = static function (array $list, bool $none = false, string $noneLabel = 'Sin agrupar') {
    $groups = [];
    foreach ($list as $v) {
        $groups[$v['source']][] = $v;
    }
    $h = $none ? '<option value="">' . e($noneLabel) . '</option>' : '';
    foreach (['diseño' => 'Diseño', 'juego' => 'Juego', 'cuestionario' => 'Cuestionarios'] as $k => $l) {
        if (empty($groups[$k])) {
            continue;
        }
        $h .= '<optgroup label="' . e($l) . '">';
        foreach ($groups[$k] as $v) {
            $h .= '<option value="' . e($v['code']) . '"' . (isset($v['byParticipant']) ? ' data-bypart="' . ($v['byParticipant'] ? '1' : '0') . '"' : '') . '>' . e($v['code'] . ' · ' . mb_strimwidth($v['label'], 0, 70, '…')) . '</option>';
        }
        $h .= '</optgroup>';
    }
    return $h;
};
?>
<div class="pagehead">
  <div><div class="eyebrow"><a href="<?= e(url('lab/experimentos/' . $e['id'])) ?>"><?= e($e['title']) ?></a></div><h1>Análisis avanzado</h1>
    <p>Comparaciones, series por ronda, tablas de contingencia y relación entre juego y cuestionarios. Todo es descriptivo y cada vista trae el guion de R que la reproduce desde el paquete de análisis.</p></div>
  <a class="btn ghost" href="<?= e(url('lab/experimentos/' . $e['id'] . '/resultados')) ?>">Volver a resultados</a>
</div>

<?php if ($empty): ?>
  <div class="card empty">Todavía no hay datos. El análisis estará disponible cuando termine al menos una ronda.</div>
<?php else: ?>
<form class="card flat analysis-form" id="analysis" data-url="<?= e(url('api/lab/experimentos/' . $e['id'] . '/analisis')) ?>" data-script="<?= e(url('lab/experimentos/' . $e['id'] . '/analisis/guion.R')) ?>">
  <div class="tabs" role="tablist">
    <button type="button" class="tab on" data-tipo="compare" role="tab">Comparar grupos</button>
    <button type="button" class="tab" data-tipo="longitudinal" role="tab">Evolución por ronda</button>
    <button type="button" class="tab" data-tipo="crosstab" role="tab">Tabla de contingencia</button>
    <button type="button" class="tab" data-tipo="association" role="tab">Juego y cuestionarios</button>
  </div>
  <div class="row filters">
    <div data-for="compare longitudinal"><label for="var">Variable</label><select id="var" name="var"><?= $opt($catalog['outcomes']) ?></select></div>
    <div data-for="compare longitudinal"><label for="por">Agrupar por</label><select id="por" name="por"><?= $opt($catalog['factors'], true) ?></select></div>
    <div data-for="crosstab"><label for="a">Filas</label><select id="a" name="a"><?= $opt($catalog['factors']) ?></select></div>
    <div data-for="crosstab"><label for="b">Columnas</label><select id="b" name="b"><?= $opt($catalog['factors']) ?></select></div>
    <div data-for="association"><label for="x">Variable X</label><select id="x" name="x"><?= $opt($catalog['outcomes']) ?></select></div>
    <div data-for="association"><label for="y">Variable Y</label><select id="y" name="y"><?= $opt($catalog['outcomes']) ?></select></div>
    <div data-for="compare crosstab association"><label for="unidad">Unidad de análisis</label>
      <select id="unidad" name="unidad"><option value="participant">Participante (promedio de sus rondas)</option><option value="observation">Observación (participante × ronda)</option></select></div>
    <div><label for="sesion">Sesión</label><select id="sesion" name="sesion"><option value="">Todas</option><?php foreach ($sessions as $s): ?><option value="<?= e($s['access_code']) ?>"><?= e($s['access_code']) ?><?= $s['label'] ? ' · ' . e($s['label']) : '' ?></option><?php endforeach; ?></select></div>
    <label class="check"><input type="checkbox" name="humanos" value="1" checked> Solo participantes humanos</label>
  </div>
  <input type="hidden" name="tipo" value="compare">
</form>

<div class="flash error" data-error hidden></div>
<div data-out></div>

<div class="card" data-rcard style="margin-top:18px">
  <div class="cardhead"><h3>Reproducir en R</h3><a class="btn small navy" data-dl href="#">Descargar guion .R</a></div>
  <p class="small muted" style="margin-top:0">Ejecútelo en la carpeta del <a href="<?= e(url('lab/experimentos/' . $e['id'] . '/resultados#exportar')) ?>">paquete de análisis</a> exportado con el mismo filtro de agentes. Usa solo R base y obtiene las mismas cifras de esta pantalla.</p>
  <pre class="code" data-r></pre>
</div>

<div class="card flat small muted" style="margin-top:18px">
  <strong>Cómo leer estas cifras.</strong> Los cuantiles siguen la definición de tipo 7 (la predeterminada de R) y la desviación estándar usa n − 1. La d de Cohen es una diferencia estandarizada con desviación combinada; describe el tamaño de la diferencia, no su significación. Con la unidad «observación», las rondas de una misma persona y las personas de un mismo grupo no son independientes: para inferir, use modelos que lo consideren (por ejemplo, modelos mixtos con participante y grupo como efectos aleatorios) en R, SPSS o Jamovi.
</div>
<?php endif; ?>
