<?php
// ============================================================
// GRUPO 10 · CRUD de la tabla `usuarios`  (crud_usuarios.php)
// ------------------------------------------------------------
// Este fichero ya está dado de alta en el menú (página "Datos")
// y en los permisos (ROLES y CRUDS en includes/auth.php).
// Lo tenéis que completar vosotros: listar, alta, edición y baja.
// ============================================================
//
// CAMPOS DE LA TABLA
//   id             INT AUTO_INCREMENT                                                PK: no se escribe
//   nombre         VARCHAR(80)                                                       obligatorio
//   usuario        VARCHAR(40) UNIQUE                                                obligatorio, no repetido
//   password_hash  VARCHAR(255)                                                      NUNCA en claro: password_hash() al guardar
//   rol            ENUM('operario','calidad','mantenimiento','responsable','admin')  obligatorio
//
// DESPLEGABLES (claves foráneas) a cargar desde:
//   (ninguno)
//
// QUIÉN PUEDE QUÉ: solo admin
//   (el acceso a la página ya lo filtra require_page(); dentro, decidid
//    qué roles pueden modificar y comprobadlo también al procesar el POST)
//
// REGLAS PROPIAS DE ESTA TABLA
//   - En el alta la contraseña es obligatoria; en la edición, si se deja vacía, NO se cambia.
//   - Nunca mostrar el hash en el listado ni en el formulario.
//   - El admin conectado no puede borrarse a sí mismo ni quitarse el rol admin.
//   - Contraseña mínima de 8 caracteres.
//
// REQUISITOS COMUNES (ver README): consultas preparadas, escape con e(),
// validación en el servidor, modificaciones solo por POST, confirmación
// antes de borrar y mensaje claro si la clave foránea impide el borrado.
// ============================================================
require_once __DIR__ . '/includes/layout.php';
require_page('crud_usuarios');

$pdo     = db();
$errores = [];
$mensaje = '';

// ---- 1. Procesar el formulario (POST): alta, edición o baja ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    // TODO: validar los datos recibidos y ejecutar INSERT / UPDATE / DELETE
    //       con $pdo->prepare(...) y ->execute([...]).
    //       Si todo va bien: header('Location: crud_usuarios.php'); exit;
}

// ---- 2. Cargar datos para la página ----
// TODO: SELECT de los registros de `usuarios` (con filtro) para el listado.
// TODO: si llega ?editar=<id>, cargar ese registro para rellenar el formulario.
// TODO: cargar las opciones de los desplegables.
$filas = [];

// ---- 3. Pintar la página ----
render_header('datos', 'Usuarios');
?>
<h2>Usuarios <span class="sub">· tabla <code>usuarios</code> · Grupo 10</span></h2>

<?php foreach ($errores as $err): ?><div class="msg bad"><?= e($err) ?></div><?php endforeach; ?>
<?php if ($mensaje): ?><div class="msg ok"><?= e($mensaje) ?></div><?php endif; ?>

<div class="card todo">
  <h3>Pendiente de desarrollar · Grupo 10</h3>
  <p>Esta página es el <b>CRUD de la tabla <code>usuarios</code></b>. Tenéis que programar en <code>crud_usuarios.php</code>
  el listado, el alta, la edición y la baja de sus registros. Cuando lo tengáis hecho, sustituid esta nota por vuestro CRUD.</p>
</div>

<div class="card"><h3>Campos de la tabla <code>usuarios</code></h3><div class="tablewrap"><table>
  <thead><tr><th>Campo</th><th>Tipo</th><th>Qué validar / cómo tratarlo</th></tr></thead>
  <tbody>
    <tr><td><b>id</b></td><td><code>INT AUTO_INCREMENT</code></td><td>PK: no se escribe</td></tr>
    <tr><td><b>nombre</b></td><td><code>VARCHAR(80)</code></td><td>obligatorio</td></tr>
    <tr><td><b>usuario</b></td><td><code>VARCHAR(40) UNIQUE</code></td><td>obligatorio, no repetido</td></tr>
    <tr><td><b>password_hash</b></td><td><code>VARCHAR(255)</code></td><td>NUNCA en claro: password_hash() al guardar</td></tr>
    <tr><td><b>rol</b></td><td><code>ENUM('operario','calidad','mantenimiento','responsable','admin')</code></td><td>obligatorio</td></tr>
  </tbody>
</table></div></div>

<div class="grid2">
<div class="card"><h3>Desplegables (claves foráneas)</h3>
  <ul class="spec">
    <li>Ninguno: esta tabla no tiene claves foráneas.</li>
  </ul>
  <h3 style="margin-top:14px">Quién puede qué</h3>
  <p>solo admin</p>
  <p class="sub" style="margin-top:6px">El acceso a la página ya lo controla <code>require_page()</code>. Dentro, comprobad también el rol al procesar cada POST.</p>
</div>

<div class="card"><h3>Reglas propias de esta tabla</h3>
  <ul class="spec">
    <li>En el alta la contraseña es obligatoria; en la edición, si se deja vacía, NO se cambia.</li>
    <li>Nunca mostrar el hash en el listado ni en el formulario.</li>
    <li>El admin conectado no puede borrarse a sí mismo ni quitarse el rol admin.</li>
    <li>Contraseña mínima de 8 caracteres.</li>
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
