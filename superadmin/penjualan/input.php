<?php
// FILE: C:\laragon\www\BASDAT\superadmin\penjualan\input.php

session_start();
require_once '../datauser/user.php';
require_once '../marginpenjualan/margin.php';
require_once '../databarang/barang.php'; 
require_once 'penjualan.php';

$penjualanObj = new Penjualan();
$marginObj    = new Margin(); 
$barangObj    = new Barang(); // Asumsikan class Barang ada
$userObj      = new User();

// Ambil data yang dibutuhkan
$listUser          = $userObj->getAll();
$marginAktif       = $penjualanObj->getActiveMargin(); 
// Panggil method baru yang spesifik untuk penjualan (mengandung stok_saat_ini)
$listBarangAktif   = $barangObj->getAktifPenjualan(); 

$idmargin_penjualan = $marginAktif['idmargin_penjualan'] ?? null;
$persen_margin      = $marginAktif['persen'] ?? 0;
$PPN_RATE           = 0.10; // 10%

// ======================================================================
// ===============      JIKA SUBMIT FORM (POST REQUEST)      ==============
// ======================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Ambil data header
    $iduser             = $_POST['iduser'] ?? null;
    $total_nilai_post   = intval($_POST['total_nilai'] ?? 0); 

    // 2. Ambil data detail
    $idbarang_arr       = $_POST['idbarang'] ?? [];
    $harga_satuan_arr   = $_POST['harga_satuan'] ?? [];
    $jumlah_arr         = $_POST['jumlah'] ?? [];

    // Validasi Dasar
    if (!$iduser || !$idmargin_penjualan) {
        die("Data header tidak lengkap! (User/Margin)");
    }
    if (count($idbarang_arr) === 0) {
        die("Tidak ada item barang yang diinput.");
    }
    
    // Hitung ulang dan siapkan detail
    $subtotal_transaksi = 0;
    $data_details = [];
    $berhasilInsert = false;

    // Ambil data stok barang (Mapping dari data yang diambil getAktifPenjualan())
    $stok_barang = [];
    foreach ($listBarangAktif as $b) {
        $stok_barang[$b['idbarang']] = $b['stok_saat_ini'] ?? 0; 
    }

    foreach ($idbarang_arr as $i => $idbarang) {
        $jumlah = intval($jumlah_arr[$i] ?? 0);
        $harga_satuan = intval($harga_satuan_arr[$i] ?? 0);
        $stok_tersedia = $stok_barang[$idbarang] ?? 0;
        
        // Validasi Stok di sisi Server MENGGUNAKAN STOK AKURAT DARI V_STOK_TERSEDIA
        if ($jumlah > $stok_tersedia) {
             die("Gagal: Jumlah jual barang ID {$idbarang} ({$jumlah}) melebihi stok ({$stok_tersedia}).");
        }
        
        if ($idbarang && $jumlah > 0 && $harga_satuan > 0) {
            $subtotal_detail = $harga_satuan * $jumlah;
            $subtotal_transaksi += $subtotal_detail;
            
            $data_details[] = [
                'idbarang' => $idbarang,
                'harga_satuan' => $harga_satuan,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal_detail,
            ];
        }
    }
    
    if ($subtotal_transaksi === 0) {
        die("Tidak ada item yang memiliki jumlah > 0 atau harga > 0.");
    }

    // Hitung PPN dan Total Akhir
    $ppn_nilai = round($subtotal_transaksi * $PPN_RATE);
    $total_nilai_akhir = $subtotal_transaksi + $ppn_nilai;

    // Data Header
    $data_penjualan = [
        'subtotal_nilai' => $subtotal_transaksi,
        'ppn' => $ppn_nilai,
        'total_nilai' => $total_nilai_akhir,
        'iduser' => $iduser,
        'idmargin_penjualan' => $idmargin_penjualan,
    ];

    // 3. PROSES INSERT
    
    // Insert Header (Panggil insertPenjualan)
    $idpenjualan = $penjualanObj->insertPenjualan($data_penjualan);
    
    if (!$idpenjualan) {
        die("Gagal membuat header penjualan!");
    }

    // Insert Detail (Panggil insertDetailPenjualan/SP)
    $errors = [];
    foreach ($data_details as $detail) {
        
        $result = $penjualanObj->insertDetailPenjualan(
            $idpenjualan, 
            $detail['idbarang'], 
            $detail['harga_satuan'], 
            $detail['jumlah']
        );
        
        if ($result['status'] === true) {
            $berhasilInsert = true;
        } else {
            $errors[] = "Barang ID {$detail['idbarang']} gagal: " . $result['message'];
        }
    }

    // 4. Handle Kegagalan Total
    if (!$berhasilInsert) {
        $penjualanObj->deletePenjualan($idpenjualan);
        die("GAGAL MEMBUAT PENJUALAN: Tidak ada detail yang berhasil disimpan. Header dihapus. Detail Gagal: " . implode(", ", $errors));
    }

    // 5. Berhasil -> redirect
    header("Location: detailpenjualan.php?id=$idpenjualan&msg=success");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Input Penjualan</title>

 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="../../css/inputdetail.css">
 <script>
    // Data barang PHP di-encode ke JS
    const LIST_BARANG = <?= json_encode($listBarangAktif) ?>;
    const PPN_RATE = 0.10; 
    let rowIndex = 0; 
    
    function getBarangData(idbarang) {
        return LIST_BARANG.find(b => b.idbarang == idbarang);
    }
    
    function hitungTotalBaris(index, idbarang) {
        const barang = getBarangData(idbarang);
        const jumlahEl = document.querySelector(`#jumlah-${index}`);
        
        const jumlah = parseInt(jumlahEl.value || 0);
        const stok = parseInt(barang.stok_saat_ini || 0); // Mengambil stok_saat_ini
        const harga = parseFloat(barang.harga_jual_dihitung || 0);

        // --- VALIDASI STOK (Frontend) ---
        if (jumlah > stok) {
            alert(`Jumlah jual (${jumlah}) tidak boleh melebihi stok yang tersedia (${stok}) untuk barang ${barang.nama_barang}.`);
            jumlahEl.value = stok; // Set kembali ke stok maksimal
            const finalJumlah = stok;
            const subtotal = harga * finalJumlah;
            document.querySelector(`#subtotal-baris-${index}`).textContent = 
                 "Rp " + subtotal.toLocaleString("id-ID", {minimumFractionDigits: 0, maximumFractionDigits: 0});
        } else {
            const subtotal = harga * jumlah;
            document.querySelector(`#subtotal-baris-${index}`).textContent = 
                 "Rp " + subtotal.toLocaleString("id-ID", {minimumFractionDigits: 0, maximumFractionDigits: 0});
        }
        
        hitungTotalTransaksi();
    }

    function hitungTotalTransaksi() {
        let subtotal = 0;

        document.querySelectorAll('#tabel-detail-penjualan tbody tr').forEach((row) => {
            const subtotalText = row.querySelector('.subtotal-baris').textContent;
            const val = parseInt(subtotalText.replace(/[^\d]/g, "")) || 0; 
            subtotal += val;
        });

        const ppn = Math.round(subtotal * PPN_RATE);
        const totalAkhir = subtotal + ppn;

        // Update di UI
        document.getElementById('subtotal-transaksi').textContent = 
            "Rp " + subtotal.toLocaleString("id-ID", {minimumFractionDigits: 0, maximumFractionDigits: 0});
        document.getElementById('ppn-nilai').textContent = 
            "Rp " + ppn.toLocaleString("id-ID", {minimumFractionDigits: 0, maximumFractionDigits: 0});
        document.getElementById('total-penjualan').textContent =
            "Rp " + totalAkhir.toLocaleString("id-ID", {minimumFractionDigits: 0, maximumFractionDigits: 0});

        // set hidden field untuk POST
        document.querySelector('input[name="total_nilai"]').value = totalAkhir;
    }

    function tambahBarisBarang() {
        const idbarang = document.getElementById('select-barang').value;
        const jumlahInput = document.getElementById('input-jumlah').value;
        
        if (!idbarang || parseInt(jumlahInput) <= 0 || isNaN(parseInt(jumlahInput))) {
              alert("Pilih barang dan masukkan jumlah > 0.");
              return;
        }
        
        // Cek apakah barang sudah ada di tabel
        if(document.getElementById(`row-barang-${idbarang}`)) {
            alert("Barang ini sudah ditambahkan. Silakan ubah jumlahnya di tabel.");
            return;
        }

        const barang = getBarangData(idbarang);
        const jumlah = parseInt(jumlahInput);
        const stok = parseInt(barang.stok_saat_ini || 0); // Mengambil stok_saat_ini

        // --- VALIDASI STOK KETIKA MENAMBAH BARU (Frontend) ---
        if (jumlah > stok) {
              alert(`Jumlah jual (${jumlah}) tidak boleh melebihi stok yang tersedia (${stok}) untuk barang ${barang.nama_barang}.`);
              return;
        }
        
        const tbody = document.querySelector('#tabel-detail-penjualan tbody');
        const hargaJual = parseFloat(barang.harga_jual_dihitung || barang.harga_pokok || 0);
        const subtotalAwal = hargaJual * jumlah;
        
        const newRow = document.createElement('tr');
        newRow.id = `row-barang-${idbarang}`;
        newRow.innerHTML = `
            <td>
                <input type="hidden" name="idbarang[]" value="${idbarang}">
                <input type="hidden" name="harga_satuan[]" value="${hargaJual}">
                
                ${barang.nama_barang} 
                <span style="font-size: 0.8em; color: gray;">(Stok: ${stok.toLocaleString()})</span>
            </td>
            <td>${barang.nama_satuan}</td>
            <td style="text-align: center;">
                <input type="number" 
                    id="jumlah-${rowIndex}"
                    name="jumlah[]"
                    min="1"
                    max="${stok}"
                    value="${jumlah}"
                    required
                    onchange="hitungTotalBaris(${rowIndex}, ${idbarang})"
                    onkeyup="hitungTotalBaris(${rowIndex}, ${idbarang})"
                    style="width: 80px; text-align: center;"
                >
            </td>
            <td style="text-align: right;">Rp ${hargaJual.toLocaleString("id-ID", {minimumFractionDigits: 0, maximumFractionDigits: 0})}</td>
            <td class="subtotal-baris" style="font-weight: bold; text-align: right;">Rp ${subtotalAwal.toLocaleString("id-ID", {minimumFractionDigits: 0, maximumFractionDigits: 0})}</td>
            <td style="text-align: center;">
                <button type="button" onclick="hapusBaris(this, '${idbarang}')" class="btn-delete" style="padding: 5px 10px;">Batal</button>
            </td>
        `;

        tbody.appendChild(newRow);
        
        hitungTotalTransaksi();
        
        rowIndex++;
        document.getElementById('select-barang').value = ""; // Reset dropdown barang
        document.getElementById('input-jumlah').value = "1"; // Reset jumlah
    }
    
    function hapusBaris(buttonEl, idbarang) {
        const row = document.getElementById(`row-barang-${idbarang}`);
        if (row) {
            row.remove();
            hitungTotalTransaksi();
        }
    }
    
    window.onload = function() {
        hitungTotalTransaksi(); 
    }

 </script>
 <style>
     /* ... (CSS yang sudah Anda berikan) ... */
    .container {
        max-width: 900px;
        margin-left: auto;
        margin-right: auto;
        margin-top: 20px;
        margin-bottom: 20px; 
    }
    #tabel-detail-penjualan {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    #tabel-detail-penjualan th, #tabel-detail-penjualan td {
        border: 1px solid #ddd;
        padding: 8px;
    }
    .add-item-box {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 20px;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background-color: #f8f8f8;
    }
    .add-item-box select, .add-item-box input[type="number"] {
        padding: 8px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }
    .add-item-box button {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 4px;
        cursor: pointer;
    }
    .add-item-box input[type="number"] { width: 80px; text-align: center; }
    .total-summary {
    text-align: right;
    margin-top: 15px;
    padding-top: 10px;
    border-top: 1px dashed #ccc;
    margin-right: 20px;
    }
    .total-summary p { margin: 5px 0; }
    .total-summary span { font-weight: 600; margin-left: 10px; display: inline-block; width: 120px;}
    .total-summary .grand-total { font-size: 1.2em; color: #dc3545; font-weight: bold; }
 </style>
</head>

<body>

<div class="container">

    <h2>Input Penjualan Baru</h2>

    <?php if (!$idmargin_penjualan): ?>
        <p style="color:red;font-weight:bold">❌ ERROR: Tidak ada Margin Penjualan Aktif. Transaksi tidak dapat diproses.</p>
    <?php endif; ?>

    <form method="post">

        <input type="hidden" name="idmargin_penjualan" value="<?= htmlspecialchars($idmargin_penjualan) ?>">
        <p>Margin Penjualan Aktif: <b><?= htmlspecialchars($persen_margin) ?>%</b> | PPN: <b>10%</b></p>

        <label for="iduser">User Penjual</label>
        <select name="iduser" id="iduser" required>
            <option value="">-- pilih user --</option>
            <?php foreach ($listUser as $u): ?>
                <option value="<?= $u['iduser']; ?>"><?= htmlspecialchars($u['username']); ?></option>
            <?php endforeach; ?>
        </select>

        <h3>Pilih Barang & Jumlah</h3>
        
        <div class="add-item-box">
            <label for="select-barang">Barang:</label>
            <select id="select-barang">
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($listBarangAktif as $b): ?>
                    <option 
                        value="<?= $b['idbarang']; ?>"
                        <?php 
                            // Tampilkan stok di dalam teks option
                            $stok_display = $b['stok_saat_ini'] ?? 0;
                            $harga_jual = number_format($b['harga_jual_dihitung'] ?? $b['harga_pokok'], 0, ',', '.');
                        ?>
                    >
                        <?= htmlspecialchars($b['nama_barang']); ?> (Stok: <?= $stok_display ?> | Harga Jual: Rp<?= $harga_jual ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            
            <label for="input-jumlah">Jumlah:</label>
            <input type="number" id="input-jumlah" min="1" value="1">
            
            <button type="button" onclick="tambahBarisBarang()">➕ Tambah ke Daftar</button>
        </div>
        
        <h3>Daftar Barang yang Akan Dijual</h3>
        <div class="table-container">
            <table id="tabel-detail-penjualan">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th style="width: 80px;">Satuan</th>
                        <th style="width: 100px;">Jumlah</th>
                        <th style="width: 150px;">Harga Satuan</th>
                        <th style="width: 150px;">Subtotal</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    </tbody>
            </table>
        </div>


        <div class="bottom-box">
            <a href="datapenjualan.php" class="back-btn">← Kembali</a>

            <div class="right-box">
                <div class="total-summary">
                    <p>Subtotal: <span id="subtotal-transaksi">Rp 0</span></p>
                    <p>PPN (10%): <span id="ppn-nilai">Rp 0</span></p>
                    <p class="grand-total">Total Penjualan: <span id="total-penjualan">Rp 0</span></p>
                </div>

                <input type="hidden" name="total_nilai" value="0">

                <button type="submit" class="submit-btn" <?= !$idmargin_penjualan ? 'disabled' : '' ?>>Proses Penjualan</button>
            </div>
        </div>

    </form>

</div>

</body>
</html>