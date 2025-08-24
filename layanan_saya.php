<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama_lengkap'])) {
    echo "<script> window.location.href='login_pembeli.php';</script>";
    exit;
}

$nama_pemesan = $_SESSION['nama_lengkap'];
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Layanan Saya - Doorsmeer Ade Sembiring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#"><img src="php/images/logo doorsmeer.png" style="height:40px;"> Doorsmeer AS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="layanan.php">Layanan</a></li>
        <li class="nav-item"><a class="nav-link active" href="layanan_saya.php">Layanan Saya</a></li>
        <li class="nav-item"><a class="nav-link" href="login_chat.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link" href="kritiksaran.php">Kritik/Saran</a></li>
        <li class="nav-item"><a class="nav-link" href="daftar_akunpembeli.php">Daftar</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="pilihan_login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- Batas Navbar -->

<!-- Daftar Pesanan -->
<section class="py-5 mt-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4" data-aos="fade-up">Layanan Saya</h2>
    <h5 class="text-center mb-3" data-aos="fade-up">Riwayat Kupon Berdasarkan Kategori</h5>
      <div class="row g-4 mb-5">
        <?php
        // Ambil semua kategori dari tb_informasi
        $sql_kategori = "SELECT * FROM tb_informasi";
        $result_kategori = mysqli_query($koneksi, $sql_kategori);

        while ($row = mysqli_fetch_assoc($result_kategori)):
            $kategori = $row['kategori'];
            $syarat = (int)$row['syarat_cuci_gratis'];

            // Hitung total booking user untuk kategori ini
            $sql_total = "SELECT COUNT(*) AS total_booking 
                          FROM tb_booking 
                          WHERE nama_lengkap = '$nama_pemesan' 
                          AND nama_layanan LIKE '%$kategori%'";
            $result_total = mysqli_query($koneksi, $sql_total);
            $data_total = mysqli_fetch_assoc($result_total);
            $jumlah = (int)$data_total['total_booking'];

            $kupon = ($syarat > 0) ? floor($jumlah / $syarat) : 0;
        ?>
          <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="card h-100 shadow border-0 rounded-4">
              <div class="card-body p-4">
                <h5 class="card-title text-primary mb-2"><?= htmlspecialchars($kategori); ?></h5>
                <p class="mb-1">Total Cuci: <strong><?= $jumlah; ?>x</strong></p>
                <p class="mb-1">Syarat Gratis: <strong><?= $syarat > 0 ? $syarat . 'x' : 'Belum ditentukan' ?></strong></p>
                <?php if ($syarat > 0): ?>
                    <?php if (
                      $kupon > 0 &&
                      (stripos($kategori, 'mobil') !== false ||
                      stripos($kategori, 'motor') !== false ||
                      stripos($kategori, 'karpet') !== false)
                    )
                    : ?>
                      <div class="alert alert-success mt-3 p-2 text-center rounded-pill">
                        🎉 Anda mendapatkan <strong><?= $kupon; ?>x</strong> layanan 
                        <a href="layanan.php?gratis=<?= urlencode($kategori); ?>" class="text-decoration-underline fw-bold text-success">
                          GRATIS
                        </a>!
                      </div>
                    <?php elseif (
                      stripos($kategori, 'mobil') !== false ||
                      stripos($kategori, 'motor') !== false ||
                      stripos($kategori, 'karpet') !== false
                    ): ?>


                      <?php
                      // Tentukan ikon berdasarkan kategori
                      $icon = '🧼'; // default
                      if (stripos($kategori, 'mobil') !== false) {
                          $icon = '🚗';
                      } elseif (stripos($kategori, 'motor') !== false) {
                          $icon = '🏍️';
                      } elseif (stripos($kategori, 'karpet') !== false) {
                          $icon = '🧼';
                      }
                      ?>
                      <div class="alert alert-warning mt-3 p-2 text-center rounded-pill">
                        <?= $icon ?> Lakukan <strong><?= $syarat - ($jumlah % $syarat); ?></strong>x cuci lagi, dapat gratis!
                      </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-danger mt-3 p-2 text-center rounded-pill">
                      ⚠️ Syarat belum ditentukan admin.
                    </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>



    <div class="table-responsive">
      <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Nama Layanan</th>
            <th>No.Barang</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Karyawan</th>
            <th>Harga</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $query = mysqli_query($koneksi, "SELECT * FROM tb_booking WHERE nama_lengkap='$nama_pemesan' ORDER BY id_booking DESC");
          if (mysqli_num_rows($query) > 0) {
              while ($data = mysqli_fetch_assoc($query)) {
                  echo "<tr>";
                  echo "<td>{$no}</td>";
                  echo "<td>{$data['nama_layanan']}</td>";
                  echo "<td>{$data['no_barang']}</td>";
                  echo "<td>{$data['tgl']}</td>";
                  echo "<td>{$data['jam']}</td>";
                  echo "<td>{$data['nama_yang_cuci']}</td>";
                  echo "<td>Rp " . number_format($data['harga'], 0, ',', '.') . "</td>";
                  $status = $data['status'];
                  $id_booking = $data['id_booking'];
                  $tgl_booking = $data['tgl'];
                  $jam = $data['jam'];
                  $nama_cuci = $data['nama_yang_cuci'];

                  if ($status == 'Terkirim') {
                      echo "<td>
                          <div class='text-danger fw-bold'>
                              Waktu booking telah lewat!
                              <br>
                              <button 
                                class='btn btn-sm btn-warning mt-1' 
                                data-bs-toggle='modal' 
                                data-bs-target='#modalEditBooking'
                                data-id='{$id_booking}'
                                data-tgl='{$tgl_booking}'
                                data-jam='{$jam}'
                                data-nama='{$nama_cuci}'
                              >
                                Ubah
                              </button>
                              <a href='hapus_booking.php?id={$id_booking}' class='btn btn-sm btn-danger mt-1' onclick='return confirm(\"Yakin ingin membatalkan booking?\")'>Batal</a>
                          </div>
                      </td>";
                  } else {
                      echo "<td>{$status}</td>";
                  }

                  echo "</tr>";
                  $no++;
              }
          } else {
              echo "<tr><td colspan='8'>Belum Ada Layanan.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<!-- Batas Daftar Pesanan -->


<!-- Modal Edit Booking -->
<div class="modal fade" id="modalEditBooking" tabindex="-1" aria-labelledby="modalEditBookingLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formEditBooking">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditBookingLabel">✏️ Edit Booking</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit_id_booking" name="id_booking">
          
          <label for="edit_tgl" class="form-label">Pilih Tanggal:</label>
          <input type="date" id="edit_tgl" name="tgl" class="form-control mb-3" required>

          <label class="form-label">Pilih Jam:</label>
          <div class="d-flex flex-wrap gap-2 mb-3" id="edit_jamPilihan"></div>
          <input type="hidden" id="edit_jam" name="jam" required>

          <label class="form-label">Pilih Pegawai yang Mencuci:</label>
          <div class="d-flex gap-2 flex-wrap mb-3" id="edit_pencuciPilihan"></div>
          <input type="hidden" id="edit_nama_yang_cuci" name="nama_yang_cuci" required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>




<script>
  window.addEventListener("beforeunload", function () {
    navigator.sendBeacon("logout_pesanan.php");
  });
</script>



<script>
const semuaJam = ["08:00", "09:00", "10:00", "11:00", "13:00", "14:00", "15:00", "16:00", "17:00"];
const semuaPencuci = ["Hasbi", "Fahri"];
let dataTerisi = {};

// Ambil data booking dari server
async function ambilDataTerisi(tanggal) {
  try {
    const res = await fetch('cek_jam_terisi.php?tanggal=' + tanggal);
    return await res.json();
  } catch (error) {
    console.error("Gagal ambil data jam terisi:", error);
    return {};
  }
}

function renderJamEdit(tanggal, jamSekarang, namaSekarang) {
  const container = document.getElementById("edit_jamPilihan");
  container.innerHTML = "";

  semuaJam.forEach(jam => {
    const btn = document.createElement("button");
    btn.setAttribute("type", "button");
    btn.className = "btn btn-outline-primary btn-sm";
    btn.innerText = jam;

    btn.onclick = () => {
      document.querySelectorAll("#edit_jamPilihan button").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      document.getElementById("edit_jam").value = jam;
      renderPencuciEdit(jam, namaSekarang);
    };

    if (jam === jamSekarang) {
      btn.classList.add("active");
      document.getElementById("edit_jam").value = jam;
    }

    container.appendChild(btn);
  });
}

function renderPencuciEdit(jam, namaSekarang) {
  const container = document.getElementById("edit_pencuciPilihan");
  container.innerHTML = "";
  const sudahTerisi = dataTerisi[jam] || [];

  semuaPencuci.forEach(nama => {
    const btn = document.createElement("button");
    btn.setAttribute("type", "button");
    btn.className = "btn btn-outline-success btn-sm";
    btn.innerText = nama;

    btn.onclick = () => {
      document.querySelectorAll("#edit_pencuciPilihan button").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      document.getElementById("edit_nama_yang_cuci").value = nama;
    };

    if (nama === namaSekarang) {
      btn.classList.add("active");
      document.getElementById("edit_nama_yang_cuci").value = nama;
    }

    if (sudahTerisi.includes(nama) && nama !== namaSekarang) {
      btn.classList.add("disabled");
      btn.disabled = true;
    }

    container.appendChild(btn);
  });
}

// Saat modal edit dibuka
const modalEdit = document.getElementById("modalEditBooking");
modalEdit.addEventListener("show.bs.modal", async function (event) {
  const btn = event.relatedTarget;
  const id = btn.getAttribute("data-id");
  const tgl = btn.getAttribute("data-tgl");
  const jam = btn.getAttribute("data-jam");
  const nama = btn.getAttribute("data-nama");

  document.getElementById("edit_id_booking").value = id;
  document.getElementById("edit_tgl").value = tgl;

  dataTerisi = await ambilDataTerisi(tgl);
  renderJamEdit(tgl, jam, nama);
  renderPencuciEdit(jam, nama);
});

// Saat tanggal diubah manual
document.getElementById("edit_tgl").addEventListener("change", async function () {
  const tgl = this.value;
  if (tgl) {
    dataTerisi = await ambilDataTerisi(tgl);
    renderJamEdit(tgl, '', '');
  }
});
</script>


<script>
document.getElementById("formEditBooking").addEventListener("submit", async function (e) {
  e.preventDefault();

  const form = e.target;
  const data = new URLSearchParams(new FormData(form));

  try {
    const res = await fetch("update_booking.php", {
      method: "POST",
      body: data
    });

    const result = await res.json();

    if (result.status === "success") {
      alert("Booking berhasil diperbarui!");
      const modal = bootstrap.Modal.getInstance(document.getElementById("modalEditBooking"));
      modal.hide();
      location.reload(); // Reload halaman untuk menampilkan perubahan
    } else {
      alert(result.message || "Terjadi kesalahan saat menyimpan.");
    }
  } catch (err) {
    console.error(err);
    alert("Gagal mengirim data. Periksa koneksi Anda.");
  }
});
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>