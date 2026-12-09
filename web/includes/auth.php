<?php
// Autenticación y control de acceso por rol.
require_once __DIR__ . '/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Páginas que puede ver cada rol (el menú y los guardas require_page() usan esto).
// Los crud_* son los ficheros que desarrolla cada grupo; ya están dados de alta aquí.
const ROLES = [
    'operario'      => ['index', 'trazabilidad', 'mantenimiento', 'datos',
                        'crud_piezas', 'crud_coladas', 'crud_averias', 'crud_eventos'],
    'calidad'       => ['index', 'trazabilidad', 'calidad', 'datos',
                        'crud_piezas', 'crud_defectos'],
    'mantenimiento' => ['index', 'mantenimiento', 'datos',
                        'crud_averias', 'crud_eventos', 'crud_equipos', 'crud_tipos_averia'],
    'responsable'   => ['index', 'trazabilidad', 'calidad', 'mantenimiento', 'informes', 'datos',
                        'crud_coladas', 'crud_kpis_turno'],
    'admin'         => ['index', 'trazabilidad', 'calidad', 'mantenimiento', 'informes', 'datos', 'administracion',
                        'crud_piezas', 'crud_averias', 'crud_coladas', 'crud_kpis_turno', 'crud_eventos',
                        'crud_equipos', 'crud_usuarios', 'crud_defectos', 'crud_tipos_averia', 'crud_zonas'],
];

// Etiquetas del menú superior (orden de aparición).
const PAGES = [
    'index'          => 'Panel',
    'trazabilidad'   => 'Trazabilidad',
    'calidad'        => 'Calidad',
    'mantenimiento'  => 'Mantenimiento',
    'informes'       => 'Informes',
    'datos'          => 'Datos',
    'administracion' => 'Administración',
];

// Páginas CRUD (una por tabla y grupo). Se acceden desde la página "Datos".
// clave => [etiqueta, tabla, grupo]
const CRUDS = [
    'crud_piezas'       => ['Piezas',          'piezas',       1],
    'crud_averias'      => ['Averías',         'averias',      2],
    'crud_coladas'      => ['Coladas',         'coladas',      3],
    'crud_kpis_turno'   => ['KPIs por turno',  'kpis_turno',   4],
    'crud_eventos'      => ['Eventos',         'eventos',      5],
    'crud_equipos'      => ['Equipos',         'equipos',      6],
    'crud_usuarios'     => ['Usuarios',        'usuarios',     7],
    'crud_defectos'     => ['Defectos',        'defectos',     8],
    'crud_tipos_averia' => ['Tipos de avería', 'tipos_averia', 9],
    'crud_zonas'        => ['Zonas',           'zonas',       10],
];

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

// Comprueba usuario+contraseña contra la tabla usuarios (bcrypt).
function login(string $usuario, string $password): bool {
    $st = db()->prepare('SELECT id, nombre, usuario, password_hash, rol FROM usuarios WHERE usuario = ?');
    $st->execute([$usuario]);
    $u = $st->fetch();
    if ($u && password_verify($password, $u['password_hash'])) {
        unset($u['password_hash']);
        session_regenerate_id(true);
        $_SESSION['user'] = $u;
        return true;
    }
    return false;
}

function logout(): void {
    $_SESSION = [];
    session_destroy();
}

function can_see(string $page): bool {
    $u = current_user();
    return $u !== null && in_array($page, ROLES[$u['rol']] ?? [], true);
}

// Guarda para páginas internas: exige sesión y permiso de rol.
function require_page(string $page): void {
    if (!current_user()) { header('Location: login.php'); exit; }
    if (!can_see($page)) { http_response_code(403); echo 'Acceso no autorizado para tu rol.'; exit; }
}

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
