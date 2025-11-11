<?php
class Especialidad extends Model {
    protected $table = 'especialidades';
    protected $primaryKey = 'id';
    
    // Niveles permitidos
    private $niveles = ['Técnico Medio', 'Obrero Calificado'];
    
    public function obtenerNiveles() {
        return $this->niveles;
    }
    
    public function todas() {
        $stmt = $this->db->prepare("SELECT id, nombre FROM {$this->table} ORDER BY nombre");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerNombre($id) {
        $stmt = $this->db->prepare("SELECT nombre FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['nombre'] ?? '';
    }
    
    public function obtenerConFiltros($busqueda = '', $nivel = '', $estado = '') {
        $sql = "SELECT id, nombre, nivel, COALESCE(activo,1) AS activo FROM {$this->table}";
        $conditions = [];
        $params = [];
        
        if (!empty($busqueda)) {
            $conditions[] = "nombre LIKE ?";
            $params[] = "%" . $busqueda . "%";
        }
        
        if (!empty($nivel)) {
            $conditions[] = "nivel = ?";
            $params[] = $nivel;
        }
        
        if (!empty($estado)) {
            $conditions[] = "activo = ?";
            $params[] = ($estado === 'activas') ? 1 : 0;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY nombre";
        
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return [];
        }
        
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function existeDuplicado($nombre, $nivel, $excluir_id = 0) {
        if ($excluir_id > 0) {
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE nombre = ? AND nivel = ? AND id <> ?");
            $stmt->execute([$nombre, $nivel, $excluir_id]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE nombre = ? AND nivel = ?");
            $stmt->execute([$nombre, $nivel]);
        }
        
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }
    
    public function cambiarEstado($id, $estado) {
        $nuevoEstado = $estado ? 1 : 0;
        $stmt = $this->db->prepare("UPDATE {$this->table} SET activo = ? WHERE id = ?");
        return $stmt->execute([$nuevoEstado, $id]);
    }
    
    public function obtenerParaLog($id) {
        $stmt = $this->db->prepare("SELECT nombre, nivel, activo FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function accionMasiva($ids, $accion) {
        if (empty($ids)) return false;
        
        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        
        if ($accion === 'habilitar') {
            $sql = "UPDATE {$this->table} SET activo = 1 WHERE id IN ($placeholders)";
        } elseif ($accion === 'deshabilitar') {
            $sql = "UPDATE {$this->table} SET activo = 0 WHERE id IN ($placeholders)";
        } elseif ($accion === 'eliminar') {
            $sql = "DELETE FROM {$this->table} WHERE id IN ($placeholders)";
        } else {
            return false;
        }
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($ids);
    }
    
    public function contarTotales() {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) as activas,
                SUM(CASE WHEN activo = 0 THEN 1 ELSE 0 END) as inactivas
            FROM {$this->table}
        ");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}