<?php
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: login_admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = $_POST['id'];
  $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
  $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);

  $update = mysqli_query($koneksi, "UPDATE tb_informasi SET kategori = '$kategori', isi = '$isi' WHERE id = '$id'");

  if ($update) {
    echo "<script>alert('Informasi berhasil diperbarui'); window.location.href='dashboard.php';</script>";
  } else {
    echo "<script>alert('Gagal memperbarui informasi'); window.history.back();</script>";
  }
}
?>


<?php
include 'koneksi.php';

// Ambil data profil
$query = mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1");
$profil = mysqli_fetch_assoc($query);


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
  <title>Dashboard Admin - <?= $profil['nama_perusahaan']; ?></title>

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
      backdrop-filter: blur(10px);
      min-height: 70px; /* Atur tinggi minimal jika diperlukan */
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

    /* Modal blur effect */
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

    /* Modal scrollable agar isi modal bisa discroll dengan baik */
.modal-dialog-scrollable .modal-content {
  max-height: 105vh;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}
.modal-body {
  overflow-y: auto;
  flex: 1 1 auto;
  padding: 1rem 1.5rem;
}
.modal-footer {
  position: sticky;
  bottom: 0;
  background: #fff;
  z-index: 10;
  border-top: 1px solid #dee2e6;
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
      .modal-body {
        padding: 0.5rem;
      }
      .modal-body img {
        width: 280px;
      }
      .modal-body p {
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" onclick="showProfile()" title="Klik untuk lihat profil">
      <img src="php/images/logo doorsmeer.png" alt="Logo Perusahaan">
      <span class="ms-2">Doorsmeer AS</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_layanan.php">Layanan</a></li>
        <li class="nav-item position-relative">
          <a class="nav-link" href="dashboard_booking.php">
            Booking
            <?php if ($jumlahBelumDikonfirmasi > 0): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger animate__animated animate__bounceIn badge-animated">
                <?= $jumlahBelumDikonfirmasi; ?>
              </span>
            <?php endif; ?>
          </a>
        </li>
        <li class="nav-item"><a class="nav-link" href="chat_admin.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_kritiksaran.php">Kritik/Saran</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_logincustomer.php">Konsumen</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_loginadmin.php">Admin</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- Batas Navbar -->


<!-- Hero -->
<div class="container">
  <div class="welcome-text" data-aos="zoom-in">
    <h1>Selamat Datang di Dashboard Admin</h1>
    <p class="lead">Kelola Data Layanan dan Booking dengan Mudah</p>
  </div>
</div>

<!-- Card Section -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">

      <!-- Layanan -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-concierge-bell fa-3x text-success mb-3"></i>
          <h5>Data Layanan</h5>
          <p class="text-muted">Atur jenis layanan yang tersedia.</p>
          <a href="dashboard_layanan.php" class="btn btn-outline-success btn-sm mt-auto">Kelola Layanan</a>
        </div>
      </div>

      <!-- Booking -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-calendar-check fa-3x text-info mb-3"></i>
          <h5>Data Booking</h5>
          <p class="text-muted">Pantau & kelola jadwal booking konsumen.</p>
          <a href="dashboard_booking.php" class="btn btn-outline-info btn-sm mt-auto">Lihat Booking</a>
        </div>
      </div>

      <!-- Chat -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-comments fa-3x text-danger mb-3"></i>
          <h5>Pesan Konsumen</h5>
          <p class="text-muted">Balas pesan masuk dari konsumen.</p>
          <a href="chat_admin.php" class="btn btn-outline-danger btn-sm mt-auto">Buka Chat</a>
        </div>
      </div>

      <!-- Konsumen -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-users fa-3x text-secondary mb-3"></i>
          <h5>Data Konsumen</h5>
          <p class="text-muted">Lihat data akun konsumen terdaftar.</p>
          <a href="dashboard_logincustomer.php" class="btn btn-outline-secondary btn-sm mt-auto">Lihat Konsumen</a>
        </div>
      </div>

      <!-- Kritik & Saran -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-envelope-open-text fa-3x text-dark mb-3"></i>
          <h5>Kritik & Saran</h5>
          <p class="text-muted">Baca masukan dari konsumen untuk peningkatan layanan.</p>
          <a href="dashboard_kritiksaran.php" class="btn btn-outline-dark btn-sm mt-auto">Lihat Kritik & Saran</a>
        </div>
      </div>

      <!-- Data Admin -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
          <h5>Data Admin</h5>
          <p class="text-muted">Kelola akun admin yang memiliki akses sistem.</p>
          <a href="dashboard_loginadmin.php" class="btn btn-outline-primary btn-sm mt-auto">Kelola Admin</a>
        </div>
      </div>

      <!-- Kritik & Saran -->
      <div class="col-6 col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
        <div class="card shadow border-0 h-100 text-center p-4 card-hover">
          <i class="fas fa-envelope-open-text fa-3x text-dark mb-3"></i>
          <h5>Data Informasi</h5>
          <p class="text-muted">Kelola data informasi layanan.</p>
          <button class="btn btn-sm btn-dark btn-sm mt-auto" data-bs-toggle="modal" data-bs-target="#editSemuaModal">Edit Informasi</button>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Form Profil/Modal Profil -->
<div class="modal fade" id="profilModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content card-profile p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title">Profil Perusahaan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <img src="uploads/<?= $profil['gambar']; ?>" class="rounded shadow" style="max-height: 200px;" alt="Gambar Profil">
        </div>
        <h4 class="text-center"><?= $profil['nama_perusahaan']; ?></h4>
        <p class="text-center"><?= $profil['alamat']; ?></p>
        <p><strong>Telepon:</strong> <?= $profil['telepon']; ?> | <strong>Email:</strong> <?= $profil['email']; ?></p>
        <p><?= nl2br($profil['deskripsi']); ?></p>
      </div>
      <div class="modal-footer border-0 justify-content-center">
        <a href="edit_profil.php?id=<?= $profil['id']; ?>" class="btn btn-primary px-4">Edit Profil</a>
      </div>
    </div>
  </div>
</div>
<!-- Batas Form Profil/Modal Profil -->

<!-- Modal Edit Semua Informasi -->
<div class="modal fade" id="editSemuaModal" tabindex="-1" aria-labelledby="editSemuaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
    <div class="modal-content">
      <form action="update_semua_informasi.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="editSemuaModalLabel">Edit Semua Informasi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
          <?php
          include 'koneksi.php';
          $qInfo = mysqli_query($koneksi, "SELECT * FROM tb_informasi ORDER BY id ASC");
          if (mysqli_num_rows($qInfo) > 0):
            while ($data = mysqli_fetch_assoc($qInfo)):
          ?>
              <div class="mb-4 border-bottom pb-3">
                <input type="hidden" name="id[]" value="<?= $data['id']; ?>">
                <div class="mb-2">
                  <label class="form-label">Kategori</label>
                  <input type="text" name="kategori[]" class="form-control" value="<?= htmlspecialchars($data['kategori']); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Isi Informasi</label>
                  <textarea name="isi[]" rows="3" class="form-control" required><?= htmlspecialchars($data['isi']); ?></textarea>
                </div>
              </div>
          <?php
            endwhile;
          else:
            echo "<p class='text-muted'>Tidak ada data informasi untuk ditampilkan.</p>";
          endif;
          ?>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan Semua</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>



<!-- Footer -->
<footer>
  <div class="container">
    <p>&copy; 2025 <?= $profil['nama_perusahaan']; ?> | Dashboard Admin</p>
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
