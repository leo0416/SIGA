<?php
class Estudiante extends Model {
    protected $table = 'estudiantes';
    
    public function crear($datos) {
        $sql = "INSERT INTO estudiantes (nombre, apellidos, carnet_identidad, fecha_nacimiento, sexo, telefono, direccion_id, especialidad_id, grado, estado, foto) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            'ssssssiiiss',
            $datos['nombre'],
            $datos['apellidos'],
            $datos['carnet_identidad'],
            $datos['fecha_nacimiento'],
            $datos['sexo'],
            $datos['telefono'],
            $datos['direccion_id'],
            $datos['especialidad_id'],
            $datos['grado'],
            $datos['estado'],
            $datos['foto']
        );
        
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        
        return $id;
    }
    
    public function relacionarRepresentantes($estudiante_id, $padre_id, $madre_id) {
        if ($padre_id) {
            $sql = "INSERT INTO estudiante_representante (estudiante_id, representante_id, es_principal) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $es_principal = 1;
            $stmt->bind_param('iii', $estudiante_id, $padre_id, $es_principal);
            $stmt->execute();
            $stmt->close();
        }
        
        if ($madre_id) {
            $sql = "INSERT INTO estudiante_representante (estudiante_id, representante_id, es_principal) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $es_principal = 0;
            $stmt->bind_param('iii', $estudiante_id, $madre_id, $es_principal);
            $stmt->execute();
            $stmt->close();
        }
    }
}