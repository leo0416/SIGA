<?php
namespace Secretaria;

class EstudiantesController {
    public function foto($id = null) {
        // Cerrar sesión de output buffering para evitar espacios en blanco
        if (ob_get_level()) ob_end_clean();
        
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            http_response_code(403);
            header('Content-Type: text/plain');
            echo 'Acceso denegado';
            exit;
        }
        
        if (!$id || !is_numeric($id)) {
            http_response_code(404);
            header('Content-Type: text/plain');
            echo 'ID inválido';
            exit;
        }
        
        $id = (int)$id;
        
        try {
            $db = \Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT foto, carnet_identidad, nombre, apellidos FROM estudiantes WHERE id = ? LIMIT 1");
            $stmt->execute([$id]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$row) {
                http_response_code(404);
                header('Content-Type: text/plain');
                echo 'Estudiante no encontrado';
                exit;
            }
            
            $fotoRel = $row['foto'] ?? '';
            $carnet_identidad = $row['carnet_identidad'] ?? '';
            
            // Ruta absoluta corregida
            $storageBase = dirname(__DIR__, 3) . '/storage/fotos_estudiantes';
            $fotoPath = null;

            // 1. Buscar por ruta en BD
            if (!empty($fotoRel)) {
                $nombreArchivo = basename($fotoRel);
                $fotoPathTmp = $storageBase . '/' . $nombreArchivo;
                if (file_exists($fotoPathTmp) && is_readable($fotoPathTmp)) {
                    $fotoPath = $fotoPathTmp;
                }
            }
            
            // 2. Buscar por carnet_identidad
            if (!$fotoPath && !empty($carnet_identidad)) {
                $exts = ['jpg', 'jpeg', 'png', 'gif', 'bmp'];
                foreach ($exts as $ext) {
                    $tryPath = $storageBase . '/' . $carnet_identidad . '.' . $ext;
                    if (file_exists($tryPath) && is_readable($tryPath)) {
                        $fotoPath = $tryPath;
                        break;
                    }
                }
            }

            // 3. Mostrar placeholder si no se encuentra
            if (!$fotoPath) {
                header('Content-Type: image/svg+xml');
                // Limpiar cualquier output previo
                if (ob_get_level()) ob_clean();
                
                $nombre = mb_strtoupper(
                    mb_substr($row['nombre'] ?? '', 0, 1) . 
                    mb_substr($row['apellidos'] ?? '', 0, 1), 
                    'UTF-8'
                );
                echo '<?xml version="1.0" encoding="UTF-8"?>
                <svg width="200" height="260" xmlns="http://www.w3.org/2000/svg">
                    <rect width="200" height="260" fill="#3498db"/>
                    <text x="100" y="140" dominant-baseline="middle" text-anchor="middle" font-size="80" fill="#fff" font-family="Arial, sans-serif">' . 
                    htmlspecialchars($nombre) . '</text>
                </svg>';
                exit;
            }

            // 4. Servir la imagen encontrada
            if (!file_exists($fotoPath)) {
                throw new Exception("Archivo no existe: $fotoPath");
            }
            
            // Detectar tipo MIME
            $mime = mime_content_type($fotoPath);
            if (!$mime || !in_array($mime, ['image/jpeg', 'image/png', 'image/gif'])) {
                $mime = 'image/jpeg';
            }
            
            // Limpiar buffer de salida
            if (ob_get_level()) ob_clean();
            
            // Headers para imagen
            header('Content-Type: ' . $mime);
            header('Content-Length: ' . filesize($fotoPath));
            header('Cache-Control: max-age=3600, public');
            header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');
            header('Pragma: cache');
            
            // Leer y enviar archivo
            readfile($fotoPath);
            exit;
            
        } catch (Exception $e) {
            // Limpiar buffer en caso de error
            if (ob_get_level()) ob_clean();
            
            error_log("Error en foto() para estudiante $id: " . $e->getMessage());
            http_response_code(500);
            header('Content-Type: text/plain');
            echo 'Error interno del servidor';
            exit;
        }
    }

    public function perfil($id = null) {
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        // CSRF token
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
        }
        $csrf_token = $_SESSION['csrf_token'];

        // Flash helpers
        $flash_set = function($key, $msg) { $_SESSION['flash_' . $key] = $msg; };
        $flash_get = function($key) {
            $k = 'flash_' . $key;
            if (!empty($_SESSION[$k])) {
                $m = $_SESSION[$k];
                unset($_SESSION[$k]);
                return $m;
            }
            return null;
        };

        $msj_ok = $flash_get('success');
        $msj_err = $flash_get('error');

        // Validar ID
        if (!$id || !is_numeric($id)) {
            $this->view('secretaria/perfil/perfil', ['error' => 'No se especificó el estudiante']);
            return;
        }
        $id = (int)$id;

        $db = \Database::getInstance()->getConnection();

        // Procesar POST: cambiar estado
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cambiar_estado') {
            if (empty($_POST['csrf_token']) || !hash_equals((string)$_SESSION['csrf_token'], (string)$_POST['csrf_token'])) {
                $flash_set('error', 'Token CSRF inválido para cambio de estado.');
                header("Location: " . BASE_URL . "/secretaria/estudiantes/perfil/$id");
                exit();
            }
            $nuevo_estado = isset($_POST['nuevo_estado']) ? $_POST['nuevo_estado'] : null;
            $permitidos = array('ACTIVO', 'INACTIVO', 'GRADUADO', 'BAJA');
            if (!in_array($nuevo_estado, $permitidos, true)) {
                if ($nuevo_estado === 'NO ACTIVO') $nuevo_estado = 'INACTIVO';
                else {
                    $flash_set('error', 'Estado no permitido.');
                    header("Location: " . BASE_URL . "/secretaria/estudiantes/perfil/$id");
                    exit();
                }
            }
            $upd = $db->prepare("UPDATE estudiantes SET estado = ? WHERE id = ?");
            $ok = $upd && $upd->execute([$nuevo_estado, $id]);
            if ($ok) {
                $flash_set('success', "Estado actualizado a: $nuevo_estado");
            } else {
                $flash_set('error', 'No se pudo actualizar el estado. Intenta de nuevo.');
            }
            header("Location: " . BASE_URL . "/secretaria/estudiantes/perfil/$id");
            exit();
        }

        // Procesar POST: dar de baja al estudiante
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'dar_baja') {
            if (empty($_POST['csrf_token']) || !hash_equals((string)$_SESSION['csrf_token'], (string)$_POST['csrf_token'])) {
                $flash_set('error', 'Token CSRF inválido para dar de baja.');
                header("Location: " . BASE_URL . "/secretaria/estudiantes/perfil/$id");
                exit();
            }
            
            $motivo_baja = isset($_POST['motivo_baja']) ? trim($_POST['motivo_baja']) : 'ELIMINACIÓN POR SECRETARÍA';
            
            // Ejecutar la baja
            $resultado = $this->darBajaEstudiante($db, $id, $motivo_baja);
            
            if ($resultado['success']) {
                $flash_set('success', "✅ Estudiante dado de baja correctamente. Se ha guardado el historial completo.");
                header("Location: " . BASE_URL . "/secretaria/estudiantes/listado");
                exit();
            } else {
                $flash_set('error', '❌ Error al dar de baja: ' . $resultado['error']);
                header("Location: " . BASE_URL . "/secretaria/estudiantes/perfil/$id");
                exit();
            }
        }

        // Leer estudiante + dirección + especialidad
        $sql = "SELECT e.id, e.nombre, e.apellidos, e.carnet_identidad, e.fecha_nacimiento, YEAR(CURDATE())-YEAR(e.fecha_nacimiento) AS edad, e.sexo, e.telefono, e.foto, e.grado, e.estado, d.calle, d.numero, d.entrecalles, d.barrio, d.municipio, d.provincia, esp.id AS especialidad_id, esp.nombre AS especialidad, COALESCE(esp.activo,1) AS esp_activo FROM estudiantes e LEFT JOIN direcciones d ON e.direccion_id = d.id LEFT JOIN especialidades esp ON e.especialidad_id = esp.id WHERE e.id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        $est = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$est) {
            $this->view('secretaria/perfil/perfil', ['error' => 'Estudiante no encontrado']);
            return;
        }

        $grado_actual = isset($est['grado']) ? (int)$est['grado'] : 0;
        $est['edad'] = isset($est['edad']) ? (int)$est['edad'] : null;
        
        // CORREGIDO: Usar la ruta del endpoint de foto en lugar de verificar archivo directamente
        $fotoURL = BASE_URL . '/secretaria/estudiantes/foto/' . $id;

        $nombre = trim(isset($est['nombre']) ? $est['nombre'] : '');
        $apellidos = trim(isset($est['apellidos']) ? $est['apellidos'] : '');
        $ini = '';
        if ($nombre !== '' || $apellidos !== '') {
            $ini = mb_strtoupper(mb_substr($nombre, 0, 1) . mb_substr($apellidos, 0, 1), 'UTF-8');
        }
        $maxGrado = ($grado_actual === 0) ? 3 : $grado_actual;

        // Obtener representantes
        $padre = null;
        $madre = null;
        $qr = $db->prepare("SELECT r.id, r.nombre, r.parentesco, r.ocupacion, r.telefono, r.centro_trabajo FROM representantes r JOIN estudiante_representante er ON er.representante_id = r.id WHERE er.estudiante_id = ?");
        $qr->execute([$id]);
        while ($r = $qr->fetch(\PDO::FETCH_ASSOC)) {
            $par = strtoupper(trim(isset($r['parentesco']) ? $r['parentesco'] : ''));
            if ($par === 'PADRE') $padre = $r;
            elseif ($par === 'MADRE') $madre = $r;
            else {
                if (!$padre) $padre = $padre ? $padre : $r;
                elseif (!$madre) $madre = $madre ? $madre : $r;
            }
        }

        // Lógica de certificación según notas de 3er año
        $puedeCertificar = false;
        if ($grado_actual == 3 || $grado_actual == 0) {
            $verif = $db->prepare("SELECT nota FROM notas WHERE estudiante_id = ? AND grado = 3");
            $verif->execute([$id]);
            $aprobado = true;
            $tieneNotas = false;
            while ($n = $verif->fetch(\PDO::FETCH_ASSOC)) {
                $tieneNotas = true;
                if ((int)$n['nota'] < 60) {
                    $aprobado = false;
                    break;
                }
            }
            $puedeCertificar = ($tieneNotas && $aprobado);
        }

        $estado_actual = strtoupper(trim(isset($est['estado']) ? $est['estado'] : ''));
        $esActivo = ($estado_actual === 'ACTIVO' || $estado_actual === 'ACTIVO ');
        $boton_text = $esActivo ? 'Marcar como INACTIVO' : 'Marcar como ACTIVO';
        $boton_class = $esActivo ? 'btn-warning-custom' : 'btn-success-custom';
        $especialidad_activa = ((int)(isset($est['esp_activo']) ? $est['esp_activo'] : 1) === 1);
        $especialidad_id = isset($est['especialidad_id']) ? (int)$est['especialidad_id'] : 0;

        // Notas por grado y asignatura
        $notas_por_grado = [];
        for ($grado = 1; $grado <= $maxGrado; $grado++) {
            $sqlNotas = "SELECT a.nombre, COALESCE(n.nota, '') AS nota FROM asignaturas a LEFT JOIN notas n ON a.id = n.asignatura_id AND n.estudiante_id = ? AND n.grado = ? WHERE a.grado = ? AND a.especialidad_id = ? ORDER BY a.nombre";
            $stmtNotas = $db->prepare($sqlNotas);
            $stmtNotas->execute([$id, $grado, $grado, $especialidad_id]);
            $notas = [];
            while ($n = $stmtNotas->fetch(\PDO::FETCH_ASSOC)) {
                $notas[] = $n;
            }
            $notas_por_grado[$grado] = $notas;
        }

        $this->view('secretaria/perfil/perfil', [
            'est' => $est,
            'padre' => $padre,
            'madre' => $madre,
            'fotoURL' => $fotoURL,
            'ini' => $ini,
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'grado_actual' => $grado_actual,
            'maxGrado' => $maxGrado,
            'estado_actual' => $estado_actual,
            'esActivo' => $esActivo,
            'boton_text' => $boton_text,
            'boton_class' => $boton_class,
            'especialidad_activa' => $especialidad_activa,
            'especialidad_id' => $especialidad_id,
            'notas_por_grado' => $notas_por_grado,
            'puedeCertificar' => $puedeCertificar,
            'csrf_token' => $csrf_token,
            'msj_ok' => $msj_ok,
            'msj_err' => $msj_err,
            'id' => $id,
            'error' => null
        ]);
    }

    public function listado() {
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        $db = \Database::getInstance()->getConnection();
        $especialidades = [];
        $stmtEsp = $db->query("SELECT id, nombre, COALESCE(activo,1) AS activo FROM especialidades ORDER BY nombre");
        if ($stmtEsp) {
            while ($e = $stmtEsp->fetch(\PDO::FETCH_ASSOC)) {
                $especialidades[] = $e;
            }
        }

        // Parámetros de búsqueda y filtro
        $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
        $especialidad_id = isset($_GET['especialidad']) && $_GET['especialidad'] !== '' ? (int)$_GET['especialidad'] : null;
        $grado_raw = isset($_GET['grado']) ? $_GET['grado'] : null;
        $grado_int = null;
        $estudiantes = [];
        $total_estudiantes = 0;
        $gradoTexto = '';
        $mostrarResultados = false;
        $error = '';

        // Construir consulta según el tipo de búsqueda
        if (!empty($busqueda)) {
            $mostrarResultados = true;
            $sql = "SELECT e.id, e.nombre, e.apellidos, e.carnet_identidad, e.grado, e.estado, esp.nombre AS especialidad_nombre, COALESCE(esp.activo,1) AS esp_activo FROM estudiantes e LEFT JOIN especialidades esp ON e.especialidad_id = esp.id WHERE (e.nombre LIKE :search1 OR e.apellidos LIKE :search2 OR e.carnet_identidad LIKE :search3) ORDER BY e.apellidos, e.nombre";
            $stmt = $db->prepare($sql);
            $search_term = "%$busqueda%";
            $stmt->execute([':search1' => $search_term, ':search2' => $search_term, ':search3' => $search_term]);
            $estudiantes = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            $total_estudiantes = count($estudiantes);
        } elseif ($especialidad_id !== null && $grado_raw !== null) {
            $mostrarResultados = true;
            if ($grado_raw === '-1') { $grado_int = -1; $gradoTexto = 'No activos'; }
            elseif ($grado_raw === '0') { $grado_int = 0; $gradoTexto = 'Graduado'; }
            elseif (in_array($grado_raw, ['1','2','3'], true)) { $grado_int = (int)$grado_raw; $gradoTexto = $grado_int . 'º año'; }
            else { $error = 'Parámetros inválidos'; }

            if (!$error) {
                if ($grado_int === -1) {
                    $sql = "SELECT e.id, e.nombre, e.apellidos, e.carnet_identidad, e.grado, e.estado, esp.nombre AS especialidad_nombre, COALESCE(esp.activo,1) AS esp_activo FROM estudiantes e LEFT JOIN especialidades esp ON e.especialidad_id = esp.id WHERE e.especialidad_id = :espid AND (e.estado IS NULL OR e.estado <> 'ACTIVO') ORDER BY e.apellidos, e.nombre";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([':espid' => $especialidad_id]);
                } elseif ($grado_int === 0) {
                    $sql = "SELECT e.id, e.nombre, e.apellidos, e.carnet_identidad, e.grado, e.estado, esp.nombre AS especialidad_nombre, COALESCE(esp.activo,1) AS esp_activo FROM estudiantes e LEFT JOIN especialidades esp ON e.especialidad_id = esp.id WHERE e.especialidad_id = :espid AND e.grado = 0 ORDER BY e.apellidos, e.nombre";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([':espid' => $especialidad_id]);
                } else {
                    $sql = "SELECT e.id, e.nombre, e.apellidos, e.carnet_identidad, e.grado, e.estado, esp.nombre AS especialidad_nombre, COALESCE(esp.activo,1) AS esp_activo FROM estudiantes e LEFT JOIN especialidades esp ON e.especialidad_id = esp.id WHERE e.especialidad_id = :espid AND e.grado = :grado AND e.estado = 'ACTIVO' ORDER BY e.apellidos, e.nombre";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([':espid' => $especialidad_id, ':grado' => $grado_int]);
                }
                $estudiantes = $stmt->fetchAll(\PDO::FETCH_ASSOC);
                $total_estudiantes = count($estudiantes);
            }
        }

        // Mensaje de eliminado
        $eliminado = isset($_GET['eliminado']) && $_GET['eliminado'] == '1';

        $this->view('secretaria/estudiantes/listado', [
            'especialidades' => $especialidades,
            'estudiantes' => $estudiantes,
            'total_estudiantes' => $total_estudiantes,
            'busqueda' => $busqueda,
            'especialidad_id' => $especialidad_id,
            'grado_raw' => $grado_raw,
            'grado_int' => $grado_int,
            'gradoTexto' => $gradoTexto,
            'mostrarResultados' => $mostrarResultados,
            'eliminado' => $eliminado,
            'error' => $error,
        ]);
    }

    public function bajas() {
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        // Flash helpers
        $flash_set = function($key, $msg) { $_SESSION['flash_' . $key] = $msg; };
        $flash_get = function($key) {
            $k = 'flash_' . $key;
            if (!empty($_SESSION[$k])) {
                $m = $_SESSION[$k];
                unset($_SESSION[$k]);
                return $m;
            }
            return null;
        };

        $msj_ok = $flash_get('success');
        $msj_err = $flash_get('error');

        $db = \Database::getInstance()->getConnection();

        // Verificar si existen las tablas de bajas
        $tablas_existen = true;
        $tablas_verificar = ['estudiantes_bajas', 'notas_bajas', 'representantes_bajas'];

        foreach ($tablas_verificar as $tabla) {
            try {
                $result = $db->query("SHOW TABLES LIKE '$tabla'");
                if ($result->rowCount() == 0) {
                    $tablas_existen = false;
                    break;
                }
            } catch (Exception $e) {
                $tablas_existen = false;
                break;
            }
        }

        // Obtener especialidades para el filtro (TODAS, incluyendo deshabilitadas)
        $especialidades = [];
        try {
            $sql_esp = "SELECT id, nombre, activo FROM especialidades ORDER BY nombre";
            $stmt_esp = $db->query($sql_esp);
            if ($stmt_esp) {
                while ($row = $stmt_esp->fetch(\PDO::FETCH_ASSOC)) {
                    $nombre_especialidad = $row['nombre'];
                    if (!$row['activo']) {
                        $nombre_especialidad .= " (Deshabilitada)";
                    }
                    $especialidades[$row['id']] = $nombre_especialidad;
                }
            }
        } catch (Exception $e) {
            error_log("Error al cargar especialidades: " . $e->getMessage());
        }

        // Procesar filtros - INICIALIZAR TODAS LAS VARIABLES
        $filtro_especialidad = isset($_GET['especialidad']) ? (int)$_GET['especialidad'] : '';
        $filtro_anio = isset($_GET['anio']) ? (int)$_GET['anio'] : '';
        $filtro_busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
        $filtro_grado = isset($_GET['grado_baja']) ? $_GET['grado_baja'] : '';
        $filtro_fecha_desde = isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : '';
        $filtro_fecha_hasta = isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : '';
        $filtro_usuario = isset($_GET['usuario_baja']) ? trim($_GET['usuario_baja']) : '';
        $filtro_motivo = isset($_GET['motivo_baja']) ? trim($_GET['motivo_baja']) : '';

        // Determinar si hay algún filtro activo
        $hay_filtros = !empty($filtro_especialidad) || !empty($filtro_anio) || 
                       !empty($filtro_busqueda) || !empty($filtro_grado) ||
                       !empty($filtro_fecha_desde) || !empty($filtro_fecha_hasta) ||
                       !empty($filtro_usuario) || !empty($filtro_motivo);

        // Construir consulta con filtros
        $where_conditions = [];
        $params = [];

        if (!empty($filtro_especialidad)) {
            $where_conditions[] = "eb.especialidad_id = ?";
            $params[] = $filtro_especialidad;
        }

        if (!empty($filtro_anio)) {
            $where_conditions[] = "YEAR(eb.fecha_baja) = ?";
            $params[] = $filtro_anio;
        }

        if (!empty($filtro_busqueda)) {
            $where_conditions[] = "(eb.nombre LIKE ? OR eb.apellidos LIKE ? OR eb.carnet_identidad LIKE ?)";
            $params[] = "%$filtro_busqueda%";
            $params[] = "%$filtro_busqueda%";
            $params[] = "%$filtro_busqueda%";
        }

        if (!empty($filtro_grado)) {
            $where_conditions[] = "eb.grado = ?";
            $params[] = $filtro_grado;
        }

        if (!empty($filtro_fecha_desde)) {
            $where_conditions[] = "DATE(eb.fecha_baja) >= ?";
            $params[] = $filtro_fecha_desde;
        }

        if (!empty($filtro_fecha_hasta)) {
            $where_conditions[] = "DATE(eb.fecha_baja) <= ?";
            $params[] = $filtro_fecha_hasta;
        }

        if (!empty($filtro_usuario)) {
            $where_conditions[] = "eb.usuario_baja LIKE ?";
            $params[] = "%$filtro_usuario%";
        }

        if (!empty($filtro_motivo)) {
            $where_conditions[] = "eb.motivo_baja = ?";
            $params[] = $filtro_motivo;
        }

        $where_sql = '';
        if (!empty($where_conditions)) {
            $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
        }

        // Obtener estudiantes dados de baja - SOLO si hay filtros
        $bajas = [];
        if ($tablas_existen && $hay_filtros) {
            try {
                // Verificar si la tabla tiene la columna especialidad_nombre
                $check_table = $db->query("SHOW COLUMNS FROM estudiantes_bajas LIKE 'especialidad_nombre'");
                $tiene_nombre_especialidad = ($check_table->rowCount() > 0);
                
                if ($tiene_nombre_especialidad) {
                    // Si la tabla tiene la columna especialidad_nombre, usamos esa
                    $sql = "SELECT eb.*, 
                                   (SELECT COUNT(*) FROM notas_bajas nb WHERE nb.estudiante_baja_id = eb.id) as total_notas,
                                   (SELECT COUNT(*) FROM representantes_bajas rb WHERE rb.estudiante_baja_id = eb.id) as total_representantes
                            FROM estudiantes_bajas eb
                            $where_sql
                            ORDER BY eb.fecha_baja DESC";
                } else {
                    // Si no tiene la columna, hacemos JOIN con la tabla especialidades
                    $sql = "SELECT eb.*, 
                                   esp.nombre as especialidad_nombre,
                                   (SELECT COUNT(*) FROM notas_bajas nb WHERE nb.estudiante_baja_id = eb.id) as total_notas,
                                   (SELECT COUNT(*) FROM representantes_bajas rb WHERE rb.estudiante_baja_id = eb.id) as total_representantes
                            FROM estudiantes_bajas eb
                            LEFT JOIN especialidades esp ON eb.especialidad_id = esp.id
                            $where_sql
                            ORDER BY eb.fecha_baja DESC";
                }

                $stmt = $db->prepare($sql);
                if (!empty($params)) {
                    $stmt->execute($params);
                } else {
                    $stmt->execute();
                }
                
                $bajas = $stmt->fetchAll(\PDO::FETCH_ASSOC);
                
            } catch (Exception $e) {
                error_log("Error al cargar bajas: " . $e->getMessage());
                $msj_err = "Error al cargar el historial de bajas";
            }
        }

        // Obtener años disponibles para filtro
        $anios = [];
        if ($tablas_existen) {
            try {
                $sql_anios = "SELECT DISTINCT YEAR(fecha_baja) as anio FROM estudiantes_bajas ORDER BY anio DESC";
                $stmt_anios = $db->query($sql_anios);
                if ($stmt_anios) {
                    while ($row = $stmt_anios->fetch(\PDO::FETCH_ASSOC)) {
                        $anios[] = $row['anio'];
                    }
                }
            } catch (Exception $e) {
                error_log("Error al cargar años: " . $e->getMessage());
            }
        }

        // Cargar la vista
        $this->view('secretaria/bajas/historial', [
            'tablas_existen' => $tablas_existen,
            'especialidades' => $especialidades,
            'anios' => $anios,
            'bajas' => $bajas,
            'filtro_especialidad' => $filtro_especialidad,
            'filtro_anio' => $filtro_anio,
            'filtro_busqueda' => $filtro_busqueda,
            'filtro_grado' => $filtro_grado,
            'filtro_fecha_desde' => $filtro_fecha_desde,
            'filtro_fecha_hasta' => $filtro_fecha_hasta,
            'filtro_usuario' => $filtro_usuario,
            'filtro_motivo' => $filtro_motivo,
            'hay_filtros' => $hay_filtros,
            'msj_ok' => $msj_ok,
            'msj_err' => $msj_err
        ]);
    }

    public function detallesBaja($id = null) {
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            http_response_code(403);
            echo "Acceso denegado";
            exit();
        }

        if (!$id || !is_numeric($id)) {
            http_response_code(400);
            echo "ID inválido";
            exit();
        }

        $id = (int)$id;
        $db = \Database::getInstance()->getConnection();

        try {
            // Obtener datos completos del estudiante dado de baja
            $sql = "SELECT eb.*, 
                           esp.nombre as especialidad_nombre
                    FROM estudiantes_bajas eb 
                    LEFT JOIN especialidades esp ON eb.especialidad_id = esp.id 
                    WHERE eb.id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$id]);
            $estudiante = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$estudiante) {
                http_response_code(404);
                echo "Estudiante no encontrado en el historial de bajas";
                exit();
            }

            // Obtener representantes del estudiante dado de baja
            $sql_rep = "SELECT * FROM representantes_bajas WHERE estudiante_baja_id = ? ORDER BY parentesco";
            $stmt_rep = $db->prepare($sql_rep);
            $stmt_rep->execute([$id]);
            $representantes = $stmt_rep->fetchAll(\PDO::FETCH_ASSOC);

            // Obtener notas del estudiante dado de baja
            $sql_notas = "SELECT * FROM notas_bajas WHERE estudiante_baja_id = ? ORDER BY grado, asignatura_nombre";
            $stmt_notas = $db->prepare($sql_notas);
            $stmt_notas->execute([$id]);
            $notas = $stmt_notas->fetchAll(\PDO::FETCH_ASSOC);

            // Organizar notas por grado
            $notas_por_grado = [];
            foreach ($notas as $nota) {
                $grado = $nota['grado'];
                if (!isset($notas_por_grado[$grado])) {
                    $notas_por_grado[$grado] = [];
                }
                $notas_por_grado[$grado][] = $nota;
            }

            // Mostrar la vista de detalles (solo el contenido del modal)
            echo $this->renderDetallesBaja($estudiante, $representantes, $notas_por_grado);

        } catch (Exception $e) {
            error_log("Error al cargar detalles de baja: " . $e->getMessage());
            http_response_code(500);
            echo "Error al cargar los detalles del estudiante";
        }
    }

    private function renderDetallesBaja($estudiante, $representantes, $notas_por_grado) {
        ob_start();
        ?>
        <div class="row">
            <!-- Información Personal -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-user me-2"></i>Información Personal</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Nombre completo:</th>
                                <td><?= htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellidos']) ?></td>
                            </tr>
                            <tr>
                                <th>Carnet identidad:</th>
                                <td><?= htmlspecialchars($estudiante['carnet_identidad']) ?></td>
                            </tr>
                            <tr>
                                <th>Fecha nacimiento:</th>
                                <td><?= date('d/m/Y', strtotime($estudiante['fecha_nacimiento'])) ?></td>
                            </tr>
                            <tr>
                                <th>Sexo:</th>
                                <td><?= htmlspecialchars($estudiante['sexo']) ?></td>
                            </tr>
                            <tr>
                                <th>Teléfono:</th>
                                <td><?= htmlspecialchars($estudiante['telefono'] ?? 'No registrado') ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Información Académica -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Información Académica</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Especialidad:</th>
                                <td><?= htmlspecialchars($estudiante['especialidad_nombre'] ?? $estudiante['especialidad_id']) ?></td>
                            </tr>
                            <tr>
                                <th>Grado:</th>
                                <td>
                                    <?php if ($estudiante['grado'] == 0): ?>
                                        <span class="badge bg-success">Graduado</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary"><?= $estudiante['grado'] ?>° año</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Fecha de baja:</th>
                                <td><?= date('d/m/Y H:i', strtotime($estudiante['fecha_baja'])) ?></td>
                            </tr>
                            <tr>
                                <th>Motivo de baja:</th>
                                <td><?= htmlspecialchars($estudiante['motivo_baja']) ?></td>
                            </tr>
                            <tr>
                                <th>Usuario que dio de baja:</th>
                                <td><?= htmlspecialchars($estudiante['usuario_baja']) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dirección -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-home me-2"></i>Dirección</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0"><?= htmlspecialchars($estudiante['direccion_completa'] ?? 'Dirección no registrada') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Representantes -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="fas fa-users me-2"></i>Representantes (<?= count($representantes) ?>)</h6>
                    </div>
                    <div class="card-body">
                        <?php if (empty($representantes)): ?>
                            <p class="text-muted mb-0">No se registraron representantes para este estudiante.</p>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($representantes as $rep): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <h6 class="mb-2">
                                                <i class="fas fa-user me-1"></i>
                                                <?= htmlspecialchars($rep['nombre']) ?>
                                                <span class="badge bg-secondary ms-2"><?= htmlspecialchars($rep['parentesco']) ?></span>
                                            </h6>
                                            <table class="table table-sm table-borderless mb-0">
                                                <?php if (!empty($rep['ocupacion'])): ?>
                                                    <tr>
                                                        <td width="30%"><small>Ocupación:</small></td>
                                                        <td><small><?= htmlspecialchars($rep['ocupacion']) ?></small></td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php if (!empty($rep['telefono'])): ?>
                                                    <tr>
                                                        <td><small>Teléfono:</small></td>
                                                        <td><small><?= htmlspecialchars($rep['telefono']) ?></small></td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php if (!empty($rep['centro_trabajo'])): ?>
                                                    <tr>
                                                        <td><small>Centro trabajo:</small></td>
                                                        <td><small><?= htmlspecialchars($rep['centro_trabajo']) ?></small></td>
                                                    </tr>
                                                <?php endif; ?>
                                            </table>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notas por Grado -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Historial de Notas</h6>
                    </div>
                    <div class="card-body">
                        <?php if (empty($notas_por_grado)): ?>
                            <p class="text-muted mb-0">No se registraron notas para este estudiante.</p>
                        <?php else: ?>
                            <?php foreach ($notas_por_grado as $grado => $notas_grado): ?>
                                <div class="mb-4">
                                    <h6 class="border-bottom pb-2">
                                        <span class="badge bg-primary"><?= $grado ?>° Año</span>
                                        <small class="text-muted ms-2">(<?= count($notas_grado) ?> asignaturas)</small>
                                    </h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Asignatura</th>
                                                    <th width="100" class="text-center">Nota</th>
                                                    <th width="100" class="text-center">Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($notas_grado as $nota): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($nota['asignatura_nombre']) ?></td>
                                                        <td class="text-center">
                                                            <strong><?= number_format($nota['nota'], 2) ?></strong>
                                                        </td>
                                                        <td class="text-center">
                                                            <?php if ($nota['nota'] >= 60): ?>
                                                                <span class="badge bg-success">Aprobado</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-danger">Reprobado</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    private function darBajaEstudiante($db, $estudiante_id, $motivo_baja) {
        $db->beginTransaction();

        try {
            error_log("=== INICIANDO PROCESO DE BAJA PARA ESTUDIANTE ID: $estudiante_id ===");

            // 1. Obtener datos completos del estudiante
            $sqlEst = "SELECT e.*, d.calle, d.numero, d.entrecalles, d.barrio, d.municipio, d.provincia, 
                            esp.nombre AS especialidad_nombre 
                    FROM estudiantes e 
                    LEFT JOIN direcciones d ON e.direccion_id = d.id 
                    LEFT JOIN especialidades esp ON e.especialidad_id = esp.id 
                    WHERE e.id = ?";
            $stmtEst = $db->prepare($sqlEst);
            $stmtEst->execute([$estudiante_id]);
            $estudiante = $stmtEst->fetch(\PDO::FETCH_ASSOC);

            if (!$estudiante) {
                throw new Exception("Estudiante no encontrado");
            }

            // 2. Insertar en estudiantes_bajas
            $sqlBaja = "INSERT INTO estudiantes_bajas 
                        (estudiante_id_original, nombre, apellidos, carnet_identidad, fecha_nacimiento, 
                        sexo, telefono, direccion_completa, especialidad_id, especialidad_nombre, 
                        grado, estado, foto, fecha_baja, motivo_baja, usuario_baja) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)";
            
            $direccion_completa = $this->formatearDireccion($estudiante);
            $usuario_baja = $_SESSION['user'] ?? 'Sistema';

            $stmtBaja = $db->prepare($sqlBaja);
            $stmtBaja->execute([
                $estudiante_id,
                $estudiante['nombre'],
                $estudiante['apellidos'],
                $estudiante['carnet_identidad'],
                $estudiante['fecha_nacimiento'],
                $estudiante['sexo'],
                $estudiante['telefono'],
                $direccion_completa,
                $estudiante['especialidad_id'],
                $estudiante['especialidad_nombre'],
                $estudiante['grado'],
                'BAJA',
                $estudiante['foto'],
                $motivo_baja,
                $usuario_baja
            ]);

            $estudiante_baja_id = $db->lastInsertId();
            error_log("✅ Estudiante movido a bajas - ID: $estudiante_baja_id");

            // 3. Mover representantes a representantes_bajas
            $sqlRep = "SELECT r.* 
                    FROM representantes r 
                    JOIN estudiante_representante er ON r.id = er.representante_id 
                    WHERE er.estudiante_id = ?";
            $stmtRep = $db->prepare($sqlRep);
            $stmtRep->execute([$estudiante_id]);
            $representantes = $stmtRep->fetchAll(\PDO::FETCH_ASSOC);

            $sqlRepBaja = "INSERT INTO representantes_bajas 
                        (estudiante_baja_id, nombre, parentesco, ocupacion, telefono, centro_trabajo) 
                        VALUES (?, ?, ?, ?, ?, ?)";

            foreach ($representantes as $rep) {
                $stmtRepBaja = $db->prepare($sqlRepBaja);
                $stmtRepBaja->execute([
                    $estudiante_baja_id,
                    $rep['nombre'],
                    $rep['parentesco'],
                    $rep['ocupacion'],
                    $rep['telefono'],
                    $rep['centro_trabajo']
                ]);
                error_log("✅ Representante movido a bajas: " . $rep['nombre']);
            }

            // 4. Mover notas a notas_bajas
            $sqlNotas = "SELECT n.*, a.nombre AS asignatura_nombre 
                        FROM notas n 
                        JOIN asignaturas a ON n.asignatura_id = a.id 
                        WHERE n.estudiante_id = ?";
            $stmtNotas = $db->prepare($sqlNotas);
            $stmtNotas->execute([$estudiante_id]);
            $notas = $stmtNotas->fetchAll(\PDO::FETCH_ASSOC);

            $sqlNotasBaja = "INSERT INTO notas_bajas 
                            (estudiante_baja_id, asignatura_id, asignatura_nombre, grado, nota, fecha_registro_original) 
                            VALUES (?, ?, ?, ?, ?, ?)";

            foreach ($notas as $nota) {
                $stmtNotasBaja = $db->prepare($sqlNotasBaja);
                $stmtNotasBaja->execute([
                    $estudiante_baja_id,
                    $nota['asignatura_id'],
                    $nota['asignatura_nombre'],
                    $nota['grado'],
                    $nota['nota'],
                    $nota['fecha_registro']
                ]);
                error_log("✅ Nota movida a bajas - Asignatura: " . $nota['asignatura_nombre']);
            }

            // 5. Eliminar datos originales (en orden correcto por restricciones de FK)
            // Primero eliminar relaciones estudiante_representante
            $sqlDelRel = "DELETE FROM estudiante_representante WHERE estudiante_id = ?";
            $stmtDelRel = $db->prepare($sqlDelRel);
            $stmtDelRel->execute([$estudiante_id]);
            error_log("✅ Relaciones estudiante-representante eliminadas");

            // Eliminar notas
            $sqlDelNotas = "DELETE FROM notas WHERE estudiante_id = ?";
            $stmtDelNotas = $db->prepare($sqlDelNotas);
            $stmtDelNotas->execute([$estudiante_id]);
            error_log("✅ Notas eliminadas");

            // Eliminar estudiante
            $sqlDelEst = "DELETE FROM estudiantes WHERE id = ?";
            $stmtDelEst = $db->prepare($sqlDelEst);
            $stmtDelEst->execute([$estudiante_id]);
            error_log("✅ Estudiante eliminado de tabla principal");

            // Eliminar representantes (solo si no están asociados a otros estudiantes)
            foreach ($representantes as $rep) {
                $sqlCheckRep = "SELECT COUNT(*) as count FROM estudiante_representante WHERE representante_id = ?";
                $stmtCheck = $db->prepare($sqlCheckRep);
                $stmtCheck->execute([$rep['id']]);
                $count = $stmtCheck->fetch(\PDO::FETCH_ASSOC)['count'];
                
                if ($count == 0) {
                    $sqlDelRep = "DELETE FROM representantes WHERE id = ?";
                    $stmtDelRep = $db->prepare($sqlDelRep);
                    $stmtDelRep->execute([$rep['id']]);
                    error_log("✅ Representante eliminado: " . $rep['nombre']);
                } else {
                    error_log("ℹ️ Representante mantiene otras relaciones: " . $rep['nombre']);
                }
            }

            // Eliminar dirección (solo si no está asociada a otros estudiantes)
            if ($estudiante['direccion_id']) {
                $sqlCheckDir = "SELECT COUNT(*) as count FROM estudiantes WHERE direccion_id = ?";
                $stmtCheckDir = $db->prepare($sqlCheckDir);
                $stmtCheckDir->execute([$estudiante['direccion_id']]);
                $countDir = $stmtCheckDir->fetch(\PDO::FETCH_ASSOC)['count'];
                
                if ($countDir == 0) {
                    $sqlDelDir = "DELETE FROM direcciones WHERE id = ?";
                    $stmtDelDir = $db->prepare($sqlDelDir);
                    $stmtDelDir->execute([$estudiante['direccion_id']]);
                    error_log("✅ Dirección eliminada");
                } else {
                    error_log("ℹ️ Dirección mantiene otras relaciones");
                }
            }

            // 6. Registrar log
            $this->registrarLogBaja($db, $estudiante, $motivo_baja);

            // 7. Commit
            $db->commit();
            error_log("✅ PROCESO DE BAJA COMPLETADO EXITOSAMENTE");

            return [
                'success' => true,
                'message' => 'Estudiante dado de baja correctamente'
            ];

        } catch (Exception $e) {
            $db->rollBack();
            error_log("❌ ERROR EN PROCESO DE BAJA: " . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    private function formatearDireccion($estudiante) {
        $partes = [];
        if (!empty($estudiante['calle'])) $partes[] = $estudiante['calle'];
        if (!empty($estudiante['numero'])) $partes[] = 'No. ' . $estudiante['numero'];
        if (!empty($estudiante['entrecalles'])) $partes[] = 'e/ ' . $estudiante['entrecalles'];
        if (!empty($estudiante['barrio'])) $partes[] = $estudiante['barrio'];
        if (!empty($estudiante['municipio'])) $partes[] = $estudiante['municipio'];
        if (!empty($estudiante['provincia'])) $partes[] = $estudiante['provincia'];
        
        return implode(', ', $partes);
    }

    private function registrarLogBaja($db, $estudiante, $motivo_baja) {
        try {
            if (isset($_SESSION['user']) && isset($_SESSION['rol'])) {
                $usuario = $_SESSION['user'];
                $rol = $_SESSION['rol'];
                $accion = "Dar de baja estudiante";
                $desc = sprintf(
                    "Baja de estudiante: %s %s (CI: %s). Especialidad: %s. Grado: %s. Motivo: %s",
                    $estudiante['nombre'],
                    $estudiante['apellidos'],
                    $estudiante['carnet_identidad'],
                    $estudiante['especialidad_nombre'],
                    $estudiante['grado'],
                    $motivo_baja
                );

                $sql = "INSERT INTO log_operaciones (usuario, rol, accion, descripcion) VALUES (?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                if ($stmt !== false) {
                    $stmt->execute([$usuario, $rol, $accion, $desc]);
                }
            }
        } catch (Exception $e) {
            error_log("Error al registrar log de baja: " . $e->getMessage());
        }
    }

    private $provincias_municipios = [
        'Pinar del Río' => ['Consolación del Sur', 'Guane', 'La Palma', 'Los Palacios', 'Mantua', 'Minas de Matahambre', 'Pinar del Río', 'San Juan y Martínez', 'San Luis', 'Sandino', 'Viñales'],
        'Artemisa' => ['Alquízar', 'Artemisa', 'Bauta', 'Caimito', 'Guanajay', 'Güira de Melena', 'Mariel', 'San Antonio de los Baños', 'Bahía Honda', 'Candelaria', 'San Cristóbal'],
        'La Habana' => ['Arroyo Naranjo', 'Boyeros', 'Centro Habana', 'Cerro', 'Cotorro', 'Diez de Octubre', 'Guanabacoa', 'La Habana del Este', 'La Habana Vieja', 'La Lisa', 'Marianao', 'Playa', 'Plaza de la Revolución', 'Regla', 'San Miguel del Padrón'],
        'Mayabeque' => ['Batabanó', 'Bejucal', 'Güines', 'Jaruco', 'Madruga', 'Melena del Sur', 'Nueva Paz', 'Quivicán', 'San José de las Lajas', 'San Nicolás', 'Santa Cruz del Norte'],
        'Matanzas' => ['Calimete', 'Cárdenas', 'Ciénaga de Zapata', 'Colón', 'Jagüey Grande', 'Jovellanos', 'Limonar', 'Los Arabos', 'Martí', 'Matanzas', 'Pedro Betancourt', 'Perico', 'Unión de Reyes'],
        'Cienfuegos' => ['Abreus', 'Aguada de Pasajeros', 'Cienfuegos', 'Cruces', 'Cumanayagua', 'Palmira', 'Rodas', 'Santa Isabel de las Lajas'],
        'Villa Clara' => ['Caibarién', 'Camajuaní', 'Cifuentes', 'Corralillo', 'Encrucijada', 'Manicaragua', 'Placetas', 'Quemado de Güines', 'Ranchuelo', 'Remedios', 'Sagua la Grande', 'Santa Clara', 'Santo Domingo'],
        'Sancti Spíritus' => ['Cabaiguán', 'Fomento', 'Jatibonico', 'La Sierpe', 'Sancti Spíritus', 'Taguasco', 'Trinidad', 'Yaguajay'],
        'Ciego de Ávila' => ['Baraguá', 'Bolivia', 'Chambas', 'Ciego de Ávila', 'Ciro Redondo', 'Florencia', 'Majagua', 'Morón', 'Primero de Enero', 'Venezuela'],
        'Camagüey' => ['Camagüey', 'Carlos M. de Céspedes', 'Esmeralda', 'Florida', 'Guáimaro', 'Jimaguayú', 'Minas', 'Najasa', 'Nuevitas', 'Santa Cruz del Sur', 'Sibanicú', 'Sierra de Cubitas', 'Vertientes'],
        'Las Tunas' => ['Amancio', 'Colombia', 'Jesús Menéndez', 'Jobabo', 'Las Tunas', 'Majibacoa', 'Manatí', 'Puerto Padre'],
        'Holguín' => ['Antilla', 'Báguanos', 'Banes', 'Cacocum', 'Calixto García', 'Cueto', 'Frank País', 'Gibara', 'Holguín', 'Mayarí', 'Moa', 'Rafael Freyre', 'Sagua de Tánamo', 'Urbano Noris'],
        'Granma' => ['Bartolomé Masó', 'Bayamo', 'Buey Arriba', 'Campechuela', 'Cauto Cristo', 'Guisa', 'Jiguaní', 'Manzanillo', 'Media Luna', 'Niquero', 'Pilón', 'Río Cauto', 'Yara'],
        'Santiago de Cuba' => ['Contramaestre', 'Guamá', 'Mella', 'Palma Soriano', 'San Luis', 'Santiago de Cuba', 'Segundo Frente', 'Songo-La Maya', 'Tercer Frente'],
        'Guantánamo' => ['Baracoa', 'Caimanera', 'El Salvador', 'Guantánamo', 'Imías', 'Maisí', 'Manuel Tames', 'Niceto Pérez', 'San Antonio del Sur', 'Yateras'],
        'Isla de la Juventud' => ['Isla de la Juventud']
    ];

    public function matricular() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        // Valores por defecto
        $vals = [
            'nombre' => '', 'apellidos' => '', 'ci' => '', 'fecha_nacimiento' => '',
            'sexo' => '', 'calle' => '', 'numero' => '', 'entrecalles' => '',
            'barrio' => '', 'municipio' => '', 'provincia' => '', 'telefono' => '',
            'padre_nombre' => '', 'padre_ocupacion' => '', 'padre_telefono' => '', 'padre_centro_trabajo' => '',
            'madre_nombre' => '', 'madre_ocupacion' => '', 'madre_telefono' => '', 'madre_centro_trabajo' => '',
            'especialidad' => '', 'grado' => 1
        ];
        
        $errores = [];
        $mensajes = [];
        $matricula_exitosa = false;
        $estudiante_matriculado = null;

        // Cargar especialidades habilitadas desde la base de datos
        $especialidades_habilitadas = [];
        $especialidades = [];
        
        try {
            $db = \Database::getInstance()->getConnection();

            // Cargar especialidades habilitadas (solo las activas)
            $stmt = $db->prepare("SELECT id, nombre FROM especialidades WHERE activo = 1 ORDER BY nombre");
            if ($stmt !== false) {
                $stmt->execute();
                while ($r = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                    $especialidades_habilitadas[(int)$r['id']] = $r['nombre'];
                }
                $stmt = null;
            }

            // Obtener lista completa de especialidades para logs
            $resAll = $db->query("SELECT id, nombre, activo FROM especialidades ORDER BY nombre");
            if ($resAll !== false) {
                while ($r = $resAll->fetch(\PDO::FETCH_ASSOC)) $especialidades[] = $r;
            }

        } catch (\Exception $e) {
            error_log("Error al cargar especialidades: " . $e->getMessage());
            $errores[] = "Error al cargar especialidades: " . $e->getMessage();
        }

        // POST: manejo de la matriculación
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['matricular'])) {
            try {
                error_log("=== INICIO PROCESAMIENTO MATRÍCULA ===");
                
                // Recoger todos los datos del formulario
                $vals['nombre'] = trim($_POST['nombre'] ?? '');
                $vals['apellidos'] = trim($_POST['apellidos'] ?? '');
                $vals['ci'] = trim($_POST['ci'] ?? '');
                $vals['fecha_nacimiento'] = trim($_POST['fecha_nacimiento'] ?? '');
                $vals['sexo'] = trim($_POST['sexo'] ?? '');
                $vals['calle'] = trim($_POST['calle'] ?? '');
                $vals['numero'] = trim($_POST['numero'] ?? '');
                $vals['entrecalles'] = trim($_POST['entrecalles'] ?? '');
                $vals['barrio'] = trim($_POST['barrio'] ?? '');
                $vals['municipio'] = trim($_POST['municipio'] ?? '');
                $vals['provincia'] = trim($_POST['provincia'] ?? '');
                $vals['telefono'] = trim($_POST['telefono'] ?? '');
                $vals['especialidad'] = isset($_POST['especialidad']) ? (int)$_POST['especialidad'] : 0;
                $vals['padre_nombre'] = trim($_POST['padre_nombre'] ?? '');
                $vals['padre_ocupacion'] = trim($_POST['padre_ocupacion'] ?? '');
                $vals['padre_telefono'] = trim($_POST['padre_telefono'] ?? '');
                $vals['padre_centro_trabajo'] = trim($_POST['padre_centro_trabajo'] ?? '');
                $vals['madre_nombre'] = trim($_POST['madre_nombre'] ?? '');
                $vals['madre_ocupacion'] = trim($_POST['madre_ocupacion'] ?? '');
                $vals['madre_telefono'] = trim($_POST['madre_telefono'] ?? '');
                $vals['madre_centro_trabajo'] = trim($_POST['madre_centro_trabajo'] ?? '');
                $cropped = $_POST['cropped'] ?? '';

                error_log("Datos recibidos - Nombre: {$vals['nombre']}, CI: {$vals['ci']}");

                // Validaciones básicas
                if ($vals['nombre'] === '' || $vals['apellidos'] === '') {
                    $errores[] = "Nombre y apellidos son obligatorios.";
                }

                if (!preg_match('/^\d{11}$/', $vals['ci'])) {
                    $errores[] = "El Carnet de identidad debe contener exactamente 11 dígitos numéricos.";
                }

                if ($vals['fecha_nacimiento'] === '') {
                    $errores[] = "La fecha de nacimiento es obligatoria.";
                } else {
                    try {
                        // CORREGIDO: Usar \DateTime para el namespace global
                        $fechaNac = new \DateTime($vals['fecha_nacimiento']);
                        $hoy = new \DateTime();
                        $edad = (int)$hoy->diff($fechaNac)->y;
                        if ($edad < 0 || $edad > 120) $errores[] = "La fecha de nacimiento no es válida.";
                    } catch (\Exception $e) {
                        $errores[] = "Fecha de nacimiento inválida.";
                    }
                }

                if (empty($vals['especialidad']) || $vals['especialidad'] === 0) {
                    $errores[] = "Debe seleccionar una especialidad válida.";
                } else {
                    // Verificar que la especialidad esté activa
                    $q = $db->prepare("SELECT nombre, activo FROM especialidades WHERE id = ? LIMIT 1");
                    if ($q !== false) {
                        $q->execute([$vals['especialidad']]);
                        $rr = $q->fetch(\PDO::FETCH_ASSOC);
                        if (!$rr) {
                            $errores[] = "Especialidad seleccionada no encontrada.";
                        } elseif ((int)$rr['activo'] !== 1) {
                            $errores[] = "La especialidad seleccionada está deshabilitada. No puede matricular en ella.";
                        } else {
                            $especialidad_nombre_para_log = $rr['nombre'];
                        }
                        $q = null;
                    } else {
                        $errores[] = "Error interno al comprobar especialidad.";
                    }
                }

                if ($vals['provincia'] === '') $errores[] = "Debe seleccionar una provincia.";
                if ($vals['municipio'] === '') $errores[] = "Debe seleccionar un municipio.";

                // Procesar imagen si existe
                $rutaFoto = null;
                if (empty($errores) && !empty($cropped)) {
                    error_log("Procesando imagen...");
                    $rutaFoto = $this->procesarImagen($cropped, $vals['ci']);
                    if (!$rutaFoto) {
                        if (!function_exists('imagecreatefromstring')) {
                            $errores[] = "No se pudo procesar la imagen porque la extensión GD no está habilitada en PHP. Habilítela en php.ini (extension=gd).";
                        } elseif (empty($cropped)) {
                            $errores[] = "No se recibió imagen válida. Por favor, seleccione una foto.";
                        } else {
                            $errores[] = "Error al procesar la imagen. El archivo puede estar corrupto o en formato no soportado. Intente con otra foto.";
                        }
                    } else {
                        error_log("Imagen procesada: $rutaFoto");
                    }
                }

                // Insertar si no hay errores
                if (empty($errores)) {
                    error_log("Iniciando inserción en BD...");
                    $resultado = $this->matricularEstudiante($db, $vals, $rutaFoto, $especialidad_nombre_para_log ?? '');
                    if ($resultado['success']) {
                        $matricula_exitosa = true;
                        $estudiante_matriculado = $resultado['estudiante'];
                        $mensajes[] = "✅ Estudiante matriculado correctamente.";
                        
                        // Limpiar valores después de éxito
                        foreach ($vals as $k => $v) $vals[$k] = ($k === 'grado') ? 1 : '';
                        
                        error_log("✅ Matrícula exitosa para estudiante ID: " . $estudiante_matriculado['id']);
                    } else {
                        $error_msg = "Error al matricular: " . $resultado['error'];
                        $errores[] = $error_msg;
                        error_log("❌ $error_msg");
                    }
                } else {
                    error_log("Errores de validación: " . implode(", ", $errores));
                }
                
            } catch (\Exception $ex) {
                $error_msg = "Error en procesamiento POST matricular: " . $ex->getMessage();
                error_log($error_msg);
                $errores[] = "Error al procesar la solicitud: " . $ex->getMessage();
            }
        }

        // Cargar la vista
        $this->view('secretaria/matricula/matricular', [
            'vals' => $vals,
            'errores' => $errores,
            'mensajes' => $mensajes,
            'matricula_exitosa' => $matricula_exitosa,
            'estudiante_matriculado' => $estudiante_matriculado,
            'provincias_municipios' => $this->provincias_municipios,
            'especialidades_habilitadas' => $especialidades_habilitadas,
            'especialidades' => $especialidades
        ]);
    }

    public function index() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        $this->view('secretaria/estudiantes/index', [
            'titulo' => 'Gestión de Estudiantes',
            'mensaje' => 'Módulo de gestión de estudiantes - En desarrollo'
        ]);
    }

    public function editar($id = null) {
        // Requiere rol secretaria
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        // CSRF token
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
        }
        $csrf_token = $_SESSION['csrf_token'];

        $errores = [];
        $mensajes = [];
        $vals = [
            'nombre' => '', 'apellidos' => '', 'ci' => '', 'fecha_nacimiento' => '',
            'sexo' => '', 'calle' => '', 'numero' => '', 'entrecalles' => '',
            'barrio' => '', 'municipio' => '', 'provincia' => '', 'telefono' => '',
            'padre_nombre' => '', 'padre_ocupacion' => '', 'padre_telefono' => '', 'padre_centro_trabajo' => '',
            'madre_nombre' => '', 'madre_ocupacion' => '', 'madre_telefono' => '', 'madre_centro_trabajo' => '',
            'especialidad' => '', 'grado' => 1, 'estado' => 'ACTIVO'
        ];
        $rutaFoto = null;

        if (!$id || !is_numeric($id)) {
            $errores[] = 'No se especificó un estudiante válido.';
            $this->view('secretaria/matricula/editar', [
                'errores' => $errores,
                'mensajes' => $mensajes,
                'vals' => $vals,
                'provincias_municipios' => $this->provincias_municipios,
                'especialidades_habilitadas' => [],
                'csrf_token' => $csrf_token
            ]);
            return;
        }
        $id = (int)$id;

        $db = \Database::getInstance()->getConnection();

        // Cargar especialidades habilitadas
        $especialidades_habilitadas = [];
        try {
            $stmt = $db->prepare("SELECT id, nombre FROM especialidades WHERE COALESCE(activo,1) = 1 ORDER BY nombre");
            if ($stmt) {
                $stmt->execute();
                while ($r = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                    $especialidades_habilitadas[(int)$r['id']] = $r['nombre'];
                }
            }
        } catch (\Exception $e) {
            error_log("Error cargando especialidades en editar: " . $e->getMessage());
        }

        // GET: cargar datos existentes
        try {
            $sql = "SELECT e.*, d.calle, d.numero, d.entrecalles, d.barrio, d.municipio, d.provincia FROM estudiantes e LEFT JOIN direcciones d ON e.direccion_id = d.id WHERE e.id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$id]);
            $est = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$est) {
                $errores[] = 'Estudiante no encontrado.';
            } else {
                $vals['nombre'] = $est['nombre'] ?? '';
                $vals['apellidos'] = $est['apellidos'] ?? '';
                $vals['ci'] = $est['carnet_identidad'] ?? '';
                $vals['fecha_nacimiento'] = $est['fecha_nacimiento'] ?? '';
                $sexoDB = $est['sexo'] ?? '';
                if ($sexoDB === 'MASCULINO') $vals['sexo'] = 'Masculino';
                elseif ($sexoDB === 'FEMENINO') $vals['sexo'] = 'Femenino';
                else $vals['sexo'] = '';
                $vals['telefono'] = $est['telefono'] ?? '';
                $vals['especialidad'] = $est['especialidad_id'] ?? '';
                $vals['grado'] = $est['grado'] ?? 1;
                $vals['estado'] = $est['estado'] ?? 'ACTIVO';
                $vals['calle'] = $est['calle'] ?? '';
                $vals['numero'] = $est['numero'] ?? '';
                $vals['entrecalles'] = $est['entrecalles'] ?? '';
                $vals['barrio'] = $est['barrio'] ?? '';
                $vals['municipio'] = $est['municipio'] ?? '';
                $vals['provincia'] = $est['provincia'] ?? '';
                $rutaFoto = $est['foto'] ?? null;

                // Cargar datos de los padres
                $sql_padres = "SELECT r.nombre, r.parentesco, r.ocupacion, r.telefono, r.centro_trabajo FROM representantes r JOIN estudiante_representante er ON r.id = er.representante_id WHERE er.estudiante_id = ?";
                $stmt_padres = $db->prepare($sql_padres);
                $stmt_padres->execute([$id]);
                while ($padre = $stmt_padres->fetch(\PDO::FETCH_ASSOC)) {
                    if ($padre['parentesco'] === 'PADRE') {
                        $vals['padre_nombre'] = $padre['nombre'] ?? '';
                        $vals['padre_ocupacion'] = $padre['ocupacion'] ?? '';
                        $vals['padre_telefono'] = $padre['telefono'] ?? '';
                        $vals['padre_centro_trabajo'] = $padre['centro_trabajo'] ?? '';
                    } elseif ($padre['parentesco'] === 'MADRE') {
                        $vals['madre_nombre'] = $padre['nombre'] ?? '';
                        $vals['madre_ocupacion'] = $padre['ocupacion'] ?? '';
                        $vals['madre_telefono'] = $padre['telefono'] ?? '';
                        $vals['madre_centro_trabajo'] = $padre['centro_trabajo'] ?? '';
                    }
                }
            }
        } catch (\Exception $e) {
            error_log('Error cargando estudiante para editar: ' . $e->getMessage());
            $errores[] = 'Error al cargar datos del estudiante.';
        }

        // POST: procesar actualización
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
            // CSRF
            if (empty($_POST['csrf_token']) || !hash_equals((string)$_SESSION['csrf_token'], (string)$_POST['csrf_token'])) {
                $errores[] = 'Token CSRF inválido.';
            }

            // Recoger campos
            $vals['nombre'] = trim($_POST['nombre'] ?? '');
            $vals['apellidos'] = trim($_POST['apellidos'] ?? '');
            $vals['ci'] = trim($_POST['ci'] ?? '');
            $vals['fecha_nacimiento'] = trim($_POST['fecha_nacimiento'] ?? '');
            $vals['sexo'] = trim($_POST['sexo'] ?? '');
            $vals['calle'] = trim($_POST['calle'] ?? '');
            $vals['numero'] = trim($_POST['numero'] ?? '');
            $vals['entrecalles'] = trim($_POST['entrecalles'] ?? '');
            $vals['barrio'] = trim($_POST['barrio'] ?? '');
            $vals['municipio'] = trim($_POST['municipio'] ?? '');
            $vals['provincia'] = trim($_POST['provincia'] ?? '');
            $vals['telefono'] = trim($_POST['telefono'] ?? '');
            $vals['padre_nombre'] = trim($_POST['padre_nombre'] ?? '');
            $vals['padre_ocupacion'] = trim($_POST['padre_ocupacion'] ?? '');
            $vals['padre_telefono'] = trim($_POST['padre_telefono'] ?? '');
            $vals['padre_centro_trabajo'] = trim($_POST['padre_centro_trabajo'] ?? '');
            $vals['madre_nombre'] = trim($_POST['madre_nombre'] ?? '');
            $vals['madre_ocupacion'] = trim($_POST['madre_ocupacion'] ?? '');
            $vals['madre_telefono'] = trim($_POST['madre_telefono'] ?? '');
            $vals['madre_centro_trabajo'] = trim($_POST['madre_centro_trabajo'] ?? '');
            $cropped = $_POST['cropped'] ?? '';

            // Validaciones
            if ($vals['nombre'] === '' || $vals['apellidos'] === '') $errores[] = 'Nombre y apellidos son obligatorios.';
            if (!preg_match('/^\d{11}$/', $vals['ci'])) $errores[] = 'El Carnet de identidad debe contener exactamente 11 dígitos numéricos.';
            if ($vals['fecha_nacimiento'] === '') $errores[] = 'La fecha de nacimiento es obligatoria.';
            if ($vals['provincia'] === '') $errores[] = 'Debe seleccionar una provincia.';
            if ($vals['municipio'] === '') $errores[] = 'Debe seleccionar un municipio.';

            // Procesar imagen si existe
            $nuevaFoto = $rutaFoto;
            if (empty($errores) && !empty($cropped)) {
                $data = preg_replace('#^data:image/\w+;base64,#', '', (string)$cropped);
                $bin = base64_decode($data);
                if ($bin !== false) {
                    $nombreFoto = strtolower(preg_replace('/\s+/', '_', $vals['ci'])) . '.jpg';
                    $destino = dirname(__DIR__, 3) . '/storage/fotos_estudiantes/' . $nombreFoto;
                    if (!is_dir(dirname($destino))) @mkdir(dirname($destino), 0755, true);
                    $src = @imagecreatefromstring($bin);
                    if ($src) {
                        $w = 300; $h = 400;
                        $dst = imagecreatetruecolor($w, $h);
                        imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, imagesx($src), imagesy($src));
                        imagejpeg($dst, $destino, 85);
                        imagedestroy($src);
                        imagedestroy($dst);
                        $nuevaFoto = 'fotos/' . $nombreFoto;
                        // eliminar anterior si distinto
                        if ($rutaFoto && $rutaFoto !== $nuevaFoto && file_exists(dirname(__DIR__,3) . '/' . $rutaFoto)) {
                            @unlink(dirname(__DIR__,3) . '/' . $rutaFoto);
                        }
                    }
                }
            }

            // Actualizar en BD
            if (empty($errores)) {
                try {
                    $db->beginTransaction();
                    // direccion_id actual
                    $stmt = $db->prepare("SELECT direccion_id FROM estudiantes WHERE id = ?");
                    $stmt->execute([$id]);
                    $direccion_actual = $stmt->fetch(\PDO::FETCH_ASSOC);
                    $direccion_id = $direccion_actual['direccion_id'] ?? null;

                    if ($direccion_id) {
                        $sqlDir = "UPDATE direcciones SET calle=?, numero=?, entrecalles=?, barrio=?, municipio=?, provincia=? WHERE id=?";
                        $stmtDir = $db->prepare($sqlDir);
                        $stmtDir->execute([
                            $vals['calle'], $vals['numero'], $vals['entrecalles'], $vals['barrio'], $vals['municipio'], $vals['provincia'], $direccion_id
                        ]);
                    }

                    $sx = strtoupper(trim($vals['sexo']));
                    $sexo_db = ($sx === 'MASCULINO' || $sx === 'M') ? 'MASCULINO' : 'FEMENINO';
                    $sqlEst = "UPDATE estudiantes SET nombre=?, apellidos=?, carnet_identidad=?, fecha_nacimiento=?, sexo=?, telefono=?, foto=? WHERE id=?";
                    $stmtEst = $db->prepare($sqlEst);
                    $stmtEst->execute([
                        $vals['nombre'], $vals['apellidos'], $vals['ci'], $vals['fecha_nacimiento'], $sexo_db, $vals['telefono'], $nuevaFoto, $id
                    ]);

                    // Manejar representantes: simplificamos: buscar existentes y actualizar/insertar
                    $stmtRep = $db->prepare("SELECT r.id, r.parentesco FROM representantes r JOIN estudiante_representante er ON r.id = er.representante_id WHERE er.estudiante_id = ?");
                    $stmtRep->execute([$id]);
                    $rep_actuales = [];
                    while ($r = $stmtRep->fetch(\PDO::FETCH_ASSOC)) {
                        $rep_actuales[$r['parentesco']] = $r['id'];
                    }

                    $handleRep = function($db, $nombre, $parentesco, $ocupacion, $telefono, $centro, $rep_id = null) {
                        if (trim($nombre) === '') return 0;
                        if ($rep_id) {
                            $sql = "UPDATE representantes SET nombre=?, ocupacion=?, telefono=?, centro_trabajo=? WHERE id=?";
                            $stmt = $db->prepare($sql);
                            $stmt->execute([$nombre, $ocupacion, $telefono, $centro, $rep_id]);
                            return $rep_id;
                        } else {
                            $sql = "INSERT INTO representantes (nombre, parentesco, ocupacion, telefono, centro_trabajo) VALUES (?, ?, ?, ?, ?)";
                            $stmt = $db->prepare($sql);
                            $stmt->execute([$nombre, $parentesco, $ocupacion, $telefono, $centro]);
                            return (int)$db->lastInsertId();
                        }
                    };

                    $padre_id_actual = $rep_actuales['PADRE'] ?? null;
                    $nuevo_padre = $handleRep($db, $vals['padre_nombre'], 'PADRE', $vals['padre_ocupacion'], $vals['padre_telefono'], $vals['padre_centro_trabajo'], $padre_id_actual);
                    $madre_id_actual = $rep_actuales['MADRE'] ?? null;
                    $nuevo_madre = $handleRep($db, $vals['madre_nombre'], 'MADRE', $vals['madre_ocupacion'], $vals['madre_telefono'], $vals['madre_centro_trabajo'], $madre_id_actual);

                    // Insertar relaciones si son nuevas
                    if ($nuevo_padre && !$padre_id_actual) {
                        $stmtR = $db->prepare("INSERT INTO estudiante_representante (estudiante_id, representante_id, es_principal) VALUES (?, ?, 1)");
                        $stmtR->execute([$id, $nuevo_padre]);
                    }
                    if ($nuevo_madre && !$madre_id_actual) {
                        $stmtR = $db->prepare("INSERT INTO estudiante_representante (estudiante_id, representante_id, es_principal) VALUES (?, ?, 0)");
                        $stmtR->execute([$id, $nuevo_madre]);
                    }

                    $db->commit();
                    $rutaFoto = $nuevaFoto;

                    // Registrar log simple
                    try {
                        $usuario = $_SESSION['user'];
                        $rol = $_SESSION['rol'];
                        $accion = "Editar estudiante";
                        $desc = sprintf("Actualización: %s %s; CI: %s", $vals['nombre'], $vals['apellidos'], $vals['ci']);
                        $stmtLog = $db->prepare("INSERT INTO log_operaciones (usuario, rol, accion, descripcion) VALUES (?, ?, ?, ?)");
                        $stmtLog->execute([$usuario, $rol, $accion, $desc]);
                    } catch (\Exception $e) {
                        error_log('Error registrando log editar: ' . $e->getMessage());
                    }

                    $mensajes[] = '✅ Datos del estudiante actualizados correctamente.';

                } catch (\Exception $e) {
                    try { $db->rollBack(); } catch (\Exception $ex) {}
                    $errores[] = 'Error al actualizar: ' . $e->getMessage();
                    error_log('Error editar POST: ' . $e->getMessage());
                }
            }
        }

        $this->view('secretaria/matricula/editar', [
            'errs' => $errores,
            'errores' => $errores,
            'mensajes' => $mensajes,
            'vals' => $vals,
            'rutaFoto' => $rutaFoto,
            'provincias_municipios' => $this->provincias_municipios,
            'especialidades_habilitadas' => $especialidades_habilitadas,
            'csrf_token' => $csrf_token,
            'estudiante_id' => $id
        ]);
    }
    
    public function certificados() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        // Delegate to the dedicated CertificadosController so the view
        // receives the full dataset (especialidades, estudiantes, totals, etc.)
        if (class_exists('Secretaria\\CertificadosController')) {
            $certController = new \Secretaria\CertificadosController();
            // Call index() which prepares data and renders the view
            $certController->index();
            return;
        }

        // Fallback: render a minimal page if the controller class is missing
        $this->view('secretaria/certificados/index', [
            'titulo' => 'Certificados',
            'mensaje' => 'Módulo de certificados - En desarrollo'
        ]);
    }

    private function procesarImagen($cropped, $ci) {
        try {
            $data = preg_replace('#^data:image/\w+;base64,#', '', (string)$cropped);
            $bin = base64_decode($data);
            if ($bin === false) {
                error_log("Error: No se pudo decodificar la imagen base64");
                return null;
            }

            $nombreFoto = $ci . '.jpg';
            $destino = dirname(__DIR__, 3) . '/storage/fotos_estudiantes/' . $nombreFoto;
            
            // Crear directorio si no existe
            $directorio = dirname($destino);
            if (!is_dir($directorio)) {
                if (!mkdir($directorio, 0755, true)) {
                    error_log("Error: No se pudo crear el directorio: " . $directorio);
                    return null;
                }
            }

            // Verificar que las funciones de GD estén disponibles
            if (!function_exists('imagecreatefromstring')) {
                error_log("GD library not available: image functions missing. Enable the GD extension in php.ini");
                return null;
            }

            // CORREGIDO: Usar funciones globales con \
            $src = @\imagecreatefromstring($bin);
            if (!$src) {
                error_log("Error: No se pudo crear imagen desde string");
                return null;
            }

            $w = 300; $h = 400;
            $dst = \imagecreatetruecolor($w, $h);
            \imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, \imagesx($src), \imagesy($src));
            
            $result = \imagejpeg($dst, $destino, 85);
            \imagedestroy($src);
            \imagedestroy($dst);
            
            if (!$result) {
                error_log("Error: No se pudo guardar la imagen en: " . $destino);
                return null;
            }
            
            return $nombreFoto;
            
        } catch (\Exception $e) {
            error_log("Error procesando imagen: " . $e->getMessage());
            return null;
        }
    }

    private function matricularEstudiante($db, $vals, $rutaFoto, $especialidad_nombre_log) {
        // Usamos transacciones PDO
        $db->beginTransaction();

        try {
            error_log("=== INICIANDO TRANSACCIÓN MATRÍCULA ===");
            // 1) Insertar dirección
            $sqlDir = "INSERT INTO direcciones (calle, numero, entrecalles, barrio, municipio, provincia) VALUES (?, ?, ?, ?, ?, ?)";
            $stmtDir = $db->prepare($sqlDir);
            if ($stmtDir === false) throw new Exception("Error preparar direcciones.");
            if (!$stmtDir->execute([
                $vals['calle'],
                $vals['numero'],
                $vals['entrecalles'],
                $vals['barrio'],
                $vals['municipio'],
                $vals['provincia']
            ])) {
                $err = $stmtDir->errorInfo();
                throw new Exception("Error insertar direcciones: " . ($err[2] ?? 'desconocido'));
            }
            $direccion_id = (int)$db->lastInsertId();
            $stmtDir = null;

            // 2) Especialidad id
            $especialidad_id = (int)$vals['especialidad'];

            // 3) Insertar estudiante
            $sqlEst = "INSERT INTO estudiantes (nombre, apellidos, carnet_identidad, fecha_nacimiento, sexo, telefono, direccion_id, especialidad_id, grado, estado, foto)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtEst = $db->prepare($sqlEst);
            if ($stmtEst === false) throw new Exception("Error preparar estudiantes.");

            $sx = strtoupper(trim($vals['sexo']));
            $sexo_db = ($sx === 'MASCULINO' || $sx === 'M') ? 'MASCULINO' : 'FEMENINO';
            $estado_def = 'ACTIVO';
            $grado_int = 1;

            if (!$stmtEst->execute([
                $vals['nombre'],
                $vals['apellidos'],
                $vals['ci'],
                $vals['fecha_nacimiento'],
                $sexo_db,
                $vals['telefono'],
                $direccion_id,
                $especialidad_id,
                $grado_int,
                $estado_def,
                $rutaFoto // CORREGIDO: Solo el nombre del archivo
            ])) {
                $err = $stmtEst->errorInfo();
                throw new Exception("Error insertar estudiante: " . ($err[2] ?? 'desconocido'));
            }
            $estudiante_id = (int)$db->lastInsertId();
            $stmtEst = null;

            // 4) Insertar representantes (solo si nombre presente)
            $insertarRepresentante = function($db, $nombre, $parentesco, $ocupacion, $telefono, $centro_trabajo) {
                if (trim($nombre) === '') return 0;
                $sql = "INSERT INTO representantes (nombre, parentesco, ocupacion, telefono, centro_trabajo) VALUES (?, ?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                if ($stmt === false) throw new Exception("Error preparar representantes.");
                if (!$stmt->execute([$nombre, $parentesco, $ocupacion, $telefono, $centro_trabajo])) {
                    $err = $stmt->errorInfo();
                    throw new Exception("Error insertar representante: " . ($err[2] ?? 'desconocido'));
                }
                $id = (int)$db->lastInsertId();
                $stmt = null;
                return $id;
            };

            $padre_id = 0; $madre_id = 0;
            if (!empty($vals['padre_nombre'])) {
                $padre_id = $insertarRepresentante(
                    $db,
                    $vals['padre_nombre'],
                    'PADRE',
                    $vals['padre_ocupacion'],
                    $vals['padre_telefono'],
                    $vals['padre_centro_trabajo']
                );
            }
            if (!empty($vals['madre_nombre'])) {
                $madre_id = $insertarRepresentante(
                    $db,
                    $vals['madre_nombre'],
                    'MADRE',
                    $vals['madre_ocupacion'],
                    $vals['madre_telefono'],
                    $vals['madre_centro_trabajo']
                );
            }

            // 5) Relacionar representantes si existen
            if ($padre_id || $madre_id) {
                $stmtRel = $db->prepare("INSERT INTO estudiante_representante (estudiante_id, representante_id, es_principal) VALUES (?, ?, ?)");
                if ($stmtRel === false) throw new Exception("Error preparar relación.");
                if ($padre_id) {
                    $es_principal = 1;
                    if (!$stmtRel->execute([$estudiante_id, $padre_id, $es_principal])) {
                        $err = $stmtRel->errorInfo();
                        throw new Exception("Error relacion padre: " . ($err[2] ?? 'desconocido'));
                    }
                }
                if ($madre_id) {
                    $es_principal = 0;
                    if (!$stmtRel->execute([$estudiante_id, $madre_id, $es_principal])) {
                        $err = $stmtRel->errorInfo();
                        throw new Exception("Error relacion madre: " . ($err[2] ?? 'desconocido'));
                    }
                }
                $stmtRel = null;
            }

            // 6) Commit
            $db->commit();

            // 7) Registrar log
            $this->registrarLogMatricula($db, $vals, $especialidad_nombre_log);

            return [
                'success' => true,
                'estudiante' => [
                    'id' => $estudiante_id,
                    'nombre' => $vals['nombre'] . ' ' . $vals['apellidos'],
                    'ci' => $vals['ci'],
                    'especialidad' => $especialidad_nombre_log
                ]
            ];

        } catch (\Exception $e) {
            // Rollback PDO
            try { 
                $db->rollBack(); 
                error_log("❌ TRANSACCIÓN FALLIDA - Rollback ejecutado");
            } catch (\Exception $rollbackEx) {
                error_log("❌ Error en rollback: " . $rollbackEx->getMessage());
            }

            // Eliminar foto si se creó pero falló la transacción
            if ($rutaFoto && file_exists(dirname(__DIR__, 3) . '/storage/fotos_estudiantes/' . $rutaFoto)) {
                @unlink(dirname(__DIR__, 3) . '/storage/fotos_estudiantes/' . $rutaFoto);
                error_log("📷 Foto temporal eliminada: $rutaFoto");
            }

            $error_msg = "Error en matricularEstudiante: " . $e->getMessage();
            error_log($error_msg);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    private function registrarLogMatricula($db, $vals, $especialidad_nombre_log) {
        try {
            if (isset($_SESSION['user']) && isset($_SESSION['rol'])) {
                $usuario = $_SESSION['user'];
                $rol = $_SESSION['rol'];
                $accion = "Matricular estudiante";
                $desc = sprintf(
                    "Matriculación: %s %s; CI: %s; Especialidad: %s; Grado: %s",
                    $vals['nombre'],
                    $vals['apellidos'],
                    $vals['ci'],
                    $especialidad_nombre_log !== '' ? $especialidad_nombre_log : $vals['especialidad'],
                    1
                );

                // Insertar directamente en la tabla de logs (PDO)
                $sql = "INSERT INTO log_operaciones (usuario, rol, accion, descripcion) VALUES (?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                if ($stmt !== false) {
                    $stmt->execute([$usuario, $rol, $accion, $desc]);
                    $stmt = null;
                }
            }
        } catch (Exception $e) {
            error_log("Error al registrar log: " . $e->getMessage());
        }
    }

    private function view($view, $data = []) {
        try {
            $data['base_url'] = BASE_URL;
            extract($data);
            
            $viewPath = dirname(__DIR__, 2) . "/views/{$view}.php";
            if (file_exists($viewPath)) {
                require_once $viewPath;
            } else {
                throw new Exception("Vista no encontrada: {$viewPath}");
            }
        } catch (Exception $e) {
            error_log("Error cargando vista: " . $e->getMessage());
            http_response_code(500);
            echo "<h1>Error 500 - Error Interno del Servidor</h1>";
            echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
            echo "<p>Verifica que el archivo de vista exista en la ubicación correcta.</p>";
            exit;
        }
    }
}