<?php
// ============================================================
// GRUPO 3 · CRUD de la tabla `coladas`  (crud_coladas.php)
// ------------------------------------------------------------
// Este fichero ya está dado de alta en el menú (página "Datos")
// y en los permisos (ROLES y CRUDS en includes/auth.php).
// Lo tenéis que completar vosotros: listar, alta, edición y baja.
// ============================================================
//
// CAMPOS DE LA TABLA
//   id             INT AUTO_INCREMENT        PK: no se escribe
//   lote           VARCHAR(20) UNIQUE        obligatorio, formato FE-AAMMDD-NNN, no repetido
//   horno_id       INT FK equipos            obligatorio, desplegable SOLO hornos (codigo IF-%)
//   temp_colada    DECIMAL(6,1)              1300 a 1500 °C
//   humedad_arena  DECIMAL(4,2)              0 a 10 %
//   inoculada      TINYINT(1)                checkbox 0/1
//   inicio         DATETIME                  obligatorio
//   fin            DATETIME NULL             vacío si está activa; si se rellena, >= inicio
//   estado         ENUM('activa','cerrada')  activa al crear
//
// DESPLEGABLES (claves foráneas) a cargar desde:
//   - equipos (id, codigo) WHERE codigo LIKE 'IF-%'
//
// QUIÉN PUEDE QUÉ: operario: abrir y cerrar colada · responsable y admin: todo
//   (el acceso a la página ya lo filtra require_page(); dentro, decidid
//    qué roles pueden modificar y comprobadlo también al procesar el POST)
//
// REGLAS PROPIAS DE ESTA TABLA
//   - Acción "Cerrar colada": UPDATE de fin = NOW() y estado = 'cerrada'.
//   - Solo puede haber una colada activa por horno.
//   - No se puede borrar una colada con piezas (clave foránea): avisar con un mensaje.
//
// REQUISITOS COMUNES (ver README): consultas preparadas, escape con e(),
// validación en el servidor, modificaciones solo por POST, confirmación
// antes de borrar y mensaje claro si la clave foránea impide el borrado.
// ============================================================
require_once __DIR__ . '/includes/layout.php';
require_page('crud_coladas');

$pdo     = db();
$errores = [];
$mensaje = '';

// ---- 1. Procesar el formulario (POST): alta, edición o baja ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    // TODO: validar los datos recibidos y ejecutar INSERT / UPDATE / DELETE
    //       con $pdo->prepare(...) y ->execute([...]).
    //       Si todo va bien: header('Location: crud_coladas.php'); exit;
}

// ---- 2. Cargar datos para la página ----
// TODO: SELECT de los registros de `coladas` (con filtro) para el listado.
// TODO: si llega ?editar=<id>, cargar ese registro para rellenar el formulario.
// TODO: cargar las opciones de los desplegables.
$filas = [];

// ---- 3. Pintar la página ----
render_header('datos', 'Coladas');
?>
<h2>Coladas <span class="sub">· tabla <code>coladas</code> · Grupo 3</span></h2>

<?php foreach ($errores as $err): ?><div class="msg bad"><?= e($err) ?></div><?php endforeach; ?>
<?php if ($mensaje): ?><div class="msg ok"><?= e($mensaje) ?></div><?php endif; ?>

<div class="card todo">
  <h3>Pendiente de desarrollar · Grupo 3</h3>
  <p>Esta página es el <b>CRUD de la tabla <code>coladas</code></b>. Tenéis que programar en <code>crud_coladas.php</code>
  el listado, el alta, la edición y la baja de sus registros. Cuando lo tengáis hecho, sustituid esta nota por vuestro CRUD.</p>
</div>

<div class="card"><h3>Campos de la tabla <code>coladas</code></h3><div class="tablewrap"><table>
  <thead><tr><th>Campo</th><th>Tipo</th><th>Qué validar / cómo tratarlo</th></tr></thead>
  <tbody>
    <tr><td><b>id</b></td><td><code>INT AUTO_INCREMENT</code></td><td>PK: no se escribe</td></tr>
    <tr><td><b>lote</b></td><td><code>VARCHAR(20) UNIQUE</code></td><td>obligatorio, formato FE-AAMMDD-NNN, no repetido</td></tr>
    <tr><td><b>horno_id</b></td><td><code>INT FK equipos</code></td><td>obligatorio, desplegable SOLO hornos (codigo IF-%)</td></tr>
    <tr><td><b>temp_colada</b></td><td><code>DECIMAL(6,1)</code></td><td>1300 a 1500 °C</td></tr>
    <tr><td><b>humedad_arena</b></td><td><code>DECIMAL(4,2)</code></td><td>0 a 10 %</td></tr>
    <tr><td><b>inoculada</b></td><td><code>TINYINT(1)</code></td><td>checkbox 0/1</td></tr>
    <tr><td><b>inicio</b></td><td><code>DATETIME</code></td><td>obligatorio</td></tr>
    <tr><td><b>fin</b></td><td><code>DATETIME NULL</code></td><td>vacío si está activa; si se rellena, &gt;= inicio</td></tr>
    <tr><td><b>estado</b></td><td><code>ENUM('activa','cerrada')</code></td><td>activa al crear</td></tr>
  </tbody>
</table></div></div>

<div class="grid2">
<div class="card"><h3>Desplegables (claves foráneas)</h3>
  <ul class="spec">
    <li>equipos (id, codigo) WHERE codigo LIKE 'IF-%'</li>
  </ul>
  <h3 style="margin-top:14px">Quién puede qué</h3>
  <p>operario: abrir y cerrar colada · responsable y admin: todo</p>
  <p class="sub" style="margin-top:6px">El acceso a la página ya lo controla <code>require_page()</code>. Dentro, comprobad también el rol al procesar cada POST.</p>
</div>

<div class="card"><h3>Reglas propias de esta tabla</h3>
  <ul class="spec">
    <li>Acción "Cerrar colada": UPDATE de fin = NOW() y estado = 'cerrada'.</li>
    <li>Solo puede haber una colada activa por horno.</li>
    <li>No se puede borrar una colada con piezas (clave foránea): avisar con un mensaje.</li>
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
