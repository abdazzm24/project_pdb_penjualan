<?php
require_once '../../dbconnection_oop.php';

class Vendor extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM vendor_v";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getAktif() {
        $sql = "SELECT * FROM vendor_v_aktif";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getById($id) {
        $sql = "SELECT * FROM vendor_v WHERE idvendor = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($nama_vendor, $badan_hukum, $status_vendor) {
        try {
            $stmt = $this->getConnection()->prepare("CALL vendor_add(?, ?, ?)");
            $stmt->bind_param("sss", $nama_vendor, $badan_hukum, $status_vendor);
            $stmt->execute();
            return ['status' => true, 'message' => 'Vendor berhasil ditambahkan'];
        } catch (Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function update($id, $nama_vendor, $badan_hukum, $status_vendor) {
        try {
            $stmt = $this->getConnection()->prepare("CALL vendor_update(?, ?, ?, ?)");
            $stmt->bind_param("isss", $id, $nama_vendor, $badan_hukum, $status_vendor);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->getConnection()->prepare("CALL vendor_delete(?)");
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
