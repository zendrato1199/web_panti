<?php
require('fpdf/fpdf.php');
$conn = new mysqli("localhost", "root", "", "web_panti");

// filter
$where = "1=1";
if (!empty($_GET['tgl_awal']) && !empty($_GET['tgl_akhir'])) {
    $where .= " AND DATE(tanggal) BETWEEN '{$_GET['tgl_awal']}' AND '{$_GET['tgl_akhir']}'";
}
if (!empty($_GET['metode'])) {
    $where .= " AND metode = '{$_GET['metode']}'";
}

$sql = "SELECT * FROM donasi WHERE $where ORDER BY tanggal DESC";
$result = $conn->query($sql);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,10,'Laporan Donasi Panti Asuhan',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);
$pdf->Cell(10,10,'No',1);
$pdf->Cell(50,10,'Nama Donatur',1);
$pdf->Cell(40,10,'Email',1);
$pdf->Cell(30,10,'Jumlah',1);
$pdf->Cell(30,10,'Metode',1);
$pdf->Cell(30,10,'Tanggal',1);
$pdf->Ln();

$pdf->SetFont('Arial','',10);
$no = 1;
while($row = $result->fetch_assoc()){
    $pdf->Cell(10,10,$no++,1);
    $pdf->Cell(50,10,$row['nama_donatur'],1);
    $pdf->Cell(40,10,$row['email'],1);
    $pdf->Cell(30,10,"Rp ".number_format($row['jumlah'],0,',','.'),1);
    $pdf->Cell(30,10,$row['metode'],1);
    $pdf->Cell(30,10,substr($row['tanggal'],0,10),1);
    $pdf->Ln();
}

$pdf->Output();
?>
