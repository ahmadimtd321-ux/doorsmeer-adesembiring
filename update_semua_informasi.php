<?php
include 'koneksi.php';

if (isset($_POST['id'])) {
  $id = $_POST['id'];
  $kategori = $_POST['kategori'];
  $isi = $_POST['isi'];

  for ($i = 0; $i < count($id); $i++) {
    $id_ = mysqli_real_escape_string($koneksi, $id[$i]);
    $kat = mysqli_real_escape_string($koneksi, $kategori[$i]);
    $isian = mysqli_real_escape_string($koneksi, $isi[$i]);

    mysqli_query($koneksi, "UPDATE tb_informasi SET kategori='$kat', isi='$isian' WHERE id='$id_'");
  }

  echo "<script>alert('Semua data berhasil diperbarui'); window.location.href='dashboard.php';</script>";
}
?>
