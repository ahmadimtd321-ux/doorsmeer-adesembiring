<?php
require 'koneksi.php';

if (isset($_POST["submit"])) {
    $nama_lengkap = $_POST["nama_lengkap"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $konfirmasipassword = $_POST["konfirmasipassword"];

    // Cek username duplikat
    $duplicate = mysqli_query($koneksi, "SELECT * FROM tb_konsumen WHERE username = '$username'");
    if (mysqli_num_rows($duplicate) > 0) {
        echo "<script>alert('Username sudah digunakan. Silakan pilih username lain.');</script>";
    } else {
        if ($password === $konfirmasipassword) {
            // Simpan password dengan hash (disarankan)
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO tb_konsumen VALUES('', '$nama_lengkap', '$username', '$password_hash')";
            mysqli_query($koneksi, $query);
            echo "<script>alert('Pendaftaran akun berhasil!');</script>";
            header("Location: home.php");

        } else {
            echo "<script>alert('Konfirmasi password tidak sesuai.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Doorsmeer Ade Sembiring - Daftar Akun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        .card {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .form-control {
            margin-bottom: 15px;
        }
        .logo-small {
        height: 100px;    
        width: auto;      
        display: block;
        margin-left: auto;
        margin-right: auto;
        margin-bottom: 15px;
}

    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="php/images/logo doorsmeer.png" alt="Logo Doorsmeer AS" />
      <span>Doorsmeer AS</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="layanan.php">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="layanan_saya.php">Layanan Saya</a></li>
        <li class="nav-item"><a class="nav-link" href="chat.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link" href="kritiksaran.php">Kritik/Saran</a></li>
        <li class="nav-item"><a class="nav-link" href="daftar_akunpembeli.php">Daftar</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="pilihan_login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>
<br>
<!-- Batas Navbar -->

<!-- Spacer navbar -->
<div style="height: 70px;"></div>

<!-- Form Daftar -->
<div class="container d-flex justify-content-center" data-aos="fade-up">
    <div class="col-md-5">
        <div class="card p-4 shadow">
            <div class="text-center mb-4">
                <img src="php/images/logo doorsmeer.png" class="rounded logo-small" alt="Logo Doorsmeer AS" />
                <h5 class="mt-3">Selamat Datang, Daftarkan Akun Anda Disini!</h5>
            </div>
            <form action="" method="post">
                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" placeholder="Nama Lengkap" required />
                <input type="text" name="username" id="username" class="form-control" placeholder="Username" required />
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required />
                <input type="password" name="konfirmasipassword" id="konfirmasipassword" class="form-control" placeholder="Konfirmasi Password" required />

            <div class="row g-2">
                <div class="col">
                    <button type="submit" name="submit" class="btn btn-primary w-100">Daftar</button>
                </div>
                <div class="col">
                    <button type="reset" class="btn btn-dark w-100">Reset</button>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- Batas Form Daftar -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init();
</script>

</body>
</html>
