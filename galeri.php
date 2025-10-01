<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Galeri - Panti Asuhan Kasih Sejahtera</title>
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

    .gallery-img {
      width: 100%;
      height: 250px; /* semua gambar sama tinggi */
      object-fit: cover; /* biar rapi tanpa distorsi */
      border-radius: 12px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .gallery-img:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    .gallery-container {
      background: #f9f9f9;
      padding: 40px;
      border-radius: 15px;
    }
    .gallery-title {
      font-weight: bold;
      color: #2c3e50;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
<?php include "navbar.php"; ?>

<div class="container my-5 gallery-container">
  <h2 class="text-center gallery-title">Galeri Panti</h2>
  <p class="text-center mb-4">Foto-foto kegiatan anak-anak panti yang penuh semangat dan kebersamaan.</p>

  <div class="row g-4">
    <div class="col-md-4 col-sm-6">
      <img src="OIP 3.jpeg" class="gallery-img" alt="Kegiatan 1">
    </div>
    <div class="col-md-4 col-sm-6">
      <img src="OIP 4.jpeg" class="gallery-img" alt="Kegiatan 2">
    </div>
    <div class="col-md-4 col-sm-6">
      <img src="OIP 5.jpeg" class="gallery-img" alt="Kegiatan 3">
    </div>
    <div class="col-md-4 col-sm-6">
      <img src="OIP 6.jpeg" class="gallery-img" alt="Kegiatan 4">
    </div>
    <div class="col-md-4 col-sm-6">
      <img src="OIP 7.jpeg" class="gallery-img" alt="Kegiatan 5">
    </div>
    <div class="col-md-4 col-sm-6">
      <img src="OIP 8.jpeg" class="gallery-img" alt="Kegiatan 6">
    </div>
    <div class="col-md-4 col-sm-6">
      <img src="OIP 9.jpeg" class="gallery-img" alt="Kegiatan 6">
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
</body>
</html>
