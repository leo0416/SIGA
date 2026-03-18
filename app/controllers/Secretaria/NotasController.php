<?php
namespace Secretaria;

class NotasController {
    
    public function registroMasivo() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        // Verificar parámetros
        if (!isset($_GET['especialidad']) || !isset($_GET['grado'])) {
            header("Location: " . BASE_URL . "/secretaria/estudiantes/listado");
            exit();
        }

        $especialidad_id = (int)$_GET['especialidad'];
        $grado = (int)$_GET['grado'];

        // Validar que el grado sea válido
        if (!in_array($grado, [1, 2, 3])) {
            header("Location: " . BASE_URL . "/secretaria/estudiantes/listado");
            exit();
        }

        $db = \Database::getInstance()->getConnection();
        // Forzar modo de excepción para mejor manejo de errores
        $db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        // Obtener información de la especialidad
        $especialidad = null;
        $stmt_esp = $db->prepare("SELECT nombre FROM especialidades WHERE id = ?");
        $stmt_esp->execute([$especialidad_id]);
        $especialidad = $stmt_esp->fetch(\PDO::FETCH_ASSOC);
        $stmt_esp = null;

        if (!$especialidad) {
            header("Location: " . BASE_URL . "/secretaria/estudiantes/listado");
            exit();
        }

        // Obtener estudiantes del grado y especialidad
        $estudiantes = [];
        $stmt_est = $db->prepare("SELECT id, nombre, apellidos, carnet_identidad FROM estudiantes WHERE especialidad_id = ? AND grado = ? AND estado = 'ACTIVO' ORDER BY apellidos, nombre");
        $stmt_est->execute([$especialidad_id, $grado]);
        $estudiantes = $stmt_est->fetchAll(\PDO::FETCH_ASSOC);
        $stmt_est = null;

        // Obtener asignaturas del grado
        $asignaturas = [];
        $stmt_asig = $db->prepare("SELECT id, nombre FROM asignaturas WHERE especialidad_id = ? AND grado = ? ORDER BY nombre");
        $stmt_asig->execute([$especialidad_id, $grado]);
        $asignaturas = $stmt_asig->fetchAll(\PDO::FETCH_ASSOC);
        $stmt_asig = null;

        // Obtener notas existentes para mostrar
        $notas_existentes = [];
        if (!empty($estudiantes)) {
            $estudiante_ids = array_column($estudiantes, 'id');
            $placeholders = str_repeat('?,', count($estudiante_ids) - 1) . '?';
            
            $sql_notas = "SELECT estudiante_id, asignatura_id, nota FROM notas WHERE estudiante_id IN ($placeholders) AND grado = ?";
            $stmt_notas = $db->prepare($sql_notas);
            
            $params = $estudiante_ids;
            $params[] = $grado;
            $stmt_notas->execute($params);
            
            while ($row = $stmt_notas->fetch(\PDO::FETCH_ASSOC)) {
                if (!isset($notas_existentes[$row['estudiante_id']])) {
                    $notas_existentes[$row['estudiante_id']] = array();
                }
                $notas_existentes[$row['estudiante_id']][$row['asignatura_id']] = $row['nota'];
            }
            $stmt_notas = null;
        }

        // Calcular estadísticas para el modal
        $total_notas_posibles = count($estudiantes) * count($asignaturas);
        $notas_ingresadas = 0;
        $notas_faltantes = 0;
        $estudiantes_completos = 0;
        $estudiantes_incompletos = 0;

        foreach ($estudiantes as $estudiante) {
            $notas_estudiante = 0;
            foreach ($asignaturas as $asignatura) {
                if (isset($notas_existentes[$estudiante['id']][$asignatura['id']])) {
                    $notas_ingresadas++;
                    $notas_estudiante++;
                } else {
                    $notas_faltantes++;
                }
            }
            if ($notas_estudiante == count($asignaturas)) {
                $estudiantes_completos++;
            } else {
                $estudiantes_incompletos++;
            }
        }

        $error = null;
        $mensaje_exito = null;

        // Procesar el formulario cuando se envía
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_notas'])) {
            
            // LOG para depuración
            error_log("=== REGISTRO MASIVO POST RECIBIDO ===");
            error_log("POST: " . print_r($_POST, true));
            
            $db->beginTransaction();
            
            try {
                $notas_registradas = 0;
                
                // Verificar que $_POST['notas'] existe y es un array
                if (!isset($_POST['notas']) || !is_array($_POST['notas'])) {
                    throw new \Exception("No se recibieron datos de notas.");
                }
                
                foreach ($estudiantes as $estudiante) {
                    foreach ($asignaturas as $asignatura) {
                        $nota_key = $estudiante['id'] . '_' . $asignatura['id'];
                        
                        if (isset($_POST['notas'][$nota_key]) && $_POST['notas'][$nota_key] !== '') {
                            $valor_raw = $_POST['notas'][$nota_key];
                            
                            // Reemplazar coma por punto para decimales
                            $valor_raw = str_replace(',', '.', $valor_raw);
                            
                            // Validar que sea numérico
                            if (!is_numeric($valor_raw)) {
                                error_log("Nota no numérica para clave $nota_key: $valor_raw");
                                continue;
                            }
                            
                            $nota = (float)$valor_raw;
                            
                            if ($nota >= 0 && $nota <= 100) {
                                $stmt_nota = $db->prepare("INSERT INTO notas (estudiante_id, asignatura_id, grado, nota) 
                                                        VALUES (?, ?, ?, ?) 
                                                        ON DUPLICATE KEY UPDATE nota = VALUES(nota), fecha_registro = CURRENT_TIMESTAMP");
                                $stmt_nota->execute([$estudiante['id'], $asignatura['id'], $grado, $nota]);
                                
                                $notas_registradas++;
                                error_log("Nota registrada: estudiante {$estudiante['id']}, asignatura {$asignatura['id']}, nota $nota");
                            } else {
                                error_log("Nota fuera de rango para clave $nota_key: $nota");
                            }
                        }
                    }
                }
                
                if ($notas_registradas == 0) {
                    throw new \Exception("No se registró ninguna nota. Verifique que haya ingresado valores válidos.");
                }
                
                // Registrar en el log
                $usuario = $_SESSION['user'];
                $rol = $_SESSION['rol'];
                $accion = 'Registro masivo de notas finales';
                $descripcion = "Registro masivo de notas FINALES para especialidad '{$especialidad['nombre']}' grado $grado. Notas registradas/actualizadas: $notas_registradas";
                
                $stmt_log = $db->prepare("INSERT INTO log_operaciones (usuario, rol, accion, descripcion) VALUES (?, ?, ?, ?)");
                $stmt_log->execute([$usuario, $rol, $accion, $descripcion]);
                
                $db->commit();
                
                $_SESSION['mensaje_exito'] = "Notas finales registradas exitosamente. Total de notas registradas/actualizadas: $notas_registradas";
                header("Location: " . BASE_URL . "/secretaria/notas/registro-masivo?especialidad=$especialidad_id&grado=$grado&success=1");
                exit();
                
            } catch (\Exception $e) {
                $db->rollBack();
                $error = "Error al registrar notas: " . $e->getMessage();
                error_log("EXCEPCIÓN en registro masivo: " . $e->getMessage());
            }
        }

        // Cargar la vista
        $this->view('secretaria/notas/registro_masivo', [
            'especialidad' => $especialidad,
            'grado' => $grado,
            'especialidad_id' => $especialidad_id,
            'estudiantes' => $estudiantes,
            'asignaturas' => $asignaturas,
            'notas_existentes' => $notas_existentes,
            'total_notas_posibles' => $total_notas_posibles,
            'notas_ingresadas' => $notas_ingresadas,
            'notas_faltantes' => $notas_faltantes,
            'estudiantes_completos' => $estudiantes_completos,
            'estudiantes_incompletos' => $estudiantes_incompletos,
            'error' => $error
        ]);
    }

    private function view($view, $data = []) {
        try {
            $data['base_url'] = BASE_URL;
            extract($data);
            
            $viewPath = dirname(__DIR__, 2) . "/views/{$view}.php";
            if (file_exists($viewPath)) {
                require_once $viewPath;
            } else {
                throw new \Exception("Vista no encontrada: {$viewPath}");
            }
        } catch (\Exception $e) {
            error_log("Error cargando vista: " . $e->getMessage());
            http_response_code(500);
            echo "<h1>Error 500 - Error Interno del Servidor</h1>";
            echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
            exit;
        }
    }

    public function procesarPromociones() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        // Verificar parámetros
        if (!isset($_GET['especialidad']) || !isset($_GET['grado'])) {
            header("Location: " . BASE_URL . "/secretaria/estudiantes/listado");
            exit();
        }

        $especialidad_id = (int)$_GET['especialidad'];
        $grado = (int)$_GET['grado'];

        // Validar que el grado sea válido
        if (!in_array($grado, [1, 2, 3])) {
            header("Location: " . BASE_URL . "/secretaria/estudiantes/listado");
            exit();
        }

        $db = \Database::getInstance()->getConnection();

        // Obtener información de la especialidad
        $especialidad = null;
        $stmt_esp = $db->prepare("SELECT nombre FROM especialidades WHERE id = ?");
        $stmt_esp->execute([$especialidad_id]);
        $especialidad = $stmt_esp->fetch(\PDO::FETCH_ASSOC);
        $stmt_esp = null;

        if (!$especialidad) {
            header("Location: " . BASE_URL . "/secretaria/estudiantes/listado");
            exit();
        }

        // Obtener estudiantes del grado y especialidad
        $estudiantes = [];
        $stmt_est = $db->prepare("SELECT id, nombre, apellidos, carnet_identidad FROM estudiantes WHERE especialidad_id = ? AND grado = ? AND estado = 'ACTIVO' ORDER BY apellidos, nombre");
        $stmt_est->execute([$especialidad_id, $grado]);
        $estudiantes = $stmt_est->fetchAll(\PDO::FETCH_ASSOC);
        $stmt_est = null;

        // Obtener asignaturas del grado
        $asignaturas = [];
        $stmt_asig = $db->prepare("SELECT id, nombre FROM asignaturas WHERE especialidad_id = ? AND grado = ? ORDER BY nombre");
        $stmt_asig->execute([$especialidad_id, $grado]);
        $asignaturas = $stmt_asig->fetchAll(\PDO::FETCH_ASSOC);
        $stmt_asig = null;

        $error = null;

        // Procesar promociones cuando se envía el formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['procesar_promociones'])) {
            $db->beginTransaction();
            
            try {
                $promovidos = 0;
                $reprobados = 0;
                $estudiantes_procesados = array();
                
                foreach ($estudiantes as $estudiante) {
                    // Verificar si el estudiante tiene todas las notas
                    $stmt_count = $db->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN nota >= 60 THEN 1 ELSE 0 END) as aprobadas FROM notas WHERE estudiante_id = ? AND grado = ?");
                    $stmt_count->execute([$estudiante['id'], $grado]);
                    $result_count = $stmt_count->fetch(\PDO::FETCH_ASSOC);
                    $stmt_count = null;
                    
                    $total_asignaturas = count($asignaturas);
                    $tiene_todas_notas = ($result_count['total'] == $total_asignaturas);
                    $todas_aprobadas = ($result_count['aprobadas'] == $total_asignaturas);
                    
                    if ($tiene_todas_notas) {
                        if ($todas_aprobadas) {
                            // PROMOVER O GRADUAR
                            if ($grado === 3) {
                                $stmt_update = $db->prepare("UPDATE estudiantes SET grado = 0, estado = 'GRADUADO' WHERE id = ?");
                                $stmt_update->execute([$estudiante['id']]);
                                $estado = 'GRADUADO';
                                $promovidos++;
                            } else {
                                $nuevo_grado = $grado + 1;
                                $stmt_update = $db->prepare("UPDATE estudiantes SET grado = ? WHERE id = ?");
                                $stmt_update->execute([$nuevo_grado, $estudiante['id']]);
                                $estado = 'PROMOVIDO';
                                $promovidos++;
                            }
                            $stmt_update = null;
                        } else {
                            // REPROBADO - se mantiene en el mismo grado
                            $estado = 'REPROBADO';
                            $reprobados++;
                        }
                        
                        $estudiantes_procesados[] = array(
                            'nombre' => $estudiante['nombre'] . ' ' . $estudiante['apellidos'],
                            'ci' => $estudiante['carnet_identidad'],
                            'estado' => $estado
                        );
                    }
                }
                
                // Registrar en el log
                $usuario = $_SESSION['user'];
                $rol = $_SESSION['rol'];
                $accion = 'Procesar promociones';
                $descripcion = "Procesamiento de promociones para especialidad '{$especialidad['nombre']}' grado $grado. Promovidos/Graduados: $promovidos, Reprobados: $reprobados";
                
                $stmt_log = $db->prepare("INSERT INTO log_operaciones (usuario, rol, accion, descripcion) VALUES (?, ?, ?, ?)");
                $stmt_log->execute([$usuario, $rol, $accion, $descripcion]);
                $stmt_log = null;
                
                $db->commit();
                
                $_SESSION['resultado_promociones'] = array(
                    'promovidos' => $promovidos,
                    'reprobados' => $reprobados,
                    'estudiantes' => $estudiantes_procesados
                );
                
                header("Location: " . BASE_URL . "/secretaria/notas/procesar-promociones?especialidad=$especialidad_id&grado=$grado&success=1");
                exit();
                
            } catch (\Exception $e) {
                $db->rollback();
                $error = "Error al procesar promociones: " . $e->getMessage();
            }
        }

        // Obtener información de notas para mostrar
        $estudiantes_info = array();
        foreach ($estudiantes as $estudiante) {
            $stmt_info = $db->prepare("SELECT a.nombre as asignatura, n.nota 
                                    FROM notas n 
                                    JOIN asignaturas a ON n.asignatura_id = a.id 
                                    WHERE n.estudiante_id = ? AND n.grado = ?");
            $stmt_info->execute([$estudiante['id'], $grado]);
            $result_info = $stmt_info->fetchAll(\PDO::FETCH_ASSOC);
            
            $notas = array();
            $todas_aprobadas = true;
            $tiene_todas_notas = true;
            
            foreach ($result_info as $row) {
                $notas[$row['asignatura']] = $row['nota'];
                if ($row['nota'] < 60) {
                    $todas_aprobadas = false;
                }
            }
            $stmt_info = null;
            
            // Verificar si tiene todas las notas
            if (count($notas) < count($asignaturas)) {
                $tiene_todas_notas = false;
                $todas_aprobadas = false;
            }
            
            $estudiantes_info[$estudiante['id']] = array(
                'notas' => $notas,
                'tiene_todas_notas' => $tiene_todas_notas,
                'todas_aprobadas' => $todas_aprobadas
            );
        }

        // Calcular estadísticas para el modal
        $total_estudiantes = count($estudiantes);
        $listos_promocion = 0;
        $faltan_notas = 0;
        $no_promocionables = 0;

        foreach ($estudiantes_info as $info) {
            if ($info['tiene_todas_notas']) {
                if ($info['todas_aprobadas']) {
                    $listos_promocion++;
                } else {
                    $no_promocionables++;
                }
            } else {
                $faltan_notas++;
            }
        }

        // Cargar la vista
        $this->view('secretaria/notas/procesar_promociones', [
            'especialidad' => $especialidad,
            'grado' => $grado,
            'especialidad_id' => $especialidad_id,
            'estudiantes' => $estudiantes,
            'asignaturas' => $asignaturas,
            'estudiantes_info' => $estudiantes_info,
            'total_estudiantes' => $total_estudiantes,
            'listos_promocion' => $listos_promocion,
            'faltan_notas' => $faltan_notas,
            'no_promocionables' => $no_promocionables,
            'error' => $error
        ]);
    }
    

    //Adicionar nota desde el perfil
    public function adicionar() {
    // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        // Inicializar variables
        $errores = [];
        $mensajes = [];
        $redirigir = false;

        $est = ['nombre' => '', 'apellidos' => ''];
        $especialidad_id = null;
        $especialidad = 'Sin especialidad';
        $grado_actual = 0;
        $grado_consulta = 0;
        $bloquear_edicion = false;
        $asignaturas = [];
        $notas = [];
        $cumple_requisitos_promocion = false;
        $todas_completadas = false;
        $todas_aprobadas = false;
        $total_asignaturas = 0;
        $asignaturas_completadas = 0;
        $asignaturas_aprobadas = 0;
        $asignaturas_reprobadas = 0;

        $id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['estudiante_id']) ? $_POST['estudiante_id'] : null);
        if (!$id || !is_numeric($id)) {
            $errores[] = "❌ No se especificó un estudiante válido.";
        } else {
            $id = (int)$id;

            $db = \Database::getInstance()->getConnection();
            // Forzar modo de excepción
            $db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            // Obtener datos del estudiante
            $sql = "SELECT nombre, apellidos, especialidad_id, grado FROM estudiantes WHERE id = ?";
            $stmt = $db->prepare($sql);
            if ($stmt) {
                $stmt->execute([$id]);
                $est = $stmt->fetch(\PDO::FETCH_ASSOC);
                $stmt = null;
                
                if ($est) {
                    $especialidad_id = (int)$est['especialidad_id'];
                    $grado_actual = (int)$est['grado'];
                    $grado_consulta = isset($_POST['grado']) ? (int)$_POST['grado'] : $grado_actual;
                    $bloquear_edicion = ($grado_consulta < $grado_actual) || ($grado_actual === 0);
                } else {
                    $errores[] = "❌ Estudiante no encontrado.";
                }
            } else {
                $errores[] = "❌ Error preparando consulta de estudiante.";
            }

            // Obtener nombre de la especialidad
            if (empty($errores) && $especialidad_id) {
                $q = $db->prepare("SELECT nombre FROM especialidades WHERE id = ?");
                if ($q) {
                    $q->execute([$especialidad_id]);
                    $row = $q->fetch(\PDO::FETCH_ASSOC);
                    $especialidad = isset($row['nombre']) ? $row['nombre'] : 'Sin especialidad';
                    $q = null;
                }
            }

            if (empty($errores)) {
                // Obtener asignaturas del grado consultado
                $asigSql = "SELECT id, nombre FROM asignaturas WHERE especialidad_id = ? AND grado = ? ORDER BY nombre";
                $asig = $db->prepare($asigSql);
                if ($asig) {
                    $asig->execute([$especialidad_id, $grado_consulta]);
                    while ($a = $asig->fetch(\PDO::FETCH_ASSOC)) {
                        $asignaturas[(int)$a['id']] = $a['nombre'];
                    }
                    $asig = null;
                } else {
                    $errores[] = "❌ Error preparando consulta de asignaturas.";
                }

                // Obtener notas existentes
                $notasSql = "SELECT asignatura_id, nota FROM notas WHERE estudiante_id = ? AND grado = ?";
                $stmt = $db->prepare($notasSql);
                if ($stmt) {
                    $stmt->execute([$id, $grado_consulta]);
                    while ($n = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                        $notas[(int)$n['asignatura_id']] = (int)$n['nota'];
                    }
                    $stmt = null;
                } else {
                    $errores[] = "❌ Error preparando consulta de notas.";
                }

                // Calcular estadísticas iniciales
                $total_asignaturas = count($asignaturas);
                $asignaturas_completadas = 0;
                $asignaturas_aprobadas = 0;
                $asignaturas_reprobadas = 0;
                $todas_aprobadas = true;
                $todas_completadas = true;

                foreach ($asignaturas as $asig_id => $nombre) {
                    if (isset($notas[$asig_id])) {
                        $asignaturas_completadas++;
                        if ($notas[$asig_id] >= 60) {
                            $asignaturas_aprobadas++;
                        } else {
                            $asignaturas_reprobadas++;
                            $todas_aprobadas = false;
                        }
                    } else {
                        $todas_completadas = false;
                        $todas_aprobadas = false;
                    }
                }

                $cumple_requisitos_promocion = ($todas_completadas && $todas_aprobadas && $grado_actual > 0 && $grado_actual < 4);

                // Procesar guardado de notas
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notas']) && !$bloquear_edicion && empty($errores)) {
                    // LOG: datos recibidos
                    error_log("=== INICIO GUARDADO NOTAS ===");
                    error_log("POST: " . print_r($_POST, true));
                    error_log("Estudiante ID: $id, grado_consulta: $grado_consulta");
                    error_log("Notas existentes antes: " . print_r($notas, true));

                    $asignaturas_llenas = [];
                    $errores_entrada = [];

                    // Iniciar transacción
                    $db->beginTransaction();

                    try {
                        foreach ($_POST['notas'] as $asig_id_raw => $valor_raw) {
                            $asig_id = (int)$asig_id_raw;
                            if (!array_key_exists($asig_id, $asignaturas)) {
                                error_log("Asignatura ID $asig_id no está en las asignaturas del grado, se omite.");
                                continue;
                            }
                            if ($valor_raw === '' || $valor_raw === null) {
                                error_log("Asignatura ID $asig_id tiene valor vacío, se omite.");
                                continue;
                            }

                            // Validar que sea numérico
                            if (!is_numeric($valor_raw)) {
                                $errores_entrada[] = "La nota para " . htmlspecialchars($asignaturas[$asig_id]) . " debe ser un número.";
                                error_log("Error validación: $asignaturas[$asig_id] no es numérico: $valor_raw");
                                continue;
                            }

                            // Convertir a entero redondeando
                            $valor = (int)round((float)$valor_raw);
                            if ($valor < 0 || $valor > 100) {
                                $errores_entrada[] = "La nota para " . htmlspecialchars($asignaturas[$asig_id]) . " debe estar entre 0 y 100.";
                                error_log("Error validación: $asignaturas[$asig_id] fuera de rango: $valor");
                                continue;
                            }

                            error_log("Procesando asignatura $asig_id ($asignaturas[$asig_id]) valor final: $valor");

                            if (isset($notas[$asig_id])) {
                                // Actualizar
                                $stmt2 = $db->prepare("UPDATE notas SET nota = ? WHERE estudiante_id = ? AND asignatura_id = ? AND grado = ?");
                                $stmt2->execute([$valor, $id, $asig_id, $grado_consulta]);
                                error_log("UPDATE ejecutado para $asig_id, filas afectadas: " . $stmt2->rowCount());
                            } else {
                                // Insertar
                                $stmt2 = $db->prepare("INSERT INTO notas (estudiante_id, asignatura_id, nota, grado) VALUES (?, ?, ?, ?)");
                                $stmt2->execute([$id, $asig_id, $valor, $grado_consulta]);
                                error_log("INSERT ejecutado para $asig_id, filas afectadas: " . $stmt2->rowCount());
                            }

                            // Actualizar array local
                            $notas[$asig_id] = $valor;
                            $asignaturas_llenas[] = $asignaturas[$asig_id] . ' (' . $valor . ')';
                        }

                        if (!empty($errores_entrada)) {
                            $db->rollBack();
                            foreach ($errores_entrada as $er) $errores[] = $er;
                            error_log("Errores de entrada, rollback realizado.");
                        } else {
                            $db->commit();
                            error_log("Transacción COMMIT exitosa. Notas guardadas: " . implode(', ', $asignaturas_llenas));

                            // Registrar log si hay cambios
                            if (!empty($asignaturas_llenas) && isset($_SESSION['user'])) {
                                $usuario_log = $_SESSION['user'];
                                $rol_log = $_SESSION['rol'];
                                $accion_log = 'Registrar notas';
                                $desc = "Se registraron/actualizaron notas para {$est['nombre']} {$est['apellidos']} en grado {$grado_consulta}: " . implode(', ', $asignaturas_llenas) . ".";
                                
                                $stmt_log = $db->prepare("INSERT INTO log_operaciones (usuario, rol, accion, descripcion) VALUES (?, ?, ?, ?)");
                                $stmt_log->execute([$usuario_log, $rol_log, $accion_log, $desc]);
                                error_log("Log registrado.");
                            }

                            // Recalcular estadísticas después de guardar
                            $asignaturas_completadas = 0;
                            $asignaturas_aprobadas = 0;
                            $asignaturas_reprobadas = 0;
                            $todas_aprobadas = true;
                            $todas_completadas = true;

                            foreach ($asignaturas as $asig_id => $nombre) {
                                if (isset($notas[$asig_id])) {
                                    $asignaturas_completadas++;
                                    if ($notas[$asig_id] >= 60) {
                                        $asignaturas_aprobadas++;
                                    } else {
                                        $asignaturas_reprobadas++;
                                        $todas_aprobadas = false;
                                    }
                                } else {
                                    $todas_completadas = false;
                                    $todas_aprobadas = false;
                                }
                            }

                            $cumple_requisitos_promocion = ($todas_completadas && $todas_aprobadas && $grado_actual > 0 && $grado_actual < 4);

                            if ($cumple_requisitos_promocion) {
                                $mensajes[] = "✅ ¡El estudiante cumple todos los requisitos para ser promovido! Use el botón '🎓 Promover Estudiante' para confirmar la promoción.";
                            } else {
                                $mensajes[] = "✅ Notas guardadas correctamente.";
                            }
                        }
                    } catch (\PDOException $e) {
                        $db->rollBack();
                        $errores[] = "❌ Error en la base de datos: " . $e->getMessage();
                        error_log("EXCEPCIÓN PDO: " . $e->getMessage());
                    }
                    error_log("=== FIN GUARDADO NOTAS ===");
                }

                // Procesar promoción manual
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['promover_estudiante']) && !$bloquear_edicion && empty($errores)) {
                    if ($cumple_requisitos_promocion) {
                        $db->beginTransaction();
                        try {
                            if ($grado_actual > 0 && $grado_actual < 3) {
                                $nuevo_grado = $grado_actual + 1;
                                $stmt = $db->prepare("UPDATE estudiantes SET grado = ? WHERE id = ?");
                                $stmt->execute([$nuevo_grado, $id]);
                                $mensajes[] = "✅ Estudiante promovido a {$nuevo_grado}º año.";
                                $grado_actual = $nuevo_grado;
                                $bloquear_edicion = true;

                                if (isset($_SESSION['user'])) {
                                    $usuario_log = $_SESSION['user'];
                                    $rol_log = $_SESSION['rol'];
                                    $accion_log = 'Promover estudiante';
                                    $desc = "Se promovió a {$est['nombre']} {$est['apellidos']} de grado " . ($grado_actual - 1) . " a {$nuevo_grado}.";
                                    $stmt_log = $db->prepare("INSERT INTO log_operaciones (usuario, rol, accion, descripcion) VALUES (?, ?, ?, ?)");
                                    $stmt_log->execute([$usuario_log, $rol_log, $accion_log, $desc]);
                                }
                            } elseif ($grado_actual == 3) {
                                $stmt = $db->prepare("UPDATE estudiantes SET grado = 0 WHERE id = ?");
                                $stmt->execute([$id]);
                                $mensajes[] = "🎓 ¡Estudiante graduado exitosamente!";
                                $grado_actual = 0;
                                $bloquear_edicion = true;

                                if (isset($_SESSION['user'])) {
                                    $usuario_log = $_SESSION['user'];
                                    $rol_log = $_SESSION['rol'];
                                    $accion_log = 'Graduar estudiante';
                                    $desc = "Se graduó a {$est['nombre']} {$est['apellidos']} tras completar el grado 3.";
                                    $stmt_log = $db->prepare("INSERT INTO log_operaciones (usuario, rol, accion, descripcion) VALUES (?, ?, ?, ?)");
                                    $stmt_log->execute([$usuario_log, $rol_log, $accion_log, $desc]);
                                }
                            }
                            $db->commit();
                            $redirigir = true;
                        } catch (\PDOException $e) {
                            $db->rollBack();
                            $errores[] = "❌ Error al promover: " . $e->getMessage();
                            error_log("EXCEPCIÓN promoción: " . $e->getMessage());
                        }
                    } else {
                        $errores[] = "❌ El estudiante no cumple los requisitos para ser promovido.";
                    }
                }
            }
        }

        // Cargar la vista
        $this->view('secretaria/notas/adicionar', [
            'id' => $id,
            'est' => $est,
            'especialidad' => $especialidad,
            'grado_actual' => $grado_actual,
            'grado_consulta' => $grado_consulta,
            'bloquear_edicion' => $bloquear_edicion,
            'asignaturas' => $asignaturas,
            'notas' => $notas,
            'cumple_requisitos_promocion' => $cumple_requisitos_promocion,
            'todas_completadas' => $todas_completadas,
            'todas_aprobadas' => $todas_aprobadas,
            'total_asignaturas' => $total_asignaturas,
            'asignaturas_completadas' => $asignaturas_completadas,
            'asignaturas_aprobadas' => $asignaturas_aprobadas,
            'asignaturas_reprobadas' => $asignaturas_reprobadas,
            'errores' => $errores,
            'mensajes' => $mensajes,
            'redirigir' => $redirigir
        ]);
    }
}