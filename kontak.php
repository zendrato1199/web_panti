<!DOCTYPE html>
<html lang="id">
<head>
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
  /* Style khusus halaman kontak */
  .container.my-5 {
    background: #f9fbff; /* warna lembut */
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    max-width: 700px;
  }

  .container.my-5 h2 {
    text-align: center;
    color: #0d6efd;  /* biru bootstrap */
    margin-bottom: 25px;
    font-weight: 700;
  }

  .container.my-5 p {
    font-size: 18px;
    padding: 12px 15px;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    background: #fff;
    margin-bottom: 15px;
    transition: all 0.3s ease;
  }

  /* efek hover pada tiap kontak */
  .container.my-5 p:hover {
    background: #0d6efd;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  }
</style>

  <style>
  footer {
    width: 100%;              /* selalu full lebar layar */
    padding: 20px 0;          /* tinggi sama rata */
    font-size: 16px;          /* ukuran teks konsisten */
  }
</style>

  <meta charset="UTF-8">
  <title>Kontak - Panti Asuhan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>

<div class="container my-5">
  <h2 class="mb-4 text-center">
    <i class="bi bi-person-hearts text-danger"></i> Kontak Kami
  </h2>

  <div class="card shadow-lg border-0 p-4">
    <p>
      <i class="bi bi-envelope-heart text-primary"></i> 
      <strong>Email:</strong> betesdahome2005@gmail.com
    </p>
    <p>
      <i class="bi bi-telephone-inbound-fill text-success"></i> 
      <strong>Telepon:</strong> 0812-7045-817 & 0852-0674-1526
    </p>
    <p>
      <i class="bi bi-house-heart-fill text-warning"></i> 
      <strong>Alamat:</strong> Perumahan Alam Raya 1 Blok D No 9-11, Belian, Batam Kota
    </p>
  </div>
</div>

<!-- Tambahkan ini di <head> jika belum ada -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Map Section dengan Icon Lucu -->
<div class="container my-5 text-center">
  <h3 class="mb-4">
    <i class="bi bi-geo-alt-fill text-danger"></i> 
    Lokasi Kami 
    <i class="bi bi-emoji-smile-upside-down text-warning"></i>
  </h3>
  
  <div class="ratio ratio-16x9 shadow rounded">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.058123456789!2d104.030000!3d1.130000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d989123456789%3A0xabcdef123456789!2sPanti%20Asuhan%20Betesda%20Batam!5e0!3m2!1sid!2sid!4v1694000000000!5m2!1sid!2sid" 
      width="600" 
      height="450" 
      style="border:0;" 
      allowfullscreen="" 
      loading="lazy" 
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
</div>

<!-- Tambahkan link Bootstrap Icons di <head> -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<?php include "footer.php"; ?>
</body>
</html>
