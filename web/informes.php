<?php
require_once __DIR__ . '/includes/layout.php';
require_page('informes');

$sev = in_array($_GET['severidad'] ?? '', ['OK', 'WARN', 'ALARM'], true) ? $_GET['severidad'] : null;

// Consultas proporcionadas (includes/consultas.php).
$kpis    = kpis_comparativa();
$equipos = equipos_por_zona();
$eventos = eventos_listado($sev);
$coladas = coladas_resumen();

$tagSev = ['OK' => 'ok', 'WARN' => 'warn', 'ALARM' => 'bad', 'RUN' => 'ok', 'IDLE' => 'warn'];

render_header('informes', 'Informes');
?>
<h2>Informes de planta</h2>
<p class="sub">Consultas proporcionadas: <code>kpis_comparativa()</code>, <code>equipos_por_zona()</code>,
<code>eventos_listado()</code> y <code>coladas_resumen()</code>.</p>

<div class="card"><h3>KPIs por turno · declarado frente a calculado con las piezas registradas</h3><div class="tablewrap"><table>
  <thead><tr><th>Turno</th><th>OEE %</th><th>Producción (t)</th><th>kWh/t</th><th>CO₂ (t/t)</th>
    <th>Piezas decl.</th><th>Rech. decl.</th><th>% conf. decl.</th><th>Piezas reg.</th><th>Rech. reg.</th><th>% conf. calc.</th></tr></thead>
  <tbody><?php foreach ($kpis as $k): ?>
    <tr><td><b><?= e($k['turno']) ?></b></td><td><?= e($k['oee_planta']) ?></td><td><?= e($k['produccion_t']) ?></td>
        <td><?= (int)$k['energia_especifica'] ?></td><td><?= e($k['co2']) ?></td>
        <td><?= (int)$k['piezas_total'] ?></td><td><?= (int)$k['piezas_rechazadas'] ?></td><td><?= e($k['conformes_pct']) ?></td>
        <td><?= (int)$k['piezas_registradas'] ?></td><td><?= (int)$k['rechazos_registrados'] ?></td><td><?= e($k['conformes_pct_calculado'] ?? '—') ?></td></tr>
  <?php endforeach; ?></tbody>
</table></div></div>

<div class="card"><h3>Coladas</h3><div class="tablewrap"><table>
  <thead><tr><th>Lote</th><th>Horno</th><th>Inicio</th><th>Fin</th><th>Estado</th><th>Piezas</th><th>% rechazo</th></tr></thead>
  <tbody><?php foreach ($coladas as $c): ?>
    <tr><td><b><?= e($c['lote']) ?></b></td><td><?= e($c['horno_codigo']) ?></td><td><?= e($c['inicio']) ?></td><td><?= e($c['fin'] ?? '—') ?></td>
        <td><?= e($c['estado']) ?></td><td><?= (int)$c['piezas'] ?></td><td><?= e($c['pct_rechazo'] ?? '—') ?> %</td></tr>
  <?php endforeach; ?></tbody>
</table></div></div>

<div class="card"><h3>Estado de equipos por zona</h3><div class="tablewrap"><table>
  <thead><tr><th>Zona</th><th>Equipo</th><th>PLC</th><th>Estado</th><th>Averías abiertas</th></tr></thead>
  <tbody><?php foreach ($equipos as $q): ?>
    <tr><td><?= e($q['zona']) ?></td><td><b><?= e($q['codigo']) ?></b> <?= e($q['nombre']) ?></td><td><?= e($q['plc']) ?></td>
        <td><span class="tag <?= $tagSev[$q['estado']] ?? 'bad' ?>"><?= e($q['estado']) ?></span></td><td><?= (int)$q['averias_abiertas'] ?></td></tr>
  <?php endforeach; ?></tbody>
</table></div></div>

<div class="card"><h3 class="hd">Eventos
  <span class="acc">
    <a class="btn ghost sm" href="informes.php">Todos</a>
    <?php foreach (['ALARM', 'WARN', 'OK'] as $s): ?><a class="btn ghost sm" href="?severidad=<?= $s ?>"><?= $s ?></a> <?php endforeach; ?>
  </span></h3>
<div class="tablewrap"><table>
  <thead><tr><th>Inicio</th><th>Equipo</th><th>Zona</th><th>Tipo</th><th>Severidad</th><th>Descripción</th></tr></thead>
  <tbody><?php foreach ($eventos as $ev): ?>
    <tr><td><?= e($ev['inicio']) ?></td><td><b><?= e($ev['equipo_codigo']) ?></b></td><td><?= e($ev['zona']) ?></td><td><?= e($ev['tipo']) ?></td>
        <td><span class="tag <?= $tagSev[$ev['severidad']] ?? '' ?>"><?= e($ev['severidad']) ?></span></td><td><?= e($ev['descripcion']) ?></td></tr>
  <?php endforeach; ?></tbody>
</table></div></div>
<?php render_footer(); ?>
