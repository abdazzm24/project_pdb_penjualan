<?php
// FILE: aktifkanmargin.php
session_start();
require_once 'margin.php'; // Pastikan path benar
$marginObj = new Margin();

// Ambil ID User, default ke 1
$iduser = 1; 

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // 1. Ambil data margin saat ini untuk mendapatkan persen
    $data = $marginObj->getById($id);

    if ($data) {
        $persen = floatval($data['persen']);
        $status_aktif = 1; // Kita selalu set ke AKTIF (1)

        // Panggil fungsi update()
        if ($marginObj->update($id, $persen, $status_aktif, $iduser)) {
            $_SESSION['message'] = "Margin ID {$id} berhasil diaktifkan.";
        } else {
            $_SESSION['error'] = "Gagal mengaktifkan margin. Pastikan ID User 1 ada di tabel users.";
        }
    } else {
        $_SESSION['error'] = "Margin tidak ditemukan.";
    }
} else {
    $_SESSION['error'] = "ID Margin tidak valid.";
}

// Redirect kembali ke halaman data margin
header('Location: datamargin.php');
exit; 
// *** PASTIKAN TIDAK ADA KODE HTML DI BAWAH BARIS INI ***
?>