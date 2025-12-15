<?php
session_start();
require_once '../databarang/barang.php';
require_once 'pengadaan.php';

$pengadaan = new Pengadaan();
$barang = new Barang();

// ambil ID pengadaan
$idpengadaan = $_GET['id'] ?? null;
if (!$idpengadaan) die("ID tidak ditemukan!");

// jika tombol submit ditekan → update detail saja
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $iddetailArr = $_POST['iddetail'];
    $barangArr   = $_POST['barang'];
    $jumlahArr   = $_POST['jumlah'];

    for ($i = 0; $i < count($iddetailArr); $i++) {
        $pengadaan->updatePengadaan(
            $iddetailArr[$i],
            $barangArr[$i],
            $jumlahArr[$i]
        );
    }

    echo "<script>alert('Detail pengadaan berhasil diperbarui!');
          window.location='datapengadaan.php';
          </script>";
    exit;
}

// ambil header pengadaan
$dataHeader = $pengadaan->getById($idpengadaan);
if (!$dataHeader) die("Pengadaan tidak ditemukan!");

// ambil detail barang lama
$dataDetail = $pengadaan->getDetailByPengadaan($idpengadaan);

$listBarang = $barang->getAktif();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Pengadaan</title>
  <link rel="stylesheet" href="../../css/inputdetail.css">

  <script>
    const barangData = <?= json_encode($listBarang) ?>;

    function updateBarang(index) {
      const select = document.querySelector(`#barang-${index}`);
      const harga = document.querySelector(`#harga-${index}`);
      const satuan = document.querySelector(`#satuan-${index}`);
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
      const jumlah = parseInt(document.querySelector(`#jumlah-${index}`).value || 1);
      const subtotal = harga * jumlah;

      document.querySelector(`#subtotal-${index}`).textContent =
        "Rp " + subtotal.toLocaleString("id-ID");

      hitungTotal();
    }

    function hitungTotal() {
      let total = 0;
      document.querySelectorAll('.subtotal').forEach(item => {
        const val = parseInt(item.textContent.replace(/[^\d]/g, "")) || 0;
        total += val;
      });

      document.querySelector('#total-pengadaan').textContent =
        "Rp " + total.toLocaleString("id-ID");
    }
  </script>
</head>

<body>
  <div class="container">

    <h2>Edit Detail Pengadaan</h2>

    <form method="post">

      <input type="hidden" name="idpengadaan" value="<?= $idpengadaan ?>">

      <h3>Daftar Barang</h3>

      <div id="barang-container" class="detail-box">
        <?php foreach ($dataDetail as $i => $d): ?>
        <div class="barang-row">

          <!-- id detail wajib -->
          <input type="hidden" name="iddetail[]" value="<?= $d['iddetail_pengadaan'] ?>">

          <select name="barang[]" id="barang-<?= $i ?>" onchange="updateBarang(<?= $i ?>)" required>
            <?php foreach ($listBarang as $b): ?>
              <option value="<?= $b['idbarang']; ?>" <?= ($b['idbarang'] == $d['idbarang']) ? 'selected' : '' ?>>
                <?= $b['nama_barang']; ?>
              </option>
            <?php endforeach; ?>
          </select>

          <input type="text" id="satuan-<?= $i ?>" name="satuan[]" 
                 value="<?= $d['nama_satuan'] ?>" readonly>

          <input type="number" id="jumlah-<?= $i ?>" name="jumlah[]"
                 value="<?= $d['jumlah'] ?>" min="1"
                 onchange="hitungSubtotal(<?= $i ?>)" required>

          <input type="number" id="harga-<?= $i ?>" name="harga[]"
                 value="<?= $d['harga_satuan'] ?>" readonly>

          <span class="subtotal" id="subtotal-<?= $i ?>">
            Rp <?= number_format($d['sub_total'], 0, ',', '.') ?>
          </span>

        </div>
        <?php endforeach; ?>
      </div>

      <div class="bottom-box">
        <a href="datapengadaan.php" class="back-btn">← Kembali</a>

        <div class="right-box">
          <div class="total">
            Total Pengadaan:
            <span id="total-pengadaan">
              Rp <?= number_format($dataHeader['total_nilai'], 0, ',', '.') ?>
            </span>
          </div>

          <button type="submit" class="submit-btn">Update Detail</button>
        </div>
      </div>

    </form>
  </div>

  <script>
    <?php foreach ($dataDetail as $i => $d): ?>
      hitungSubtotal(<?= $i ?>);
    <?php endforeach; ?>
  </script>

</body>
</html>
