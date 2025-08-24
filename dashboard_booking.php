<?php 
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: login_admin.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');

// Format tanggal hari ini
$tglhariIni = date('d-m-Y');

// Ambil data profil (jika ada)
$profil = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1"));

// Proses konfirmasi
if (isset($_GET['konfirmasi'])) {
    $id = $_GET['konfirmasi'];
    $update = mysqli_query($koneksi, "UPDATE tb_booking SET status='Diterima' WHERE id_booking='$id'");
    if ($update) {
        echo "<script>alert('Booking berhasil dikonfirmasi!'); window.location.href='dashboard_booking.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal mengkonfirmasi booking');</script>";
    }
}

// Proses kirim
if (isset($_GET['kirim'])) {
    $id = $_GET['kirim'];
    $update = mysqli_query($koneksi, "UPDATE tb_booking SET status='Terkirim' WHERE id_booking='$id'");
    if ($update) {
        echo "<script>alert('Informasi berhasil dikirim!'); window.location.href='dashboard_booking.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal mengirim informasi');</script>";
    }
}



$hariIni = date('Y-m-d');

// Hitung total booking hari ini
$qBookingHariIni = mysqli_query($koneksi, "SELECT COUNT(*) as total_booking FROM tb_booking WHERE DATE(tgl) = '$hariIni'");
$totalBooking = mysqli_fetch_assoc($qBookingHariIni)['total_booking'];

// Total pemasukan hari ini
$qPemasukanHariIni = mysqli_query($koneksi, "SELECT SUM(harga) as total_pemasukan FROM tb_booking WHERE DATE(tgl) = '$hariIni'");
$totalPemasukan = mysqli_fetch_assoc($qPemasukanHariIni)['total_pemasukan'] ?? 0;

// Layanan paling sering dibooking
$qLayananTerlaris = mysqli_query($koneksi, "
  SELECT nama_layanan, COUNT(*) as total
  FROM tb_booking
  WHERE nama_layanan IS NOT NULL AND nama_layanan != ''
  GROUP BY nama_layanan
  ORDER BY total DESC
  LIMIT 1
");


$layananFavorit = mysqli_fetch_assoc($qLayananTerlaris);
$layananFavoritDisplay = $layananFavorit 
  ? "{$layananFavorit['nama_layanan']} ({$layananFavorit['total']}x)" 
  : 'Tidak Ada Data';


// konsumenFavorit
  $qKonsumenFavorit = mysqli_query($koneksi, "
  SELECT nama_lengkap, COUNT(*) as total 
  FROM tb_booking 
  GROUP BY nama_lengkap 
  ORDER BY total DESC 
  LIMIT 1
");
$konsumenFavorit = mysqli_fetch_assoc($qKonsumenFavorit);
$konsumenFavoritDisplay = $konsumenFavorit 
  ? "{$konsumenFavorit['nama_lengkap']} ({$konsumenFavorit['total']}x)" 
  : 'Tidak Ada Data';



// Ambil data booking
$result = mysqli_query($koneksi, "SELECT * FROM tb_booking");

// Hitung jumlah transaksi dengan status "Belum Diproses"
$qBelumDiproses = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM tb_transaksi WHERE status = 'Belum Diproses' OR status IS NULL OR status = ''");
$jumlahBelumDiproses = mysqli_fetch_assoc($qBelumDiproses)['jumlah'];

// Hitung jumlah booking dengan status "Belum Dikonfirmasi"
$qBelumDikonfirmasi = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM tb_booking WHERE status IS NULL OR status = '' OR status = 'Belum Dikonfirmasi'");
$jumlahBelumDikonfirmasi = mysqli_fetch_assoc($qBelumDikonfirmasi)['jumlah'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Booking</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .navbar {
      min-height: 70px; /* Atur tinggi minimal jika diperlukan */
    }
    body { background-color: #f8f9fa; padding-top: 70px; font-size: 16px; }
    .search-box {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(10px);
      border-radius: 50px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }

    .search-box:focus-within {
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 8px 25px rgba(36, 37, 37, 0.5);
      transform: scale(1.02);
    }

    .search-box input::placeholder {
      color: #888;
      font-style: italic;
    }

    .search-icon {
      color: #5c6bc0;
      font-size: 1.2rem;
    }

    .search-input {
      background: transparent;
      border: none;
      box-shadow: none;
      padding-left: 0.5rem;
    }

    .search-input:focus {
      outline: none;
      box-shadow: none;
    }

    #modalPreviewCetak .modal-content {
      width: 794px;  /* 21cm */
      min-height: 1123px; /* 29.7cm */
      margin: auto;
      padding: 20px;
      background: white;
      font-size: 10pt;
    }

    table td {
      color: #000 !important;
    }


    @media print {
    .no-print { display: none !important; }
    .kop-surat {
      width: 100%;
      text-align: center;
      border-bottom: 3px double black;
      padding-bottom: 10px;
      margin-bottom: 20px;
      position: relative;
      height: 100px;
    }

    #printArea p {
      page-break-inside: avoid;
    }

    .kop-surat .text {
      width: 100%;
      padding: 0 80px; /* memberi ruang agar teks tidak menimpa logo */
    }

    .container {
      max-width: 100% !important;
      width: 100% !important;
      padding: 0 10px !important; /* agar tidak mentok 100% */
    }

    table {
      table-layout: fixed;
      width: 100% !important;
      border-collapse: collapse;
      border: 1px solid #000 !important;
      font-size: 9pt; /* Ukuran teks tabel diperbesar atau diperkecil di sini */
      left: -60px;
    }

    th, td {
      border: 1px solid #000 !important;
      padding: 4px;
      word-break: break-word;
    }

    tfoot th {
      font-weight: bold;
    }

    body {
      font-size: 10pt;
      padding: 0;
    }
  }
  </style>
  
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow no-print">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <span>Dashboard Doorsmeer AS</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_layanan.php">Layanan</a></li>
        <li class="nav-item position-relative">
          <a class="nav-link active" href="dashboard_booking.php">
            Booking
            <?php if ($jumlahBelumDikonfirmasi > 0): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger animate_animated animate_bounceIn badge-animated">
                <?= $jumlahBelumDikonfirmasi; ?>
              </span>
            <?php endif; ?>
          </a>
        </li>
        <li class="nav-item"><a class="nav-link" href="chat_admin.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_kritiksaran.php">Kritik/Saran</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_logincustomer.php">Konsumen</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_loginadmin.php">Admin</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- Batas Navbar -->


<!-- CARD INFORMASI (Updated UI) -->
<div class="container mb-4 mt-4 d-print-none">
  <div class="row g-4">
    <!-- Total Booking -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 animate_animated animate_fadeInLeft rounded-4 p-3 text-white" style="background: linear-gradient(135deg, #43cea2 0%,rgb(208, 93, 223) 100%);">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <div class="bg-white text-primary rounded-circle p-3 shadow-sm">
              <i class="bi bi-calendar-check fs-3"></i>
            </div>
          </div>
          <div>
            <h6>Total Booking Hari Ini</h6>
            <h4 class="fw-bold mb-0"><?= $totalBooking; ?> Booking</h4>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Pemasukan -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 animate_animated animate_fadeInUp rounded-4 p-3 text-white" style="background: linear-gradient(135deg, #43cea2 0%,rgb(208, 93, 223) 100%);">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <div class="bg-white text-success rounded-circle p-3 shadow-sm">
              <i class="bi bi-cash-coin fs-3"></i>
            </div>
          </div>
          <div>
            <h6 class="mb-1">Total Pemasukan Hari Ini</h6>
            <h4 class="fw-bold mb-0">Rp <?= number_format($totalPemasukan, 0, ',', '.'); ?></h4>
          </div>
        </div>
      </div>
    </div>

    <!-- Dropdown Statistik Filter -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 animate_animated animate_fadeInRight rounded-4 p-3 text-white" style="background: linear-gradient(135deg, #43cea2 0%,rgb(208, 93, 223) 100%);">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <div class="bg-white text-secondary rounded-circle p-3 shadow-sm">
              <i class="bi bi-funnel fs-3"></i>
            </div>
          </div>
          <div class="w-100">
            <h6 class="mb-2">Statistik</h6>
            <select id="filterStatistik" class="form-select">
              <option value="semua">Tampilkan Semua</option>
              <option value="layanan">Layanan Paling Diminati: <?= $layananFavoritDisplay; ?></option>
              <option value="konsumen">Konsumen Favorit: <?= $konsumenFavoritDisplay; ?></option>
            </select>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Pencarian berdasarkan tanggal -->
<div class="container mb-4 d-print-none">
  <div class="row justify-content-start">
    <div class="col-md-6 mt-3">
      <div class="input-group search-box px-3 py-2">
        <span class="input-group-text bg-transparent border-0">
          <i class="bi bi-search search-icon"></i>
        </span>
        <input type="text" id="cariTanggal" class="form-control search-input" placeholder="Cari tanggal... (dd-mm-yyyy)">
      </div>
    </div>
  </div>
</div>


<!-- Header Cetak -->
<div class="container">
  <div class="d-none d-print-block mb-4">
    <div class="kop-surat">
      <img src="uploads/<?= $profil['gambar']; ?>" alt="Gambar Profil" class="mb-4">
      <div class="text">
        <h3 class="fw-bold">LAPORAN DATA BOOKING</h3>
        <h4><?= strtoupper($profil['nama_perusahaan']); ?></h4>
        <p><?= $profil['alamat']; ?></p>
      </div>
    </div>
  </div>

    <!-- Tabel -->
      <div class="card-body table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>Nama Lengkap</th>
              <th>No. HP</th>
              <th>Alamat</th>
              <th>No. Kendaraan</th>
              <th>Tanggal Booking</th>
              <th>Karyawan</th>
              <th>Layanan</th>
              <th>Diskon</th>
              <th>Harga</th>
              <th class="no-print">Action</th>
            </tr>
          </thead>
          <tbody id="tbodyModal">
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
              $tgl = date('d-m-Y', strtotime($row['tgl']));
              $jam = date('H:i', strtotime($row['jam']));
              echo "<tr data-tanggal='$tgl'>
                <td>{$no}</td>
                <td>{$row['nama_lengkap']}</td>
                <td>{$row['no_handphone']}</td>
                <td>{$row['alamat']}</td>
                <td>{$row['no_barang']}</td>
                <td>{$tgl} <br><span class='text-muted' style='font-size: 12px;'>{$jam} WIB</span></td>
                <td>{$row['nama_yang_cuci']}</td>
                <td>{$row['nama_layanan']}</td>
                <td>" . rtrim(rtrim($row['diskon'], '0'), '.') . "%</td>
                <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                <td class='no-print'>";
                  if ($row['status'] != 'Diterima' && $row['status'] != 'Terkirim') {
                    echo "<a href='?konfirmasi={$row['id_booking']}' class='btn btn-success btn-sm mb-1' onclick='return confirm(\"Konfirmasi booking ini?\")'>Konfirmasi</a><br>";
                  }

                  // Jika sudah diterima, tampilkan tombol Kirim
                  if ($row['status'] == 'Diterima') {
                    echo "<a href='?kirim={$row['id_booking']}' class='btn btn-primary btn-sm mb-1' onclick='return confirm(\"Kirim informasi waktu booking lewat?\")'>Kirim</a><br>";
                  }
                  echo "<a href='hapus_booking.php?id={$row['id_booking']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus booking ini?\")'>Hapus</a>
                </td>
              </tr>";
              $no++;
            }
            ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="9" class="text-end">Total Keseluruhan:</th>
              <th id="totalHargaUtama">Rp 0</th>
              <th class="no-print"></th>
            </tr>
          </tfoot>
        </table>
      </div>

    <!-- Tanda Tangan Saat Cetak -->
    <div class="d-none d-print-block mt-5" style="width: 100%;">
      <div style="text-align: right;">
        <p>Kisaran, <?= $tglhariIni; ?></p>
        <p><strong>Pemilik Usaha</strong></p>
        <br><br><br>
        <p><strong><u>Ade Sembiring</u></strong></p>
      </div>
    </div>

    <!-- Tombol Cetak Buka Modal -->
    <div class="text-end mt-4 no-print">
    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPreviewCetak">
      <i class="bi bi-printer"></i> Buat Laporan
    </button>
  </div>
</div>


<!-- Modal Preview Cetak -->
<div class="modal fade" id="modalPreviewCetak" tabindex="-1" aria-labelledby="modalCetakLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1500px;">
    <div class="modal-content" style="background: #f9f9f9; border: none; width: 1400px; margin-top: -35px;">
      <div class="modal-body p-4" style="background: white; width: 794px; margin: auto; margin-top: 25px; margin-bottom: 40px;">
        <div id="printArea">

          <!-- Kop Surat -->
          <div class="text-center mb-4" style="border-bottom: 3px double black; padding-bottom: 1px; position: relative;">
            <img src="uploads/<?= $profil['gambar']; ?>" alt="Logo" style="position: absolute; left: -25px; top: 0; height: 95px;">
            <h3 class="fw-bold">LAPORAN DATA BOOKING</h3>
            <h4><?= strtoupper($profil['nama_perusahaan']); ?></h4>
            <p style="font-size: 10pt;"><?= $profil['alamat']; ?></p>
          </div>

          <!-- Tabel -->
          <div class="table-responsive">
            <table class="table table-bordered table-sm text-center align-middle" style="font-size: 10pt;">
              <thead class="table-light">
                <tr>
                  <th>No</th>
                  <th>Nama Lengkap</th>
                  <th>No. HP</th>
                  <th>Alamat</th>
                  <th>No. Kendaraan</th>
                  <th>Tanggal Booking</th>
                  <th>Pegawai</th>
                  <th>Layanan</th>
                  <th>Diskon</th>
                  <th>Harga</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                $totalCetak = 0;
                mysqli_data_seek($result, 0); // reset pointer
                while ($row = mysqli_fetch_assoc($result)) {
                  $tgl = date('d-m-Y', strtotime($row['tgl']));
                  $harga = (int) $row['harga'];
                  $totalCetak += $harga;
                  echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['nama_lengkap']}</td>
                    <td>{$row['no_handphone']}</td>
                    <td>{$row['alamat']}</td>
                    <td>{$row['no_barang']}</td>
                    <td>{$tgl}<br><span style='font-size:9pt;'>{$jam} WIB</span></td>
                    <td>{$row['nama_yang_cuci']}</td>
                    <td>{$row['nama_layanan']}</td>
                    <td>" . rtrim(rtrim($row['diskon'], '0'), '.') . "%</td>
                    <td>Rp " . number_format($harga, 0, ',', '.') . "</td>
                  </tr>";
                  $no++;
                }
                ?>
              </tbody>
              <tfoot>
                <tr>
                  <th colspan="9" class="text-end">Total Keseluruhan:</th>
                  <th id="totalHargaModal">Rp <?= number_format($totalCetak, 0, ',', '.'); ?></th>
                </tr>
              </tfoot>
            </table>
          </div>

          <!-- Tanda Tangan -->
          <div class="text-end mt-5" style="font-size: 10pt;">
            <p>Kisaran, <?= $tglhariIni; ?></p>
            <p><strong>Pemilik Usaha</strong></p>
            <br><br>
            <p><strong><u>Ade Sembiring</u></strong></p>
          </div>

        </div>
      </div>
      <div class="modal-footer d-flex justify-content-right" style="background: #f1f1f1;">
        <div>
          <button class="btn btn-success" onclick="downloadPDF()">
            <i class="bi bi-download"></i> Download PDF
          </button>
          <button class="btn btn-primary" onclick="printDiv()">
            <i class="bi bi-printer-fill"></i> Cetak Sekarang
          </button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </div>
  </div>
</div>



<!-- Bootstrap -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fungsi: Format angka ke format Rupiah
function formatRupiah(angka) {
  return 'Rp ' + angka.toLocaleString('id-ID');
}

// Fungsi utama: Hitung total berdasarkan baris yang tampil di #tbodyModal
function updateTotalHarga() {
  let total = 0;
  const rows = document.querySelectorAll('#tbodyModal tr');
  rows.forEach(row => {
    if (row.style.display !== 'none') {
      const hargaText = row.children[9].textContent.replace(/[^\d]/g, '');
      const harga = parseInt(hargaText || 0);
      total += harga;
    }
  });

  document.getElementById('totalHargaUtama').textContent = formatRupiah(total);
}

// Fungsi: Filter berdasarkan input tanggal (dd-mm-yyyy)
document.getElementById('cariTanggal').addEventListener('input', function () {
  const input = this.value.trim();
  const rows = document.querySelectorAll('#tbodyModal tr');

  rows.forEach(row => {
    const rowTanggal = row.getAttribute('data-tanggal');
    if (!input || rowTanggal === input) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });

  updateTotalHarga();
});

// Fungsi: Filter statistik layanan/konsumen favorit
document.getElementById('filterStatistik').addEventListener('change', function () {
  const selected = this.value;
  const rows = document.querySelectorAll('#tbodyModal tr');

  const layananFavorit = "<?= strtolower($layananFavorit['nama_layanan'] ?? ''); ?>";
  const konsumenFavorit = "<?= strtolower($konsumenFavorit['nama_lengkap'] ?? ''); ?>";

  rows.forEach(row => {
    const layanan = row.children[7].textContent.trim().toLowerCase();
    const nama = row.children[1].textContent.trim().toLowerCase();

    if (selected === 'semua') {
      row.style.display = '';
    } else if (selected === 'layanan') {
      row.style.display = layanan === layananFavorit ? '' : 'none';
    } else if (selected === 'konsumen') {
      row.style.display = nama === konsumenFavorit ? '' : 'none';
    }
  });

  updateTotalHarga();
});

// Saat tombol modal cetak diklik, ambil baris yang sedang tampil untuk dimasukkan ke modal
document.querySelector('[data-bs-target="#modalPreviewCetak"]').addEventListener('click', function () {
  const tbodyUtama = document.querySelector('#tbodyModal');
  const tbodyModal = document.querySelector('#modalPreviewCetak tbody');
  const totalEl = document.getElementById('totalHargaModal');

  tbodyModal.innerHTML = ''; // bersihkan tabel
  let totalHarga = 0;
  let no = 1;

  tbodyUtama.querySelectorAll('tr').forEach(row => {
    if (row.style.display !== 'none') {
      const cells = row.querySelectorAll('td');
      const harga = parseInt(cells[9].textContent.replace(/[^\d]/g, '')) || 0;
      totalHarga += harga;

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${no++}</td>
        <td>${cells[1].textContent}</td>
        <td>${cells[2].textContent}</td>
        <td>${cells[3].textContent}</td>
        <td>${cells[4].textContent}</td>
        <td>${cells[5].innerHTML}</td>
        <td>${cells[6].textContent}</td>
        <td>${cells[7].textContent}</td>
        <td>${cells[8].textContent}</td>
        <td>${cells[9].textContent}</td>
      `;
      tbodyModal.appendChild(tr);
    }
  });

  totalEl.textContent = formatRupiah(totalHarga);
});

// Fungsi cetak
function printDiv() {
  const content = document.getElementById("printArea").innerHTML;
  const original = document.body.innerHTML;

  document.body.innerHTML = content;
  window.print();
  document.body.innerHTML = original;
  location.reload();
}

// Fungsi download PDF
function downloadPDF() {
  const element = document.getElementById("printArea");

  // Kloning area print agar bisa diberi style khusus PDF
  const clone = element.cloneNode(true);

  // Tambahkan inline style dari CSS cetak agar identik
  const style = `
    <style>
      .no-print { display: none !important; }
      .kop-surat {
        width: 100%;
        text-align: center;
        border-bottom: 3px double black;
        padding-bottom: 10px;
        margin-bottom: 20px;
        position: relative;
        height: 100px;
      }
      #printArea p {
        page-break-inside: avoid;
      }
      .kop-surat .text {
        width: 80%;
        padding: 0 80px;
      }
      .container {
        max-width: 100% !important;
        width: 100% !important;
        padding: 0 10px !important;
      }
      table {
        table-layout: fixed;
        width: 100% !important;
        border-collapse: collapse;
        border: 1px solid #000 !important;
        font-size: 9pt;
        left: -60px;
      }
      th, td {
        border: 1px solid #000 !important;
        padding: 4px;
        word-break: break-word;
        color: #000 !important;
      }
      tfoot th {
        font-weight: bold;
      }
      body {
        font-size: 8pt;
        padding: 0;
        background: #fff;
      }
    </style>
  `;

  // Bungkus dengan template agar html2pdf membaca style
  const pdfContent = document.createElement('div');
  pdfContent.innerHTML = style + clone.innerHTML;

  const opt = {
    margin: 0.1,
    filename: 'laporan-booking-<?= date("d-m-Y") ?>.pdf',
    image: { type: 'jpeg', quality: 1 },
    html2canvas: { scale: 3, useCORS: true, letterRendering: true },
    jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' },
    pagebreak: { mode: ['css', 'legacy'] }
  };

  html2pdf().set(opt).from(pdfContent).save();
}


// Panggil saat halaman selesai dimuat
window.addEventListener('DOMContentLoaded', () => {
  updateTotalHarga();
});
</script>





</body>
</html>