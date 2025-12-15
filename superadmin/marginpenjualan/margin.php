<?php
require_once '../../dbconnection_oop.php';

class Margin extends DBconnection {

    public function __construct() {
        $this->init_connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM margin_v";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getAktif() {
        $sql = "SELECT * FROM margin_v_aktif";
        $result = $this->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getById($id) {
        $sql = "SELECT * FROM margin_v WHERE idmargin_penjualan = ?";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function add($persen, $status, $iduser) {
        try {
            $stmt = $this->getConnection()->prepare("CALL margin_add(?, ?, ?)");
            $stmt->bind_param("dii", $persen, $status, $iduser);
            $stmt->execute();
            return ['status' => true, 'message' => 'Margin berhasil ditambahkan'];
        } catch (Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function update($id, $persen, $status, $iduser) {
        $conn = $this->getConnection();
        
        // 1. Mulai Transaksi (untuk memastikan konsistensi update ganda)
        $conn->begin_transaction(); 

        try {
            // Logika 1: Jika margin ini diaktifkan, nonaktifkan semua margin lain
            if ($status == 1) {
                $sql_deactivate = "
                    UPDATE margin_penjualan
                    SET status_margin = 0, iduser = 1
                    WHERE status_margin = 1 AND idmargin_penjualan <> ?
                ";
                $stmt_deactivate = $conn->prepare($sql_deactivate);
                $stmt_deactivate->bind_param("i", $id);
                $stmt_deactivate->execute();
                
                // --- KOREKSI: Tutup statement de-aktivasi ---
                $stmt_deactivate->close();
            }

            // Logika 2: Update Margin yang Ditentukan
            $sql_update = "
                UPDATE margin_penjualan
                SET persen = ?, status_margin = 1, iduser = 1
                WHERE idmargin_penjualan = ?
            ";
            $stmt_update = $conn->prepare($sql_update);
            // Tipe binding: d (double/persen), i (status), i (id)
            $stmt_update->bind_param("di", $persen, $id);
            
            $success = $stmt_update->execute();
            
            // --- KOREKSI: Tutup statement update juga sebelum commit/rollback ---
            $stmt_update->close(); 

            if ($success) {
                // Commit transaksi jika semua berhasil
                $conn->commit();
                return true;
            } else {
                // Rollback jika update margin gagal
                $conn->rollback();
                return false;
            }
        } catch (Exception $e) {
            // Rollback jika ada error SQL atau Exception lain
            $conn->rollback();
            // Untuk debugging, Anda bisa mengembalikan error: throw $e; 
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->getConnection()->prepare("CALL margin_delete(?)");
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
