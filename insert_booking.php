<?php
include 'koneksi.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  
  // Ambil dan sanitasi input
  $nama_lengkap     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap'] ?? '');
  $no_handphone     = mysqli_real_escape_string($koneksi, $_POST['no_handphone'] ?? '');
  $alamat           = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? '');
  $no_barang        = mysqli_real_escape_string($koneksi, $_POST['no_barang'] ?? '');
  $tgl_asli         = mysqli_real_escape_string($koneksi, $_POST['tgl'] ?? '');
  $jam              = mysqli_real_escape_string($koneksi, $_POST['jam'] ?? '');
  $nama_yang_cuci   = mysqli_real_escape_string($koneksi, $_POST['nama_yang_cuci'] ?? '');
  $nama_layanan     = mysqli_real_escape_string($koneksi, $_POST['nama_layanan'] ?? '');
  $deskripsi        = mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? '');
  $diskon = floatval(str_replace('%', '', $_POST['diskon'] ?? 0));

  $harga            = mysqli_real_escape_string($koneksi, $_POST['harga'] ?? '');

  // Validasi input wajib
  if (
    empty($nama_lengkap) || empty($no_handphone) || empty($alamat) || empty($no_barang) ||
    empty($tgl_asli) || empty($jam) || empty($nama_yang_cuci) || empty($nama_layanan)
  ) {
    echo json_encode(["status" => "error", "message" => "Silakan lengkapi semua data!"]);
    exit;
  }

  // Format tanggal ke Y-m-d
  $tgl_format = date('Y-m-d', strtotime(str_replace('/', '-', $tgl_asli)));

  // Bersihkan harga dari simbol dan format ke float
  $harga = floatval(str_replace(['Rp', '.', ',', ' '], ['', '', '.', ''], $harga));


  // Cek duplikasi booking pada pegawai, jam dan tanggal
  $cek = mysqli_query($koneksi, "SELECT * FROM tb_booking WHERE tgl = '$tgl_format' AND jam = '$jam' AND nama_yang_cuci = '$nama_yang_cuci'");
  if (mysqli_num_rows($cek) > 0) {
    echo json_encode([
      "status" => "error",
      "message" => "Pegawai '$nama_yang_cuci' sudah terpakai di jam $jam. Silakan pilih jam atau pegawai lain."
    ]);
    exit;
  }

  // Insert data ke database
  $query = "INSERT INTO tb_booking (
    nama_lengkap, no_handphone, alamat, no_barang, tgl, jam,
    nama_yang_cuci, nama_layanan, deskripsi, diskon, harga
  ) VALUES (
    '$nama_lengkap', '$no_handphone', '$alamat', '$no_barang', '$tgl_format', '$jam',
    '$nama_yang_cuci', '$nama_layanan', '$deskripsi', '$diskon', '$harga'
  )";

  if (mysqli_query($koneksi, $query)) {
    echo json_encode(["status" => "success"]);
  } else {
    echo json_encode([
      "status" => "error",
      "message" => "Gagal menyimpan data: " . mysqli_error($koneksi)
    ]);
  }
} else {
  echo json_encode([
    "status" => "error",
    "message" => "Metode tidak valid."
  ]);
}
?>