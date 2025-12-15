<?php
require_once '../../dbconnection_oop.php';

class Jenis extends DBconnection {

   public function __construct() {
        $this->init_connect();
    }

    // ambil semua jenis hewan
    public function getAll() {
        $sql = "SELECT * FROM jenis_hewan";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    //create
    public function create($namaJenis) {
        // cek jenis sudah ada
        $sqlCheck = "SELECT idjenis_hewan FROM jenis_hewan WHERE nama_jenis_hewan = ?";
        $stmtCheck = $this->getConnection()->prepare($sqlCheck);
        $stmtCheck->bind_param("s", $namaJenis);
        $stmtCheck->execute();
        $result = $stmtCheck->get_result();

        if ($result->num_rows > 0) {
            return ['status' => false, 'message' => 'Jenis hewan sudah digunakan'];
        }

        $sql = "INSERT INTO jenis_hewan (nama_jenis_hewan) VALUES (?)";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param("s", $namaJenis);
        
        if ($query->execute()) {
        return ['status' => true, 'message' => 'Jenis hewan berhasil dibuat'];
        } else {
            return ['status' => false, 'message' => 'Gagal membuat jenis hewan: ' . $query->error];
        }
    }

    public function update($idjenis, $namaJenis) {
        $sql = "UPDATE jenis_hewan SET nama_jenis_hewan = ? WHERE idjenis_hewan = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('si', $namaJenis, $idjenis);
        return $query->execute();
    }

    public function delete($idjenis) {
        $sqlRas = "DELETE FROM ras_hewan WHERE idjenis_hewan = ?";
        $queryRas = $this->getConnection()->prepare($sqlRas);
        $queryRas->bind_param('i', $idjenis);
        $queryRas->execute();
        
        $sql = "DELETE FROM jenis_hewan WHERE idjenis_hewan = ?";
        $query = $this->getConnection()->prepare($sql);
        $query->bind_param('i', $idjenis);
        return $query->execute();
    }

}