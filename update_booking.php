<?php
include "koneksi.php";

// Ambil data dari form
$id_booking      = $_POST['id_booking'] ?? '';
$tgl             = $_POST['tgl'] ?? '';
$jam             = $_POST['jam'] ?? '';
$nama_yang_cuci  = $_POST['nama_yang_cuci'] ?? '';

// Validasi dasar
if (!$id_booking || !$tgl || !$jam || !$nama_yang_cuci) {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
    exit;
}

// Cek apakah pegawai yang sama sudah penuh pada jam & tanggal itu
$cek = mysqli_query($koneksi, "SELECT COUNT(*) as total 
    FROM tb_booking 
    WHERE tgl = '$tgl' AND jam = '$jam' AND nama_yang_cuci = '$nama_yang_cuci' 
    AND id_booking != '$id_booking'");

$data = mysqli_fetch_assoc($cek);
if ($data['total'] >= 1) {
    echo json_encode(["status" => "error", "message" => "Pegawai sudah penuh di jam tersebut!"]);
    exit;
}

// Cek apakah total booking di jam itu sudah 2 orang (maksimal)
$cek_total = mysqli_query($koneksi, "SELECT COUNT(*) as total 
    FROM tb_booking 
    WHERE tgl = '$tgl' AND jam = '$jam' 
    AND id_booking != '$id_booking'");

$total = mysqli_fetch_assoc($cek_total)['total'];
if ($total >= 2) {
    echo json_encode(["status" => "error", "message" => "Jam ini sudah penuh!"]);
    exit;
}

// Lakukan update
$update = mysqli_query($koneksi, "UPDATE tb_booking 
    SET tgl = '$tgl', jam = '$jam', nama_yang_cuci = '$nama_yang_cuci', status = 'Belum Dikonfirmasi' 
    WHERE id_booking = '$id_booking'");


if ($update) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan perubahan."]);
}
?>
