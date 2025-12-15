<?php
require_once '../../dbconnection_oop.php';

class KategoriKlinis extends DBconnection {
    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM kategori_klinis";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($idkategoriklinis, $namakategoriklinis) {
        $sqlmax = "SELECT IFNULL(MAX(idkategori_klinis), 0) + 1 AS id_baru FROM kategori_klinis";
        $result = $this->getConnection()->query($sqlmax);
        $row = $result->fetch_assoc();
        $idkategoriklinis = (int)$row['id_baru'];

        $sql = "INSERT INTO kategori_klinis (idkategori_klinis, nama_kategori_klinis) VALUES (?, ?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("is", $idkategoriklinis, $namakategoriklinis);
        return $query->execute();
    }

    public function update($idkategoriklinis, $namakategoriklinis) {
        $sql = "UPDATE kategori_klinis SET nama_kategori_klinis = ? WHERE idkategori_klinis = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('si', $namakategoriklinis, $idkategoriklinis);
        return $query->execute();
    }

    public function delete($idkategoriklinis) {
        $sql = "DELETE FROM kategori_klinis WHERE idkategori_klinis = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $idkategoriklinis);
        return $query->execute();
    }
}