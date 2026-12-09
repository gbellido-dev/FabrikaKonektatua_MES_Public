<?php
require_once __DIR__ . '/includes/layout.php';
require_page('mantenimiento');

// Filtro por estado (lista blanca de valores permitidos).
$estado = in_array($_GET['estado'] ?? '', ['abierta', 'cerrada'], true) ? $_GET['estado'] : null;

// Consultas proporcionadas (includes/consultas.php).
$rows = averias_listado($estado);
$mttr = mttr_por_equipo();

render_header('mantenimiento', 'Mantenimiento');
?>
<h2>Mantenimiento · partes de avería</h2>
<p class="sub">Consultas proporcionadas: <code>averias_listado()</code> y <code>mttr_por_equipo()</code>.
Abrir, asignar y cerrar partes es el CRUD de la tabla <b>averias</b>.</p>

<div class="card"><h3 class="hd">Partes
  <span class="acc">
    <a class="btn ghost sm" href="mantenimiento.php">Todos</a>
    <a class="btn ghost sm" href="?estado=abierta">Abiertos</a>
    <a class="btn ghost sm" href="?estado=cerrada">Cerrados</a>
  </span></h3>
<div class="tablewrap"><table>
  <thead><tr><th>#</th><th>Equipo</th><th>Zona</th><th>Tipo</th><th>Inicio</th><th>Fin</th><th>Min.</th><th>Estado</th><th>Técnico</th><th>Acción</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $a): ?>
    <tr>
      <td><?= (int)$a['id'] ?></td><td><b><?= e($a['equipo_codigo']) ?></b> <?= e($a['equipo']) ?></td><td><?= e($a['zona']) ?></td>
      <td><?= e($a['tipo']) ?></td><td><?= e($a['inicio']) ?></td><td><?= e($a['fin'] ?? '—') ?></td><td><?= (int)$a['minutos'] ?></td>
      <td><span class="tag <?= $a['estado'] === 'abierta' ? 'bad' : 'ok' ?>"><?= e($a['estado']) ?></span></td>
      <td><?= e($a['tecnico'] ?? '—') ?></td><td><?= e($a['accion']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div>

<div class="card"><h3>MTTR por equipo</h3><div class="tablewrap"><table>
  <thead><tr><th>Equipo</th><th>Averías</th><th>Abiertas</th><th>MTTR (min)</th></tr></thead>
  <tbody><?php foreach ($mttr as $m): ?>
    <tr><td><b><?= e($m['codigo']) ?></b> <?= e($m['nombre']) ?></td><td><?= (int)$m['averias'] ?></td><td><?= (int)$m['abiertas'] ?></td><td><?= e($m['mttr_min'] ?? '—') ?></td></tr>
  <?php endforeach; ?></tbody>
</table></div></div>
<?php render_footer(); ?>
