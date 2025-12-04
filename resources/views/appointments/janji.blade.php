<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buat Janji • Monsabel Pets Clinic</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #f0f7ff; }
    .banner {
      background: linear-gradient(rgba(100,181,246,0.9), rgba(25,118,210,0.85)), 
                  url('/images/hero-clinic2.jpg') center/cover no-repeat;
      color: white; text-align: center; padding: 100px 0;
    }
    .banner h1 { font-weight: 700; font-size: 48px; }
    .info-section { text-align: center; padding: 40px 20px; }
    .info-section h4 { color: #1976d2; font-weight: 600; }
    .form-container { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .btn-primary { background: linear-gradient(to right, #64b5f6, #1976d2); border: none; }
    .steps { text-align: center; padding: 20px; }
    .step-icon { background: #64b5f6; color: white; border-radius: 50%; width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; font-size: 30px; margin: 0 auto 15px; }
    .steps h5 { color: #1976d2; font-weight: 600; }
  </style>
</head>

<body>
  {{-- NAVBAR KEMBALI --}}
  <nav class="navbar py-3 px-3 position-absolute w-100" style="background: transparent; z-index: 10;">
      <a onclick="history.back()" class="text-white" style="font-size: 26px; cursor:pointer;">
          <i class="bi bi-arrow-left"></i>
      </a>
  </nav>

  {{-- Banner --}}
  <div class="banner">
    <h1>Janji Temu</h1>
  </div>

  {{-- Info Section --}}
  <div class="info-section">
    <h4>Atur Tanggal Janji</h4>
    <p>Anda bisa membuat janji terlebih dahulu dengan dokter hewan terbaik kami sebelum datang ke <strong>Monsabel Pets Clinic</strong>. Janji bisa dibuat 1 hari sebelum kedatangan.</p>
  </div>

  {{-- Content --}}
  <div class="container my-5">
    <div class="row justify-content-center align-items-start g-4">

      {{-- Kiri: Panduan --}}
      <div class="col-md-4">
        <div class="steps">
          <div class="step mb-5">
            <div class="step-icon"><i class="bi bi-calendar-check"></i></div>
            <h5>1 Hari Sebelumnya</h5>
            <p>Pastikan “Appointment Booking” dilakukan minimal 1 hari sebelum rencana kedatangan.</p>
          </div>
          <div class="step mb-5">
            <div class="step-icon"><i class="bi bi-hourglass-split"></i></div>
            <h5>Tunggu Konfirmasi</h5>
            <p>Kami akan mengonfirmasi ketersediaan waktu dan dokter terbaik.</p>
          </div>
          <div class="step">
            <div class="step-icon"><i class="bi bi-heart-pulse"></i></div>
            <h5>Datang Tepat Waktu</h5>
            <p>Silakan datang sesuai jadwal yang telah dikonfirmasi.</p>
          </div>
        </div>
      </div>

      {{-- Kanan: Form --}}
      <div class="col-md-7">
        <div class="form-container">
          <h2 class="text-center mb-4 text-primary">Form Janji Temu</h2>

          {{-- Pesan Error --}}
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('appointments.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">Nama *</label>
                <input type="text" name="nama" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Alamat *</label>
                <input type="text" name="alamat" class="form-control" required>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Nomor Telepon *</label>
                <input type="tel" name="telepon" class="form-control" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Tanggal Janji Temu *</label>
              <input type="date" name="tanggal" class="form-control" required>
            </div>

            {{-- PILIH DOKTER --}}
            <div class="mb-3">
              <label class="form-label">Pilih Dokter *</label>
              <select name="dokter" class="form-control" required>
                @foreach ($doctors as $doctor => $shift)
                  <option value="{{ $doctor }}">{{ $doctor }} ({{ $shift }})</option>
                @endforeach
              </select>
            </div>

            <hr>
            <h6 class="fw-bold text-primary">Data Pasien (Hewan)</h6>
            <div class="row mb-3">
              <div class="col-md-6">
                <input type="text" name="hewan" class="form-control" placeholder="Jenis Hewan (misal: Kucing)" required>
              </div>
              <div class="col-md-6">
                <input type="text" name="service_type" class="form-control" placeholder="Layanan (misal: Vaksin)" required>
              </div>
            </div>

            <div class="text-end">
              <button type="submit" class="btn btn-primary px-4">Kirim Janji Temu</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
