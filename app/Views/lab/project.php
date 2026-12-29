<?php \RamLab\Core\View::set('title', 'Código ' . $s['access_code']); \RamLab\Core\View::set('scripts', [asset('js/panels/monitor.js')]); ?>
<div class="projector" id="monitor" data-url="<?= e(url('api/lab/sesiones/' . $s['id'] . '/monitor')) ?>" data-status="<?= e($s['status']) ?>" data-projector="1">
  <a class="back" href="<?= e(url('lab/sesiones/' . $s['id'])) ?>">← Volver al monitor</a>
  <div class="eyebrow" style="color:var(--rl-accent);font-size:1rem">Ingrese desde su teléfono</div>
  <div class="url"><?= e($joinUrl) ?></div>
  <div class="code"><?= e($s['access_code']) ?></div>
  <div class="stat"><span data-confirmed>0</span> participantes listos · <span data-online>0</span> conectados</div>
  <div class="stat" data-gameline hidden>Ronda <span data-round>0</span> de <span data-rounds>0</span> · <span data-resolved>0</span>/<span data-groups>0</span> grupos resueltos</div>
</div>
