<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "doorsmeer";

// Membuat koneksi
$koneksi = new mysqli($host, $user, $password, $database);

// Memeriksa koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
