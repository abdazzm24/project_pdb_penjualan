<?php
require_once '../datauser/user.php';

class Pemilik extends User {

    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT p.idpemilik, u.nama, p.no_wa, p.alamat, u.email
                FROM pemilik p
                JOIN user u ON p.iduser = u.iduser";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getUsers() {
        $sql = "SELECT iduser, nama FROM user";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function createPemilik($iduser, $no_wa, $alamat) {
        $sqlmax = "SELECT IFNULL(MAX(idpemilik), 0) + 1 AS id_baru FROM pemilik";
        $result = $this->getConnection()->query($sqlmax);
        $row = $result->fetch_assoc();
        $idpemilik = (int)$row['id_baru'];

        $sql = "INSERT INTO pemilik (idpemilik, iduser, no_wa, alamat) VALUES (?, ?, ?, ?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("iiss", $idpemilik, $iduser, $no_wa, $alamat);
        return $query->execute();
    }

    public function updatePemilik($idpemilik, $no_wa, $alamat) {
        $sql = "UPDATE pemilik SET no_wa = ?, alamat = ? WHERE idpemilik = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('ssi', $no_wa, $alamat, $idpemilik);
        return $query->execute();
    }

    public function deletePemilik($idpemilik) {
        $sql = "DELETE FROM pemilik WHERE idpemilik = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $idpemilik);
        return $query->execute();
    }
}