<?php
// ============================================================
// GRUPO 5 · CRUD de la tabla `eventos`  (crud_eventos.php)
// ------------------------------------------------------------
// Este fichero ya está dado de alta en el menú (página "Datos")
// y en los permisos (ROLES y CRUDS en includes/auth.php).
// Lo tenéis que completar vosotros: listar, alta, edición y baja.
// ============================================================
//
// CAMPOS DE LA TABLA
//   id           INT AUTO_INCREMENT         PK: no se escribe
//   equipo_id    INT NULL FK equipos        desplegable (codigo + nombre)
//   tipo         VARCHAR(30)                obligatorio (Averia, Rechazo, Cambio estado, Mantenimiento...)
//   severidad    ENUM('OK','WARN','ALARM')  obligatoria, solo esos valores
//   descripcion  VARCHAR(200)               obligatoria, máx. 200 caracteres
//   inicio       DATETIME                   obligatorio; por defecto ahora
//   fin          DATETIME NULL              vacío si sigue activo; si se rellena, >= inicio
//
// DESPLEGABLES (claves foráneas) a cargar desde:
//   - equipos (id, codigo, nombre)
//
// QUIÉN PUEDE QUÉ: operario y mantenimiento: registrar y cerrar · admin: todo
//   (el acceso a la página ya lo filtra require_page(); dentro, decidid
//    qué roles pueden modificar y comprobadlo también al procesar el POST)
//
// REGLAS PROPIAS DE ESTA TABLA
//   - Acción "Cerrar evento": UPDATE de fin = NOW().
//   - Filtro por severidad y por equipo.
//
// REQUISITOS COMUNES (ver README): consultas preparadas, escape con e(),
// validación en el servidor, modificaciones solo por POST, confirmación
// antes de borrar y mensaje claro si la clave foránea impide el borrado.
// ============================================================
require_once __DIR__ . '/includes/layout.php';
require_page('crud_eventos');

$pdo     = db();
$errores = [];
$mensaje = '';

// ---- 1. Procesar el formulario (POST): alta, edición o baja ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    // TODO: validar los datos recibidos y ejecutar INSERT / UPDATE / DELETE
    //       con $pdo->prepare(...) y ->execute([...]).
    //       Si todo va bien: header('Location: crud_eventos.php'); exit;
}

// ---- 2. Cargar datos para la página ----
// TODO: SELECT de los registros de `eventos` (con filtro) para el listado.
// TODO: si llega ?editar=<id>, cargar ese registro para rellenar el formulario.
// TODO: cargar las opciones de los desplegables.
$filas = [];

// ---- 3. Pintar la página ----
render_header('datos', 'Eventos');
?>
<h2>Eventos <span class="sub">· tabla <code>eventos</code> · Grupo 5</span></h2>

<?php foreach ($errores as $err): ?><div class="msg bad"><?= e($err) ?></div><?php endforeach; ?>
<?php if ($mensaje): ?><div class="msg ok"><?= e($mensaje) ?></div><?php endif; ?>

<div class="card todo">
  <h3>Pendiente de desarrollar · Grupo 5</h3>
  <p>Esta página es el <b>CRUD de la tabla <code>eventos</code></b>. Tenéis que programar en <code>crud_eventos.php</code>
  el listado, el alta, la edición y la baja de sus registros. Cuando lo tengáis hecho, sustituid esta nota por vuestro CRUD.</p>
</div>

<div class="card"><h3>Campos de la tabla <code>eventos</code></h3><div class="tablewrap"><table>
  <thead><tr><th>Campo</th><th>Tipo</th><th>Qué validar / cómo tratarlo</th></tr></thead>
  <tbody>
    <tr><td><b>id</b></td><td><code>INT AUTO_INCREMENT</code></td><td>PK: no se escribe</td></tr>
    <tr><td><b>equipo_id</b></td><td><code>INT NULL FK equipos</code></td><td>desplegable (codigo + nombre)</td></tr>
    <tr><td><b>tipo</b></td><td><code>VARCHAR(30)</code></td><td>obligatorio (Averia, Rechazo, Cambio estado, Mantenimiento...)</td></tr>
    <tr><td><b>severidad</b></td><td><code>ENUM('OK','WARN','ALARM')</code></td><td>obligatoria, solo esos valores</td></tr>
    <tr><td><b>descripcion</b></td><td><code>VARCHAR(200)</code></td><td>obligatoria, máx. 200 caracteres</td></tr>
    <tr><td><b>inicio</b></td><td><code>DATETIME</code></td><td>obligatorio; por defecto ahora</td></tr>
    <tr><td><b>fin</b></td><td><code>DATETIME NULL</code></td><td>vacío si sigue activo; si se rellena, &gt;= inicio</td></tr>
  </tbody>
</table></div></div>

<div class="grid2">
<div class="card"><h3>Desplegables (claves foráneas)</h3>
  <ul class="spec">
    <li>equipos (id, codigo, nombre)</li>
  </ul>
  <h3 style="margin-top:14px">Quién puede qué</h3>
  <p>operario y mantenimiento: registrar y cerrar · admin: todo</p>
  <p class="sub" style="margin-top:6px">El acceso a la página ya lo controla <code>require_page()</code>. Dentro, comprobad también el rol al procesar cada POST.</p>
</div>

<div class="card"><h3>Reglas propias de esta tabla</h3>
  <ul class="spec">
    <li>Acción "Cerrar evento": UPDATE de fin = NOW().</li>
    <li>Filtro por severidad y por equipo.</li>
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
