<?php
// Conexión PDO a MariaDB (una sola instancia reutilizada).
// Prueba los servidores de DB_HOSTS en orden y se queda con el primero que responde
// (maestro-maestro activo-pasivo: si cae el activo, la app sigue con el otro).
require_once __DIR__ . '/../config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $hosts = defined('DB_HOSTS') ? DB_HOSTS : [DB_HOST];
    foreach ($hosts as $host) {
        try {
            [$h, $puerto] = array_pad(explode(':', $host, 2), 2, '3306');   // admite "host" o "host:puerto"
            $dsn = 'mysql:host=' . $h . ';port=' . (int)$puerto . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 2,      // segundos antes de probar el siguiente
            ]);
            return $pdo;
        } catch (PDOException $ex) {
            error_log('MariaDB ' . $host . ' no disponible: ' . $ex->getMessage());
        }
    }
    // Ningún servidor responde: mensaje genérico al usuario, detalle solo en el log de PHP.
    http_response_code(503);
    exit('Base de datos no disponible. Inténtalo más tarde.');
}
