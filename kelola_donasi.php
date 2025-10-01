<?php
// koneksi database
$conn = new mysqli("localhost", "root", "", "web_panti");

// handle filter
$where = "1=1";
if (!empty($_GET['tgl_awal']) && !empty($_GET['tgl_akhir'])) {
    $tgl_awal = $_GET['tgl_awal'];
    $tgl_akhir = $_GET['tgl_akhir'];
    $where .= " AND DATE(tanggal) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}
if (!empty($_GET['metode'])) {
    $metode = $_GET['metode'];
    $where .= " AND metode = '$metode'";
}

// query donasi
$sql = "SELECT * FROM donasi WHERE $where ORDER BY tanggal DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Donasi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">

  <h2 class="mb-4">Kelola Donasi</h2>

  <!-- Form Filter -->
  <form method="GET" class="mb-3">
    <div class="row">
      <div class="col-md-3">
        <label>Dari Tanggal</label>
        <input type="date" name="tgl_awal" class="form-control" value="<?= $_GET['tgl_awal'] ?? '' ?>">
      </div>
      <div class="col-md-3">
        <label>Sampai Tanggal</label>
        <input type="date" name="tgl_akhir" class="form-control" value="<?= $_GET['tgl_akhir'] ?? '' ?>">
      </div>
      <div class="col-md-3">
        <label>Metode Pembayaran</label>
        <select name="metode" class="form-control">
          <option value="">-- Semua --</option>
          <option value="Transfer" <?= (($_GET['metode'] ?? '')=='Transfer'?'selected':'') ?>>Transfer</option>
          <option value="Tunai" <?= (($_GET['metode'] ?? '')=='Tunai'?'selected':'') ?>>Tunai</option>
        </select>
      </div>
      <div class="col-md-3">
        <label>&nbsp;</label><br>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="kelola_donasi.php" class="btn btn-secondary">Reset</a>
      </div>
    </div>
  </form>

  <!-- Tombol Export -->
  <div class="mb-3">
    <a href="export_excel.php?<?= http_build_query($_GET) ?>" class="btn btn-success btn-sm">Export ke Excel</a>
    <a href="export_pdf.php?<?= http_build_query($_GET) ?>" class="btn btn-danger btn-sm">Export ke PDF</a>
  </div>

  <!-- Tabel Donasi -->
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Donatur</th>
        <th>Email</th>
        <th>Jumlah</th>
        <th>Metode</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): $no=1; ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_donatur'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>Rp <?= number_format($row['jumlah'],0,',','.') ?></td>
            <td><?= $row['metode'] ?></td>
            <td><?= $row['tanggal'] ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center">Tidak ada data donasi</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

</body>
</html>
