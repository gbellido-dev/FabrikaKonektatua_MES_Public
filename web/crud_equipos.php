<?php
// ============================================================
// GRUPO 6 · CRUD de la tabla `equipos`  (crud_equipos.php)
// ------------------------------------------------------------
// Este fichero ya está dado de alta en el menú (página "Datos")
// y en los permisos (ROLES y CRUDS en includes/auth.php).
// Lo tenéis que completar vosotros: listar, alta, edición y baja.
// ============================================================
//
// CAMPOS DE LA TABLA
//   id       INT AUTO_INCREMENT                 PK: no se escribe
//   codigo   VARCHAR(12) UNIQUE                 obligatorio, no repetido (IF-03, MP-03...)
//   nombre   VARCHAR(80)                        obligatorio
//   zona_id  INT FK zonas                       obligatorio, desplegable
//   plc      VARCHAR(40)                        opcional
//   estado   ENUM('RUN','WARN','ALARM','IDLE')  obligatorio, RUN por defecto
//
// DESPLEGABLES (claves foráneas) a cargar desde:
//   - zonas (id, nombre)
//
// QUIÉN PUEDE QUÉ: mantenimiento: editar estado · admin: todo
//   (el acceso a la página ya lo filtra require_page(); dentro, decidid
//    qué roles pueden modificar y comprobadlo también al procesar el POST)
//
// REGLAS PROPIAS DE ESTA TABLA
//   - No se puede borrar un equipo con coladas, piezas, eventos o averías: avisar con un mensaje.
//   - Filtro por zona y por estado.
//
// REQUISITOS COMUNES (ver README): consultas preparadas, escape con e(),
// validación en el servidor, modificaciones solo por POST, confirmación
// antes de borrar y mensaje claro si la clave foránea impide el borrado.
// ============================================================
require_once __DIR__ . '/includes/layout.php';
require_page('crud_equipos');

$pdo     = db();
$errores = [];
$mensaje = '';

// ---- 1. Procesar el formulario (POST): alta, edición o baja ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    // TODO: validar los datos recibidos y ejecutar INSERT / UPDATE / DELETE
    //       con $pdo->prepare(...) y ->execute([...]).
    //       Si todo va bien: header('Location: crud_equipos.php'); exit;
}

// ---- 2. Cargar datos para la página ----
// TODO: SELECT de los registros de `equipos` (con filtro) para el listado.
// TODO: si llega ?editar=<id>, cargar ese registro para rellenar el formulario.
// TODO: cargar las opciones de los desplegables.
$filas = [];

// ---- 3. Pintar la página ----
render_header('datos', 'Equipos');
?>
<h2>Equipos <span class="sub">· tabla <code>equipos</code> · Grupo 6</span></h2>

<?php foreach ($errores as $err): ?><div class="msg bad"><?= e($err) ?></div><?php endforeach; ?>
<?php if ($mensaje): ?><div class="msg ok"><?= e($mensaje) ?></div><?php endif; ?>

<div class="card todo">
  <h3>Pendiente de desarrollar · Grupo 6</h3>
  <p>Esta página es el <b>CRUD de la tabla <code>equipos</code></b>. Tenéis que programar en <code>crud_equipos.php</code>
  el listado, el alta, la edición y la baja de sus registros. Cuando lo tengáis hecho, sustituid esta nota por vuestro CRUD.</p>
</div>

<div class="card"><h3>Campos de la tabla <code>equipos</code></h3><div class="tablewrap"><table>
  <thead><tr><th>Campo</th><th>Tipo</th><th>Qué validar / cómo tratarlo</th></tr></thead>
  <tbody>
    <tr><td><b>id</b></td><td><code>INT AUTO_INCREMENT</code></td><td>PK: no se escribe</td></tr>
    <tr><td><b>codigo</b></td><td><code>VARCHAR(12) UNIQUE</code></td><td>obligatorio, no repetido (IF-03, MP-03...)</td></tr>
    <tr><td><b>nombre</b></td><td><code>VARCHAR(80)</code></td><td>obligatorio</td></tr>
    <tr><td><b>zona_id</b></td><td><code>INT FK zonas</code></td><td>obligatorio, desplegable</td></tr>
    <tr><td><b>plc</b></td><td><code>VARCHAR(40)</code></td><td>opcional</td></tr>
    <tr><td><b>estado</b></td><td><code>ENUM('RUN','WARN','ALARM','IDLE')</code></td><td>obligatorio, RUN por defecto</td></tr>
  </tbody>
</table></div></div>

<div class="grid2">
<div class="card"><h3>Desplegables (claves foráneas)</h3>
  <ul class="spec">
    <li>zonas (id, nombre)</li>
  </ul>
  <h3 style="margin-top:14px">Quién puede qué</h3>
  <p>mantenimiento: editar estado · admin: todo</p>
  <p class="sub" style="margin-top:6px">El acceso a la página ya lo controla <code>require_page()</code>. Dentro, comprobad también el rol al procesar cada POST.</p>
</div>

<div class="card"><h3>Reglas propias de esta tabla</h3>
  <ul class="spec">
    <li>No se puede borrar un equipo con coladas, piezas, eventos o averías: avisar con un mensaje.</li>
    <li>Filtro por zona y por estado.</li>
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
