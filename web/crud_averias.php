<?php
// ============================================================
// GRUPO 7 · CRUD de la tabla `averias`  (crud_averias.php)
// ------------------------------------------------------------
// Este fichero ya está dado de alta en el menú (página "Datos")
// y en los permisos (ROLES y CRUDS en includes/auth.php).
// Lo tenéis que completar vosotros: listar, alta, edición y baja.
// ============================================================
//
// CAMPOS DE LA TABLA
//   id              INT AUTO_INCREMENT         PK: no se escribe
//   equipo_id       INT FK equipos             obligatorio, desplegable (codigo + nombre)
//   tipo_averia_id  INT FK tipos_averia        obligatorio, desplegable
//   inicio          DATETIME                   obligatorio; por defecto la fecha/hora actual
//   fin             DATETIME NULL              vacío mientras está abierta; si se rellena, >= inicio
//   estado          ENUM('abierta','cerrada')  abierta al crear
//   tecnico_id      INT NULL FK usuarios       opcional, desplegable SOLO usuarios con rol mantenimiento
//   accion          VARCHAR(200)               obligatoria al cerrar
//
// DESPLEGABLES (claves foráneas) a cargar desde:
//   - equipos (id, codigo, nombre)
//   - tipos_averia (id, nombre)
//   - usuarios (id, nombre) WHERE rol = 'mantenimiento'
//
// QUIÉN PUEDE QUÉ: operario: abrir parte · mantenimiento: asignar, editar y cerrar · admin: todo
//   (el acceso a la página ya lo filtra require_page(); dentro, decidid
//    qué roles pueden modificar y comprobadlo también al procesar el POST)
//
// REGLAS PROPIAS DE ESTA TABLA
//   - Acción "Cerrar parte": UPDATE de fin = NOW(), estado = 'cerrada' y accion.
//   - No se puede cerrar sin acción; un parte cerrado no se vuelve a abrir.
//   - Filtro por estado (abierta / cerrada).
//
// REQUISITOS COMUNES (ver README): consultas preparadas, escape con e(),
// validación en el servidor, modificaciones solo por POST, confirmación
// antes de borrar y mensaje claro si la clave foránea impide el borrado.
// ============================================================
require_once __DIR__ . '/includes/layout.php';
require_page('crud_averias');

$pdo     = db();
$errores = [];
$mensaje = '';

// ---- 1. Procesar el formulario (POST): alta, edición o baja ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    // TODO: validar los datos recibidos y ejecutar INSERT / UPDATE / DELETE
    //       con $pdo->prepare(...) y ->execute([...]).
    //       Si todo va bien: header('Location: crud_averias.php'); exit;
}

// ---- 2. Cargar datos para la página ----
// TODO: SELECT de los registros de `averias` (con filtro) para el listado.
// TODO: si llega ?editar=<id>, cargar ese registro para rellenar el formulario.
// TODO: cargar las opciones de los desplegables.
$filas = [];

// ---- 3. Pintar la página ----
render_header('datos', 'Averías');
?>
<h2>Averías <span class="sub">· tabla <code>averias</code> · Grupo 7</span></h2>

<?php foreach ($errores as $err): ?><div class="msg bad"><?= e($err) ?></div><?php endforeach; ?>
<?php if ($mensaje): ?><div class="msg ok"><?= e($mensaje) ?></div><?php endif; ?>

<div class="card todo">
  <h3>Pendiente de desarrollar · Grupo 7</h3>
  <p>Esta página es el <b>CRUD de la tabla <code>averias</code></b>. Tenéis que programar en <code>crud_averias.php</code>
  el listado, el alta, la edición y la baja de sus registros. Cuando lo tengáis hecho, sustituid esta nota por vuestro CRUD.</p>
</div>

<div class="card"><h3>Campos de la tabla <code>averias</code></h3><div class="tablewrap"><table>
  <thead><tr><th>Campo</th><th>Tipo</th><th>Qué validar / cómo tratarlo</th></tr></thead>
  <tbody>
    <tr><td><b>id</b></td><td><code>INT AUTO_INCREMENT</code></td><td>PK: no se escribe</td></tr>
    <tr><td><b>equipo_id</b></td><td><code>INT FK equipos</code></td><td>obligatorio, desplegable (codigo + nombre)</td></tr>
    <tr><td><b>tipo_averia_id</b></td><td><code>INT FK tipos_averia</code></td><td>obligatorio, desplegable</td></tr>
    <tr><td><b>inicio</b></td><td><code>DATETIME</code></td><td>obligatorio; por defecto la fecha/hora actual</td></tr>
    <tr><td><b>fin</b></td><td><code>DATETIME NULL</code></td><td>vacío mientras está abierta; si se rellena, &gt;= inicio</td></tr>
    <tr><td><b>estado</b></td><td><code>ENUM('abierta','cerrada')</code></td><td>abierta al crear</td></tr>
    <tr><td><b>tecnico_id</b></td><td><code>INT NULL FK usuarios</code></td><td>opcional, desplegable SOLO usuarios con rol mantenimiento</td></tr>
    <tr><td><b>accion</b></td><td><code>VARCHAR(200)</code></td><td>obligatoria al cerrar</td></tr>
  </tbody>
</table></div></div>

<div class="grid2">
<div class="card"><h3>Desplegables (claves foráneas)</h3>
  <ul class="spec">
    <li>equipos (id, codigo, nombre)</li>
    <li>tipos_averia (id, nombre)</li>
    <li>usuarios (id, nombre) WHERE rol = 'mantenimiento'</li>
  </ul>
  <h3 style="margin-top:14px">Quién puede qué</h3>
  <p>operario: abrir parte · mantenimiento: asignar, editar y cerrar · admin: todo</p>
  <p class="sub" style="margin-top:6px">El acceso a la página ya lo controla <code>require_page()</code>. Dentro, comprobad también el rol al procesar cada POST.</p>
</div>

<div class="card"><h3>Reglas propias de esta tabla</h3>
  <ul class="spec">
    <li>Acción "Cerrar parte": UPDATE de fin = NOW(), estado = 'cerrada' y accion.</li>
    <li>No se puede cerrar sin acción; un parte cerrado no se vuelve a abrir.</li>
    <li>Filtro por estado (abierta / cerrada).</li>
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
