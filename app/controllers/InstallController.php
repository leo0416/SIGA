<?php
class InstallController extends Controller {

    public function index() {
        // Verificar si la base de datos ya existe (por si acceden directamente)
        try {
            $db = Database::getInstance();
            // Si existe, redirigir al login
            header("Location: " . BASE_URL . "/");
            exit;
        } catch (Exception $e) {
            if ($e->getMessage() !== 'DB_NOT_FOUND') {
                // Otro error, mostrarlo
                die("Error: " . $e->getMessage());
            }
        }

        $this->view('install/index', [
            'error' => $_SESSION['install_error'] ?? null,
            'mensaje' => $_SESSION['install_mensaje'] ?? null
        ]);
        unset($_SESSION['install_error'], $_SESSION['install_mensaje']);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/install");
            exit;
        }

        $username = trim($_POST['username'] ?? 'admin');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        // Validaciones
        if (empty($username) || empty($password)) {
            $_SESSION['install_error'] = "El nombre de usuario y la contraseña son obligatorios.";
            header("Location: " . BASE_URL . "/install");
            exit;
        }

        if ($password !== $confirm) {
            $_SESSION['install_error'] = "Las contraseñas no coinciden.";
            header("Location: " . BASE_URL . "/install");
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['install_error'] = "La contraseña debe tener al menos 6 caracteres.";
            header("Location: " . BASE_URL . "/install");
            exit;
        }

        try {
            // Conectar sin base de datos
            $pdo = Database::getConnectionWithoutDB();
            $config = require dirname(__DIR__) . '/config/database.php';
            $dbname = $config['database'];

            // Crear la base de datos
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$dbname`");

            // Cargar el archivo de estructura SQL
            $structureFile = dirname(__DIR__) . '/storage/install/structure.sql';
            if (!file_exists($structureFile)) {
                throw new Exception("Archivo de estructura no encontrado en: " . $structureFile);
            }
            $sql = file_get_contents($structureFile);
            if ($sql === false) {
                throw new Exception("No se pudo leer el archivo de estructura.");
            }

            // Ejecutar las consultas de estructura
            $count = $this->ejecutarSQL($pdo, $sql);

            // Crear el usuario administrador (si la tabla usuario existe)
            $stmt = $pdo->query("SHOW TABLES LIKE 'usuario'");
            if ($stmt->rowCount() > 0) {
                // Verificar si ya hay usuarios
                $countUsuarios = $pdo->query("SELECT COUNT(*) FROM usuario")->fetchColumn();
                if ($countUsuarios == 0) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO usuario (user, pass, nombre, apellidos, rol, activo) VALUES (?, ?, 'Administrador', 'Sistema', 'administrador', 1)");
                    $stmt->execute([$username, $hash]);
                }
            } else {
                throw new Exception("La tabla 'usuario' no fue creada correctamente.");
            }

            $_SESSION['install_mensaje'] = "Base de datos creada exitosamente. Se ejecutaron $count consultas. Ya puede iniciar sesión con el usuario $username.";
            header("Location: " . BASE_URL . "/");
            exit;

        } catch (Exception $e) {
            $_SESSION['install_error'] = "Error al crear la base de datos: " . $e->getMessage();
            header("Location: " . BASE_URL . "/install");
            exit;
        }
    }

    public function import() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['sql_file'])) {
            header("Location: " . BASE_URL . "/install");
            exit;
        }

        $file = $_FILES['sql_file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['install_error'] = "Error al subir el archivo. Código: " . $file['error'];
            header("Location: " . BASE_URL . "/install");
            exit;
        }

        // Validar extensión
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        if (strtolower($ext) !== 'sql') {
            $_SESSION['install_error'] = "Solo se permiten archivos .sql.";
            header("Location: " . BASE_URL . "/install");
            exit;
        }

        // Leer contenido
        $sql = file_get_contents($file['tmp_name']);
        if ($sql === false) {
            $_SESSION['install_error'] = "No se pudo leer el archivo.";
            header("Location: " . BASE_URL . "/install");
            exit;
        }

        try {
            // Conectar sin base de datos
            $pdo = Database::getConnectionWithoutDB();
            $config = require dirname(__DIR__) . '/config/database.php';
            $dbname = $config['database'];

            // Crear la base de datos (si no existe)
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$dbname`");

            // Ejecutar el SQL importado con el parser mejorado
            $count = $this->ejecutarSQL($pdo, $sql);

            // Validar que la estructura sea la esperada (verificar tablas principales)
            $requiredTables = ['usuario', 'estudiantes', 'asignaturas', 'especialidades', 'notas'];
            foreach ($requiredTables as $table) {
                $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
                if ($stmt->rowCount() == 0) {
                    throw new Exception("El archivo SQL no contiene la tabla '$table'. La estructura no es compatible.");
                }
            }

            // Verificar que al menos haya un usuario administrador
            $stmt = $pdo->query("SELECT COUNT(*) FROM usuario WHERE rol = 'administrador'");
            if ($stmt->fetchColumn() == 0) {
                $_SESSION['install_mensaje'] = "Base de datos importada, pero no se encontró ningún usuario administrador. Puede crear uno manualmente.";
            } else {
                $_SESSION['install_mensaje'] = "Base de datos importada correctamente. Se ejecutaron $count consultas.";
            }

            header("Location: " . BASE_URL . "/");
            exit;

        } catch (Exception $e) {
            $_SESSION['install_error'] = "Error al importar la base de datos: " . $e->getMessage();
            header("Location: " . BASE_URL . "/install");
            exit;
        }
    }

    /**
     * Ejecuta un conjunto de sentencias SQL contenidas en un string.
     * Soporta comentarios condicionales /*! ... * /, cadenas y comentarios de línea.
     *
     * @param PDO $pdo
     * @param string $sql
     * @return int Número de consultas ejecutadas
     * @throws Exception
     */
    private function ejecutarSQL($pdo, $sql) {
        $queries = [];
        $buffer = '';
        $len = strlen($sql);
        $inString = false;
        $stringChar = '';
        $inComment = false;
        $inLineComment = false;
        
        for ($i = 0; $i < $len; $i++) {
            $char = $sql[$i];
            $nextChar = ($i < $len - 1) ? $sql[$i + 1] : '';
            
            // Manejo de comentarios de línea --
            if (!$inString && !$inComment && $char == '-' && $nextChar == '-') {
                $inLineComment = true;
                $i++; // saltar el siguiente '-'
                continue;
            }
            if ($inLineComment) {
                if ($char == "\n") {
                    $inLineComment = false;
                }
                continue;
            }
            
            // Manejo de comentarios de línea #
            if (!$inString && !$inComment && $char == '#') {
                $inLineComment = true;
                continue;
            }
            
            // Manejo de comentarios multilínea /* */
            if (!$inString && !$inComment && $char == '/' && $nextChar == '*') {
                // Verificar si es comentario condicional /*! */
                if ($i + 2 < $len && $sql[$i+2] == '!') {
                    // No es comentario, es código condicional, lo tratamos como normal
                    $buffer .= $char;
                    $buffer .= $nextChar;
                    $i++;
                    continue;
                } else {
                    $inComment = true;
                    $i++; // saltar '*'
                    continue;
                }
            }
            if ($inComment) {
                if ($char == '*' && $nextChar == '/') {
                    $inComment = false;
                    $i++; // saltar '/'
                }
                continue;
            }
            
            // Manejo de cadenas
            if (!$inComment && !$inLineComment && ($char == "'" || $char == '"')) {
                if (!$inString) {
                    $inString = true;
                    $stringChar = $char;
                } elseif ($stringChar == $char) {
                    // Verificar si está escapado
                    if ($i > 0 && $sql[$i-1] == '\\') {
                        // Escapado, no termina
                    } else {
                        $inString = false;
                    }
                }
            }
            
            // Si estamos en cadena, agregamos el carácter al buffer
            if ($inString || $inComment || $inLineComment) {
                $buffer .= $char;
                continue;
            }
            
            // Si encontramos un punto y coma fuera de cadenas y comentarios, es fin de consulta
            if ($char == ';') {
                $trimmed = trim($buffer);
                if (!empty($trimmed)) {
                    $queries[] = $trimmed;
                }
                $buffer = '';
            } else {
                $buffer .= $char;
            }
        }
        
        // Última consulta
        $trimmed = trim($buffer);
        if (!empty($trimmed)) {
            $queries[] = $trimmed;
        }
        
        $count = 0;
        foreach ($queries as $query) {
            if (!empty($query)) {
                try {
                    $pdo->exec($query);
                    $count++;
                } catch (PDOException $e) {
                    // Mostrar la consulta que falló para depurar
                    throw new Exception("Error ejecutando consulta: " . substr($query, 0, 200) . "... - " . $e->getMessage());
                }
            }
        }
        
        return $count;
    }
}