<?php
session_start();
require_once '../datauser/user.php';
require_once '../datavendor/vendor.php';
require_once '../pengadaan/pengadaan.php';
require_once 'penerimaan.php';

$penerimaan = new Penerimaan();
$pengadaan  = new Pengadaan();
$user       = new User();


// ======================================================================
// ===============   JIKA SUBMIT FORM (POST REQUEST)   ==================
// ======================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $idpengadaan = $_POST['idpengadaan'] ?? null;
    $iduser      = $_POST['iduser'] ?? null;

    $id_detail_pengadaan = $_POST['iddetail_pengadaan'] ?? [];
    $jumlah_terima       = $_POST['jumlah_terima'] ?? [];

    if (!$idpengadaan || !$iduser) {
        die("Data tidak lengkap!");
    }

    // 1. INSERT PENERIMAAN HEADER
    $idpenerimaan = $penerimaan->insertPenerimaan($idpengadaan, $iduser);

    if (!$idpenerimaan) {
        die("Gagal membuat penerimaan!");
    }

    // 2. INSERT DETAIL
    $berhasilInsert = false;
    $errors = [];

    foreach ($id_detail_pengadaan as $i => $iddetail) {

        $jumlah = intval($jumlah_terima[$i]);

        if ($iddetail && $jumlah > 0) {

            $result = $penerimaan->insertDetailPenerimaan(
                $idpenerimaan,
                $iddetail,
                $jumlah
            );

            // $result sekarang array ['status'=>bool, 'message'=>string]
            if (is_array($result) && isset($result['status']) && $result['status'] === true) {
                $berhasilInsert = true;
            } else {
                // simpan error detail (agar kita punya jejak)
                $msg = is_array($result) ? $result['message'] : 'Unknown error';
                $errors[] = "iddetail_pengadaan=$iddetail, jumlah=$jumlah -> $msg";
                file_put_contents("error_log_penerimaan.txt", date('Y-m-d H:i:s') . " | Detail insert failed: $msg\n", FILE_APPEND);
            }
        }
    }

    // 3. Jika semua detail gagal → hapus penerimaan header
    if (!$berhasilInsert) {
        // hapus header yang baru dibuat
        $penerimaan->deletePenerimaan($idpenerimaan);

        // log semua error
        file_put_contents("error_log_penerimaan.txt", date('Y-m-d H:i:s') . " | Semua detail gagal: " . implode(" || ", $errors) . "\n", FILE_APPEND);

        die("GAGAL MENERIMA PENERIMAAN: Tidak ada detail yang berhasil disimpan. Periksa file error_log_penerimaan.txt");
    }

    // 4. Berhasil → redirect
    header("Location: datapenerimaan.php?msg=success");
    exit;
}



// ======================================================================
// ============    DATA UNTUK DROPDOWN + DETAIL PENGADAAN    ============
// ======================================================================
$listUser       = $user->getAll();
$listPengadaan  = $pengadaan->getPengadaanUntukPenerimaan();

$detailBarang      = [];
$selectedPengadaan  = null;


// Jika user memilih pengadaan via GET
if (isset($_GET['idpengadaan'])) {

    $idpengadaan = intval($_GET['idpengadaan']);

    // Ambil header pengadaan
    $selectedPengadaan = $pengadaan->getPengadaanById($idpengadaan);

    if (!$selectedPengadaan) {
        echo "<p style='color:red;font-weight:bold'>ID PENGADAAN TIDAK ADA</p>";
    } else {

        // Ambil detail pengadaan
        $detailBarangRaw = $penerimaan->getDetailPengadaan($idpengadaan);

        // Hilangkan duplikat jika ada
        $seen = [];
        foreach ($detailBarangRaw as $row) {
            $key = $row['iddetail_pengadaan'] ?? null;
            if ($key === null || !isset($seen[$key])) {
                $seen[$key] = true;
                $detailBarang[] = $row;
            }
        }

        // Normalisasi / fallback jika ada kolom yang tidak lengkap
        foreach ($detailBarang as &$d) {
            $d['jumlah_pengadaan']       = intval($d['jumlah_pengadaan'] ?? $d['jumlah'] ?? 0);
            $d['jumlah_sudah_diterima']  = intval($d['jumlah_sudah_diterima'] ?? $d['jumlah_diterima'] ?? 0);
            $d['sisa']                   = intval($d['sisa'] ?? ($d['jumlah_pengadaan'] - $d['jumlah_sudah_diterima']));
            $d['harga_satuan']           = intval($d['harga_satuan'] ?? $d['harga'] ?? 0);
        }
        unset($d);
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Penerimaan</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../css/inputdetail.css">

  <script>
    function hitungSubtotal(index) {
        const harga = parseInt(document.querySelector(`#harga-${index}`).value || 0);
        const jumlah = parseInt(document.querySelector(`#jumlah-${index}`).value || 0);
        const subtotal = harga * jumlah;

        document.querySelector(`#subtotal-${index}`).textContent =
            "Rp " + subtotal.toLocaleString("id-ID");

        hitungTotal();
        updateSisaOnInput(index);
    }

    function hitungTotal() {
        let total = 0;

        document.querySelectorAll('.subtotal').forEach(item => {
            const val = parseInt(item.textContent.replace(/[^\d]/g, "")) || 0;
            total += val;
        });

        document.getElementById('total-penerimaan').textContent =
            "Rp " + total.toLocaleString("id-ID");

        // set hidden field (server akan memverifikasi ulang)
        const el = document.querySelector('input[name="total_nilai"]');
        if (el) el.value = total;
    }

    // Update sisa di UI saat user mengubah angka input
    function updateSisaOnInput(index) {
        const jumlahEl = document.querySelector(`#jumlah-${index}`);
        const sisaEl = document.querySelector(`#sisa-${index}`);
        if (!jumlahEl || !sisaEl) return;

        const max = parseInt(jumlahEl.max || 0);
        const val = parseInt(jumlahEl.value || 0);
        let newSisa = max - val;
        if (newSisa < 0) newSisa = 0;
        sisaEl.textContent = "Sisa: " + newSisa;
    }
  </script>

  <style>
    /* sedikit styling tambahan untuk jelas */
    .barang-row { display:flex; gap:8px; align-items:center; margin-bottom:10px; }
    .barang-row input[type="text"] { width:200px; }
    .barang-row input[type="number"] { width:80px; }
    .sisa { color:#444; font-size:0.9rem; padding-left:6px; }
  </style>
</head>

<body>

<div class="container">

    <h2>Input Penerimaan Barang</h2>

    <!-- FORM PILIH PENGADAAN -->
    <form method="get" class="filter-box">
        <label>Pilih Pengadaan</label>
        <select name="idpengadaan" onchange="this.form.submit()" required>
            <option value="">-- pilih pengadaan --</option>

            <?php foreach ($listPengadaan as $p): ?>
                <option value="<?= $p['idpengadaan']; ?>"
                    <?= isset($_GET['idpengadaan']) && intval($_GET['idpengadaan']) === intval($p['idpengadaan']) ? 'selected' : '' ?>>
                    <?= $p['idpengadaan']; ?> |
                    <?= htmlspecialchars($p['nama_vendor']); ?> |
                    <?= $p['tanggal_pengadaan']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($selectedPengadaan): ?>

    <!-- FORM INPUT DATA PENERIMAAN -->
    <form method="post">

        <input type="hidden" name="idpengadaan" value="<?= htmlspecialchars($selectedPengadaan['idpengadaan']) ?>">

        <label>User Penerima</label>
        <select name="iduser" required>
            <option value="">-- pilih user --</option>
            <?php foreach ($listUser as $u): ?>
                <option value="<?= $u['iduser']; ?>"><?= htmlspecialchars($u['username']); ?></option>
            <?php endforeach; ?>
        </select>

        <div class="info-box">
            <p><strong>Vendor :</strong> <?= htmlspecialchars($selectedPengadaan['nama_vendor']); ?></p>
            <p><strong>Tanggal Pengadaan :</strong> <?= htmlspecialchars($selectedPengadaan['tanggal_pengadaan']); ?></p>
            <p><strong>Status Pengadaan :</strong> <?= htmlspecialchars($selectedPengadaan['status_pengadaan']); ?></p>
        </div>

        <h3>Detail Barang Pengadaan</h3>

        <div class="detail-box">

            <?php foreach ($detailBarang as $i => $d): 
                // gunakan nama kolom yang dikembalikan oleh getDetailPengadaan()
                $iddetail = $d['iddetail_pengadaan'] ?? '';
                $nama_barang = $d['nama_barang'] ?? ($d['nama'] ?? '');
                $nama_satuan = $d['nama_satuan'] ?? '';
                $jumlah_pengadaan = intval($d['jumlah_pengadaan'] ?? ($d['jumlah'] ?? 0));
                $jumlah_sudah = intval($d['jumlah_sudah_diterima'] ?? ($d['jumlah_diterima'] ?? 0));
                $sisa = intval($d['sisa'] ?? ($jumlah_pengadaan - $jumlah_sudah));
                $harga = intval($d['harga_satuan'] ?? 0);
            ?>

                <div class="barang-row">
                    <!-- id detail pengadaan (dipakai oleh SP untuk link ke baris pengadaan) -->
                    <input type="hidden" name="iddetail_pengadaan[]" value="<?= htmlspecialchars($iddetail); ?>">

                    <input type="text" readonly value="<?= htmlspecialchars($nama_barang); ?>">
                    <input type="text" readonly value="<?= htmlspecialchars($nama_satuan); ?>">

                    

                    <!-- input jumlah terima (maks = sisa) -->
                    <input type="number"
                           id="jumlah-<?= $i ?>"
                           name="jumlah_terima[]"
                           min="0"
                           max="<?= $sisa ?>"
                           value="0"
                           onchange="hitungSubtotal(<?= $i ?>)">

                    <input type="number"
                           id="harga-<?= $i ?>"
                           value="<?= $harga ?>"
                           readonly>

                    <span class="subtotal" id="subtotal-<?= $i ?>">Rp 0</span>

                    <!-- SISA BARANG -->
                    <span class="sisa" id="sisa-<?= $i ?>">Sisa: <?= $sisa ?></span>
                </div>

            <?php endforeach; ?>

            <?php if (empty($detailBarang)): ?>
                <p>Tidak ada item di pengadaan ini atau semua sudah diterima.</p>
            <?php endif; ?>

        </div>

        <div class="bottom-box">
            <a href="datapenerimaan.php" class="back-btn">← Kembali</a>

            <div class="right-box">
                <div class="total">
                    Total Penerimaan:
                    <span id="total-penerimaan">Rp 0</span>
                </div>

                <input type="hidden" name="total_nilai" value="0">

                <button type="submit" class="submit-btn">Simpan Penerimaan</button>
            </div>
        </div>

    </form>

    <?php endif; ?>

</div>

</body>
</html>
