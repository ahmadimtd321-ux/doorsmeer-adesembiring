<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Doorsmeer Ade Sembiring - Pilihan Login</title>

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
        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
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
<br>
<!-- Batas Navbar -->

<!-- Form Pilihan Login -->
<br><br><br><br><br><br>
<div class="container d-flex justify-content-center" data-aos="fade-up">
    <div class="col-md-5">
        <div class="card p-4 shadow">
            <div class="text-center mb-4">
                <h4 class="mt-3">Silahkan Pilih Login Sebagai</h4>
            </div>
            <br>
            <form action="" method="">
                <div class="row g-2">
                    <div class="col">
                        <a href="login_admin.php" class="btn btn-warning w-100">Admin</a>
                    </div>
                    <div class="col">
                        <a href="login_pemilikusaha.php" class="btn btn-success w-100">Owner</a>
                    </div>
                </div>
            </form>
            <br><br>
        </div>
    </div>
</div>
<!-- Batas Form Pilihan Login -->




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>

</body>
</html>

