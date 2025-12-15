<?php
session_start();
require_once '../datavendor/vendor.php';
require_once '../databarang/barang.php';
require_once '../datauser/user.php';
require_once 'pengadaan.php';

$vendor = new Vendor();
$barang = new Barang();
$user = new User();
$pengadaan = new Pengadaan();

// Jika tombol submit ditekan → jalankan proses tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // TIDAK PERLU lagi mendeklarasikan $pengadaan = new Pengadaan(); di sini

    // pastikan semua key POST ada
    $iduser   = $_POST['iduser'] ?? null;
    $idvendor = $_POST['idvendor'] ?? null;
    $barang   = $_POST['barang'] ?? [];
    $jumlah   = $_POST['jumlah'] ?? [];

    // --- Filter nilai barang yang kosong (OPSI 1) ---
    $filtered_barang = [];
    $filtered_jumlah = [];

    foreach ($barang as $i => $idbarang) {
        // Hanya masukkan data jika ID barang tidak kosong DAN jumlah > 0
        if ($idbarang !== "" && ($jumlah[$i] ?? 0) > 0) {
            $filtered_barang[] = $idbarang;
            $filtered_jumlah[] = $jumlah[$i];
        }
    }
    
    // Ganti array barang/jumlah asli dengan yang sudah di-filter
    $barang = $filtered_barang;
    $jumlah = $filtered_jumlah;
    // ---------------------------------------------------

    if (!$iduser || !$idvendor || empty($barang)) { 
        die("Data tidak lengkap atau tidak ada barang yang dipilih!");
    }

    // insert pengadaan (Header)
    // Baris ini (sebelumnya baris 40) sekarang akan berhasil karena $pengadaan sudah diinisialisasi di atas.
    $idpengadaan = $pengadaan->insertPengadaan($iduser, $idvendor); 

    if (!$idpengadaan) {
        die("Gagal membuat pengadaan");
    }

    $error_messages = [];
    $success_count = 0;
    
    // insert detail
    foreach ($barang as $i => $idbarang) {
        // Panggil addDetail yang baru dimodifikasi untuk mengembalikan status
        $result = $pengadaan->addDetail($idpengadaan, $idbarang, $jumlah[$i]);
        
        if (!$result['status']) {
            $error_messages[] = "Barang ID {$idbarang} (Jumlah {$jumlah[$i]}) Gagal Disimpan: " . $result['message'];
        } else {
            $success_count++;
        }
    }

    if (!empty($error_messages)) {
        // Tampilkan semua error yang terjadi di detail
        echo "<h2>Input Pengadaan Gagal Total/Sebagian!</h2>";
        echo "Pengadaan Header berhasil dibuat (ID: {$idpengadaan}), namun detail gagal:<br>";
        echo "<ul>";
        foreach ($error_messages as $err) {
            echo "<li>{$err}</li>";
        }
        echo "</ul>";
        die("Proses terhenti. Periksa log error di atas.");
        
    } else {
        // Jika tidak ada error
        header("Location: datapengadaan.php?msg=success");
        exit;
    }
}

$listVendor = $vendor->getAktif();
$listBarang = $barang->getAktif(); // ambil barang aktif saja
$listUser   = $user->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Pengadaan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../css/inputdetail.css">

  <script>
    const barangData = <?= json_encode($listBarang) ?>;

    function updateBarang(index) {
      const select = document.querySelector(`#barang-${index}`);
      const harga = document.querySelector(`#harga-${index}`);
      const satuan = document.querySelector(`#satuan-${index}`);
      const jumlah = document.querySelector(`#jumlah-${index}`);
      const subtotal = document.querySelector(`#subtotal-${index}`);

      const pilih = barangData.find(b => b.idbarang == select.value);

      if (pilih) {
        harga.value = pilih.harga;
        satuan.value = pilih.nama_satuan;
        hitungSubtotal(index);
      } else {
        harga.value = "";
        satuan.value = "";
        subtotal.textContent = "Rp 0";
      }
    }

    function hitungSubtotal(index) {
      const harga = parseInt(document.querySelector(`#harga-${index}`).value || 0);
      // Gunakan '0' sebagai default untuk jumlah jika input kosong/invalid
      const jumlah = parseInt(document.querySelector(`#jumlah-${index}`).value || 0); 
      const subtotal = harga * jumlah;
      
      // Update hanya sekali
      document.querySelector(`#subtotal-${index}`).textContent = 
          "Rp " + subtotal.toLocaleString("id-ID");

      hitungTotal();
    }

    // Peningkatan hitungTotal()
    function hitungTotal() {
      let total = 0;
      
      // Iterasi melalui semua elemen dengan class 'subtotal'
      document.querySelectorAll('.subtotal').forEach(item => {
        // Mengekstrak angka dari teks "Rp 123.456"
        // Regex: /[^\d]/g akan menghapus semua karakter kecuali digit (0-9).
        const val = parseInt(item.textContent.replace(/[^\d]/g, "")) || 0;
        total += val;
      });

      // 1. Update tampilan Total
      document.querySelector('#total-pengadaan').textContent = "Rp " + total.toLocaleString("id-ID");
      
      // 2. Update hidden input (PENTING untuk dikirim ke server)
      // Memastikan input name="total_nilai" ada, seperti yang Anda lakukan
      const totalNilaiInput = document.querySelector('input[name="total_nilai"]');
      if (totalNilaiInput) {
          totalNilaiInput.value = total; 
      }
    }

    function addRow() {
      const container = document.getElementById('barang-container');
      const index = container.children.length;

      const row = document.createElement("div");
      row.classList.add("barang-row");
      row.innerHTML = `
        <select name="barang[]" id="barang-${index}" onchange="updateBarang(${index})" required>
          <option value="">-- pilih barang --</option>
          ${barangData.map(b => `<option value="${b.idbarang}">${b.nama_barang}</option>`).join("")}
        </select>

        <input type="text" id="satuan-${index}" name="satuan[]" readonly>

        <input type="number" id="jumlah-${index}" name="jumlah[]" min="1" value="1"
               onchange="hitungSubtotal(${index})" required>

        <input type="number" id="harga-${index}" name="harga[]" readonly>

        <span class="subtotal" id="subtotal-${index}">Rp 0</span>

        <button type="button" class="btn-danger" onclick="hapusRow(this)">Hapus</button>
      `;

      container.appendChild(row);
    }

    function hapusRow(btn) {
      btn.parentElement.remove();
      hitungTotal();
    }
    function initialize() {
        // Panggil hitungSubtotal(0) jika baris pertama sudah memiliki nilai default, 
        // atau jika Anda ingin memastikan subtotal baris pertama dihitung.
        // Jika tidak ada barang yang dipilih secara default, ini hanya akan memanggil hitungTotal().
        hitungSubtotal(0); 
        
        // Panggil hitungTotal() untuk memastikan Total Pengadaan ditampilkan
        // jika misalnya baris default tidak ada (kontainer kosong).
        hitungTotal(); 
    }

    // Panggil fungsi inisialisasi setelah DOM dimuat sepenuhnya
    window.addEventListener('load', initialize);
  </script>
</head>

<body>
  <div class="container">

    <h2>Input Pengadaan</h2>

    <form method="post">

      <label>User Penginput</label>
      <select name="iduser" required>
          <option value="">-- pilih user --</option>
          <?php foreach ($listUser as $u): ?>
              <option value="<?= $u['iduser']; ?>"><?= $u['username']; ?></option>
          <?php endforeach; ?>
      </select>

      <label>Vendor</label>
      <select name="idvendor" required>
        <option value="">-- pilih vendor --</option>
        <?php foreach ($listVendor as $v): ?>
          <option value="<?= $v['idvendor']; ?>"><?= $v['nama_vendor']; ?></option>
        <?php endforeach; ?>
      </select>

      <h3>Daftar Barang</h3>

      <div id="barang-container" class="detail-box">
        <div class="barang-row">
          <select name="barang[]" id="barang-0" onchange="updateBarang(0)" required>
            <option value="">-- pilih barang --</option>
            <?php foreach ($listBarang as $b): ?>
              <option value="<?= $b['idbarang']; ?>"><?= $b['nama_barang']; ?></option>
            <?php endforeach; ?>
          </select>

          <input type="text" id="satuan-0" name="satuan[]" readonly>

          <input type="number" id="jumlah-0" name="jumlah[]" min="1" value="1"
                 onchange="hitungSubtotal(0)" required>

          <input type="number" id="harga-0" name="harga[]" readonly>

          <span class="subtotal" id="subtotal-0">Rp 0</span>
        </div>
      </div>

      <button type="button" class="btn-secondary" onclick="addRow()">+ Tambah Barang</button>

      <div class="bottom-box">
        <a href="datapengadaan.php" class="back-btn">← Kembali</a>

        <div class="right-box">
          <div class="total">
            Total Pengadaan: <span id="total-pengadaan">Rp 0</span>
          </div>

          <input type="hidden" name="total_nilai" value="0">
          
          <button type="submit" class="submit-btn">Input Pengadaan</button>
        </div>
      </div>

    </form>
  </div>
</body>
</html>
