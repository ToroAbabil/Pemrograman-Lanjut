<?php

abstract class BaseModel {
    protected $db;
    protected $table;
    protected $softDelete = false;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function findAll($includeDeleted = false) {
        $sql = "SELECT * FROM {$this->table}";
        if ($this->softDelete && !$includeDeleted) {
            $sql .= " WHERE deleted_at IS NULL";
        }
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function findById($id, $includeDeleted = false) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        if ($this->softDelete && !$includeDeleted) {
            $sql .= " AND deleted_at IS NULL";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $keys = array_keys($data);
        $fields = implode(', ', $keys);
        $placeholders = ':' . implode(', :', $keys);
        
        $sql = "INSERT INTO {$this->table} ($fields) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        return $stmt->execute();
    }
    
    public function update($id, $data) {
        $fields = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
        }
        $fieldString = implode(', ', $fields);
        
        $sql = "UPDATE {$this->table} SET $fieldString WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->bindValue(':id', $id);
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        if ($this->softDelete) {
            return $this->softDeleteRecord($id);
        }
        
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    protected function softDeleteRecord($id) {
        $sql = "UPDATE {$this->table} SET deleted_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    public function restore($id) {
        if (!$this->softDelete) {
            return false;
        }
        
        $sql = "UPDATE {$this->table} SET deleted_at = NULL WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    public function bulkRestore($ids) {
        if (!$this->softDelete || empty($ids)) {
            return false;
        }
        
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "UPDATE {$this->table} SET deleted_at = NULL WHERE id IN ($placeholders)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($ids);
    }
    
    public function getTrashed() {
        if (!$this->softDelete) {
            return [];
        }
        
        $sql = "SELECT * FROM {$this->table} WHERE deleted_at IS NOT NULL";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function forceDelete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}