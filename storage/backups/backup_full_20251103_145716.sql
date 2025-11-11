-- Backup generado automáticamente
-- Fecha: 2025-11-03 09:57:16
-- Base de datos: if0_40296545_centro_docente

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
) ENGINE=InnoDB AUTO_INCREMENT=149 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `asignaturas`
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('70', 'Programación I', '1', '1', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('71', 'Sistemas Operativos', '1', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('72', 'Redes I', '1', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('73', 'Matemática Aplicada', '1', '1', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('74', 'Programación II', '1', '2', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('75', 'Base de Datos', '1', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('76', 'Redes II', '1', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('77', 'Desarrollo Web', '1', '2', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('78', 'Programación Avanzada', '1', '3', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('79', 'Seguridad Informática', '1', '3', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('80', 'Proyecto de Software', '1', '3', '5', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('81', 'Inteligencia Artificial', '1', '3', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('82', 'Contabilidad I', '2', '1', '4', 'INACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('83', 'Matemática Financiera', '2', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('84', 'Derecho Comercial', '2', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('85', 'Informática Aplicada', '2', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('86', 'Contabilidad II', '2', '2', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('87', 'Costos y Presupuestos', '2', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('88', 'Auditoría I', '2', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('89', 'Impuestos I', '2', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('90', 'Contabilidad III', '2', '3', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('91', 'Auditoría II', '2', '3', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('92', 'Análisis Financiero', '2', '3', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('93', 'Gestión Tributaria', '2', '3', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('94', 'Electrónica Básica', '3', '1', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('95', 'Matemática Técnica', '3', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('96', 'Dibujo Técnico', '3', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('97', 'Física Aplicada', '3', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('98', 'Electrónica Digital', '3', '2', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('99', 'Circuitos Integrados', '3', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('100', 'Instrumentación', '3', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('101', 'Telecomunicaciones', '3', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('102', 'Microcontroladores', '3', '3', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('103', 'Sistemas Embebidos', '3', '3', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('104', 'Automatización', '3', '3', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('105', 'Proyecto Electrónico', '3', '3', '5', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('106', 'Administración I', '4', '1', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('107', 'Contabilidad Básica', '4', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('108', 'Derecho Laboral', '4', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('109', 'Comunicación Empresarial', '4', '1', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('110', 'Administración II', '4', '2', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('111', 'Recursos Humanos', '4', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('112', 'Mercadotecnia', '4', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('113', 'Finanzas', '4', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('114', 'Administración III', '4', '3', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('115', 'Gestión de Proyectos', '4', '3', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('116', 'Planificación Estratégica', '4', '3', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('117', 'Emprendimiento', '4', '3', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('118', 'Agronomía I', '5', '1', '4', 'INACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('119', 'Suelos y Fertilizantes', '5', '1', '3', 'INACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('120', 'Botánica', '5', '1', '3', 'INACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('121', 'Meteorología', '5', '1', '3', 'INACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('122', 'Agronomía II', '5', '2', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('123', 'Fitopatología', '5', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('124', 'Riego y Drenaje', '5', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('125', 'Maquinaria Agrícola', '5', '2', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('126', 'Agronomía III', '5', '3', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('127', 'Agricultura Sostenible', '5', '3', '3', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('128', 'Gestión de Fincas', '5', '3', '4', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('129', 'Proyecto Agrícola', '5', '3', '5', 'ACTIVA');
INSERT INTO `asignaturas` (`id`, `nombre`, `especialidad_id`, `grado`, `creditos`, `estado`) VALUES ('130', 'logica tecnica de la programacion', '1', '3', NULL, 'ACTIVA');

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcado de datos para tabla: `backup_automatico_config`
INSERT INTO `backup_automatico_config` (`id`, `habilitado`, `tipo`, `frecuencia`, `hora_ejecucion`, `dia_semana`, `dia_mes`, `mantener_backups`, `ultima_ejecucion`, `proxima_ejecucion`, `created_at`, `updated_at`) VALUES ('1', '1', 'completo', 'diario', '05:00:00', '1', '16', '15', NULL, '2025-11-04 05:00:00', '2025-11-02 17:21:32', '2025-11-03 06:09:13');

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
) ENGINE=InnoDB AUTO_INCREMENT=98 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `direcciones`
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('6', 'Calle Martí', '123', 'Luz y Caballero', 'Centro', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('7', 'Avenida de las Américas', '45', '4ta y 6ta', 'Versalles', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('9', 'Carretera del Caney', 'Km 1.5', 'Vía La Isabelica', 'Alturas de Versailles', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('10', 'Calle 5', '67', 'B y C', 'Micro 9', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('11', 'Avenida Hatuey', '234', 'Patria y Justicia', 'El Caney', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('12', 'Calle Maceo', '89', 'Martí y Gómez', 'Centro Ciudad', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('13', 'Carretera Central', 'Km 12', 'Vía a Contramaestre', 'Pueblo Nuevo', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('14', 'Calle 12', '156', '3ra y 5ta', 'Reparto Ferreiro', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('15', 'Avenida de Céspedes', '278', 'Hartmann y Pío Rosado', 'Los Olmos', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('16', 'Calle Aguilera', '341', 'Enramadas y Corona', 'Centro Histórico', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('17', 'Calle 4', '92', 'E y F', 'Alturas de Quintero', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('18', 'Avenida Garzón', '563', 'Trinidad y Moncada', 'José Martí', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('19', 'Calle 10', '215', '1ra y 3ra', 'Vista Alegre', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('20', 'Carretera a Siboney', 'Km 8', 'Vía al Mar', 'Siboney', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('21', 'Calle 6', '178', 'A y B', 'Micro 8', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('22', 'Avenida de los Libertadores', '432', 'L y M', 'Reparto América', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('23', 'Calle Céspedes', '89', 'Maceo y Masó', 'Centro Urbano', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('24', 'Calle 9', '267', '4ta y 6ta', 'Pueblo Grúa', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('25', 'Avenida Manduley', '154', '5ta y 7ma', 'Reparto Los Pinos', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('26', 'Calle 3', '73', 'C y D', 'Las Coloradas', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('27', 'Calle Heredia', '126', 'Carnicería y San Félix', 'Tivolí', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('28', 'Avenida de las Acacias', '298', 'Rotonda y Final', 'Terrazas de San Pedrito', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('29', 'Calle 7', '184', '2da y 4ta', 'Alturas de San Juan', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('30', 'Carretera a Chivirico', 'Km 15', 'Vía Costera', 'Uvero', 'Guamá', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('31', 'Calle 11', '95', 'G y H', 'La Yarosa', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('32', 'Avenida Jesús Menéndez', '367', 'Puerto y Ferreiro', 'Ciudad Mar', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('33', 'Calle 2', '142', 'Principal y Secundaria', 'El Cobre', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('34', 'Calle 13', '218', '5ta y 7ma', 'San Miguel', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('35', 'Avenida de la Revolución', '476', 'Central y Norte', 'Cabecera Municipal', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('36', 'Calle 14', '189', '6ta y 8va', 'Vista Hermosa', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('37', 'Avenida de los Estudiantes', '321', 'Principal y Secundaria', 'Universitario', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('38', 'Calle 15', '276', '3ra y 5ta', 'Nuevo Horizonte', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('39', 'Carretera a Dos Caminos', 'Km 3', 'Vía Central', 'La Esperanza', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('40', 'Calle 16', '154', 'A y B', 'Los Pinos', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('41', 'Avenida Libertad', '287', 'Mártires y Héroes', 'Centro Norte', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('42', 'Calle 17', '198', 'C y D', 'Altos de Sevilla', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('43', 'Calle 18', '223', 'E y F', 'Villa Cuba', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('44', 'Avenida de la Paz', '345', 'Sur y Norte', 'La Paz', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('46', 'Calle 20', '189', '1ra y 3ra', 'Nuevo Amanecer', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('47', 'Avenida del Río', '432', 'Río y Monte', 'Riberas del Río', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('48', 'Calle 21', '154', '4ta y 6ta', 'Las Flores', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('49', 'Calle 22', '276', '7ma y 9na', 'Los Jardines', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('50', 'Avenida del Bosque', '321', 'Bosque y Campo', 'Villa Bosque', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('51', 'Calle 23', '198', '2da y 4ta', 'Alturas del Valle', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('52', 'Calle 24', '223', '5ta y 7ma', 'Valle Verde', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('53', 'Avenida del Sol', '345', 'Sol y Luna', 'Sol Naciente', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('54', 'Calle 25', '267', '8va y 10ma', 'Nuevo Sol', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('55', 'Calle 26', '189', 'A y C', 'Reparto Estrella', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('56', 'Avenida de la Luna', '432', 'Norte y Sur', 'Luna Llena', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('57', 'Calle 27', '154', 'B y D', 'Alturas Lunares', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('58', 'Calle 28', '276', 'E y G', 'Nuevo Lunar', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('59', 'Avenida de las Estrellas', '321', 'Este y Oeste', 'Estrellas del Sur', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('60', 'Calle 29', '198', 'F y H', 'Ciudad Estelar', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('62', 'Avenida del Mar', '345', 'Mar y Tierra', 'Vista al Mar', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('63', 'Calle 31', '267', '3ra y 4ta', 'Costas del Mar', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('65', 'Avenida de la Montaña', '432', 'Monte y Valle', 'Alturas Montañosas', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('66', 'Calle 33', '154', '7ma y 8va', 'Piedra Blanca', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('67', 'Calle 34', '276', '9na y 10ma', 'Monte Verde', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('68', 'Avenida del Valle', '321', 'Valle y Río', 'Valle Fértil', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('70', 'Calle 36', '223', 'C y D', 'Valle Hermoso', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('71', 'Avenida Central', '345', 'Central y Norte', 'Centro Sur', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('72', 'Calle 37', '267', 'E y F', 'Nuevo Centro', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('73', 'Calle 38', '189', 'G y H', 'Centro Este', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('74', 'Avenida Norte', '432', 'Norte y Este', 'Zona Norte', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('75', 'Calle 39', '154', '1ra y 2da', 'Norte Nuevo', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('76', 'Calle 40', '276', '3ra y 4ta', 'Alturas del Norte', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('77', 'Avenida Sur', '321', 'Sur y Oeste', 'Zona Sur', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('78', 'Calle 41', '198', '5ta y 6ta', 'Sur Moderno', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('80', 'Avenida Este', '345', 'Este y Norte', 'Zona Este', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('82', 'Calle 44', '189', 'A y C', 'Nuevo Este', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('83', 'Avenida Oeste', '432', 'Oeste y Sur', 'Zona Oeste', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('84', 'Calle 45', '154', 'B y D', 'Oeste Moderno', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('85', 'Calle 46', '276', 'E y F', 'Nuevo Oeste', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('86', 'Avenida Principal', '321', 'Principal y Secundaria', 'Centro Principal', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('87', 'Calle 47', '198', 'G y H', 'Principal Norte', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('88', 'Calle 48', '223', '1ra y 3ra', 'Principal Sur', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('89', 'Avenida Secundaria', '345', 'Secundaria y Terciaria', 'Zona Secundaria', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('90', 'Calle 49', '267', '2da y 4ta', 'Secundaria Norte', 'San Luis', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('91', 'Calle 50', '189', '5ta y 7ma', 'Secundaria Sur', 'Palma Soriano', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('92', 'Avenida Nueva', '432', 'Nueva y Vieja', 'Ciudad Nueva', 'Santiago de Cuba', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('93', 'Calle 51', '154', '6ta y 8va', 'Nueva Esperanza', 'Songo-La Maya', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('94', 'Calle 52', '276', '9na y 11na', 'Nuevo Progreso', 'Contramaestre', 'Santiago de Cuba');
INSERT INTO `direcciones` (`id`, `calle`, `numero`, `entrecalles`, `barrio`, `municipio`, `provincia`) VALUES ('95', 'Avenida Progreso', '321', 'Progreso y Desarrollo', 'Zona de Progreso', 'San Luis', 'Santiago de Cuba');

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `especialidades`
INSERT INTO `especialidades` (`id`, `nombre`, `activo`, `nivel`) VALUES ('1', 'Informática', '1', 'Técnico Medio');
INSERT INTO `especialidades` (`id`, `nombre`, `activo`, `nivel`) VALUES ('2', 'Contabilidad', '0', 'Técnico Medio');
INSERT INTO `especialidades` (`id`, `nombre`, `activo`, `nivel`) VALUES ('3', 'Electrónica', '0', 'Técnico Medio');
INSERT INTO `especialidades` (`id`, `nombre`, `activo`, `nivel`) VALUES ('4', 'Administración', '1', 'Técnico Medio');
INSERT INTO `especialidades` (`id`, `nombre`, `activo`, `nivel`) VALUES ('5', 'Agronomía', '0', 'Técnico Medio');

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
) ENGINE=InnoDB AUTO_INCREMENT=255 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `estudiante_representante`
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('71', '6', '11', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('72', '6', '12', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('73', '7', '13', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('74', '7', '14', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('77', '9', '17', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('78', '9', '18', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('79', '10', '19', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('80', '10', '20', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('81', '11', '21', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('82', '11', '22', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('83', '12', '23', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('84', '12', '24', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('85', '13', '25', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('86', '13', '26', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('87', '14', '27', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('88', '14', '28', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('89', '15', '29', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('90', '15', '30', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('91', '16', '31', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('92', '16', '32', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('93', '17', '33', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('94', '17', '34', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('95', '18', '35', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('96', '18', '36', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('97', '19', '37', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('98', '19', '38', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('99', '20', '39', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('100', '20', '40', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('101', '21', '41', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('102', '21', '42', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('103', '22', '43', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('104', '22', '44', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('105', '23', '45', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('106', '23', '46', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('107', '24', '47', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('108', '24', '48', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('109', '25', '49', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('110', '25', '50', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('111', '26', '51', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('112', '26', '52', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('113', '27', '53', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('114', '27', '54', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('115', '28', '55', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('116', '28', '56', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('117', '29', '57', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('118', '29', '58', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('119', '30', '59', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('120', '30', '60', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('121', '31', '61', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('122', '31', '62', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('123', '32', '63', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('124', '32', '64', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('125', '33', '65', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('126', '33', '66', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('127', '34', '67', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('128', '34', '68', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('129', '35', '69', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('130', '35', '70', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('131', '36', '71', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('132', '36', '72', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('133', '37', '73', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('134', '37', '74', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('135', '38', '75', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('136', '38', '76', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('137', '39', '77', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('138', '39', '78', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('139', '40', '79', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('140', '40', '80', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('141', '41', '81', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('142', '41', '82', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('143', '42', '83', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('144', '42', '84', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('145', '43', '85', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('146', '43', '86', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('147', '44', '87', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('148', '44', '88', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('151', '46', '91', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('152', '46', '92', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('153', '47', '93', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('154', '47', '94', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('155', '48', '95', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('156', '48', '96', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('157', '49', '97', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('158', '49', '98', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('159', '50', '99', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('160', '50', '100', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('161', '51', '101', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('162', '51', '102', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('163', '52', '103', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('164', '52', '104', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('165', '53', '105', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('166', '53', '106', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('167', '54', '107', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('168', '54', '108', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('169', '55', '109', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('170', '55', '110', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('171', '56', '111', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('172', '56', '112', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('173', '57', '113', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('174', '57', '114', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('175', '58', '115', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('176', '58', '116', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('177', '59', '117', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('178', '59', '118', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('179', '60', '119', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('180', '60', '120', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('183', '62', '123', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('184', '62', '124', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('185', '63', '125', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('186', '63', '126', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('189', '65', '129', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('190', '65', '130', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('191', '66', '131', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('192', '66', '132', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('193', '67', '133', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('194', '67', '134', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('195', '68', '135', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('196', '68', '136', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('199', '70', '139', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('200', '70', '140', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('201', '71', '141', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('202', '71', '142', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('203', '72', '143', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('204', '72', '144', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('205', '73', '145', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('206', '73', '146', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('207', '74', '147', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('208', '74', '148', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('209', '75', '149', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('210', '75', '150', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('211', '76', '151', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('212', '76', '152', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('213', '77', '153', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('214', '77', '154', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('215', '78', '155', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('216', '78', '156', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('219', '80', '159', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('220', '80', '160', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('223', '82', '163', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('224', '82', '164', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('225', '83', '165', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('226', '83', '166', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('227', '84', '167', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('228', '84', '168', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('229', '85', '169', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('230', '85', '170', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('231', '86', '171', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('232', '86', '172', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('233', '87', '173', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('234', '87', '174', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('235', '88', '175', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('236', '88', '176', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('237', '89', '177', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('238', '89', '178', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('239', '90', '179', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('240', '90', '180', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('241', '91', '181', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('242', '91', '182', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('243', '92', '183', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('244', '92', '184', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('245', '93', '185', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('246', '93', '186', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('247', '94', '187', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('248', '94', '188', '0');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('249', '95', '189', '1');
INSERT INTO `estudiante_representante` (`id`, `estudiante_id`, `representante_id`, `es_principal`) VALUES ('250', '95', '190', '0');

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
) ENGINE=InnoDB AUTO_INCREMENT=98 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `estudiantes`
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('6', 'Alejandro', 'Martínez González', '05121612345', '2005-12-16', 'MASCULINO', '52849124', '6', '1', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('7', 'Camila', 'Rodríguez Fernández', '05121512346', '2005-12-15', 'FEMENINO', '52637846', '7', '1', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('9', 'Valentina', 'López Mendoza', '05121312348', '2005-12-13', 'FEMENINO', '52789457', '9', '1', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('10', 'Sebastián', 'García Ruiz', '05121212349', '2005-12-12', 'MASCULINO', '52345679', '10', '1', '0', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('11', 'Isabella', 'Pérez Ramírez', '05121112350', '2005-12-11', 'FEMENINO', '52987655', '11', '1', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('12', 'Mateo', 'Díaz Herrera', '04121612351', '2004-12-16', 'MASCULINO', '52123457', '12', '1', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('13', 'Sofía', 'Núñez Vega', '04121512352', '2004-12-15', 'FEMENINO', '52876544', '13', '1', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('14', 'Samuel', 'Castro Rojas', '04121412353', '2004-12-14', 'MASCULINO', '52234568', '14', '1', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('15', 'Emma', 'Mendoza Ponce', '04121312354', '2004-12-13', 'FEMENINO', '52765433', '15', '1', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('16', 'Daniel', 'Silva Ortega', '04121212355', '2004-12-12', 'MASCULINO', '52432199', '16', '1', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('17', 'Mía', 'Rojas Medina', '04121112356', '2004-12-11', 'FEMENINO', '52654322', '17', '1', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('18', 'Lucas', 'Vargas Salazar', '03121612357', '2003-12-16', 'MASCULINO', '52321988', '18', '1', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('19', 'Lucía', 'Cruz Mora', '03121512358', '2003-12-15', 'FEMENINO', '52843211', '19', '1', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('20', 'Benjamín', 'Peña Reyes', '03121412359', '2003-12-14', 'MASCULINO', '52198766', '20', '1', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('21', 'Martina', 'Delgado Campos', '03121312360', '2003-12-13', 'FEMENINO', '52732110', '21', '1', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('22', 'Nicolás', 'Morales Soto', '03121212361', '2003-12-12', 'MASCULINO', '52409877', '22', '1', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('23', 'Valeria', 'Aguilar Fuentes', '03121112362', '2003-12-11', 'FEMENINO', '52678902', '23', '1', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('24', 'Adrián', 'Ríos Mendoza', '05121612363', '2005-12-16', 'MASCULINO', '52210988', '24', '2', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('25', 'Renata', 'Paredes León', '05121512364', '2005-12-15', 'FEMENINO', '52890124', '25', '2', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('26', 'Joaquín', 'Cordero Rivas', '05121412365', '2005-12-14', 'MASCULINO', '52345610', '26', '2', '0', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('27', 'Antonella', 'Montes Díaz', '05121312366', '2005-12-13', 'FEMENINO', '52765410', '27', '2', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('28', 'Emilio', 'Solís Romero', '05121212367', '2005-12-12', 'MASCULINO', '52123410', '28', '2', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('29', 'Florencia', 'Reyes Pozo', '05121112368', '2005-12-11', 'FEMENINO', '52678935', '29', '2', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('30', 'David', 'Figueroa Mejía', '04121612369', '2004-12-16', 'MASCULINO', '52456713', '30', '2', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('31', 'Catalina', 'Valencia Serrano', '04121512370', '2004-12-15', 'FEMENINO', '52849168', '31', '2', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('32', 'Javier', 'Andrade Luna', '04121412371', '2004-12-14', 'MASCULINO', '52321946', '32', '2', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('33', 'Julieta', 'Salas Cárdenas', '04121312372', '2004-12-13', 'FEMENINO', '52732179', '33', '2', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('34', 'Ángel', 'Quintana Ríos', '04121212373', '2004-12-12', 'MASCULINO', '52409824', '34', '2', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('35', 'Luna', 'Orozco Vargas', '04121112374', '2004-12-11', 'FEMENINO', '52654391', '35', '2', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('36', 'Bruno', 'Guzmán Pacheco', '03121612375', '2003-12-16', 'MASCULINO', '52198713', '36', '2', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('37', 'Zoe', 'Santana Méndez', '03121512376', '2003-12-15', 'FEMENINO', '52789468', '37', '2', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('38', 'Fernando', 'Rangel Silva', '03121412377', '2003-12-14', 'MASCULINO', '52234591', '38', '2', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('39', 'Abril', 'Camacho Rojas', '03121312378', '2003-12-13', 'FEMENINO', '52876591', '39', '2', '0', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('40', 'Ricardo', 'Ibarra Montes', '03121212379', '2003-12-12', 'MASCULINO', '52345635', '40', '2', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('41', 'Clara', 'Peralta Cruz', '03121112380', '2003-12-11', 'FEMENINO', '52637891', '41', '2', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('42', 'Gonzalo', 'Zúñiga Peña', '05121612381', '2005-12-16', 'MASCULINO', '52432146', '42', '3', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('43', 'Elena', 'Castillo Ríos', '05121512382', '2005-12-15', 'FEMENINO', '52843268', '43', '3', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('44', 'Hugo', 'Lara Medina', '05121412383', '2005-12-14', 'MASCULINO', '52210946', '44', '3', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('46', 'Iker', 'Ponce Delgado', '05121212385', '2005-12-12', 'MASCULINO', '52321979', '46', '3', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('47', 'Olivia', 'Rivas Mendoza', '05121112386', '2005-12-11', 'FEMENINO', '52732124', '47', '3', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('48', 'Marcos', 'Soto Aguilar', '04121612387', '2004-12-16', 'MASCULINO', '52409868', '48', '3', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('49', 'Paula', 'Jiménez Castro', '04121512388', '2004-12-15', 'FEMENINO', '52678979', '49', '3', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('50', 'Raúl', 'Vega Núñez', '04121412389', '2004-12-14', 'MASCULINO', '52123479', '50', '3', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('51', 'Carla', 'Herrera Fernández', '04121312390', '2004-12-13', 'FEMENINO', '52765479', '51', '3', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('52', 'Santiago', 'Mendoza Rojas', '04121212391', '2004-12-12', 'MASCULINO', '52234513', '52', '3', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('53', 'Daniela', 'Castro Silva', '04121112392', '2004-12-11', 'FEMENINO', '52876513', '53', '3', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('54', 'Pablo', 'Ramírez Cruz', '03121612393', '2003-12-16', 'MASCULINO', '52345679', '54', '3', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('55', 'Laura', 'Díaz Herrera', '03121512394', '2003-12-15', 'FEMENINO', '52637813', '55', '3', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('56', 'Alberto', 'Ortega Peña', '03121412395', '2003-12-14', 'MASCULINO', '52432191', '56', '3', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('57', 'Natalia', 'Reyes Rangel', '03121312396', '2003-12-13', 'FEMENINO', '52843235', '57', '3', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('58', 'Roberto', 'Medina Castillo', '03121212397', '2003-12-12', 'MASCULINO', '52210979', '58', '3', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('59', 'Andrea', 'Vargas Ibarra', '03121112398', '2003-12-11', 'FEMENINO', '52890191', '59', '3', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('60', 'Mario', 'Serrano Orozco', '05121612399', '2005-12-16', 'MASCULINO', '52321957', '60', '4', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('62', 'Jorge', 'Rojas Guzmán', '05121412401', '2005-12-14', 'MASCULINO', '52409835', '62', '4', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('63', 'Rosa', 'Pacheco Santana', '05121312402', '2005-12-13', 'FEMENINO', '52654368', '63', '4', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('65', 'Silvia', 'Zúñiga Castillo', '05121112404', '2005-12-11', 'FEMENINO', '52789435', '65', '4', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('66', 'Andrés', 'López Martínez', '04121612405', '2004-12-16', 'MASCULINO', '52234514', '66', '4', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('67', 'Carmen', 'González Rodríguez', '04121512406', '2004-12-15', 'FEMENINO', '52876514', '67', '4', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('68', 'Guillermo', 'Fernández Hernández', '04121412407', '2004-12-14', 'MASCULINO', '52345680', '68', '4', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('70', 'Rafael', 'Mendoza García', '04121212409', '2004-12-12', 'MASCULINO', '52432192', '70', '4', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('71', 'Patricia', 'Ruiz Pérez', '04121112410', '2004-12-11', 'FEMENINO', '52843236', '71', '4', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('72', 'Enrique', 'Ramírez Díaz', '03121612411', '2003-12-16', 'MASCULINO', '52210980', '72', '4', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('73', 'Beatriz', 'Herrera Núñez', '03121512412', '2003-12-15', 'FEMENINO', '52890192', '73', '4', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('74', 'Julián', 'Vega Castro', '03121412413', '2003-12-14', 'MASCULINO', '52321980', '74', '4', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('75', 'Lourdes', 'Rojas Mendoza', '03121312414', '2003-12-13', 'FEMENINO', '52732180', '75', '4', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('76', 'Alfonso', 'Ponce Silva', '03121212415', '2003-12-12', 'MASCULINO', '52409869', '76', '4', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('77', 'Margarita', 'Salazar Ortega', '03121112416', '2003-12-11', 'FEMENINO', '52678980', '77', '4', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('78', 'Tomás', 'Mora Reyes', '05121612417', '2005-12-16', 'MASCULINO', '52123480', '78', '5', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('80', 'Óscar', 'Soto Morales', '05121412419', '2005-12-14', 'MASCULINO', '52234515', '80', '5', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('82', 'Federico', 'Ríos Paredes', '05121212421', '2005-12-12', 'MASCULINO', '52345681', '82', '5', '1', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('83', 'Leticia', 'León Cordero', '05121112422', '2005-12-11', 'FEMENINO', '52637815', '83', '5', '1', 'INACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('84', 'Héctor', 'Rivas Montes', '04121612423', '2004-12-16', 'MASCULINO', '52432193', '84', '5', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('85', 'Ana', 'Díaz Solís', '04121512424', '2004-12-15', 'FEMENINO', '52843237', '85', '5', '0', 'GRADUADO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('86', 'Víctor', 'Romero Reyes', '04121412425', '2004-12-14', 'MASCULINO', '52210981', '86', '5', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('87', 'Marina', 'Pozo Figueroa', '04121312426', '2004-12-13', 'FEMENINO', '52890193', '87', '5', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('88', 'Simón', 'Mejía Valencia', '04121212427', '2004-12-12', 'MASCULINO', '52321981', '88', '5', '2', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('89', 'Rocío', 'Serrano Andrade', '04121112428', '2004-12-11', 'FEMENINO', '52732181', '89', '5', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('90', 'Gregorio', 'Luna Salas', '03121612429', '2003-12-16', 'MASCULINO', '52409870', '90', '5', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('91', 'Inés', 'Cárdenas Quintana', '03121512430', '2003-12-15', 'FEMENINO', '52678981', '91', '5', '0', 'GRADUADO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('92', 'Feliciano', 'Ríos Orozco', '03121412431', '2003-12-14', 'MASCULINO', '52123481', '92', '5', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('93', 'Dorotea', 'Vargas Guzmán', '03121312432', '2003-12-13', 'FEMENINO', '52765481', '93', '5', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('94', 'Leandro', 'Pacheco Santana', '03121212433', '2003-12-12', 'MASCULINO', '52234516', '94', '5', '3', 'ACTIVO', NULL);
INSERT INTO `estudiantes` (`id`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_id`, `especialidad_id`, `grado`, `estado`, `foto`) VALUES ('95', 'Celeste', 'Méndez Rangel', '03121112434', '2003-12-11', 'FEMENINO', '52876516', '95', '5', '3', 'ACTIVO', NULL);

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `estudiantes_bajas`
INSERT INTO `estudiantes_bajas` (`id`, `estudiante_id_original`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_completa`, `especialidad_id`, `especialidad_nombre`, `grado`, `estado`, `foto`, `fecha_baja`, `motivo_baja`, `usuario_baja`) VALUES ('1', '8', 'Julia', 'Hernández Castro', '05121412347', '2005-12-14', 'FEMENINO', '52456790', 'Calle: Calle 8 #302 Entre: 7ma y 9na, Barrio: Reparto Sueño, Pinar del Río, Pinar del Río', '1', 'Informática', '1', 'ACTIVO', NULL, '2025-10-30 01:25:32', 'ELIMINACIÓN POR SECRETARÍA', 'Adriana');
INSERT INTO `estudiantes_bajas` (`id`, `estudiante_id_original`, `nombre`, `apellidos`, `carnet_identidad`, `fecha_nacimiento`, `sexo`, `telefono`, `direccion_completa`, `especialidad_id`, `especialidad_nombre`, `grado`, `estado`, `foto`, `fecha_baja`, `motivo_baja`, `usuario_baja`) VALUES ('2', '45', 'Diana', 'Ortega Salazar', '05121312384', '2005-12-13', 'FEMENINO', '52890168', 'Calle: Calle 19 #267 Entre: G y H, Barrio: Reparto Modelo, San Luis, Santiago de Cuba', '3', 'Electrónica', '1', 'ACTIVO', NULL, '2025-10-30 01:26:25', 'ELIMINACIÓN POR SECRETARÍA', 'Adriana');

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
) ENGINE=InnoDB AUTO_INCREMENT=383 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `log_operaciones`
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('1', '2025-10-21 20:43:10', 'leo', 'administrador', 'Crear usuario', 'Se creó el usuario Adriana Perez con rol secretaria y nombre de usuario \'adriana\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('2', '2025-10-21 20:59:15', 'leo', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'Informatica\' con nivel \'Técnico Medio\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('3', '2025-10-21 22:23:22', 'Adriana', 'secretaria', 'Matricular estudiante', 'Matriculación: Leonardo Díaz; CI: 99041602385; Especialidad ID: 1; Grado: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('4', '2025-10-21 23:15:53', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'info1\' en la especialidad \'Informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('5', '2025-10-21 23:16:03', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'info 2\' en la especialidad \'Informatica\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('6', '2025-10-21 23:16:09', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'info3\' en la especialidad \'Informatica\' (grado 3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('7', '2025-10-21 23:16:31', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Díaz en grado 1: info1 (59).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('8', '2025-10-21 23:16:40', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=1; nombre=\'Leonardo Díaz\'; CI=99041602385; especialidad=\'Informatica\'; estado anterior=\'ACTIVO\'; nuevo estado=\'NO ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('9', '2025-10-21 23:16:55', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=1; nombre=\'Leonardo Díaz\'; CI=99041602385; especialidad=\'Informatica\'; estado anterior=\'\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('10', '2025-10-21 23:17:01', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Díaz en grado 1: info1 (60).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('11', '2025-10-21 23:17:01', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Leonardo Díaz de grado 1 a 2.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('12', '2025-10-21 23:17:26', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Díaz en grado 2: info 2 (85).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('13', '2025-10-21 23:17:26', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Leonardo Díaz de grado 2 a 3.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('14', '2025-10-21 23:17:34', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Díaz en grado 3: info3 (100).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('15', '2025-10-21 23:17:34', 'Adriana', 'secretaria', 'Graduar estudiante', 'Se graduó a Leonardo Díaz tras completar el grado 3.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('16', '2025-10-21 23:24:08', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Leonardo Díaz; CI: 99041602385; Especialidad: Informatica. Asignaturas aprobadas 3er año: info3 (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('17', '2025-10-21 23:26:07', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Leonardo Díaz; CI: 99041602385; Especialidad: Informatica. Asignaturas aprobadas 3er año: info3 (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('18', '2025-10-21 23:26:08', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Leonardo Díaz; CI: 99041602385; Especialidad: Informatica');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('19', '2025-10-21 23:27:04', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Leonardo Díaz; CI: 99041602385; Especialidad: Informatica');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('20', '2025-10-21 23:28:43', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Leonardo Díaz; CI: 99041602385; Especialidad: Informatica');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('21', '2025-10-21 23:29:12', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Leonardo Díaz; CI: 99041602385; Especialidad: Informatica');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('22', '2025-10-21 23:29:47', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Leonardo Díaz; CI: 99041602385; Especialidad: Informatica');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('23', '2025-10-21 23:30:11', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Leonardo Díaz; CI: 99041602385; Especialidad: Informatica');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('24', '2025-10-21 23:37:10', 'Adriana', 'secretaria', 'Matricular estudiante', 'Matriculación: Adriana Perez; CI: 99041602386; Especialidad: Informatica; Grado: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('25', '2025-10-21 23:38:00', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'info 2\' de la especialidad \'Informatica\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('26', '2025-10-21 23:38:07', 'leo', 'administrador', 'Eliminar especialidad', 'Se eliminó la especialidad \'Informatica\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('27', '2025-10-21 23:48:33', 'leo', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'informatica\' con nivel \'Técnico Medio\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('28', '2025-10-21 23:48:47', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'informatica\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('29', '2025-10-21 23:48:52', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'informatica\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('30', '2025-10-21 23:48:55', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'informatica\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('31', '2025-10-21 23:48:57', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'informatica\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('32', '2025-10-21 23:59:41', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'informatica\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('33', '2025-10-22 00:02:36', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'informatica\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('34', '2025-10-22 00:07:29', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'prueba1\' en la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('35', '2025-10-22 00:07:35', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'prueba2\' en la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('36', '2025-10-22 00:07:42', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'prueba3\' en la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('37', '2025-10-22 00:07:49', 'leo', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'contabilidad\' con nivel \'Técnico Medio\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('38', '2025-10-22 00:10:23', 'Adriana', 'secretaria', 'Matricular estudiante', 'Matriculación: Leonardo Perez; CI: 99041602385; Especialidad: informatica; Grado: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('39', '2025-10-22 00:11:36', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'prueba2\' en la especialidad \'informatica\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('40', '2025-10-22 00:11:45', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'prueba3\' en la especialidad \'informatica\' (grado 3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('41', '2025-10-22 00:11:50', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'prueba2\' de la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('42', '2025-10-22 00:11:53', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'prueba3\' de la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('43', '2025-10-22 00:12:13', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Perez en grado 1: prueba1 (80).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('44', '2025-10-22 00:12:13', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Leonardo Perez de grado 1 a 2.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('45', '2025-10-22 00:12:25', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'informatica\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('46', '2025-10-22 00:29:28', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'informatica\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('47', '2025-10-22 00:29:54', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Perez en grado 2: prueba2 (49).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('48', '2025-10-22 00:30:54', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Perez en grado 2: prueba2 (60).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('49', '2025-10-22 00:30:54', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Leonardo Perez de grado 2 a 3.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('50', '2025-10-22 00:31:04', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Perez en grado 3: prueba3 (20).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('51', '2025-10-22 00:32:48', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'contabilidad\' (id=3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('52', '2025-10-22 00:33:21', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=3; nombre=\'Leonardo Perez\'; CI=99041602385; especialidad=\'informatica\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('53', '2025-10-22 00:33:28', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=3; nombre=\'Leonardo Perez\'; CI=99041602385; especialidad=\'informatica\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('54', '2025-10-22 00:36:11', 'Adriana', 'secretaria', 'Eliminar estudiante', 'Eliminación de estudiante id=3; nombre=\'Leonardo Perez\'; CI=99041602385; especialidad=\'informatica\'; eliminadas notas asociadas');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('55', '2025-10-22 00:36:47', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'prueba1\' de la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('56', '2025-10-22 00:36:52', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'prueba2\' de la especialidad \'informatica\' (grado 2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('57', '2025-10-22 00:37:08', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'prueba3\' de la especialidad \'informatica\' (grado 3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('58', '2025-10-22 00:42:24', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=1; estado_nuevo=0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('59', '2025-10-22 00:42:44', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=0; estado_nuevo=1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('60', '2025-10-22 00:47:05', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=1; estado_nuevo=0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('61', '2025-10-22 00:48:19', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=0; estado_nuevo=1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('62', '2025-10-22 00:59:46', 'Adriana', 'secretaria', 'Matricular estudiante', 'Matriculación: Leonardo Perez; CI: 99041602385; Especialidad: informatica; Grado: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('63', '2025-10-22 01:08:31', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado estudiante id=4; nombre=\'Leonardo Perez\'; CI=99041602385; representantes eliminados: 7,8; direccion_eliminada_id=4; foto_borrada=fotos/99041602385.jpg');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('64', '2025-10-22 15:31:05', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=1; estado_nuevo=0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('65', '2025-10-22 15:31:24', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=0; estado_nuevo=1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('66', '2025-10-22 16:08:30', 'Adriana', 'secretaria', 'Matricular estudiante', 'Matriculación: Leonardo Perez; CI: 99041602386; Especialidad: informatica; Grado: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('67', '2025-10-22 19:48:12', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=1; estado_nuevo=0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('68', '2025-10-22 19:48:34', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=0; estado_nuevo=1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('69', '2025-10-22 19:49:27', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'contabilidad\' (id=3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('70', '2025-10-24 11:45:39', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'prueba\' en la especialidad \'informatica\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('71', '2025-10-24 12:26:47', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Agronomía\' grado 2, asignatura \'Agronomía II\'. Estudiantes con nota: 1. Promovidos: 1, Reprobados: 0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('72', '2025-10-24 12:48:25', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Agronomía\' grado 3. Notas registradas/actualizadas: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('73', '2025-10-24 12:48:44', 'Adriana', 'secretaria', 'Procesar promociones', 'Procesamiento de promociones para especialidad \'Agronomía\' grado 3. Promovidos/Graduados: 0, Reprobados: 0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('74', '2025-10-24 12:49:11', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Agronomía\' grado 3. Notas registradas/actualizadas: 4');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('75', '2025-10-24 12:49:24', 'Adriana', 'secretaria', 'Procesar promociones', 'Procesamiento de promociones para especialidad \'Agronomía\' grado 3. Promovidos/Graduados: 1, Reprobados: 0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('76', '2025-10-24 12:50:18', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Sebastián García Ruiz en grado 1: Matemática Aplicada (65).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('77', '2025-10-24 12:50:26', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Sebastián García Ruiz en grado 1: Matemática Aplicada (65), Programación I (70), Redes I (75), Sistemas Operativos (85).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('78', '2025-10-24 12:50:26', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Sebastián García Ruiz de grado 1 a 2.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('79', '2025-10-24 12:50:42', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Sebastián García Ruiz en grado 2: Base de Datos (70), Desarrollo Web (75), Programación II (80), Redes II (85).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('80', '2025-10-24 12:50:42', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Sebastián García Ruiz de grado 2 a 3.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('81', '2025-10-24 12:50:53', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Sebastián García Ruiz en grado 3: Inteligencia Artificial (90), Programación Avanzada (91), Proyecto de Software (92), Seguridad Informática (93).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('82', '2025-10-24 12:50:53', 'Adriana', 'secretaria', 'Graduar estudiante', 'Se graduó a Sebastián García Ruiz tras completar el grado 3.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('83', '2025-10-24 12:51:17', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (60.00), Agronomía III (85.00), Gestión de Fincas (90.00), Proyecto Agrícola (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('84', '2025-10-24 12:51:20', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Sebastián García Ruiz; CI: 05121212349; Especialidad: Informática. Asignaturas aprobadas 3er año: Inteligencia Artificial (90.00), Programación Avanzada (91.00), Proyecto de Software (92.00), Seguridad Informática (93.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('85', '2025-10-24 12:53:06', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'logica tecnica de la programacion\' en la especialidad \'Informática\' (grado 3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('86', '2025-10-24 15:55:26', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=1; estado_nuevo=0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('87', '2025-10-24 15:55:46', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=0; estado_nuevo=1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('88', '2025-10-24 15:58:24', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'Administración\' (id=4).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('89', '2025-10-24 15:58:26', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'Administración\' (id=4).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('90', '2025-10-24 16:03:40', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Agronomía\' grado 2. Notas registradas/actualizadas: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('91', '2025-10-24 16:04:01', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Agronomía\' grado 2. Notas registradas/actualizadas: 4');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('92', '2025-10-24 16:04:17', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Agronomía\' grado 2. Notas registradas/actualizadas: 4');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('93', '2025-10-24 16:04:53', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Agronomía\' grado 2. Notas registradas/actualizadas: 8');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('94', '2025-10-24 16:05:14', 'Adriana', 'secretaria', 'Procesar promociones', 'Procesamiento de promociones para especialidad \'Agronomía\' grado 2. Promovidos/Graduados: 1, Reprobados: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('95', '2025-10-24 16:05:53', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Agronomía\' grado 3. Notas registradas/actualizadas: 4');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('96', '2025-10-24 16:06:02', 'Adriana', 'secretaria', 'Procesar promociones', 'Procesamiento de promociones para especialidad \'Agronomía\' grado 3. Promovidos/Graduados: 1, Reprobados: 0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('97', '2025-10-24 16:06:12', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Ana Díaz Solís; CI: 04121512424; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (78.00), Agronomía III (78.00), Gestión de Fincas (78.00), Proyecto Agrícola (78.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('98', '2025-10-24 16:06:44', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'Informática\' (id=1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('99', '2025-10-24 16:16:11', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'Informática\' (id=1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('100', '2025-10-24 16:17:47', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'Contabilidad\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('101', '2025-10-24 16:17:48', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'Agronomía\' (id=5).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('102', '2025-10-24 16:18:59', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=79; nombre=\'Claudia Campos Delgado\'; CI=05121512418; especialidad=\'Agronomía\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('103', '2025-10-24 16:19:08', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado estudiante id=79; nombre=\'Claudia Campos Delgado\'; CI=05121512418; representantes eliminados: 157,158; direccion_eliminada_id=79; foto_borrada=N/A');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('104', '2025-10-24 16:21:11', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Administración\' grado 2. Notas registradas/actualizadas: 8');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('105', '2025-10-24 20:49:59', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (60.00), Agronomía III (85.00), Gestión de Fincas (90.00), Proyecto Agrícola (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('106', '2025-10-26 10:51:47', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (60.00), Agronomía III (85.00), Gestión de Fincas (90.00), Proyecto Agrícola (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('107', '2025-10-26 10:52:09', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado estudiante id=81; nombre=\'Eugenia Fuentes Aguilar\'; CI=05121312420; representantes eliminados: 161,162; direccion_eliminada_id=81; foto_borrada=N/A');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('108', '2025-10-26 10:52:22', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=83; nombre=\'Leticia León Cordero\'; CI=05121112422; especialidad=\'Agronomía\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('109', '2025-10-26 11:02:32', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=83; nombre=\'Leticia León Cordero\'; CI=05121112422; especialidad=\'Agronomía\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('110', '2025-10-26 11:02:40', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=83; nombre=\'Leticia León Cordero\'; CI=05121112422; especialidad=\'Agronomía\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('111', '2025-10-26 20:46:33', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'prueba1\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('112', '2025-10-26 20:46:50', 'leo', 'administrador', 'Modificar asignatura', 'Se modificó la asignatura \'prueba1\' por \'prueba2\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('113', '2025-10-26 20:46:59', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'prueba2\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('114', '2025-10-26 21:03:51', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado estudiante id=64; nombre=\'Felipe Camacho Lara\'; CI=05121212403; representantes eliminados: 127,128; direccion_eliminada_id=64; foto_borrada=N/A');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('115', '2025-10-26 21:04:03', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado estudiante id=61; nombre=\'Eva Fuentes Quintana\'; CI=05121512400; representantes eliminados: 121,122; direccion_eliminada_id=61; foto_borrada=N/A');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('116', '2025-10-26 21:04:16', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=63; nombre=\'Rosa Pacheco Santana\'; CI=05121312402; especialidad=\'Administración\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('117', '2025-10-26 21:04:20', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=63; nombre=\'Rosa Pacheco Santana\'; CI=05121312402; especialidad=\'Administración\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('118', '2025-10-26 21:05:52', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 1: Administración I (50).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('119', '2025-10-26 21:16:21', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'asd\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('120', '2025-10-26 21:16:34', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'qwertyuoipop\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('121', '2025-10-26 21:16:38', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'asdgffhjhjkljlñj\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('122', '2025-10-26 21:16:41', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'zxczxcvxvbvbmnbmb\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('123', '2025-10-26 21:16:44', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'sdfsfgdghfhjghkhjkl\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('124', '2025-10-26 21:16:47', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'dfgdfghdfhfgjgh\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('125', '2025-10-26 21:16:50', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'xcvxzcvdxvdesfgdfhgmhhmj\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('126', '2025-10-26 21:18:02', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'ouioygukjghnxbzv\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('127', '2025-10-26 21:18:06', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'gtyjudrtgbhdbvwava\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('128', '2025-10-26 21:18:08', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'zxcvrgehgdvfb\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('129', '2025-10-26 21:18:11', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'dfgdcvzefaf\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('130', '2025-10-26 21:18:17', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'oiygvcbghmghdfsv\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('131', '2025-10-26 21:18:21', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'gmvgfvsdcsdfcdfdf\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('132', '2025-10-26 21:18:26', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'cssrwwefdfbfbnghjtyhn\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('133', '2025-10-26 21:18:29', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'asdwfdesfvbbhj,,\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('134', '2025-10-26 21:18:36', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'nghngdfbvxczvDSvas\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('135', '2025-10-26 21:19:32', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'asd\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('136', '2025-10-26 21:19:35', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'asdgffhjhjkljlñj\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('137', '2025-10-26 21:19:37', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'asdwfdesfvbbhj,,\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('138', '2025-10-26 21:19:40', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'cssrwwefdfbfbnghjtyhn\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('139', '2025-10-26 21:19:42', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'dfgdcvzefaf\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('140', '2025-10-26 21:19:45', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'dfgdfghdfhfgjgh\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('141', '2025-10-26 21:19:48', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'gmvgfvsdcsdfcdfdf\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('142', '2025-10-26 21:19:51', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'gtyjudrtgbhdbvwava\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('143', '2025-10-26 21:19:55', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'nghngdfbvxczvDSvas\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('144', '2025-10-26 21:19:59', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'zxczxcvxvbvbmnbmb\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('145', '2025-10-26 21:31:37', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'qwertyuoipop\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('146', '2025-10-26 21:39:38', 'leo', 'administrador', 'Inactivar asignatura', 'Se inactivó la asignatura \'zxcvrgehgdvfb\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('147', '2025-10-26 21:39:45', 'leo', 'administrador', 'Activar asignatura', 'Se activó la asignatura \'zxcvrgehgdvfb\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('148', '2025-10-26 21:40:04', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'zxcvrgehgdvfb\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('149', '2025-10-26 21:42:06', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'Agronomía\' (id=5).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('150', '2025-10-26 21:42:07', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'Contabilidad\' (id=2).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('151', '2025-10-26 21:42:37', 'leo', 'administrador', 'Inactivar asignatura', 'Se inactivó la asignatura \'Meteorología\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('152', '2025-10-26 21:42:53', 'leo', 'administrador', 'Activar asignatura', 'Se activó la asignatura \'Meteorología\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('153', '2025-10-26 21:48:04', 'leo', 'administrador', 'Inactivar asignaturas masivamente', 'Se ejecutó acción masiva \'inactivar\' sobre 2 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('154', '2025-10-26 21:48:33', 'leo', 'administrador', 'Activar asignatura', 'Se activó la asignatura \'oiygvcbghmghdfsv\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('155', '2025-10-26 21:48:38', 'leo', 'administrador', 'Activar asignatura', 'Se activó la asignatura \'ouioygukjghnxbzv\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('156', '2025-10-26 21:48:52', 'leo', 'administrador', 'Inactivar asignaturas masivamente', 'Se ejecutó acción masiva \'inactivar\' sobre 4 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('157', '2025-10-26 21:49:00', 'leo', 'administrador', 'Activar asignaturas masivamente', 'Se ejecutó acción masiva \'activar\' sobre 4 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('158', '2025-10-26 21:49:08', 'leo', 'administrador', 'Eliminar asignaturas masivamente', 'Se ejecutó acción masiva \'eliminar\' sobre 4 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('159', '2025-10-26 21:55:01', 'leo', 'administrador', 'Deshabilitar especialidades masivamente', 'Se ejecutó acción masiva \'deshabilitar\' sobre 2 especialidades.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('160', '2025-10-26 21:55:11', 'leo', 'administrador', 'Habilitar especialidades masivamente', 'Se ejecutó acción masiva \'habilitar\' sobre 2 especialidades.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('161', '2025-10-26 21:55:16', 'leo', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'vbnv\' con nivel \'Obrero Calificado\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('162', '2025-10-26 21:55:20', 'leo', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'erteg\' con nivel \'Técnico Medio\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('163', '2025-10-26 21:55:29', 'leo', 'administrador', 'Eliminar especialidades masivamente', 'Se ejecutó acción masiva \'eliminar\' sobre 2 especialidades.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('164', '2025-10-26 22:04:01', 'leo', 'administrador', 'Deshabilitar especialidades masivamente', 'Se ejecutó acción masiva \'deshabilitar\' sobre 4 especialidades.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('165', '2025-10-26 22:04:31', 'leo', 'administrador', 'Habilitar especialidades masivamente', 'Se ejecutó acción masiva \'habilitar\' sobre 4 especialidades.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('166', '2025-10-26 22:04:48', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'Agronomía\' (id=5).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('167', '2025-10-26 22:04:51', 'leo', 'administrador', 'Deshabilitar especialidad', 'Deshabilitada la especialidad \'Electrónica\' (id=3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('168', '2025-10-26 22:05:38', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Administración\' grado 1. Notas registradas/actualizadas: 2');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('169', '2025-10-26 22:10:47', 'Adriana', 'secretaria', 'Procesar promociones', 'Procesamiento de promociones para especialidad \'Administración\' grado 1. Promovidos/Graduados: 0, Reprobados: 0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('170', '2025-10-26 22:15:11', 'Adriana', 'secretaria', 'Procesar promociones', 'Procesamiento de promociones para especialidad \'Administración\' grado 1. Promovidos/Graduados: 0, Reprobados: 0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('171', '2025-10-26 22:22:13', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Administración\' grado 1. Notas registradas/actualizadas: 2');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('172', '2025-10-26 22:23:09', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Administración\' grado 1. Notas registradas/actualizadas: 3');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('173', '2025-10-26 22:31:47', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 1: Administración I (99), Comunicación Empresarial (90).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('174', '2025-10-26 22:33:44', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 1: Administración I (99), Comunicación Empresarial (90), Contabilidad Básica (45).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('175', '2025-10-26 22:33:55', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 1: Administración I (54), Comunicación Empresarial (90), Contabilidad Básica (45).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('176', '2025-10-26 22:42:51', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 1: Administración I (85), Comunicación Empresarial (90), Contabilidad Básica (45).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('177', '2025-10-26 22:43:11', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 1: Administración I (85), Comunicación Empresarial (90), Contabilidad Básica (60).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('178', '2025-10-26 22:43:20', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 1: Administración I (85), Comunicación Empresarial (90), Contabilidad Básica (60), Derecho Laboral (90).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('179', '2025-10-26 22:43:20', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Rosa Pacheco Santana de grado 1 a 2.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('180', '2025-10-26 22:44:18', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 2: Administración II (50).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('181', '2025-10-26 22:44:26', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 2: Administración II (50), Finanzas (60).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('182', '2025-10-26 22:56:43', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 2: Administración II (50), Finanzas (60), Mercadotecnia (67).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('183', '2025-10-26 22:56:52', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Rosa Pacheco Santana en grado 2: Administración II (50), Finanzas (45), Mercadotecnia (67).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('184', '2025-10-26 22:58:42', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (60.00), Agronomía III (85.00), Gestión de Fincas (90.00), Proyecto Agrícola (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('185', '2025-10-26 23:00:29', 'Adriana', 'secretaria', 'Matricular estudiante', 'Matriculación: Leonardo Díaz; CI: 99041602385; Especialidad: Contabilidad; Grado: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('186', '2025-10-26 23:10:02', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=96; nombre=\'Leonardo Díaz\'; CI=99041602385; especialidad=\'Contabilidad\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('187', '2025-10-26 23:10:06', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=96; nombre=\'Leonardo Díaz\'; CI=99041602385; especialidad=\'Contabilidad\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('188', '2025-10-26 23:14:19', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Joaquín Cordero Rivas en grado 1: Contabilidad I (70), Derecho Comercial (85), Informática Aplicada (54), Matemática Financiera (33).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('189', '2025-10-26 23:14:40', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Joaquín Cordero Rivas en grado 1: Contabilidad I (70), Derecho Comercial (85), Informática Aplicada (99), Matemática Financiera (100).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('190', '2025-10-26 23:14:40', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Joaquín Cordero Rivas de grado 1 a 2.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('191', '2025-10-26 23:28:12', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Joaquín Cordero Rivas en grado 2: Auditoría I (50), Contabilidad II (70), Costos y Presupuestos (75), Impuestos I (80).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('192', '2025-10-26 23:28:35', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Joaquín Cordero Rivas en grado 2: Auditoría I (65), Contabilidad II (70), Costos y Presupuestos (75), Impuestos I (80).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('193', '2025-10-26 23:28:53', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Joaquín Cordero Rivas en grado 2: Auditoría I (32), Contabilidad II (70), Costos y Presupuestos (75), Impuestos I (80).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('194', '2025-10-26 23:29:02', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Joaquín Cordero Rivas en grado 2: Auditoría I (65), Contabilidad II (70), Costos y Presupuestos (75), Impuestos I (80).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('195', '2025-10-26 23:29:10', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Joaquín Cordero Rivas de grado 2 a 3.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('196', '2025-10-26 23:29:36', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Joaquín Cordero Rivas en grado 3: Análisis Financiero (80).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('197', '2025-10-26 23:29:43', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Joaquín Cordero Rivas en grado 3: Análisis Financiero (80), Auditoría II (85), Contabilidad III (90), Gestión Tributaria (95).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('198', '2025-10-26 23:29:49', 'Adriana', 'secretaria', 'Graduar estudiante', 'Se graduó a Joaquín Cordero Rivas tras completar el grado 3.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('199', '2025-10-26 23:30:18', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (60.00), Agronomía III (85.00), Gestión de Fincas (90.00), Proyecto Agrícola (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('200', '2025-10-26 23:31:05', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Joaquín Cordero Rivas; CI: 05121412365; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (80.00), Auditoría II (85.00), Contabilidad III (90.00), Gestión Tributaria (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('201', '2025-10-26 23:31:26', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Joaquín Cordero Rivas; CI: 05121412365; Especialidad: Contabilidad');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('202', '2025-10-26 23:41:16', 'Adriana', 'secretaria', 'Editar estudiante', 'Actualización: Teresa Castro López; CI: 04121312408; Especialidad: 4; Grado: 2; Estado: ACTIVO');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('203', '2025-10-26 23:43:00', 'Adriana', 'secretaria', 'Editar estudiante', 'Actualización: 234234 Castro López; CI: 04121312408; Especialidad: 4; Grado: 2; Estado: ACTIVO');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('204', '2025-10-26 23:45:25', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=69; nombre=\'234234 Castro López\'; CI=04121312408; especialidad=\'Administración\'; estado anterior=\'\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('205', '2025-10-26 23:45:28', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=69; nombre=\'234234 Castro López\'; CI=04121312408; especialidad=\'Administración\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('206', '2025-10-26 23:45:31', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=69; nombre=\'234234 Castro López\'; CI=04121312408; especialidad=\'Administración\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('207', '2025-10-27 00:25:09', 'Adriana', 'secretaria', 'Editar estudiante', 'Actualización: Teresa Castro López; CI: 04121312408');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('208', '2025-10-27 00:37:27', 'Adriana', 'secretaria', 'Editar estudiante', 'Actualización: Teresa Castro López; CI: 04121312408');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('209', '2025-10-27 00:53:22', 'Adriana', 'secretaria', 'Editar estudiante', 'Actualización: Teresa Castro López; CI: 04121312405');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('210', '2025-10-27 00:54:23', 'Adriana', 'secretaria', 'Editar estudiante', 'Actualización: Teresa Castro López; CI: 04121312405');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('211', '2025-10-27 01:10:20', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario usuario id=2; user=\'adriana\'; nombre=\'Adriana Perez\'; estado_anterior=1; estado_nuevo=0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('212', '2025-10-27 01:16:03', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario usuario \'2\'; nombre=\'adriana Adriana\'; estado_anterior=0; estado_nuevo=0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('213', '2025-10-27 01:19:42', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario: Adriana Perez, estado anterior: Habilitado, estado nuevo: Deshabilitado');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('214', '2025-10-27 01:31:44', 'leo', 'administrador', 'Inactivar asignatura', 'Se inactivó la asignatura \'Agronomía I\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('215', '2025-10-27 01:31:56', 'leo', 'administrador', 'Crear asignatura', 'Se creó la asignatura \'lolo\' en la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('216', '2025-10-27 01:32:04', 'leo', 'administrador', 'Eliminar asignatura', 'Se eliminó la asignatura \'lolo\' de la especialidad \'Agronomía\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('217', '2025-10-27 01:32:17', 'leo', 'administrador', 'Inactivar asignaturas masivamente', 'Se ejecutó acción masiva \'inactivar\' sobre 3 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('218', '2025-10-27 01:32:31', 'leo', 'administrador', 'Inactivar asignaturas masivamente', 'Se ejecutó acción masiva \'inactivar\' sobre 4 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('219', '2025-10-27 01:32:50', 'leo', 'administrador', 'Activar asignaturas masivamente', 'Se ejecutó acción masiva \'activar\' sobre 4 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('220', '2025-10-27 01:32:55', 'leo', 'administrador', 'Inactivar asignaturas masivamente', 'Se ejecutó acción masiva \'inactivar\' sobre 4 asignaturas.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('221', '2025-10-27 02:02:40', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'Agronomía\' (id=5).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('222', '2025-10-27 02:02:46', 'leo', 'administrador', 'Habilitar especialidad', 'Habilitada la especialidad \'Electrónica\' (id=3).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('223', '2025-10-27 02:02:54', 'leo', 'administrador', 'Deshabilitar especialidades masivamente', 'Se ejecutó acción masiva \'deshabilitar\' sobre 2 especialidades.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('224', '2025-10-27 02:03:07', 'leo', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'lolo\' con nivel \'Obrero Calificado\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('225', '2025-10-27 02:03:16', 'leo', 'administrador', 'Eliminar especialidades masivamente', 'Se ejecutó acción masiva \'eliminar\' sobre 1 especialidades.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('226', '2025-10-27 02:24:19', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario: Adriana Perez, estado anterior: Deshabilitado, estado nuevo: Habilitado');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('227', '2025-10-27 10:00:55', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (60.00), Agronomía III (85.00), Gestión de Fincas (90.00), Proyecto Agrícola (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('228', '2025-10-27 10:01:03', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('229', '2025-10-27 10:01:41', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario: Adriana Perez, estado anterior: Habilitado, estado nuevo: Deshabilitado');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('230', '2025-10-27 10:06:04', 'leo', 'administrador', 'Inactivar asignatura', 'Se inactivó la asignatura \'Contabilidad I\' en la especialidad \'Contabilidad\' (grado 1).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('231', '2025-10-27 10:06:36', 'leo', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'prueba\' con nivel \'Técnico Medio\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('232', '2025-10-27 10:07:05', 'leo', 'administrador', 'Eliminar especialidad', 'Se eliminó la especialidad \'prueba\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('233', '2025-10-27 10:23:42', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario: Adriana Perez, estado anterior: Deshabilitado, estado nuevo: Habilitado');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('234', '2025-10-27 10:24:41', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (60.00), Agronomía III (85.00), Gestión de Fincas (90.00), Proyecto Agrícola (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('235', '2025-10-27 10:31:42', 'Adriana', 'secretaria', 'Matricular estudiante', 'Matriculación: Ruben Gay; CI: 99041602387; Especialidad: Informática; Grado: 1');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('236', '2025-10-27 10:32:08', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=97; nombre=\'Ruben Gay\'; CI=99041602387; especialidad=\'Informática\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('237', '2025-10-27 10:32:12', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=97; nombre=\'Ruben Gay\'; CI=99041602387; especialidad=\'Informática\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('238', '2025-10-27 10:32:31', 'Adriana', 'secretaria', 'Editar estudiante', 'Actualización: Ruben Gay; CI: 99041602387');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('239', '2025-10-27 10:33:01', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Ruben Gay en grado 1: Matemática Aplicada (99), Programación I (100), Redes I (100), Sistemas Operativos (100).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('240', '2025-10-27 10:33:05', 'Adriana', 'secretaria', 'Promover estudiante', 'Se promovió a Ruben Gay de grado 1 a 2.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('241', '2025-10-27 10:33:31', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado estudiante id=97; nombre=\'Ruben Gay\'; CI=99041602387; representantes eliminados: 193,194; direccion_eliminada_id=97; foto_borrada=fotos/99041602387.jpg');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('242', '2025-10-27 11:58:02', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=62; nombre=\'Jorge Rojas Guzmán\'; CI=05121412401; especialidad=\'Administración\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('243', '2025-10-27 11:58:09', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=62; nombre=\'Jorge Rojas Guzmán\'; CI=05121412401; especialidad=\'Administración\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('244', '2025-10-27 11:58:16', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (60.00), Agronomía III (85.00), Gestión de Fincas (90.00), Proyecto Agrícola (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('245', '2025-10-27 11:58:27', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Ana Díaz Solís; CI: 04121512424; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (78.00), Agronomía III (78.00), Gestión de Fincas (78.00), Proyecto Agrícola (78.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('246', '2025-10-27 11:58:31', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Sebastián García Ruiz; CI: 05121212349; Especialidad: Informática. Asignaturas aprobadas 3er año: Inteligencia Artificial (90.00), Programación Avanzada (91.00), Proyecto de Software (92.00), Seguridad Informática (93.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('247', '2025-10-27 11:58:39', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Sebastián García Ruiz; CI: 05121212349; Especialidad: Informática');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('248', '2025-10-27 11:59:20', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario: Adriana Perez, estado anterior: Habilitado, estado nuevo: Deshabilitado');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('249', '2025-10-27 11:59:34', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario: Adriana Perez, estado anterior: Deshabilitado, estado nuevo: Habilitado');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('250', '2025-10-27 22:22:03', 'leo', 'administrador', 'Crear usuario', 'Se creó el usuario Lólo Pérez con rol secretaria y nombre de usuario \'lolo\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('251', '2025-10-27 22:22:36', 'leo', 'administrador', 'Eliminar usuario', 'Eliminar usuario: Lólo Pérez (usuario: lolo)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('252', '2025-10-28 14:27:38', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Díaz en grado 1: Contabilidad I (100), Derecho Comercial (50).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('253', '2025-10-28 14:28:15', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Leonardo Díaz en grado 1: Contabilidad I (100), Derecho Comercial (60), Informática Aplicada (85), Matemática Financiera (90).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('254', '2025-10-28 20:56:11', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Abril Camacho Rojas en grado 3: Análisis Financiero (100).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('255', '2025-10-28 20:56:21', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Abril Camacho Rojas en grado 3: Análisis Financiero (100), Auditoría II (100), Contabilidad III (100), Gestión Tributaria (100).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('256', '2025-10-28 20:56:32', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Abril Camacho Rojas en grado 3: Análisis Financiero (100), Auditoría II (100), Contabilidad III (100), Gestión Tributaria (100).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('257', '2025-10-28 20:57:48', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('258', '2025-10-28 20:57:59', 'Adriana', 'secretaria', 'Graduar estudiante', 'Se graduó a Abril Camacho Rojas tras completar el grado 3.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('259', '2025-10-28 20:59:40', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=39; nombre=\'Abril Camacho Rojas\'; CI=03121312378; especialidad=\'Contabilidad\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('260', '2025-10-28 20:59:46', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=39; nombre=\'Abril Camacho Rojas\'; CI=03121312378; especialidad=\'Contabilidad\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('261', '2025-10-28 21:40:55', 'Adriana', 'secretaria', 'Editar estudiante', 'Actualización: Julia Hernández Castro; CI: 05121412347');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('262', '2025-10-28 22:12:32', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('263', '2025-10-28 22:12:51', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('264', '2025-10-28 22:12:58', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Inés Cárdenas Quintana; CI: 03121512430; Especialidad: Agronomía. Asignaturas aprobadas 3er año: Agricultura Sostenible (60.00), Agronomía III (85.00), Gestión de Fincas (90.00), Proyecto Agrícola (95.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('265', '2025-10-28 22:13:19', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('266', '2025-10-28 22:21:33', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('267', '2025-10-28 22:21:57', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('268', '2025-10-28 22:22:16', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('269', '2025-10-28 22:22:59', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('270', '2025-10-28 22:23:13', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('271', '2025-10-28 22:33:33', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('272', '2025-10-28 22:39:18', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('273', '2025-10-28 22:39:26', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('274', '2025-10-28 23:13:53', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('275', '2025-10-28 23:14:11', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('276', '2025-10-28 23:17:09', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('277', '2025-10-28 23:19:10', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('278', '2025-10-28 23:19:12', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('279', '2025-10-28 23:22:46', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('280', '2025-10-28 23:22:52', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('281', '2025-10-28 23:23:14', 'Adriana', 'secretaria', 'Exportar certificado PDF', 'Se exportó a PDF el certificado de Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('282', '2025-10-29 00:20:42', 'Adriana', 'secretaria', 'Registro masivo de notas finales', 'Registro masivo de notas FINALES para especialidad \'Contabilidad\' grado 1. Notas registradas/actualizadas: 5');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('283', '2025-10-29 00:35:35', 'Adriana', 'secretaria', 'Procesar promociones', 'Procesamiento de promociones para especialidad \'Contabilidad\' grado 1. Promovidos/Graduados: 1, Reprobados: 0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('284', '2025-10-29 01:09:58', 'leo', 'administrador', 'Deshabilitar usuario', 'Deshabilitar usuario: Adriana Perez, estado anterior: Habilitado, estado nuevo: Deshabilitado');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('285', '2025-10-29 01:10:14', 'leo', 'administrador', 'Habilitar usuario', 'Habilitar usuario: Adriana Perez, estado anterior: Deshabilitado, estado nuevo: Habilitado');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('286', '2025-10-29 21:11:51', 'Adriana', 'secretaria', 'Procesar promociones', 'Procesamiento de promociones para especialidad \'Contabilidad\' grado 2. Promovidos/Graduados: 0, Reprobados: 0');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('287', '2025-10-29 21:12:02', 'Adriana', 'secretaria', 'Generar certificado', 'Se generó el certificado de estudios para Abril Camacho Rojas; CI: 03121312378; Especialidad: Contabilidad. Asignaturas aprobadas 3er año: Análisis Financiero (100.00), Auditoría II (100.00), Contabilidad III (100.00), Gestión Tributaria (100.00)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('288', '2025-10-29 21:13:46', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=96; nombre=\'Leonardo Díaz\'; CI=99041602385; especialidad=\'Contabilidad\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('289', '2025-10-29 21:13:52', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=96; nombre=\'Leonardo Díaz\'; CI=99041602385; especialidad=\'Contabilidad\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('290', '2025-10-29 23:05:52', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado y archivado estudiante id=96; nombre=\'Leonardo Díaz\'; CI=99041602385; archivado en estudiantes_bajas id=1; representantes eliminados: 191,192; direccion_eliminada_id=96; foto_borrada=fotos/99041602385.jpg');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('291', '2025-10-30 00:02:45', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado y archivado estudiante id=69; nombre=\'Teresa Castro López\'; CI=04121312405; especialidad=\'Administración\'; archivado en estudiantes_bajas id=2; representantes eliminados: 137,138; direccion_eliminada_id=69; foto_borrada=fotos/04121312405.jpg');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('292', '2025-10-30 00:59:23', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=8; nombre=\'Julia Hernández Castro\'; CI=05121412347; especialidad=\'Informática\'; estado anterior=\'ACTIVO\'; nuevo estado=\'INACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('293', '2025-10-30 00:59:27', 'Adriana', 'secretaria', 'Cambiar estado', 'Cambio de estado del estudiante id=8; nombre=\'Julia Hernández Castro\'; CI=05121412347; especialidad=\'Informática\'; estado anterior=\'INACTIVO\'; nuevo estado=\'ACTIVO\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('294', '2025-10-30 01:25:32', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado y archivado estudiante id=8; nombre=\'Julia Hernández Castro\'; CI=05121412347; especialidad=\'Informática\'; archivado en estudiantes_bajas id=1; representantes eliminados: 15,16; direccion_eliminada_id=8; foto_borrada=N/A');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('295', '2025-10-30 01:26:18', 'Adriana', 'secretaria', 'Registrar notas', 'Se registraron/actualizaron notas para Diana Ortega Salazar en grado 1: Dibujo Técnico (59), Electrónica Básica (100), Física Aplicada (10), Matemática Técnica (15).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('296', '2025-10-30 01:26:25', 'Adriana', 'secretaria', 'Eliminar estudiante (perfil)', 'Eliminado y archivado estudiante id=45; nombre=\'Diana Ortega Salazar\'; CI=05121312384; especialidad=\'Electrónica\'; archivado en estudiantes_bajas id=2; representantes eliminados: 89,90; direccion_eliminada_id=45; foto_borrada=N/A');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('297', '2025-11-02 23:09:25', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('298', '2025-11-02 23:18:34', 'leo', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('299', '2025-11-02 23:18:41', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('300', '2025-11-02 23:24:30', 'leo', 'administrador', 'Exportar', 'Copia generada: storage/backups/backup_full_20251102_222430.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('301', '2025-11-02 23:24:52', 'leo', 'administrador', 'Exportar', 'Copia generada: storage/backups/backup_full_20251102_222452.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('302', '2025-11-02 23:40:02', 'leo', 'administrador', 'Exportar', 'Copia generada: storage/backups/backup_full_20251102_224002.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('303', '2025-11-02 23:44:04', 'leo', 'administrador', 'Exportar', 'Copia generada: storage/backups/backup_full_20251102_224404.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('304', '2025-11-02 23:46:22', 'leo', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('305', '2025-11-02 23:46:48', 'adriana', 'secretaria', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('306', '2025-11-02 23:46:50', 'adriana', 'secretaria', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('307', '2025-11-02 23:46:53', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('308', '2025-11-02 23:51:09', 'leo', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('309', '2025-11-02 23:51:53', 'adriana', 'secretaria', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('310', '2025-11-02 23:51:56', 'adriana', 'secretaria', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('311', '2025-11-02 23:52:03', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('312', '2025-11-02 23:52:04', 'leo', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('313', '2025-11-03 01:40:29', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('314', '2025-11-03 01:50:21', 'leo', 'administrador', 'Exportar', 'Copia generada: storage/backups/backup_full_20251103_005021.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('315', '2025-11-03 01:59:49', 'leo', 'administrador', 'Exportar', 'Copia generada: storage/backups/backup_full_20251103_005949.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('316', '2025-11-03 02:12:13', 'leo', 'administrador', 'Exportar', 'Copia generada: storage/backups/backup_full_20251103_011213.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('317', '2025-11-03 02:33:31', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('318', '2025-11-03 02:48:52', 'leo', 'administrador', 'Configurar Backup Automático', 'Configuración actualizada: diario a las 02:00');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('319', '2025-11-03 02:49:27', 'leo', 'administrador', 'Configurar Backup Automático', 'Configuración actualizada: semanal a las 10:00');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('320', '2025-11-03 02:50:14', 'leo', 'administrador', 'Configurar Backup Automático', 'Configuración actualizada: semanal a las 10:00');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('321', '2025-11-03 03:09:18', 'leo', 'administrador', 'Configurar Backup Automático', 'Configuración actualizada: semanal a las 10:00');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('322', '2025-11-03 03:13:22', 'leo', 'administrador', 'Configurar Backup Automático', 'Configuración actualizada: mensual a las 05:00');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('323', '2025-11-03 04:04:58', 'leo', 'administrador', 'Configurar Backup Automático', 'Configuración actualizada: diario a las 23:00');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('324', '2025-11-03 08:50:40', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('325', '2025-11-03 08:55:20', 'leo', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('326', '2025-11-03 08:56:43', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('327', '2025-11-03 08:56:56', 'leo', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('328', '2025-11-03 08:57:04', 'adriana', 'secretaria', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('329', '2025-11-03 08:58:37', 'adriana', 'secretaria', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('330', '2025-11-03 09:00:37', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('331', '2025-11-03 09:01:39', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('332', '2025-11-03 09:02:45', 'leo', 'administrador', 'Crear usuario', 'Se creó el usuario Isnavys sdfsf con rol administrador y nombre de usuario \'isnavys\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('333', '2025-11-03 09:02:50', 'leo', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('334', '2025-11-03 09:03:01', 'isnavys', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('335', '2025-11-03 09:03:12', 'isnavys', 'administrador', 'Deshabilitar usuario', 'Usuario: Isnavys sdfsf, estado: INACTIVO');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('336', '2025-11-03 09:03:15', 'isnavys', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('337', '2025-11-03 09:03:25', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('338', '2025-11-03 09:03:34', 'leo', 'administrador', 'Habilitar usuario', 'Usuario: Isnavys sdfsf, estado: ACTIVO');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('339', '2025-11-03 09:03:51', 'leo', 'administrador', 'Eliminar usuario', 'Usuario eliminado: Isnavys sdfsf (isnavys)');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('340', '2025-11-03 09:05:42', 'leo', 'administrador', 'Importar', 'Importación completada. Backup previo: storage/backups/backup_full_20251103_140541.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('341', '2025-11-03 09:05:47', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('342', '2025-11-03 09:07:01', 'leo', 'administrador', 'Crear especialidad', 'Se creó la especialidad \'prueba\' con nivel \'Obrero Calificado\'.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('343', '2025-11-03 09:07:13', 'leo', 'administrador', 'Deshabilitar especialidad', 'Se deshabilitar la especialidad \'Contabilidad\' (Técnico Medio).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('344', '2025-11-03 09:07:29', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('345', '2025-11-03 09:08:02', 'leo', 'administrador', 'Eliminar especialidad', 'Se eliminó la especialidad \'prueba\' (Obrero Calificado).');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('346', '2025-11-03 09:09:13', 'leo', 'administrador', 'Configurar Backup Automático', 'Configuración actualizada: diario a las 05:00');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('347', '2025-11-03 09:09:32', 'leo', 'administrador', 'Eliminar Backup', 'Backup eliminado: backup_full_20251103_140541.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('348', '2025-11-03 09:09:49', 'leo', 'administrador', 'Eliminar Backup', 'Backup eliminado: backup_full_20251103_011213.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('349', '2025-11-03 09:21:32', 'leo', 'administrador', 'Cierre de sesión', 'El usuario cerró sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('350', '2025-11-03 09:21:39', 'leo', 'administrador', 'Inicio de sesión', 'El usuario inició sesión en el sistema');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('351', '2025-11-03 09:22:02', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('352', '2025-11-03 09:22:35', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('353', '2025-11-03 09:24:25', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('354', '2025-11-03 09:24:46', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('355', '2025-11-03 09:27:26', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('356', '2025-11-03 09:28:20', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('357', '2025-11-03 09:28:39', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('358', '2025-11-03 09:28:56', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('359', '2025-11-03 09:29:19', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('360', '2025-11-03 09:29:20', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('361', '2025-11-03 09:29:39', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('362', '2025-11-03 09:30:05', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('363', '2025-11-03 09:31:31', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('364', '2025-11-03 09:33:13', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('365', '2025-11-03 09:35:13', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('366', '2025-11-03 09:41:34', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('367', '2025-11-03 09:42:41', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('368', '2025-11-03 09:43:14', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('369', '2025-11-03 09:43:28', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('370', '2025-11-03 09:43:46', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('371', '2025-11-03 09:44:02', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('372', '2025-11-03 09:48:50', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('373', '2025-11-03 09:49:04', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('374', '2025-11-03 09:49:47', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('375', '2025-11-03 09:50:44', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('376', '2025-11-03 09:52:01', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('377', '2025-11-03 09:53:28', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('378', '2025-11-03 09:54:48', 'leo', 'administrador', 'Consultar estadísticas', 'El usuario accedió al panel de estadísticas del centro.');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('379', '2025-11-03 09:56:02', 'leo', 'administrador', 'Eliminar Backup', 'Backup eliminado: backup_full_20251103_140500.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('380', '2025-11-03 09:56:04', 'leo', 'administrador', 'Eliminar Backup', 'Backup eliminado: backup_full_20251102_224404.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('381', '2025-11-03 09:56:35', 'leo', 'administrador', 'Eliminar Backup', 'Backup eliminado: backup_full_20251103_005021.sql');
INSERT INTO `log_operaciones` (`id`, `fecha`, `usuario`, `rol`, `accion`, `descripcion`) VALUES ('382', '2025-11-03 09:56:52', 'leo', 'administrador', 'Eliminar Backup', 'Backup eliminado: backup_full_20251103_005949.sql');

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
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `notas`
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('2', '91', '127', '3', '60.00', '2025-10-24 12:49:11');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('4', '91', '126', '3', '85.00', '2025-10-24 12:49:11');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('5', '91', '128', '3', '90.00', '2025-10-24 12:49:11');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('6', '91', '129', '3', '95.00', '2025-10-24 12:49:11');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('7', '10', '73', '1', '65.00', '2025-10-24 12:50:18');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('8', '10', '70', '1', '70.00', '2025-10-24 12:50:26');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('9', '10', '72', '1', '75.00', '2025-10-24 12:50:26');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('10', '10', '71', '1', '85.00', '2025-10-24 12:50:26');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('11', '10', '75', '2', '70.00', '2025-10-24 12:50:42');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('12', '10', '77', '2', '75.00', '2025-10-24 12:50:42');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('13', '10', '74', '2', '80.00', '2025-10-24 12:50:42');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('14', '10', '76', '2', '85.00', '2025-10-24 12:50:42');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('15', '10', '81', '3', '90.00', '2025-10-24 12:50:52');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('16', '10', '78', '3', '91.00', '2025-10-24 12:50:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('17', '10', '80', '3', '92.00', '2025-10-24 12:50:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('18', '10', '79', '3', '93.00', '2025-10-24 12:50:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('19', '85', '122', '2', '60.00', '2025-10-24 16:04:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('21', '85', '123', '2', '80.00', '2025-10-24 16:04:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('22', '85', '125', '2', '90.00', '2025-10-24 16:04:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('23', '85', '124', '2', '100.00', '2025-10-24 16:04:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('32', '88', '122', '2', '54.00', '2025-10-24 16:04:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('33', '88', '123', '2', '78.00', '2025-10-24 16:04:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('34', '88', '125', '2', '89.00', '2025-10-24 16:04:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('35', '88', '124', '2', '97.00', '2025-10-24 16:04:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('36', '85', '127', '3', '78.00', '2025-10-24 16:05:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('37', '85', '126', '3', '78.00', '2025-10-24 16:05:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('38', '85', '128', '3', '78.00', '2025-10-24 16:05:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('39', '85', '129', '3', '78.00', '2025-10-24 16:05:53');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('44', '68', '110', '2', '89.00', '2025-10-24 16:21:11');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('45', '68', '113', '2', '56.00', '2025-10-24 16:21:11');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('46', '68', '112', '2', '89.00', '2025-10-24 16:21:11');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('47', '68', '111', '2', '100.00', '2025-10-24 16:21:11');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('48', '63', '106', '1', '85.00', '2025-10-26 22:23:09');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('50', '63', '109', '1', '90.00', '2025-10-26 22:23:09');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('55', '62', '107', '1', '85.00', '2025-10-26 22:23:09');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('56', '63', '107', '1', '60.00', '2025-10-26 22:33:44');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('57', '63', '108', '1', '90.00', '2025-10-26 22:43:20');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('58', '63', '110', '2', '50.00', '2025-10-26 22:44:18');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('59', '63', '113', '2', '45.00', '2025-10-26 22:44:26');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('60', '63', '112', '2', '67.00', '2025-10-26 22:56:43');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('61', '26', '82', '1', '70.00', '2025-10-26 23:14:19');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('62', '26', '84', '1', '85.00', '2025-10-26 23:14:19');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('63', '26', '85', '1', '99.00', '2025-10-26 23:14:19');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('64', '26', '83', '1', '100.00', '2025-10-26 23:14:19');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('65', '26', '88', '2', '65.00', '2025-10-26 23:28:12');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('66', '26', '86', '2', '70.00', '2025-10-26 23:28:12');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('67', '26', '87', '2', '75.00', '2025-10-26 23:28:12');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('68', '26', '89', '2', '80.00', '2025-10-26 23:28:12');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('69', '26', '92', '3', '80.00', '2025-10-26 23:29:36');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('70', '26', '91', '3', '85.00', '2025-10-26 23:29:43');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('71', '26', '90', '3', '90.00', '2025-10-26 23:29:43');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('72', '26', '93', '3', '95.00', '2025-10-26 23:29:43');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('81', '39', '92', '3', '100.00', '2025-10-28 20:56:11');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('82', '39', '91', '3', '100.00', '2025-10-28 20:56:21');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('83', '39', '90', '3', '100.00', '2025-10-28 20:56:21');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('84', '39', '93', '3', '100.00', '2025-10-28 20:56:21');
INSERT INTO `notas` (`id`, `estudiante_id`, `asignatura_id`, `grado`, `nota`, `fecha_registro`) VALUES ('89', '27', '84', '1', '45.00', '2025-10-29 00:20:42');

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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `notas_bajas`
INSERT INTO `notas_bajas` (`id`, `estudiante_baja_id`, `asignatura_id`, `asignatura_nombre`, `grado`, `nota`, `fecha_registro_original`) VALUES ('1', '2', '94', 'Electrónica Básica', '1', '100.00', '2025-10-30 01:26:18');
INSERT INTO `notas_bajas` (`id`, `estudiante_baja_id`, `asignatura_id`, `asignatura_nombre`, `grado`, `nota`, `fecha_registro_original`) VALUES ('2', '2', '95', 'Matemática Técnica', '1', '15.00', '2025-10-30 01:26:18');
INSERT INTO `notas_bajas` (`id`, `estudiante_baja_id`, `asignatura_id`, `asignatura_nombre`, `grado`, `nota`, `fecha_registro_original`) VALUES ('3', '2', '96', 'Dibujo Técnico', '1', '59.00', '2025-10-30 01:26:18');
INSERT INTO `notas_bajas` (`id`, `estudiante_baja_id`, `asignatura_id`, `asignatura_nombre`, `grado`, `nota`, `fecha_registro_original`) VALUES ('4', '2', '97', 'Física Aplicada', '1', '10.00', '2025-10-30 01:26:18');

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
) ENGINE=InnoDB AUTO_INCREMENT=195 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `representantes`
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('11', 'Carlos Martínez Pérez', 'PADRE', 'Ingeniero', '52849123', 'Empresa de Telecomunicaciones');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('12', 'María González López', 'MADRE', 'Médico', '52637845', 'Hospital Provincial');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('13', 'José Rodríguez Díaz', 'PADRE', 'Profesor', '52456789', 'Universidad de Oriente');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('14', 'Ana Fernández Castro', 'MADRE', 'Enfermera', '52789456', 'Policlínico Central');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('17', 'Roberto Herrera Jiménez', 'PADRE', 'Electricista', '52123456', 'Empresa Eléctrica');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('18', 'Carmen Núñez Vega', 'MADRE', 'Abogada', '52876543', 'Bufete Colectivo');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('19', 'Fernando Castro Rojas', 'PADRE', 'Mecánico', '52234567', 'Taller Automotriz');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('20', 'Isabel Mendoza Ponce', 'MADRE', 'Secretaria', '52765432', 'Gobierno Municipal');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('21', 'Jorge Silva Ortega', 'PADRE', 'Arquitecto', '52432198', 'Empresa Constructora');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('22', 'Patricia Rojas Medina', 'MADRE', 'Psicóloga', '52654321', 'Centro de Salud Mental');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('23', 'Ricardo Vargas Salazar', 'PADRE', 'Periodista', '52321987', 'Periódico Local');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('24', 'Elena Cruz Mora', 'MADRE', 'Dentista', '52843210', 'Clínica Dental');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('25', 'Armando Peña Reyes', 'PADRE', 'Informático', '52198765', 'Centro de Cómputo');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('26', 'Sofia Delgado Campos', 'MADRE', 'Bióloga', '52732109', 'Laboratorio de Investigación');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('27', 'Héctor Morales Soto', 'PADRE', 'Comerciante', '52409876', 'Tienda Mixta');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('28', 'Rosa Aguilar Fuentes', 'MADRE', 'Chef', '52678901', 'Restaurante Estatal');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('29', 'Oscar Ríos Mendoza', 'PADRE', 'Chofer', '52210987', 'Empresa de Transporte');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('30', 'Teresa Paredes León', 'MADRE', 'Farmacéutica', '52890123', 'Farmacia Comunitaria');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('31', 'Luis Cordero Rivas', 'PADRE', 'Carpintero', '52345609', 'Taller de Muebles');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('32', 'Adriana Montes Díaz', 'MADRE', 'Economista', '52765409', 'Banco Central');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('33', 'Alberto Solís Romero', 'PADRE', 'Veterinario', '52123409', 'Clínica Veterinaria');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('34', 'Gabriela Reyes Pozo', 'MADRE', 'Socióloga', '52678934', 'Centro de Investigaciones');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('35', 'Raúl Figueroa Mejía', 'PADRE', 'Ingeniero Civil', '52456712', 'Ministerio de la Construcción');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('36', 'Claudia Valencia Serrano', 'MADRE', 'Profesora de Arte', '52849167', 'Escuela de Arte');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('37', 'Sergio Andrade Luna', 'PADRE', 'Geólogo', '52321945', 'Instituto de Geología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('38', 'Verónica Salas Cárdenas', 'MADRE', 'Bibliotecóloga', '52732178', 'Biblioteca Municipal');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('39', 'Mario Quintana Ríos', 'PADRE', 'Físico', '52409823', 'Centro de Investigaciones');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('40', 'Daniela Orozco Vargas', 'MADRE', 'Química', '52654390', 'Laboratorio Químico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('41', 'Felipe Guzmán Pacheco', 'PADRE', 'Historiador', '52198712', 'Museo Municipal');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('42', 'Lucía Santana Méndez', 'MADRE', 'Traductora', '52789467', 'Centro de Idiomas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('43', 'Arturo Rangel Silva', 'PADRE', 'Meteorólogo', '52234590', 'Estación Meteorológica');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('44', 'Beatriz Camacho Rojas', 'MADRE', 'Actriz', '52876590', 'Teatro Municipal');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('45', 'René Ibarra Montes', 'PADRE', 'Oceanógrafo', '52345634', 'Instituto Oceanográfico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('46', 'Natalia Peralta Cruz', 'MADRE', 'Antropóloga', '52637890', 'Museo Antropológico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('47', 'Gerardo Zúñiga Peña', 'PADRE', 'Filósofo', '52432145', 'Universidad');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('48', 'Jimena Castillo Ríos', 'MADRE', 'Matemática', '52843267', 'Centro de Cálculo');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('49', 'Humberto Lara Medina', 'PADRE', 'Bombero', '52210945', 'Estación de Bomberos');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('50', 'Ximena Ortega Salazar', 'MADRE', 'Policía', '52890167', 'Estación de Policía');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('51', 'Esteban Ponce Delgado', 'PADRE', 'Guardabosques', '52321978', 'Reserva Natural');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('52', 'Valeria Rivas Mendoza', 'MADRE', 'Bailarina', '52732123', 'Ballet Folklórico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('53', 'Mauricio Soto Aguilar', 'PADRE', 'Pescador', '52409867', 'Cooperativa Pesquera');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('54', 'Paola Jiménez Castro', 'MADRE', 'Periodista Deportiva', '52678978', 'Canal de Televisión');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('55', 'Rodrigo Vega Núñez', 'PADRE', 'Astronómo', '52123478', 'Observatorio Astronómico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('56', 'Camila Herrera Fernández', 'MADRE', 'Ingeniera Agrónoma', '52765478', 'Centro de Investigación Agrícola');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('57', 'Gustavo Mendoza Rojas', 'PADRE', 'Piloto', '52234512', 'Aerolínea Nacional');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('58', 'Andrea Castro Silva', 'MADRE', 'Arqueóloga', '52876512', 'Sitio Arqueológico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('59', 'Federico Ramírez Cruz', 'PADRE', 'Escultor', '52345678', 'Taller de Escultura');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('60', 'Monica Díaz Herrera', 'MADRE', 'Poeta', '52637812', 'Casa de la Cultura');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('61', 'Samuel Ortega Peña', 'PADRE', 'Músico', '52432190', 'Orquesta Sinfónica');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('62', 'Carolina Reyes Rangel', 'MADRE', 'Actriz de Teatro', '52843234', 'Compañía Teatral');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('63', 'Julián Medina Castillo', 'PADRE', 'Director de Cine', '52210978', 'Instituto de Cine');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('64', 'Eugenia Vargas Ibarra', 'MADRE', 'Crítica de Arte', '52890190', 'Revista Cultural');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('65', 'Tomás Serrano Orozco', 'PADRE', 'Fotógrafo', '52321956', 'Estudio Fotográfico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('66', 'Lorena Fuentes Quintana', 'MADRE', 'Diseñadora Gráfica', '52732145', 'Agencia de Publicidad');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('67', 'Marcelo Rojas Guzmán', 'PADRE', 'Escritor', '52409834', 'Asociación de Escritores');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('68', 'Silvia Pacheco Santana', 'MADRE', 'Editora', '52654367', 'Editorial Nacional');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('69', 'Nicolás Camacho Lara', 'PADRE', 'Investigador Científico', '52198745', 'Centro de Ciencias');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('70', 'Rosa María Zúñiga Castillo', 'MADRE', 'Profesora de Música', '52789434', 'Conservatorio de Música');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('71', 'Alonso Méndez Rojas', 'PADRE', 'Ingeniero Químico', '52849125', 'Planta Química');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('72', 'Beatriz Soto Fuentes', 'MADRE', 'Enfermera Jefe', '52637847', 'Hospital General');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('73', 'César Aguilar Mendoza', 'PADRE', 'Abogado Penal', '52456791', 'Tribunal Provincial');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('74', 'Diana Ríos Castro', 'MADRE', 'Psiquiatra', '52789458', 'Centro de Salud Mental');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('75', 'Ernesto Vega Ramírez', 'PADRE', 'Ingeniero Mecánico', '52345680', 'Fábrica de Maquinaria');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('76', 'Fabiola Herrera López', 'MADRE', 'Pediatra', '52987656', 'Hospital Infantil');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('77', 'Gabriel Ponce Díaz', 'PADRE', 'Arquitecto Paisajista', '52123458', 'Estudio de Arquitectura');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('78', 'Helena Cruz Rodríguez', 'MADRE', 'Ginecóloga', '52876545', 'Clínica de la Mujer');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('79', 'Iván Mendoza Sánchez', 'PADRE', 'Ingeniero de Sonido', '52234569', 'Estudio de Grabación');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('80', 'Julia Ortega Martínez', 'MADRE', 'Cardióloga', '52765434', 'Instituto Cardiológico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('81', 'Kevin Silva González', 'PADRE', 'Programador', '52432200', 'Empresa de Software');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('82', 'Liliana Rojas Pérez', 'MADRE', 'Neuróloga', '52654323', 'Instituto Neurológico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('83', 'Manuel Vargas Fernández', 'PADRE', 'Bioquímico', '52321989', 'Laboratorio Clínico');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('84', 'Nadia Mora García', 'MADRE', 'Oftalmóloga', '52843212', 'Clínica Oftalmológica');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('85', 'Óscar Reyes Hernández', 'PADRE', 'Ingeniero Industrial', '52198767', 'Empresa Manufacturera');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('86', 'Patricia Delgado López', 'MADRE', 'Dermatóloga', '52732111', 'Clínica Dermatológica');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('87', 'Quintín Soto Martínez', 'PADRE', 'Ingeniero Ambiental', '52409878', 'Ministerio del Ambiente');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('88', 'Raquel Aguilar García', 'MADRE', 'Endocrinóloga', '52678903', 'Instituto Endocrino');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('91', 'Ulises Mendoza Castro', 'PADRE', 'Ingeniero Nuclear', '52345611', 'Centro Nuclear');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('92', 'Vanessa Cruz Hernández', 'MADRE', 'Radióloga', '52765411', 'Departamento de Radiología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('93', 'Walter García Martínez', 'PADRE', 'Ingeniero Biomédico', '52123411', 'Hospital Universitario');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('94', 'Ximena López Rodríguez', 'MADRE', 'Patóloga', '52678936', 'Laboratorio de Patología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('95', 'Yamil Soto Pérez', 'PADRE', 'Ingeniero Genético', '52456714', 'Centro de Genética');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('96', 'Zoe Hernández García', 'MADRE', 'Inmunóloga', '52849169', 'Instituto de Inmunología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('97', 'Aaron Martínez López', 'PADRE', 'Ingeniero Robótico', '52321947', 'Centro de Robótica');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('98', 'Bárbara Rodríguez Martínez', 'MADRE', 'Epidemióloga', '52732180', 'Centro de Epidemiología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('99', 'Cristian Pérez Rodríguez', 'PADRE', 'Ingeniero Aeroespacial', '52409825', 'Instituto Aeroespacial');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('100', 'Daniela González Pérez', 'MADRE', 'Viróloga', '52654392', 'Laboratorio de Virología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('101', 'Esteban Díaz González', 'PADRE', 'Ingeniero Naval', '52198714', 'Astillero Nacional');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('102', 'Florencia López Díaz', 'MADRE', 'Toxicóloga', '52789469', 'Centro de Toxicología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('103', 'Gonzalo Martínez Rodríguez', 'PADRE', 'Ingeniero de Minas', '52234592', 'Empresa Minera');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('104', 'Hortensia Rodríguez Martínez', 'MADRE', 'Parasitóloga', '52876592', 'Laboratorio de Parasitología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('105', 'Ignacio Pérez González', 'PADRE', 'Ingeniero Petrolero', '52345636', 'Refinería de Petróleo');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('106', 'Jimena González Rodríguez', 'MADRE', 'Micóloga', '52637892', 'Laboratorio de Micología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('107', 'Lorenzo Díaz Pérez', 'PADRE', 'Ingeniero Textil', '52432147', 'Fábrica Textil');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('108', 'Mariana Rodríguez Díaz', 'MADRE', 'Bacterióloga', '52843269', 'Laboratorio de Bacteriología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('109', 'Néstor Pérez Rodríguez', 'PADRE', 'Ingeniero Cerámico', '52210947', 'Fábrica de Cerámica');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('110', 'Olga González Pérez', 'MADRE', 'Protozoóloga', '52890169', 'Laboratorio de Protozoología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('111', 'Pablo Díaz Rodríguez', 'PADRE', 'Ingeniero Papelero', '52321980', 'Fábrica de Papel');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('112', 'Quintina Rodríguez Díaz', 'MADRE', 'Helmintóloga', '52732125', 'Laboratorio de Helmintología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('113', 'Rafael Pérez González', 'PADRE', 'Ingeniero del Vidrio', '52409870', 'Fábrica de Vidrio');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('114', 'Sabrina González Pérez', 'MADRE', 'Entomóloga', '52678981', 'Laboratorio de Entomología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('115', 'Tomás Díaz Rodríguez', 'PADRE', 'Ingeniero Plástico', '52123481', 'Fábrica de Plásticos');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('116', 'Úrsula Rodríguez Díaz', 'MADRE', 'Ictióloga', '52765482', 'Laboratorio de Ictiología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('117', 'Víctor Pérez González', 'PADRE', 'Ingeniero del Caucho', '52234517', 'Fábrica de Caucho');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('118', 'Wendy González Pérez', 'MADRE', 'Ornitóloga', '52876517', 'Laboratorio de Ornitología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('119', 'Xavier Díaz Rodríguez', 'PADRE', 'Ingeniero del Cemento', '52345682', 'Fábrica de Cemento');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('120', 'Yolanda Rodríguez Díaz', 'MADRE', 'Mastozoóloga', '52637817', 'Laboratorio de Mastozoología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('123', 'Boris Díaz Rodríguez', 'PADRE', 'Ingeniero de Adhesivos', '52210982', 'Fábrica de Adhesivos');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('124', 'Carla Rodríguez Díaz', 'MADRE', 'Aracnóloga', '52890194', 'Laboratorio de Aracnología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('125', 'Damián Pérez González', 'PADRE', 'Ingeniero de Explosivos', '52321982', 'Fábrica de Explosivos');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('126', 'Elena González Pérez', 'MADRE', 'Malacóloga', '52732182', 'Laboratorio de Malacología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('129', 'Héctor Pérez González', 'PADRE', 'Ingeniero de Pesticidas', '52123482', 'Fábrica de Pesticidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('130', 'Iris González Pérez', 'MADRE', 'Cetóloga', '52765483', 'Laboratorio de Cetología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('131', 'Jacobo Díaz Rodríguez', 'PADRE', 'Ingeniero de Detergentes', '52234518', 'Fábrica de Detergentes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('132', 'Katia Rodríguez Díaz', 'MADRE', 'Primatóloga', '52876518', 'Laboratorio de Primatología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('133', 'León Pérez González', 'PADRE', 'Ingeniero de Cosméticos', '52345683', 'Fábrica de Cosméticos');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('134', 'Marta González Pérez', 'MADRE', 'Etóloga', '52637818', 'Laboratorio de Etología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('135', 'Nicolás Díaz Rodríguez', 'PADRE', 'Ingeniero de Fragancias', '52432194', 'Fábrica de Fragancias');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('136', 'Odalys Rodríguez Díaz', 'MADRE', 'Paleontóloga', '52843239', 'Laboratorio de Paleontología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('139', 'Rocío Díaz Rodríguez', 'PADRE', 'Ingeniero de Colorantes', '52321983', 'Fábrica de Colorantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('140', 'Sandra Rodríguez Díaz', 'MADRE', 'Arqueóloga Subacuática', '52732183', 'Laboratorio de Arqueología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('141', 'Timoteo Pérez González', 'PADRE', 'Ingeniero de Conservantes', '52409872', 'Fábrica de Conservantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('142', 'Ursulina González Pérez', 'MADRE', 'Egiptóloga', '52678983', 'Laboratorio de Egiptología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('143', 'Vladimir Díaz Rodríguez', 'PADRE', 'Ingeniero de Edulcorantes', '52123483', 'Fábrica de Edulcorantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('144', 'Wanda Rodríguez Díaz', 'MADRE', 'Numismática', '52765484', 'Laboratorio de Numismática');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('145', 'Xavier Pérez González', 'PADRE', 'Ingeniero de Espesantes', '52234519', 'Fábrica de Espesantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('146', 'Yamila González Pérez', 'MADRE', 'Papirología', '52876519', 'Laboratorio de Papirología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('147', 'Zacarías Díaz Rodríguez', 'PADRE', 'Ingeniero de Gelificantes', '52345684', 'Fábrica de Gelificantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('148', 'Adela Rodríguez Díaz', 'MADRE', 'Epigrafía', '52637819', 'Laboratorio de Epigrafía');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('149', 'Baldomero Pérez González', 'PADRE', 'Ingeniero de Emulsificantes', '52432195', 'Fábrica de Emulsificantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('150', 'Clementina González Pérez', 'MADRE', 'Sigilografía', '52843240', 'Laboratorio de Sigilografía');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('151', 'Donato Díaz Rodríguez', 'PADRE', 'Ingeniero de Estabilizantes', '52210984', 'Fábrica de Estabilizantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('152', 'Esmeralda Rodríguez Díaz', 'MADRE', 'Heráldica', '52890196', 'Laboratorio de Heráldica');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('153', 'Fulgencio Pérez González', 'PADRE', 'Ingeniero de Antioxidantes', '52321984', 'Fábrica de Antioxidantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('154', 'Graciela González Pérez', 'MADRE', 'Vexilología', '52732184', 'Laboratorio de Vexilología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('155', 'Herminio Díaz Rodríguez', 'PADRE', 'Ingeniero de Humectantes', '52409873', 'Fábrica de Humectantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('156', 'Iluminada Rodríguez Díaz', 'MADRE', 'Filatelia', '52678984', 'Laboratorio de Filatelia');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('159', 'Macario Díaz Rodríguez', 'PADRE', 'Ingeniero de Clarificantes', '52234520', 'Fábrica de Clarificantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('160', 'Nereida Rodríguez Díaz', 'MADRE', 'Paleografía', '52876520', 'Laboratorio de Paleografía');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('163', 'Quirino Díaz Rodríguez', 'PADRE', 'Ingeniero de Antiaglomerantes', '52432196', 'Fábrica de Antiaglomerantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('164', 'Rosaura Rodríguez Díaz', 'MADRE', 'Codicología', '52843241', 'Laboratorio de Codicología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('165', 'Salomón Pérez González', 'PADRE', 'Ingeniero de Blanqueadores', '52210985', 'Fábrica de Blanqueadores');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('166', 'Teresita González Pérez', 'MADRE', 'Epigrafía Digital', '52890197', 'Laboratorio de Epigrafía Digital');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('167', 'Urbano Díaz Rodríguez', 'PADRE', 'Ingeniero de Desinfectantes', '52321985', 'Fábrica de Desinfectantes');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('168', 'Virtudes Rodríguez Díaz', 'MADRE', 'Arqueometría', '52732185', 'Laboratorio de Arqueometría');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('169', 'Waldo Pérez González', 'PADRE', 'Ingeniero de Fungicidas', '52409874', 'Fábrica de Fungicidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('170', 'Xenia González Pérez', 'MADRE', 'Bioarqueología', '52678985', 'Laboratorio de Bioarqueología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('171', 'Yago Díaz Rodríguez', 'PADRE', 'Ingeniero de Herbicidas', '52123485', 'Fábrica de Herbicidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('172', 'Zenaida Rodríguez Díaz', 'MADRE', 'Zooarqueología', '52765486', 'Laboratorio de Zooarqueología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('173', 'Amadeo Pérez González', 'PADRE', 'Ingeniero de Insecticidas', '52234521', 'Fábrica de Insecticidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('174', 'Brígida González Pérez', 'MADRE', 'Paleobotánica', '52876521', 'Laboratorio de Paleobotánica');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('175', 'Casimiro Díaz Rodríguez', 'PADRE', 'Ingeniero de Rodenticidas', '52345686', 'Fábrica de Rodenticidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('176', 'Dulce Rodríguez Díaz', 'MADRE', 'Paleoclimatología', '52637821', 'Laboratorio de Paleoclimatología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('177', 'Eleuterio Pérez González', 'PADRE', 'Ingeniero de Nematicidas', '52432197', 'Fábrica de Nematicidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('178', 'Fedora González Pérez', 'MADRE', 'Paleoecología', '52843242', 'Laboratorio de Paleoecología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('179', 'Gervasio Díaz Rodríguez', 'PADRE', 'Ingeniero de Acaricidas', '52210986', 'Fábrica de Acaricidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('180', 'Hipólita Rodríguez Díaz', 'MADRE', 'Paleontología Humana', '52890198', 'Laboratorio de Paleontología Humana');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('181', 'Indalecio Pérez González', 'PADRE', 'Ingeniero de Molusquicidas', '52321986', 'Fábrica de Molusquicidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('182', 'Jovita González Pérez', 'MADRE', 'Tafonomía', '52732186', 'Laboratorio de Tafonomía');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('183', 'Lázaro Díaz Rodríguez', 'PADRE', 'Ingeniero de Bactericidas', '52409875', 'Fábrica de Bactericidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('184', 'Modesta Rodríguez Díaz', 'MADRE', 'Estratigrafía', '52678986', 'Laboratorio de Estratigrafía');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('185', 'Nemesio Pérez González', 'PADRE', 'Ingeniero de Virucidas', '52123486', 'Fábrica de Virucidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('186', 'Otilia González Pérez', 'MADRE', 'Geocronología', '52765487', 'Laboratorio de Geocronología');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('187', 'Pancracio Díaz Rodríguez', 'PADRE', 'Ingeniero de Alguicidas', '52234522', 'Fábrica de Alguicidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('188', 'Querubina Rodríguez Díaz', 'MADRE', 'Paleomagnetismo', '52876522', 'Laboratorio de Paleomagnetismo');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('189', 'Raimundo Pérez González', 'PADRE', 'Ingeniero de Larvicidas', '52345687', 'Fábrica de Larvicidas');
INSERT INTO `representantes` (`id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('190', 'Soledad González Pérez', 'MADRE', 'Micropaleontología', '52637822', 'Laboratorio de Micropaleontología');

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `representantes_bajas`
INSERT INTO `representantes_bajas` (`id`, `estudiante_baja_id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('1', '1', 'Miguel Sánchez Ruiz', 'PADRE', 'Agricultor', '52345678', 'Cooperativa Agrícola');
INSERT INTO `representantes_bajas` (`id`, `estudiante_baja_id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('2', '1', 'Laura Ramírez Mendoza', 'MADRE', 'Contadora', '52987654', 'Oficina Tributaria');
INSERT INTO `representantes_bajas` (`id`, `estudiante_baja_id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('4', '2', 'Santiago Fuentes Díaz', 'PADRE', 'Ingeniero Alimenticio', '52210989', 'Empresa de Alimentos');
INSERT INTO `representantes_bajas` (`id`, `estudiante_baja_id`, `nombre`, `parentesco`, `ocupacion`, `telefono`, `centro_trabajo`) VALUES ('5', '2', 'Tania Ríos López', 'MADRE', 'Oncóloga', '52890125', 'Instituto Oncológico');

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcado de datos para tabla: `usuario`
INSERT INTO `usuario` (`id`, `user`, `pass`, `nombre`, `apellidos`, `telefono`, `rol`, `activo`) VALUES ('1', 'leo', '$2y$10$o0dbdmEgYCVv/ZRMdcGSXOWzjo7VKgWsx3HOCw5V8s0xzAZ4Km47i', 'Leonardo', 'Díaz', '52049116', 'administrador', '1');
INSERT INTO `usuario` (`id`, `user`, `pass`, `nombre`, `apellidos`, `telefono`, `rol`, `activo`) VALUES ('2', 'adriana', '$2y$10$8CiqvZ96WymixYI.zLlRje8PTeJVen7hHa0chy3jq3varQ43Osree', 'Adriana', 'Perez', '56782213', 'secretaria', '1');

SET FOREIGN_KEY_CHECKS=1;
