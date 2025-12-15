<?php
require_once '../../dbconnection_oop.php';

class Satuan extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }
    
    public function getAll() {
        $sql = "SELECT * FROM satuan_v";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    public function getAktif() {
        $sql = "SELECT * FROM satuan_v_aktif";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getById($id) {
        $sql = "SELECT * FROM satuan_v WHERE idsatuan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($nama_satuan, $status) {
        try {
            $stmt = $this->getConnection()->prepare("CALL satuan_add(?, ?)");
            $stmt->bind_param("si", $nama_satuan, $status);
            $stmt->execute();
            return ['status' => true, 'message' => 'Satuan berhasil ditambahkan'];
        } catch (Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function update($id, $nama_satuan, $status) {
        try {
            $stmt = $this->getConnection()->prepare("CALL satuan_update(?, ?, ?)");
            $stmt->bind_param("isi", $id, $nama_satuan, $status);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->getConnection()->prepare("CALL satuan_delete(?)");
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
