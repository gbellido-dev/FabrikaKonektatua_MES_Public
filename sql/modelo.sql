-- ============================================================
-- Fabrika Konektatua · Fase 3 — Planta Norte (fundicion) MES
-- Modelo relacional (MariaDB/MySQL) + datos de demostracion
-- Base de datos transaccional. Las series temporales van a InfluxDB.
-- Todas las claves primarias son INT AUTO_INCREMENT (columna id).
-- Los codigos de planta (IF-01, P-000100...) son campos UNIQUE, no claves.
-- ============================================================
CREATE DATABASE IF NOT EXISTS planta_norte CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE planta_norte;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS piezas, coladas, eventos, averias, kpis_turno, equipos, zonas, defectos, tipos_averia, usuarios;
SET FOREIGN_KEY_CHECKS=1;

-- ---------- Maestros ----------
CREATE TABLE zonas (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  nombre  VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE equipos (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  codigo  VARCHAR(12) NOT NULL UNIQUE,
  nombre  VARCHAR(80) NOT NULL,
  zona_id INT NOT NULL,
  plc     VARCHAR(40),
  estado  ENUM('RUN','WARN','ALARM','IDLE') NOT NULL DEFAULT 'RUN',
  CONSTRAINT fk_equipos_zona FOREIGN KEY (zona_id) REFERENCES zonas(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE defectos (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  causa  VARCHAR(120)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tipos_averia (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE usuarios (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nombre        VARCHAR(80) NOT NULL,
  usuario       VARCHAR(40) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol           ENUM('operario','calidad','mantenimiento','responsable','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Operacionales ----------
CREATE TABLE coladas (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  lote          VARCHAR(20) NOT NULL UNIQUE,
  horno_id      INT NOT NULL,
  temp_colada   DECIMAL(6,1),
  humedad_arena DECIMAL(4,2),
  inoculada     TINYINT(1) NOT NULL DEFAULT 1,
  inicio        DATETIME,
  fin           DATETIME NULL,
  estado        ENUM('activa','cerrada') NOT NULL DEFAULT 'activa',
  CONSTRAINT fk_coladas_horno FOREIGN KEY (horno_id) REFERENCES equipos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE piezas (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  codigo         VARCHAR(16) NOT NULL UNIQUE,
  colada_id      INT NOT NULL,
  molde          VARCHAR(16),
  prensa_id      INT NULL,
  temp_colada    DECIMAL(6,1),
  humedad_arena  DECIMAL(4,2),
  inoculada      TINYINT(1),
  t_enfriamiento DECIMAL(5,1),
  temp_desmoldeo DECIMAL(6,1),
  desviacion     DECIMAL(5,3),
  resultado      ENUM('OK','RECHAZO') NOT NULL,
  defecto_id     INT NOT NULL,
  turno          VARCHAR(20),
  revisado       TINYINT(1) NOT NULL DEFAULT 0,
  registrado_en  DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_piezas_colada  FOREIGN KEY (colada_id)  REFERENCES coladas(id),
  CONSTRAINT fk_piezas_defecto FOREIGN KEY (defecto_id) REFERENCES defectos(id),
  CONSTRAINT fk_piezas_prensa  FOREIGN KEY (prensa_id)  REFERENCES equipos(id),
  INDEX idx_piezas_colada (colada_id),
  INDEX idx_piezas_resultado (resultado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE eventos (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  equipo_id     INT NULL,
  tipo          VARCHAR(30),
  severidad     ENUM('OK','WARN','ALARM'),
  descripcion   VARCHAR(200),
  inicio        DATETIME,
  fin           DATETIME NULL,
  CONSTRAINT fk_eventos_equipo FOREIGN KEY (equipo_id) REFERENCES equipos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE averias (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  equipo_id      INT NOT NULL,
  tipo_averia_id INT NOT NULL,
  inicio         DATETIME NOT NULL,
  fin            DATETIME NULL,
  estado         ENUM('abierta','cerrada') NOT NULL DEFAULT 'abierta',
  tecnico_id     INT NULL,
  accion         VARCHAR(200),
  CONSTRAINT fk_averias_equipo  FOREIGN KEY (equipo_id)      REFERENCES equipos(id),
  CONSTRAINT fk_averias_tipo    FOREIGN KEY (tipo_averia_id) REFERENCES tipos_averia(id),
  CONSTRAINT fk_averias_tecnico FOREIGN KEY (tecnico_id)     REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE kpis_turno (
  id                 INT AUTO_INCREMENT PRIMARY KEY,
  turno              VARCHAR(20),
  fecha              DATE,
  oee_planta         DECIMAL(4,1),
  produccion_t       DECIMAL(6,2),
  conformes_pct      DECIMAL(4,1),
  energia_especifica INT,
  co2                DECIMAL(4,2),
  piezas_total       INT,
  piezas_rechazadas  INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Datos de demostracion
-- ============================================================
INSERT INTO zonas (id,nombre) VALUES
 (1,'Fusion'),(2,'Moldeo'),(3,'Colada'),(4,'Enfriamiento'),(5,'Acabado'),(6,'Calidad');

INSERT INTO equipos (id,codigo,nombre,zona_id,plc,estado) VALUES
 (1,'IF-01','Horno induccion 01',1,'S7-1515','RUN'),
 (2,'IF-02','Horno induccion 02',1,'S7-1515','WARN'),
 (3,'MP-01','Prensa moldeo superior',2,'S7-1512','RUN'),
 (4,'MP-02','Prensa moldeo inferior',2,'S7-1512','RUN'),
 (5,'ROB-03','Robot machos',2,'S7-1512','RUN'),
 (6,'COL-01','Colada automatica',3,'S7-1516F','RUN'),
 (7,'ROB-01','Robot inoculacion',3,'S7-1516F','RUN'),
 (8,'ENF-01','Tunel enfriamiento',4,'ET200SP','RUN'),
 (9,'DES-01','Desmoldeo vibratorio',5,'S7-1512','IDLE'),
 (10,'ROB-02','Robot manipulacion',5,'S7-1512','RUN'),
 (11,'QC-01','Celula calidad 3D',6,'S7-1500','RUN');

INSERT INTO defectos (id,nombre,causa) VALUES
 (1,'Ninguno','-'),(2,'Union fria','Colada fria'),(3,'Porosidad','Arena humeda'),(4,'Deformacion','Desmoldeo caliente'),(5,'Fundicion blanca','Sin inocular');

INSERT INTO tipos_averia (id,nombre) VALUES
 (1,'Termopar descalibrado (IF)'),
 (2,'Rodamiento desmoldeo'),
 (3,'Cambio de cuchara lento'),
 (4,'Ventilador de tunel'),
 (5,'Pinza de robot'),
 (6,'Filtro de polvo saturado'),
 (7,'Deriva del escaner QC');

-- Password demo: 1234 (admin -> admin). Hash bcrypt (password_hash).
INSERT INTO usuarios (id,nombre,usuario,password_hash,rol) VALUES
 (1,'Aitor Operario','operario','$2y$10$9nguWlIrUTeQAbQhbiZrIuBM9FifzTZi9GF5u3pUOTxCEhWqiigh.','operario'),
 (2,'Maite Calidad','calidad','$2y$10$9nguWlIrUTeQAbQhbiZrIuBM9FifzTZi9GF5u3pUOTxCEhWqiigh.','calidad'),
 (3,'Jon Mantenimiento','manto','$2y$10$9nguWlIrUTeQAbQhbiZrIuBM9FifzTZi9GF5u3pUOTxCEhWqiigh.','mantenimiento'),
 (4,'Rosa Responsable','jefa','$2y$10$9nguWlIrUTeQAbQhbiZrIuBM9FifzTZi9GF5u3pUOTxCEhWqiigh.','responsable'),
 (5,'Administrador','admin','$2y$10$LJrV8eZoEWHh1n.ra0FZceuoe9j4UN8SnoE6p1FfRb9QVt83y80X2','admin');

INSERT INTO coladas (id,lote,horno_id,temp_colada,humedad_arena,inoculada,inicio,fin,estado) VALUES
 (1,'FE-261203-081',1,1428,3.5,1,'2026-12-03 06:12:00','2026-12-03 06:41:00','cerrada'),
 (2,'FE-261203-082',2,1399,4.1,1,'2026-12-03 06:44:00','2026-12-03 07:15:00','cerrada'),
 (3,'FE-261203-083',1,1402,3.6,0,'2026-12-03 07:18:00','2026-12-03 07:49:00','cerrada'),
 (4,'FE-261203-084',2,1431,3.7,1,'2026-12-03 07:52:00','2026-12-03 08:23:00','cerrada'),
 (5,'FE-261203-085',1,1418,3.9,1,'2026-12-03 08:26:00',NULL,'activa');

INSERT INTO piezas (id,codigo,colada_id,molde,prensa_id,temp_colada,humedad_arena,inoculada,t_enfriamiento,temp_desmoldeo,desviacion,resultado,defecto_id,turno) VALUES
 (1,'P-000100',1,'M-3200',3,1427,3.58,1,49.2,633,0.208,'RECHAZO',4,'Manana 03/12'),
 (2,'P-000101',1,'M-3201',4,1423,3.34,1,48.0,610,0.09,'OK',1,'Manana 03/12'),
 (3,'P-000102',1,'M-3202',3,1433,3.49,1,47.2,610,0.114,'OK',1,'Manana 03/12'),
 (4,'P-000103',1,'M-3203',3,1425,3.37,1,46.1,602,0.108,'OK',1,'Manana 03/12'),
 (5,'P-000104',1,'M-3204',4,1423,3.33,1,49.1,634,0.206,'RECHAZO',4,'Manana 03/12'),
 (6,'P-000105',1,'M-3205',3,1430,3.42,1,45.7,592,0.112,'OK',1,'Manana 03/12'),
 (7,'P-000106',1,'M-3206',3,1426,3.69,1,49.4,631,0.142,'RECHAZO',4,'Manana 03/12'),
 (8,'P-000107',1,'M-3207',3,1427,3.42,1,49.1,619,0.103,'OK',1,'Manana 03/12'),
 (9,'P-000108',1,'M-3208',3,1424,3.44,1,46.8,620,0.103,'OK',1,'Manana 03/12'),
 (10,'P-000109',1,'M-3209',4,1434,3.47,1,48.6,604,0.132,'OK',1,'Manana 03/12'),
 (11,'P-000110',1,'M-3210',4,1426,3.46,1,45.5,591,0.132,'OK',1,'Manana 03/12'),
 (12,'P-000111',2,'M-3211',3,1405,3.94,1,46.1,609,0.1,'OK',1,'Manana 03/12'),
 (13,'P-000112',2,'M-3212',3,1401,3.99,1,48.3,629,0.18,'RECHAZO',2,'Manana 03/12'),
 (14,'P-000113',2,'M-3213',3,1400,3.95,1,48.2,599,0.166,'RECHAZO',2,'Manana 03/12'),
 (15,'P-000114',2,'M-3214',3,1398,3.98,1,46.5,618,0.205,'RECHAZO',2,'Manana 03/12'),
 (16,'P-000115',2,'M-3215',3,1401,3.91,1,46.6,630,0.144,'RECHAZO',2,'Manana 03/12'),
 (17,'P-000116',2,'M-3216',3,1400,4.05,1,47.0,631,0.196,'RECHAZO',2,'Manana 03/12'),
 (18,'P-000117',2,'M-3217',4,1396,4.0,1,46.3,605,0.168,'OK',1,'Manana 03/12'),
 (19,'P-000118',2,'M-3218',4,1400,4.07,1,46.1,624,0.158,'OK',1,'Manana 03/12'),
 (20,'P-000119',2,'M-3219',4,1397,4.22,1,50.0,599,0.168,'RECHAZO',2,'Manana 03/12'),
 (21,'P-000120',2,'M-3220',4,1394,4.0,1,48.2,632,0.189,'RECHAZO',2,'Manana 03/12'),
 (22,'P-000121',2,'M-3221',4,1402,3.92,1,48.2,598,0.179,'RECHAZO',2,'Manana 03/12'),
 (23,'P-000122',3,'M-3222',4,1404,3.52,0,47.8,623,0.166,'RECHAZO',2,'Manana 03/12'),
 (24,'P-000123',3,'M-3223',4,1395,3.74,0,47.2,631,0.195,'RECHAZO',2,'Manana 03/12'),
 (25,'P-000124',3,'M-3224',3,1408,3.64,0,47.3,633,0.188,'RECHAZO',4,'Manana 03/12'),
 (26,'P-000125',3,'M-3225',4,1399,3.41,0,47.2,623,0.185,'RECHAZO',2,'Manana 03/12'),
 (27,'P-000126',3,'M-3226',4,1397,3.74,0,47.4,594,0.2,'OK',1,'Manana 03/12'),
 (28,'P-000127',3,'M-3227',4,1406,3.45,0,49.4,634,0.212,'RECHAZO',4,'Manana 03/12'),
 (29,'P-000128',3,'M-3228',4,1403,3.51,0,45.2,627,0.212,'RECHAZO',2,'Manana 03/12'),
 (30,'P-000129',3,'M-3229',4,1396,3.52,0,47.4,607,0.217,'RECHAZO',2,'Manana 03/12'),
 (31,'P-000130',3,'M-3230',4,1404,3.67,0,46.6,616,0.143,'OK',1,'Manana 03/12'),
 (32,'P-000131',3,'M-3231',4,1400,3.54,0,47.9,607,0.217,'RECHAZO',2,'Manana 03/12'),
 (33,'P-000132',3,'M-3232',3,1406,3.71,0,49.9,595,0.154,'RECHAZO',5,'Manana 03/12'),
 (34,'P-000133',4,'M-3233',3,1431,3.59,1,46.7,629,0.196,'RECHAZO',4,'Manana 03/12'),
 (35,'P-000134',4,'M-3234',3,1438,3.86,1,49.6,610,0.089,'OK',1,'Manana 03/12'),
 (36,'P-000135',4,'M-3235',3,1437,3.76,1,49.3,620,0.112,'OK',1,'Manana 03/12'),
 (37,'P-000136',4,'M-3236',4,1429,3.72,1,46.2,610,0.063,'OK',1,'Manana 03/12'),
 (38,'P-000137',4,'M-3237',3,1435,3.85,1,47.6,599,0.069,'OK',1,'Manana 03/12'),
 (39,'P-000138',4,'M-3238',4,1427,3.62,1,47.1,623,0.107,'OK',1,'Manana 03/12'),
 (40,'P-000139',4,'M-3239',3,1435,3.72,1,49.5,627,0.095,'OK',1,'Manana 03/12'),
 (41,'P-000140',4,'M-3240',4,1426,3.88,1,46.9,618,0.081,'OK',1,'Manana 03/12'),
 (42,'P-000141',4,'M-3241',3,1438,3.65,1,47.9,618,0.103,'OK',1,'Manana 03/12'),
 (43,'P-000142',4,'M-3242',4,1425,3.54,1,46.3,629,0.191,'RECHAZO',4,'Manana 03/12'),
 (44,'P-000143',4,'M-3243',3,1437,3.55,1,48.4,615,0.073,'OK',1,'Manana 03/12'),
 (45,'P-000144',5,'M-3244',3,1413,3.86,1,47.1,632,0.159,'RECHAZO',4,'Manana 03/12'),
 (46,'P-000145',5,'M-3245',3,1425,3.95,1,47.7,620,0.085,'OK',1,'Manana 03/12'),
 (47,'P-000146',5,'M-3246',4,1417,4.05,1,47.9,623,0.157,'RECHAZO',3,'Manana 03/12'),
 (48,'P-000147',5,'M-3247',4,1417,3.78,1,47.5,604,0.119,'OK',1,'Manana 03/12'),
 (49,'P-000148',5,'M-3248',3,1421,3.87,1,49.4,609,0.099,'OK',1,'Manana 03/12'),
 (50,'P-000149',5,'M-3249',4,1425,3.93,1,45.9,607,0.105,'OK',1,'Manana 03/12'),
 (51,'P-000150',5,'M-3250',3,1424,4.05,1,49.0,603,0.162,'OK',1,'Manana 03/12');

INSERT INTO eventos (equipo_id,tipo,severidad,descripcion,inicio) VALUES
 (9,'Averia','ALARM','Rodamiento desmoldeo - linea en riesgo','2026-12-03 08:05:00'),
 (11,'Rechazo','WARN','Pieza P-000132 RECHAZO (fundicion blanca)','2026-12-03 07:48:00'),
 (2,'Cambio estado','WARN','IF-02 pasa a WARN (nivel de carga bajo)','2026-12-03 07:20:00'),
 (2,'Mantenimiento','OK','Termopar recalibrado - vuelve a RUN','2026-12-03 06:58:00'),
 (2,'Averia','ALARM','Termopar descalibrado','2026-12-03 06:20:00');

INSERT INTO averias (equipo_id,tipo_averia_id,inicio,fin,estado,tecnico_id,accion) VALUES
 (2,1,'2026-12-03 06:20:00','2026-12-03 06:58:00','cerrada',3,'Recalibracion del termopar'),
 (9,2,'2026-12-03 08:05:00',NULL,'abierta',3,'Pendiente de sustitucion'),
 (6,3,'2026-12-02 22:40:00','2026-12-02 23:10:00','cerrada',3,'Engrase del carro de grua');

INSERT INTO kpis_turno (turno,fecha,oee_planta,produccion_t,conformes_pct,energia_especifica,co2,piezas_total,piezas_rechazadas) VALUES
 ('Manana 03/12','2026-12-03',87.4,12.3,98.1,548,0.42,205,4),
 ('Noche 02/12','2026-12-02',85.9,11.8,97.4,562,0.44,198,5),
 ('Tarde 02/12','2026-12-02',88.6,12.6,98.6,539,0.41,210,3);

