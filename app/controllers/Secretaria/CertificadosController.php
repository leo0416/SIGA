<?php
namespace Secretaria;

class CertificadosController {
    
    public function index() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        $db = \Database::getInstance()->getConnection();

        // Cargar todas las especialidades para el filtro
        $especialidades = array();
        $resEsp = $db->query("SELECT id, nombre, COALESCE(activo,1) AS activo FROM especialidades ORDER BY nombre");
        if ($resEsp) {
            while ($e = $resEsp->fetch(\PDO::FETCH_ASSOC)) {
                $especialidades[] = $e;
            }
        }

        // Función para exportar a CSV
        if (isset($_GET['exportar']) && $_GET['exportar'] == 'csv') {
            // Construir consulta con los mismos filtros
            $whereConditions = array("e.grado = 0");
            $params = array();

            // Filtro por especialidad
            if (isset($_GET['especialidad']) && $_GET['especialidad'] !== '') {
                $especialidad_id = (int)$_GET['especialidad'];
                $whereConditions[] = "e.especialidad_id = ?";
                $params[] = $especialidad_id;
            }

            // Filtro por búsqueda de nombre
            if (isset($_GET['busqueda']) && !empty(trim($_GET['busqueda']))) {
                $busqueda = '%' . trim($_GET['busqueda']) . '%';
                $whereConditions[] = "(e.nombre LIKE ? OR e.apellidos LIKE ?)";
                $params[] = $busqueda;
                $params[] = $busqueda;
            }

            $whereClause = implode(" AND ", $whereConditions);
            
            $sql = "SELECT e.nombre, e.apellidos, e.carnet_identidad, 
                           COALESCE(esp.nombre, '') AS especialidad
                    FROM estudiantes e
                    LEFT JOIN especialidades esp ON e.especialidad_id = esp.id
                    WHERE $whereClause
                    ORDER BY e.apellidos, e.nombre";

            $stmt = $db->prepare($sql);
            
            if ($stmt) {
                if (!empty($params)) {
                    $stmt->execute($params);
                } else {
                    $stmt->execute();
                }
                
                // Configurar headers para descarga CSV
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename=estudiantes_graduados_' . date('Y-m-d') . '.csv');
                
                // Crear output stream
                $output = fopen('php://output', 'w');
                
                // Escribir encabezados CSV
                fputcsv($output, array('Nombre', 'Apellidos', 'Carnet de Identidad', 'Especialidad', 'Fecha de Exportación'));
                
                // Escribir datos
                while ($est = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                    $fila = array(
                        $est['nombre'],
                        $est['apellidos'],
                        $est['carnet_identidad'],
                        $est['especialidad'],
                        date('d/m/Y H:i:s')
                    );
                    fputcsv($output, $fila);
                }
                
                fclose($output);
                $stmt = null;
                exit();
            }
        }

        // Construir consulta con filtros para mostrar en la vista
        $whereConditions = array("e.grado = 0");
        $params = array();

        // Filtro por especialidad
        if (isset($_GET['especialidad']) && $_GET['especialidad'] !== '') {
            $especialidad_id = (int)$_GET['especialidad'];
            $whereConditions[] = "e.especialidad_id = ?";
            $params[] = $especialidad_id;
        }

        // Filtro por búsqueda de nombre
        if (isset($_GET['busqueda']) && !empty(trim($_GET['busqueda']))) {
            $busqueda = '%' . trim($_GET['busqueda']) . '%';
            $whereConditions[] = "(e.nombre LIKE ? OR e.apellidos LIKE ?)";
            $params[] = $busqueda;
            $params[] = $busqueda;
        }

        $whereClause = implode(" AND ", $whereConditions);
        
        $sql = "SELECT e.id, e.nombre, e.apellidos, e.carnet_identidad, 
                       COALESCE(esp.nombre, '') AS especialidad,
                       COALESCE(esp.activo, 1) AS esp_activo
                FROM estudiantes e
                LEFT JOIN especialidades esp ON e.especialidad_id = esp.id
                WHERE $whereClause
                ORDER BY e.apellidos, e.nombre";

        // Paginación
        $perPage = 15;
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $offset = ($page - 1) * $perPage;

        // Obtener total usando COUNT
        $total_estudiantes = 0;
        $countSql = "SELECT COUNT(*) as total FROM estudiantes e LEFT JOIN especialidades esp ON e.especialidad_id = esp.id WHERE $whereClause";
        $countStmt = $db->prepare($countSql);
        if ($countStmt) {
            if (!empty($params)) {
                $countStmt->execute($params);
            } else {
                $countStmt->execute();
            }
            $row = $countStmt->fetch(\PDO::FETCH_ASSOC);
            $total_estudiantes = (int)($row['total'] ?? 0);
        }

        $total_pages = $perPage > 0 ? (int)ceil($total_estudiantes / $perPage) : 1;

        // Añadir limit/offset de forma segura (enteros)
        $sql .= " LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

        // Preparar y ejecutar consulta paginada
        $estudiantes = array();
        $especialidad_filtrada = "";

        $stmt = $db->prepare($sql);
        if ($stmt) {
            if (!empty($params)) {
                $stmt->execute($params);
            } else {
                $stmt->execute();
            }
            $estudiantes = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            $stmt = null;

            // Obtener nombre de especialidad filtrada si aplica
            if (isset($_GET['especialidad']) && $_GET['especialidad'] !== '') {
                foreach ($especialidades as $esp) {
                    if ((int)$esp['id'] === (int)$_GET['especialidad']) {
                        $especialidad_filtrada = $esp['nombre'];
                        break;
                    }
                }
            }
        }

        // Cargar la vista
        $this->view('secretaria/certificados/index', [
            'especialidades' => $especialidades,
            'estudiantes' => $estudiantes,
            'total_estudiantes' => $total_estudiantes,
            'especialidad_filtrada' => $especialidad_filtrada
        ]);
    }

    public function generar() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
            header("Location: " . BASE_URL . "/");
            exit();
        }

        $db = \Database::getInstance()->getConnection();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if (!$id || !is_numeric($id)) {
            // Mostrar error simple dentro del layout
            $this->view('secretaria/certificados/generar', ['error' => 'No se especificó un estudiante válido.']);
            return;
        }

        try {
            // Obtener datos del estudiante
            $stmt = $db->prepare(
                "SELECT e.nombre, e.apellidos, e.carnet_identidad, e.grado, COALESCE(esp.nombre, '') AS especialidad, COALESCE(e.estado, '') AS estado
                 FROM estudiantes e
                 LEFT JOIN especialidades esp ON e.especialidad_id = esp.id
                 WHERE e.id = ? LIMIT 1"
            );
            $stmt->execute([$id]);
            $est = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$est) {
                $this->view('secretaria/certificados/generar', ['error' => 'Estudiante no encontrado.']);
                return;
            }

            $grado = (int)($est['grado'] ?? 0);

            // Verificar que haya completado el 3er año o esté graduado (grado 3 o grado 0)
            if ($grado !== 3 && $grado !== 0) {
                $this->view('secretaria/certificados/generar', ['error' => 'El estudiante aún no ha completado el último año.']);
                return;
            }

            // Verificar que todas las notas del 3er año estén aprobadas (si existen)
            $stmt = $db->prepare("SELECT nota FROM notas WHERE estudiante_id = ? AND grado = 3");
            $stmt->execute([$id]);
            $notas3 = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $aprobado = true;
            $tieneNotas = false;
            foreach ($notas3 as $nrow) {
                $tieneNotas = true;
                if ((int)$nrow['nota'] < 60) {
                    $aprobado = false;
                    break;
                }
            }

            if (!$tieneNotas || !$aprobado) {
                $this->view('secretaria/certificados/generar', ['error' => 'El estudiante no ha aprobado todas las asignaturas del 3er año.']);
                return;
            }

            // Obtener todas las asignaturas y notas del estudiante
            $stmt = $db->prepare(
                "SELECT a.nombre AS asignatura, n.grado, n.nota
                 FROM notas n
                 JOIN asignaturas a ON n.asignatura_id = a.id
                 WHERE n.estudiante_id = ?
                 ORDER BY a.nombre, n.grado"
            );
            $stmt->execute([$id]);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $tablaNotas = [];
            $asignaturasLog = [];
            foreach ($rows as $fila) {
                $asig = $fila['asignatura'];
                $gradoNota = (int)$fila['grado'];
                $nota = $fila['nota'];

                if (!isset($tablaNotas[$asig])) {
                    $tablaNotas[$asig] = [1 => '', 2 => '', 3 => ''];
                }
                $tablaNotas[$asig][$gradoNota] = $nota;

                if ($gradoNota === 3) {
                    $asignaturasLog[] = $asig . " (" . $nota . ")";
                }
            }

            // Registrar log de generación de certificado (usar modelo Log si existe)
            try {
                $desc = "Se generó el certificado de estudios para {$est['nombre']} {$est['apellidos']}; CI: {$est['carnet_identidad']}; Especialidad: {$est['especialidad']}. Asignaturas aprobadas 3er año: " . (empty($asignaturasLog) ? '—' : implode(', ', $asignaturasLog));
                if (class_exists('Log')) {
                    $logModel = new \Log();
                    if (method_exists($logModel, 'registrar')) {
                        $logModel->registrar($_SESSION['user'], $_SESSION['rol'] ?? '', 'Generar certificado', $desc);
                    } else {
                        error_log($desc);
                    }
                } else {
                    error_log($desc);
                }
            } catch (\Throwable $t) {
                error_log('Error registrando log certificado: ' . $t->getMessage());
            }

            // Renderizar vista con datos
            // Si se solicita descarga en PDF, generarla aquí usando dompdf (vendor/autoload)
            if (isset($_GET['download']) && $_GET['download'] === 'pdf') {
                // Intentar usar dompdf incluido en vendor/
                $vendorAutoload = dirname(__DIR__, 3) . '/vendor/autoload.php';
                if (file_exists($vendorAutoload)) {
                    require_once $vendorAutoload;
                }

                try {
                    // Construir HTML inline similar al ejemplo provisto por el usuario
                    $nombreEsc = htmlspecialchars($est['nombre'] ?? '', ENT_QUOTES, 'UTF-8');
                    $apellidosEsc = htmlspecialchars($est['apellidos'] ?? '', ENT_QUOTES, 'UTF-8');
                    $ciEsc = htmlspecialchars($est['carnet_identidad'] ?? '', ENT_QUOTES, 'UTF-8');
                    $espEsc = htmlspecialchars($est['especialidad'] ?? '', ENT_QUOTES, 'UTF-8');

                    $html = "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><title>Certificado - {$nombreEsc} {$apellidosEsc}</title><style>
                    body { font-family: Georgia, serif; font-size: 14px; line-height: 1.6; color:#000; }
                    .certificado { width: 100%; padding: 20px; box-sizing: border-box; }
                    h2 { text-align: center; color: #007bff; margin-bottom: 16px; }
                    p { margin: 8px 0; }
                    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
                    th, td { border: 1px solid #000; padding: 6px; text-align: center; vertical-align: middle; }
                    th { background-color: #f0f0f0; font-weight:700; }
                    td.text-start { text-align: left; }
                    .firmas { margin-top: 40px; display: flex; justify-content: space-between; }
                    .firmas div { text-align: center; width: 45%; }
                    @media print { body { margin:0 } .certificado { padding: 1.5cm } }
                    </style></head><body><div class='certificado'><h2>Certificado de Estudios</h2><p>
                      Se certifica que el estudiante <strong>{$nombreEsc} {$apellidosEsc}</strong>, con Carnet de Identidad <strong>{$ciEsc}</strong>, perteneciente a la especialidad <strong>{$espEsc}</strong>, ha completado satisfactoriamente el plan de estudios correspondiente al nivel técnico medio en el Centro de Estudios.
                    </p><p>A continuación se detallan las asignaturas cursadas y las calificaciones obtenidas durante los tres años de estudio:</p><table><thead><tr><th style='text-align:left;'>Asignatura</th><th>1º año</th><th>2º año</th><th>3º año</th></tr></thead><tbody>";

                    foreach ($tablaNotas as $asig => $notas) {
                        $asigEsc = htmlspecialchars($asig, ENT_QUOTES, 'UTF-8');
                        $n1 = $notas[1] !== '' ? htmlspecialchars((string)$notas[1], ENT_QUOTES, 'UTF-8') : '—';
                        $n2 = $notas[2] !== '' ? htmlspecialchars((string)$notas[2], ENT_QUOTES, 'UTF-8') : '—';
                        $n3 = $notas[3] !== '' ? htmlspecialchars((string)$notas[3], ENT_QUOTES, 'UTF-8') : '—';
                        $html .= "<tr><td class='text-start'>{$asigEsc}</td><td>{$n1}</td><td>{$n2}</td><td>{$n3}</td></tr>";
                    }

                    $html .= "</tbody></table><p>Este certificado se expide a solicitud del interesado para los fines que estime convenientes.</p><div class='firmas'><div>_______________________<br>Dirección del centro</div><div>_______________________<br>Secretaría académica</div></div></div></body></html>";

                    if (!class_exists('\Dompdf\Dompdf')) {
                        throw new \Exception('Dompdf no disponible. Verifique vendor/autoload.php');
                    }

                    $dompdf = new \Dompdf\Dompdf();
                    $dompdf->set_option('isRemoteEnabled', true);
                    $dompdf->loadHtml($html);
                    $dompdf->setPaper('A4', 'portrait');
                    $dompdf->render();

                    // Registrar log de exportación a PDF: intentar funcion global registrar_log si existe, si no usar Log model
                    try {
                        $descLog = sprintf('Se exportó a PDF el certificado de %s %s; CI: %s; Especialidad: %s', $est['nombre'] ?? 'N/D', $est['apellidos'] ?? 'N/D', $est['carnet_identidad'] ?? 'N/D', $est['especialidad'] ?? 'N/D');
                        if (function_exists('registrar_log')) {
                            // Intentar pasar la conexión PDO; función puede esperar mysqli en versiones antiguas — tolerar fallos
                            @registrar_log($db, $_SESSION['user'] ?? '', $_SESSION['rol'] ?? '', 'Exportar certificado PDF', $descLog);
                        } elseif (class_exists('Log')) {
                            $logModel = new \Log();
                            if (method_exists($logModel, 'registrar')) {
                                $logModel->registrar($_SESSION['user'] ?? '', $_SESSION['rol'] ?? '', 'Exportar certificado PDF', $descLog);
                            }
                        } else {
                            error_log($descLog);
                        }
                    } catch (\Throwable $t) {
                        error_log('Error registrando log de export PDF: ' . $t->getMessage());
                    }

                    // Nombre personalizado del archivo (sin caracteres problemáticos)
                    $safeName = preg_replace('/[^a-z0-9_\-]+/i', '_', strtolower(($est['nombre'] ?? '') . '_' . ($est['apellidos'] ?? '')));
                    $filename = 'certificado_' . ($safeName ?: $id) . '.pdf';
                    $dompdf->stream($filename, ['Attachment' => true]);
                    exit();
                } catch (\Throwable $t) {
                    error_log('Error generando PDF: ' . $t->getMessage());
                    $this->view('secretaria/certificados/generar', [
                        'est' => $est,
                        'tablaNotas' => $tablaNotas,
                        'id' => $id,
                        'error' => 'No se pudo generar el PDF. Consulte el log del servidor.'
                    ]);
                    return;
                }
            }

            // Render normal en HTML
            $this->view('secretaria/certificados/generar', [
                'est' => $est,
                'tablaNotas' => $tablaNotas,
                'id' => $id
            ]);

        } catch (\PDOException $e) {
            error_log('Error en generar certificado: ' . $e->getMessage());
            $this->view('secretaria/certificados/generar', ['error' => 'Error interno al generar el certificado.']);
            return;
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
}