<?php
class Estadistica extends Model {
    
    public function obtenerTotalesPrincipales() {
        $sql = "SELECT 
            (SELECT COUNT(*) FROM estudiantes WHERE grado <> 0) as total_vigentes,
            (SELECT COUNT(*) FROM estudiantes WHERE grado = 0) as total_graduados,
            (SELECT COUNT(*) FROM estudiantes WHERE UPPER(COALESCE(estado,'')) LIKE '%BAJ%') as total_bajas,
            (SELECT COUNT(DISTINCT n.estudiante_id) FROM notas n JOIN estudiantes e ON e.id = n.estudiante_id WHERE e.grado <> 0) as total_con_notas";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function obtenerDistribucionEspecialidades() {
        $sql = "SELECT COALESCE(NULLIF(esp.nombre,''),'Sin especialidad') AS name, COUNT(*) AS cnt
                FROM estudiantes e
                LEFT JOIN especialidades esp ON e.especialidad_id = esp.id
                WHERE e.grado <> 0
                GROUP BY COALESCE(NULLIF(esp.nombre,''),'Sin especialidad')
                ORDER BY cnt DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerDistribucionGrados() {
        $sql = "SELECT grado AS grado, COUNT(*) AS cnt
                FROM estudiantes
                WHERE grado <> 0
                GROUP BY grado
                ORDER BY grado ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerDistribucionSexos() {
        $sql = "SELECT COALESCE(NULLIF(TRIM(sexo),''),'Desconocido') AS sexo, COUNT(*) AS cnt
                FROM estudiantes
                WHERE grado <> 0
                GROUP BY sexo";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerDistribucionEstados() {
        $sql = "SELECT UPPER(COALESCE(NULLIF(TRIM(estado),''),'DESCONOCIDO')) AS estado, COUNT(*) AS cnt
                FROM estudiantes
                GROUP BY UPPER(COALESCE(NULLIF(TRIM(estado),''),'DESCONOCIDO'))
                ORDER BY cnt DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerEstudiantesSuspensos() {
        $sql = "SELECT 
            e.id AS estudiante_id,
            e.nombre AS estudiante_nombre,
            e.apellidos AS estudiante_apellidos,
            esp.nombre AS especialidad,
            e.grado,
            a.nombre AS asignatura,
            n.nota
        FROM estudiantes e
        JOIN especialidades esp ON e.especialidad_id = esp.id
        JOIN notas n ON n.estudiante_id = e.id
        JOIN asignaturas a ON n.asignatura_id = a.id
        WHERE e.grado <> 0 
            AND n.nota < 60
        ORDER BY e.apellidos, e.nombre, e.grado, a.nombre";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function contarEstudiantesSuspensos() {
        $sql = "SELECT COUNT(DISTINCT e.id) AS cnt
                FROM estudiantes e
                JOIN notas n ON n.estudiante_id = e.id
                WHERE e.grado <> 0 AND n.nota < 60";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['cnt'] ?? 0;
    }
    
    public function obtenerGraduadosPorEspecialidad() {
        $sql = "SELECT COALESCE(NULLIF(esp.nombre,''),'Sin especialidad') AS name, COUNT(*) AS cnt
                FROM estudiantes e
                LEFT JOIN especialidades esp ON e.especialidad_id = esp.id
                WHERE e.grado = 0
                GROUP BY COALESCE(NULLIF(esp.nombre,''),'Sin especialidad')
                ORDER BY cnt DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerEstadisticasEspecialidades() {
        $sql = "SELECT 
            COUNT(*) AS total_especialidades,
            SUM(CASE WHEN COALESCE(activo,1) = 1 THEN 1 ELSE 0 END) AS activas,
            SUM(CASE WHEN COALESCE(activo,1) = 0 THEN 1 ELSE 0 END) AS inactivas
        FROM especialidades";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function obtenerEspecialidadesConAlumnos() {
        $sql = "SELECT esp.id, esp.nombre, COALESCE(esp.activo,1) AS activo, COUNT(e.id) AS alumnos_vigentes
                FROM especialidades esp
                LEFT JOIN estudiantes e ON e.especialidad_id = esp.id AND e.grado <> 0
                GROUP BY esp.id, esp.nombre, COALESCE(esp.activo,1)
                ORDER BY COALESCE(esp.activo,1) DESC, esp.nombre ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function generarDatosExportacion() {
        $datos = [];
        
        // Totales principales
        $datos['totales'] = $this->obtenerTotalesPrincipales();
        
        // Distribuciones
        $datos['especialidades'] = $this->obtenerDistribucionEspecialidades();
        $datos['grados'] = $this->obtenerDistribucionGrados();
        $datos['sexos'] = $this->obtenerDistribucionSexos();
        $datos['estados'] = $this->obtenerDistribucionEstados();
        $datos['graduados'] = $this->obtenerGraduadosPorEspecialidad();
        $datos['suspensos'] = $this->obtenerEstudiantesSuspensos();
        
        // Estadísticas de especialidades
        $datos['estadisticas_especialidades'] = $this->obtenerEstadisticasEspecialidades();
        $datos['especialidades_detalle'] = $this->obtenerEspecialidadesConAlumnos();
        
        return $datos;
    }
}