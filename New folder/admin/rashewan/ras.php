<?php
require_once '../../dbconnection_oop.php';

class Ras extends DBconnection {
    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT r.idras_hewan, j.nama_jenis_hewan, r.nama_ras
                FROM ras_hewan r
                JOIN jenis_hewan j ON r.idjenis_hewan = j.idjenis_hewan";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // ambil semua jenis hewan (untuk dropdown)
    public function getJenis() {
        $sql = "SELECT idjenis_hewan, nama_jenis_hewan FROM jenis_hewan";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($idjenis, $namaras) {
        $sql = "INSERT INTO ras_hewan (idjenis_hewan, nama_ras) VALUES (?, ?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("is", $idjenis, $namaras);
        return $query->execute();
    }

    public function update($idras, $namaras) {
        $sql = "UPDATE ras_hewan SET nama_ras = ? WHERE idras_hewan = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('si', $namaras, $idras);
        return $query->execute();
    }

    public function delete($idras) {
        $sql = "DELETE FROM ras_hewan WHERE idras_hewan = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $idras);
        return $query->execute();
    }
}