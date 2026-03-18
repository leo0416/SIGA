<?php
session_start();

// Configuración básica
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Definir constante BASE_URL
define('BASE_URL', '/SIGA');

// Función para manejar errores de forma segura
function handleFatalError($message = 'Error interno del servidor') {
    error_log("Error fatal: " . $message);
    http_response_code(500);

    // Intentar cargar el ErrorController
    $errorControllerPath = dirname(__DIR__) . '/app/controllers/ErrorController.php';
    if (file_exists($errorControllerPath)) {
        require_once $errorControllerPath;
        if (class_exists('ErrorController')) {
            $errorController = new ErrorController();
            $errorController->show500();
            exit;
        }
    }

    // Fallback básico si ErrorController no existe
    echo '<!DOCTYPE html>
    <html>
        <head><title>Error 500</title></head>
        <body>
            <h1>Error 500 - Error interno del servidor</h1>
            <p>Ha ocurrido un error inesperado.</p>
            <a href="' . BASE_URL . '/">Volver al inicio</a>
        </body>
    </html>';
    exit;
}

// Manejar errores globalmente
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr en $errfile línea $errline");

    // Mostrar error 500 para errores críticos
    if (in_array($errno, [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        handleFatalError($errstr);
    }
    return false; // Permitir que el manejo de errores normal continúe
});

// Manejar excepciones no capturadas
set_exception_handler(function($exception) {
    error_log("Excepción no capturada: " . $exception->getMessage());
    handleFatalError($exception->getMessage());
});

// Autoloader mejorado con namespaces - ACTUALIZADO CON NUEVAS RUTAS
spl_autoload_register(function($class) {
    $baseDir = dirname(__DIR__); // Sube a la raíz del proyecto

    // Convertir namespace a ruta de archivo
    $classPath = str_replace('\\', '/', $class);

    $paths = [
        '/app/core/',
        '/app/controllers/',
        '/app/models/',
        '/app/controllers/Admin/',
        '/app/controllers/Secretaria/',
        '/app/models/Secretaria/'
    ];

    foreach ($paths as $path) {
        $file = $baseDir . $path . $classPath . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }

    // Intentar sin el namespace completo
    $className = basename($classPath);
    foreach ($paths as $path) {
        $file = $baseDir . $path . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }

    // Si no se encuentra la clase, mostrar error 500
    error_log("Clase no encontrada: $class");
    handleFatalError("Clase $class no encontrada");
});

// Cargar configuración de BD si existe
$dbConfigPath = dirname(__DIR__) . '/app/config/database.php';
if (file_exists($dbConfigPath)) {
    require_once $dbConfigPath;
}

// Obtener URL manualmente
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$basePath = BASE_URL;

// Remover BASE_URL
if (strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}

// Remover query string y asegurar formato
$requestUri = strtok($requestUri, '?');
if ($requestUri === '' || $requestUri === '/public' || $requestUri === '/public/') {
    $requestUri = '/';
}

// Verificar si la base de datos existe antes de continuar
try {
    // Intentar obtener la instancia de la base de datos
    $db = Database::getInstance();
} catch (Exception $e) {
    if ($e->getMessage() === 'DB_NOT_FOUND') {
        // La base de datos no existe, redirigir a instalación
        $path = $requestUri; // ya sin query string
        if ($path !== '/install' && $path !== '/install/create' && $path !== '/install/import') {
            header("Location: " . BASE_URL . "/install");
            exit;
        }
    } else {
        // Otro error, manejarlo
        handleFatalError($e->getMessage());
    }
}

// Cargar el Router
$routerPath = dirname(__DIR__) . '/app/core/Router.php';
if (!file_exists($routerPath)) {
    handleFatalError("Router no encontrado");
}
require_once $routerPath;

// Create router and define routes
$router = new Router();

// ============================================================
// RUTAS DE INSTALACIÓN (deben ir antes que las demás)
// ============================================================
$router->add('GET', '/install', 'InstallController@index');
$router->add('POST', '/install/create', 'InstallController@create');
$router->add('POST', '/install/import', 'InstallController@import');

// Rutas de autenticación
$router->add('GET', '/', 'AuthController@login');
$router->add('POST', '/login', 'AuthController@procesarLogin');
$router->add('GET', '/logout', 'AuthController@logout');
$router->add('GET', '/panel', 'AuthController@panel');
$router->add('GET', '/test', 'AuthController@test');

// Ruta específica para panel de admin
$router->add('GET', '/admin/inicio', 'AuthController@panel');

// Rutas de administración - Usuarios
$router->add('GET', '/admin/usuarios', 'Admin/UsuariosController@index');
$router->add('GET', '/admin/usuarios/crear', 'Admin/UsuariosController@crear');
$router->add('POST', '/admin/usuarios/crear', 'Admin/UsuariosController@crear');
$router->add('GET', '/admin/usuarios/editar', 'Admin/UsuariosController@editar');
$router->add('POST', '/admin/usuarios/actualizar', 'Admin/UsuariosController@actualizar');
$router->add('GET', '/admin/usuarios/confirmar-edicion', 'Admin/UsuariosController@confirmarEdicion');
$router->add('POST', '/admin/usuarios/confirmar-edicion', 'Admin/UsuariosController@confirmarEdicion');

// Rutas de administración - Backups
$router->add('GET', '/admin/backups', 'Admin/BackupsController@index');
$router->add('POST', '/admin/backups', 'Admin/BackupsController@index');
$router->add('GET', '/admin/backups/automatico', 'Admin/BackupsController@automatico');
$router->add('POST', '/admin/backups/automatico', 'Admin/BackupsController@automatico');

// Rutas de administración (placeholders para otros módulos)
$router->add('GET', '/admin/asignaturas', 'Admin/AsignaturasController@index');
$router->add('GET', '/admin/especialidades', 'Admin/EspecialidadesController@index');
$router->add('GET', '/admin/logs', 'Admin/LogsController@index');
$router->add('GET', '/admin/estadisticas', 'Admin/EstadisticasController@index');

// Rutas de logs
$router->add('GET', '/admin/logs', 'Admin/LogsController@index');
$router->add('POST', '/admin/logs', 'Admin/LogsController@index');

// Rutas de asignaturas
$router->add('GET', '/admin/asignaturas', 'Admin/AsignaturasController@index');
$router->add('POST', '/admin/asignaturas', 'Admin/AsignaturasController@index');

// Rutas de especialidades
$router->add('GET', '/admin/especialidades', 'Admin/EspecialidadesController@index');
$router->add('POST', '/admin/especialidades', 'Admin/EspecialidadesController@index');

// Rutas de estadísticas
$router->add('GET', '/admin/estadisticas', 'Admin/EstadisticasController@index');

// ============================================================================
// RUTAS PARA SECRETARÍA - CORREGIDAS
// ============================================================================

// Ruta principal de secretaría
$router->add('GET', '/secretaria/panel', 'AuthController@panel');

// Rutas de matrícula
$router->add('GET', '/secretaria/estudiantes/matricular', 'Secretaria/EstudiantesController@matricular');
$router->add('POST', '/secretaria/estudiantes/matricular', 'Secretaria/EstudiantesController@matricular');

// Rutas adicionales para secretaría (placeholders)
$router->add('GET', '/secretaria/estudiantes/foto/{id}', 'Secretaria/EstudiantesController@foto');
$router->add('GET', '/secretaria/estudiantes/perfil/{id}', 'Secretaria/EstudiantesController@perfil');
$router->add('POST', '/secretaria/estudiantes/perfil/{id}', 'Secretaria/EstudiantesController@perfil');
$router->add('GET', '/secretaria/estudiantes', 'Secretaria/EstudiantesController@index');
$router->add('GET', '/secretaria/estudiantes/listado', 'Secretaria/EstudiantesController@listado');
$router->add('GET', '/secretaria/bajas', 'Secretaria/EstudiantesController@bajas');
$router->add('GET', '/secretaria/certificados', 'Secretaria/EstudiantesController@certificados');

// Rutas para editar matrícula (perfil -> editar)
$router->add('GET', '/secretaria/estudiantes/editar/{id}', 'Secretaria/EstudiantesController@editar');
$router->add('POST', '/secretaria/estudiantes/editar/{id}', 'Secretaria/EstudiantesController@editar');

// NUEVA RUTA: Detalles de estudiante dado de baja
$router->add('GET', '/secretaria/estudiantes/detalles-baja/{id}', 'Secretaria/EstudiantesController@detallesBaja');

// Rutas de notas para secretaría
$router->add('GET', '/secretaria/notas/registro-masivo', 'Secretaria/NotasController@registroMasivo');
$router->add('POST', '/secretaria/notas/registro-masivo', 'Secretaria/NotasController@registroMasivo');
$router->add('GET', '/secretaria/notas/procesar-promociones', 'Secretaria/NotasController@procesarPromociones');
$router->add('POST', '/secretaria/notas/procesar-promociones', 'Secretaria/NotasController@procesarPromociones');
$router->add('GET', '/secretaria/notas/adicionar', 'Secretaria/NotasController@adicionar');
$router->add('POST', '/secretaria/notas/adicionar', 'Secretaria/NotasController@adicionar');

// Rutas de certificados para secretaría
$router->add('GET', '/secretaria/certificados', 'Secretaria/CertificadosController@index');
$router->add('GET', '/secretaria/certificados/generar', 'Secretaria/CertificadosController@generar'); // Para futuro desarrollo

// ============================================================================
// FIN DE RUTAS PARA SECRETARÍA
// ============================================================================

// Rutas de errores personalizadas
$router->add('GET', '/error/403', 'ErrorController@show403');
$router->add('GET', '/error/404', 'ErrorController@show404');
$router->add('GET', '/error/500', 'ErrorController@show500');

// Proteger acceso directo a storage
if (preg_match('#^/storage(/|$)#', $requestUri)) {
    require_once dirname(__DIR__) . '/app/controllers/ErrorController.php';
    if (class_exists('ErrorController')) {
        $errorController = new ErrorController();
        $errorController->show403();
        exit;
    } else {
        http_response_code(403);
        include dirname(__DIR__) . '/app/views/errors/403.php';
        exit;
    }
}

// Procesar ruta
try {
    $router->dispatchWithUrl($requestUri);
} catch (Exception $e) {
    error_log("Error en el enrutador: " . $e->getMessage());
    handleFatalError($e->getMessage());
}