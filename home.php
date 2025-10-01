<?php
// home.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <style>

    /* Animasi teks bergoyang */
@keyframes goyang {
  0%   { transform: rotate(0deg); }
  25%  { transform: rotate(2deg); }
  50%  { transform: rotate(0deg); }
  75%  { transform: rotate(-2deg); }
  100% { transform: rotate(0deg); }
}

/* Terapkan animasi ke judul donasi */
.donasi-section h2 {
  animation: goyang 3s infinite ease-in-out;
  display: inline-block;
}

   
   /* Terapkan background transparan putih di section utama */
.tentang-section .text-box,
.container.my-7,
.container-fluid.bg-light {
  background: rgba(129, 127, 128, 0.8); /* putih transparan */
  border-radius: 15px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Untuk hero biar lebih nyatu */
.hero-section {
  background: linear-gradient(135deg, rgba(0,198,255,0.85), rgba(125,42,232,0.85));
  border-radius: 0 0 40px 40px;
}

/* Card di footer transparan */
.card {
  background: rgba(255, 255, 255, 0.85) !important;
  border-radius: 20px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.2);
}


  <style>
.social-icon {
  width: 55px;
  height: 55px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.6rem;
  color: white;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.social-icon:hover {
  transform: scale(1.2);
  box-shadow: 0 6px 15px rgba(0,0,0,0.3);
}

/* Warna brand */
.instagram { 
  background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%); 
}
.facebook  { background: #1877f2; }
.twitter   { background: #1da1f2; }
.youtube   { background: #ff0000; }

.social-icon {
  width: 55px;
  height: 55px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  color: white;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.social-icon:hover {
  transform: scale(1.15);
  box-shadow: 0 6px 15px rgba(0,0,0,0.3);
}

/* Warna brand */
.instagram { background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%); }
.facebook  { background: #1877f2; }
.twitter   { background: #1da1f2; }
.youtube   { background: #ff0000; }

/* Background untuk teks Tentang */
.tentang-section .text-box {
  background: rgba(255, 255, 255, 0.8); /* putih transparan */
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
}
.tentang-section h2 {
  color: #0d6efd;
  font-weight: bold;
}
.tentang-section p {
  color: #333;
  font-size: 1.05rem;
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

/* Efek khusus tombol Donasi */
.btn-donasi {
  background: linear-gradient(45deg, #28a745, #5be38d);
  color: white;
  font-weight: bold;
  box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.btn-donasi:hover {
  transform: scale(1.1);
  box-shadow: 0px 6px 18px rgba(0,0,0,0.3);
  color: #fff;
}

/* Slider Galeri */
.slider-container {
  position: relative;
  width: 100%;
  max-width: 900px;
  margin: auto;
  overflow: hidden;
  border-radius: 15px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}
.slider {
  display: flex;
  width: 300%;
  animation: slide 12s infinite;
}
.slider img {
  width: 100%;
  height: 400px;
  object-fit: cover;
}
@keyframes slide {
  0% { transform: translateX(0); }
  30% { transform: translateX(0); }
  33% { transform: translateX(-100%); }
  63% { transform: translateX(-100%); }
  66% { transform: translateX(-200%); }
  96% { transform: translateX(-200%); }
  100% { transform: translateX(0); }
}
    
  /* Styling untuk section Hubungi Kami */
  .container h3 {
    font-weight: bold;
    background: linear-gradient(90deg, #6a11cb, #2575fc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  /* Card warna-warni */
  .card {
    border-radius: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .card:hover {
    transform: translateY(-8px);
    box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
  }

  /* Warna berbeda tiap card */
  .col-md-4:nth-child(1) .card-body {
    background: linear-gradient(135deg, #ffecd2, #fcb69f);
    border-radius: 20px;
  }

  .col-md-4:nth-child(2) .card-body {
    background: linear-gradient(135deg, #a1ffce, #faffd1);
    border-radius: 20px;
  }

  .col-md-4:nth-child(3) .card-body {
    background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
    border-radius: 20px;
  }

  /* Ikon biar lebih besar dan ceria */
  .card-body i {
    font-size: 3rem;
    margin-bottom: 10px;
  }

  /* Teks */
  .card-body h5 {
    font-weight: bold;
    color: #333;
  }

  .card-body p {
    font-size: 0.95rem;
    color: #444;
  }
</style>
</style>

  <style>
/* pastikan navbar collapse bisa muncul penuh */
.navbar-collapse.collapse {
  display: none !important;
}
.navbar-collapse.collapse.show {
  display: block !important;
}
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
</style>

    <style>
  /* Samakan ukuran gambar galeri */
  .container .row img {
    width: 100%;
    height: 550px;       /* tinggi seragam */
    object-fit: cover;   /* potong gambar biar proporsional */
  }
</style>

    <style>
  /* Kotak untuk teks Info Singkat */
  .container .row.text-center p {
    color: #000 !important; /* tulisan hitam */
    background: rgba(29, 213, 238, 0.8); /* latar putih transparan */
    border: 2px solid #0d6efd; /* garis biru */
    border-radius: 10px;       /* sudut melengkung */
    padding: 8px 12px;         /* jarak dalam kotak */
    display: inline-block;     /* biar kotaknya pas dengan teks */
    font-weight: 500;
  }
</style>

    <style>
  /* Hero Section dengan gradient + wave */
.hero-section {
  position: relative;
  height: 70vh;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  text-align: center;
  padding: 60px 20px;
  background: linear-gradient(135deg, #0c916bff, #0b7be4ff);
  color: white;
  overflow: hidden;
}
/* Tambahan animasi background hero */
.hero-section {
  position: relative;
  height: 70vh;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  text-align: center;
  padding: 60px 20px;
  background: linear-gradient(135deg, #0c916b, #0b7be4);
  color: white;
  overflow: hidden;
}

/* Layer animasi gelembung */
.hero-section .bubble {
  position: absolute;
  bottom: -100px;
  background: rgba(255, 255, 255, 0.25);
  border-radius: 50%;
  animation: rise 20s infinite ease-in;
  z-index: 0;
}

@keyframes rise {
  0%   { transform: translateY(0) scale(1); opacity: 0.6; }
  50%  { opacity: 1; }
  100% { transform: translateY(-120vh) scale(1.3); opacity: 0; }
}

/* Variasi ukuran & posisi bubble */
.hero-section .bubble:nth-child(1) { left: 10%; width: 40px; height: 40px; animation-duration: 18s; }
.hero-section .bubble:nth-child(2) { left: 25%; width: 25px; height: 25px; animation-duration: 12s; }
.hero-section .bubble:nth-child(3) { left: 40%; width: 60px; height: 60px; animation-duration: 22s; }
.hero-section .bubble:nth-child(4) { left: 60%; width: 20px; height: 20px; animation-duration: 10s; }
.hero-section .bubble:nth-child(5) { left: 75%; width: 50px; height: 50px; animation-duration: 15s; }
.hero-section .bubble:nth-child(6) { left: 85%; width: 30px; height: 30px; animation-duration: 19s; }

/* Pastikan teks tetap di atas */
.hero-section h1, 
.hero-section p {
  position: relative;
  z-index: 2;
}


/* Tambahan wave layer */
.hero-section::before,
.hero-section::after {
  content: "";
  position: absolute;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(255,255,255,0.05);
  z-index: 0;
}

.hero-section::before {
  top: 0;
  clip-path: polygon(0 0, 100% 10%, 100% 60%, 0% 80%);
}

.hero-section::after {
  bottom: 0;
  background: rgba(253, 250, 250, 0.15);
  clip-path: polygon(0 40%, 100% 20%, 100% 100%, 0% 100%);
}

.hero-section h1, 
.hero-section p {
  position: relative;
  z-index: 1;
}

.hero-section h1 {
  font-size: 3rem;
  font-weight: bold;
}

.hero-section p {
  font-size: 1.2rem;
  margin-top: 15px;
  max-width: 700px;
  background: rgba(0,0,0,0.3);
  padding: 8px 20px;
  border-radius: 10px;
  display: inline-block;
}
</style>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panti Asuhan BETESDA</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background: url('oip 10.jpg') no-repeat center center fixed;
    background-size: cover;
    position: relative;
    z-index: 0;
  }

  /* Overlay transparan */
  body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: rgba(155, 167, 166, 0.7); /* atur transparansi 0.7 */
    z-index: -1;
  }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="home.php">Panti Asuhan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="home.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link" href="kegiatan.php">Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
        <li class="nav-item"><a class="nav-link" href="donasi.php">Donasi</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="bg-light p-5 text-center hero-section">
  <h1> KASIH DAN KEPEDULIAN </h1>
  <p class="lead">"Panti Asuhan Betesda, tempat di mana kasih bertemu harapan, dan setiap anak berhak tumbuh dengan cinta serta masa depan yang lebih cerah."</p>

  <!-- Bubble animasi -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
</div>


<!-- Bagian Tentang Panti -->
<div class="container my-5">
  <div class="row align-items-center tentang-section">
    <!-- Gambar -->
    <div class="col-md-6 text-center">
  <div style="background: linear-gradient(135deg, #849696ff, #eb46acff); padding: 10px; border-radius: 15px;">
    <img src="OIP 14.png" 
         class="img-fluid rounded shadow w-100" 
         style="max-height: 400px; object-fit: cover;" 
         alt="Anak Asuh">
  </div>
</div>
    <!-- Teks dengan background -->
    <div class="col-md-6">
      <div class="text-box">
        <h2 class="mb-3">Tentang Panti Asuhan BETESDA</h2>
        <p>
          Panti Asuhan BETESDA hadir untuk memberikan kasih sayang, perhatian,
          serta pendidikan yang layak bagi anak-anak yang membutuhkan.
          Kami berkomitmen membangun masa depan cerah melalui pengasuhan penuh cinta.
        </p>
        <div class="d-flex gap-3 mt-3">
          <a href="tentang.php" class="btn btn-primary">Baca Selengkapnya</a>
        </div>
      </div>
    </div>
  </div>

 <!-- Section Donasi -->
<div class="container my-5">
  <div class="row align-items-center">
    <!-- Kolom Donasi (kiri) -->
    <div class="col-md-5">
      <div class="row">
        <!-- Box Donasi -->
        <div class="col-12 mb-3">
          <div class="donasi-section p-4 bg-white shadow rounded text-center">
            <h2 class="fw-bold text-danger">💖 Mau Donasi?</h2>
            <p class="mt-3 text-muted">
              Setiap donasi Anda adalah wujud kasih yang nyata untuk mendukung anak-anak kami agar tumbuh lebih baik.
            </p>
            <!-- Tombol Donasi dengan animasi -->
            <a href="donasi.php" class="btn btn-danger btn-lg px-4 mt-2">Donasi Sekarang</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Kolom Tambahan (kanan) -->
    <div class="col-md-7">
      <div class="row g-3">
        <!-- Box 1 -->
        <div class="col-md-6">
          <div class="color-box box-1 p-4 rounded shadow h-100 text-center text-white">
            <i class="bi bi-people-fill fs-1"></i>
            <h5 class="fw-bold mt-2">50+ Anak Asuh</h5>
            <p>Kami membina dan mendidik anak-anak dengan penuh kasih sayang.</p>
          </div>
        </div>
        <!-- Box 2 -->
        <div class="col-md-6">
          <div class="color-box box-2 p-4 rounded shadow h-100 text-center text-white">
            <i class="bi bi-journal-bookmark-fill fs-1"></i>
            <h5 class="fw-bold mt-2">Pendidikan & Bimbingan</h5>
            <p>Memberikan pendidikan layak agar masa depan mereka lebih cerah.</p>
          </div>
        </div>
        <!-- Box 3 -->
        <div class="col-md-6">
          <div class="color-box box-3 p-4 rounded shadow h-100 text-center text-white">
            <i class="bi bi-heart-fill fs-1"></i>
            <h5 class="fw-bold mt-2">Kegiatan Sosial</h5>
            <p>Berbagai kegiatan positif untuk membangun kemandirian anak-anak.</p>
          </div>
        </div>
        <!-- Box 4 -->
        <div class="col-md-6">
          <div class="color-box box-4 p-4 rounded shadow h-100 text-center text-white">
            <i class="bi bi-house-heart-fill fs-1"></i>
            <h5 class="fw-bold mt-2">Rumah Kedua</h5>
            <p>Menjadi tempat aman, nyaman, dan penuh cinta kasih.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* Warna gradasi tiap box */
.color-box {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.color-box:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.25);
}
.box-1 { background: linear-gradient(135deg, #36d1dc, #5b86e5); }
.box-2 { background: linear-gradient(135deg, #11998e, #38ef7d); }
.box-3 { background: linear-gradient(135deg, #f7971e, #ffd200); }
.box-4 { background: linear-gradient(135deg, #ff416c, #ff4b2b); }
</style>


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
      <div class="col-md-4 mb-3">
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
  <div class="col-md-7 mb-3">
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
    <h5 class="fw-bold mb-5">Ikuti Kami</h5>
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

  <!-- Footer bawah -->
  <div class="text-center text-muted py-3 mt-4 border-top">
    <small>&copy; 2025 Panti Asuhan BETESDA. All Rights Reserved.</small>
  </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</body>
</html>
