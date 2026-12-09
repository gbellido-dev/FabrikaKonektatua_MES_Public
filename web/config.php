<?php
// Configuración de la aplicación. Cambia los valores por los de tu infraestructura.

// Servidores MariaDB (zona IT), en orden de preferencia: nombre DNS o IP.
// Replicación maestro-maestro en modo ACTIVO-PASIVO: la aplicación usa el primero
// que responde; si el activo cae, pasa automáticamente al segundo.
define('DB_HOSTS', ['192.168.20.11', '192.168.20.12']);   // <-- cambiar (maestro 1, maestro 2)
define('DB_NAME',  'planta_norte');
define('DB_USER',  'planta');     // usuario de la app: solo SELECT, INSERT, UPDATE, DELETE   <-- cambiar
define('DB_PASS',  'planta');     // <-- cambiar
define('APP_NAME', 'Planta Norte · MES');
