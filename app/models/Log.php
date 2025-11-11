<?php
class Log extends Model {
    protected $table = 'log_operaciones';
    protected $primaryKey = 'id';
    
    public function obtenerConFiltros($filtros = [], $limite = null, $offset = null) {
        $condiciones = [];
        $params = [];
        
        // Filtro por usuario
        if (!empty($filtros['usuario'])) {
            $condiciones[] = "usuario = ?";
            $params[] = $filtros['usuario'];
        }
        
        // Filtro por fecha inicial
        if (!empty($filtros['fecha_inicio'])) {
            $condiciones[] = "fecha >= ?";
            $params[] = $filtros['fecha_inicio'] . " 00:00:00";
        }
        
        // Filtro por fecha final
        if (!empty($filtros['fecha_fin'])) {
            $condiciones[] = "fecha <= ?";
            $params[] = $filtros['fecha_fin'] . " 23:59:59";
        }
        
        // Construir la consulta para contar el total (sin límites)
        $sqlCount = "SELECT COUNT(*) as total FROM {$this->table}";
        if (!empty($condiciones)) {
            $sqlCount .= " WHERE " . implode(" AND ", $condiciones);
        }
        
        // Ejecutar consulta de conteo
        $stmtCount = $this->db->prepare($sqlCount);
        if (!empty($params)) {
            $stmtCount->execute($params);
        } else {
            $stmtCount->execute();
        }
        $total = $stmtCount->fetch()['total'];
        
        // Construir la consulta principal
        $sql = "SELECT fecha, usuario, rol, accion, descripcion FROM {$this->table}";
        
        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }
        
        $sql .= " ORDER BY fecha DESC";
        
        // Aplicar límite y offset si se proporcionan
        if ($limite !== null) {
            $sql .= " LIMIT ?";
            $params[] = $limite;
            
            if ($offset !== null) {
                $sql .= " OFFSET ?";
                $params[] = $offset;
            }
        } else {
            // Límite por defecto de 500 registros si no hay paginación
            $sql .= " LIMIT 500";
        }
        
        // Ejecutar consulta principal
        $stmt = $this->db->prepare($sql);
        
        if (!empty($params)) {
            $stmt->execute($params);
        } else {
            $stmt->execute();
        }
        
        $logs = $stmt->fetchAll();
        
        return [
            'logs' => $logs,
            'total' => $total
        ];
    }
    
    public function contarRegistros($filtros = []) {
        $condiciones = [];
        $params = [];
        
        // Filtro por usuario
        if (!empty($filtros['usuario'])) {
            $condiciones[] = "usuario = ?";
            $params[] = $filtros['usuario'];
        }
        
        // Filtro por fecha inicial
        if (!empty($filtros['fecha_inicio'])) {
            $condiciones[] = "fecha >= ?";
            $params[] = $filtros['fecha_inicio'] . " 00:00:00";
        }
        
        // Filtro por fecha final
        if (!empty($filtros['fecha_fin'])) {
            $condiciones[] = "fecha <= ?";
            $params[] = $filtros['fecha_fin'] . " 23:59:59";
        }
        
        // Construir la consulta
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }
        
        // Ejecutar consulta
        $stmt = $this->db->prepare($sql);
        
        if (!empty($params)) {
            $stmt->execute($params);
        } else {
            $stmt->execute();
        }
        
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    public function registrar($usuario, $rol, $accion, $descripcion) {
        $datos = [
            'usuario' => $usuario,
            'rol' => $rol,
            'accion' => $accion,
            'descripcion' => $descripcion,
            'fecha' => date('Y-m-d H:i:s')
        ];
        
        return $this->create($datos);
    }
}