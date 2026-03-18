<?php
class Database {
    private static $instance = null;
    private $connection;
    private $config;

    private function __construct() {
        $this->config = $this->loadConfig();
        $this->connect();
    }

    private function connect() {
        try {
            // Primero conectamos sin especificar la base de datos
            $dsn = "mysql:host={$this->config['host']};charset={$this->config['charset']}";
            $this->connection = new PDO($dsn, $this->config['username'], $this->config['password']);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Verificar si la base de datos existe
            $stmt = $this->connection->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '{$this->config['database']}'");
            if (!$stmt->fetch()) {
                // La base de datos no existe, lanzamos una excepción especial
                throw new Exception('DB_NOT_FOUND');
            }
            // Si existe, seleccionarla
            $this->connection->exec("USE `{$this->config['database']}`");
        } catch (PDOException $e) {
            // Si el error es por base de datos desconocida, también lanzamos la excepción especial
            if ($e->getCode() == 1049) { // Unknown database
                throw new Exception('DB_NOT_FOUND');
            }
            throw $e;
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            try {
                self::$instance = new self();
            } catch (Exception $e) {
                if ($e->getMessage() === 'DB_NOT_FOUND') {
                    // Relanzamos para que el index lo capture
                    throw $e;
                }
                throw $e;
            }
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }

    /**
     * Obtiene una conexión PDO sin seleccionar base de datos.
     * Útil para instalación o creación de BD.
     */
    public static function getConnectionWithoutDB() {
        $config = self::loadConfigStatic();
        $dsn = "mysql:host={$config['host']};charset={$config['charset']}";
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_MULTI_STATEMENTS => true
        ]);
        return $pdo;
    }

    private function loadConfig() {
        return self::loadConfigStatic();
    }

    private static function loadConfigStatic() {
        $configPath = dirname(__DIR__) . '/config/database.php';
        if (file_exists($configPath)) {
            $config = require $configPath;
            if (is_array($config)) {
                return $config;
            }
        }
        return [
            'host' => 'localhost',
            'database' => 'centro_estudios',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8'
        ];
    }
}