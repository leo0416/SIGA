<?php
namespace Admin;

class EspecialidadesController {
    private $especialidadModel;
    private $logModel;
    
    public function __construct() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
            header("Location: " . BASE_URL . "/");
            exit();
        }
        
        $this->especialidadModel = new \Especialidad();
        $this->logModel = new \Log();
    }
    
    public function index() {
        $errores = [];
        $mensajes = [];
        
        // Procesar mensajes de sesión
        if (isset($_SESSION['mensaje_exito'])) {
            $mensajes[] = $_SESSION['mensaje_exito'];
            unset($_SESSION['mensaje_exito']);
        }
        if (isset($_SESSION['error'])) {
            $errores[] = $_SESSION['error'];
            unset($_SESSION['error']);
        }

        // Obtener filtros
        $filtro_busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
        $filtro_nivel = isset($_GET['filtro_nivel']) ? $_GET['filtro_nivel'] : '';
        $filtro_estado = isset($_GET['filtro_estado']) ? $_GET['filtro_estado'] : '';

        // Procesar formularios
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['accion_masiva'])) {
                $this->procesarAccionMasiva($filtro_busqueda, $filtro_nivel, $filtro_estado);
            } elseif (isset($_POST['editar_id'])) {
                $this->procesarEdicion($filtro_busqueda, $filtro_nivel, $filtro_estado);
            } else {
                $this->procesarCreacion($filtro_busqueda, $filtro_nivel, $filtro_estado);
            }
        }

        // Procesar acciones individuales por GET
        if (isset($_GET['eliminar']) && is_numeric($_GET['eliminar'])) {
            $this->procesarEliminacionIndividual($filtro_busqueda, $filtro_nivel, $filtro_estado);
        }
        if (isset($_GET['toggle_id']) && is_numeric($_GET['toggle_id'])) {
            $this->procesarCambioEstadoIndividual($filtro_busqueda, $filtro_nivel, $filtro_estado);
        }

        // Obtener especialidades filtradas
        $especialidades = $this->especialidadModel->obtenerConFiltros($filtro_busqueda, $filtro_nivel, $filtro_estado);
        
        // Obtener niveles permitidos
        $niveles = $this->especialidadModel->obtenerNiveles();
        
        // Obtener estadísticas
        $estadisticas = $this->especialidadModel->contarTotales();

        // Cargar vista
        $this->view('admin/especialidades/index', [
            'titulo' => 'Gestión de Especialidades',
            'especialidades' => $especialidades,
            'niveles' => $niveles,
            'filtro_busqueda' => $filtro_busqueda,
            'filtro_nivel' => $filtro_nivel,
            'filtro_estado' => $filtro_estado,
            'estadisticas' => $estadisticas,
            'errores' => $errores,
            'mensajes' => $mensajes
        ]);
    }

    private function procesarCreacion($filtro_busqueda, $filtro_nivel, $filtro_estado) {
        $nombre = trim($_POST['nueva'] ?? '');
        $nivel = trim($_POST['nivel'] ?? '');

        $nivelesPermitidos = $this->especialidadModel->obtenerNiveles();

        if ($nombre === '') {
            $_SESSION['error'] = "El nombre de la especialidad no puede estar vacío.";
        } elseif (!in_array($nivel, $nivelesPermitidos, true)) {
            $_SESSION['error'] = "Debe seleccionar un nivel educacional válido.";
        } elseif ($this->especialidadModel->existeDuplicado($nombre, $nivel)) {
            $_SESSION['error'] = "Ya existe una especialidad con ese nombre y nivel.";
        } else {
            $datos = [
                'nombre' => $nombre,
                'nivel' => $nivel,
                'activo' => 1
            ];

            if ($this->especialidadModel->create($datos)) {
                // Registrar log
                $this->registrarLog(
                    'Crear especialidad',
                    "Se creó la especialidad '{$nombre}' con nivel '{$nivel}'."
                );

                $_SESSION['mensaje_exito'] = "Especialidad creada correctamente.";
            } else {
                $_SESSION['error'] = "Error al crear la especialidad.";
            }
        }

        $this->redirigirConFiltros($filtro_busqueda, $filtro_nivel, $filtro_estado);
    }

    private function procesarEdicion($filtro_busqueda, $filtro_nivel, $filtro_estado) {
        $id = (int)($_POST['editar_id'] ?? 0);
        $nuevo_nombre = trim($_POST['editar_nombre'] ?? '');
        $nuevo_nivel = trim($_POST['editar_nivel'] ?? '');

        $nivelesPermitidos = $this->especialidadModel->obtenerNiveles();

        if ($id <= 0 || $nuevo_nombre === '') {
            $_SESSION['error'] = "Datos inválidos para actualizar la especialidad.";
            $this->redirigirConFiltros($filtro_busqueda, $filtro_nivel, $filtro_estado);
        } elseif (!in_array($nuevo_nivel, $nivelesPermitidos, true)) {
            $_SESSION['error'] = "Debe seleccionar un nivel válido al editar.";
            $this->redirigirConFiltros($filtro_busqueda, $filtro_nivel, $filtro_estado);
        }

        $especialidad = $this->especialidadModel->obtenerParaLog($id);
        if (!$especialidad) {
            $_SESSION['error'] = "Especialidad no encontrada para actualizar.";
            $this->redirigirConFiltros($filtro_busqueda, $filtro_nivel, $filtro_estado);
        }

        $anterior = $especialidad['nombre'];
        $anterior_nivel = $especialidad['nivel'];

        if ($anterior === $nuevo_nombre && $anterior_nivel === $nuevo_nivel) {
            $_SESSION['mensaje_exito'] = "No hubo cambios en la especialidad.";
        } elseif ($this->especialidadModel->existeDuplicado($nuevo_nombre, $nuevo_nivel, $id)) {
            $_SESSION['error'] = "Ya existe otra especialidad con ese nombre y nivel.";
        } else {
            if ($this->especialidadModel->update($id, [
                'nombre' => $nuevo_nombre,
                'nivel' => $nuevo_nivel
            ])) {
                // Registrar log
                $this->registrarLog(
                    'Modificar especialidad',
                    "Se modificó la especialidad '{$anterior}' ({$anterior_nivel}) por '{$nuevo_nombre}' ({$nuevo_nivel})."
                );

                $_SESSION['mensaje_exito'] = "Especialidad actualizada.";
            } else {
                $_SESSION['error'] = "No se pudo actualizar la especialidad.";
            }
        }

        $this->redirigirConFiltros($filtro_busqueda, $filtro_nivel, $filtro_estado);
    }

    private function procesarEliminacionIndividual($filtro_busqueda, $filtro_nivel, $filtro_estado) {
        $id = (int)$_GET['eliminar'];
        
        $especialidad = $this->especialidadModel->obtenerParaLog($id);
        if ($especialidad) {
            if ($this->especialidadModel->delete($id)) {
                // Registrar log
                $this->registrarLog(
                    'Eliminar especialidad',
                    "Se eliminó la especialidad '{$especialidad['nombre']}' ({$especialidad['nivel']})."
                );

                $_SESSION['mensaje_exito'] = "Especialidad eliminada.";
            } else {
                $_SESSION['error'] = "No se pudo eliminar la especialidad, puede tener datos relacionados.";
            }
        } else {
            $_SESSION['error'] = "Especialidad no encontrada.";
        }

        $this->redirigirConFiltros($filtro_busqueda, $filtro_nivel, $filtro_estado);
    }

    private function procesarCambioEstadoIndividual($filtro_busqueda, $filtro_nivel, $filtro_estado) {
        $id = (int)$_GET['toggle_id'];
        
        $especialidad = $this->especialidadModel->obtenerParaLog($id);
        if ($especialidad) {
            $nuevo_estado = $especialidad['activo'] ? 0 : 1;
            $accion_texto = $nuevo_estado ? 'habilitar' : 'deshabilitar';
            
            if ($this->especialidadModel->cambiarEstado($id, $nuevo_estado)) {
                // Registrar log
                $this->registrarLog(
                    ucfirst($accion_texto) . ' especialidad',
                    "Se {$accion_texto} la especialidad '{$especialidad['nombre']}' ({$especialidad['nivel']})."
                );

                $_SESSION['mensaje_exito'] = "Especialidad {$accion_texto}.";
            } else {
                $_SESSION['error'] = "Error al {$accion_texto} la especialidad.";
            }
        } else {
            $_SESSION['error'] = "Especialidad no encontrada.";
        }

        $this->redirigirConFiltros($filtro_busqueda, $filtro_nivel, $filtro_estado);
    }

    private function procesarAccionMasiva($filtro_busqueda, $filtro_nivel, $filtro_estado) {
        $accion = $_POST['accion_masiva'] ?? '';
        $especialidades_ids = $_POST['especialidades_seleccionadas'] ?? [];
        
        if (empty($especialidades_ids)) {
            $_SESSION['error'] = "No se seleccionaron especialidades para la acción masiva.";
        } elseif (!$accion) {
            $_SESSION['error'] = "Acción masiva no válida.";
        } else {
            // Convertir a enteros
            $especialidades_ids = array_map('intval', $especialidades_ids);
            
            if ($this->especialidadModel->accionMasiva($especialidades_ids, $accion)) {
                // Registrar log
                $accion_texto = $accion === 'eliminar' ? 'eliminar' : ($accion === 'habilitar' ? 'habilitar' : 'deshabilitar');
                $this->registrarLog(
                    ucfirst($accion_texto) . ' especialidades masivamente',
                    "Se ejecutó acción masiva '{$accion}' sobre " . count($especialidades_ids) . " especialidades."
                );

                $_SESSION['mensaje_exito'] = "Especialidades {$accion_texto} correctamente.";
            } else {
                $_SESSION['error'] = "Error al ejecutar la acción masiva.";
            }
        }

        $this->redirigirConFiltros($filtro_busqueda, $filtro_nivel, $filtro_estado);
    }

    private function redirigirConFiltros($busqueda, $nivel, $estado) {
        $params = [];
        if (!empty($busqueda)) $params[] = "busqueda=" . urlencode($busqueda);
        if (!empty($nivel)) $params[] = "filtro_nivel=" . urlencode($nivel);
        if (!empty($estado)) $params[] = "filtro_estado=" . urlencode($estado);
        
        $query_string = $params ? "?" . implode("&", $params) : "";
        
        header("Location: " . BASE_URL . "/admin/especialidades" . $query_string);
        exit();
    }

    private function registrarLog($accion, $descripcion) {
        try {
            $this->logModel->registrar(
                $_SESSION['user'],
                $_SESSION['rol'],
                $accion,
                $descripcion
            );
        } catch (Exception $e) {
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