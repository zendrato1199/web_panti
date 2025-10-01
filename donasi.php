<?php
// donasi.php
include "koneksi.php";

$pesan = "";

// cek submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama   = $_POST['nama'] ?? '';
    $email  = $_POST['email'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';
    $metode = $_POST['metode'] ?? '';
    $bank   = $_POST['bank'] ?? '';

    // jika pilih transfer bank, gabungkan dengan nama bank
    if ($metode === "Transfer Bank" && $bank !== "") {
        $metode = $metode . " - " . $bank;
    }

    $sql = "INSERT INTO donasi (nama, email, jumlah, metode, tanggal) 
            VALUES ('$nama', '$email', '$jumlah', '$metode', NOW())";
    if (mysqli_query($conn, $sql)) {
        $pesan = "Terima kasih, donasi Anda berhasil dikirim 🙏";
    } else {
        $pesan = "Terjadi kesalahan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Donasi - Panti Asuhan BETESDA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Styling navbar link */
.navbar .nav-link {
  color: #f8f9fa !important;     /* warna default putih */
  font-weight: 500;
  transition: color 0.3s ease, background 0.3s ease, transform 0.2s ease;
  border-radius: 8px;
  padding: 8px 15px;
}

/* Efek hover & active sama */
.navbar .nav-link:hover,
.navbar .nav-link.active {
  color: #ffd700 !important;     /* kuning keemasan */
  background: rgba(255, 255, 255, 0.2);
  transform: translateY(-2px);
  font-weight: 600;
}
    .qris-img {
      max-width: 200px;
      margin-top: 15px;
      display: none;
    }
    .bank-select {
      margin-top: 10px;
      display: none;
    }
    .bank-info {
      margin-top: 15px;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      background: #f8f9fa;
      display: none;
    }
    .bank-info img {
      max-height: 40px;
      margin-right: 10px;
    }
  </style>
</head>
<body>
<?php include "navbar.php"; ?>

<div class="container my-5">
  <h2 class="mb-4 text-center">Form Donasi</h2>

  <?php if ($pesan): ?>
    <div class="alert alert-success text-center">
      <?= htmlspecialchars($pesan) ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="donasi.php" class="p-4 border rounded shadow bg-light">
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Jumlah Donasi (Rp)</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Metode Donasi</label>
      <select name="metode" class="form-select" id="metodeDonasi" required>
        <option value="">-- Pilih Metode --</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="QRIS">QRIS</option>
        <option value="Tunai">Tunai</option>
      </select>

      <!-- pilihan bank -->
      <select name="bank" class="form-select bank-select" id="bankSelect">
        <option value="">-- Pilih Bank --</option>
        <option value="BCA">BCA</option>
        <option value="BNI">BNI</option>
        <option value="BRI">BRI</option>
        <option value="Mandiri">Mandiri</option>
      </select>

      <!-- Info rekening -->
      <div class="bank-info" id="bankInfo">
        <div id="bankDetails"></div>
      </div>

      <!-- gambar QRIS -->
      <img src="assets/images/qris.png" alt="QRIS" class="qris-img" id="qrisImage">
    </div>

    <button type="submit" class="btn btn-primary">Kirim Donasi</button>
    <a href="home.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<?php include "footer.php"; ?>

<script>
  const metode = document.getElementById("metodeDonasi");
  const qrisImg = document.getElementById("qrisImage");
  const bankSelect = document.getElementById("bankSelect");
  const bankInfo = document.getElementById("bankInfo");
  const bankDetails = document.getElementById("bankDetails");

  metode.addEventListener("change", function() {
    if (this.value === "QRIS") {
      qrisImg.style.display = "block";
      bankSelect.style.display = "none";
      bankInfo.style.display = "none";
    } else if (this.value === "Transfer Bank") {
      qrisImg.style.display = "none";
      bankSelect.style.display = "block";
    } else {
      qrisImg.style.display = "none";
      bankSelect.style.display = "none";
      bankInfo.style.display = "none";
    }
  });

  bankSelect.addEventListener("change", function() {
    let bank = this.value;
    let info = "";

    if (bank === "BCA") {
      info = `<img src="assets/images/bca.png" alt="BCA"> 
              <strong>Bank BCA</strong><br>
              No Rekening: 1234567890<br>
              a.n. Panti Asuhan BETESDA`;
    } else if (bank === "BNI") {
      info = `<img src="assets/images/bni.png" alt="BNI"> 
              <strong>Bank BNI</strong><br>
              No Rekening: 9876543210<br>
              a.n. Panti Asuhan BETESDA`;
    } else if (bank === "BRI") {
      info = `<img src="assets/images/bri.png" alt="BRI"> 
              <strong>Bank BRI</strong><br>
              No Rekening: 1122334455<br>
              a.n. Panti Asuhan BETESDA`;
    } else if (bank === "Mandiri") {
      info = `<img src="assets/images/mandiri.png" alt="Mandiri"> 
              <strong>Bank Mandiri</strong><br>
              No Rekening: 5566778899<br>
              a.n. Panti Asuhan BETESDA`;
    }

    if (info) {
      bankDetails.innerHTML = info;
      bankInfo.style.display = "block";
    } else {
      bankInfo.style.display = "none";
    }
  });
</script>
</body>
</html>
