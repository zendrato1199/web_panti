<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $jumlah = mysqli_real_escape_string($conn, $_POST['jumlah']);

    $sql = "INSERT INTO donasi (nama, email, jumlah) VALUES ('$nama', '$email', '$jumlah')";
    if (mysqli_query($conn, $sql)) {
        header("Location: donasi.php?success=1");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
