<?php
class AuthController {
    private $usuarioModel;
    private $estudianteModel;
    private $asignaturaModel;
    private $especialidadModel;
    
    public function __construct() {
        $this->usuarioModel = new Usuario();
        
        // Inicializar otros modelos si existen
        if (class_exists('Estudiante')) {
            $this->estudianteModel = new Estudiante();
        }
        if (class_exists('Asignatura')) {
            $this->asignaturaModel = new Asignatura();
        }
        if (class_exists('Especialidad')) {
            $this->especialidadModel = new Especialidad();
        }
    }
    
    public function login() {
        // Si ya está logueado, redirigir al panel
        if (isset($_SESSION['user'])) {
            header("Location: " . BASE_URL . "/panel");
            exit();
        }
        
        // Mostrar mensaje de logout si existe
        $mensajeLogout = '';
        $tipoMensaje = '';
        if (isset($_GET['logout']) && $_GET['logout'] == '1') {
            $mensajeLogout = '¡Sesión cerrada correctamente! Gracias por usar SIGA.';
            $tipoMensaje = 'success';
        }
        
        // Inicializar variables para la vista
        $data = [
            'titulo' => 'Iniciar Sesión',
            'mensaje' => '',
            'showDisabledNotice' => false,
            'error' => '',
            'mensajeLogout' => $mensajeLogout,
            'tipoMensaje' => $tipoMensaje
        ];
        
        $this->view('auth/login', $data);
    }
    
    public function procesarLogin() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $user = trim($_POST["user"] ?? '');
            $pass = $_POST["pass"] ?? '';
            
            if ($user && $pass) {
                $usuario = $this->usuarioModel->buscarPorUser($user);
                
                if ($usuario && $this->usuarioModel->verificarPassword($pass, $usuario['pass'])) {
                    // Verificar si el usuario está activo
                    $activo = $usuario['activo'] ?? 1;
                    
                    if (!$activo) {
                        $data = [
                            'titulo' => 'Iniciar Sesión',
                            'mensaje' => '❌ Usuario deshabilitado. Contacte al administrador.',
                            'showDisabledNotice' => true,
                            'error' => 'disabled',
                            'mensajeLogout' => '',
                            'tipoMensaje' => ''
                        ];
                        $this->view('auth/login', $data);
                        return;
                    }
                    
                    // Iniciar sesión
                    $_SESSION['user'] = $usuario['user'];
                    $_SESSION['rol'] = $usuario['rol'];
                    $_SESSION['user_id'] = $usuario['id'];
                    
                    // Registrar log de inicio de sesión
                    if (class_exists('Log')) {
                        $logModel = new Log();
                        $logModel->registrar(
                            $usuario['user'],
                            $usuario['rol'],
                            'Inicio de sesión',
                            'El usuario inició sesión en el sistema'
                        );
                    }
                    
                    // Actualizar último acceso
                    $this->usuarioModel->actualizarUltimoAcceso($usuario['id']);
                    
                    // Redirigir según el rol
                    header("Location: " . BASE_URL . "/panel");
                    exit();
                } else {
                    $data = [
                        'titulo' => 'Iniciar Sesión',
                        'mensaje' => "❌ Usuario o contraseña incorrectos.",
                        'showDisabledNotice' => false,
                        'error' => 'credentials',
                        'mensajeLogout' => '',
                        'tipoMensaje' => ''
                    ];
                    $this->view('auth/login', $data);
                }
            } else {
                $data = [
                    'titulo' => 'Iniciar Sesión',
                    'mensaje' => "⚠️ Por favor, complete todos los campos.",
                    'showDisabledNotice' => false,
                    'error' => 'empty',
                    'mensajeLogout' => '',
                    'tipoMensaje' => ''
                ];
                $this->view('auth/login', $data);
            }
        } else {
            header("Location: " . BASE_URL . "/");
            exit();
        }
    }
    
    public function logout() {
        // Registrar log de cierre de sesión si existe el modelo Log
        if (isset($_SESSION['user']) && class_exists('Log')) {
            $logModel = new Log();
            $logModel->registrar(
                $_SESSION['user'],
                $_SESSION['rol'] ?? '',
                'Cierre de sesión',
                'El usuario cerró sesión en el sistema'
            );
        }
        
        // Limpiar todas las variables de sesión
        $_SESSION = [];
        
        // Destruir la sesión
        session_destroy();
        
        // Redirigir al login con mensaje de despedida
        header("Location: " . BASE_URL . "/?logout=1");
        exit();
    }
    
    public function panel() {
        // Verificar autenticación
        if (!isset($_SESSION['user'])) {
            header("Location: " . BASE_URL . "/");
            exit();
        }
        
        // Obtener estadísticas
        $estadisticas = $this->obtenerEstadisticas();
        
        // Determinar qué vista cargar según el rol
        $vista = $_SESSION['rol'] === 'administrador' ? 'auth/panel_admin' : 'auth/panel';
        
        $this->view($vista, [
            'titulo' => 'Panel de Control',
            'usuario' => $_SESSION['user'],
            'rol' => $_SESSION['rol'],
            'estadisticas' => $estadisticas
        ]);
    }
    
    private function obtenerEstadisticas() {
        $estadisticas = [
            'usuarios_activos' => 0,
            'estudiantes' => 0,
            'asignaturas' => 0,
            'especialidades' => 0,
            'administradores' => 0,
            'secretarias' => 0
        ];
        
        try {
            // Usuarios activos
            if ($this->usuarioModel) {
                $estadisticas['usuarios_activos'] = $this->usuarioModel->contarUsuariosActivos();
                $estadisticas['administradores'] = $this->usuarioModel->contarPorRol('administrador');
                $estadisticas['secretarias'] = $this->usuarioModel->contarPorRol('secretaria');
            }
            
            // Estudiantes - contar directamente desde la tabla estudiantes
            $estadisticas['estudiantes'] = $this->contarEstudiantesDirectamente();
            
            // Asignaturas - contar directamente desde la tabla asignaturas
            $estadisticas['asignaturas'] = $this->contarAsignaturasDirectamente();
            
            // Especialidades - contar directamente desde la tabla especialidades
            $estadisticas['especialidades'] = $this->contarEspecialidadesDirectamente();
            
        } catch (Exception $e) {
            // En caso de error, mostrar 0 pero loguear el error
            error_log("Error obteniendo estadísticas: " . $e->getMessage());
        }
        
        return $estadisticas;
    }
    
    private function contarEstudiantesDirectamente() {
        try {
            $db = Database::getInstance()->getConnection();
            
            // Primero intentar con campo activo
            try {
                $stmt = $db->prepare("SELECT COUNT(*) as total FROM estudiantes WHERE COALESCE(activo, 1) = 1");
                $stmt->execute();
                $result = $stmt->fetch();
                return $result['total'] ?? 0;
            } catch (Exception $e) {
                // Si falla, intentar sin el campo activo
                $stmt = $db->prepare("SELECT COUNT(*) as total FROM estudiantes");
                $stmt->execute();
                $result = $stmt->fetch();
                return $result['total'] ?? 0;
            }
            
        } catch (Exception $e) {
            error_log("Error contando estudiantes: " . $e->getMessage());
            return 0;
        }
    }
    
    private function contarAsignaturasDirectamente() {
        try {
            $db = Database::getInstance()->getConnection();
            
            // Primero intentar con campo activo
            try {
                $stmt = $db->prepare("SELECT COUNT(*) as total FROM asignaturas WHERE COALESCE(activo, 1) = 1");
                $stmt->execute();
                $result = $stmt->fetch();
                return $result['total'] ?? 0;
            } catch (Exception $e) {
                // Si falla, intentar sin el campo activo
                $stmt = $db->prepare("SELECT COUNT(*) as total FROM asignaturas");
                $stmt->execute();
                $result = $stmt->fetch();
                return $result['total'] ?? 0;
            }
            
        } catch (Exception $e) {
            error_log("Error contando asignaturas: " . $e->getMessage());
            return 0;
        }
    }
    
    private function contarEspecialidadesDirectamente() {
        try {
            $db = Database::getInstance()->getConnection();
            
            // Primero intentar contar todas las especialidades sin filtro activo
            try {
                $stmt = $db->prepare("SELECT COUNT(*) as total FROM especialidades");
                $stmt->execute();
                $result = $stmt->fetch();
                $total = $result['total'] ?? 0;
                
                // Si hay más de 0, retornar ese valor
                if ($total > 0) {
                    return $total;
                }
                
            } catch (Exception $e) {
                error_log("Error contando especialidades (sin filtro): " . $e->getMessage());
            }
            
            // Si llegamos aquí, intentar con campo activo
            try {
                $stmt = $db->prepare("SELECT COUNT(*) as total FROM especialidades WHERE COALESCE(activo, 1) = 1");
                $stmt->execute();
                $result = $stmt->fetch();
                return $result['total'] ?? 0;
            } catch (Exception $e) {
                error_log("Error contando especialidades (con filtro activo): " . $e->getMessage());
                return 0;
            }
            
        } catch (Exception $e) {
            error_log("Error general contando especialidades: " . $e->getMessage());
            return 0;
        }
    }
    
    public function test() {
        echo "Test route working!";
    }
    
    private function view($view, $data = []) {
        $data['base_url'] = BASE_URL;
        extract($data);
        
        $viewPath = dirname(__DIR__) . "/views/{$view}.php";
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("Error: Vista no encontrada - {$viewPath}");
        }
    }
}