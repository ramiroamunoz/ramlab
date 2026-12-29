<?php
use RamLab\Core\Session;
use RamLab\Core\View;
View::set('title', 'Nuevo experimento');
View::set('scripts', [asset('js/panels/experiment-form.js')]);
$pub = $f['publication'];
$field = static fn (string $group, string $key, array $def) => View::partial('partials/param_field', compact('group', 'key') + ['f' => $def, 'errors' => $errors]);
$game = $f['game'];
?>
<div class="pagehead">
  <div><div class="eyebrow">Nuevo experimento</div><h1><?= e($pub['title']['es']) ?></h1><p><?= e($pub['summary']['es'] ?? '') ?></p></div>
  <a class="btn ghost" href="<?= e(url('lab/biblioteca/' . $pub['key'])) ?>">Ver ficha del juego</a>
</div>
<?php if ($errors): ?><div class="flash error">Revise los campos marcados: <?= e(array_values($errors)[0]) ?></div><?php endif; ?>

<form method="post" action="<?= e(url('lab/experimentos')) ?>" id="expform" data-fixed="<?= e(json_encode((object) ($pub['fixed'] ?? []))) ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="game_key" value="<?= e($pub['key']) ?>">
  <div class="split">
    <div>
      <fieldset>
        <legend>Identificación</legend>
        <div class="field">
          <label for="title">Título del experimento</label>
          <input id="title" name="title" type="text" maxlength="200" value="<?= e(Session::old('title', $pub['title']['es'] . ' · ' . date('d/m/Y'))) ?>" class="<?= isset($errors['title']) ? 'invalid' : '' ?>">
          <?php if (isset($errors['title'])): ?><div class="err"><?= e($errors['title']) ?></div><?php endif; ?>
        </div>
        <div class="field">
          <label for="description">Objetivo o notas (opcional)</label>
          <textarea id="description" name="description" rows="3" maxlength="2000"><?= e(Session::old('description')) ?></textarea>
        </div>
        <div class="formgrid">
          <div class="field">
            <label for="purpose">Propósito</label>
            <select id="purpose" name="purpose" data-purpose>
              <option value="teaching" <?= Session::old('purpose', 'teaching') === 'teaching' ? 'selected' : '' ?>>Docencia (actividad de clase)</option>
              <?php if ($canResearch): ?><option value="research" <?= Session::old('purpose') === 'research' ? 'selected' : '' ?>>Investigación (requiere consentimiento)</option><?php endif; ?>
            </select>
            <?php if (isset($errors['purpose'])): ?><div class="err"><?= e($errors['purpose']) ?></div><?php endif; ?>
          </div>
          <?php if ($canResearch): ?>
          <div class="field">
            <label for="seed">Semilla aleatoria (opcional)</label>
            <input id="seed" name="seed" type="number" min="1" value="<?= e(Session::old('seed')) ?>" placeholder="Se genera automáticamente">
            <div class="hint">Con la misma semilla se reproducen emparejamientos, roles y decisiones de agentes.</div>
            <?php if (isset($errors['seed'])): ?><div class="err"><?= e($errors['seed']) ?></div><?php endif; ?>
          </div>
          <?php endif; ?>
        </div>
        <div class="field" data-consent>
          <label for="consent_text">Texto de consentimiento informado</label>
          <textarea id="consent_text" name="consent_text" rows="5" maxlength="6000" placeholder="Propósito del estudio, uso anónimo de los datos, carácter voluntario, contacto del investigador…" class="<?= isset($errors['consent_text']) ? 'invalid' : '' ?>"><?= e(Session::old('consent_text')) ?></textarea>
          <div class="hint">Obligatorio en investigación. Se muestra antes de participar y queda versionado con un hash.</div>
          <?php if (isset($errors['consent_text'])): ?><div class="err"><?= e($errors['consent_text']) ?></div><?php endif; ?>
        </div>
      </fieldset>

      <fieldset>
        <legend>Reglas del juego</legend>
        <?php
          $ruleKeys = array_values(array_filter(array_keys($game), static fn ($k) => !str_starts_with($k, 'bot_')));
          $boolKeys = array_values(array_filter($ruleKeys, static fn ($k) => $game[$k]['type'] === 'bool'));
          $wideKeys = array_values(array_filter($ruleKeys, static fn ($k) => ($game[$k]['type'] === 'enum' && max(array_map('mb_strlen', $game[$k]['values'])) > 34) || $game[$k]['type'] === 'text'));
          $gridKeys = array_values(array_diff($ruleKeys, $boolKeys, $wideKeys));
        ?>
        <div class="formgrid">
          <?php foreach ($gridKeys as $k) { echo $field('game', $k, $game[$k]); } ?>
        </div>
        <?php foreach ($boolKeys as $k) { echo $field('game', $k, $game[$k]); } ?>
        <?php foreach ($wideKeys as $k) { echo $field('game', $k, $game[$k]); } ?>
      </fieldset>

      <fieldset>
        <legend>Desarrollo de la partida</legend>
        <div class="formgrid">
          <?php foreach (['modality', 'matching', 'role_assignment', 'rounds', 'decision_seconds', 'results_seconds', 'timeout_policy', 'payment_rule'] as $k) {
            // Se omiten los parámetros que el juego fija y la asignación de roles cuando hay un solo rol.
            if (!isset($f['engine'][$k]) || ($k === 'role_assignment' && count($f['manifest']['roles']) < 2)) { continue; }
            echo $field('engine', $k, $f['engine'][$k]);
          } ?>
        </div>
      </fieldset>

      <fieldset>
        <legend>Agente programado</legend>
        <p class="small muted">Completa parejas cuando el número de participantes es impar, juega contra cada participante en la modalidad individual y puede sustituir a quien no decide a tiempo.</p>
        <?= $field('engine', 'bot_profile', $f['engine']['bot_profile']) ?>
        <div class="formgrid">
          <?php foreach (array_filter(array_keys($game), static fn ($k) => str_starts_with($k, 'bot_')) as $k) { echo $field('game', $k, $game[$k]); } ?>
        </div>
        <ul class="small muted" style="padding-left:1.1em;margin-bottom:12px">
          <?php foreach ($bots as $b): ?><li><strong><?= e($b['name']) ?>:</strong> <?= e($b['description']) ?></li><?php endforeach; ?>
        </ul>
        <?php if (isset($f['engine']['bot_mix'])): $mixErr = $errors['p_bot_mix'] ?? null; ?>
        <details class="mixbox"<?= $mixErr || array_filter(array_map(static fn ($k) => Session::old("engine[bot_mix][$k]"), array_keys($bots))) ? ' open' : '' ?>>
          <summary><strong>Población de agentes</strong> <span class="small muted">(opcional)</span></summary>
          <p class="small muted">Para que los agentes no sean todos iguales, asigne un peso de 0 a 10 a cada perfil. Cada agente que se cree recibirá un perfil sorteado con esos pesos, de forma reproducible con la semilla. Si solo un perfil tiene peso, o ninguno, se usa el agente elegido arriba, que en todos los casos es también el que sustituye a quien no decide a tiempo.</p>
          <div class="formgrid">
            <?php foreach ($bots as $bk => $b): $old = Session::old("engine[bot_mix][$bk]", ''); ?>
              <div class="field"><label for="mix_<?= e($bk) ?>"><?= e($b['name']) ?></label>
                <input type="number" id="mix_<?= e($bk) ?>" name="engine[bot_mix][<?= e($bk) ?>]" min="0" max="10" step="1" inputmode="numeric" value="<?= e((string) $old) ?>" placeholder="0" class="<?= $mixErr ? 'invalid' : '' ?>" data-mix></div>
            <?php endforeach; ?>
          </div>
          <p class="small" data-mix-preview></p>
          <?php if ($mixErr): ?><div class="err"><?= e($mixErr) ?></div><?php endif; ?>
        </details>
        <?php endif; ?>
        <?= $field('engine', 'bot_noise', $f['engine']['bot_noise'] + ['hint' => 'Probabilidad de que, en cada decisión, un agente actúe con otro perfil del juego. Introduce errores realistas y evita que el agente sea perfectamente predecible. Cada error queda registrado como evento.']) ?>
      </fieldset>
    </div>
    <aside class="card" style="position:sticky;top:80px">
      <h3>Antes de guardar</h3>
      <ul class="small" style="padding-left:1.1em">
        <li>La configuración se congela cuando abra la primera sesión. Después solo podrá duplicarla.</li>
        <li>Con un número impar de participantes, el sistema agrega un agente para completar parejas.</li>
        <li>Si fija un tiempo para decidir, la política de vencimiento se aplica y queda marcada en los datos.</li>
        <li>La «ronda sorteada» como regla de pago reduce los efectos de ingreso entre rondas (Charness et al., 2016).</li>
      </ul>
      <button class="btn primary block big" type="submit">Guardar experimento</button>
      <a class="btn ghost block" style="margin-top:8px" href="<?= e(url('lab/biblioteca')) ?>">Cancelar</a>
    </aside>
  </div>
</form>
