<?php
include 'koneksi.php';

header('Content-Type: application/json');

$tgl = isset($_GET['tanggal']) ? mysqli_real_escape_string($koneksi, $_GET['tanggal']) : '';

$hasil = [];

if (!empty($tgl)) {
    $query = mysqli_query($koneksi, "SELECT jam, nama_yang_cuci FROM tb_booking WHERE tgl = '$tgl'");
    while ($row = mysqli_fetch_assoc($query)) {
        $jam = $row['jam'];
        $nama = $row['nama_yang_cuci'];

        if (!isset($hasil[$jam])) {
            $hasil[$jam] = [];
        }

        // Hindari duplikasi nama di satu jam
        if (!in_array($nama, $hasil[$jam])) {
            $hasil[$jam][] = $nama;
        }
    }
}

echo json_encode($hasil);
?>