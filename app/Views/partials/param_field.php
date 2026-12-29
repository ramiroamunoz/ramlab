<?php
use RamLab\Core\Session;
/** @var string $group  engine|game  @var string $key  @var array $f  @var array $errors */
$name = "{$group}[{$key}]";
$id = "{$group}_{$key}";
$err = $errors["p_$key"] ?? null;
$old = Session::old($name, is_bool($f['default']) ? ($f['default'] ? '1' : '0') : (string) $f['default']);
$hasOld = Session::old('title') !== '';
?>
<div class="field" data-param="<?= e($key) ?>"<?php if (!empty($f['show_if'])): ?> data-show-if="<?= e(json_encode($f['show_if'])) ?>"<?php endif; ?>>
  <?php if ($f['type'] === 'bool'): ?>
    <label class="check"><input type="checkbox" id="<?= e($id) ?>" name="<?= e($name) ?>" value="1" <?= ($hasOld ? $old === '1' : (bool) $f['default']) ? 'checked' : '' ?>> <?= e($f['label']) ?></label>
  <?php else: ?>
    <label for="<?= e($id) ?>"><?= e($f['label']) ?></label>
    <?php if ($f['type'] === 'enum'): ?>
      <select id="<?= e($id) ?>" name="<?= e($name) ?>" class="<?= $err ? 'invalid' : '' ?>">
        <?php foreach ($f['values'] as $v => $label): ?><option value="<?= e($v) ?>" <?= (string) $v === $old ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
      </select>
    <?php elseif ($f['type'] === 'decimal'): ?>
      <input type="number" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e($old) ?>" min="<?= e((string) $f['min']) ?>" max="<?= e((string) $f['max']) ?>" step="any" class="<?= $err ? 'invalid' : '' ?>" inputmode="decimal">
    <?php elseif ($f['type'] === 'int'): ?>
      <input type="number" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e($old) ?>" min="<?= (int) $f['min'] ?>" max="<?= (int) $f['max'] ?>" step="1" class="<?= $err ? 'invalid' : '' ?>" inputmode="numeric">
    <?php elseif ($f['type'] === 'text'): ?>
      <textarea id="<?= e($id) ?>" name="<?= e($name) ?>" rows="<?= (int) ($f['rows'] ?? 5) ?>" maxlength="<?= (int) ($f['max_length'] ?? 4000) ?>" class="<?= $err ? 'invalid' : '' ?>"><?= e($old) ?></textarea>
    <?php else: ?>
      <input type="text" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e($old) ?>" maxlength="<?= (int) ($f['max_length'] ?? 120) ?>" class="<?= $err ? 'invalid' : '' ?>">
    <?php endif; ?>
  <?php endif; ?>
  <?php if (!empty($f['hint'])): ?><div class="hint"><?= e($f['hint']) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="err"><?= e($err) ?></div><?php endif; ?>
</div>
