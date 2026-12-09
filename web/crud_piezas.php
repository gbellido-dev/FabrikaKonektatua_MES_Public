<?php
// ============================================================
// GRUPO 1 · CRUD de la tabla `piezas`  (crud_piezas.php)
// ------------------------------------------------------------
// Este fichero ya está dado de alta en el menú (página "Datos")
// y en los permisos (ROLES y CRUDS en includes/auth.php).
// Lo tenéis que completar vosotros: listar, alta, edición y baja.
// ============================================================
//
// CAMPOS DE LA TABLA
//   id              INT AUTO_INCREMENT    PK: no se escribe, la pone MariaDB
//   codigo          VARCHAR(16) UNIQUE    obligatorio, formato P-000000, no repetido
//   colada_id       INT FK coladas        obligatorio, desplegable
//   molde           VARCHAR(16)           opcional
//   prensa_id       INT FK equipos        desplegable SOLO con prensas (codigo MP-%)
//   temp_colada     DECIMAL(6,1)          1300 a 1500 °C
//   humedad_arena   DECIMAL(4,2)          0 a 10 %
//   inoculada       TINYINT(1)            checkbox 0/1
//   t_enfriamiento  DECIMAL(5,1)          minutos, > 0
//   temp_desmoldeo  DECIMAL(6,1)          °C, > 0
//   desviacion      DECIMAL(5,3)          mm, >= 0
//   resultado       ENUM('OK','RECHAZO')  obligatorio, solo esos dos valores
//   defecto_id      INT FK defectos       obligatorio, desplegable
//   turno           VARCHAR(20)           p. ej. "Manana 03/12"
//   revisado        TINYINT(1)            checkbox; calidad marca los rechazos revisados
//   registrado_en   DATETIME              lo pone MariaDB (DEFAULT CURRENT_TIMESTAMP)
//
// DESPLEGABLES (claves foráneas) a cargar desde:
//   - coladas (id, lote) — mejor solo las activas para el alta
//   - equipos (id, codigo) WHERE codigo LIKE 'MP-%'
//   - defectos (id, nombre)
//
// QUIÉN PUEDE QUÉ: operario: alta · calidad: editar y marcar revisado · admin: todo (incluido borrar)
//   (el acceso a la página ya lo filtra require_page(); dentro, decidid
//    qué roles pueden modificar y comprobadlo también al procesar el POST)
//
// REGLAS PROPIAS DE ESTA TABLA
//   - Coherencia: resultado OK => defecto "Ninguno" (id 1); RECHAZO => un defecto distinto de "Ninguno".
//   - Listado con filtro por lote o por resultado y paginación (hay más de 50 filas).
//   - Botón "Marcar revisado" (UPDATE solo del campo revisado) para rol calidad.
//
// REQUISITOS COMUNES (ver README): consultas preparadas, escape con e(),
// validación en el servidor, modificaciones solo por POST, confirmación
// antes de borrar y mensaje claro si la clave foránea impide el borrado.
// ============================================================
require_once __DIR__ . '/includes/layout.php';
require_page('crud_piezas');

$pdo     = db();
$errores = [];
$mensaje = '';

// ---- 1. Procesar el formulario (POST): alta, edición o baja ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    // TODO: validar los datos recibidos y ejecutar INSERT / UPDATE / DELETE
    //       con $pdo->prepare(...) y ->execute([...]).
    //       Si todo va bien: header('Location: crud_piezas.php'); exit;
}

// ---- 2. Cargar datos para la página ----
// TODO: SELECT de los registros de `piezas` (con filtro) para el listado.
// TODO: si llega ?editar=<id>, cargar ese registro para rellenar el formulario.
// TODO: cargar las opciones de los desplegables.
$filas = [];

// ---- 3. Pintar la página ----
render_header('datos', 'Piezas');
?>
<h2>Piezas <span class="sub">· tabla <code>piezas</code> · Grupo 1</span></h2>

<?php foreach ($errores as $err): ?><div class="msg bad"><?= e($err) ?></div><?php endforeach; ?>
<?php if ($mensaje): ?><div class="msg ok"><?= e($mensaje) ?></div><?php endif; ?>

<div class="card todo">
  <h3>Pendiente de desarrollar · Grupo 1</h3>
  <p>Esta página es el <b>CRUD de la tabla <code>piezas</code></b>. Tenéis que programar en <code>crud_piezas.php</code>
  el listado, el alta, la edición y la baja de sus registros. Cuando lo tengáis hecho, sustituid esta nota por vuestro CRUD.</p>
</div>

<div class="card"><h3>Campos de la tabla <code>piezas</code></h3><div class="tablewrap"><table>
  <thead><tr><th>Campo</th><th>Tipo</th><th>Qué validar / cómo tratarlo</th></tr></thead>
  <tbody>
    <tr><td><b>id</b></td><td><code>INT AUTO_INCREMENT</code></td><td>PK: no se escribe, la pone MariaDB</td></tr>
    <tr><td><b>codigo</b></td><td><code>VARCHAR(16) UNIQUE</code></td><td>obligatorio, formato P-000000, no repetido</td></tr>
    <tr><td><b>colada_id</b></td><td><code>INT FK coladas</code></td><td>obligatorio, desplegable</td></tr>
    <tr><td><b>molde</b></td><td><code>VARCHAR(16)</code></td><td>opcional</td></tr>
    <tr><td><b>prensa_id</b></td><td><code>INT FK equipos</code></td><td>desplegable SOLO con prensas (codigo MP-%)</td></tr>
    <tr><td><b>temp_colada</b></td><td><code>DECIMAL(6,1)</code></td><td>1300 a 1500 °C</td></tr>
    <tr><td><b>humedad_arena</b></td><td><code>DECIMAL(4,2)</code></td><td>0 a 10 %</td></tr>
    <tr><td><b>inoculada</b></td><td><code>TINYINT(1)</code></td><td>checkbox 0/1</td></tr>
    <tr><td><b>t_enfriamiento</b></td><td><code>DECIMAL(5,1)</code></td><td>minutos, &gt; 0</td></tr>
    <tr><td><b>temp_desmoldeo</b></td><td><code>DECIMAL(6,1)</code></td><td>°C, &gt; 0</td></tr>
    <tr><td><b>desviacion</b></td><td><code>DECIMAL(5,3)</code></td><td>mm, &gt;= 0</td></tr>
    <tr><td><b>resultado</b></td><td><code>ENUM('OK','RECHAZO')</code></td><td>obligatorio, solo esos dos valores</td></tr>
    <tr><td><b>defecto_id</b></td><td><code>INT FK defectos</code></td><td>obligatorio, desplegable</td></tr>
    <tr><td><b>turno</b></td><td><code>VARCHAR(20)</code></td><td>p. ej. "Manana 03/12"</td></tr>
    <tr><td><b>revisado</b></td><td><code>TINYINT(1)</code></td><td>checkbox; calidad marca los rechazos revisados</td></tr>
    <tr><td><b>registrado_en</b></td><td><code>DATETIME</code></td><td>lo pone MariaDB (DEFAULT CURRENT_TIMESTAMP)</td></tr>
  </tbody>
</table></div></div>

<div class="grid2">
<div class="card"><h3>Desplegables (claves foráneas)</h3>
  <ul class="spec">
    <li>coladas (id, lote) — mejor solo las activas para el alta</li>
    <li>equipos (id, codigo) WHERE codigo LIKE 'MP-%'</li>
    <li>defectos (id, nombre)</li>
  </ul>
  <h3 style="margin-top:14px">Quién puede qué</h3>
  <p>operario: alta · calidad: editar y marcar revisado · admin: todo (incluido borrar)</p>
  <p class="sub" style="margin-top:6px">El acceso a la página ya lo controla <code>require_page()</code>. Dentro, comprobad también el rol al procesar cada POST.</p>
</div>

<div class="card"><h3>Reglas propias de esta tabla</h3>
  <ul class="spec">
    <li>Coherencia: resultado OK =&gt; defecto "Ninguno" (id 1); RECHAZO =&gt; un defecto distinto de "Ninguno".</li>
    <li>Listado con filtro por lote o por resultado y paginación (hay más de 50 filas).</li>
    <li>Botón "Marcar revisado" (UPDATE solo del campo revisado) para rol calidad.</li>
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
