<?php use RamLab\Core\Session; \RamLab\Core\View::set('title', 'Usuarios'); $roleNames = ['admin' => 'Administrador', 'docente' => 'Docente', 'investigador' => 'Investigador']; ?>
<div class="pagehead"><div><div class="eyebrow">Administración</div><h1>Usuarios</h1><p>Cuentas de administradores, docentes e investigadores. Los participantes no tienen cuenta: ingresan con un código anónimo.</p></div></div>
<div class="split">
  <div class="card">
    <div class="table-wrap"><table>
      <thead><tr><th>Usuario</th><th>Roles</th><th class="num">Experimentos</th><th>Último ingreso</th><th>Estado</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): $ur = array_filter(explode(',', (string) $u['roles'])); ?>
        <tr>
          <td><strong><?= e($u['name']) ?></strong><br><span class="small muted"><?= e($u['email']) ?></span></td>
          <td>
            <form method="post" action="<?= e(url('admin/usuarios/' . $u['id'] . '/roles')) ?>" class="row" style="gap:8px">
              <?= csrf_field() ?>
              <?php foreach ($roleNames as $slug => $label): ?>
                <label class="check small" style="margin:0"><input type="checkbox" name="roles[]" value="<?= e($slug) ?>" <?= in_array($slug, $ur, true) ? 'checked' : '' ?>> <?= e($label) ?></label>
              <?php endforeach; ?>
              <button class="btn small ghost" type="submit">Guardar</button>
            </form>
          </td>
          <td class="num"><?= (int) $u['experiments'] ?></td>
          <td class="small nowrap"><?= e(fmt_dt($u['last_login_at'])) ?></td>
          <td><span class="tag <?= e($u['status']) ?>"><?= $u['status'] === 'active' ? 'Activo' : 'Deshabilitado' ?></span></td>
          <td class="nowrap">
            <?php if ((int) $u['id'] !== (int) $user['id']): ?>
            <form class="inline" method="post" action="<?= e(url('admin/usuarios/' . $u['id'] . '/estado')) ?>"><?= csrf_field() ?><button class="btn small ghost" type="submit"><?= $u['status'] === 'active' ? 'Deshabilitar' : 'Habilitar' ?></button></form>
            <?php endif; ?>
            <form class="inline" method="post" action="<?= e(url('admin/usuarios/' . $u['id'] . '/clave')) ?>" data-confirm="Se generará una contraseña temporal para <?= e($u['email']) ?>. ¿Continuar?"><?= csrf_field() ?><button class="btn small ghost" type="submit">Restablecer clave</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
  <div class="card">
    <h2>Nuevo usuario</h2>
    <form method="post" action="<?= e(url('admin/usuarios')) ?>">
      <?= csrf_field() ?>
      <?php foreach (['name' => ['Nombre completo', 'text'], 'email' => ['Correo electrónico', 'email'], 'password' => ['Contraseña inicial', 'password']] as $k => [$label, $type]): ?>
        <div class="field">
          <label for="<?= $k ?>"><?= e($label) ?></label>
          <input id="<?= $k ?>" name="<?= $k ?>" type="<?= $type ?>" value="<?= $k === 'password' ? '' : e(Session::old($k)) ?>" class="<?= isset($errors[$k]) ? 'invalid' : '' ?>" <?= $k === 'password' ? 'autocomplete="new-password"' : '' ?>>
          <?php if ($k === 'password'): ?><div class="hint">Al menos 10 caracteres. El usuario podrá cambiarla en «Mi cuenta».</div><?php endif; ?>
          <?php if (isset($errors[$k])): ?><div class="err"><?= e($errors[$k]) ?></div><?php endif; ?>
        </div>
      <?php endforeach; ?>
      <div class="field">
        <label for="role">Rol</label>
        <select id="role" name="role">
          <?php foreach ($roleNames as $slug => $label): ?><option value="<?= e($slug) ?>" <?= Session::old('role', 'docente') === $slug ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
        </select>
        <div class="hint">El investigador puede fijar la semilla y crear experimentos con consentimiento informado.</div>
      </div>
      <button class="btn primary block" type="submit">Crear usuario</button>
    </form>
  </div>
</div>
