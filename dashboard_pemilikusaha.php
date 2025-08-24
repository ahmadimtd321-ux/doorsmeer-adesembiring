<?php
session_start();
include 'koneksi.php';

// Cek apakah pemilik usaha sudah login
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: login_pemilikusaha.php");
    exit;
}

// Hitung jumlah transaksi dengan status "Belum Diproses"
$qBelumDiproses = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM tb_transaksi WHERE status = 'Belum Diproses' OR status IS NULL OR status = ''");
$jumlahBelumDiproses = mysqli_fetch_assoc($qBelumDiproses)['jumlah'];

// Hitung jumlah booking dengan status "Belum Dikonfirmasi"
$qBelumDikonfirmasi = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM tb_booking WHERE status IS NULL OR status = '' OR status = 'Belum Dikonfirmasi'");
$jumlahBelumDikonfirmasi = mysqli_fetch_assoc($qBelumDikonfirmasi)['jumlah'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Pemilik Usaha </title>

  <!-- CSS Framework & Animasi -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background: linear-gradient(to right, #eef2f3,rgb(229, 233, 233));
      min-height: 100vh;
      overflow-x: hidden;
    }
    .navbar {
      min-height: 70px; /* Atur tinggi minimal jika diperlukan */
      backdrop-filter: blur(10px);
    }
    .navbar-brand img {
      height: 40px;
      transition: transform 0.3s ease;
      cursor: pointer;
    }
    .navbar-brand img:hover {
      transform: scale(1.1);
    }
    .welcome-text {
      margin-top: 120px;
      text-align: center;
      font-weight: bold;
      color: #2c3e50;
    }

    .modal-backdrop-blur {
      backdrop-filter: blur(10px);
      background-color: rgba(0, 0, 0, 0.5);
    }

    .card-hover {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-radius: 20px;
      background: linear-gradient(135deg, #ffffff, #f1f4f9);
    }

    .card-hover:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .card-hover i {
      transition: transform 0.4s ease;
    }

    .card-hover:hover i {
      transform: rotate(10deg) scale(1.2);
    }

    .card-hover h5 {
      font-weight: bold;
    }

    .card-hover a:hover {
      transform: scale(1.05);
    }

    .card-profile {
      border-radius: 20px;
      background: white;
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
      animation: fadeInUp 0.6s ease;
    }

    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(50px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    footer {
      background-color: #2c3e50;
      color: white;
      padding: 20px 0;
      text-align: center;
    }

    @media (max-width: 576px) {
      .welcome-text h1 {
        font-size: 1.5rem;
      }
      .welcome-text p {
        font-size: 1rem;
      }
      .card-hover {
        padding: 1rem;
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" onclick="" title="">
      <img src="php/images/logo doorsmeer.png" alt="Logo Perusahaan">
      <span class="ms-2">Doorsmeer AS</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="dashboard_pemilikusaha.php">Home</a></li>
        <li class="nav-item position-relative">
          <a class="nav-link" href="dashboard_bookingowner.php">
            Booking
            <?php if ($jumlahBelumDikonfirmasi > 0): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger animate__animated animate__bounceIn badge-animated">
                <?= $jumlahBelumDikonfirmasi; ?>
              </span>
            <?php endif; ?>
          </a>
        </li>
        <li class="nav-item"><a class="nav-link" href="dashboard_kritiksaranowner.php">Kritik/Saran</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_logincustomerowner.php">Konsumen</a></li>
        <li class="nav-item"><a class="nav-link" href="daftar_pemilikusaha.php">Pemilik Usaha</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- Batas Navbar -->


<!-- Hero -->
<div class="container">
  <div class="welcome-text" data-aos="zoom-in">
    <h1>Selamat Datang di Dashboard Owner/Pemilik Usaha</h1>
    <p class="lead">Lihat Data Konsumen, Booking, dan Kritik/Saran dengan Mudah</p>
  </div>
</div>

<!-- Card Section -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">

      <!-- Booking -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-calendar-check fa-3x text-info mb-3"></i>
          <h5>Data Booking</h5>
          <p class="text-muted">Pantau & kelola jadwal booking konsumen.</p>
          <a href="dashboard_bookingowner.php" class="btn btn-outline-info btn-sm mt-auto">Lihat Booking</a>
        </div>
      </div>

      <!-- Konsumen -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-users fa-3x text-secondary mb-3"></i>
          <h5>Data Konsumen</h5>
          <p class="text-muted">Lihat data akun konsumen terdaftar.</p>
          <a href="dashboard_logincustomerowner.php" class="btn btn-outline-secondary btn-sm mt-auto">Lihat Konsumen</a>
        </div>
      </div>

      <!-- Kritik & Saran -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-envelope-open-text fa-3x text-dark mb-3"></i>
          <h5>Kritik & Saran</h5>
          <p class="text-muted">Baca masukan dari konsumen untuk peningkatan layanan.</p>
          <a href="dashboard_kritiksaranowner.php" class="btn btn-outline-dark btn-sm mt-auto">Lihat Kritik & Saran</a>
        </div>
      </div>

      <!-- Data pemilik usaha -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
          <h5>Data Pemilik Usaha</h5>
          <p class="text-muted">Kelola akun pemilik usaha yang memiliki akses sistem.</p>
          <a href="daftar_pemilikusaha.php" class="btn btn-outline-primary btn-sm mt-auto">Kelola Pemilik Usaha</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="container">
    <p>&copy; 2025 Doorsmeer Ade Sembiring | Dashboard Owner</p>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init();
  function showProfile() {
    const modal = new bootstrap.Modal(document.getElementById('profilModal'));
    modal.show();
  }
</script>

</body>
</html>
