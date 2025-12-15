<?php
require_once '../../dbconnection_oop.php';

class Penerimaan extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }

    // 🔹 Ambil semua data pengadaan (dari view)
    public function getAll() {
        $sql = "SELECT * FROM penerimaan_vw ORDER BY tanggal_penerimaan DESC";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getOnprogress() {
        $sql = "SELECT * FROM penerimaan_vw WHERE status_penerimaan = _utf8mb4 'On Progress' COLLATE utf8mb4_general_ci";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getSelesai() {
        $sql = "SELECT * FROM penerimaan_vw WHERE status_penerimaan = _utf8mb4 'Selesai' COLLATE utf8mb4_general_ci";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // 🔹 Ambil detail pengadaan (berdasarkan view detail)
    public function getDetailPengadaan($idpengadaan)
    {
        $sql = "
            SELECT 
                dp.iddetail_pengadaan,
                dp.idpengadaan,
                dp.idbarang,
                b.nama AS nama_barang,
                s.nama_satuan,
                dp.jumlah AS jumlah_pengadaan,
                dp.harga_satuan,
                
                COALESCE((
                    SELECT SUM(jumlah_terima)
                    FROM detail_penerimaan
                    WHERE iddetail_pengadaan = dp.iddetail_pengadaan
                ), 0) AS jumlah_sudah_diterima,

                (dp.jumlah - COALESCE((
                    SELECT SUM(jumlah_terima)
                    FROM detail_penerimaan
                    WHERE iddetail_pengadaan = dp.iddetail_pengadaan
                ), 0)) AS sisa

            FROM detail_pengadaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.idpengadaan = ?
            ORDER BY dp.iddetail_pengadaan ASC
        ";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idpengadaan);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    // 🔹 Ambil pengadaan berdasarkan ID (bisa pakai WHERE di view)
    public function getPengadaanById($id) {
        $sql = "SELECT * FROM pengadaan_vw WHERE idpengadaan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function getPenerimaanById($id) {
        $sql = "SELECT * FROM penerimaan_vw WHERE idpenerimaan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertPenerimaan($idpengadaan, $iduser) {
        $conn = $this->getConnection();

        try {
            $conn->begin_transaction();

            $stmt = $conn->prepare("
                INSERT INTO penerimaan (idpengadaan, iduser, status_penerimaan, created_at)
                VALUES (?, ?, 'O', NOW())
            ");

            if (!$stmt) {
                throw new Exception("Prepare error: " . $conn->error);
            }

            $stmt->bind_param("ii", $idpengadaan, $iduser);

            if (!$stmt->execute()) {
                throw new Exception("Execute error: " . $stmt->error);
            }

            $newId = $conn->insert_id;

            $conn->commit();

            return $newId;
        } catch (Exception $e) {
            $conn->rollback();
            return false;
        }
    }
    
    // 🔹 Tambah detail pengadaan baru (pakai stored procedure)
    public function insertDetailPenerimaan($idpenerimaan, $iddetail_pengadaan, $jumlah_terima) {
        $conn = $this->getConnection();

        try {
            // Ambil idbarang & harga_satuan dari tabel detail_pengadaan
            $stmtGet = $conn->prepare("
                SELECT idbarang, harga_satuan
                FROM detail_pengadaan
                WHERE iddetail_pengadaan = ?
                LIMIT 1
            ");
            if (!$stmtGet) {
                throw new Exception("Prepare select detail_pengadaan failed: " . $conn->error);
            }
            $stmtGet->bind_param("i", $iddetail_pengadaan);
            if (!$stmtGet->execute()) {
                throw new Exception("Execute select detail_pengadaan failed: " . $stmtGet->error);
            }

            $row = $stmtGet->get_result()->fetch_assoc();
            if (!$row) {
                return ['status' => false, 'message' => "Detail pengadaan (id $iddetail_pengadaan) tidak ditemukan."];
            }

            $idbarang     = intval($row['idbarang']);
            $harga_satuan = intval($row['harga_satuan']);

            // Panggil stored procedure dengan PARAMETER YANG BENAR (idbarang, bukan iddetail)
            $stmt = $conn->prepare("CALL sp_tambah_detail_penerimaan_baru(?, ?, ?, ?, ?)");
            if (!$stmt) {
                return ['status' => false, 'message' => "Prepare CALL SP gagal: " . $conn->error];
            }

            $stmt->bind_param("iiiii",
                $idpenerimaan,
                $iddetail_pengadaan,
                $idbarang,
                $jumlah_terima,
                $harga_satuan
            );

            if (!$stmt->execute()) {
                // capture SP error
                $errMsg = "Execute SP gagal: " . $stmt->error;
                // bersihkan multi result jika ada
                while ($conn->more_results() && $conn->next_result()) {}
                return ['status' => false, 'message' => $errMsg];
            }

            // bersihkan multi result (penting untuk stored proc)
            while ($conn->more_results() && $conn->next_result()) {}

            return ['status' => true, 'message' => 'OK'];
        } catch (Exception $e) {
            // log dan kembalikan pesan
            file_put_contents("error_log_penerimaan.txt", date('Y-m-d H:i:s') . " | insertDetailPenerimaan EX: " . $e->getMessage() . "\n", FILE_APPEND);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }



    public function getPengadaanUntukPenerimaan() {
        $sql = "
            SELECT idpengadaan, nama_vendor, tanggal_pengadaan, status_pengadaan
            FROM pengadaan_vw
            WHERE status_pengadaan IN ('pending', 'on progress')
            ORDER BY tanggal_pengadaan DESC
        ";

        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getDetailPenerimaan($idpenerimaan) {
        $sql = "SELECT * FROM detail_penerimaan_vw WHERE idpenerimaan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idpenerimaan);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // 🔹 Hapus penerimaan + detailnya
    public function deletePenerimaan($idpenerimaan) {
        try {
            $conn = $this->getConnection();
            $conn->begin_transaction();

            $stmt1 = $conn->prepare("DELETE FROM detail_penerimaan WHERE idpenerimaan = ?");
            $stmt1->bind_param("i", $idpenerimaan);
            $stmt1->execute();

            $stmt2 = $conn->prepare("DELETE FROM penerimaan WHERE idpenerimaan = ?");
            $stmt2->bind_param("i", $idpenerimaan);
            $stmt2->execute();

            $conn->commit();
            return ['status' => true, 'message' => 'Penerimaan berhasil dihapus'];
        } catch (Exception $e) {
            $conn->rollback();
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
?>