<?php
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: login_admin.php");
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM tb_kritiksaran");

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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Kritik/Saran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .navbar {
      min-height: 70px; /* Atur tinggi minimal jika diperlukan */
    }
  </style>
</head>
<body>

<!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
          <img src="php/images/" alt="" />
          <span>Dashboard Doorsmeer AS</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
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
            <li class="nav-item"><a class="nav-link active" href="dashboard_kritiksaran.php">Kritik/Saran</a></li>
            <li class="nav-item"><a class="nav-link" href="dashboard_logincustomer.php">Konsumen</a></li>
            <li class="nav-item"><a class="nav-link" href="dashboard_loginadmin.php">Admin</a></li>
            <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
          </ul>
        </div>
      </div>
    </nav>
<!-- Batas Navbar -->

<!-- Dashboard Kritik dan Saran-->
<section class="py-5 mt-5">
  <div class="container">
    <h2 class="text-center">Dashboard Kritik/Saran</h2>
    <br>
    <table class="table table-bordered table-striped">
      <thead class="table-dark text-center">
        <tr>
          <th>No</th>
          <th>Nama Lengkap</th>
          <th>Email</th>
          <th>Nama Layanan</th>
          <th>Rating</th>
          <th>Pesan</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['nama_lengkap']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['nama_layanan']}</td>
                    <td>{$row['rating']}</td>
                    <td>{$row['pesan']}</td>
                  </tr>";
            $no++;
        }
        ?>
      </tbody>
    </table>
  </div>
</section>
<!-- Batas Dashboard Kritik dan Saran -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>