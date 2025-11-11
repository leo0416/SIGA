<?php
namespace Admin;

class LogsController {
    private $logModel;
    private $usuarioModel;
    
    public function __construct() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
            header("Location: " . BASE_URL . "/");
            exit();
        }
        
        $this->logModel = new \Log();
        $this->usuarioModel = new \Usuario();
    }
    
    public function index() {
        // Procesar reinicio de filtros
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
            header("Location: " . BASE_URL . "/admin/logs");
            exit();
        }

        // Obtener lista de usuarios agrupados por rol
        $usuarios_por_rol = $this->obtenerUsuariosPorRol();

        // Procesar filtros del formulario
        $filtros = $this->obtenerFiltros();

        // Configuración de paginación
        $limite = 15; // Número de registros por página
        $pagina_actual = $this->obtenerPaginaActual();
        $offset = ($pagina_actual - 1) * $limite;

        // Obtener logs con filtros aplicados y paginación
        $resultados = $this->logModel->obtenerConFiltros($filtros, $limite, $offset);
        $logs = $resultados['logs'];
        $total_registros = $resultados['total'];

        // Calcular total de páginas
        $total_paginas = ceil($total_registros / $limite);

        // Asegurar que la página actual sea válida
        if ($pagina_actual > $total_paginas && $total_paginas > 0) {
            $pagina_actual = $total_paginas;
            // Redirigir a la página válida
            header("Location: " . BASE_URL . "/admin/logs?" . http_build_query(array_merge($_GET, ['pagina' => $pagina_actual])));
            exit();
        }

        // Contar filtros activos
        $filtrosActivos = $this->contarFiltrosActivos($filtros);

        // Cargar vista
        $this->view('admin/logs/index', [
            'titulo' => 'Registro de Operaciones',
            'logs' => $logs,
            'usuarios_por_rol' => $usuarios_por_rol,
            'filtros' => $filtros,
            'filtrosActivos' => $filtrosActivos,
            'pagina_actual' => $pagina_actual,
            'total_paginas' => $total_paginas,
            'total_registros' => $total_registros,
            'limite' => $limite
        ]);
    }

    private function obtenerUsuariosPorRol() {
        $usuarios_por_rol = [];
        $usuarios = $this->usuarioModel->all();
        
        foreach ($usuarios as $usuario) {
            $rol = $usuario['rol'] ?? 'Sin rol';
            if (!isset($usuarios_por_rol[$rol])) {
                $usuarios_por_rol[$rol] = [];
            }
            $usuarios_por_rol[$rol][] = $usuario['user'];
        }
        
        return $usuarios_por_rol;
    }

    private function obtenerFiltros() {
        // Usar GET en lugar de POST para mantener los parámetros en la URL
        return [
            'usuario' => $_GET['usuario'] ?? '',
            'fecha_inicio' => $_GET['fecha_inicio'] ?? '',
            'fecha_fin' => $_GET['fecha_fin'] ?? ''
        ];
    }

    private function obtenerPaginaActual() {
        $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
        return $pagina > 0 ? $pagina : 1;
    }

    private function contarFiltrosActivos($filtros) {
        $contador = 0;
        if (!empty($filtros['usuario'])) $contador++;
        if (!empty($filtros['fecha_inicio'])) $contador++;
        if (!empty($filtros['fecha_fin'])) $contador++;
        return $contador;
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