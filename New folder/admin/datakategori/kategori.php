<?php
require_once '../../dbconnection_oop.php';

class Kategori extends DBconnection {
    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM kategori";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($idkategori, $namakategori) {
        $sqlmax = "SELECT IFNULL(MAX(idkategori), 0) + 1 AS id_baru FROM kategori";
        $result = $this->getConnection()->query($sqlmax);
        $row = $result->fetch_assoc();
        $idkategori = (int)$row['id_baru'];

        $sql = "INSERT INTO kategori (idkategori, nama_kategori) VALUES (?, ?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("is", $idkategori, $namakategori);
        return $query->execute();
    }

    public function update($idkategori, $namakategori) {
        $sql = "UPDATE kategori SET nama_kategori = ? WHERE idkategori = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('si', $namakategori, $idkategori);
        return $query->execute();
    }

    public function delete($idkategori) {
        $sql = "DELETE FROM kategori WHERE idkategori = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $idkategori);
        return $query->execute();
    }
}