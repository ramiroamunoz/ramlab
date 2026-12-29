<?php \RamLab\Core\View::set('fullBleed', true); \RamLab\Core\View::set('title', 'Laboratorio de juegos y experimentos de comportamiento'); ?>
<section class="hero">
  <div class="inner">
    <div class="eyebrow">Research, Analytics &amp; Behavioral Laboratory</div>
    <h1>Experimentos de comportamiento para el aula y la investigación</h1>
    <p>RAM LAB reúne juegos clásicos de economía experimental, psicología social y marketing en un solo motor: el docente configura, los estudiantes deciden desde su teléfono y cada decisión queda registrada para su análisis.</p>
    <div class="row">
      <a class="btn primary big" href="<?= e(url('jugar')) ?>">Tengo un código para participar</a>
      <a class="btn ghost big" href="<?= e(url('login')) ?>">Ingreso de docentes e investigadores</a>
    </div>
  </div>
</section>
<section class="section">
  <div class="eyebrow">Cómo funciona</div>
  <h2>Tres pasos, sin instalar nada en los dispositivos</h2>
  <div class="grid g3 steps" style="margin-top:18px">
    <div class="card"><h3>El docente configura</h3><p class="muted">Elige un juego de la biblioteca, ajusta dotación, rondas, emparejamiento y agentes, y abre una sesión con un código de seis caracteres.</p></div>
    <div class="card"><h3>Los participantes deciden</h3><p class="muted">Ingresan el código desde el navegador del teléfono, leen las instrucciones y toman sus decisiones de forma anónima.</p></div>
    <div class="card"><h3>Los datos quedan listos</h3><p class="muted">Indicadores en vivo para la discusión en clase y exportación CSV con diccionario de variables para SPSS, Jamovi o R.</p></div>
  </div>
</section>
<?php if ($byCat): ?>
<section class="section" style="padding-top:0">
  <div class="eyebrow">Biblioteca disponible</div>
  <h2><?= (int) $total ?> juegos en siete grupos</h2>
  <p class="muted">Cada grupo tiene su color e ícono. Toque un grupo para ir a sus juegos.</p>
  <div class="catgrid">
    <?php foreach ($cats as $c): if (empty($byCat[$c['code']])) { continue; } ?>
      <a class="cattile cat-<?= e($c['code']) ?>" href="#grupo-<?= e($c['code']) ?>">
        <span class="gameicon"><?= cat_icon($c['code']) ?></span>
        <span><strong><?= e($c['code']) ?>. <?= e($c['name']) ?></strong><span class="small"><?= count($byCat[$c['code']]) ?> juego<?= count($byCat[$c['code']]) === 1 ? '' : 's' ?></span></span>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="typelegend"><span class="tag classic">Clásico documentado</span> reproduce un experimento publicado · <span class="tag didactic">Simulación didáctica</span> ilustra un concepto sin un protocolo canónico</div>

  <div class="homegames">
  <?php foreach ($cats as $c): if (empty($byCat[$c['code']])) { continue; } ?>
    <div class="cathead cat-<?= e($c['code']) ?>" id="grupo-<?= e($c['code']) ?>">
      <span class="gameicon"><?= cat_icon($c['code']) ?></span>
      <h2><?= e($c['code']) ?>. <?= e($c['name']) ?></h2>
      <span class="count"><?= count($byCat[$c['code']]) ?> juego<?= count($byCat[$c['code']]) === 1 ? '' : 's' ?></span>
    </div>
    <div class="grid g3">
    <?php foreach ($byCat[$c['code']] as $g): ?>
      <div class="card gamecard cat-<?= e($c['code']) ?>">
        <div class="gamehead">
          <span class="gameicon"><?= icon($g['icon']) ?></span>
          <div><div class="gamecode"><?= e(game_code($c['code'], $g['catalog_no'])) ?></div><h3><?= e($g['title']) ?></h3></div>
        </div>
        <p><?= e($g['summary']) ?></p>
        <div class="meta"><span class="tag <?= e($g['type']) ?>"><?= $g['type'] === 'classic' ? 'Clásico documentado' : 'Simulación didáctica' ?></span></div>
      </div>
    <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
