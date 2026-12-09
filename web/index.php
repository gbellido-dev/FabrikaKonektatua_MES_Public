<?php
require_once __DIR__ . '/includes/layout.php';
require_page('index');                     // exige sesión

$r = panel_resumen();                      // consulta proporcionada (includes/consultas.php)
$k = db()->query('SELECT turno, oee_planta FROM kpis_turno ORDER BY fecha DESC, id LIMIT 1')->fetch();

render_header('index', 'Panel');
?>
<h2>Panel</h2>
<p class="sub">Bienvenido/a, <?= e(current_user()['nombre']) ?>. Esta es la base de la aplicación: a partir de aquí desarrollaréis el CRUD de vuestra tabla.</p>

<div class="tiles">
  <div class="tile"><div class="k">Piezas registradas</div><div class="v"><?= (int)$r['piezas'] ?></div></div>
  <div class="tile"><div class="k">Rechazos</div><div class="v"><?= (int)$r['rechazos'] ?></div></div>
  <div class="tile"><div class="k">Averías abiertas</div><div class="v"><?= (int)$r['averias_abiertas'] ?></div></div>
  <div class="tile"><div class="k">Coladas activas</div><div class="v"><?= (int)$r['coladas_activas'] ?></div></div>
  <?php if ($k): ?><div class="tile"><div class="k">OEE (<?= e($k['turno']) ?>)</div><div class="v"><?= e($k['oee_planta']) ?><span class="u">%</span></div></div><?php endif; ?>
</div>

<div class="card">
  <h3>Qué está hecho y qué os toca</h3>
  <p>Ya funcionan el <b>login</b>, la <b>sesión</b>, el <b>menú por rol</b> y las <b>consultas de varias tablas</b>
  (<code>includes/consultas.php</code>), que alimentan Trazabilidad, Calidad, Mantenimiento e Informes.</p>
  <p style="margin-top:8px">Vuestro trabajo: el <b>CRUD de la tabla asignada</b> en <code>crud_&lt;tabla&gt;.php</code>
  (listar, dar de alta, editar y borrar con consultas preparadas, validación y control de rol). Ver el <code>README.md</code>.</p>
</div>
<?php render_footer(); ?>
