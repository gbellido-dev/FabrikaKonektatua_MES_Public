<?php
// ============================================================
// GRUPO 4 · CRUD de la tabla `kpis_turno`  (crud_kpis_turno.php)
// ------------------------------------------------------------
// Este fichero ya está dado de alta en el menú (página "Datos")
// y en los permisos (ROLES y CRUDS en includes/auth.php).
// Lo tenéis que completar vosotros: listar, alta, edición y baja.
// ============================================================
//
// CAMPOS DE LA TABLA
//   id                  INT AUTO_INCREMENT  PK: no se escribe
//   turno               VARCHAR(20)         obligatorio, p. ej. "Manana 03/12"
//   fecha               DATE                obligatoria
//   oee_planta          DECIMAL(4,1)        0 a 100 %
//   produccion_t        DECIMAL(6,2)        toneladas, >= 0
//   conformes_pct       DECIMAL(4,1)        0 a 100 %
//   energia_especifica  INT                 kWh/t, > 0
//   co2                 DECIMAL(4,2)        t CO2 / t, >= 0
//   piezas_total        INT                 >= 0
//   piezas_rechazadas   INT                 >= 0 y <= piezas_total
//
// DESPLEGABLES (claves foráneas) a cargar desde:
//   (ninguno)
//
// QUIÉN PUEDE QUÉ: responsable y admin: todo
//   (el acceso a la página ya lo filtra require_page(); dentro, decidid
//    qué roles pueden modificar y comprobadlo también al procesar el POST)
//
// REGLAS PROPIAS DE ESTA TABLA
//   - No puede repetirse la pareja turno + fecha.
//   - Listado ordenado por fecha y filtro por rango de fechas.
//   - Sugerencia: calcular conformes_pct a partir de piezas_total y piezas_rechazadas.
//
// REQUISITOS COMUNES (ver README): consultas preparadas, escape con e(),
// validación en el servidor, modificaciones solo por POST, confirmación
// antes de borrar y mensaje claro si la clave foránea impide el borrado.
// ============================================================
require_once __DIR__ . '/includes/layout.php';
require_page('crud_kpis_turno');

$pdo     = db();
$errores = [];
$mensaje = '';

// ---- 1. Procesar el formulario (POST): alta, edición o baja ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    // TODO: validar los datos recibidos y ejecutar INSERT / UPDATE / DELETE
    //       con $pdo->prepare(...) y ->execute([...]).
    //       Si todo va bien: header('Location: crud_kpis_turno.php'); exit;
}

// ---- 2. Cargar datos para la página ----
// TODO: SELECT de los registros de `kpis_turno` (con filtro) para el listado.
// TODO: si llega ?editar=<id>, cargar ese registro para rellenar el formulario.
// TODO: cargar las opciones de los desplegables.
$filas = [];

// ---- 3. Pintar la página ----
render_header('datos', 'KPIs por turno');
?>
<h2>KPIs por turno <span class="sub">· tabla <code>kpis_turno</code> · Grupo 4</span></h2>

<?php foreach ($errores as $err): ?><div class="msg bad"><?= e($err) ?></div><?php endforeach; ?>
<?php if ($mensaje): ?><div class="msg ok"><?= e($mensaje) ?></div><?php endif; ?>

<div class="card todo">
  <h3>Pendiente de desarrollar · Grupo 4</h3>
  <p>Esta página es el <b>CRUD de la tabla <code>kpis_turno</code></b>. Tenéis que programar en <code>crud_kpis_turno.php</code>
  el listado, el alta, la edición y la baja de sus registros. Cuando lo tengáis hecho, sustituid esta nota por vuestro CRUD.</p>
</div>

<div class="card"><h3>Campos de la tabla <code>kpis_turno</code></h3><div class="tablewrap"><table>
  <thead><tr><th>Campo</th><th>Tipo</th><th>Qué validar / cómo tratarlo</th></tr></thead>
  <tbody>
    <tr><td><b>id</b></td><td><code>INT AUTO_INCREMENT</code></td><td>PK: no se escribe</td></tr>
    <tr><td><b>turno</b></td><td><code>VARCHAR(20)</code></td><td>obligatorio, p. ej. "Manana 03/12"</td></tr>
    <tr><td><b>fecha</b></td><td><code>DATE</code></td><td>obligatoria</td></tr>
    <tr><td><b>oee_planta</b></td><td><code>DECIMAL(4,1)</code></td><td>0 a 100 %</td></tr>
    <tr><td><b>produccion_t</b></td><td><code>DECIMAL(6,2)</code></td><td>toneladas, &gt;= 0</td></tr>
    <tr><td><b>conformes_pct</b></td><td><code>DECIMAL(4,1)</code></td><td>0 a 100 %</td></tr>
    <tr><td><b>energia_especifica</b></td><td><code>INT</code></td><td>kWh/t, &gt; 0</td></tr>
    <tr><td><b>co2</b></td><td><code>DECIMAL(4,2)</code></td><td>t CO2 / t, &gt;= 0</td></tr>
    <tr><td><b>piezas_total</b></td><td><code>INT</code></td><td>&gt;= 0</td></tr>
    <tr><td><b>piezas_rechazadas</b></td><td><code>INT</code></td><td>&gt;= 0 y &lt;= piezas_total</td></tr>
  </tbody>
</table></div></div>

<div class="grid2">
<div class="card"><h3>Desplegables (claves foráneas)</h3>
  <ul class="spec">
    <li>Ninguno: esta tabla no tiene claves foráneas.</li>
  </ul>
  <h3 style="margin-top:14px">Quién puede qué</h3>
  <p>responsable y admin: todo</p>
  <p class="sub" style="margin-top:6px">El acceso a la página ya lo controla <code>require_page()</code>. Dentro, comprobad también el rol al procesar cada POST.</p>
</div>

<div class="card"><h3>Reglas propias de esta tabla</h3>
  <ul class="spec">
    <li>No puede repetirse la pareja turno + fecha.</li>
    <li>Listado ordenado por fecha y filtro por rango de fechas.</li>
    <li>Sugerencia: calcular conformes_pct a partir de piezas_total y piezas_rechazadas.</li>
  </ul>
</div>
</div>

<div class="card"><h3>Requisitos comunes a todos los CRUD (se evalúan)</h3>
  <ol class="spec">
    <li><b>Listar</b> los registros (SELECT) con al menos un filtro o búsqueda.</li>
    <li><b>Alta</b> (INSERT) con formulario; el <code>id</code> no se envía, lo pone MariaDB (AUTO_INCREMENT).</li>
    <li><b>Edición</b> (UPDATE ... WHERE id = ?) con el formulario relleno con los valores actuales.</li>
    <li><b>Baja</b> (DELETE ... WHERE id = ?) con confirmación; si la clave foránea lo impide, capturar la <code>PDOException</code> y mostrar un mensaje claro.</li>
    <li><b>Validación en el servidor</b>: obligatorios, tipos, rangos y valores de los ENUM.</li>
    <li><b>Seguridad</b>: consultas preparadas (<code>prepare</code>/<code>execute</code>), salida escapada con <code>e()</code>, cambios solo por <b>POST</b> y permisos por rol.</li>
  </ol>
  <p class="sub" style="margin-top:8px">Funciones útiles ya hechas: <code>db()</code>, <code>e()</code>, <code>current_user()</code>, <code>can_see()</code> y las consultas <code>uso_*()</code> de <code>includes/consultas.php</code>.</p>
</div>

<?php render_footer(); ?>
