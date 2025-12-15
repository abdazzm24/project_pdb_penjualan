<?php
require_once '../../dbconnection_oop.php';

class Barang extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM barang_v";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getAktif() {
        $sql = "SELECT * FROM barang_v_aktif";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getById($id) {
        $sql = "SELECT * FROM barang_v WHERE idbarang = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($jenis, $nama, $idsatuan, $status_barang, $harga) {
        try {
            $stmt = $this->getConnection()->prepare("CALL barang_add(?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiii", $jenis, $nama, $idsatuan, $status_barang, $harga);
            $stmt->execute();
            return ['status' => true, 'message' => 'Barang berhasil ditambahkan'];
        } catch (Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function update($idbarang, $jenis, $nama, $idsatuan, $status_barang, $harga) {
        try {
            $stmt = $this->getConnection()->prepare("CALL barang_update(?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issiii", $idbarang, $jenis, $nama, $idsatuan, $status_barang, $harga);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    public function delete($idbarang) {
        try {
            $stmt = $this->getConnection()->prepare("CALL barang_delete(?)");
            $stmt->bind_param("i", $idbarang);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    public function getAktifPenjualan() {
        $sql = "
            SELECT 
                b.idbarang,
                b.nama AS nama_barang,
                s.nama_satuan AS nama_satuan, /* SESUAIKAN: Gunakan nama kolom yang benar di tabel satuan */
                b.harga AS harga_pokok, 
                /* Hitung Harga Jual Berdasarkan Margin Aktif */
                (b.harga * (1 + (mp.persen/100))) AS harga_jual_dihitung, 
                /* AMBIL STOK AKURAT DARI VIEW */
                COALESCE(v.stok_saat_ini, 0) AS stok_saat_ini
            FROM barang b
            JOIN satuan s ON b.idsatuan = s.idsatuan
            LEFT JOIN margin_penjualan mp ON mp.status_margin = 1 
            LEFT JOIN v_stok_tersedia v ON b.idbarang = v.idbarang /* JOIN ke View Stok */
            WHERE b.status_barang = 1
            ORDER BY b.nama ASC
        ";
        
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
?>
