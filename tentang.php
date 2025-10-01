<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tentang Kami - Panti Asuhan Betesda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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

    .paragraf-kami {
  text-align: justify;       /* teks rata kiri-kanan */
  line-height: 1.8;          /* spasi antar baris biar enak dibaca */
  font-size: 1.05rem;        /* ukuran sedikit lebih besar */
  color: #333;               /* warna teks nyaman */
  text-indent: 40px;         /* baris pertama masuk ke dalam */
}

  /* Background Gradient + Wave seperti gambar */
body {
  background: linear-gradient(135deg, #00c6ff, #7d2ae8);
  min-height: 100vh;
}

/* Hero Section */
.hero-section {
  position: relative;
  padding: 100px 20px;
  color: #fff;
  text-align: left;
  overflow: hidden;
  border-radius: 0 0 50px 50px;
  background: linear-gradient(135deg, #00c6ff, #7d2ae8);
}

/* Wave Layer */
.hero-section::before,
.hero-section::after {
  content: "";
  position: absolute;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 0;
}

.hero-section::before {
  top: 0;
  background: rgba(255,255,255,0.1);
  clip-path: polygon(0 0, 100% 15%, 100% 45%, 0 65%);
}

.hero-section::after {
  bottom: 0;
  background: rgba(255, 251, 251, 0.15);
  clip-path: polygon(0 40%, 100% 20%, 100% 100%, 0% 100%);
}

.hero-section h2,
.hero-section p {
  position: relative;
  z-index: 1;
}

.hero-section h2 {
  font-size: 2.5rem;
  font-weight: bold;
}

.hero-section p {
  font-size: 1.2rem;
  margin-top: 15px;
  max-width: 700px;
}

    <style>
/* Animasi masuk untuk hero section */
.hero-section {
  animation: fadeInDown 1.5s ease-in-out;
}

@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-50px); }
  to { opacity: 1; transform: translateY(0); }
}
    .visi-misi-section {
      background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
      border-radius: 12px;
      padding: 40px;
      margin-top: 40px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .visi-misi-section h3 {
      color: #2c3e50;
      font-weight: bold;
    }
    .visi-misi-section p, .visi-misi-section li {
      color: #555;
      font-size: 1.05rem;
    }
    .visi-misi-section ul {
      list-style: none;
      padding-left: 0;
    }
    .visi-misi-section ul li::before {
      content: "✔ ";
      color: #27ae60;
      font-weight: bold;
    }
    /* Styling sosial media */
    .social-icon {
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      font-size: 1.4rem;
      color: white;
      transition: 0.3s;
      text-decoration: none;
    }
    .social-icon.instagram { background: #E1306C; }
    .social-icon.facebook { background: #1877F2; }
    .social-icon.twitter { background: #1DA1F2; }
    .social-icon.youtube { background: #FF0000; }
    .social-icon:hover {
      transform: scale(1.15);
      opacity: 0.85;
    }
    .map-container {
      border-radius: 12px;
      overflow: hidden;
    }
  </style>
</head>
<body>
<?php include "navbar.php"; ?>

<div class="hero-section py-5">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Kolom Teks -->
      <div class="col-md-7">
        <h2 class="mb-4">Tentang Kami</h2>
        <p style="text-align: justify; line-height: 1.8; font-size: 1.05rem; color: #333; text-indent: 40px;">
          Panti Asuhan Betesda berdiri pada tahun 2005, hingga saat ini sudah 20 tahun lamanya, berawal dari kepedulian terhadap korban gempa bumi yang melanda Pulau Nias. Saat itu, para staf yayasan tergerak hati untuk mengunjungi, menolong, serta membawa anak-anak yang kehilangan keluarga maupun tempat tinggal. Dari sanalah lahir tekad untuk mendirikan panti asuhan yang tidak hanya menampung anak-anak korban bencana, tetapi juga menjadi rumah bagi anak-anak yatim, piatu, dan keluarga yang kurang mampu.
          <br><br>
          Seiring berjalannya waktu, Panti Asuhan Betesda menjadi tempat yang tidak sekadar memberikan tempat tinggal, tetapi juga kasih sayang, pendidikan, dan bimbingan. Anak-anak dididik sejak usia dini hingga menempuh pendidikan tinggi, dengan harapan kelak mereka mampu hidup lebih baik, mandiri, dan menjadi berkat bagi banyak orang.
          <br><br>
          Panti ini bukan hanya sekadar bangunan, melainkan keluarga yang menumbuhkan kasih, harapan, dan masa depan.
        </p>
      </div>
      
      <!-- Kolom Gambar -->
      <div class="col-md-5 text-center">
        <img src="OIP 3.jpeg" alt="Panti Asuhan Betesda" 
             class="img-fluid rounded-4 shadow-lg">
      </div>

    </div>
  </div>
</div>

<!-- Visi & Misi Section -->
<div class="container visi-misi-section">
  <div class="row">
    <div class="col-md-6">
      <h3>Visi</h3>
      <p>Kami ada supaya kehidupan mereka lebih baik dari sekarang</p>
    </div>
    <div class="col-md-6">
      <h3>Misi</h3>
      <ul>
        <li>Menyediakan tempat tinggal kebutuhan jasmani dan rohani.</li>
        <li>Menyediakan pendidikan formal maupun non-formal yang berkualitas.</li>
        <li>Meningkatkan kualitas hidup melalui pembentukan karakter, pendidikan.</li>
      </ul>
    </div>
  </div>
</div>

<!-- Bagian Footer -->
<div class="container-fluid bg-light text-dark mt-5 pt-5 pb-0">
  <div class="container">
    <div class="row justify-content-center text-center">
      <!-- Email -->
      <div class="col-md-4 mb-3">
        <div class="card shadow-lg border-0 h-100 rounded-4">
          <div class="card-body">
            <i class="bi bi-envelope-fill text-warning fs-1"></i>
            <h5 class="mt-3 fw-bold">Email</h5>
            <p class="mb-0">betesdahome2005@gmail.com</p>
          </div>
        </div>
      </div>

      <!-- Telepon -->
      <div class="col-md-4 mb-3">
        <div class="card shadow-lg border-0 h-100 rounded-4">
          <div class="card-body">
            <i class="bi bi-telephone-fill text-success fs-1"></i>
            <h5 class="mt-3 fw-bold">Telepon</h5>
            <p class="mb-0">0812-7045-817 <br> 0852-0674-1526</p>
          </div>
        </div>
      </div>

      <!-- Alamat -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-lg border-0 h-100 rounded-4">
          <div class="card-body">
            <i class="bi bi-geo-alt-fill text-danger fs-1"></i>
            <h5 class="mt-3 fw-bold">Alamat</h5>
            <p class="mb-0">Perumahan Alam Raya 1 <br> Blok D No 9-11, Belian, Batam Kota</p>
          </div>
        </div>
      </div>
    </div>

 <!-- Map + Sosial Media Section -->
<div class="row mt-4">
  <!-- Kolom Maps -->
  <div class="col-md-6 mb-3">
    <div class="map-container rounded-4 shadow-lg" style="overflow:hidden;">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.707070707!2d104.030453!3d1.130123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d9897d8e9b7c9f%3A0x123456789abcdef!2sPanti%20Asuhan%20Betesda!5e0!3m2!1sid!2sid!4v1695800000000!5m2!1sid!2sid"
        width="100%" 
        height="300" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>

  <!-- Kolom Sosial Media -->
  <div class="col-md-5 d-flex flex-column justify-content-center align-items-center">
    <h5 class="fw-bold mb-3">Ikuti Kami</h5>
  <div class="d-flex gap-3">
  <a href="https://instagram.com/" target="_blank" class="social-icon instagram">
    <i class="bi bi-instagram"></i>
  </a>
  <a href="https://facebook.com/" target="_blank" class="social-icon facebook">
    <i class="bi bi-facebook"></i>
  </a>
  <a href="https://twitter.com/" target="_blank" class="social-icon twitter">
    <i class="bi bi-twitter"></i>
  </a>
  <a href="https://youtube.com/" target="_blank" class="social-icon youtube">
    <i class="bi bi-youtube"></i>
  </a>
</div>

<!-- Footer -->
<div class="text-center text-muted py-3 mt-4 border-top">
  <small>&copy; 2025 Panti Asuhan BETESDA. All Rights Reserved.</small>
</div>

</body>
</html>
