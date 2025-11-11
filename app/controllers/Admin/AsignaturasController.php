<?php
namespace Admin;

class AsignaturasController {
    private $asignaturaModel;
    private $especialidadModel;
    private $logModel;
    
    public function __construct() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
            header("Location: " . BASE_URL . "/");
            exit();
        }
        
        $this->asignaturaModel = new \Asignatura();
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
        $filtro_esp = isset($_GET['especialidad']) && $_GET['especialidad'] !== '' ? (int)$_GET['especialidad'] : 0;
        $filtro_grado = isset($_GET['grado']) && $_GET['grado'] !== '' ? (int)$_GET['grado'] : 0;

        // Obtener especialidades para el selector
        $especialidades = $this->especialidadModel->todas();
        $especialidades_array = [];
        foreach ($especialidades as $esp) {
            $especialidades_array[$esp['id']] = $esp['nombre'];
        }

        // Procesar formularios
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['accion_masiva'])) {
                $this->procesarAccionMasiva($filtro_esp, $filtro_grado);
            } elseif (isset($_POST['editar_id'])) {
                $this->procesarEdicion($filtro_esp, $filtro_grado);
            } else {
                $this->procesarCreacion($filtro_esp, $filtro_grado);
            }
        }

        // Procesar acciones individuales por GET
        if (isset($_GET['eliminar']) && is_numeric($_GET['eliminar'])) {
            $this->procesarEliminacionIndividual($filtro_esp, $filtro_grado);
        }
        if (isset($_GET['activar']) && is_numeric($_GET['activar'])) {
            $this->procesarCambioEstadoIndividual($filtro_esp, $filtro_grado, 'activar');
        }
        if (isset($_GET['inactivar']) && is_numeric($_GET['inactivar'])) {
            $this->procesarCambioEstadoIndividual($filtro_esp, $filtro_grado, 'inactivar');
        }

        // Obtener asignaturas filtradas
        $asignaturas = [];
        if ($filtro_esp > 0 && $filtro_grado > 0) {
            $asignaturas = $this->asignaturaModel->obtenerConFiltros($filtro_esp, $filtro_grado);
        }

        // Cargar vista
        $this->view('admin/asignaturas/index', [
            'titulo' => 'Gestión de Asignaturas',
            'especialidades' => $especialidades_array,
            'filtro_esp' => $filtro_esp,
            'filtro_grado' => $filtro_grado,
            'asignaturas' => $asignaturas,
            'errores' => $errores,
            'mensajes' => $mensajes
        ]);
    }

    private function procesarCreacion($filtro_esp, $filtro_grado) {
        $nombre = trim($_POST['nombre'] ?? '');
        $especialidad_id = (int)($_POST['especialidad'] ?? 0);
        $grado = (int)($_POST['grado'] ?? 0);

        if ($nombre === '' || $especialidad_id <= 0 || $grado < 1 || $grado > 3) {
            $_SESSION['error'] = "Todos los campos son obligatorios y deben ser válidos.";
        } elseif ($this->asignaturaModel->existeDuplicado($nombre, $especialidad_id, $grado)) {
            $_SESSION['error'] = "Ya existe una asignatura con ese nombre en esa especialidad y grado.";
        } else {
            $datos = [
                'nombre' => $nombre,
                'especialidad_id' => $especialidad_id,
                'grado' => $grado,
                'estado' => 'ACTIVA'
            ];

            if ($this->asignaturaModel->create($datos)) {
                // Registrar log
                $especialidad_nombre = $this->especialidadModel->obtenerNombre($especialidad_id);
                $this->registrarLog(
                    'Crear asignatura',
                    "Se creó la asignatura '{$nombre}' en la especialidad '{$especialidad_nombre}' (grado {$grado})."
                );

                $_SESSION['mensaje_exito'] = "Asignatura creada correctamente.";
            } else {
                $_SESSION['error'] = "Error al crear la asignatura.";
            }
        }

        $this->redirigirConFiltros($filtro_esp, $filtro_grado);
    }

    private function procesarEdicion($filtro_esp, $filtro_grado) {
        $id = (int)($_POST['editar_id'] ?? 0);
        $nuevo_nombre = trim($_POST['editar_nombre'] ?? '');

        if ($id <= 0 || $nuevo_nombre === '') {
            $_SESSION['error'] = "Datos inválidos para actualizar la asignatura.";
            $this->redirigirConFiltros($filtro_esp, $filtro_grado);
        }

        $asignatura = $this->asignaturaModel->obtenerParaLog($id);
        if (!$asignatura) {
            $_SESSION['error'] = "Asignatura no encontrada para actualizar.";
            $this->redirigirConFiltros($filtro_esp, $filtro_grado);
        }

        $anterior = $asignatura['nombre'];
        $especialidad_id = $asignatura['especialidad_id'];
        $grado = $asignatura['grado'];

        if ($anterior === $nuevo_nombre) {
            $_SESSION['mensaje_exito'] = "No hubo cambios en la asignatura.";
        } elseif ($this->asignaturaModel->existeDuplicado($nuevo_nombre, $especialidad_id, $grado, $id)) {
            $_SESSION['error'] = "Ya existe otra asignatura con ese nombre en la misma especialidad y grado.";
        } else {
            if ($this->asignaturaModel->update($id, ['nombre' => $nuevo_nombre])) {
                // Registrar log
                $especialidad_nombre = $this->especialidadModel->obtenerNombre($especialidad_id);
                $this->registrarLog(
                    'Modificar asignatura',
                    "Se modificó la asignatura '{$anterior}' por '{$nuevo_nombre}' en la especialidad '{$especialidad_nombre}' (grado {$grado})."
                );

                $_SESSION['mensaje_exito'] = "Asignatura actualizada.";
            } else {
                $_SESSION['error'] = "No se pudo actualizar la asignatura.";
            }
        }

        $this->redirigirConFiltros($filtro_esp, $filtro_grado);
    }

    private function procesarEliminacionIndividual($filtro_esp, $filtro_grado) {
        $id = (int)$_GET['eliminar'];
        
        $asignatura = $this->asignaturaModel->obtenerParaLog($id);
        if ($asignatura) {
            if ($this->asignaturaModel->delete($id)) {
                // Registrar log
                $especialidad_nombre = $this->especialidadModel->obtenerNombre($asignatura['especialidad_id']);
                $this->registrarLog(
                    'Eliminar asignatura',
                    "Se eliminó la asignatura '{$asignatura['nombre']}' de la especialidad '{$especialidad_nombre}' (grado {$asignatura['grado']})."
                );

                $_SESSION['mensaje_exito'] = "Asignatura eliminada.";
            } else {
                $_SESSION['error'] = "No se pudo eliminar la asignatura, puede tener datos relacionados.";
            }
        } else {
            $_SESSION['error'] = "Asignatura no encontrada.";
        }

        $this->redirigirConFiltros($filtro_esp, $filtro_grado);
    }

    private function procesarCambioEstadoIndividual($filtro_esp, $filtro_grado, $accion) {
        $id = (int)($_GET[$accion] ?? 0);
        $nuevo_estado = $accion === 'activar' ? 'ACTIVA' : 'INACTIVA';
        $accion_texto = $accion === 'activar' ? 'activar' : 'inactivar';
        
        $asignatura = $this->asignaturaModel->obtenerParaLog($id);
        if ($asignatura) {
            if ($this->asignaturaModel->cambiarEstado($id, $nuevo_estado)) {
                // Registrar log
                $especialidad_nombre = $this->especialidadModel->obtenerNombre($asignatura['especialidad_id']);
                $this->registrarLog(
                    ucfirst($accion) . ' asignatura',
                    "Se {$accion_texto} la asignatura '{$asignatura['nombre']}' en la especialidad '{$especialidad_nombre}' (grado {$asignatura['grado']})."
                );

                $_SESSION['mensaje_exito'] = "Asignatura {$accion_texto}.";
            } else {
                $_SESSION['error'] = "Error al {$accion_texto} la asignatura.";
            }
        } else {
            $_SESSION['error'] = "Asignatura no encontrada.";
        }

        $this->redirigirConFiltros($filtro_esp, $filtro_grado);
    }

    private function procesarAccionMasiva($filtro_esp, $filtro_grado) {
        $accion = $_POST['accion_masiva'] ?? '';
        $asignaturas_ids = $_POST['asignaturas_seleccionadas'] ?? [];
        
        if (empty($asignaturas_ids)) {
            $_SESSION['error'] = "No se seleccionaron asignaturas para la acción masiva.";
        } elseif (!$accion) {
            $_SESSION['error'] = "Acción masiva no válida.";
        } else {
            // Convertir a enteros
            $asignaturas_ids = array_map('intval', $asignaturas_ids);
            
            if ($this->asignaturaModel->accionMasiva($asignaturas_ids, $accion)) {
                // Registrar log
                $accion_texto = $accion === 'eliminar' ? 'eliminar' : ($accion === 'activar' ? 'activar' : 'inactivar');
                $this->registrarLog(
                    ucfirst($accion_texto) . ' asignaturas masivamente',
                    "Se ejecutó acción masiva '{$accion}' sobre " . count($asignaturas_ids) . " asignaturas."
                );

                $_SESSION['mensaje_exito'] = "Asignaturas {$accion_texto} correctamente.";
            } else {
                $_SESSION['error'] = "Error al ejecutar la acción masiva.";
            }
        }

        $this->redirigirConFiltros($filtro_esp, $filtro_grado);
    }

    private function redirigirConFiltros($especialidad_id, $grado) {
        $url = BASE_URL . "/admin/asignaturas";
        if ($especialidad_id > 0) {
            $url .= "?especialidad=" . urlencode($especialidad_id);
            if ($grado > 0) {
                $url .= "&grado=" . urlencode($grado);
            }
        }
        header("Location: " . $url);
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