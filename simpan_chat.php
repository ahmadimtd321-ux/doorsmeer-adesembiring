<?php
include 'koneksi.php';

$id_konsumen = $_POST['id_konsumen'];
$pengirim = $_POST['pengirim'];
$pesan = htmlspecialchars($_POST['pesan']);

mysqli_query($koneksi, "INSERT INTO tb_chat (pengirim, id_konsumen, pesan) VALUES ('$pengirim', '$id_konsumen', '$pesan')");
