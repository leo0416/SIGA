<?php
class Estudiante extends Model {
    protected $table = 'estudiantes';
    protected $primaryKey = 'id';
    
    public function contarEstudiantesActivos() {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE COALESCE(activo, 1) = 1");
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    public function contarEstudiantesPorEstado($estado = 'activo') {
        if ($estado === 'activo') {
            $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE COALESCE(activo, 1) = 1");
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE COALESCE(activo, 1) = 0");
        }
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}