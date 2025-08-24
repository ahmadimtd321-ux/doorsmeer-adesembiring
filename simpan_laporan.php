<?php
include 'koneksi.php';

$periode = $_POST['periode'] ?? '';
$jenis = $_POST['jenis'] ?? '';
$total = $_POST['total_pemasukan'] ?? 0;
$jumlah = $_POST['total_transaksi'] ?? 0;

if (!$periode || !$jenis) {
  die("Data tidak lengkap!");
}

list($tanggalAwal, $tanggalAkhir) = explode(' s/d ', $periode);

// Ambil produk terlaris
$qProduk = mysqli_query($koneksi, "
  SELECT nama_produk, SUM(jumlah) AS total_jumlah 
  FROM tb_transaksi 
  WHERE DATE(tanggal) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
  GROUP BY nama_produk 
  ORDER BY total_jumlah DESC 
  LIMIT 1
");
$produk = mysqli_fetch_assoc($qProduk);
$produk_terlaris = $produk['nama_produk'] ?? '-';
$total_produk = $produk['total_jumlah'] ?? 0;

// Ambil konsumen terbaik
$qKonsumen = mysqli_query($koneksi, "
  SELECT nama_lengkap, COUNT(*) AS total_transaksi 
  FROM tb_transaksi 
  WHERE DATE(tanggal) BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
  GROUP BY nama_lengkap 
  ORDER BY total_transaksi DESC 
  LIMIT 1
");
$konsumen = mysqli_fetch_assoc($qKonsumen);
$konsumen_terbaik = $konsumen['nama_lengkap'] ?? '-';
$total_konsumen = $konsumen['total_transaksi'] ?? 0;

// Simpan ke database
mysqli_query($koneksi, "
  INSERT INTO tb_laporan (
    periode, jenis_laporan, total_transaksi, total_pemasukan,
    produk_terlaris, total_produk_terjual,
    konsumen_terbaik, jumlah_transaksi_konsumen
  ) VALUES (
    '$periode', '$jenis', '$jumlah', '$total',
    '$produk_terlaris', '$total_produk',
    '$konsumen_terbaik', '$total_konsumen'
  )
");

header("Location: dashboard_transaksiowner.php");
exit;
?>
