<?php
class Especialidad extends Model {
    protected $table = 'especialidades';
    
    public function getHabilitadas() {
        $sql = "SELECT id, nombre FROM especialidades WHERE COALESCE(activo,1) = 1 ORDER BY nombre";
        $result = $this->db->query($sql);
        
        $especialidades = [];
        while ($row = $result->fetch_assoc()) {
            $especialidades[(int)$row['id']] = $row['nombre'];
        }
        
        return $especialidades;
    }
    
    public function getAll() {
        $sql = "SELECT id, nombre, COALESCE(activo,1) AS activo FROM especialidades ORDER BY nombre";
        $result = $this->db->query($sql);
        
        $especialidades = [];
        while ($row = $result->fetch_assoc()) {
            $especialidades[] = $row;
        }
        
        return $especialidades;
    }
    
    public function getById($id) {
        $sql = "SELECT id, nombre, COALESCE(activo,1) AS activo FROM especialidades WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }
}