<?php
// FILE: C:\laragon\www\BASDAT\superadmin\penjualan\penjualan.php
require_once '../../dbconnection_oop.php';

class Penjualan extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }

    public function getActiveMargin() {
        // Menggunakan view margin_v_aktif yang seharusnya hanya mengembalikan 1 baris
        $sql = "SELECT idmargin_penjualan, persen FROM margin_v_aktif LIMIT 1";
        $result = $this->getConnection()->query($sql);
        // Pastikan hanya mengembalikan satu baris data
        return $result ? $result->fetch_assoc() : null;
    }

    // 🔹 Ambil semua data penjualan (dari view penjualan_vw)
    public function getAll() {
        $sql = "SELECT * FROM penjualan_vw ORDER BY tanggal_penjualan DESC";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // 🔹 Ambil detail penjualan (dari view detail_penjualan_vw)
    public function getDetailPenjualan($idpenjualan) {
        $sql = "SELECT * FROM detail_penjualan_vw WHERE idpenjualan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idpenjualan);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    // 🔹 Ambil header penjualan berdasarkan ID
    public function getPenjualanById($id) {
        $sql = "SELECT * FROM penjualan_vw WHERE idpenjualan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    // 🔹 Tambah Header Penjualan
    public function insertPenjualan($data_penjualan) {
        $conn = $this->getConnection();
        
        try {
            $conn->begin_transaction();

            // Asumsi SP penjualan_add sudah dibuat (lihat jawaban sebelumnya)
            $stmt = $conn->prepare("CALL penjualan_add(?, ?, ?, ?, ?, @last_id)");
            
            $subtotal_nilai = $data_penjualan['subtotal_nilai'];
            $ppn = $data_penjualan['ppn'];
            $total_nilai = $data_penjualan['total_nilai'];
            $iduser = $data_penjualan['iduser'];
            $idmargin_penjualan = $data_penjualan['idmargin_penjualan'];
            
            $stmt->bind_param("iiiii", $subtotal_nilai, $ppn, $total_nilai, $iduser, $idmargin_penjualan);

            if (!$stmt->execute()) {
                throw new Exception("Execute error header: " . $stmt->error);
            }
            $stmt->close();
            
            // Ambil ID Penjualan yang baru
            $result = $conn->query("SELECT @last_id as id");
            $newId = $result->fetch_assoc()['id'];

            if (!$newId) {
                throw new Exception("Gagal mendapatkan ID Penjualan baru.");
            }
            
            // Wajib bersihkan multi result
            while ($conn->more_results() && $conn->next_result()) {}

            $conn->commit();
            return $newId;
        } catch (Exception $e) {
            $conn->rollback();
            file_put_contents("error_log_penjualan.txt", date('Y-m-d H:i:s') . " | insertPenjualan EX: " . $e->getMessage() . "\n", FILE_APPEND);
            return false;
        }
    }
    
    // 🔹 Tambah Detail Penjualan (Panggil SP_TAMBAH_DETAIL_PENJUALAN)
    public function insertDetailPenjualan($idpenjualan, $idbarang, $harga_satuan, $jumlah) {
        $conn = $this->getConnection();
        $subtotal = $harga_satuan * $jumlah;
        
        try {
            // Panggil stored procedure yang baru: SP_TAMBAH_DETAIL_PENJUALAN
            $stmt = $conn->prepare("CALL SP_TAMBAH_DETAIL_PENJUALAN(?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                return ['status' => false, 'message' => "Prepare CALL SP gagal: " . $conn->error];
            }

            $stmt->bind_param("iiiii",
                $idpenjualan,
                $idbarang,
                $harga_satuan,
                $jumlah,
                $subtotal
            );

            if (!$stmt->execute()) {
                $errMsg = "Execute SP gagal: " . $stmt->error;
                // Bersihkan multi result jika ada
                while ($conn->more_results() && $conn->next_result()) {}
                return ['status' => false, 'message' => $errMsg];
            }
            
            // Bersihkan multi result (penting untuk stored proc)
            while ($conn->more_results() && $conn->next_result()) {}

            return ['status' => true, 'message' => 'OK'];
        } catch (Exception $e) {
            file_put_contents("error_log_penjualan.txt", date('Y-m-d H:i:s') . " | insertDetailPenjualan EX: " . $e->getMessage() . "\n", FILE_APPEND);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    // 🔹 Hapus penjualan + detailnya
    public function deletePenjualan($idpenjualan) {
        try {
            $conn = $this->getConnection();
            $conn->begin_transaction();

            // Trigger harusnya menangani pembalikan Kartu Stok (jika ada)
            // Namun, karena ini Penjualan, biasanya Kartu Stok tidak dibalik
            // Cukup hapus detail dan header
            $stmt1 = $conn->prepare("DELETE FROM detail_penjualan WHERE idpenjualan = ?");
            $stmt1->bind_param("i", $idpenjualan);
            $stmt1->execute();

            $stmt2 = $conn->prepare("DELETE FROM penjualan WHERE idpenjualan = ?");
            $stmt2->bind_param("i", $idpenjualan);
            $stmt2->execute();

            $conn->commit();
            return ['status' => true, 'message' => 'Penjualan berhasil dihapus'];
        } catch (Exception $e) {
            $conn->rollback();
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
?>