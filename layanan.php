<?php
include "koneksi.php";
$profil_query = mysqli_query($koneksi, "SELECT * FROM profil LIMIT 1");
$profil = mysqli_fetch_assoc($profil_query);
$alamat = $profil['alamat'];
$telepon = $profil['telepon'];


$isPromoGratis = isset($_GET['gratis']) ? $_GET['gratis'] : null;

$query = mysqli_query($koneksi, "SELECT * FROM tb_layanan");
while ($data = mysqli_fetch_array($query)) {
  $hargaAsli = $data['harga'];
  $diskonPersen = $data['diskon'];
  $hargaDiskon = $hargaAsli - ($hargaAsli * $diskonPersen / 100);

  // Ubah harga menjadi 0 jika nama_layanan mengandung kategori gratis
  if ($isPromoGratis && stripos($data['nama_layanan'], $isPromoGratis) !== false) {
    $hargaDiskon = 0;
    $diskonPersen = 100;
  }

  // Tampilkan atau proses data seperti biasa...
}

?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Doorsmeer Ade Sembiring</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .card img { height: 200px; object-fit: cover; }
    .card:hover { transform: scale(1.05); box-shadow: 0 8px 16px rgba(0,0,0,0.2); }
    footer { background-color: #072b51; color: white; padding: 20px 0; text-align: center; }
    .navbar-brand img { height: 40px; margin-right: 10px; }

    .harga-diskon {
      color: red;
      font-weight: bold;
    }
    .harga-asli {
      text-decoration: line-through;
      color: #888;
      margin-left: 5px;
    }
    .diskon-text {
      color: green;
      font-size: 0.9rem;
    }
    .modal-blur .modal-backdrop {
      backdrop-filter: blur(8px);
      background-color: rgba(0, 0, 0, 0.5);
    }
    .modal-detail .modal-dialog {
      max-width: 800px;
    }
    .modal-detail img {
      max-height: 300px;
      object-fit: cover;
      width: 100%;
    }
    .detail-button {
      background: none;
      border: none;
      color: blue;
      text-decoration: underline;
      padding: 0;
      cursor: pointer;
    }

    #jamPilihan button {
  width: 70px;
  height: 45px;
  border-radius: 10px;
  font-weight: bold;
  transition: 0.2s;
}

#jamPilihan button.active {
  background-color: #0d6efd;
  color: white;
  border-color: #0d6efd;
}

#jamPilihan button.disabled {
  background-color: #dcdcdc;
  color: #888;
  pointer-events: none;
  border-color: #ccc;
}


    @media (max-width: 768px) {
    .card img {
    height: 120px;
    width: 160px;
    margin-left: 10px;
    margin-top: 10px;
    object-fit: cover;
  }

  @media print {
  body * {
    visibility: hidden !important;
  }

  #strukBooking, #strukBooking * {
    visibility: visible !important;
  }

  #strukBooking {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
  }

  #strukButtons {
    display: none !important;
  }

  .card.shadow, .card.shadow * {
    box-shadow: none !important;
    border: none !important;
  }
}

  }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="php/images/logo doorsmeer.png" alt="Logo Doorsmeer AS" />
      <span>Doorsmeer AS</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="layanan.php">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="layanan_saya.php">Layanan Saya</a></li>
        <li class="nav-item"><a class="nav-link" href="login_chat.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link" href="kritiksaran.php">Kritik/Saran</a></li>
        <li class="nav-item"><a class="nav-link" href="daftar_akunpembeli.php">Daftar</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="pilihan_login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- Batas Navbar -->


<!-- Layanan -->
<section id="id_layanan" class="py-5 bg-light mt-5">
  <div class="container">
    <h2 class="text-center mb-5" data-aos="fade-up">Layanan Kami</h2>
    <div class="row">
      <?php 
      include 'koneksi.php';
      $query = mysqli_query($koneksi, "SELECT * FROM tb_layanan");
      while ($data = mysqli_fetch_array($query)) {
        $hargaAsli = $data['harga'];
        $diskonPersen = $data['diskon'];
        $hargaDiskon = $hargaAsli - ($hargaAsli * $diskonPersen / 100);

        // Jika promo gratis berlaku untuk kategori ini
  if ($isPromoGratis && stripos($data['nama_layanan'], $isPromoGratis) !== false) {
    $hargaDiskon = 0;
    $diskonPersen = 100;
  }
      ?>

      <div class="col-6 col-md-3 mb-3 px-1" data-aos="zoom-in">
        <div class="card h-100 shadow-sm">
          <img src="uploads/<?php echo htmlspecialchars($data['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($data['nama_layanan']); ?>">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title text-center"><?php echo htmlspecialchars($data['nama_layanan']); ?></h5>
            <p class="mb-1 text-center">
              <span class="harga-diskon">Rp <?php echo number_format($hargaDiskon, 2, ',', '.'); ?></span>
              <?php if ($hargaDiskon != $hargaAsli): ?>
                <span class="harga-asli">Rp <?php echo number_format($hargaAsli, 2, ',', '.'); ?></span>
              <?php endif; ?>
            </p>
            <p class="diskon-text text-center">
              <?php if ($diskonPersen == 100): ?>
                <span class="badge bg-success">Gratis Kupon!</span>
              <?php else: ?>
                Diskon: <?php echo htmlspecialchars($data['diskon']); ?>%
              <?php endif; ?>
            </p>

            <p class="text-center">
              <button class="detail-button" data-bs-toggle="modal" data-bs-target="#modalDetail"
                data-nama="<?php echo htmlspecialchars($data['nama_layanan']); ?>"
                data-gambar="uploads/<?php echo htmlspecialchars($data['gambar']); ?>"
                data-deskripsi="<?php echo htmlspecialchars($data['deskripsi']); ?>"
                data-harga="<?php echo number_format($hargaAsli, 2, ',', '.'); ?>"
                data-hargadiskon="<?php echo number_format($hargaDiskon, 2, ',', '.'); ?>"
                data-diskon="<?php echo $diskonPersen; ?>">
                Lihat Detail
              </button>
            </p>
            <button
              class="btn btn-primary mt-auto"
              data-bs-toggle="modal"
              data-bs-target="#formPilih"
              data-nama="<?php echo htmlspecialchars($data['nama_layanan']); ?>"
              data-deskripsi="<?php echo htmlspecialchars($data['deskripsi']); ?>"
              data-diskon="<?php echo htmlspecialchars($data['diskon']); ?>%"
              data-harga="Rp <?php echo number_format($hargaDiskon, 2, ',', '.'); ?>"
            >Pilih</button>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>
<!-- Batas Layanan -->

<!-- Form Detail Layanan/Modal Detail Layanan -->
<div class="modal fade modal-blur" id="modalDetail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-detail modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Layanan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <img id="detailGambar" src="" alt="Gambar Layanan" class="mb-3">
        <h4 id="detailNama"></h4>
        <p id="detailDeskripsi"></p>
        <p><strong>Harga Diskon:</strong> <span class="text-danger" id="detailHargaDiskon"></span></p>
        <p><strong>Harga Asli:</strong> <span class="text-muted text-decoration-line-through" id="detailHargaAsli"></span></p>
        <p><strong>Diskon:</strong> <span class="text-success" id="detailDiskon"></span>%</p>
      </div>
    </div>
  </div>
</div>
<!-- Batas Form Detail Layanan/Modal Detail Layanan -->


<!-- Form Booking Layanan/Modal Booking -->
<div class="modal fade" id="formPilih" tabindex="-1" aria-labelledby="formPilihLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="formPilihLabel">Booking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="formBooking">
          <h5 class="mb-3 text-center">🧍‍♂️ Data Anda</h5>
          <input type="text" class="form-control mb-2" id="nama_lengkap" placeholder="Nama Lengkap" required>
          <input type="text" class="form-control mb-2" id="no_handphone" placeholder="No. Handphone" required>
          <textarea class="form-control mb-2" id="alamat" placeholder="Alamat" required></textarea>
          <input type="text" class="form-control mb-2" id="no_barang" placeholder="No. Barang/Kendaraan" required>
          <input type="date" id="tgl" class="form-control mb-3" placeholder="dd-mm-yyyy" required>

          <h5 class="mb-3 text-center">🧽 Data Layanan</h5>
          <label class="form-label">Pilih Jam:</label>
          <div class="d-flex flex-wrap gap-2 mb-3" id="jamPilihan">
            <!-- Jam akan di-render dengan JavaScript -->
          </div>
          <input type="hidden" id="jam" name="jam" required>

          <!-- Hanya satu div ini yang digunakan -->
          <label class="form-label">Pilih Pegawai yang Mencuci:</label>
          <div class="d-flex gap-2 flex-wrap mb-3" id="pencuciPilihan"></div>
          <input type="hidden" id="nama_yang_cuci" name="nama_yang_cuci" required>

          <input type="text" class="form-control mb-2" id="nama_layanan" readonly>
          <input type="text" class="form-control mb-2" id="deskripsi" readonly>
          <input type="text" class="form-control mb-2" id="diskon" readonly>
          <input type="text" class="form-control mb-2" id="harga" readonly>
          <button type="submit" class="btn btn-primary w-100">Booking Sekarang</button>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Batas Form Booking Layanan/Modal Booking -->


<!-- Struk Booking -->
<div class="container my-5" id="strukBooking" style="display: none;">
  <div class="card shadow p-4" id="strukArea">
    <h4 class="text-center mb-4">🧾 Struk Booking Layanan</h4>
    <div class="row">
      <div class="col-md-6">
        <p><strong>Nama:</strong> <span id="struk_nama_lengkap"></span></p>
        <p><strong>No. HP:</strong> <span id="struk_no_handphone"></span></p>
        <p><strong>Alamat:</strong> <span id="struk_alamat"></span></p>
        <p><strong>No. Barang:</strong> <span id="struk_no_barang"></span></p>
        <p><strong>Tanggal Booking:</strong> <span id="struk_tgl"></span></p>
        <p><strong>Jam:</strong> <span id="struk_jam"></span></p>
        <p><strong>Karyawan:</strong> <span id="struk_nama_yang_cuci"></span></p>
      </div>
      <div class="col-md-6">
        <p><strong>Layanan:</strong> <span id="struk_nama_layanan"></span></p>
        <p><strong>Deskripsi:</strong> <span id="struk_deskripsi"></span></p>
        <p><strong>Diskon:</strong> <span id="struk_diskon"></span></p>
        <p><strong>Harga:</strong> <span id="struk_harga"></span></p>
      </div>
    </div>
    <div class="text-center mt-4" id="strukButtons">
      <button class="btn btn-secondary me-2" onclick="cetakStruk()">🖨️ Cetak</button>
      <button class="btn btn-success" onclick="downloadStruk()">⬇️ Download PDF</button>
      <!-- <button class="btn btn-success" onclick="downloadKupon()">⬇️ Kupon</button> -->
    </div>
  </div>
</div>
<!-- Batas Struk Booking -->


<!-- Kupon PDF -->
<div id="kuponArea" style="display: none; font-family: Arial, sans-serif; max-width: 380px; padding: 20px; text-align: center; border: 2px dashed #000; border-radius: 10px;">
  <img src="php/images/logo doorsmeer.png" alt="Logo Doorsmeer" style="width: 80px; margin-bottom: 10px;">
  <h4 style="margin: 5px 0;">KUPON</h4>
  <p style="margin: 0;">"DOORSMEER ADE SEMBIRING"</p>
  <hr style="margin: 10px 0;">
  <p style="margin: 0;"><?php echo $alamat; ?></p>
  <p style="margin: 0;">HP. <?php echo $telepon; ?></p>
  <hr style="margin: 10px 0;">
  <p style="margin: 5px 0;"><strong>Nama:</strong> <span id="kupon_nama"></span></p>
  <p style="margin: 5px 0;"><strong>Layanan:</strong> <span id="kupon_layanan"></span></p>
  <p style="margin: 5px 0;"><strong>Tanggal:</strong> <span id="kupon_tanggal"></span></p>
  <hr style="margin: 10px 0;">
  <p style="margin: 5px 0; font-weight: bold;">KUMPULKAN KUPON SESUAI DENGAN JENIS KENDARAAN ANDA</p>
  <p style="margin: 5px 0;">DAPATKAN GRATIS 1x LAYANAN DOORSMEER</p>
</div>
<!-- Batas Kupon PDF -->


<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>



<script>
  AOS.init();

  // Modal Detail
  const modalDetail = document.getElementById('modalDetail');
  modalDetail.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;

    document.getElementById('detailNama').innerText = button.getAttribute('data-nama');
    document.getElementById('detailDeskripsi').innerText = button.getAttribute('data-deskripsi');
    document.getElementById('detailHargaAsli').innerText = 'Rp ' + button.getAttribute('data-harga');
    document.getElementById('detailHargaDiskon').innerText = 'Rp ' + button.getAttribute('data-hargadiskon');
    document.getElementById('detailDiskon').innerText = button.getAttribute('data-diskon');
    document.getElementById('detailGambar').src = button.getAttribute('data-gambar');
  });

  // Modal Pilih
  const formPilihModal = document.getElementById('formPilih');
  formPilihModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    document.getElementById('nama_layanan').value = button.getAttribute('data-nama');
    document.getElementById('deskripsi').value = button.getAttribute('data-deskripsi');
    document.getElementById('diskon').value = button.getAttribute('data-diskon');
    document.getElementById('harga').value = button.getAttribute('data-harga');
  });

  // Cetak & Download
  function cetakStruk() {
    window.print();
  }

  function downloadStruk() {
  const element = document.getElementById("strukArea");
  const buttons = document.getElementById("strukButtons");
  const opt = {
    margin:       0.5,
    filename:     'Struk_Booking.pdf',
    image:        { type: 'jpeg', quality: 0.98 },
    html2canvas:  { scale: 2 },
    jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
  };

  // Tampilkan struk, sembunyikan tombol
  document.getElementById("strukBooking").style.display = "block";
  buttons.style.display = "none";

  html2pdf().set(opt).from(element).save().then(() => {
    // Tampilkan kembali tombol setelah unduh
    buttons.style.display = "block";
  }).catch(error => {
    console.error("Terjadi kesalahan saat mengunduh struk:", error);
    alert("Gagal mengunduh struk. Silakan coba lagi.");
    buttons.style.display = "block"; // tampilkan kembali jika gagal
  });
}



  // Submit Booking
  document.getElementById("formBooking").addEventListener("submit", async function (e) {
    e.preventDefault();

    const getVal = id => document.getElementById(id).value.trim();
    const fields = ["nama_lengkap", "no_handphone", "alamat", "no_barang", "tgl", "jam", "nama_yang_cuci"];


    for (let f of fields) {
      if (!getVal(f)) {
        alert("Silakan lengkapi semua data!");
        return;
      }
    }

    const data = {
  nama_lengkap: getVal("nama_lengkap"),
  no_handphone: getVal("no_handphone"),
  alamat: getVal("alamat"),
  no_barang: getVal("no_barang"),
  tgl: getVal("tgl"),
  jam: getVal("jam"),
  nama_yang_cuci: getVal("nama_yang_cuci"),
  nama_layanan: getVal("nama_layanan"),
  deskripsi: getVal("deskripsi"),
  diskon: getVal("diskon"),
  harga: getVal("harga")
};


    try {
      const response = await fetch("insert_booking.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams(data)
      });

      const result = await response.json();

      if (result.status === "success") {
        // Tutup modal
        const modalEl = bootstrap.Modal.getInstance(document.getElementById("formPilih"));
        modalEl.hide();

        // Reset form
        document.getElementById("formBooking").reset();

        // Tampilkan struk
        document.getElementById("struk_nama_lengkap").innerText = data.nama_lengkap;
        document.getElementById("struk_no_handphone").innerText = data.no_handphone;
        document.getElementById("struk_alamat").innerText = data.alamat;
        document.getElementById("struk_no_barang").innerText = data.no_barang;
        document.getElementById("struk_tgl").innerText = data.tgl;
        document.getElementById("struk_jam").innerText = data.jam;
        document.getElementById("struk_nama_yang_cuci").innerText = data.nama_yang_cuci;
        document.getElementById("struk_nama_layanan").innerText = data.nama_layanan;
        document.getElementById("struk_deskripsi").innerText = data.deskripsi;
        document.getElementById("struk_diskon").innerText = data.diskon;
        document.getElementById("struk_harga").innerText = data.harga;

        document.getElementById("strukBooking").style.display = "block";
        window.scrollTo({ top: document.getElementById("strukBooking").offsetTop, behavior: "smooth" });
      } else {
        alert("Gagal menyimpan data booking. Coba lagi.");
      }
    } catch (error) {
      console.error("Error:", error);
      alert("Terjadi kesalahan saat mengirim data.");
    }
  });
</script>

<script>
function downloadKupon() {
  // Isi data dari struk ke kupon
  document.getElementById('kupon_nama').innerText = document.getElementById('struk_nama_lengkap').innerText;
  document.getElementById('kupon_layanan').innerText = document.getElementById('struk_nama_layanan').innerText;
  document.getElementById('kupon_tanggal').innerText = document.getElementById('struk_tgl').innerText;

  const kuponElement = document.getElementById("kuponArea");
  kuponElement.style.display = "block";

  const opt = {
    margin: 0.2,
    filename: 'Kupon_Layanan_Doorsmeer.pdf',
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: { scale: 2 },
    jsPDF: { unit: 'in', format: [4, 6], orientation: 'portrait' } // kupon kecil
  };

  html2pdf().set(opt).from(kuponElement).save().then(() => {
    kuponElement.style.display = "none";
  });
}
</script>


<script>
const semuaJam = ["08:00", "09:00", "10:00", "11:00", "13:00", "14:00", "15:00", "16:00", "17:00"];
const semuaPencuci = ["Hasbi", "Fahri"];
let dataTerisi = {};
let jamDipilih = '';
let pencuciDipilih = '';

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

// Render pilihan jam
async function renderPilihanJam(tanggal) {
  dataTerisi = await ambilDataTerisi(tanggal);
  const containerJam = document.getElementById("jamPilihan");
  containerJam.innerHTML = "";

  semuaJam.forEach(jam => {
    const btn = document.createElement("button");
    btn.setAttribute("type", "button"); // Tambahkan ini
    const terisiCount = dataTerisi[jam]?.length || 0;
    const penuh = terisiCount >= 2;

    btn.className = "btn btn-sm rounded-pill " + (penuh ? "btn-secondary disabled" : "btn-outline-primary");
    btn.innerText = jam;

    btn.onclick = () => {
      if (btn.classList.contains("disabled")) return;
      document.querySelectorAll("#jamPilihan button").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      jamDipilih = jam;
      document.getElementById("jam").value = jam;
      renderPencuci(jam);
    };

    containerJam.appendChild(btn);
  });
}

// Render pilihan pegawai
function renderPencuci(jam) {
  const container = document.getElementById("pencuciPilihan");
  container.innerHTML = "";
  const sudahTerisi = dataTerisi[jam] || [];

  semuaPencuci.forEach(nama => {
    const btn = document.createElement("button");
    btn.setAttribute("type", "button"); // Tambahkan ini
    const isTerisi = sudahTerisi.includes(nama);
    btn.className = "btn btn-sm rounded-pill " + (isTerisi ? "btn-secondary disabled" : "btn-outline-success");
    btn.innerText = nama;

    btn.onclick = () => {
      if (btn.classList.contains("disabled")) return;
      document.querySelectorAll("#pencuciPilihan button").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      pencuciDipilih = nama;
      document.getElementById("nama_yang_cuci").value = nama;
    };

    container.appendChild(btn);
  });
}

// Trigger saat tanggal dipilih
document.getElementById("tgl").addEventListener("change", function () {
  const tgl = this.value;
  if (tgl) renderPilihanJam(tgl);
});
</script>




<!-- Footer -->
<footer>
  <div class="container">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Doorsmeer Ade Sembiring</p>
  </div>
</footer>

</body>
</html>