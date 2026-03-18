-- Backup generado automáticamente
-- Fecha: 2026-03-04 04:11:09
-- Base de datos: centro_estudios

SET FOREIGN_KEY_CHECKS=0;

-- --------------------------------------------------------
-- Estructura para tabla: `asignaturas`
DROP TABLE IF EXISTS `asignaturas`;
CREATE TABLE `asignaturas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `especialidad_id` int(11) NOT NULL,
  `grado` int(11) NOT NULL,
  `creditos` int(11) DEFAULT NULL,
  `estado` enum('ACTIVA','INACTIVA') DEFAULT 'ACTIVA',
  PRIMARY KEY (`id`),
  KEY `especialidad_id` (`especialidad_id`),
  CONSTRAINT `asignaturas_ibfk_1` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `asignaturas`
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('3', 'base de datos 1', '1', '1', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('4', 'programacion 1', '1', '1', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('7', 'base de datos 2', '1', '2', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('8', 'programacion 2', '1', '2', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('9', 'base de datos 3', '1', '3', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('10', 'programacion 3', '1', '3', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('11', 'hierro 1', '2', '1', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('12', 'metal 1', '2', '1', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('13', 'hierro 2', '2', '2', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('14', 'metal 2', '2', '2', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('15', 'hierro 3', '2', '3', NULL, 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('16', 'metal 3', '2', '3', NULL, 'ACTIVA');

-- --------------------------------------------------------
-- Estructura para tabla: `backup_automatico_config`
DROP TABLE IF EXISTS `backup_automatico_config`;
CREATE TABLE `backup_automatico_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `habilitado` tinyint(1) DEFAULT 0,
  `tipo` enum('completo','incremental') DEFAULT 'completo',
  `frecuencia` enum('diario','semanal','mensual') DEFAULT 'diario',
  `hora_ejecucion` time DEFAULT '02:00:00',
  `dia_semana` int(11) DEFAULT 1,
  `dia_mes` int(11) DEFAULT 1,
  `mantener_backups` int(11) DEFAULT 30,
  `ultima_ejecucion` datetime DEFAULT NULL,
  `proxima_ejecucion` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_config` (`habilitado`,`tipo`,`frecuencia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Estructura para tabla: `direcciones`
DROP TABLE IF EXISTS `direcciones`;
CREATE TABLE `direcciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `calle` varchar(120) NOT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `entrecalles` varchar(120) DEFAULT NULL,
  `barrio` varchar(120) DEFAULT NULL,
  `municipio` varchar(120) NOT NULL,
  `provincia` varchar(120) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Estructura para tabla: `especialidades`
DROP TABLE IF EXISTS `especialidades`;
CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `nivel` varchar(30) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `especialidades`
INSERT INTO `especialidades` (`id`, `nombre`, `activo`, `nivel`) VALUES ('1', 'informatica', '1', 'Técnico Medio');
INSERT INTO `especialidades` (`id`, `nombre`, `activo`, `nivel`) VALUES ('2', 'soldadura', '1', 'Obrero Calificado');

-- --------------------------------------------------------
-- Estructura para tabla: `estudiante_representante`
DROP TABLE IF EXISTS `estudiante_representante`;
CREATE TABLE `estudiante_representante` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `representante_id` int(11) NOT NULL,
  `es_principal` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `estudiante_representante_unique` (`estudiante_id`,`representante_id`),
  KEY `estudiante_id` (`estudiante_id`),
  KEY `representante_id` (`representante_id`),
  CONSTRAINT `est_rep_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `est_rep_ibfk_2` FOREIGN KEY (`representante_id`) REFERENCES `representantes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Estructura para tabla: `estudiantes`
DROP TABLE IF EXISTS `estudiantes`;
CREATE TABLE `estudiantes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(80) NOT NULL,
  `apellidos` varchar(120) NOT NULL,
  `carnet_identidad` varchar(20) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `sexo` enum('MASCULINO','FEMENINO') NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `direccion_id` int(11) DEFAULT NULL,
  `especialidad_id` int(11) NOT NULL,
  `grado` int(11) NOT NULL,
  `estado` enum('ACTIVO','INACTIVO','GRADUADO','BAJA') DEFAULT 'ACTIVO',
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carnet_identidad` (`carnet_identidad`),
  KEY `direccion_id` (`direccion_id`),
  KEY `especialidad_id` (`especialidad_id`),
  CONSTRAINT `estudiantes_ibfk_1` FOREIGN KEY (`direccion_id`) REFERENCES `direcciones` (`id`) ON DELETE SET NULL,
  CONSTRAINT `estudiantes_ibfk_2` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Estructura para tabla: `estudiantes_bajas`
DROP TABLE IF EXISTS `estudiantes_bajas`;
CREATE TABLE `estudiantes_bajas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id_original` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `apellidos` varchar(120) NOT NULL,
  `carnet_identidad` varchar(20) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `sexo` enum('MASCULINO','FEMENINO') NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `direccion_completa` text DEFAULT NULL,
  `especialidad_id` int(11) NOT NULL,
  `especialidad_nombre` varchar(100) NOT NULL,
  `grado` int(11) NOT NULL,
  `estado` enum('ACTIVO','INACTIVO','GRADUADO','BAJA') DEFAULT 'ACTIVO',
  `foto` varchar(255) DEFAULT NULL,
  `fecha_baja` datetime NOT NULL DEFAULT current_timestamp(),
  `motivo_baja` varchar(255) DEFAULT 'ELIMINACIÓN POR SECRETARÍA',
  `usuario_baja` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `especialidad_id` (`especialidad_id`),
  KEY `fecha_baja` (`fecha_baja`),
  KEY `estudiante_id_original` (`estudiante_id_original`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Estructura para tabla: `log_operaciones`
DROP TABLE IF EXISTS `log_operaciones`;
CREATE TABLE `log_operaciones` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `usuario` varchar(100) NOT NULL,
  `rol` varchar(50) NOT NULL DEFAULT '',
  `accion` varchar(100) NOT NULL DEFAULT '',
  `descripcion` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_usuario` (`usuario`),
  KEY `idx_rol` (`rol`),
  KEY `idx_fecha` (`fecha`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `log_operaciones`
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('1', '2026-03-04 03:28:26', 'admin', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('2', '2026-03-04 03:28:34', 'admin', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('3', '2026-03-04 03:30:43', 'admin', 'administrador', 'Crear usuario', 'Se creó el usuario Adriana Perez con rol secretaria y nombre de usuario \'adriana\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('4', '2026-03-04 03:30:47', 'admin', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('5', '2026-03-04 03:30:55', 'adriana', 'secretaria', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('6', '2026-03-04 03:31:06', 'adriana', 'secretaria', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('7', '2026-03-04 03:31:19', 'admin', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('8', '2026-03-04 03:33:06', 'admin', 'administrador', 'Actualizar usuario', 'Se actualizó el usuario: Administrador Sistema (admin)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('9', '2026-03-04 03:50:00', 'admin', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'informatica\' con nivel \'Técnico Medio\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('10', '2026-03-04 03:50:08', 'admin', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'soldadura\' con nivel \'Obrero Calificado\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('11', '2026-03-04 03:52:50', 'admin', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('12', '2026-03-04 03:52:54', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('13', '2026-03-04 03:52:58', 'leo', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('14', '2026-03-04 03:53:09', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('15', '2026-03-04 03:53:24', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'prueba\' en la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('16', '2026-03-04 03:57:28', 'leo', 'administrador', 'Actualizar usuario', 'Se actualizó el usuario: Administrador Sistema (leo)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('17', '2026-03-04 04:00:18', 'leo', 'administrador', 'Actualizar usuario', 'Se actualizó el usuario: Administrador Sistema (leo)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('18', '2026-03-04 04:00:29', 'leo', 'administrador', 'Actualizar usuario', 'Se actualizó el usuario: Administrador Sistema (leo)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('19', '2026-03-04 04:07:34', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('20', '2026-03-04 04:08:14', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'prueba2\' en la especialidad \'informatica\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('21', '2026-03-04 04:08:31', 'leo', 'administrador', 'Eliminar asignaturas masivamente', 'Se ejecutó acción masiva \'eliminar\' sobre 1 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('22', '2026-03-04 04:08:42', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'base de datos 1\' en la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('23', '2026-03-04 04:08:49', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'programacion 1\' en la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('24', '2026-03-04 04:09:03', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'base de datos 2\' en la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('25', '2026-03-04 04:09:09', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'programacion 2\' en la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('26', '2026-03-04 04:09:30', 'leo', 'administrador', 'Eliminar asignaturas masivamente', 'Se ejecutó acción masiva \'eliminar\' sobre 2 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('27', '2026-03-04 04:09:38', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'base de datos 2\' en la especialidad \'informatica\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('28', '2026-03-04 04:09:42', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'prueba2\' de la especialidad \'informatica\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('29', '2026-03-04 04:09:47', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'programacion 2\' en la especialidad \'informatica\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('30', '2026-03-04 04:09:56', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'base de datos 3\' en la especialidad \'informatica\' (grado 3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('31', '2026-03-04 04:10:02', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'programacion 3\' en la especialidad \'informatica\' (grado 3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('32', '2026-03-04 04:10:16', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'hierro 1\' en la especialidad \'soldadura\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('33', '2026-03-04 04:10:21', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'metal 1\' en la especialidad \'soldadura\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('34', '2026-03-04 04:10:29', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'hierro 2\' en la especialidad \'soldadura\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('35', '2026-03-04 04:10:39', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'metal 2\' en la especialidad \'soldadura\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('36', '2026-03-04 04:10:48', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'hierro 3\' en la especialidad \'soldadura\' (grado 3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('37', '2026-03-04 04:10:52', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'metal 3\' en la especialidad \'soldadura\' (grado 3).');

-- --------------------------------------------------------
-- Estructura para tabla: `notas`
DROP TABLE IF EXISTS `notas`;
CREATE TABLE `notas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `asignatura_id` int(11) NOT NULL,
  `grado` int(11) NOT NULL,
  `nota` decimal(5,2) NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nota_unica` (`estudiante_id`,`asignatura_id`,`grado`) USING BTREE,
  KEY `estudiante_id` (`estudiante_id`),
  KEY `asignatura_id` (`asignatura_id`),
  CONSTRAINT `notas_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notas_ibfk_2` FOREIGN KEY (`asignatura_id`) REFERENCES `asignaturas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Estructura para tabla: `notas_bajas`
DROP TABLE IF EXISTS `notas_bajas`;
CREATE TABLE `notas_bajas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_baja_id` int(11) NOT NULL,
  `asignatura_id` int(11) NOT NULL,
  `asignatura_nombre` varchar(100) NOT NULL,
  `grado` int(11) NOT NULL,
  `nota` decimal(5,2) NOT NULL,
  `fecha_registro_original` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `estudiante_baja_id` (`estudiante_baja_id`),
  KEY `asignatura_id` (`asignatura_id`),
  CONSTRAINT `notas_bajas_ibfk_1` FOREIGN KEY (`estudiante_baja_id`) REFERENCES `estudiantes_bajas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Estructura para tabla: `representantes`
DROP TABLE IF EXISTS `representantes`;
CREATE TABLE `representantes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) NOT NULL,
  `parentesco` enum('PADRE','MADRE','TUTOR') NOT NULL,
  `ocupacion` varchar(120) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `centro_trabajo` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Estructura para tabla: `representantes_bajas`
DROP TABLE IF EXISTS `representantes_bajas`;
CREATE TABLE `representantes_bajas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_baja_id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `parentesco` enum('PADRE','MADRE','TUTOR') NOT NULL,
  `ocupacion` varchar(120) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `centro_trabajo` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `estudiante_baja_id` (`estudiante_baja_id`),
  CONSTRAINT `representantes_bajas_ibfk_1` FOREIGN KEY (`estudiante_baja_id`) REFERENCES `estudiantes_bajas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Estructura para tabla: `usuario`
DROP TABLE IF EXISTS `usuario`;
CREATE TABLE `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(100) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `rol` enum('administrador','secretaria') NOT NULL DEFAULT 'secretaria',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user` (`user`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `usuario`
INSERT INTO `usuario` (`id`, `user`, `pass`, `nombre`, `apellidos`, `telefono`, `rol`, `activo`) VALUES ('1', 'leo', '$2y$10$MwRmHUNOdaHxGE6TdX.sG.HY2uOkRK8RQtGiN.72eGIIZNLytkswK', 'Administrador', 'Sistema', '23423', 'administrador', '1');
INSERT INTO `usuario` (`id`, `user`, `pass`, `nombre`, `apellidos`, `telefono`, `rol`, `activo`) VALUES ('2', 'adriana', '$2y$10$.l5qI8/iDAxXx40xATBHKOFAFw.37On.CmSaHSXroIfRAqHieXRfG', 'Adriana', 'Perez', '56782213', 'secretaria', '1');

SET FOREIGN_KEY_CHECKS=1;
