<?php
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: login_admin.php");
    exit;
}

/* ------------------------------------------------------------------
   HANDLE REQUEST (tambah • edit • hapus)
-------------------------------------------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ---------- TAMBAH ---------- */
    if (isset($_POST['tambah'])) {
        $nama_lengkap  = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
        $gender        = mysqli_real_escape_string($koneksi, $_POST['gender']);
        $username      = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password      = $_POST['password'];
        $konf_password = $_POST['konfirmasipassword'];

        if ($password !== $konf_password) {
            echo "<script>alert('Password tidak sesuai');history.back();</script>";
            exit;
        }

        $dup = mysqli_query($koneksi, "SELECT 1 FROM tb_admin WHERE username='$username'");
        if (mysqli_num_rows($dup)) {
            echo "<script>alert('Username sudah digunakan');history.back();</script>";
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "INSERT INTO tb_admin (nama_lengkap, gender, username, password) VALUES ('$nama_lengkap', '$gender', '$username', '$hashed_password')");
        header('Location: dashboard_loginadmin.php');
        exit;
    }

    /* ---------- EDIT ---------- */
    if (isset($_POST['edit'])) {
        $id_admin     = intval($_POST['id_admin']);
        $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
        $gender       = mysqli_real_escape_string($koneksi, $_POST['gender']);
        $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password     = $_POST['password'];

        $dup = mysqli_query($koneksi, "SELECT 1 FROM tb_admin WHERE username='$username' AND id_admin!=$id_admin");
        if (mysqli_num_rows($dup)) {
            echo "<script>alert('Username sudah digunakan');history.back();</script>";
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE tb_admin SET nama_lengkap='$nama_lengkap', gender='$gender', username='$username', password='$hashed_password' WHERE id_admin=$id_admin");
        header('Location: dashboard_loginadmin.php');
        exit;
    }
}

/* ---------- HAPUS ---------- */
if (isset($_GET['hapus'])) {
    $id_admin = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM tb_admin WHERE id_admin = $id_admin");
    header('Location: dashboard_loginadmin.php');
    exit;
}

/* ---------- AMBIL DATA ---------- */
$admin = mysqli_query($koneksi, "SELECT * FROM tb_admin ORDER BY id_admin DESC");
if (!$admin) {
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
  <title>Dashboard Login Admin</title>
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
          <li class="nav-item"><a class="nav-link" href="dashboard_kritiksaran.php">Kritik/Saran</a></li>
          <li class="nav-item"><a class="nav-link" href="dashboard_logincustomer.php">Konsumen</a></li>
          <li class="nav-item"><a class="nav-link active" href="dashboard_loginadmin.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
        </ul>
    </div>
  </div>
</nav>
<!-- Batas Navbar -->

<!-- Form Dashboard Login Admin -->
<section class="py-5 mt-5">
  <div class="container">
    <h2 class="text-center">Dashboard Login Admin</h2>
    <div class="text-end mb-3">
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Daftar Admin</button>
    </div>

    <table class="table table-bordered table-striped">
      <thead class="table-dark text-center">
        <tr>
          <th>No</th>
          <th>Nama Lengkap</th>
          <th>Gender</th>
          <th>Username</th>
          <th>Password</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php $no = 1; while ($row = mysqli_fetch_assoc($admin)) : ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $row['nama_lengkap']; ?></td>
          <td><?= $row['gender']; ?></td>
          <td><?= $row['username']; ?></td>
          <td><?= $row['password']; ?></td>
          <td>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                    data-bs-target="#modalEdit<?= $row['id_admin']; ?>">Edit</button>
            <a class="btn btn-danger btn-sm"
               href="?hapus=<?= $row['id_admin']; ?>"
               onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
          </td>
        </tr>

        <!-- Form Edit Login Admin/MODAL EDIT (per-row) -->
        <div class="modal fade" id="modalEdit<?= $row['id_admin']; ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <form method="post">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Admin</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id_admin" value="<?= $row['id_admin']; ?>">
                  <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control"
                           value="<?= htmlspecialchars($row['nama_lengkap']); ?>" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-control" required>
                        <option value="Laki-Laki" <?= $row['gender']=='Laki-Laki'?'selected':''; ?>>Laki-Laki</option>
                        <option value="Perempuan" <?= $row['gender']=='Perempuan'?'selected':''; ?>>Perempuan</option>
                    </select>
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
        <!-- Batas Form Edit Login Admin/MODAL EDIT (per-row) -->

      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
<!-- Batas Form Dashboard Login Admin -->

<!-- Form Tambah Admin/MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Daftar Admin Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama_lengkap" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-control" required>
              <option value="Laki-Laki">Laki-Laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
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
<!-- Batas Form Tambah Admin/MODAL TAMBAH -->


<!-- bootstrap js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
