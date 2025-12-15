<?php
require_once '../../dbconnection_oop.php';

class Riwayat extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }

    // Ambil semua data kartu stok
    public function getAll() {
        $sql = "SELECT * FROM kartu_stok_vw ORDER BY tanggal DESC";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Ambil berdasarkan ID
    public function getById($id) {
        $sql = "SELECT * FROM kartu_stok_vw WHERE idkartu_stok = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Search (nama barang / jenis transaksi / nomor transaksi)
    public function search($keyword) {
        $keyword = "%$keyword%";
        
        $sql = "SELECT * FROM kartu_stok_vw 
                WHERE nama_barang LIKE ? COLLATE utf8mb4_general_ci
                    OR jenis_transaksi_ket LIKE ? COLLATE utf8mb4_general_ci
                    OR idtransaksi LIKE ? COLLATE utf8mb4_general_ci
                ORDER BY tanggal DESC";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("sss", $keyword, $keyword, $keyword);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

}
?>
