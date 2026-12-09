<?php
// ============================================================
// CONSULTAS PROPORCIONADAS (solo lectura, varias tablas)
// ------------------------------------------------------------
// Estas funciones ya están hechas: úsalas en tus páginas para
// listar e informar. Fíjate en cómo están escritas (JOIN,
// GROUP BY, consultas preparadas con parámetros), porque el
// CRUD de tu tabla lo tienes que programar tú: INSERT, UPDATE,
// DELETE y el SELECT de tu propia tabla NO están aquí.
// ============================================================
require_once __DIR__ . '/db.php';

// ---------- Panel ----------

/** Cifras generales para el panel de inicio. */
function panel_resumen(): array {
    return db()->query(
        "SELECT (SELECT COUNT(*) FROM piezas)                         AS piezas,
                (SELECT COUNT(*) FROM piezas WHERE resultado='RECHAZO') AS rechazos,
                (SELECT COUNT(*) FROM averias WHERE estado='abierta')   AS averias_abiertas,
                (SELECT COUNT(*) FROM coladas WHERE estado='activa')    AS coladas_activas,
                (SELECT COUNT(*) FROM equipos WHERE estado='ALARM')     AS equipos_alarma"
    )->fetch();
}

// ---------- Trazabilidad (piezas + coladas + defectos) ----------

/**
 * Listado de piezas con filtros opcionales.
 * $f admite: lote, resultado ('OK'|'RECHAZO'), defecto_id, prensa_id.
 * Ejemplo de WHERE dinámico SIN concatenar datos del usuario:
 * solo se añaden trozos fijos de SQL y los valores van como parámetros.
 */
function piezas_listado(array $f = [], int $limite = 50, int $desde = 0): array {
    $where = [];
    $params = [];
    if (!empty($f['lote']))       { $where[] = 'c.lote = ?';       $params[] = $f['lote']; }
    if (!empty($f['resultado']))  { $where[] = 'p.resultado = ?';  $params[] = $f['resultado']; }
    if (!empty($f['defecto_id'])) { $where[] = 'p.defecto_id = ?'; $params[] = (int)$f['defecto_id']; }
    if (!empty($f['prensa_id']))  { $where[] = 'p.prensa_id = ?';  $params[] = (int)$f['prensa_id']; }

    $sql = "SELECT p.id, p.codigo, c.lote, p.molde, pr.codigo AS prensa, p.resultado, d.nombre AS defecto,
                   p.desviacion, p.revisado, p.turno
            FROM piezas p
            JOIN coladas  c       ON c.id = p.colada_id
            JOIN defectos d       ON d.id = p.defecto_id
            LEFT JOIN equipos pr  ON pr.id = p.prensa_id"
         . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
         . ' ORDER BY p.id DESC LIMIT ' . max(1, $limite) . ' OFFSET ' . max(0, $desde);
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

/** Ficha completa de una pieza (por su id numérico), con su colada, horno, prensa y defecto. null si no existe. */
function pieza_ficha(int $id): ?array {
    $st = db()->prepare(
        "SELECT p.*, c.lote, c.estado AS colada_estado, c.inicio AS colada_inicio,
                e.codigo AS horno, e.nombre AS horno_nombre, pr.codigo AS prensa,
                d.nombre AS defecto, d.causa AS defecto_causa
         FROM piezas p
         JOIN coladas  c       ON c.id = p.colada_id
         JOIN equipos  e       ON e.id = c.horno_id
         JOIN defectos d       ON d.id = p.defecto_id
         LEFT JOIN equipos pr  ON pr.id = p.prensa_id
         WHERE p.id = ?"
    );
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

// ---------- Coladas ----------

/** Resumen por colada: horno, nº de piezas, rechazos y % de rechazo. */
function coladas_resumen(): array {
    return db()->query(
        "SELECT c.id, c.lote, c.horno_id, e.codigo AS horno_codigo, e.nombre AS horno, c.estado, c.inicio, c.fin,
                COUNT(p.id)                                   AS piezas,
                COALESCE(SUM(p.resultado = 'RECHAZO'), 0)     AS rechazos,
                ROUND(100 * COALESCE(SUM(p.resultado = 'RECHAZO'), 0) / NULLIF(COUNT(p.id), 0), 1) AS pct_rechazo
         FROM coladas c
         JOIN equipos e      ON e.id = c.horno_id
         LEFT JOIN piezas p  ON p.colada_id = c.id
         GROUP BY c.id, c.lote, c.horno_id, e.codigo, e.nombre, c.estado, c.inicio, c.fin
         ORDER BY c.inicio DESC"
    )->fetchAll();
}

// ---------- Calidad ----------

/** Totales de calidad: piezas, conformes, rechazos, % conforme y rechazos sin revisar. */
function calidad_resumen(): array {
    return db()->query(
        "SELECT COUNT(*)                                        AS total,
                COALESCE(SUM(resultado = 'OK'), 0)              AS conformes,
                COALESCE(SUM(resultado = 'RECHAZO'), 0)         AS rechazos,
                ROUND(100 * SUM(resultado = 'OK') / NULLIF(COUNT(*), 0), 1) AS pct_conforme,
                COALESCE(SUM(resultado = 'RECHAZO' AND revisado = 0), 0)    AS pendientes
         FROM piezas"
    )->fetch();
}

/** Pareto de defectos: rechazos por defecto, con % acumulado. */
function calidad_pareto(): array {
    $rows = db()->query(
        "SELECT d.nombre AS defecto, d.causa, COUNT(*) AS n
         FROM piezas p JOIN defectos d ON d.id = p.defecto_id
         WHERE p.resultado = 'RECHAZO'
         GROUP BY d.id, d.nombre, d.causa
         ORDER BY n DESC"
    )->fetchAll();
    $total = array_sum(array_column($rows, 'n'));
    $acum = 0;
    foreach ($rows as &$r) {
        $acum += $r['n'];
        $r['pct_acumulado'] = $total ? round(100 * $acum / $total, 1) : 0;
    }
    return $rows;
}

/** Rechazos aún no revisados por calidad (con lote y defecto). */
function rechazos_pendientes(): array {
    return db()->query(
        "SELECT p.id, p.codigo, c.lote, pr.codigo AS prensa, d.nombre AS defecto, d.causa, p.desviacion, p.turno
         FROM piezas p
         JOIN coladas  c       ON c.id = p.colada_id
         JOIN defectos d       ON d.id = p.defecto_id
         LEFT JOIN equipos pr  ON pr.id = p.prensa_id
         WHERE p.resultado = 'RECHAZO' AND p.revisado = 0
         ORDER BY p.id"
    )->fetchAll();
}

// ---------- Mantenimiento ----------

/** Partes de avería con equipo, zona, tipo y técnico. $estado: null | 'abierta' | 'cerrada'. */
function averias_listado(?string $estado = null): array {
    $sql = "SELECT a.id, a.equipo_id, e.codigo AS equipo_codigo, e.nombre AS equipo, z.nombre AS zona,
                   t.nombre AS tipo, a.inicio, a.fin, a.estado, u.nombre AS tecnico, a.accion,
                   TIMESTAMPDIFF(MINUTE, a.inicio, COALESCE(a.fin, NOW())) AS minutos
            FROM averias a
            JOIN equipos e       ON e.id = a.equipo_id
            JOIN zonas z         ON z.id = e.zona_id
            JOIN tipos_averia t  ON t.id = a.tipo_averia_id
            LEFT JOIN usuarios u ON u.id = a.tecnico_id";
    $params = [];
    if ($estado !== null) { $sql .= ' WHERE a.estado = ?'; $params[] = $estado; }
    $sql .= " ORDER BY a.estado = 'abierta' DESC, a.inicio DESC";
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

/** MTTR (tiempo medio de reparación, minutos) y nº de averías por equipo. */
function mttr_por_equipo(): array {
    return db()->query(
        "SELECT e.id, e.codigo, e.nombre,
                COUNT(a.id)                                                  AS averias,
                SUM(a.estado = 'abierta')                                    AS abiertas,
                ROUND(AVG(CASE WHEN a.fin IS NOT NULL
                               THEN TIMESTAMPDIFF(MINUTE, a.inicio, a.fin) END), 1) AS mttr_min
         FROM equipos e
         JOIN averias a ON a.equipo_id = e.id
         GROUP BY e.id, e.codigo, e.nombre
         ORDER BY averias DESC, e.codigo"
    )->fetchAll();
}

// ---------- Eventos y estado de planta ----------

/** Eventos con equipo y zona. Filtros opcionales: severidad y equipo (id). */
function eventos_listado(?string $severidad = null, ?int $equipo_id = null, int $limite = 50): array {
    $where = [];
    $params = [];
    if ($severidad) { $where[] = 'ev.severidad = ?';     $params[] = $severidad; }
    if ($equipo_id) { $where[] = 'ev.equipo_id = ?';  $params[] = $equipo_id; }
    $sql = "SELECT ev.id, ev.inicio, ev.fin, ev.equipo_id, e.codigo AS equipo_codigo, e.nombre AS equipo, z.nombre AS zona,
                   ev.tipo, ev.severidad, ev.descripcion
            FROM eventos ev
            LEFT JOIN equipos e ON e.id = ev.equipo_id
            LEFT JOIN zonas z   ON z.id = e.zona_id"
         . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
         . ' ORDER BY ev.inicio DESC LIMIT ' . max(1, $limite);
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

/** Equipos agrupados por zona, con su estado y nº de averías abiertas. */
function equipos_por_zona(): array {
    return db()->query(
        "SELECT z.nombre AS zona, e.id, e.codigo, e.nombre, e.plc, e.estado,
                COUNT(a.id) AS averias_abiertas
         FROM equipos e
         JOIN zonas z ON z.id = e.zona_id
         LEFT JOIN averias a ON a.equipo_id = e.id AND a.estado = 'abierta'
         GROUP BY z.id, z.nombre, e.id, e.codigo, e.nombre, e.plc, e.estado
         ORDER BY z.id, e.codigo"
    )->fetchAll();
}

// ---------- KPIs por turno ----------

/**
 * KPIs declarados por turno junto a lo que dicen las piezas registradas de ese turno.
 * Sirve para comparar el % conforme declarado con el calculado.
 */
function kpis_comparativa(): array {
    return db()->query(
        "SELECT k.turno, k.fecha, k.oee_planta, k.produccion_t, k.energia_especifica, k.co2,
                k.piezas_total, k.piezas_rechazadas, k.conformes_pct,
                COALESCE(p.n, 0)        AS piezas_registradas,
                COALESCE(p.rech, 0)     AS rechazos_registrados,
                ROUND(100 * (p.n - p.rech) / NULLIF(p.n, 0), 1) AS conformes_pct_calculado
         FROM kpis_turno k
         LEFT JOIN (SELECT turno, COUNT(*) AS n, SUM(resultado = 'RECHAZO') AS rech
                    FROM piezas GROUP BY turno) p ON p.turno = k.turno
         ORDER BY k.fecha DESC, k.id"
    )->fetchAll();
}

// ---------- Catálogos: uso (útil antes de permitir un borrado) ----------

/** Cuántas piezas usan cada defecto. */
function uso_defectos(): array {
    return db()->query(
        "SELECT d.id, d.nombre, d.causa, COUNT(p.id) AS piezas
         FROM defectos d LEFT JOIN piezas p ON p.defecto_id = d.id
         GROUP BY d.id, d.nombre, d.causa ORDER BY d.id"
    )->fetchAll();
}

/** Cuántas averías hay de cada tipo. */
function uso_tipos_averia(): array {
    return db()->query(
        "SELECT t.id, t.nombre, COUNT(a.id) AS averias
         FROM tipos_averia t LEFT JOIN averias a ON a.tipo_averia_id = t.id
         GROUP BY t.id, t.nombre ORDER BY t.id"
    )->fetchAll();
}

/** Cuántos equipos tiene cada zona. */
function uso_zonas(): array {
    return db()->query(
        "SELECT z.id, z.nombre, COUNT(e.codigo) AS equipos
         FROM zonas z LEFT JOIN equipos e ON e.zona_id = z.id
         GROUP BY z.id, z.nombre ORDER BY z.id"
    )->fetchAll();
}

/** Actividad de cada usuario (partes de avería asignados como técnico). */
function uso_usuarios(): array {
    return db()->query(
        "SELECT u.id, u.nombre, u.usuario, u.rol, COUNT(a.id) AS partes
         FROM usuarios u LEFT JOIN averias a ON a.tecnico_id = u.id
         GROUP BY u.id, u.nombre, u.usuario, u.rol ORDER BY u.id"
    )->fetchAll();
}
