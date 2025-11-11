<?php
class Representante extends Model {
    protected $table = 'representantes';
    
    public function crear($datos) {
        $sql = "INSERT INTO representantes (nombre, parentesco, ocupacion, telefono, centro_trabajo) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            'sssss',
            $datos['nombre'],
            $datos['parentesco'],
            $datos['ocupacion'],
            $datos['telefono'],
            $datos['centro_trabajo']
        );
        
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        
        return $id;
    }
}