<?php
\RamLab\Core\View::set('title', $d['title']);
$g = $d['g'];
$manifest = \RamLab\Engine\Registry::manifest($g['module_key']);
$gp = $manifest['parameters'];
$ef = \RamLab\Engine\EngineParams::fields($manifest);
// Valores legibles: etiquetas del juego y del motor en lugar de claves internas.
$show = static function (array $def, $v): string {
    return match ($def['type'] ?? '') {
        'enum' => (string) ($def['values'][$v] ?? $v),
        'bool' => $v ? 'sí' : 'no',
        'mix' => $v ? implode(' · ', array_map(static fn ($k, $w) => ($def['values'][$k] ?? $k) . ' ' . round(100 * $w / array_sum($v)) . ' %', array_keys($v), $v)) : '',
        default => is_array($v) ? '' : (string) $v,
    };
};
$list = static function (array $vals, array $defs) use ($show): string {
    $out = [];
    foreach ($vals as $k => $v) {
        if (!isset($defs[$k])) {
            continue;
        }
        $txt = $show($defs[$k], $v);
        if ($txt === '' || ($k === 'bot_noise' && (int) $v === 0)) {
            continue;
        }
        $out[] = $defs[$k]['label'] . ': ' . $txt;
    }
    return implode(' · ', $out);
};
?>
<div class="pagehead cat-<?= e($g['cat_code']) ?>">
  <div class="gamehead gamecard cat-<?= e($g['cat_code']) ?>" style="border:0;box-shadow:none;padding:0;background:none"><span class="gameicon"><?= icon($g['icon']) ?></span>
    <div><div class="eyebrow">Diseño · <?= e(game_code($g['cat_code'], $g['catalog_no'])) ?> <?= e($g['title']) ?></div><h1><?= e($d['title']) ?></h1>
    <?php if (!empty($d['user'])): ?><div class="row" style="margin-top:6px"><span class="tag">De <?= e($d['author']) ?></span><span class="tag"><?= $d['visibility'] === 'shared' ? 'Compartido con los docentes' : 'Privado' ?></span><span class="tag">Aportado por un docente: RAM LAB no revisó su contenido</span></div><?php endif; ?></div></div>
  <a class="btn ghost" href="<?= e(url('lab/biblioteca/' . $d['game'])) ?>">Ficha del juego</a>
</div>
<div class="split">
  <article class="card ficha">
    <h2>Pregunta</h2><p><?= e($d['question']) ?></p>
    <?php if (!empty($d['summary'])): ?><p><?= e($d['summary']) ?></p><?php endif; ?>
    <h2>Condiciones</h2>
    <div class="table-wrap"><table><thead><tr><th>Código</th><th>Condición</th><th>Parámetros propios</th><th class="num">Peso</th></tr></thead><tbody>
    <?php foreach ($d['conditions'] as $c): ?>
      <tr><td><code><?= e($c['code']) ?></code></td><td><?= e($c['title']) ?></td>
        <td class="small"><?= e($list($c['params'] ?? [], $gp)) ?></td><td class="num"><?= (int) ($c['weight'] ?? 1) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <p class="small muted"><strong>Parámetros comunes del juego:</strong> <?= e($list(array_diff_key($d['params'] ?? [], array_flip(array_merge(...array_map(static fn ($c) => array_keys($c['params'] ?? []), $d['conditions'])))), $gp)) ?>.</p>
    <p class="small muted"><strong>Desarrollo de la partida:</strong> <?= e($list($d['engine'] ?? [], $ef)) ?>.</p>
    <?php if (!empty($d['expected'])): ?><h2>Qué se espera observar</h2><p><?= e($d['expected']) ?></p><?php endif; ?>
    <?php if (!empty($d['minimum'])): ?><h2>Participantes</h2><p><?= e($d['minimum']) ?></p><?php endif; ?>
    <?php if (!empty($d['notes'])): ?><h2>Recomendaciones</h2><ul><?php foreach ($d['notes'] as $n): ?><li><?= e($n) ?></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if (!empty($d['references'])): ?><h2>Referencias</h2>
    <?php foreach ($d['references'] as $ref): ?><div class="ref"><?= \RamLab\Core\Markdown::render($ref) ?></div><?php endforeach; ?><?php endif; ?>
  </article>
  <aside class="card">
    <h3>Usar este diseño</h3>
    <p class="small">Se creará un experimento de docencia en borrador con estas condiciones, con asignación por bloques permutados. Podrá cambiar parámetros, condiciones, consentimiento o propósito antes de abrir la primera sesión.</p>
    <form method="post" action="<?= e(url('lab/disenos/' . $d['key'] . '/usar')) ?>"><?= csrf_field() ?>
      <div class="field"><label for="title">Título del experimento</label><input type="text" id="title" name="title" maxlength="200" value="<?= e($d['title']) ?>"></div>
      <button class="btn primary block" type="submit">Crear experimento con este diseño</button>
    </form>
    <?php if (!empty($canManage)): ?>
      <h3 style="margin-top:22px">Administrar</h3>
      <form method="post" action="<?= e(url('lab/disenos/' . $d['key'] . '/visibilidad')) ?>"><?= csrf_field() ?>
        <input type="hidden" name="visibility" value="<?= $d['visibility'] === 'shared' ? 'private' : 'shared' ?>">
        <button class="btn ghost block" type="submit"><?= $d['visibility'] === 'shared' ? 'Dejar de compartir' : 'Compartir con los demás docentes' ?></button>
      </form>
      <form method="post" action="<?= e(url('lab/disenos/' . $d['key'] . '/eliminar')) ?>" data-confirm="Se eliminará el diseño. Los experimentos creados con él no cambian. ¿Eliminar?" style="margin-top:8px"><?= csrf_field() ?>
        <button class="btn ghost block" type="submit">Eliminar diseño</button>
      </form>
    <?php endif; ?>
  </aside>
</div>
