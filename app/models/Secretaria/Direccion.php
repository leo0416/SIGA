<?php
class Direccion extends Model {
    protected $table = 'direcciones';
    
    public function crear($datos) {
        $sql = "INSERT INTO direcciones (calle, numero, entrecalles, barrio, municipio, provincia) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            'ssssss',
            $datos['calle'],
            $datos['numero'],
            $datos['entrecalles'],
            $datos['barrio'],
            $datos['municipio'],
            $datos['provincia']
        );
        
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        
        return $id;
    }
}