<?php
namespace Admin;

class UsuariosController {
    private $usuarioModel;
    
    public function __construct() {
        // Verificar autenticación y rol
        if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
            header("Location: " . BASE_URL . "/");
            exit();
        }
        
        $this->usuarioModel = new \Usuario();
    }
    
    public function index() {
        $mensajeExito = '';
        $mensajeError = '';
        $q = trim($_GET['q'] ?? '');

        // Procesar acciones: toggle activo/inactivo
        if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
            $this->procesarToggleUsuario($_GET['toggle']);
        }

        // Procesar acciones: eliminar usuario
        if (isset($_GET['eliminar']) && is_numeric($_GET['eliminar'])) {
            $this->procesarEliminarUsuario($_GET['eliminar']);
        }

        // Cargar usuarios con búsqueda si existe
        $usuarios = $this->cargarUsuarios($q);

        // Cargar vista
        $this->view('admin/usuarios/index', [
            'titulo' => 'Gestión de Usuarios',
            'usuarios' => $usuarios,
            'q' => $q,
            'mensajeExito' => $mensajeExito,
            'mensajeError' => $mensajeError
        ]);
    }
    
    public function crear() {
        $mensaje = '';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = trim($_POST["nombre"] ?? '');
            $apellidos = trim($_POST["apellidos"] ?? '');
            $user = trim($_POST["user"] ?? '');
            $pass = $_POST["pass"] ?? '';
            $telefono = trim($_POST["telefono"] ?? '');
            $rol = $_POST["rol"] ?? '';

            if ($nombre && $apellidos && $user && $pass && $rol) {
                // Verificar si el usuario ya existe
                $usuarioExistente = $this->usuarioModel->buscarPorUser($user);

                if ($usuarioExistente) {
                    $mensaje = "⚠️ El nombre de usuario ya está registrado. Elige otro.";
                } else {
                    // Crear hash de la contraseña
                    $passHash = password_hash($pass, PASSWORD_DEFAULT);
                    
                    // Insertar nuevo usuario
                    $datosUsuario = [
                        'user' => $user,
                        'pass' => $passHash,
                        'nombre' => $nombre,
                        'apellidos' => $apellidos,
                        'telefono' => $telefono,
                        'rol' => $rol,
                        'activo' => 1
                    ];

                    if ($this->usuarioModel->create($datosUsuario)) {
                        // Registrar log de creación de usuario
                        $this->registrarLog(
                            $_SESSION['user'],
                            $_SESSION['rol'],
                            'Crear usuario',
                            "Se creó el usuario {$nombre} {$apellidos} con rol {$rol} y nombre de usuario '{$user}'."
                        );

                        header("Location: " . BASE_URL . "/admin/usuarios?creado=1");
                        exit();
                    } else {
                        $mensaje = "❌ Error al crear el usuario.";
                    }
                }
            } else {
                $mensaje = "⚠️ Todos los campos son obligatorios.";
            }
        }

        // Cargar vista
        $this->view('admin/usuarios/crear', [
            'mensaje' => $mensaje,
            'titulo' => 'Crear Usuario'
        ]);
    }

    public function editar() {
        $id = $_GET['id'] ?? null;
        
        if (!$id || !is_numeric($id)) {
            $_SESSION['mensajeError'] = "❌ ID de usuario no válido.";
            header("Location: " . BASE_URL . "/admin/usuarios");
            exit();
        }

        $usuario = $this->usuarioModel->find($id);
        
        if (!$usuario) {
            $_SESSION['mensajeError'] = "❌ Usuario no encontrado.";
            header("Location: " . BASE_URL . "/admin/usuarios");
            exit();
        }

        // Cargar vista de edición
        $this->view('admin/usuarios/editar', [
            'titulo' => 'Editar Usuario',
            'usuario' => $usuario
        ]);
    }

    public function actualizar() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST['id'] ?? null;
            $nombre = trim($_POST["nombre"] ?? '');
            $apellidos = trim($_POST["apellidos"] ?? '');
            $user = trim($_POST["user"] ?? '');
            $telefono = trim($_POST["telefono"] ?? '');
            $rol = $_POST["rol"] ?? '';
            $cambiarPassword = isset($_POST['cambiar_password']) && $_POST['cambiar_password'] === '1';
            $nuevaPassword = $_POST["nueva_password"] ?? '';

            if (!$id || !is_numeric($id)) {
                $_SESSION['mensajeError'] = "❌ ID de usuario no válido.";
                header("Location: " . BASE_URL . "/admin/usuarios");
                exit();
            }

            // Verificar si el usuario existe
            $usuarioExistente = $this->usuarioModel->find($id);
            if (!$usuarioExistente) {
                $_SESSION['mensajeError'] = "❌ Usuario no encontrado.";
                header("Location: " . BASE_URL . "/admin/usuarios");
                exit();
            }

            // Verificar si el nuevo nombre de usuario ya existe (excluyendo el actual)
            if ($user !== $usuarioExistente['user']) {
                $usuarioConMismoUser = $this->usuarioModel->buscarPorUser($user);
                if ($usuarioConMismoUser && $usuarioConMismoUser['id'] != $id) {
                    $_SESSION['mensajeError'] = "⚠️ El nombre de usuario '{$user}' ya está registrado por otro usuario.";
                    header("Location: " . BASE_URL . "/admin/usuarios/editar?id=" . $id);
                    exit();
                }
            }

            // Preparar datos para actualizar
            $datosActualizar = [
                'user' => $user,
                'nombre' => $nombre,
                'apellidos' => $apellidos,
                'telefono' => $telefono,
                'rol' => $rol
            ];

            // Si se solicita cambiar la contraseña
            if ($cambiarPassword && !empty($nuevaPassword)) {
                $datosActualizar['pass'] = password_hash($nuevaPassword, PASSWORD_DEFAULT);
            }

            // Guardar datos originales para el modal de confirmación
            $_SESSION['datos_edicion'] = [
                'original' => $usuarioExistente,
                'nuevo' => $datosActualizar,
                'cambiar_password' => $cambiarPassword,
                'id' => $id
            ];

            // Redirigir al modal de confirmación
            header("Location: " . BASE_URL . "/admin/usuarios/confirmar-edicion");
            exit();
        } else {
            header("Location: " . BASE_URL . "/admin/usuarios");
            exit();
        }
    }

    public function confirmarEdicion() {
        // Verificar que existen datos de edición en sesión
        if (!isset($_SESSION['datos_edicion'])) {
            $_SESSION['mensajeError'] = "❌ No hay datos de edición para confirmar.";
            header("Location: " . BASE_URL . "/admin/usuarios");
            exit();
        }

        $datosEdicion = $_SESSION['datos_edicion'];
        $id = $datosEdicion['id'];
        $datosOriginales = $datosEdicion['original'];
        $datosNuevos = $datosEdicion['nuevo'];
        $cambiarPassword = $datosEdicion['cambiar_password'];

        // Si se confirma la edición
        if (isset($_POST['confirmar']) && $_POST['confirmar'] === '1') {
            // Realizar la actualización en la base de datos
            if ($this->usuarioModel->update($id, $datosNuevos)) {
                // Registrar log de actualización
                $this->registrarLog(
                    $_SESSION['user'],
                    $_SESSION['rol'],
                    'Actualizar usuario',
                    "Se actualizó el usuario: {$datosOriginales['nombre']} {$datosOriginales['apellidos']} ({$datosOriginales['user']})"
                );

                $_SESSION['mensajeExito'] = "✅ Usuario <strong>{$datosNuevos['user']}</strong> actualizado correctamente.";
                
                // Limpiar datos de sesión
                unset($_SESSION['datos_edicion']);
                
                header("Location: " . BASE_URL . "/admin/usuarios");
                exit();
            } else {
                $_SESSION['mensajeError'] = "❌ Error al actualizar el usuario.";
                unset($_SESSION['datos_edicion']);
                header("Location: " . BASE_URL . "/admin/usuarios");
                exit();
            }
        }

        // Si se cancela la edición
        if (isset($_POST['cancelar'])) {
            unset($_SESSION['datos_edicion']);
            header("Location: " . BASE_URL . "/admin/usuarios/editar?id=" . $id);
            exit();
        }

        // Mostrar vista de confirmación
        $this->view('admin/usuarios/confirmar_edicion', [
            'titulo' => 'Confirmar Cambios',
            'datosOriginales' => $datosOriginales,
            'datosNuevos' => $datosNuevos,
            'cambiarPassword' => $cambiarPassword,
            'id' => $id
        ]);
    }

    private function procesarToggleUsuario($id) {
        $usuario = $this->usuarioModel->find($id);
        
        if ($usuario) {
            $actual = (int)($usuario['activo'] ?? 1);
            $nuevo = $actual === 1 ? 0 : 1;
            
            $datosActualizar = ['activo' => $nuevo];
            
            if ($this->usuarioModel->update($id, $datosActualizar)) {
                $estadoTexto = $nuevo === 1 ? 'ACTIVO' : 'INACTIVO';
                $_SESSION['mensajeExito'] = "✅ Usuario <strong>{$usuario['user']}</strong> marcado como {$estadoTexto}.";
                
                // Registrar log
                $this->registrarLog(
                    $_SESSION['user'],
                    $_SESSION['rol'],
                    $nuevo === 1 ? 'Habilitar usuario' : 'Deshabilitar usuario',
                    "Usuario: {$usuario['nombre']} {$usuario['apellidos']}, estado: {$estadoTexto}"
                );
            } else {
                $_SESSION['mensajeError'] = "❌ Error al actualizar estado del usuario.";
            }
        } else {
            $_SESSION['mensajeError'] = "❌ Usuario no encontrado.";
        }
        
        // Redirigir para evitar reenvío del formulario
        header("Location: " . BASE_URL . "/admin/usuarios");
        exit();
    }

    private function procesarEliminarUsuario($id) {
        $usuario = $this->usuarioModel->find($id);
        
        if ($usuario) {
            if ($this->usuarioModel->delete($id)) {
                $_SESSION['mensajeExito'] = "✅ Usuario <strong>{$usuario['user']}</strong> eliminado correctamente.";
                
                // Registrar log
                $this->registrarLog(
                    $_SESSION['user'],
                    $_SESSION['rol'],
                    'Eliminar usuario',
                    "Usuario eliminado: {$usuario['nombre']} {$usuario['apellidos']} ({$usuario['user']})"
                );
            } else {
                $_SESSION['mensajeError'] = "❌ Error al eliminar usuario.";
            }
        } else {
            $_SESSION['mensajeError'] = "❌ Usuario no encontrado.";
        }
        
        // Redirigir para evitar reenvío del formulario
        header("Location: " . BASE_URL . "/admin/usuarios");
        exit();
    }

    private function cargarUsuarios($q = '') {
        if ($q !== '') {
            return $this->usuarioModel->buscar($q);
        } else {
            return $this->usuarioModel->all();
        }
    }

    private function view($view, $data = []) {
        // Pasar BASE_URL a la vista
        $data['base_url'] = BASE_URL;
        
        // Recuperar mensajes de sesión si existen
        if (isset($_SESSION['mensajeExito'])) {
            $data['mensajeExito'] = $_SESSION['mensajeExito'];
            unset($_SESSION['mensajeExito']);
        }
        if (isset($_SESSION['mensajeError'])) {
            $data['mensajeError'] = $_SESSION['mensajeError'];
            unset($_SESSION['mensajeError']);
        }
        
        extract($data);
        
        $viewPath = dirname(dirname(dirname(__DIR__))) . "/app/views/{$view}.php";
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("Error: Vista no encontrada - {$viewPath}");
        }
    }

    private function registrarLog($usuario, $rol, $accion, $descripcion) {
    try {
        $logModel = new \Log();
        $logModel->registrar($usuario, $rol, $accion, $descripcion);
    } catch (Exception $e) {
        // Fallback a error_log si falla el modelo de logs
        error_log("LOG: $usuario ($rol) - $accion: $descripcion");
    }
}
}