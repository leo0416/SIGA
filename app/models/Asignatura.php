<?php
class Asignatura extends Model {
    protected $table = 'asignaturas';
    protected $primaryKey = 'id';
    
    public function obtenerConFiltros($especialidad_id = 0, $grado = 0) {
        if ($especialidad_id > 0 && $grado > 0) {
            $stmt = $this->db->prepare("SELECT id, nombre, estado FROM {$this->table} WHERE especialidad_id = ? AND grado = ? ORDER BY nombre");
            $stmt->execute([$especialidad_id, $grado]);
            return $stmt->fetchAll();
        }
        return [];
    }
    
    public function contarPorEspecialidadYGrado($especialidad_id, $grado) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE especialidad_id = ? AND grado = ?");
        $stmt->execute([$especialidad_id, $grado]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    public function contarActivasPorEspecialidadYGrado($especialidad_id, $grado) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE especialidad_id = ? AND grado = ? AND estado = 'ACTIVA'");
        $stmt->execute([$especialidad_id, $grado]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    public function existeDuplicado($nombre, $especialidad_id, $grado, $excluir_id = 0) {
        if ($excluir_id > 0) {
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE nombre = ? AND especialidad_id = ? AND grado = ? AND id <> ?");
            $stmt->execute([$nombre, $especialidad_id, $grado, $excluir_id]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE nombre = ? AND especialidad_id = ? AND grado = ?");
            $stmt->execute([$nombre, $especialidad_id, $grado]);
        }
        return $stmt->fetch() !== false;
    }
    
    public function cambiarEstado($id, $estado) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET estado = ? WHERE id = ?");
        return $stmt->execute([$estado, $id]);
    }
    
    public function obtenerParaLog($id) {
        $stmt = $this->db->prepare("SELECT nombre, especialidad_id, grado FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function accionMasiva($ids, $accion) {
        if (empty($ids)) return false;
        
        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        
        if ($accion === 'activar') {
            $sql = "UPDATE {$this->table} SET estado = 'ACTIVA' WHERE id IN ($placeholders)";
        } elseif ($accion === 'inactivar') {
            $sql = "UPDATE {$this->table} SET estado = 'INACTIVA' WHERE id IN ($placeholders)";
        } elseif ($accion === 'eliminar') {
            $sql = "DELETE FROM {$this->table} WHERE id IN ($placeholders)";
        } else {
            return false;
        }
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($ids);
    }
}