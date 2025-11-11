<?php
class Backup extends Model {
    protected $table = '';
    
    private $conn;
    private $outDir;
    private $logFileName;
    private $config;

    public function __construct() {
        parent::__construct();
        
        // Cargar configuración de backups
        $configPath = dirname(__DIR__) . '/config/backups.php';
        if (!file_exists($configPath)) {
            // Configuración por defecto
            $this->config = [
                'compresion' => true,
                'tablas_esenciales' => ['usuario', 'estudiantes', 'especialidades', 'asignaturas']
            ];
        } else {
            $this->config = require $configPath;
        }
        
        // Cargar configuración de BD
        $dbConfigPath = dirname(__DIR__) . '/config/database.php';
        if (!file_exists($dbConfigPath)) {
            throw new Exception("Archivo de configuración de BD no encontrado: " . $dbConfigPath);
        }
        
        $dbConfig = require $dbConfigPath;
        
        // Crear conexión manualmente
        $this->conn = new mysqli(
            $dbConfig['host'] ?? 'localhost',
            $dbConfig['username'] ?? 'root', 
            $dbConfig['password'] ?? '',
            $dbConfig['database'] ?? 'centro_estudios'
        );
        
        // Verificar conexión
        if ($this->conn->connect_error) {
            throw new Exception("Error de conexión MySQL: " . $this->conn->connect_error);
        }
        
        // Configurar charset
        $this->conn->set_charset($dbConfig['charset'] ?? 'utf8mb4');

        // Directorio de backups
        $this->outDir = dirname(dirname(__DIR__)) . '/storage/backups';
        $this->logFileName = $this->outDir . '/log_backups.txt';
        
        // Crear directorio si no existe
        if (!is_dir($this->outDir)) {
            if (!mkdir($this->outDir, 0755, true)) {
                throw new Exception("No se pudo crear el directorio de backups: " . $this->outDir);
            }
        }
    }

    public function exportarBaseDatos() {
        try {
            $dbConfig = require dirname(__DIR__) . '/config/database.php';
            
            $dbHost = $dbConfig['host'] ?? 'localhost';
            $dbUser = $dbConfig['username'] ?? 'root';
            $dbPass = $dbConfig['password'] ?? '';
            $dbName = $dbConfig['database'] ?? 'centro_estudios';

            $now = new DateTime('now', new DateTimeZone('UTC'));
            $filename = 'backup_full_' . $now->format('Ymd_His') . '.sql';
            $outPath = rtrim($this->outDir, '/') . '/' . $filename;

            // Primero intentar con método PHP puro (más confiable)
            $result = $this->exportarConPHP($filename, $outPath);
            if ($result['ok']) {
                return $result;
            }

            // Si falla, intentar con mysqldump
            $result = $this->exportarConMysqldump($dbHost, $dbUser, $dbPass, $dbName, $filename, $outPath);
            if ($result['ok']) {
                return $result;
            }

            return ['ok' => false, 'error' => 'No se pudo crear el backup con ningún método'];

        } catch (Exception $e) {
            return ['ok' => false, 'error' => 'Excepción: ' . $e->getMessage()];
        }
    }

    private function exportarConPHP($filename, $outPath) {
        try {
            // Obtener todas las tablas
            $tables = [];
            $res = $this->conn->query("SHOW TABLES");
            if (!$res) {
                return ['ok' => false, 'error' => 'No se pueden listar tablas: ' . $this->conn->error];
            }
            
            while ($row = $res->fetch_row()) {
                $tables[] = $row[0];
            }

            if (empty($tables)) {
                return ['ok' => false, 'error' => 'No se encontraron tablas en la base de datos'];
            }

            $sqlContent = "";
            $sqlContent .= "-- Backup generado automáticamente\n";
            $sqlContent .= "-- Fecha: " . date('Y-m-d H:i:s') . "\n";
            $sqlContent .= "-- Base de datos: " . $this->conn->query("SELECT DATABASE()")->fetch_row()[0] . "\n\n";
            $sqlContent .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            // Recorrer cada tabla
            foreach ($tables as $table) {
                // Obtener estructura de la tabla
                $createTable = $this->conn->query("SHOW CREATE TABLE `{$table}`");
                if (!$createTable) {
                    continue; // Saltar tabla si hay error
                }
                
                $createRow = $createTable->fetch_assoc();
                $sqlContent .= "-- --------------------------------------------------------\n";
                $sqlContent .= "-- Estructura para tabla: `{$table}`\n";
                $sqlContent .= "DROP TABLE IF EXISTS `{$table}`;\n";
                $sqlContent .= $createRow['Create Table'] . ";\n\n";

                // Obtener datos de la tabla
                $dataResult = $this->conn->query("SELECT * FROM `{$table}`");
                if ($dataResult && $dataResult->num_rows > 0) {
                    $sqlContent .= "-- Volcado de datos para tabla: `{$table}`\n";
                    
                    // Obtener nombres de columnas
                    $fields = [];
                    while ($field = $dataResult->fetch_field()) {
                        $fields[] = "`{$field->name}`";
                    }
                    $fieldsStr = implode(', ', $fields);
                    
                    // Reiniciar puntero de resultados
                    $dataResult->data_seek(0);
                    
                    // Insertar datos
                    while ($row = $dataResult->fetch_assoc()) {
                        $values = [];
                        foreach ($row as $value) {
                            if ($value === null) {
                                $values[] = "NULL";
                            } else {
                                $values[] = "'" . $this->conn->real_escape_string($value) . "'";
                            }
                        }
                        $valuesStr = implode(', ', $values);
                        $sqlContent .= "INSERT INTO `{$table}` ({$fieldsStr}) VALUES ({$valuesStr});\n";
                    }
                    $sqlContent .= "\n";
                }
            }

            $sqlContent .= "SET FOREIGN_KEY_CHECKS=1;\n";

            // Escribir archivo
            if (file_put_contents($outPath, $sqlContent) !== false) {
                return ['ok' => true, 'file' => 'storage/backups/' . $filename, 'comprimido' => false];
            } else {
                return ['ok' => false, 'error' => 'No se pudo escribir el archivo de backup'];
            }

        } catch (Exception $e) {
            return ['ok' => false, 'error' => 'Error en exportación PHP: ' . $e->getMessage()];
        }
    }

    private function exportarConMysqldump($dbHost, $dbUser, $dbPass, $dbName, $filename, $outPath) {
        // Verificar si mysqldump está disponible
        if (!function_exists('exec') || strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            return ['ok' => false, 'error' => 'mysqldump no disponible en este entorno'];
        }

        $command = "mysqldump --host={$dbHost} --user={$dbUser}";
        
        if (!empty($dbPass)) {
            $command .= " --password={$dbPass}";
        }
        
        $command .= " --skip-comments --skip-set-charset --default-character-set=utf8mb4";
        $command .= " {$dbName} > {$outPath} 2>&1";

        exec($command, $output, $returnVar);

        if ($returnVar === 0 && file_exists($outPath) && filesize($outPath) > 0) {
            return ['ok' => true, 'file' => 'storage/backups/' . $filename, 'comprimido' => false];
        } else {
            $error = implode("\n", $output);
            return ['ok' => false, 'error' => 'mysqldump falló: ' . $error];
        }
    }

    public function limpiarBaseDatos() {
        try {
            $tables = [];
            $res = $this->conn->query("SHOW TABLES");
            if (!$res) {
                return ['ok' => false, 'error' => 'No se pueden listar tablas: ' . $this->conn->error];
            }
            
            while ($row = $res->fetch_assoc()) {
                $tables[] = $row['Tables_in_' . $this->conn->query("SELECT DATABASE()")->fetch_row()[0]];
            }

            if (empty($tables)) {
                return ['ok' => true, 'dropped' => 0];
            }

            // Desactivar claves foráneas
            $this->conn->query("SET FOREIGN_KEY_CHECKS = 0");

            $dropped = 0;
            $errors = [];

            foreach ($tables as $table) {
                if (!$this->conn->query("DROP TABLE IF EXISTS `{$table}`")) {
                    $errors[] = "Error eliminando tabla {$table}: " . $this->conn->error;
                } else {
                    $dropped++;
                }
            }

            // Reactivar claves foráneas
            $this->conn->query("SET FOREIGN_KEY_CHECKS = 1");

            if (!empty($errors)) {
                return ['ok' => false, 'error' => implode(', ', $errors), 'dropped' => $dropped];
            }

            return ['ok' => true, 'dropped' => $dropped];

        } catch (Exception $e) {
            return ['ok' => false, 'error' => 'Excepción al limpiar BD: ' . $e->getMessage()];
        }
    }

    public function importarBaseDatos($tmpFilePath) {
        try {
            // 1) Crear backup previo
            $backup = $this->exportarBaseDatos();
            if (!$backup['ok']) {
                return ['ok' => false, 'error' => 'No se pudo crear copia previa: ' . ($backup['error'] ?? 'desconocido')];
            }

            // 2) Leer archivo de importación
            $content = file_get_contents($tmpFilePath);
            if ($content === false) {
                return ['ok' => false, 'error' => 'No se pudo leer el archivo subido', 'backup' => $backup['file']];
            }

            // 3) Limpiar base de datos actual
            $dropResult = $this->limpiarBaseDatos();
            if (!$dropResult['ok']) {
                return ['ok' => false, 'error' => 'No se pudieron eliminar las tablas: ' . $dropResult['error'], 'backup' => $backup['file']];
            }

            // 4) Ejecutar importación
            $importSuccess = $this->conn->multi_query($content);
            
            if (!$importSuccess) {
                $error = $this->conn->error;
                // Intentar restaurar desde backup
                $restoreError = $this->restaurarDesdeBackup($backup['file']);
                return [
                    'ok' => false, 
                    'error' => 'Error en importación: ' . $error,
                    'backup' => $backup['file'],
                    'restore_error' => $restoreError
                ];
            }

            // Procesar todos los resultados
            do {
                if ($this->conn->errno) {
                    $error = $this->conn->error;
                    $restoreError = $this->restaurarDesdeBackup($backup['file']);
                    return [
                        'ok' => false,
                        'error' => 'Error durante importación: ' . $error,
                        'backup' => $backup['file'],
                        'restore_error' => $restoreError
                    ];
                }
                
                if ($result = $this->conn->store_result()) {
                    $result->free();
                }
            } while ($this->conn->more_results() && $this->conn->next_result());

            return ['ok' => true, 'backup_before_import' => $backup['file']];

        } catch (Exception $e) {
            return ['ok' => false, 'error' => 'Excepción en importación: ' . $e->getMessage()];
        }
    }

    private function restaurarDesdeBackup($backupFile) {
        try {
            $backupPath = $this->outDir . '/' . basename($backupFile);
            
            if (!file_exists($backupPath)) {
                return 'Backup no encontrado: ' . $backupPath;
            }

            $content = file_get_contents($backupPath);
            if ($content === false) {
                return 'No se pudo leer el archivo de backup';
            }

            if (!$this->conn->multi_query($content)) {
                return 'Error ejecutando restauración: ' . $this->conn->error;
            }

            do {
                if ($this->conn->errno) {
                    return 'Error en restauración: ' . $this->conn->error;
                }
                if ($result = $this->conn->store_result()) {
                    $result->free();
                }
            } while ($this->conn->more_results() && $this->conn->next_result());

            return null; // Éxito

        } catch (Exception $e) {
            return 'Excepción en restauración: ' . $e->getMessage();
        }
    }

    // ================= MÉTODOS CORREGIDOS =================

    public function listarBackups() {
        $archivos = glob($this->outDir . '/*.{sql,zip}', GLOB_BRACE);
        $backups = [];
        
        foreach ($archivos as $archivo) {
            if (is_file($archivo)) {
                $tamaño = filesize($archivo);
                $nombre = basename($archivo);
                $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
                
                $backups[] = [
                    'nombre' => $nombre,
                    'ruta' => 'storage/backups/' . $nombre,
                    'ruta_completa' => $archivo,
                    'tamaño' => $this->formatearTamaño($tamaño),
                    'tamaño_bytes' => $tamaño,
                    'fecha' => filemtime($archivo),
                    'fecha_formateada' => date('Y-m-d H:i:s', filemtime($archivo)),
                    'tipo' => $extension,
                    'descargable' => true,
                    'puede_eliminar' => true
                ];
            }
        }
        
        // Ordenar por fecha (más recientes primero)
        usort($backups, function($a, $b) {
            return $b['fecha'] - $a['fecha'];
        });
        
        return $backups;
    }

    public function obtenerEstadisticas() {
        $backups = $this->listarBackups();
        $totalSize = 0;
        $porTipo = ['sql' => 0, 'zip' => 0];
        
        foreach ($backups as $backup) {
            $totalSize += $backup['tamaño_bytes'];
            $tipo = $backup['tipo'];
            $porTipo[$tipo] = ($porTipo[$tipo] ?? 0) + 1;
        }
        
        return [
            'total' => count($backups),
            'tamaño_total' => $this->formatearTamaño($totalSize),
            'tamaño_total_bytes' => $totalSize,
            'por_tipo' => $porTipo,
            'ultimo_backup' => $backups[0]['fecha_formateada'] ?? 'Nunca',
            'directorio' => $this->outDir
        ];
    }

    public function verificarIntegridad($nombre) {
        $ruta = $this->outDir . '/' . basename($nombre);
        
        if (!file_exists($ruta)) {
            return ['ok' => false, 'error' => 'Backup no encontrado'];
        }
        
        // Obtener información del archivo
        $tamaño = filesize($ruta);
        $extension = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));
        
        // Leer contenido según el tipo de archivo
        if ($extension === 'zip') {
            $contenidoResult = $this->extraerContenidoZip($ruta);
            if (!$contenidoResult['ok']) {
                return $contenidoResult;
            }
            $contenido = $contenidoResult['contenido'];
        } else {
            $contenido = file_get_contents($ruta);
            if ($contenido === false) {
                return ['ok' => false, 'error' => 'No se pudo leer el archivo de backup'];
            }
        }
        
        // Verificar que tenga contenido
        if ($tamaño <= 0 || empty($contenido)) {
            return ['ok' => false, 'error' => 'Backup vacío o corrupto'];
        }
        
        // Verificar que sea un archivo SQL válido
        if (strpos($contenido, 'CREATE TABLE') === false && strpos($contenido, 'create table') === false) {
            return ['ok' => false, 'error' => 'El archivo no parece ser un backup SQL válido'];
        }
        
        // Contar tablas esenciales encontradas
        $tablasEsenciales = $this->config['tablas_esenciales'] ?? ['usuario', 'estudiantes', 'especialidades', 'asignaturas'];
        $tablasEncontradas = 0;
        $tablasFaltantes = [];
        
        foreach ($tablasEsenciales as $tabla) {
            if (strpos($contenido, "CREATE TABLE `{$tabla}`") !== false || 
                strpos($contenido, "CREATE TABLE `{$tabla}`") !== false ||
                strpos($contenido, "CREATE TABLE `{$tabla}`") !== false) {
                $tablasEncontradas++;
            } else {
                $tablasFaltantes[] = $tabla;
            }
        }
        
        // Preparar resultado
        $resultado = [
            'ok' => true, 
            'message' => 'Backup verificado correctamente',
            'tablas_esenciales' => $tablasEncontradas . '/' . count($tablasEsenciales),
            'tamaño' => $this->formatearTamaño($tamaño),
            'tamaño_bytes' => $tamaño,
            'tipo_archivo' => $extension
        ];
        
        // Agregar advertencia si faltan tablas esenciales
        if (!empty($tablasFaltantes)) {
            $resultado['advertencia'] = 'Faltan algunas tablas esenciales: ' . implode(', ', $tablasFaltantes);
            $resultado['tablas_faltantes'] = $tablasFaltantes;
        }
        
        return $resultado;
    }

    private function extraerContenidoZip($rutaZip) {
        if (!class_exists('ZipArchive')) {
            return ['ok' => false, 'error' => 'Extensión ZIP no disponible para verificar archivos comprimidos'];
        }
        
        $zip = new ZipArchive();
        if ($zip->open($rutaZip) !== TRUE) {
            return ['ok' => false, 'error' => 'No se pudo abrir el archivo ZIP'];
        }
        
        // Buscar archivo SQL dentro del ZIP
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $nombreArchivo = $zip->getNameIndex($i);
            $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
            
            if ($extension === 'sql') {
                $contenido = $zip->getFromIndex($i);
                $zip->close();
                
                if ($contenido === false) {
                    return ['ok' => false, 'error' => 'No se pudo extraer el contenido SQL del ZIP'];
                }
                
                return ['ok' => true, 'contenido' => $contenido];
            }
        }
        
        $zip->close();
        return ['ok' => false, 'error' => 'No se encontró archivo SQL dentro del ZIP'];
    }

    public function verificarEstadoBackups() {
        $backups = $this->listarBackups();
        $alertas = [];
        
        if (empty($backups)) {
            $alertas[] = [
                'tipo' => 'advertencia',
                'mensaje' => 'No hay backups disponibles en el sistema',
                'icono' => 'fas fa-exclamation-triangle'
            ];
            return $alertas;
        }
        
        $ultimoBackup = $backups[0];
        $haceCuanto = time() - $ultimoBackup['fecha'];
        
        // Backup muy antiguo
        if ($haceCuanto > 86400) { // 24 horas
            $alertas[] = [
                'tipo' => 'advertencia',
                'mensaje' => 'El último backup tiene más de 24 horas',
                'icono' => 'fas fa-clock'
            ];
        }
        
        // Espacio en disco
        $espacioLibre = disk_free_space($this->outDir);
        if ($espacioLibre < 100 * 1024 * 1024) { // 100MB
            $alertas[] = [
                'tipo' => 'critico',
                'mensaje' => 'Espacio en disco crítico para backups',
                'icono' => 'fas fa-hdd'
            ];
        }
        
        return $alertas;
    }

    public function eliminarBackup($nombre) {
        $ruta = $this->outDir . '/' . basename($nombre);
        
        if (!file_exists($ruta)) {
            return ['ok' => false, 'error' => 'Backup no encontrado'];
        }
        
        if (unlink($ruta)) {
            return ['ok' => true, 'message' => 'Backup eliminado correctamente'];
        }
        
        return ['ok' => false, 'error' => 'No se pudo eliminar el backup'];
    }

    public function descargarBackup($nombre) {
        $ruta = $this->outDir . '/' . basename($nombre);
        
        if (!file_exists($ruta)) {
            return ['ok' => false, 'error' => 'Backup no disponible'];
        }
        
        // Headers para descarga
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($nombre) . '"');
        header('Content-Length: ' . filesize($ruta));
        
        readfile($ruta);
        return ['ok' => true];
    }

    private function formatearTamaño($bytes) {
        if ($bytes == 0) return '0 B';
        
        $unidades = ['B', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes, 1024));
        $i = min($i, count($unidades) - 1);
        
        return round($bytes / pow(1024, $i), 2) . ' ' . $unidades[$i];
    }

    // ================= BACKUP AUTOMÁTICO =================

    public function obtenerConfiguracionAutomatica() {
        $query = "SELECT * FROM backup_automatico_config ORDER BY id DESC LIMIT 1";
        $result = $this->conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        // Retornar configuración por defecto si no existe
        return [
            'id' => 0,
            'habilitado' => false,
            'tipo' => 'completo',
            'frecuencia' => 'diario',
            'hora_ejecucion' => '02:00:00',
            'dia_semana' => 1,
            'dia_mes' => 1,
            'mantener_backups' => 30,
            'ultima_ejecucion' => null,
            'proxima_ejecucion' => null
        ];
    }

    public function guardarConfiguracionAutomatica($config) {
        // Validar y limpiar datos
        $habilitado = isset($config['habilitado']) && $config['habilitado'] ? 1 : 0;
        $tipo = in_array($config['tipo'] ?? '', ['completo', 'incremental']) ? $config['tipo'] : 'completo';
        $frecuencia = in_array($config['frecuencia'] ?? '', ['diario', 'semanal', 'mensual']) ? $config['frecuencia'] : 'diario';
        $hora = $this->validarHora($config['hora_ejecucion'] ?? '02:00');
        $diaSemana = max(1, min(7, intval($config['dia_semana'] ?? 1)));
        $diaMes = max(1, min(31, intval($config['dia_mes'] ?? 1)));
        $mantener = max(1, min(365, intval($config['mantener_backups'] ?? 30)));
        
        // Calcular próxima ejecución
        $proximaEjecucion = $this->calcularProximaEjecucion($habilitado, $frecuencia, $hora, $diaSemana, $diaMes);
        
        // Verificar si ya existe una configuración
        $configExistente = $this->obtenerConfiguracionAutomatica();
        
        if ($configExistente['id'] > 0) {
            // Actualizar configuración existente
            $query = "UPDATE backup_automatico_config SET 
                habilitado = ?,
                tipo = ?,
                frecuencia = ?,
                hora_ejecucion = ?,
                dia_semana = ?,
                dia_mes = ?,
                mantener_backups = ?,
                proxima_ejecucion = ?,
                updated_at = NOW()
                WHERE id = ?";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param(
                'isssiiisi', 
                $habilitado, $tipo, $frecuencia, $hora, $diaSemana, $diaMes, $mantener, $proximaEjecucion, $configExistente['id']
            );
        } else {
            // Insertar nueva configuración
            $query = "INSERT INTO backup_automatico_config (
                habilitado, tipo, frecuencia, hora_ejecucion, dia_semana, dia_mes, 
                mantener_backups, proxima_ejecucion, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param(
                'isssiiis', 
                $habilitado, $tipo, $frecuencia, $hora, $diaSemana, $diaMes, $mantener, $proximaEjecucion
            );
        }
        
        if ($stmt->execute()) {
            return ['ok' => true, 'message' => 'Configuración guardada correctamente'];
        } else {
            return ['ok' => false, 'error' => 'Error al guardar configuración: ' . $stmt->error];
        }
    }

    public function ejecutarBackupAutomatico() {
        $config = $this->obtenerConfiguracionAutomatica();
        
        if (!$config['habilitado']) {
            return ['ok' => false, 'error' => 'Backup automático no está habilitado'];
        }
        
        // Verificar si es el momento de ejecutar
        if (!$this->debeEjecutarseAhora($config)) {
            return ['ok' => false, 'error' => 'No es el momento programado para el backup'];
        }
        
        // Ejecutar backup
        $resultado = $this->exportarBaseDatos();
        
        // Actualizar última ejecución
        $this->actualizarUltimaEjecucion($resultado['ok']);
        
        return $resultado;
    }

    private function validarHora($hora) {
        if (preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $hora)) {
            return $hora . ':00';
        }
        return '02:00:00';
    }

    private function calcularProximaEjecucion($habilitado, $frecuencia, $hora, $diaSemana, $diaMes) {
        if (!$habilitado) {
            return null;
        }
        
        $now = new DateTime();
        $proxima = clone $now;
        
        switch ($frecuencia) {
            case 'diario':
                $proxima->modify('+1 day');
                break;
            case 'semanal':
                $diasHastaProximo = ($diaSemana - $proxima->format('N') + 7) % 7;
                if ($diasHastaProximo === 0) $diasHastaProximo = 7;
                $proxima->modify("+{$diasHastaProximo} days");
                break;
            case 'mensual':
                $proxima->setDate($proxima->format('Y'), $proxima->format('m'), $diaMes);
                if ($proxima <= $now) {
                    $proxima->modify('+1 month');
                }
                break;
        }
        
        list($horas, $minutos) = explode(':', $hora);
        $proxima->setTime($horas, $minutos, 0);
        
        return $proxima->format('Y-m-d H:i:s');
    }

    private function debeEjecutarseAhora($config) {
        if (!$config['proxima_ejecucion']) {
            return false;
        }
        
        $now = new DateTime();
        $proxima = new DateTime($config['proxima_ejecucion']);
        
        return $now >= $proxima;
    }

    private function actualizarUltimaEjecucion($exitoso) {
        $config = $this->obtenerConfiguracionAutomatica();
        
        if ($config['id'] > 0) {
            $proxima = $this->calcularProximaEjecucion(
                $config['habilitado'],
                $config['frecuencia'],
                $config['hora_ejecucion'],
                $config['dia_semana'],
                $config['dia_mes']
            );
            
            $query = "UPDATE backup_automatico_config SET 
                ultima_ejecucion = NOW(),
                proxima_ejecucion = ?
                WHERE id = ?";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('si', $proxima, $config['id']);
            $stmt->execute();
        }
    }

    public function obtenerEstadoAutomatico() {
        $config = $this->obtenerConfiguracionAutomatica();
        
        // Debug: verificar qué datos se están obteniendo
        error_log("Configuración obtenida: " . print_r($config, true));
        
        $estado = [
            'habilitado' => (bool)$config['habilitado'],
            'tipo' => $config['tipo'],
            'frecuencia' => $config['frecuencia'],
            'hora_ejecucion' => substr($config['hora_ejecucion'], 0, 5), // Remover segundos
            'dia_semana' => (int)$config['dia_semana'],
            'dia_mes' => (int)$config['dia_mes'],
            'mantener_backups' => (int)$config['mantener_backups'],
            'ultima_ejecucion' => $config['ultima_ejecucion'],
            'proxima_ejecucion' => $config['proxima_ejecucion'],
            'estado' => 'Configurado'
        ];
        
        if ($config['habilitado']) {
            if ($config['proxima_ejecucion'] && $config['proxima_ejecucion'] !== '0000-00-00 00:00:00') {
                try {
                    $proxima = new DateTime($config['proxima_ejecucion']);
                    $now = new DateTime();
                    
                    if ($proxima <= $now) {
                        $estado['estado'] = 'Pendiente de ejecución';
                    } else {
                        $estado['estado'] = 'Programado - ' . $proxima->format('d/m/Y H:i');
                    }
                } catch (Exception $e) {
                    $estado['estado'] = 'Error en fecha programada';
                }
            } else {
                $estado['estado'] = 'Programado (sin fecha específica)';
            }
        } else {
            $estado['estado'] = 'Deshabilitado';
        }
        
        return $estado;
    }

    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}