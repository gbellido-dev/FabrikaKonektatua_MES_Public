<?php
require_once __DIR__ . '/includes/layout.php';
require_page('calidad');

// Consultas proporcionadas (includes/consultas.php).
$res        = calidad_resumen();
$pareto     = calidad_pareto();
$pendientes = rechazos_pendientes();
$coladas    = coladas_resumen();

render_header('calidad', 'Calidad');
?>
<h2>Calidad</h2>
<p class="sub">Consultas proporcionadas: <code>calidad_resumen()</code>, <code>calidad_pareto()</code>,
<code>rechazos_pendientes()</code> y <code>coladas_resumen()</code>. Marcar un rechazo como revisado es parte del CRUD de <b>piezas</b>.</p>

<div class="tiles">
  <div class="tile"><div class="k">Piezas</div><div class="v"><?= (int)$res['total'] ?></div></div>
  <div class="tile"><div class="k">% conforme</div><div class="v"><?= e($res['pct_conforme']) ?><span class="u">%</span></div></div>
  <div class="tile"><div class="k">Rechazos</div><div class="v"><?= (int)$res['rechazos'] ?></div></div>
  <div class="tile"><div class="k">Sin revisar</div><div class="v"><?= (int)$res['pendientes'] ?></div></div>
</div>

<div class="card"><h3>Pareto de defectos</h3><div class="tablewrap"><table>
  <thead><tr><th>Defecto</th><th>Causa probable</th><th>Rechazos</th><th>% acumulado</th></tr></thead>
  <tbody><?php foreach ($pareto as $r): ?>
    <tr><td><?= e($r['defecto']) ?></td><td><?= e($r['causa']) ?></td><td><?= (int)$r['n'] ?></td><td><?= e($r['pct_acumulado']) ?> %</td></tr>
  <?php endforeach; ?></tbody>
</table></div></div>

<div class="card"><h3>Rechazos por colada</h3><div class="tablewrap"><table>
  <thead><tr><th>Lote</th><th>Horno</th><th>Estado</th><th>Piezas</th><th>Rechazos</th><th>% rechazo</th></tr></thead>
  <tbody><?php foreach ($coladas as $c): ?>
    <tr><td><b><?= e($c['lote']) ?></b></td><td><?= e($c['horno_codigo']) ?></td><td><?= e($c['estado']) ?></td>
        <td><?= (int)$c['piezas'] ?></td><td><?= (int)$c['rechazos'] ?></td><td><?= e($c['pct_rechazo'] ?? '—') ?> %</td></tr>
  <?php endforeach; ?></tbody>
</table></div></div>

<div class="card"><h3>Rechazos pendientes de revisión (<?= count($pendientes) ?>)</h3><div class="tablewrap"><table>
  <thead><tr><th>Pieza</th><th>Lote</th><th>Prensa</th><th>Defecto</th><th>Causa</th><th>Desv. (mm)</th></tr></thead>
  <tbody><?php foreach ($pendientes as $p): ?>
    <tr><td><a href="trazabilidad.php?id=<?= (int)$p['id'] ?>"><b><?= e($p['codigo']) ?></b></a></td><td><?= e($p['lote']) ?></td>
        <td><?= e($p['prensa']) ?></td><td><?= e($p['defecto']) ?></td><td><?= e($p['causa']) ?></td><td><?= e($p['desviacion']) ?></td></tr>
  <?php endforeach; ?></tbody>
</table></div></div>
<?php render_footer(); ?>
