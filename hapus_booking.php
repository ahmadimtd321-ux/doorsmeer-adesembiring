<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Jalankan query untuk menghapus data booking
    $hapus = mysqli_query($koneksi, "DELETE FROM tb_booking WHERE id_booking = '$id'");

    if ($hapus) {
        echo "<script>
                alert('Data booking berhasil dihapus.');
                window.location.href = 'dashboard_booking.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data booking.');
                window.location.href = 'dashboard_booking.php';
              </script>";
    }
} else {
    // Jika tidak ada ID, redirect balik
    echo "<script>
            alert('ID booking tidak ditemukan.');
            window.location.href = 'dashboard_booking.php';
          </script>";
}
?>
