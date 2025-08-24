<?php
include 'koneksi.php';

$id_konsumen = $_GET['id_konsumen'];

$query = mysqli_query($koneksi, "SELECT * FROM tb_chat WHERE id_konsumen='$id_konsumen' ORDER BY waktu ASC");

$tanggal_sebelumnya = '';

while ($row = mysqli_fetch_assoc($query)) {
    $tanggal = date('Y-m-d', strtotime($row['waktu']));
    $jam     = date('H:i', strtotime($row['waktu']));
    $class   = ($row['pengirim'] == 'admin') ? 'admin' : 'konsumen';

// Tampilkan tanggal hanya jika berbeda dari sebelumnya
    if ($tanggal != $tanggal_sebelumnya) {
        $tanggal_format = date('d M Y', strtotime($tanggal));
        echo "<div class='tanggal-badge'><span class='badge bg-secondary'>$tanggal_format</span></div>";
        $tanggal_sebelumnya = $tanggal;
    }

    echo "<div class='message $class'>{$row['pesan']}<br><small><i>$jam</i></small></div>";
}
?>
