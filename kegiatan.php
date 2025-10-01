<?php
// kegiatan.php
// --- include koneksi database (cari file koneksi yang ada) ---
if (file_exists(__DIR__ . '/koneksi.php')) {
    include __DIR__ . '/koneksi.php';
} elseif (file_exists(__DIR__ . '/connection.php')) {
    include __DIR__ . '/connection.php';
} elseif (file_exists(__DIR__ . '/db.php')) {
    include __DIR__ . '/db.php';
} else {
    die('<p style="color:red">File koneksi database tidak ditemukan. Pastikan ada koneksi di koneksi.php / connection.php / db.php</p>');
}

// pastikan $conn tersedia
if (!isset($conn) || !$conn) {
    die('<p style="color:red">Koneksi database tidak berhasil. Periksa file koneksi.</p>');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kegiatan - Panti Asuhan Betesda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php if (file_exists(__DIR__ . '/navbar.php')) include __DIR__ . '/navbar.php'; ?>

<div class="container my-5">
  <h2>Kegiatan</h2>
  <!-- Animasi & Gambar Kegiatan -->
<div class="row row-cols-1 row-cols-md-3 g-4 mt-4">
  <!-- Kegiatan 1 -->
  <div class="col">
    <div class="card h-100 shadow kegiatan-card">
      <img src="OIP 6.jpeg" class="card-img-top" alt="Kegiatan Ibadah">
      <div class="card-body text-center">
        <h5 class="card-title">Ibadah Pagi</h5>
        <p class="card-text">Setiap pukul 05.00 pagi anak-anak bersama-sama berdoa dan beribadah.</p>
      </div>
    </div>
  </div>

  <!-- Kegiatan 2 -->
  <div class="col">
    <div class="card h-100 shadow kegiatan-card">
      <img src="OIP 15.jpeg" class="card-img-top" alt="Belajar Bersama">
      <div class="card-body text-center">
        <h5 class="card-title">Belajar Bersama</h5>
        <p class="card-text">Kegiatan belajar bersama dilaksanakan pukul 08.00 pagi, untuk meningkatkan prestasi anak.</p>
      </div>
    </div>
  </div>

  <!-- Kegiatan 3 -->
  <div class="col">
    <div class="card h-100 shadow kegiatan-card">
      <img src="OIP 12.jpeg" class="card-img-top" alt="Bermain Sore">
      <div class="card-body text-center">
        <h5 class="card-title">Kunjungan Polda Kepri</h5>
        <p class="card-text">Dalam Rangka Ulang Tahun Bhanyangkara.</p>
      </div>
    </div>
  </div>
</div>

<style>
/* Efek animasi kartu */
.kegiatan-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.kegiatan-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
</style>
</div>

<!-- tampilkan hanya daftar donasi (tanpa form) -->
<div class="container my-5">
  <h2 class="text-center mb-4">Daftar Donasi Terbaru</h2>

  <?php
  // query aman untuk ambil donasi terbaru
  $sql = "SELECT * FROM donasi ORDER BY tanggal DESC LIMIT 10";
  $result = mysqli_query($conn, $sql);

  if ($result === false) {
      echo '<div class="alert alert-danger">Query error: ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
  } else if (mysqli_num_rows($result) > 0) {
      echo '<div class="table-responsive">';
      echo '<table class="table table-bordered table-striped text-center">';
      echo '<thead class="table-primary"><tr><th>Nama</th><th>Email</th><th>Jumlah</th><th>Tanggal</th></tr></thead><tbody>';

      while ($row = mysqli_fetch_assoc($result)) {
          // gunakan fallback untuk nama (banyak orang pakai kolom nama_donatur atau nama)
          $name = $row['nama'] ?? $row['nama_donatur'] ?? $row['donatur'] ?? '-';
          $email = $row['email'] ?? '-';
          $jumlah = isset($row['jumlah']) ? 'Rp ' . number_format($row['jumlah'], 0, ',', '.') : '-';
          $tanggal = isset($row['tanggal']) && strtotime($row['tanggal']) ? date("d-m-Y H:i", strtotime($row['tanggal'])) : '-';

          echo '<tr>';
          echo '<td>' . htmlspecialchars($name) . '</td>';
          echo '<td>' . htmlspecialchars($email) . '</td>';
          echo '<td>' . $jumlah . '</td>';
          echo '<td>' . $tanggal . '</td>';
          echo '</tr>';
      }

      echo '</tbody></table></div>';
  } else {
      echo '<p class="text-center">Belum ada donasi tercatat.</p>';
  }

  // bersihkan result
  if ($result) mysqli_free_result($result);
  ?>
</div>

<?php if (file_exists(__DIR__ . '/footer.php')) include __DIR__ . '/footer.php'; ?>

</body>
</html>
