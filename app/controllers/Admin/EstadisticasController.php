<?php
namespace Admin;

class EstadisticasController {
    private $estadisticaModel;
    private $logModel;
    
    public function __construct() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
            header("Location: " . BASE_URL . "/");
            exit();
        }
        
        $this->estadisticaModel = new \Estadistica();
        $this->logModel = new \Log();
    }
    
    public function index() {
        // Configurar límites para procesamiento pesado
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        
        // Verificar si es exportación
        if (isset($_GET['export']) && $_GET['export'] === '1') {
            $this->exportarEstadisticas();
            return;
        }
        
        // Obtener todos los datos para la vista
        $datos = $this->obtenerDatosEstadisticos();
        
        // Registrar log de acceso
        $this->registrarLog(
            'Consultar estadísticas',
            "El usuario accedió al panel de estadísticas del centro."
        );
        
        // Cargar vista
        $this->view('admin/estadisticas/index', $datos);
    }
    
    private function obtenerDatosEstadisticos() {
        // Totales principales
        $totales = $this->estadisticaModel->obtenerTotalesPrincipales();
        
        // Distribuciones
        $especialidades = $this->estadisticaModel->obtenerDistribucionEspecialidades();
        $grados = $this->estadisticaModel->obtenerDistribucionGrados();
        $sexos = $this->estadisticaModel->obtenerDistribucionSexos();
        $estados = $this->estadisticaModel->obtenerDistribucionEstados();
        $graduados = $this->estadisticaModel->obtenerGraduadosPorEspecialidad();
        
        // Suspensos
        $suspensos = $this->estadisticaModel->obtenerEstudiantesSuspensos();
        $totalSuspensos = $this->estadisticaModel->contarEstudiantesSuspensos();
        
        // Estadísticas de especialidades
        $estadisticasEspecialidades = $this->estadisticaModel->obtenerEstadisticasEspecialidades();
        $especialidadesDetalle = $this->estadisticaModel->obtenerEspecialidadesConAlumnos();
        
        // Preparar datos para JavaScript
        $js_datos = [
            'especialidades' => $especialidades,
            'grados' => $grados,
            'sexos' => $sexos,
            'estados' => $estados,
            'graduados' => $graduados,
            'suspensos' => $suspensos,
            'totalSuspensos' => $totalSuspensos,
            'espEstado' => [
                'activas' => $estadisticasEspecialidades['activas'] ?? 0,
                'inactivas' => $estadisticasEspecialidades['inactivas'] ?? 0,
                'total' => $estadisticasEspecialidades['total_especialidades'] ?? 0
            ],
            'espList' => $especialidadesDetalle,
            'palette' => $this->obtenerPaletaColores()
        ];
        
        return [
            'titulo' => 'Estadísticas del Centro',
            'totales' => $totales,
            'especialidades' => $especialidades,
            'grados' => $grados,
            'sexos' => $sexos,
            'estados' => $estados,
            'graduados' => $graduados,
            'suspensos' => $suspensos,
            'totalSuspensos' => $totalSuspensos,
            'estadisticasEspecialidades' => $estadisticasEspecialidades,
            'especialidadesDetalle' => $especialidadesDetalle,
            'js_datos' => json_encode($js_datos),
            'initialView' => $_GET['view'] ?? 'todas'
        ];
    }
    
    private function exportarEstadisticas() {
        $datos = $this->estadisticaModel->generarDatosExportacion();
        
        // Registrar log de exportación
        $this->registrarLog(
            'Exportar estadísticas',
            "El usuario exportó las estadísticas del centro a CSV."
        );
        
        // Generar CSV
        $this->generarCSV($datos);
    }
    
    private function generarCSV($datos) {
        $now = new \DateTime('now', new \DateTimeZone('UTC'));
        $filename = 'estadisticas_centro_' . $now->format('Ymd_His') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // BOM para UTF-8
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');
        
        // Resumen general
        fputcsv($out, ['Resumen general']);
        fputcsv($out, ['Indicador', 'Valor']);
        fputcsv($out, ['Total vigentes (grado <> 0)', $datos['totales']['total_vigentes'] ?? 0]);
        fputcsv($out, ['Total con notas (vigentes)', $datos['totales']['total_con_notas'] ?? 0]);
        fputcsv($out, ['Total graduados (grado = 0)', $datos['totales']['total_graduados'] ?? 0]);
        fputcsv($out, ['Total bajas', $datos['totales']['total_bajas'] ?? 0]);
        fputcsv($out, []);
        
        // Distribución por sexo
        fputcsv($out, ['Distribución por sexo (vigentes)']);
        fputcsv($out, ['Sexo', 'Cantidad']);
        if (!empty($datos['sexos'])) { 
            foreach ($datos['sexos'] as $r) fputcsv($out, [$r['sexo'], (int)$r['cnt']]); 
        } else { 
            fputcsv($out, ['N/A', 0]); 
        }
        fputcsv($out, []);
        
        // Distribución por grado
        fputcsv($out, ['Distribución por grado (vigentes)']);
        fputcsv($out, ['Grado', 'Cantidad']);
        if (!empty($datos['grados'])) { 
            foreach ($datos['grados'] as $r) fputcsv($out, [$r['grado'], (int)$r['cnt']]); 
        } else { 
            fputcsv($out, ['N/A', 0]); 
        }
        fputcsv($out, []);
        
        // Distribución por especialidad
        fputcsv($out, ['Distribución por especialidad (vigentes)']);
        fputcsv($out, ['Especialidad', 'Cantidad']);
        if (!empty($datos['especialidades'])) { 
            foreach ($datos['especialidades'] as $r) fputcsv($out, [$r['name'], (int)$r['cnt']]); 
        } else { 
            fputcsv($out, ['N/A', 0]); 
        }
        fputcsv($out, []);
        
        // Graduados por especialidad
        fputcsv($out, ['Graduados por especialidad (grado = 0)']);
        fputcsv($out, ['Especialidad', 'Cantidad']);
        if (!empty($datos['graduados'])) { 
            foreach ($datos['graduados'] as $r) fputcsv($out, [$r['name'], (int)$r['cnt']]); 
        } else { 
            fputcsv($out, ['N/A', 0]); 
        }
        fputcsv($out, []);
        
        // Especialidades - estado
        fputcsv($out, ['Especialidades - estado']);
        fputcsv($out, ['Total especialidades', $datos['estadisticas_especialidades']['total_especialidades'] ?? 0]);
        fputcsv($out, ['Especialidades activas', $datos['estadisticas_especialidades']['activas'] ?? 0]);
        fputcsv($out, ['Especialidades inactivas', $datos['estadisticas_especialidades']['inactivas'] ?? 0]);
        fputcsv($out, []);
        
        // Listado de especialidades
        fputcsv($out, ['Listado de especialidades con alumnos vigentes']);
        fputcsv($out, ['ID','Especialidad','Activo','Alumnos vigentes']);
        foreach ($datos['especialidades_detalle'] as $r) {
            fputcsv($out, [
                (int)$r['id'], 
                $r['nombre'], 
                ((int)$r['activo'] === 1 ? 'ACTIVA' : 'INACTIVA'), 
                (int)$r['alumnos_vigentes']
            ]);
        }
        fputcsv($out, []);
        
        // Estados
        fputcsv($out, ['Estados (todos)']);
        fputcsv($out, ['Estado', 'Cantidad']);
        if (!empty($datos['estados'])) { 
            foreach ($datos['estados'] as $r) fputcsv($out, [$r['estado'], (int)$r['cnt']]); 
        } else { 
            fputcsv($out, ['N/A', 0]); 
        }
        fputcsv($out, []);
        
        // Estudiantes con notas menores a 60
        fputcsv($out, ['Estudiantes con notas menores a 60']);
        fputcsv($out, ['ID', 'Nombre', 'Apellidos', 'Especialidad', 'Grado', 'Asignatura', 'Nota']);
        foreach ($datos['suspensos'] as $s) { 
            fputcsv($out, [
                (int)$s['estudiante_id'], 
                $s['estudiante_nombre'], 
                $s['estudiante_apellidos'],
                $s['especialidad'],
                (int)$s['grado'],
                $s['asignatura'],
                (float)$s['nota']
            ]);
        }
        fputcsv($out, []);
        fputcsv($out, ['Generado en (UTC)', $now->format('Y-m-d H:i:s')]);
        
        fclose($out);
        exit;
    }
    
    private function obtenerPaletaColores() {
        return [
            '#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b',
            '#858796','#5a5c69','#2e59d9','#f6b2a1','#20c997'
        ];
    }
    
    private function registrarLog($accion, $descripcion) {
        try {
            $this->logModel->registrar(
                $_SESSION['user'],
                $_SESSION['rol'],
                $accion,
                $descripcion
            );
        } catch (\Exception $e) {
            error_log("Error registrando log: " . $e->getMessage());
        }
    }
    
    private function view($view, $data = []) {
        $data['base_url'] = BASE_URL;
        extract($data);
        
        $viewPath = dirname(dirname(dirname(__DIR__))) . "/app/views/{$view}.php";
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("Error: Vista no encontrada - {$viewPath}");
        }
    }
}