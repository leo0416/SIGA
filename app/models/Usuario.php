<?php
class Usuario extends Model {
    protected $table = 'usuario';
    protected $primaryKey = 'id';
    
    public function buscarPorUser($user) {
        $stmt = $this->db->prepare("SELECT id, user, rol, pass, COALESCE(activo,1) AS activo FROM {$this->table} WHERE user = ? LIMIT 1");
        $stmt->execute([$user]);
        return $stmt->fetch();
    }
    
    public function buscar($termino) {
        $paramLike = "%$termino%";
        $stmt = $this->db->prepare(
            "SELECT id, user, nombre, apellidos, rol, COALESCE(activo,1) AS activo
             FROM {$this->table}
             WHERE user LIKE ? OR nombre LIKE ? OR apellidos LIKE ? OR rol LIKE ?
             ORDER BY nombre, apellidos"
        );
        $stmt->execute([$paramLike, $paramLike, $paramLike, $paramLike]);
        return $stmt->fetchAll();
    }
    
    public function verificarPassword($password, $storedHash) {
        // Verificación versátil de contraseñas
        if (password_get_info($storedHash)['algo'] !== 0) {
            return password_verify($password, $storedHash);
        }
        
        if (strlen($storedHash) === 32 && preg_match('/^[a-f0-9]{32}$/i', $storedHash)) {
            return hash_equals($storedHash, md5($password));
        }
        
        if (strlen($storedHash) === 40 && preg_match('/^[a-f0-9]{40}$/i', $storedHash)) {
            return hash_equals($storedHash, sha1($password));
        }
        
        return hash_equals($storedHash, $password);
    }
    
    public function actualizarUltimoAcceso($id) {
        try {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET ultimo_acceso = NOW() WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return true;
        }
    }

    public function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function create($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $stmt = $this->db->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        return $stmt->execute($data);
    }

    public function all() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY nombre, apellidos");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function update($id, $data) {
        $setClause = implode(', ', array_map(function($key) {
            return "{$key} = :{$key}";
        }, array_keys($data)));
        
        $data[$this->primaryKey] = $id;
        
        $stmt = $this->db->prepare("UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = :{$this->primaryKey}");
        return $stmt->execute($data);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?");
        return $stmt->execute([$id]);
    }

    public function contarUsuariosActivos() {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE COALESCE(activo, 1) = 1");
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    public function contarPorRol($rol) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE rol = ? AND COALESCE(activo, 1) = 1");
        $stmt->execute([$rol]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}