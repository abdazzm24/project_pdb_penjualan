<?php
require_once '../../dbconnection_oop.php';

class Kodetindakanterapi extends DBconnection {
    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT kt.idkode_tindakan_terapi, kt.kode, kt.deskripsi_tindakan_terapi, k.nama_kategori, kk.nama_kategori_klinis
                FROM kode_tindakan_terapi kt
                JOIN kategori k ON kt.idkategori = k.idkategori
                JOIN kategori_klinis kk ON kt.idkategori_klinis = kk.idkategori_klinis
                ORDER BY kt.idkode_tindakan_terapi ASC";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getKategori() {
        $sql = "SELECT idkategori, nama_kategori FROM kategori";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getKlinis() {
        $sql = "SELECT idkategori_klinis, nama_kategori_klinis FROM kategori_klinis";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($kode, $deskripsi, $idkategori, $idklinis) {
        $sql = "INSERT INTO kode_tindakan_terapi (kode, deskripsi_tindakan_terapi, idkategori, idkategori_klinis) VALUES (?, ?, ?, ?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("ssii", $kode, $deskripsi, $idkategori, $idklinis); 
        return $query->execute();
    }

    public function update($idkode, $kode, $deskripsi) {
        $sql = "UPDATE kode_tindakan_terapi SET kode = ?, deskripsi_tindakan_terapi = ? WHERE idkode_tindakan_terapi = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('ssi', $kode, $deskripsi, $idkode);
        return $query->execute();
    }

    public function delete($idkode) {
        $sql = "DELETE FROM kode_tindakan_terapi WHERE idkode_tindakan_terapi = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $idkode);
        return $query->execute();
    }
}