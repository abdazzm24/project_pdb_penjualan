<?php
require_once '../../dbconnection_oop.php';

class Pet extends DBconnection {
    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT p.idpet, p.nama AS nama_pet, p.tanggal_lahir, p.warna_tanda, p.jenis_kelamin, r.nama_ras, u.nama AS nama_pemilik
                FROM pet p
                JOIN ras_hewan r ON p.idras_hewan = r.idras_hewan
                JOIN pemilik pi ON p.idpemilik = pi.idpemilik
                JOIN user u ON pi.iduser = u.iduser";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getPemilik() {
        $sql = "SELECT p.idpemilik, u.nama 
                FROM pemilik p
                JOIN user u ON p.iduser = u.iduser";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getRas() {
        $sql = "SELECT idras_hewan, nama_ras FROM ras_hewan";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($namapemilik, $idras, $nama, $tgllahir, $warnatanda, $jk) {
        $sql = "INSERT INTO pet (idpemilik, idras_hewan, nama, tanggal_lahir, warna_tanda, jenis_kelamin) VALUES (?, ?, ?, ?, ?, ?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("iissss", $namapemilik, $idras, $nama, $tgllahir, $warnatanda, $jk); 
        return $query->execute();
    }

    public function update($nama, $idpet, $tgllahir, $warnatanda, $jk) {
        $sql = "UPDATE pet SET nama = ?, tanggal_lahir = ?, warna_tanda = ?, jenis_kelamin = ? WHERE idpet = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('ssssi', $nama, $tgllahir, $warnatanda, $jk, $idpet);
        return $query->execute();
    }

    public function delete($idpet) {
        $sql = "DELETE FROM pet WHERE idpet = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $idpet);
        return $query->execute();
    }
}