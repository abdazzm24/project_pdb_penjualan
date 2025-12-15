<?php
require_once '../../dbconnection_oop.php';

class Pengadaan extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }

    // 🔹 Ambil semua data pengadaan (dari view)
    public function getAll() {
        $sql = "SELECT * FROM pengadaan_vw ORDER BY tanggal_pengadaan DESC";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // 🔹 Ambil hanya pengadaan dengan status Pending
    public function getPending() {
        $sql = "SELECT * FROM pengadaan_vw WHERE status_pengadaan = 'Pending'";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    public function getOnprogress() {
        $sql = "SELECT * FROM pengadaan_vw WHERE status_pengadaan = 'On Progress'";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getSelesai() {
        $sql = "SELECT * FROM pengadaan_vw WHERE status_pengadaan = 'Selesai'";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    
    // 🔹 Ambil detail pengadaan (berdasarkan view detail)
    public function getDetail($idpengadaan) {
        $sql = "SELECT * FROM detail_pengadaan_vw WHERE idpengadaan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idpengadaan);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    // 🔹 Ambil pengadaan berdasarkan ID (bisa pakai WHERE di view)
    public function getById($id) {
        $sql = "SELECT * FROM pengadaan_vw WHERE idpengadaan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertPengadaan($iduser, $idvendor) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare("
            INSERT INTO pengadaan (iduser, idvendor, status_pengadaan, subtotal_nilai, ppn, total_nilai)
            VALUES (?, ?, 'P', 0, 0, 0)
        ");
        if (!$stmt) {
            die("Prepare error: " . $conn->error);
        }
        $stmt->bind_param("ii", $iduser, $idvendor);

        if (!$stmt->execute()) {
            die("Execute error: " . $stmt->error);
        }
        return $conn->insert_id;
    }
    
    // 🔹 Tambah detail pengadaan baru (pakai stored procedure)
    public function addDetail($idpengadaan, $idbarang, $jumlah) {
        $conn = $this->getConnection();
        try {
            // Cek apakah koneksi memiliki hasil yang tidak dibaca dari query sebelumnya
            while($conn->more_results() && $conn->next_result()) {
                // Lakukan pembersihan hasil
                if($res = $conn->store_result()) {
                    $res->free();
                }
            }
            
            $stmt = $conn->prepare("CALL sp_tambah_detail_pengadaan_baru(?, ?, ?)");
            
            if (!$stmt) {
                // Tampilkan error jika prepare gagal
                throw new Exception("Prepare Gagal: " . $conn->error);
            }
            
            $stmt->bind_param("iii", $idpengadaan, $idbarang, $jumlah);
            
            if (!$stmt->execute()) {
                // Tampilkan error jika execute gagal
                throw new Exception("Execute Gagal: " . $stmt->error);
            }

            return ['status' => true, 'message' => 'Detail pengadaan berhasil ditambahkan'];
        } catch (Exception $e) {
            // Ini akan menangkap error dari prepare, execute, atau exception lainnya
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function getDetailPengadaan($idpengadaan)
    {
        $sql = "
            SELECT 
                dp.iddetail_pengadaan,
                dp.idpengadaan,
                dp.idbarang,
                b.nama_barang,
                s.nama_satuan,
                dp.jumlah AS jumlah_pengadaan,
                dp.harga_satuan,
                dp.subtotal,

                -- total yang sudah diterima
                COALESCE((
                    SELECT SUM(jumlah_terima)
                    FROM detail_penerimaan
                    WHERE iddetail_pengadaan = dp.iddetail_pengadaan
                ), 0) AS jumlah_diterima,

                -- sisa otomatis
                (dp.jumlah - COALESCE((
                    SELECT SUM(jumlah_terima)
                    FROM detail_penerimaan
                    WHERE iddetail_pengadaan = dp.iddetail_pengadaan
                ), 0)) AS sisa

            FROM detail_pengadaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.idpengadaan = ?
            ORDER BY dp.iddetail_pengadaan ASC
        ";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idpengadaan);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }


    // 🔹 Update detail pengadaan (ubah jumlah dan harga)
    public function updatePengadaan($iddetail, $idbarang, $jumlah)
    {
        $sql = "CALL sp_update_detail_pengadaan(?, ?, ?)";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("iii", $iddetail, $idbarang, $jumlah);

        return $stmt->execute();
    }

    // 🔹 Hapus pengadaan + detailnya
    public function delete($id) {
        try {
            $conn = $this->getConnection();
            $conn->begin_transaction();

            $stmt1 = $conn->prepare("DELETE FROM detail_pengadaan WHERE idpengadaan = ?");
            $stmt1->bind_param("i", $id);
            $stmt1->execute();

            $stmt2 = $conn->prepare("DELETE FROM pengadaan WHERE idpengadaan = ?");
            $stmt2->bind_param("i", $id);
            $stmt2->execute();

            $conn->commit();
            return ['status' => true, 'message' => 'Pengadaan berhasil dihapus'];
        } catch (Exception $e) {
            $conn->rollback();
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function getPengadaanUntukPenerimaan() {
        $sql = "SELECT 
                    idpengadaan,
                    nama_vendor,
                    tanggal_pengadaan,
                    status_pengadaan
                FROM pengadaan_vw
                WHERE status_pengadaan IN ('Pending', 'On Progress')
                ORDER BY tanggal_pengadaan DESC";

        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getPengadaanById($id) {
        $sql = "SELECT * FROM pengadaan_vw WHERE idpengadaan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>