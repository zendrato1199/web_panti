<?php
include "qrlib.php"; // library QR code

// Gunakan IP laptop sesuai hasil ipconfig
$ip = "192.168.1.14"; 
$link = "http://$ip/web_panti_betesda/";

// Buat QR Code dengan ukuran sedang
header('Content-Type: image/png');
QRcode::png($link, false, QR_ECLEVEL_L, 6);
?>
