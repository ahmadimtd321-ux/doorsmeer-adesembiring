<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int)$_GET['id'];

// Ambil data profil
$query = mysqli_query($koneksi, "SELECT * FROM profil WHERE id = $id LIMIT 1");
if (mysqli_num_rows($query) == 0) {
    header("Location: dashboard.php");
    exit;
}
$profil = mysqli_fetch_assoc($query);

$pesan = '';
$alertClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_perusahaan = mysqli_real_escape_string($koneksi, $_POST['nama_perusahaan']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    // Upload gambar baru jika ada
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['gambar']['tmp_name'];
        $fileName = basename($_FILES['gambar']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileExt, $allowed)) {
            $pesan = "Format gambar harus JPG, JPEG, PNG, atau GIF.";
            $alertClass = "alert-danger";
        } else {
            // Hapus gambar lama jika ada dan bukan default
            if (!empty($profil['gambar']) && file_exists('uploads/' . $profil['gambar'])) {
                unlink('uploads/' . $profil['gambar']);
            }

            // Buat nama unik
            $newFileName = "profil_" . time() . "." . $fileExt;
            $uploadPath = "uploads/" . $newFileName;

            if (move_uploaded_file($fileTmp, $uploadPath)) {
                $gambar = $newFileName;
            } else {
                $pesan = "Gagal upload gambar.";
                $alertClass = "alert-danger";
            }
        }
    } else {
        // Jika tidak upload gambar baru, pakai gambar lama
        $gambar = $profil['gambar'];
    }

    // Jika tidak ada error upload, update DB
    if (empty($pesan)) {
        $sql = "UPDATE profil SET
                nama_perusahaan = '$nama_perusahaan',
                alamat = '$alamat',
                telepon = '$telepon',
                email = '$email',
                deskripsi = '$deskripsi',
                gambar = '$gambar'
                WHERE id = $id";

        if (mysqli_query($koneksi, $sql)) {
            header("Location: dashboard.php?pesan=Profil berhasil diperbarui");
            exit;
        } else {
            $pesan = "Gagal memperbarui profil: " . mysqli_error($koneksi);
            $alertClass = "alert-danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Profil - <?= htmlspecialchars($profil['nama_perusahaan']); ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body style="background: #f5f8fa;">

<!-- Form Edit Profil -->
<div class="container py-5">
  <h2 class="mb-4">Edit Profil Perusahaan</h2>

  <?php if ($pesan): ?>
    <div class="alert <?= $alertClass ?>" role="alert">
      <?= htmlspecialchars($pesan) ?>
    </div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
    <div class="mb-3">
      <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
      <input type="text" id="nama_perusahaan" name="nama_perusahaan" class="form-control" required
             value="<?= htmlspecialchars($profil['nama_perusahaan']); ?>">
    </div>

    <div class="mb-3">
      <label for="alamat" class="form-label">Alamat</label>
      <textarea id="alamat" name="alamat" rows="3" class="form-control" required><?= htmlspecialchars($profil['alamat']); ?></textarea>
    </div>

    <div class="mb-3">
      <label for="telepon" class="form-label">Telepon</label>
      <input type="text" id="telepon" name="telepon" class="form-control" required
             value="<?= htmlspecialchars($profil['telepon']); ?>">
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" id="email" name="email" class="form-control" required
             value="<?= htmlspecialchars($profil['email']); ?>">
    </div>

    <div class="mb-3">
      <label for="deskripsi" class="form-label">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control" required><?= htmlspecialchars($profil['deskripsi']); ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Gambar Profil Saat Ini</label><br>
      <?php if (!empty($profil['gambar']) && file_exists('uploads/' . $profil['gambar'])): ?>
        <img src="uploads/<?= htmlspecialchars($profil['gambar']); ?>" alt="Gambar Profil" style="max-height: 150px; border-radius: 10px;">
      <?php else: ?>
        <p><em>Tidak ada gambar.</em></p>
      <?php endif; ?>
    </div>

    <div class="mb-3">
      <label for="gambar" class="form-label">Ganti Gambar Profil (opsional)</label>
      <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
      <small class="text-muted">Format: jpg, jpeg, png, gif. Maks 2MB.</small>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="dashboard.php" class="btn btn-secondary ms-2">Batal</a>
  </form>
</div>
<!-- Batas Form Edit Profil -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
