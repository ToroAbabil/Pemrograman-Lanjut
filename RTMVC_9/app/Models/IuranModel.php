<?php

class IuranModel extends BaseModel {
    protected $table = 'iuran';
    protected $softDelete = true;

    public function getAllWithDetails() {
        $sql = "SELECT i.*, w.nama as nama_warga, w.nik, u.nama as nama_pencatat
                FROM {$this->table} i
                JOIN warga w ON i.warga_id = w.id
                LEFT JOIN users u ON i.dicatat_oleh = u.id
                WHERE i.deleted_at IS NULL
                ORDER BY i.tanggal_iuran DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function findByWargaId($warga_id) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE warga_id = ? AND deleted_at IS NULL 
                ORDER BY tanggal_iuran DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$warga_id]);
        return $stmt->fetchAll();
    }

    public function getStatistics() {
        $sql = "SELECT 
                SUM(CASE WHEN status = 'lunas' THEN jumlah ELSE 0 END) as lunas,
                SUM(CASE WHEN status = 'belum_lunas' THEN jumlah ELSE 0 END) as belum_lunas
                FROM {$this->table} WHERE deleted_at IS NULL";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}