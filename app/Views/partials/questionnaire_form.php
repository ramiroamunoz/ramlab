<?php
use RamLab\Services\QuestionnaireService;
/** @var array $questions  @var int $pid  @var array $errors  @var array $old  @var bool $disabled */
$disabled = $disabled ?? false;
$old = $old ?? [];
$errors = $errors ?? [];
$n = 0;
foreach ($questions as $q):
    $n++;
    $name = $q['code'];
    $o = $q['options'];
    $val = $old[$name] ?? null;
    $cond = $q['show_if'] ? ' data-show-if="' . e(json_encode($q['show_if'])) . '"' : '';
?>
<fieldset class="qitem" data-code="<?= e($name) ?>"<?= $cond ?>>
  <legend><?= $n ?>. <?= e($q['prompt']) ?><?= $q['required'] ? '' : ' <span class="muted small">(opcional)</span>' ?></legend>
  <?php switch ($q['type']):
    case 'text': ?>
      <textarea name="<?= e($name) ?>" rows="3" maxlength="5000" <?= $disabled ? 'disabled' : '' ?>><?= e((string) $val) ?></textarea>
    <?php break;
    case 'number': ?>
      <input type="number" name="<?= e($name) ?>" step="any" value="<?= e((string) $val) ?>" <?= ($o['min'] ?? null) !== null ? 'min="' . e((string) $o['min']) . '"' : '' ?> <?= ($o['max'] ?? null) !== null ? 'max="' . e((string) $o['max']) . '"' : '' ?> inputmode="decimal" style="max-width:220px" <?= $disabled ? 'disabled' : '' ?>>
    <?php break;
    case 'single':
    case 'multiple':
      foreach (QuestionnaireService::ordered($q, $pid) as $opt): $multi = $q['type'] === 'multiple'; $checked = $multi ? in_array($opt['value'], (array) $val, true) : (string) $val === $opt['value']; ?>
        <label class="check" style="margin:0 0 8px"><input type="<?= $multi ? 'checkbox' : 'radio' ?>" name="<?= e($name) ?><?= $multi ? '[]' : '' ?>" value="<?= e($opt['value']) ?>" <?= $checked ? 'checked' : '' ?> <?= $disabled ? 'disabled' : '' ?>> <span><?= e($opt['label']) ?></span></label>
      <?php endforeach; break;
    case 'likert': ?>
      <div class="likert">
        <?php for ($k = 1; $k <= (int) $o['points']; $k++): ?>
          <label><input type="radio" name="<?= e($name) ?>" value="<?= $k ?>" <?= (string) $val === (string) $k ? 'checked' : '' ?> <?= $disabled ? 'disabled' : '' ?>><span><?= $k ?></span></label>
        <?php endfor; ?>
      </div>
      <div class="row between small muted"><span><?= e($o['left']) ?></span><span><?= e($o['right']) ?></span></div>
    <?php break;
    case 'matrix': ?>
      <div class="table-wrap"><table class="matrix">
        <thead><tr><th></th><?php for ($k = 1; $k <= (int) $o['points']; $k++): ?><th class="num"><?= $k ?></th><?php endfor; ?></tr></thead>
        <tbody>
        <?php foreach (QuestionnaireService::ordered($q, $pid) as $it): ?>
          <tr><td><?= e($it['label']) ?></td><?php for ($k = 1; $k <= (int) $o['points']; $k++): ?><td class="num"><input type="radio" name="<?= e($name) ?>[<?= e($it['code']) ?>]" value="<?= $k ?>" aria-label="<?= e($it['label']) ?>: <?= $k ?>" <?= (string) (((array) $val)[$it['code']] ?? '') === (string) $k ? 'checked' : '' ?> <?= $disabled ? 'disabled' : '' ?>></td><?php endfor; ?></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <div class="row between small muted"><span>1 = <?= e($o['left']) ?></span><span><?= (int) $o['points'] ?> = <?= e($o['right']) ?></span></div>
    <?php break;
  endswitch; ?>
  <?php if (isset($errors[$name])): ?><div class="err"><?= e($errors[$name]) ?></div><?php endif; ?>
</fieldset>
<?php endforeach; ?>
