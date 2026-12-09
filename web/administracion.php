<?php
require_once __DIR__ . '/includes/layout.php';
require_page('administracion');   // solo rol admin (ver ROLES en auth.php)

// Consultas proporcionadas (includes/consultas.php): cuántos registros dependen de cada
// fila de los maestros. Úsalas en tu CRUD antes de permitir un borrado.
$zonas    = uso_zonas();
$defectos = uso_defectos();
$tipos    = uso_tipos_averia();
$usuarios = uso_usuarios();

render_header('administracion', 'Administración');
?>
<h2>Administración · maestros</h2>
<p class="sub">Consultas proporcionadas: <code>uso_zonas()</code>, <code>uso_defectos()</code>, <code>uso_tipos_averia()</code> y <code>uso_usuarios()</code>.
Si una fila está en uso, la clave foránea impedirá borrarla: tu CRUD debe avisar con un mensaje claro.</p>

<div class="card"><h3>Usuarios</h3><div class="tablewrap"><table>
  <thead><tr><th>Id</th><th>Nombre</th><th>Usuario</th><th>Rol</th><th>Partes como técnico</th></tr></thead>
  <tbody><?php foreach ($usuarios as $u): ?><tr><td><?= (int)$u['id'] ?></td><td><?= e($u['nombre']) ?></td><td><?= e($u['usuario']) ?></td><td><?= e($u['rol']) ?></td><td><?= (int)$u['partes'] ?></td></tr><?php endforeach; ?></tbody>
</table></div></div>

<div class="grid2">
<div class="card"><h3>Zonas</h3><div class="tablewrap"><table>
  <thead><tr><th>Id</th><th>Zona</th><th>Equipos</th></tr></thead>
  <tbody><?php foreach ($zonas as $z): ?><tr><td><?= (int)$z['id'] ?></td><td><?= e($z['nombre']) ?></td><td><?= (int)$z['equipos'] ?></td></tr><?php endforeach; ?></tbody>
</table></div></div>

<div class="card"><h3>Tipos de avería</h3><div class="tablewrap"><table>
  <thead><tr><th>Id</th><th>Tipo</th><th>Averías</th></tr></thead>
  <tbody><?php foreach ($tipos as $t): ?><tr><td><?= (int)$t['id'] ?></td><td><?= e($t['nombre']) ?></td><td><?= (int)$t['averias'] ?></td></tr><?php endforeach; ?></tbody>
</table></div></div>
</div>

<div class="card"><h3>Defectos</h3><div class="tablewrap"><table>
  <thead><tr><th>Id</th><th>Defecto</th><th>Causa</th><th>Piezas</th></tr></thead>
  <tbody><?php foreach ($defectos as $d): ?><tr><td><?= (int)$d['id'] ?></td><td><?= e($d['nombre']) ?></td><td><?= e($d['causa']) ?></td><td><?= (int)$d['piezas'] ?></td></tr><?php endforeach; ?></tbody>
</table></div></div>
<?php render_footer(); ?>
