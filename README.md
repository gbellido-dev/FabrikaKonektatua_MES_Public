# Planta Norte · MES — Fase 3 (Fabrika Konektatua)

Punto de partida de la aplicación web de planta (PHP + MariaDB). **Ya funciona:** login contra la base de
datos (sesiones + `password_verify`), menú por rol y las páginas de **consulta** (trazabilidad, calidad,
mantenimiento, informes), con sus consultas de varias tablas en `web/includes/consultas.php`.
**A desarrollar por cada grupo:** el **CRUD completo de la tabla asignada** (sección 9).

Aplicación de referencia (red del centro): **http://172.17.16.78/** — `admin`/`admin`. Es una demostración
en una sola máquina; en vuestro despliegue la web y la base de datos van separadas.

## 1. Arquitectura que vais a montar

| Máquina | Zona | Qué lleva | Tarea |
|---|---|---|---|
| LXC Debian 12 (servidor web) | DMZ | Apache + PHP + la carpeta `web/` de este repositorio, publicada por **HTTPS** | T1 |
| MariaDB 1 (el de la Fase 2) | IT | la base de datos `planta_norte` (`sql/modelo.sql`) | T2 |
| MariaDB 2 (nuevo) | IT | réplica **maestro-maestro** del MariaDB 1 | T5 |

La aplicación escribe solo en uno de los dos MariaDB (**activo-pasivo**): usa el primero de `DB_HOSTS` que
responda y, si cae, pasa al segundo. El puerto 3306 solo debe estar abierto desde el servidor web.

## 2. Requisitos
- Servidor web: Debian 12 con `apache2`, `php`, `libapache2-mod-php` y `php-mysql` (PHP 8.x con PDO MySQL).
- Base de datos: MariaDB 10.x en los dos servidores de la zona IT.

## 3. Base de datos (MariaDB 1, zona IT)
Copia `sql/modelo.sql` al servidor e impórtalo (crea la base `planta_norte`, las 10 tablas y los datos demo):
```bash
mysql -u root -p < modelo.sql
```
Crea el usuario de la aplicación **solo para la IP del servidor web** y con los permisos mínimos:
```sql
CREATE USER 'planta'@'IP_DEL_SERVIDOR_WEB' IDENTIFIED BY 'una-contraseña-robusta';
GRANT SELECT, INSERT, UPDATE, DELETE ON planta_norte.* TO 'planta'@'IP_DEL_SERVIDOR_WEB';
```
Para que acepte conexiones desde la DMZ: `bind-address` en la configuración de MariaDB y una regla de
cortafuegos que permita el 3306 **solo** desde el servidor web.

> **Importante:** `sql/modelo.sql` borra y vuelve a crear las tablas. Importarlo otra vez deja la base de
> datos como al principio y se pierde lo que se haya cambiado.

## 4. Replicación maestro-maestro (MariaDB 1 ⇄ MariaDB 2)
Cada servidor es maestro del otro. Lo que no puede faltar en la configuración:

| Parámetro | MariaDB 1 | MariaDB 2 | Por qué |
|---|---|---|---|
| `server_id` | 1 | 2 | distinto en cada servidor |
| `log_bin` | activado | activado | los dos envían sus cambios |
| `auto_increment_increment` | 2 | 2 | todas las claves primarias son `AUTO_INCREMENT`… |
| `auto_increment_offset` | 1 | 2 | …así uno genera ids impares y el otro pares: nunca chocan |

Después, un usuario de replicación en cada servidor y `CHANGE MASTER TO` en los dos sentidos.
Demostrad que un cambio en cualquiera de los dos aparece en el otro, y que al apagar el activo la aplicación
sigue funcionando con el segundo.

## 5. Servidor web (LXC Debian 12, DMZ)
```bash
git clone https://github.com/gbellido-dev/FabrikaKonektatua_MES_Public.git
```
- Publica **solo la carpeta `web/`** (es el `DocumentRoot` del host virtual). `sql/` y este README no
  deben quedar accesibles por HTTP.
- Configura **HTTPS** en el host virtual (T1).
- Edita `web/config.php`: `DB_HOSTS` (MariaDB 1 y MariaDB 2, en ese orden), usuario y contraseña de la BD.
- Abre `https://<tu-servidor>/login.php`.

## 6. Usuarios de demostración
| Usuario  | Contraseña | Rol           |
|----------|-----------|---------------|
| operario | 1234      | Operario      |
| calidad  | 1234      | Calidad       |
| manto    | 1234      | Mantenimiento |
| jefa     | 1234      | Responsable   |
| admin    | admin     | Administrador |

El menú cambia según el rol (ver `ROLES` en `web/includes/auth.php`).

## 7. Estructura
```
sql/modelo.sql               modelo + datos demo (se importa en MariaDB 1; NO va en el servidor web)
web/                         DocumentRoot del servidor web
web/config.php               servidores MariaDB (DB_HOSTS), usuario y contraseña
web/includes/db.php          conexión PDO con conmutación entre los dos MariaDB
web/includes/auth.php        login, roles (ROLES), menú (PAGES), páginas CRUD (CRUDS) y guardas
web/includes/layout.php      cabecera + menú + pie
web/includes/consultas.php   CONSULTAS PROPORCIONADAS (JOIN / GROUP BY, solo lectura)
web/login.php / logout.php   acceso
web/index.php                panel
web/trazabilidad.php         listado de piezas con filtros, paginación y ficha
web/calidad.php              % conforme, Pareto, rechazos por colada y pendientes de revisión
web/mantenimiento.php        partes de avería y MTTR por equipo
web/informes.php             KPIs por turno, coladas, estado de equipos y eventos
web/administracion.php       uso de los maestros (qué filas tienen dependencias)
web/datos.php                índice de los CRUD que puede usar cada rol (menú "Datos")
web/crud_<tabla>.php         10 ficheros, uno por tabla  <-- LO QUE DESARROLLA CADA GRUPO
web/assets/                  estilos y logo
```

## 8. Consultas proporcionadas (`web/includes/consultas.php`)
Ya están hechas y probadas; úsalas tal cual en tus páginas. Léelas: son el modelo de cómo se escribe una
consulta preparada con filtros opcionales.

| Función | Tablas | Devuelve |
|---|---|---|
| `panel_resumen()` | piezas, averias, coladas, equipos | cifras del panel |
| `piezas_listado($filtros, $limite, $desde)` | piezas, coladas, defectos | piezas filtradas por lote, resultado, defecto, prensa |
| `pieza_ficha($id)` | piezas, coladas, equipos, defectos | ficha completa de una pieza |
| `coladas_resumen()` | coladas, equipos, piezas | piezas, rechazos y % de rechazo por colada |
| `calidad_resumen()` · `calidad_pareto()` · `rechazos_pendientes()` | piezas, coladas, defectos | % conforme, Pareto con % acumulado, rechazos sin revisar |
| `averias_listado($estado)` · `mttr_por_equipo()` | averias, equipos, zonas, tipos_averia, usuarios | partes con sus FKs resueltas, MTTR |
| `eventos_listado($severidad, $equipo)` · `equipos_por_zona()` | eventos, equipos, zonas, averias | eventos y estado de planta |
| `kpis_comparativa()` | kpis_turno, piezas | KPI declarado frente al calculado |
| `uso_zonas()` · `uso_defectos()` · `uso_tipos_averia()` · `uso_usuarios()` | maestros + dependientes | cuántas filas dependen de cada registro |

## 9. Tu tarea: el CRUD de tu tabla
Cada grupo completa **un único fichero**, que ya existe y ya está enganchado al menú
(**Datos**) y a los permisos (`ROLES` y `CRUDS` en `web/includes/auth.php`). No hace falta tocar `auth.php`.

| Grupo | Fichero | Tabla | Roles con acceso |
|---|---|---|---|
| 1 | `crud_piezas.php` | piezas | operario, calidad, admin |
| 2 | `crud_averias.php` | averias | operario, mantenimiento, admin |
| 3 | `crud_coladas.php` | coladas | operario, responsable, admin |
| 4 | `crud_kpis_turno.php` | kpis_turno | responsable, admin |
| 5 | `crud_eventos.php` | eventos | operario, mantenimiento, admin |
| 6 | `crud_equipos.php` | equipos | mantenimiento, admin |
| 7 | `crud_usuarios.php` | usuarios | admin |
| 8 | `crud_defectos.php` | defectos | calidad, admin |
| 9 | `crud_tipos_averia.php` | tipos_averia | mantenimiento, admin |
| 10 | `crud_zonas.php` | zonas | admin |

Al principio de cada fichero están **sus especificaciones**: campos y tipos, validaciones, desplegables
de las claves foráneas, quién puede modificar y reglas propias de la tabla.

Todas las claves primarias se llaman `id` y son `INT AUTO_INCREMENT`: en el alta **no se envían**
(las pone MariaDB) y en editar/borrar se usan para el `WHERE id = ?`. Los códigos de planta
(`IF-01`, `P-000100`, `FE-261203-081`) son campos normales con `UNIQUE`.

Tu CRUD debe incluir:
1. **Listar** los registros de tu tabla (SELECT), con al menos un filtro o búsqueda.
2. **Alta** (INSERT) con formulario. Las claves foráneas se eligen en un **desplegable** cargado desde la tabla relacionada.
3. **Edición** (UPDATE) del registro, con el formulario relleno con sus valores actuales.
4. **Baja** (DELETE) con confirmación. Si la clave foránea lo impide, captura la `PDOException`
   y muestra un mensaje claro (puedes comprobarlo antes con las funciones `uso_*()`).
5. **Validación en el servidor**: obligatorios, tipos, rangos y valores de los ENUM, aunque el formulario ya los valide.
6. **Permisos**: quién puede ver y quién puede modificar, según el rol (no basta con ocultar el botón).
7. Las operaciones que modifican datos van por **POST**, nunca por un enlace GET.

Las consultas de **tu** tabla (SELECT, INSERT, UPDATE y DELETE) las escribes tú: no están en `consultas.php`.

## 10. Buenas prácticas a respetar (se evalúan)
- **Consultas preparadas** (PDO `prepare`/`execute`) siempre — nunca concatenar entrada del usuario.
- **Escapar la salida** con `htmlspecialchars` (helper `e()`), para evitar XSS.
- **Control de acceso** por rol en cada página (`require_page('...')`), no solo ocultar el menú.
- Contraseñas con **`password_hash` / `password_verify`** (nunca en texto plano).

> Los datos de producción reales llegan a MariaDB desde el simulador **OPC UA** (fundición) a través de
> **Node-RED**; las series temporales van a **InfluxDB**. Esta app registra y consulta la parte transaccional.

## 11. Vuestro repositorio
Clonad este repositorio y subid vuestro trabajo a un repositorio **privado** del grupo; invitad al profesorado.
