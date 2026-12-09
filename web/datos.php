<?php
require_once __DIR__ . '/includes/layout.php';
require_page('datos');

render_header('datos', 'Datos');
?>
<h2>Datos · mantenimiento de tablas (CRUD)</h2>
<p class="sub">Cada tabla tiene su página <code>crud_&lt;tabla&gt;.php</code>, que desarrolla un grupo.
Solo aparecen las que tu rol puede usar (ver <code>ROLES</code> en <code>includes/auth.php</code>).</p>

<div class="crudgrid">
<?php foreach (CRUDS as $key => [$label, $tabla, $grupo]): if (can_see($key)): ?>
  <a class="crudcard" href="<?= $key ?>.php">
    <b><?= e($label) ?></b>
    <span>tabla <code><?= e($tabla) ?></code></span>
    <span class="g">Grupo <?= (int)$grupo ?> · <?= $key ?>.php</span>
  </a>
<?php endif; endforeach; ?>
</div>
<?php render_footer(); ?>
