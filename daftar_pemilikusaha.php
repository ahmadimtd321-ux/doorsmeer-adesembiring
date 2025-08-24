<?php
session_start();
include 'koneksi.php';

// Cek apakah pemilik usaha sudah login
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: login_pemilikusaha.php");
    exit;
}

/* ------------------------------------------------------------------
   HANDLE REQUEST (tambah • edit • hapus)
-------------------------------------------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ---------- TAMBAH ---------- */
    if (isset($_POST['tambah'])) {
        $nama_lengkap  = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
        $username      = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password      = $_POST['password'];
        $konf_password = $_POST['konfirmasipassword'];

        if ($password !== $konf_password) {
            echo "<script>alert('Password tidak sesuai');history.back();</script>";
            exit;
        }

        $dup = mysqli_query($koneksi, "SELECT 1 FROM tb_pemilikusaha WHERE username='$username'");
        if (mysqli_num_rows($dup)) {
            echo "<script>alert('Username sudah digunakan');history.back();</script>";
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "INSERT INTO tb_pemilikusaha (nama_lengkap, username, password) VALUES ('$nama_lengkap', '$username', '$hashed_password')");
        header('Location: daftar_pemilikusaha.php');
        exit;
    }

    /* ---------- EDIT ---------- */
    if (isset($_POST['edit'])) {
        $id_pemilikusaha     = intval($_POST['id_pemilikusaha']);
        $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
        $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password     = $_POST['password'];

        $dup = mysqli_query($koneksi, "SELECT 1 FROM tb_pemilikusaha WHERE username='$username' AND id_pemilikusaha!=$id_pemilikusaha");
        if (mysqli_num_rows($dup)) {
            echo "<script>alert('Username sudah digunakan');history.back();</script>";
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE tb_pemilikusaha SET nama_lengkap='$nama_lengkap', username='$username', password='$hashed_password' WHERE id_pemilikusaha=$id_pemilikusaha");
        header('Location: daftar_pemilikusaha.php');
        exit;
    }
}

/* ---------- HAPUS ---------- */
if (isset($_GET['hapus'])) {
    $id_pemilikusaha = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM tb_pemilikusaha WHERE id_pemilikusaha = $id_pemilikusaha");
    header('Location: daftar_pemilikusaha.php');
    exit;
}

/* ---------- AMBIL DATA ---------- */
$pemilikusaha = mysqli_query($koneksi, "SELECT * FROM tb_pemilikusaha ORDER BY id_pemilikusaha DESC");
if (!$pemilikusaha) {
    die('Query gagal: ' . mysqli_error($koneksi));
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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Login Pemilik Usaha</title>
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
    <a class="navbar-brand" href="#">Dashboard Doorsmeer AS</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard_pemilikusaha.php">Home</a></li>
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
        <li class="nav-item"><a class="nav-link active" href="daftar_pemilikusaha.php">Pemilik Usaha</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- Batas Navbar -->

<!-- Form Dashboard Login Pemilik Usaha -->
<section class="py-5 mt-5">
  <div class="container">
    <h2 class="text-center">Dashboard Login Pemilik Usaha</h2>
    <div class="text-end mb-3">
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Daftar Owner</button>
    </div>

    <table class="table table-bordered table-striped">
      <thead class="table-dark text-center">
        <tr>
          <th>No</th>
          <th>Nama Lengkap</th>
          <th>Username</th>
          <th>Password</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php $no = 1; while ($row = mysqli_fetch_assoc($pemilikusaha)) : ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $row['nama_lengkap']; ?></td>
          <td><?= $row['username']; ?></td>
          <td><?= $row['password']; ?></td>
          <td>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                    data-bs-target="#modalEdit<?= $row['id_pemilikusaha']; ?>">Edit</button>
            <a class="btn btn-danger btn-sm"
               href="?hapus=<?= $row['id_pemilikusaha']; ?>"
               onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
          </td>
        </tr>

        <!-- Form Edit Login Pemilik Usaha/MODAL EDIT (per-row) -->
        <div class="modal fade" id="modalEdit<?= $row['id_pemilikusaha']; ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <form method="post">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Owner</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id_pemilikusaha" value="<?= $row['id_pemilikusaha']; ?>">
                  <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control"
                           value="<?= htmlspecialchars($row['nama_lengkap']); ?>" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control"
                           value="<?= htmlspecialchars($row['username']); ?>" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="text" name="password" class="form-control"
                           value="<?= htmlspecialchars($row['password']); ?>" required>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" name="edit" class="btn btn-primary">Edit</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!-- Batas Form Edit Login Pemilik Usaha/MODAL EDIT (per-row) -->

      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
<!-- Batas Form Dashboard Login Pemilik Usaha -->

<!-- Form Tambah Pemilik Usaha/MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Daftar Owner Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama_lengkap" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" class="form-control" name="konfirmasipassword" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Batas Form Tambah Pemilik Usaha/MODAL TAMBAH -->


<!-- bootstrap js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
