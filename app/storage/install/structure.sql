-- Estructura de la base de datos `centro_estudios`

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaturas`
--

CREATE TABLE `asignaturas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `especialidad_id` int(11) NOT NULL,
  `grado` int(11) NOT NULL,
  `creditos` int(11) DEFAULT NULL,
  `estado` enum('ACTIVA','INACTIVA') DEFAULT 'ACTIVA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `backup_automatico_config`
--

CREATE TABLE `backup_automatico_config` (
  `id` int(11) NOT NULL,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direcciones`
--

CREATE TABLE `direcciones` (
  `id` int(11) NOT NULL,
  `calle` varchar(120) NOT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `entrecalles` varchar(120) DEFAULT NULL,
  `barrio` varchar(120) DEFAULT NULL,
  `municipio` varchar(120) NOT NULL,
  `provincia` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `nivel` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
--

CREATE TABLE `estudiantes` (
  `id` int(11) NOT NULL,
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
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes_bajas`
--

CREATE TABLE `estudiantes_bajas` (
  `id` int(11) NOT NULL,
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
  `usuario_baja` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante_representante`
--

CREATE TABLE `estudiante_representante` (
  `id` int(11) NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `representante_id` int(11) NOT NULL,
  `es_principal` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `log_operaciones`
--

CREATE TABLE `log_operaciones` (
  `id` int(10) UNSIGNED NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `usuario` varchar(100) NOT NULL,
  `rol` varchar(50) NOT NULL DEFAULT '',
  `accion` varchar(100) NOT NULL DEFAULT '',
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas`
--

CREATE TABLE `notas` (
  `id` int(11) NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `asignatura_id` int(11) NOT NULL,
  `grado` int(11) NOT NULL,
  `nota` decimal(5,2) NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas_bajas`
--

CREATE TABLE `notas_bajas` (
  `id` int(11) NOT NULL,
  `estudiante_baja_id` int(11) NOT NULL,
  `asignatura_id` int(11) NOT NULL,
  `asignatura_nombre` varchar(100) NOT NULL,
  `grado` int(11) NOT NULL,
  `nota` decimal(5,2) NOT NULL,
  `fecha_registro_original` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `representantes`
--

CREATE TABLE `representantes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `parentesco` enum('PADRE','MADRE','TUTOR') NOT NULL,
  `ocupacion` varchar(120) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `centro_trabajo` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `representantes_bajas`
--

CREATE TABLE `representantes_bajas` (
  `id` int(11) NOT NULL,
  `estudiante_baja_id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `parentesco` enum('PADRE','MADRE','TUTOR') NOT NULL,
  `ocupacion` varchar(120) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `centro_trabajo` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `user` varchar(100) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `rol` enum('administrador','secretaria') NOT NULL DEFAULT 'secretaria',
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignaturas`
--
ALTER TABLE `asignaturas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `especialidad_id` (`especialidad_id`);

--
-- Indices de la tabla `backup_automatico_config`
--
ALTER TABLE `backup_automatico_config`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_config` (`habilitado`,`tipo`,`frecuencia`);

--
-- Indices de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carnet_identidad` (`carnet_identidad`),
  ADD KEY `direccion_id` (`direccion_id`),
  ADD KEY `especialidad_id` (`especialidad_id`);

--
-- Indices de la tabla `estudiantes_bajas`
--
ALTER TABLE `estudiantes_bajas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `especialidad_id` (`especialidad_id`),
  ADD KEY `fecha_baja` (`fecha_baja`),
  ADD KEY `estudiante_id_original` (`estudiante_id_original`);

--
-- Indices de la tabla `estudiante_representante`
--
ALTER TABLE `estudiante_representante`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `estudiante_representante_unique` (`estudiante_id`,`representante_id`),
  ADD KEY `estudiante_id` (`estudiante_id`),
  ADD KEY `representante_id` (`representante_id`);

--
-- Indices de la tabla `log_operaciones`
--
ALTER TABLE `log_operaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario`),
  ADD KEY `idx_rol` (`rol`),
  ADD KEY `idx_fecha` (`fecha`);

--
-- Indices de la tabla `notas`
--
ALTER TABLE `notas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nota_unica` (`estudiante_id`,`asignatura_id`,`grado`) USING BTREE,
  ADD KEY `estudiante_id` (`estudiante_id`),
  ADD KEY `asignatura_id` (`asignatura_id`);

--
-- Indices de la tabla `notas_bajas`
--
ALTER TABLE `notas_bajas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `estudiante_baja_id` (`estudiante_baja_id`),
  ADD KEY `asignatura_id` (`asignatura_id`);

--
-- Indices de la tabla `representantes`
--
ALTER TABLE `representantes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `representantes_bajas`
--
ALTER TABLE `representantes_bajas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `estudiante_baja_id` (`estudiante_baja_id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user` (`user`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignaturas`
--
ALTER TABLE `asignaturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `backup_automatico_config`
--
ALTER TABLE `backup_automatico_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estudiantes_bajas`
--
ALTER TABLE `estudiantes_bajas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estudiante_representante`
--
ALTER TABLE `estudiante_representante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `log_operaciones`
--
ALTER TABLE `log_operaciones`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notas`
--
ALTER TABLE `notas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notas_bajas`
--
ALTER TABLE `notas_bajas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `representantes`
--
ALTER TABLE `representantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `representantes_bajas`
--
ALTER TABLE `representantes_bajas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignaturas`
--
ALTER TABLE `asignaturas`
  ADD CONSTRAINT `asignaturas_ibfk_1` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD CONSTRAINT `estudiantes_ibfk_1` FOREIGN KEY (`direccion_id`) REFERENCES `direcciones` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `estudiantes_ibfk_2` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `estudiante_representante`
--
ALTER TABLE `estudiante_representante`
  ADD CONSTRAINT `est_rep_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `est_rep_ibfk_2` FOREIGN KEY (`representante_id`) REFERENCES `representantes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `notas`
--
ALTER TABLE `notas`
  ADD CONSTRAINT `notas_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notas_ibfk_2` FOREIGN KEY (`asignatura_id`) REFERENCES `asignaturas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `notas_bajas`
--
ALTER TABLE `notas_bajas`
  ADD CONSTRAINT `notas_bajas_ibfk_1` FOREIGN KEY (`estudiante_baja_id`) REFERENCES `estudiantes_bajas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `representantes_bajas`
--
ALTER TABLE `representantes_bajas`
  ADD CONSTRAINT `representantes_bajas_ibfk_1` FOREIGN KEY (`estudiante_baja_id`) REFERENCES `estudiantes_bajas` (`id`) ON DELETE CASCADE;