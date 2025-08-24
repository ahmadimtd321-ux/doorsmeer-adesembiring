<?php
include 'koneksi.php';

// Ambil data profil
$query = mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1");
$profil = mysqli_fetch_assoc($query);


// Ambil data informasi dari database
$queryInformasi = mysqli_query($koneksi, "SELECT * FROM tb_informasi ORDER BY id ASC");
$informasiList = [];
while ($row = mysqli_fetch_assoc($queryInformasi)) {
  $informasiList[] = $row;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#000000">
  <title><?= $profil['nama_perusahaan']; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .hero {
      background: url('https://images.pexels.com/photos/358070/pexels-photo-358070.jpeg') no-repeat center center/cover;
      height: 91vh;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      margin-top: 60px;
    }
    .hero h1 {
      font-size: 4rem;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
    }
    .section-title {
      margin-top: 60px;
      margin-bottom: 40px;
      text-align: center;
    }
    .card-profile {
      background: #f9f9f9;
      border: none;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .card-profile:hover {
      transform: translateY(-5px);
    }
    .card-profile img {
      border-radius: 15px;
      object-fit: cover;
      width: 100%;
      height: 250px;
    }
    footer {
      background-color: #072b51;
      color: white;
      padding: 20px 0;
      text-align: center;
    }


    @media (max-width: 768px) {
    .hero {
      height: 30vh;
      padding: 0 20px;
      margin-top: 66px;
    }

    .hero h1 {
      font-size: 1.5rem;
    }

    .hero p {
      font-size: 1rem;
    }

    .btn-lg {
      padding: 8px 10px;
      font-size: 1rem;
    }

    .section-title {
      font-size: 1.5rem;
      margin-top: 20px;
      margin-bottom: 20px;
    }

    .card-profile {
      padding: 20px;
    }

    .card-profile img {
      height: 150px;
      width: 200px;
    }

    .card-body h5,
    .card-body p {
      font-size: 0.95rem;
    }

    .navbar-brand span {
      font-size: 1rem;
    }

    .navbar-brand img {
      height: 30px;
      margin-right: 5px;
    }
  }

  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="home.php#tentang">
      <img src="php/images/logo doorsmeer.png" alt="Logo" style="height: 40px; margin-right: 10px;">
      <span><?= $profil['nama_perusahaan']; ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="layanan.php">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="layanan_saya.php">Layanan Saya</a></li>
        <li class="nav-item"><a class="nav-link" href="login_chat.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link" href="kritiksaran.php">Kritik/Saran</a></li>
        <li class="nav-item"><a class="nav-link" href="daftar_akunpembeli.php">Daftar</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="pilihan_login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- Batas Navbar -->

<!-- Hero -->
<section class="hero" id="home">
  <div class="container">
    <h1 data-aos="fade-up">Selamat Datang di <?= $profil['nama_perusahaan']; ?></h1>
    <p data-aos="fade-up" data-aos-delay="200">Layanan cuci kendaraan terpercaya di Asahan</p>
    <a href="layanan.php" class="btn btn-primary btn-lg mt-4" data-aos="fade-up" data-aos-delay="400">Mulai Booking Layanan</a>
  </div>
</section>

<!-- Profil Perusahaan -->
<section id="tentang" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title" data-aos="fade-up">Profil Kami</h2>
    <div class="row justify-content-center">
      <div class="col-md-8" data-aos="fade-up" data-aos-delay="200">
        <div class="card-profile text-center">
          <img src="uploads/<?= $profil['gambar']; ?>" alt="Gambar Profil" class="mb-4">
          <h3><?= $profil['nama_perusahaan']; ?></h3>
          <p class="mt-3"><?= nl2br($profil['deskripsi']); ?></p>
          <p class="mt-2"><i class="fas fa-map-marker-alt"></i> <?= $profil['alamat']; ?></p>
          <p><i class="fas fa-phone-alt"></i> <?= $profil['telepon']; ?> | <i class="fas fa-envelope"></i> <?= $profil['email']; ?></p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Batas Profil Perusahaan -->


<!-- Informasi -->
<section class="py-5 mt-5">
  <div class="container">
    <div class="row justify-content-center" data-aos="fade-up">
      <div class="col-md-10">
        <div class="card shadow-lg border-0">
          <div class="card-header bg-dark text-center">
            <h4 class="text-white"><i></i>Informasi</h4>
          </div>
          <div class="card-body">
            <?php foreach ($informasiList as $info): ?>
  <h5 class="text-center">Jenis Kendaraan (<?= htmlspecialchars($info['kategori']); ?>)</h5>
  <p><?= nl2br(htmlspecialchars($info['isi'])); ?></p>
  <br>
<?php endforeach; ?>

            </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Batas Informasi -->


<!-- Footer -->
<footer>
  <div class="container">
    <p>&copy; 2025 <?= $profil['nama_perusahaan']; ?>.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>
