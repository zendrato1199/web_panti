<?php
$conn = new mysqli("localhost", "root", "", "web_panti");

// filter
$where = "1=1";
if (!empty($_GET['tgl_awal']) && !empty($_GET['tgl_akhir'])) {
    $where .= " AND DATE(tanggal) BETWEEN '{$_GET['tgl_awal']}' AND '{$_GET['tgl_akhir']}'";
}
if (!empty($_GET['metode'])) {
    $where .= " AND metode = '{$_GET['metode']}'";
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=donasi.xls");

echo "Nama Donatur\tEmail\tJumlah\tMetode\tTanggal\n";

$sql = "SELECT * FROM donasi WHERE $where ORDER BY tanggal DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo $row['nama_donatur']."\t".$row['email']."\t".$row['jumlah']."\t".$row['metode']."\t".$row['tanggal']."\n";
}
?>
