<?php
require_once '../dbconnection_oop.php';

class Satuan extends DBconnection {

   public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM satuan";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($nama, $status) {
        $sql = "INSERT INTO satuan (nama_satuan, status_satuan) VALUES (?, ?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("si", $nama, $status);
        return $query->execute();
    }

    public function update($idsatuan, $nama, $status) {
        $sql = "UPDATE satuan SET nama_satuan = ?, status_satuan = ? WHERE idsatuan = ?";
        $query = $this->getConnection()->prepare(query: $sql);
        $query->bind_param('sii', $nama, $status, $idsatuan);
        return $query->execute();
    }

    public function delete($idsatuan) {
        $sql = "DELETE FROM satuan WHERE idsatuan = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $idsatuan);
        return $query->execute();
    }

}