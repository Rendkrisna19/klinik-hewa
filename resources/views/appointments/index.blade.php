<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Monsabel Pets Clinic • Antrian</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #e3f2fd 0%, #f8fbff 50%, #ffffff 100%);
      margin: 0;
    }

    /* === Top Info Bar === */
    .top-bar {
      background: linear-gradient(to right, #b3e5fc, #e1f5fe);
      color: #01579b;
      font-size: 0.8rem;
      padding: 6px 0;
    }
    .top-bar a {
      color: #0277bd;
      text-decoration: none;
    }
    .top-bar i {
      color: #0288d1;
      margin-right: 4px;
    }
    .top-bar span {
      margin-right: 10px;
      white-space: nowrap;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(to right, #81d4fa, #4fc3f7);
      padding: 15px 0;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .navbar-brand img {
      height: 55px;
      margin-right: 10px;
    }
    .navbar-nav a {
      color: #0d47a1 !important;
      font-weight: 500;
      margin: 0 12px;
      transition: color 0.3s;
    }
    .navbar-nav a:hover {
      color: #1565c0 !important;
    }
    .btn-janji {
      background: linear-gradient(to right, #64b5f6, #42a5f5);
      color: #fff;
      font-weight: 600;
      border-radius: 8px;
      transition: background 0.3s;
    }
    .btn-janji:hover {
      background: linear-gradient(to right, #1e88e5, #1976d2);
    }

    /* Hero Slider */
    .hero-slide {
      position: relative;
      height: 85vh;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      display: flex;
      align-items: center;
      justify-content: end;
      padding-right: 5%;
      filter: brightness(1.05) contrast(1.1);
    }
    .hero-slide::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to right, rgba(0,0,0,0.3), rgba(0,0,0,0.1));
    }
    .hero-content {
      position: relative;
      max-width: 600px;
      z-index: 2;
    }

    /* Tentang Klinik */
    #tentang {
      background-color: #f0f9ff;
      padding-top: 70px;
      padding-bottom: 70px;
    }

    #tentang .row {
      align-items: center;
      justify-content: center;
    }

    #tentang .col-md-6:first-child {
      text-align: right;
      padding-right: 30px;
    }

    #tentang img {
      width: 95%;
      border-radius: 18px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    #tentang img:hover {
      transform: scale(1.03);
      box-shadow: 0 10px 20px rgba(0,0,0,0.25);
    }

    #tentang .col-md-6:last-child {
      padding-left: 10px; /* jarak antara gambar dan teks */
    }

    #tentang h5 {
      color: #1565c0;
      font-weight: 600;
      margin-bottom: 5px;
    }

    #tentang h2 {
      color: #0d47a1;
      font-weight: 700;
      font-size: 2rem;
      margin-bottom: 12px;
    }

    #tentang p {
      color: #333;
      line-height: 1.7;
      margin-bottom: 10px;
    }

    #tentang a.btn {
      margin-top: 12px;
      background-color: #1565c0;
      border: none;
      transition: 0.3s;
    }

    #tentang a.btn:hover {
      background-color: #0d47a1;
      transform: scale(1.03);
    }

    /* Layanan */
    #layanan {
      background-color: #e3f2fd;
    }
    .service-card {
      border: none;
      border-radius: 15px;
      padding: 25px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .service-card i {
      font-size: 2.5rem;
      color: #42a5f5;
      margin-bottom: 15px;
    }

    /* Footer */
    footer {
      background: linear-gradient(to right, #90caf9, #64b5f6);
      color: #0d47a1;
      text-align: center;
      padding: 20px;
      font-size: 0.95rem;
      font-weight: 500;
      margin-top: 50px;
    }

    /* Responsif */
    @media (max-width: 768px) {
      #tentang .col-md-6:first-child {
        text-align: center;
        padding-right: 0;
      }
      #tentang .col-md-6:last-child {
        padding-left: 0;
        margin-top: 25px;
        text-align: center;
      }
    }
  </style>
</head>
<body>

<!-- Top Info Bar -->
<div class="top-bar">
  <div class="container d-flex justify-content-between flex-wrap align-items-center">
    <div>
      <span><i class="bi bi-telephone-fill"></i>0813-6117-5932</span>
      <span><i class="bi bi-geo-alt-fill"></i> Cabang 1: Jl. Karya Rakyat No. 46</span>
      <span><i class="bi bi-geo-alt-fill"></i> Cabang 2: Jl. Marelan VII Pasar I Tengah No. 75</span>
    </div>
    <div>
      <a href="https://www.facebook.com/share/1FWr4E6UTm/" target="_blank">
    <i class="bi bi-facebook me-2"></i>
</a>
      <a href="https://www.instagram.com/monsabelpetsclinic?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank">
    <i class="bi bi-instagram me-2"></i>
</a>
    </div>
  </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="/images/logo-monsabel1.png" alt="Logo Monsabel Pets Clinic">
      <strong style="color:#0d47a1;">Monsabel Pets Clinic</strong>
    </a>

      <!-- Tombol hamburger -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

     <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="#tentang" class="nav-link">Tentang Kami</a></li>
        <li class="nav-item"><a href="#layanan" class="nav-link">Layanan</a></li>
        <li class="nav-item"><a href="{{ url('/artikel') }}" class="nav-link">Artikel</a></li>
        <!-- Hubungi (tanpa kotak) -->
        <li class="nav-item">
          <a href="{{ route('kontak') }}" class="nav-link">Hubungi</a>
        </li>

        <!-- Buat Janji (tanpa kotak) -->
        <li class="nav-item">
          <a href="{{ url('/janji') }}" class="nav-link">Buat Janji</a>
        </li>

        <!-- Logout (dengan kotak kecil) -->
        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
          <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm px-3 py-1">
              Logout
            </button>
          </form>
        </li>

    </div>
  </div>
</nav>


<script>
document.getElementById('tambahHewan').addEventListener('click', function() {
  const container = document.getElementById('hewanTambahan');
  const row = document.createElement('div');
  row.classList.add('row', 'mb-3');
  row.innerHTML = `
    <div class="col-md-4">
      <input type="text" class="form-control" name="nama_hewan[]" placeholder="Nama Hewan" required>
    </div>
    <div class="col-md-4">
      <input type="text" class="form-control" name="jenis_hewan[]" placeholder="Jenis Hewan" required>
    </div>
    <div class="col-md-4">
      <select class="form-select" name="pasien_baru[]">
        <option>Ya</option>
        <option>Tidak</option>
      </select>
    </div>
  `;
  container.appendChild(row);
});
</script>
<!-- HERO SLIDER -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <div class="hero-slide" style="background-image: url('/images/hero-clinic1.jpg');">
        <div class="hero-content text-end text-white">
          <h5 class="text-danger fw-semibold mb-2">Berpengalaman</h5>
          <p>Monsabel Vetcare hadir untuk memberikan layanan terbaik bagi hewan peliharaan Anda selama lebih dari 15 tahun.</p>
          <a href="#layanan" class="btn btn-warning px-4 py-2 fw-semibold">FASILITAS DAN LAYANAN</a>
        </div>
      </div>
    </div>

    <div class="carousel-item">
      <div class="hero-slide" style="background-image: url('/images/hero-clinic2.jpg');">
        <div class="hero-content text-end text-white">
          <h5 class="text-danger fw-semibold mb-2">Perawatan Profesional</h5>
          <h1 class="fw-bold display-5 text-warning">Dokter Hewan Terbaik</h1>
          <p>Tim dokter kami berdedikasi tinggi dan berpengalaman dalam menangani berbagai jenis hewan kesayangan Anda.</p>
          <a href="#layanan" class="btn btn-warning px-4 py-2 fw-semibold">FASILITAS DAN LAYANAN</a>
        </div>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Tentang Klinik -->
<section id="tentang">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <img src="/images/klinik-building.jpg" alt="Gedung Monsabel Pets Clinic" class="img-fluid">
      </div>
      <div class="col-md-6">
        <h5>Selamat Datang di</h5>
        <h2>Monsabel Pets Clinic</h2>
        <p>Di <strong>Monsabel Pets Clinic</strong>, kami memahami bahwa setiap hewan kesayangan memiliki kebutuhan yang berbeda-beda. Kami bertanggung jawab untuk membantu setiap pemilik hewan agar dapat menjaga kesehatan dan kebahagiaan peliharaannya seumur hidup.</p>
        <p>Dengan komitmen “pelayanan satu atap”, kami menyediakan layanan medis lengkap, ditangani oleh dokter berpengalaman dan fasilitas modern.</p>
        <a href="#layanan" class="btn btn-primary px-4 py-2 fw-semibold rounded-3">Lihat Semua Layanan</a>
      </div>
    </div>
  </div>
</section>
<section id="kenapa" class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <!-- Bagian Kiri (Judul) -->
      <div class="col-md-4 text-start mb-4 mb-md-0">
        <h6 class="text-warning fw-semibold mb-1">Kenapa</h6>
        <h2 class="fw-bold text-dark">Monsabel Pets Clinic?</h2>
      </div>

      <!-- Bagian Kanan (Ikon-ikon) -->
      <div class="col-md-8">
        <div class="row justify-content-end text-center">
          <!-- Item 1 -->
          <div class="col-md-4 col-sm-6 mb-4">
            <div class="why-item">
              <img src="/images/icon-experience.png" alt="Berpengalaman">
              <h6>BERPENGALAMAN</h6>
              <div class="why-popup">
                <i class="bi bi-check2 text-white" style="font-size: 2rem;"></i>
                <h5 class="text-white mt-2">BERPENGALAMAN</h5>
                <p class="text-white mt-2">
                  Berpengalaman lebih dari 13 tahun dalam dunia pengobatan hewan.
                </p>
              </div>
            </div>
          </div>

          <!-- Item 2 -->
          <div class="col-md-4 col-sm-6 mb-4">
            <div class="why-item">
              <img src="/images/icon-experience.png" alt="Terpercaya">
              <h6>TERPERCAYA</h6>
              <div class="why-popup">
                <i class="bi bi-shield-check text-white" style="font-size: 2rem;"></i>
                <h5 class="text-white mt-2">TERPERCAYA</h5>
                <p class="text-white mt-2">
                  Dipercaya oleh ribuan pelanggan dalam perawatan dan kesehatan hewan.
                </p>
              </div>
            </div>
          </div>

          <!-- Item 3 -->
          <div class="col-md-4 col-sm-6 mb-4">
            <div class="why-item">
              <img src="/images/icon-experience.png" alt="Fasilitas Lengkap">
              <h6>FASILITAS LENGKAP</h6>
              <div class="why-popup">
                <i class="bi bi-hospital text-white" style="font-size: 2rem;"></i>
                <h5 class="text-white mt-2">FASILITAS LENGKAP</h5>
                <p class="text-white mt-2">
                  Dilengkapi dengan peralatan modern dan fasilitas klinik yang nyaman.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  #kenapa {
    background-color: #fff;
    padding: 100px 0;
  }

  #kenapa h2 {
    font-weight: 700;
    color: #0d47a1;
  }

  .why-item {
    position: relative;
    cursor: pointer;
    padding: 20px;
    transition: all 0.3s ease;
    display: inline-block;
  }

  .why-item img {
    width: 90px;
    transition: transform 0.3s ease;
  }

  .why-item:hover img {
    transform: scale(1.05);
  }

  .why-item h6 {
    font-weight: 700;
    margin-top: 10px;
    color: #c2185b;
    font-size: 0.95rem;
  }

  /* Popup Box */
  .why-popup {
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translate(-50%, -110%) scale(0.8);
    background-color: #d10b75;
    color: white;
    padding: 25px 20px;
    border-radius: 15px;
    width: 230px;
    text-align: center;
    opacity: 0;
    pointer-events: none;
    transition: all 0.3s ease-in-out;
    box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
    z-index: 5;
  }

  .why-item:hover .why-popup {
    opacity: 1;
    transform: translate(-50%, -120%) scale(1);
    pointer-events: auto;
  }

  .why-popup::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    border-width: 10px;
    border-style: solid;
    border-color: #d10b75 transparent transparent transparent;
  }

  @media (max-width: 768px) {
    #kenapa .row {
      text-align: center;
    }
    #kenapa h2 {
      text-align: center;
    }
    .why-item img {
      width: 75px;
    }
  }
</style>
<!-- Layanan Kami -->
<section id="layanan" class="py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-5 text-primary">Layanan Kami</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="service-card h-100">
          <i class="bi bi-heart-pulse"></i>
          <h5 class="fw-bold mt-2">Pemeriksaan Umum</h5>
          <p>Kami menyediakan pemeriksaan rutin untuk menjaga kondisi hewan Anda tetap sehat dan bugar setiap saat.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="service-card h-100">
          <i class="bi bi-capsule-pill"></i>
          <h5 class="fw-bold mt-2">Vaksinasi</h5>
          <p>Melindungi hewan kesayangan dari berbagai penyakit dengan vaksin yang aman dan berkualitas.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="service-card h-100">
          <i class="bi bi-hospital"></i>
          <h5 class="fw-bold mt-2">Bedah & Rawat Inap</h5>
          <p>Fasilitas bedah modern dan ruang rawat inap nyaman untuk pemulihan hewan peliharaan Anda.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="jam-layanan-section py-5" style="background-color: #ffffff;">
    <div class="container">
        <div class="mx-auto shadow rounded-4 overflow-hidden" style="max-width: 450px; background-color: #fff;">
            <!-- Header -->
            <div class="text-center py-3" style="background-color: #C50072; color: #fff; font-weight: 700; font-size: 1.5rem;">
                Jam Layanan
            </div>
            

            <!-- Body -->
            <div class="p-4">
                <table class="table mb-0">
                    <tbody>
                        <tr>
                            <td>Senin</td>
                            <td class="text-end">09:00 - 20:00 WIB</td>
                        </tr>
                        <tr>
                            <td>Selasa</td>
                            <td class="text-end">09:00 - 20:00 WIB</td>
                        </tr>
                        <tr>
                            <td>Rabu</td>
                            <td class="text-end">09:00 - 20:00 WIB</td>
                        </tr>
                        <tr>
                            <td>Kamis</td>
                            <td class="text-end">09:00 - 20:00 WIB</td>
                        </tr>
                        <tr>
                            <td>Jum'at</td>
                            <td class="text-end">09:00 - 20:00 WIB</td>
                        </tr>
                        <tr>
                            <td>Sabtu</td>
                            <td class="text-end">09:00 - 19:00 WIB</td>
                        </tr>
                        <tr>
                            <td>Minggu</td>
                            <td class="text-end text-muted">Tutup</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<style>
.jam-layanan-section {
    display: flex;
    justify-content: center;
    align-items: center;
}

.table td {
    padding: 12px 8px;
    border-bottom: 1px solid #eee;
    color: #333;
    font-size: 0.95rem;
}

.table tr:last-child td {
    border-bottom: none;
}

.table tr:hover td {
    background-color: #fde6f4; /* lembut senada magenta */
}

.text-end.text-muted {
    color: #999 !important;
}
</style>
    </form>
  </div>
</section>


<!-- Footer -->
<footer>
  © {{ date('Y') }} Monsabel Pets Clinic | Dirancang dengan ❤ untuk hewan kesayangan Anda
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>