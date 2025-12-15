<?php
require_once '../../dbconnection_oop.php';

class KartuStok extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }

    // Ambil semua data kartu stok
    public function getAll() {
        $sql = "
            SELECT 
                b.idbarang,
                b.nama AS nama_barang,
                s.nama_satuan AS nama_satuan,
                v.stok_saat_ini
            FROM barang b
            JOIN satuan s ON b.idsatuan = s.idsatuan
            LEFT JOIN v_stok_tersedia v ON b.idbarang = v.idbarang
            WHERE b.status_barang = 1
            ORDER BY b.nama ASC
        ";
        $result = $this->getConnection()->query($sql);
        // Tangani jika stok NULL (artinya barang baru dan belum ada transaksi)
        $data = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        foreach ($data as &$row) {
            if (is_null($row['stok_saat_ini'])) {
                $row['stok_saat_ini'] = 0;
            }
        }
        return $data;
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
        
        // Query BARU: Mencari berdasarkan nama barang di Ringkasan Stok
        $sql = "
            SELECT 
                b.idbarang,
                b.nama AS nama_barang,
                s.nama AS nama_satuan,
                v.stok_saat_ini
            FROM barang b
            JOIN satuan s ON b.idsatuan = s.idsatuan
            LEFT JOIN v_stok_tersedia v ON b.idbarang = v.idbarang
            WHERE b.status_barang = 1
            AND b.nama LIKE ? COLLATE utf8mb4_general_ci
            ORDER BY b.nama ASC
        ";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("s", $keyword);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        // Tangani jika stok NULL
        foreach ($data as &$row) {
            if (is_null($row['stok_saat_ini'])) {
                $row['stok_saat_ini'] = 0;
            }
        }
        return $data;
    }

}
?>
