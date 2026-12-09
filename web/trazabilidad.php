<?php
require_once __DIR__ . '/includes/layout.php';
require_page('trazabilidad');

// Filtros recibidos por GET (los valores se pasan como parámetros, nunca concatenados).
$f = [
    'lote'       => trim($_GET['lote'] ?? ''),
    'resultado'  => in_array($_GET['resultado'] ?? '', ['OK', 'RECHAZO'], true) ? $_GET['resultado'] : '',
    'defecto_id' => (int)($_GET['defecto_id'] ?? 0),
    'prensa_id'  => (int)($_GET['prensa_id'] ?? 0),
];
$pag    = max(1, (int)($_GET['pag'] ?? 1));
$porPag = 20;

$rows     = piezas_listado($f, $porPag + 1, ($pag - 1) * $porPag);   // pedimos 1 más para saber si hay siguiente
$haySig   = count($rows) > $porPag;
$rows     = array_slice($rows, 0, $porPag);
$ficha    = isset($_GET['id']) ? pieza_ficha((int)$_GET['id']) : null;
$defectos = db()->query('SELECT id, nombre FROM defectos ORDER BY id')->fetchAll();
$prensas  = db()->query("SELECT id, codigo FROM equipos WHERE codigo LIKE 'MP-%' ORDER BY codigo")->fetchAll();

// Conserva los filtros en los enlaces de paginación / ficha.
function qs(array $extra): string {
    return e(http_build_query(array_merge(array_intersect_key($_GET, array_flip(['lote', 'resultado', 'defecto_id', 'prensa_id'])), $extra)));
}

render_header('trazabilidad', 'Trazabilidad');
?>
<h2>Trazabilidad pieza a pieza</h2>
<p class="sub">Consulta proporcionada: <code>piezas_listado()</code> y <code>pieza_ficha()</code> en <code>includes/consultas.php</code>.</p>

<?php if ($ficha): ?>
<div class="card"><h3>Ficha de la pieza <?= e($ficha['codigo']) ?> <span class="sub">(id <?= (int)$ficha['id'] ?>)</span></h3><div class="tablewrap"><table><tbody>
  <tr><td>Colada / lote</td><td><b><?= e($ficha['lote']) ?></b> (<?= e($ficha['colada_estado']) ?>)</td><td>Horno</td><td><?= e($ficha['horno']) ?> · <?= e($ficha['horno_nombre']) ?></td></tr>
  <tr><td>Molde / prensa</td><td><?= e($ficha['molde']) ?> · <?= e($ficha['prensa']) ?></td><td>Turno</td><td><?= e($ficha['turno']) ?></td></tr>
  <tr><td>T. colada</td><td><?= e($ficha['temp_colada']) ?> °C</td><td>Humedad arena</td><td><?= e($ficha['humedad_arena']) ?> %</td></tr>
  <tr><td>T. enfriamiento</td><td><?= e($ficha['t_enfriamiento']) ?> min</td><td>T. desmoldeo</td><td><?= e($ficha['temp_desmoldeo']) ?> °C</td></tr>
  <tr><td>Inoculada</td><td><?= $ficha['inoculada'] ? 'Sí' : 'No' ?></td><td>Desviación</td><td><?= e($ficha['desviacion']) ?> mm</td></tr>
  <tr><td>Resultado</td><td><span class="tag <?= $ficha['resultado'] === 'OK' ? 'ok' : 'bad' ?>"><?= e($ficha['resultado']) ?></span></td>
      <td>Defecto</td><td><?= e($ficha['defecto']) ?> <?= $ficha['defecto_causa'] !== '-' ? '(' . e($ficha['defecto_causa']) . ')' : '' ?></td></tr>
</tbody></table></div></div>
<?php endif; ?>

<form class="card filtros" method="get">
  <div class="fld"><label>Lote</label><input name="lote" value="<?= e($f['lote']) ?>" placeholder="FE-261203-083"></div>
  <div class="fld"><label>Resultado</label><select name="resultado">
    <option value="">Todos</option>
    <?php foreach (['OK', 'RECHAZO'] as $o): ?><option <?= $f['resultado'] === $o ? 'selected' : '' ?>><?= $o ?></option><?php endforeach; ?>
  </select></div>
  <div class="fld"><label>Defecto</label><select name="defecto_id">
    <option value="0">Todos</option>
    <?php foreach ($defectos as $d): ?><option value="<?= (int)$d['id'] ?>" <?= $f['defecto_id'] === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['nombre']) ?></option><?php endforeach; ?>
  </select></div>
  <div class="fld"><label>Prensa</label><select name="prensa_id">
    <option value="0">Todas</option>
    <?php foreach ($prensas as $pr): ?><option value="<?= (int)$pr['id'] ?>" <?= $f['prensa_id'] === (int)$pr['id'] ? 'selected' : '' ?>><?= e($pr['codigo']) ?></option><?php endforeach; ?>
  </select></div>
  <div class="fld"><button class="btn sm" type="submit">Filtrar</button> <a class="btn ghost sm" href="trazabilidad.php">Limpiar</a></div>
</form>

<div class="card"><div class="tablewrap"><table>
  <thead><tr><th>Pieza</th><th>Colada</th><th>Molde</th><th>Prensa</th><th>Resultado</th><th>Defecto</th><th>Desv. (mm)</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><b><?= e($r['codigo']) ?></b></td><td><?= e($r['lote']) ?></td><td><?= e($r['molde']) ?></td>
      <td><?= e($r['prensa']) ?></td>
      <td><span class="tag <?= $r['resultado'] === 'OK' ? 'ok' : 'bad' ?>"><?= e($r['resultado']) ?></span></td>
      <td><?= e($r['defecto']) ?></td><td><?= e($r['desviacion']) ?></td>
      <td><a class="btn ghost sm" href="?<?= qs(['id' => (int)$r['id'], 'pag' => $pag]) ?>">Ficha</a></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="8">Sin resultados con esos filtros.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<div class="pager">
  <?php if ($pag > 1): ?><a class="btn ghost sm" href="?<?= qs(['pag' => $pag - 1]) ?>">← Anterior</a><?php endif; ?>
  <span>Página <?= $pag ?></span>
  <?php if ($haySig): ?><a class="btn ghost sm" href="?<?= qs(['pag' => $pag + 1]) ?>">Siguiente →</a><?php endif; ?>
</div></div>
<?php render_footer(); ?>
