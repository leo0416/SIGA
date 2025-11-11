<?php
namespace Admin;

class BackupsController {
    private $backupModel;
    private $config;
    
    public function __construct() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
            header("Location: " . BASE_URL . "/");
            exit();
        }
        
        // Cargar configuración
        $this->config = require dirname(dirname(__DIR__)) . '/config/backups.php';
        $this->backupModel = new \Backup();
        
        // Generar token CSRF si no existe
        $this->generarCSRFToken();
    }
    
    public function index() {
        $mensajeExito = $_SESSION['mensajeExito'] ?? '';
        $mensajeError = $_SESSION['mensajeError'] ?? '';
        unset($_SESSION['mensajeExito'], $_SESSION['mensajeError']);

        // Procesar acciones AJAX
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $this->procesarAccionBackup();
            return;
        }

        // Obtener lista de backups para el dashboard
        $backups = $this->backupModel->listarBackups();
        $alertas = $this->backupModel->verificarEstadoBackups();
        $estadisticas = $this->backupModel->obtenerEstadisticas();
        
        // Obtener configuración automática para el resumen
        $configAutomatica = $this->backupModel->obtenerConfiguracionAutomatica();

        // Cargar vista
        $this->view('admin/backups/index', [
            'titulo' => 'Gestión de Backups',
            'mensajeExito' => $mensajeExito,
            'mensajeError' => $mensajeError,
            'backups' => $backups,
            'alertas' => $alertas,
            'estadisticas' => $estadisticas,
            'configAutomatica' => $configAutomatica,
            'csrf_token' => $_SESSION['csrf_token'] ?? ''
        ]);
    }
    
    public function automatico() {
        $mensajeExito = $_SESSION['mensajeExito'] ?? '';
        $mensajeError = $_SESSION['mensajeError'] ?? '';
        unset($_SESSION['mensajeExito'], $_SESSION['mensajeError']);

        // Procesar acciones AJAX
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $this->procesarAccionBackup();
            return;
        }

        // Obtener configuración actual
        $configAutomatica = $this->backupModel->obtenerConfiguracionAutomatica();

        // Cargar vista
        $this->view('admin/backups/automatico', [
            'titulo' => 'Configuración de Backup Automático',
            'mensajeExito' => $mensajeExito,
            'mensajeError' => $mensajeError,
            'configAutomatica' => $configAutomatica,
            'csrf_token' => $_SESSION['csrf_token'] ?? ''
        ]);
    }

    private function procesarAccionBackup() {
        // Verificar CSRF
        $this->verificarCSRF();
        
        $action = $_POST['action'];
        
        // Aplicar rate limiting (comentado para deshabilitar)
        // $this->verificarRateLimit($action);
        
        switch ($action) {
            case 'export':
                $this->procesarExport();
                break;
            case 'clean_db':
                $this->procesarLimpieza();
                break;
            case 'import':
                $this->procesarImport();
                break;
            case 'listar':
                $this->procesarListar();
                break;
            case 'eliminar':
                $this->procesarEliminar();
                break;
            case 'descargar':
                $this->procesarDescargar();
                break;
            case 'verificar':
                $this->procesarVerificacion();
                break;
            case 'config_automatico':
                $this->procesarConfiguracionAutomatica();
                break;
            case 'estado_automatico':
                $this->procesarEstadoAutomatico();
                break;
            case 'ejecutar_automatico':
                $this->procesarEjecucionAutomatica();
                break;
            default:
                $this->jsonResponse(['ok' => false, 'error' => 'Acción desconocida']);
        }
    }

    // ================= BACKUP AUTOMÁTICO =================

    private function procesarConfiguracionAutomatica() {
        $config = [
            'habilitado' => isset($_POST['habilitado']) && $_POST['habilitado'] === '1',
            'tipo' => $_POST['tipo'] ?? 'completo',
            'frecuencia' => $_POST['frecuencia'] ?? 'diario',
            'hora_ejecucion' => $_POST['hora_ejecucion'] ?? '02:00',
            'dia_semana' => intval($_POST['dia_semana'] ?? 1),
            'dia_mes' => intval($_POST['dia_mes'] ?? 1),
            'mantener_backups' => intval($_POST['mantener_backups'] ?? 30)
        ];

        $resultado = $this->backupModel->guardarConfiguracionAutomatica($config);
        
        if ($resultado['ok']) {
            $this->registrarLog('Configurar Backup Automático', 'Configuración actualizada: ' . $config['frecuencia'] . ' a las ' . $config['hora_ejecucion']);
            $this->jsonResponse([
                'ok' => true, 
                'message' => $resultado['message'],
                'configuracion' => $this->backupModel->obtenerEstadoAutomatico()
            ]);
        } else {
            $this->jsonResponse($resultado);
        }
    }

    private function procesarEstadoAutomatico() {
        $estado = $this->backupModel->obtenerEstadoAutomatico();
        $this->jsonResponse(['ok' => true, 'configuracion' => $estado]);
    }

    private function procesarEjecucionAutomatica() {
        $resultado = $this->backupModel->ejecutarBackupAutomatico();
        
        if ($resultado['ok']) {
            $this->registrarLog('Backup Automático Ejecutado', 'Backup automático ejecutado exitosamente');
            $this->jsonResponse([
                'ok' => true,
                'message' => 'Backup automático ejecutado correctamente',
                'file' => $resultado['file'],
                'backups' => $this->backupModel->listarBackups()
            ]);
        } else {
            $this->jsonResponse($resultado);
        }
    }

    private function procesarExport() {
        $result = $this->backupModel->exportarBaseDatos();
        
        if ($result['ok']) {
            $this->registrarLog('Exportar', "Copia generada: {$result['file']}");
            $this->jsonResponse([
                'ok' => true, 
                'message' => 'Copia de seguridad creada correctamente.', 
                'file' => $result['file'],
                'backups' => $this->backupModel->listarBackups() // Actualizar lista
            ]);
        } else {
            $this->jsonResponse(['ok' => false, 'error' => 'No fue posible crear la copia: ' . ($result['error'] ?? 'error desconocido')]);
        }
    }

    private function procesarLimpieza() {
        // Primero crear backup
        $backup = $this->backupModel->exportarBaseDatos();
        
        if (!$backup['ok']) {
            $this->jsonResponse(['ok' => false, 'error' => 'No se pudo crear la copia de seguridad previa. Operación cancelada.']);
        }

        // Luego limpiar base de datos
        $limpieza = $this->backupModel->limpiarBaseDatos();
        
        if ($limpieza['ok']) {
            $this->registrarLog('Limpiar DB', "Se eliminaron {$limpieza['dropped']} tablas. Backup previo: {$backup['file']}");
            $this->jsonResponse([
                'ok' => true, 
                'message' => "Se eliminaron {$limpieza['dropped']} tablas. Copia previa: {$backup['file']}.", 
                'backup' => $backup['file'], 
                'dropped' => $limpieza['dropped'],
                'backups' => $this->backupModel->listarBackups()
            ]);
        } else {
            $this->jsonResponse([
                'ok' => false, 
                'error' => 'Fallo al eliminar las tablas: ' . $limpieza['error'], 
                'backup' => $backup['file']
            ]);
        }
    }

    private function procesarImport() {
        if (empty($_POST['confirm']) || $_POST['confirm'] !== 'yes') {
            $this->jsonResponse(['ok' => false, 'confirm_needed' => true, 'message' => 'Confirme que desea reemplazar la base de datos actual.']);
        }

        if (!isset($_FILES['sqlfile']) || $_FILES['sqlfile']['error'] !== UPLOAD_ERR_OK) {
            $this->jsonResponse(['ok' => false, 'error' => 'Error al subir el archivo. Código: ' . ($_FILES['sqlfile']['error'] ?? 'no_file')]);
        }

        // Validar tipo de archivo
        $archivoInfo = pathinfo($_FILES['sqlfile']['name']);
        if (!in_array(strtolower($archivoInfo['extension'] ?? ''), ['sql', 'zip'])) {
            $this->jsonResponse(['ok' => false, 'error' => 'Solo se permiten archivos .sql o .zip']);
        }

        $importacion = $this->backupModel->importarBaseDatos($_FILES['sqlfile']['tmp_name']);
        
        if ($importacion['ok']) {
            $this->registrarLog('Importar', "Importación completada. Backup previo: " . ($importacion['backup_before_import'] ?? 'N/A'));
            $this->jsonResponse([
                'ok' => true, 
                'message' => 'Importación completada correctamente. La base de datos fue reemplazada.', 
                'backup_before_import' => $importacion['backup_before_import'] ?? null,
                'backups' => $this->backupModel->listarBackups()
            ]);
        } else {
            $this->registrarLog('Importar fallido', "Error: " . ($importacion['error'] ?? 'desconocido') . " Backup previo: " . ($importacion['backup'] ?? 'N/A'));
            $this->jsonResponse([
                'ok' => false,
                'error' => $importacion['error'] ?? 'Error durante la importación',
                'backup_before_import' => $importacion['backup'] ?? null,
                'restore_error' => $importacion['restore_error'] ?? null
            ]);
        }
    }

    private function procesarListar() {
        $backups = $this->backupModel->listarBackups();
        $this->jsonResponse(['ok' => true, 'backups' => $backups]);
    }

    private function procesarEliminar() {
        $nombre = $_POST['nombre'] ?? '';
        if (empty($nombre)) {
            $this->jsonResponse(['ok' => false, 'error' => 'Nombre de backup no especificado']);
        }

        $resultado = $this->backupModel->eliminarBackup($nombre);
        if ($resultado['ok']) {
            $this->registrarLog('Eliminar Backup', "Backup eliminado: {$nombre}");
            $this->jsonResponse([
                'ok' => true, 
                'message' => 'Backup eliminado correctamente.',
                'backups' => $this->backupModel->listarBackups()
            ]);
        } else {
            $this->jsonResponse(['ok' => false, 'error' => $resultado['error']]);
        }
    }

    private function procesarDescargar() {
        $nombre = $_POST['nombre'] ?? '';
        if (empty($nombre)) {
            $this->jsonResponse(['ok' => false, 'error' => 'Nombre de backup no especificado']);
        }

        $resultado = $this->backupModel->descargarBackup($nombre);
        if ($resultado['ok']) {
            // La descarga se maneja via headers
            exit;
        } else {
            $this->jsonResponse(['ok' => false, 'error' => $resultado['error']]);
        }
    }

    private function procesarVerificacion() {
        $nombre = $_POST['nombre'] ?? '';
        if (empty($nombre)) {
            $this->jsonResponse(['ok' => false, 'error' => 'Nombre de backup no especificado']);
        }

        $resultado = $this->backupModel->verificarIntegridad($nombre);
        $this->jsonResponse($resultado);
    }

    // ================= SEGURIDAD =================

    private function generarCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    private function verificarCSRF() {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $this->jsonResponse(['ok' => false, 'error' => 'Token de seguridad inválido. Recargue la página.']);
        }
    }

    private function verificarRateLimit($accion) {
        // Rate limiting deshabilitado
        return;
    }

    private function jsonResponse($data, $httpCode = 200) {
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        http_response_code($httpCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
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

    private function registrarLog($accion, $descripcion) {
        try {
            $logModel = new \Log();
            $logModel->registrar(
                $_SESSION['user'] ?? 'Sistema',
                $_SESSION['rol'] ?? 'sistema', 
                $accion, 
                $descripcion
            );
        } catch (\Exception $e) {
            error_log("LOG BACKUP: {$_SESSION['user']} ({$_SESSION['rol']}) - $accion: $descripcion");
        }
    }
}