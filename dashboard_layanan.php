<?php
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: login_admin.php");
    exit;
}

// Tambah data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah'])) {
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp_name, "uploads/" . $gambar); // Pastikan folder 'uploads/' sudah ada

    $nama_layanan = mysqli_real_escape_string($koneksi, $_POST['nama_layanan']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $diskon = mysqli_real_escape_string($koneksi, $_POST['diskon']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);

    $query = "INSERT INTO tb_layanan (gambar, nama_layanan, deskripsi, diskon, harga) 
              VALUES ('$gambar', '$nama_layanan', '$deskripsi', '$diskon', '$harga')";
    mysqli_query($koneksi, $query);
    header("Location: dashboard_layanan.php");
    exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id_layanan = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM tb_layanan WHERE id_layanan = $id_layanan");
    header("Location: dashboard_layanan.php");
    exit;
}

// Edit data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit'])) {
    $id_layanan = intval($_POST['id_layanan']);

    // Ambil data lama dari database
    $result = mysqli_query($koneksi, "SELECT * FROM tb_layanan WHERE id_layanan = $id_layanan");
    $data_lama = mysqli_fetch_assoc($result);
    $gambar_lama = $data_lama['gambar'];

    // Proses upload gambar jika ada file baru
    $gambar_baru = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    if (!empty($gambar_baru)) {
        $nama_gambar = uniqid() . "_" . basename($gambar_baru); // nama unik
        move_uploaded_file($tmp_name, "uploads/" . $nama_gambar);
    } else {
        $nama_gambar = $gambar_lama;
    }

    // Escape input untuk mencegah SQL Injection
    $nama_layanan = mysqli_real_escape_string($koneksi, $_POST['nama_layanan']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $diskon = mysqli_real_escape_string($koneksi, $_POST['diskon']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);

    // Update data
    $query = "UPDATE tb_layanan SET 
                gambar = '$nama_gambar',
                nama_layanan = '$nama_layanan',
                deskripsi = '$deskripsi',
                diskon = '$diskon',
                harga = '$harga'
              WHERE id_layanan = $id_layanan";

    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboard_layanan.php?pesan=berhasil_diedit");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Ambil data
$layanan = mysqli_query($koneksi, "SELECT * FROM tb_layanan ORDER BY id_layanan DESC");
if (!$layanan) {
    die("Query gagal: " . mysqli_error($koneksi));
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
  <title>Dashboard Layanan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .navbar {
      min-height: 70px; /* Atur tinggi minimal jika diperlukan */
    }
    .card-custom {
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .card-custom:hover {
      transform: translateY(-5px);
    }
    .card-img-top {
      height: 150px;
      object-fit: cover;
    }

    @media (max-width: 768px) {
  .card {
    width: 100%;
    margin: 0 auto;
  }

  .card img {
    height: 100px;
    object-fit: cover;
  }

  .card-body {
    padding: 0.10rem;
  }

  .card-title {
    font-size: 1rem;
  }

  .card p {
    font-size: 0.85rem;
    margin-bottom: 0.4rem;
  }

  .btn-sm {
    font-size: 0.8rem;
    padding: 4px 10px;
  }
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
            <li class="nav-item"><a class="nav-link active" href="dashboard_layanan.php">Layanan</a></li>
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

<section id="id_layanan" class="py-5 bg-light">
  <div class="container mt-4">
    <h2 class="section-title text-center">Dashboard Layanan</h2>
    <div class="card-body">
      <a type="button" class="btn btn-success mb-4" data-bs-toggle="modal" data-bs-target="#tambahLayananModal">+ Tambah Layanan</a>
    </div>

<!-- Tampilkan Daftar Layanan Disini -->
        <div class="container">
		<div class="row">
<?php while ($item = mysqli_fetch_assoc($layanan)) : ?>
    <div class="col-6 col-md-3 mb-3 px-1" data-aos="zoom-in">
    <div class="card h-100 d-flex flex-column shadow-sm">
            <img src="uploads/<?= htmlspecialchars($item['gambar']) ?>" class="card-img-top" style="height:150px; object-fit:cover;">
            <div class="card-body text-center">
                <h5 class="card-title"><?= htmlspecialchars($item['nama_layanan']) ?></h5>
                <hr>
                <p><?= htmlspecialchars($item['deskripsi']) ?></p>
                <p>Diskon: <?= $item['diskon'] ?>%</p>
                <p>Harga: Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $item['id_layanan'] ?>">Edit</button>
                <a href="?hapus=<?= $item['id_layanan'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?');" class="btn btn-danger btn-sm">Hapus</a>
            </div>
        </div>
    </div>
<!-- Batas Tampilkan Daftar Layanan Disini -->
        
      <!-- Form Edit Layanan/Modal Edit -->
        <div class="modal fade" id="editModal<?= $item['id_layanan'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $item['id_layanan'] ?>" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <form method="post" enctype="multipart/form-data">
                <div class="modal-header">
                  <h5 class="modal-title" id="editModalLabel<?= $item['id_layanan'] ?>">Edit Layanan</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id_layanan" value="<?= $item['id_layanan'] ?>">
                  <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar</label>
                    <input type="file" class="form-control" name="gambar" value="<?= htmlspecialchars($item['gambar']) ?>" required>
                  </div>
                  <div class="mb-3">
                    <label for="nama_layanan" class="form-label">Nama Layanan</label>
                    <input type="text" class="form-control" name="nama_layanan" value="<?= htmlspecialchars($item['nama_layanan']) ?>" required>
                  </div>
                  <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea type="text" class="form-control" name="deskripsi" value="<?= htmlspecialchars($item['deskripsi']) ?>" required></textarea>
                  </div>
                  <div class="mb-3">
                    <label for="diskon" class="form-label">Diskon</label>
                    <input type="text" class="form-control" name="diskon" value="<?= htmlspecialchars($item['diskon']) ?>" required>
                  </div>
                  <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="text" class="form-control" name="harga" value="<?= htmlspecialchars($item['harga']) ?>" required>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" name="edit" class="btn btn-primary">Edit</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <?php endwhile; ?>
    <!-- Batas Form Edit Layanan/Modal Edit -->
      
</div>
</section>

<!-- Form Tambah Layanan/Modal Tambah -->
<div class="modal fade" id="tambahLayananModal" tabindex="-1" aria-labelledby="tambahLayananModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="tambahLayananModalLabel">Tambah Layanan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="tambah" value="1">
          <div class="mb-3">
            <label for="gambar" class="form-label">Gambar</label>
            <input type="file" class="form-control" name="gambar" required>
          </div>
          <div class="mb-3">
            <label for="nama_layanan" class="form-label">Nama Layanan</label>
            <input type="text" class="form-control" name="nama_layanan" required>
          </div>
          <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea type="text" class="form-control" name="deskripsi" required></textarea>
          </div>
          <div class="mb-3">
            <label for="diskon" class="form-label">Diskon</label>
            <input type="text" class="form-control" name="diskon" required>
          </div>
          <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="text" class="form-control" name="harga" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Batas Form Tambah Layanan/Modal Tambah -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>