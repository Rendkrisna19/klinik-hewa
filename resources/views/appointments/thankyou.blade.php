<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Terima Kasih • Monsabel Pets Clinic</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #bfe0ff, #dff2ff, #ffffff);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
  }

  /* CARD */
  .ticket {
    width: 100%;
    max-width: 780px;
    background: rgba(255,255,255,0.50);
    border-radius: 28px;
    padding: 45px 50px;
    backdrop-filter: blur(20px) saturate(200%);
    border: 1.5px solid rgba(255,255,255,0.45);
    box-shadow: 0px 25px 55px rgba(10, 80, 160, 0.18);
    position: relative;
    overflow: hidden;
    animation: fadeIn .8s ease;
    z-index: 5;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* neon border */
  .ticket::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 28px;
    padding: 2px;
    background: linear-gradient(135deg, #2c8bff, #6acaff, #2c8bff);
    -webkit-mask:
      linear-gradient(#fff 0 0) content-box,
      linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
            mask-composite: exclude;
    opacity: 0.6;
  }

  /* BACKGROUND EFFECT CIRCLES (DI-BEHIND) */
  .circle1, .circle2 {
    position: absolute;
    border-radius: 50%;
    filter: blur(45px);
    opacity: 0.40;
    z-index: 0; /* <--- FIX PENTING */
  }
  .circle1 {
    width: 240px;
    height: 240px;
    background: #8acbff;
    top: -50px;
    right: -50px;
  }
  .circle2 {
    width: 190px;
    height: 190px;
    background: #cdebff;
    bottom: -40px;
    left: -40px;
  }

  .pet-icon {
    width: 100px;
    margin-bottom: 10px;
    filter: drop-shadow(0 8px 12px rgba(0,0,0,0.18));
  }

  h2 {
    font-size: 34px;
    font-weight: 800;
    color: #065ea4;
  }

  .subtitle {
    color: #555;
    font-size: 16px;
    margin-bottom: 28px;
  }

  .divider {
    width: 92%;
    height: 2.4px;
    margin: 28px auto;
    background: linear-gradient(to right, #cfe7ff, #ffffff, #cfe7ff);
    border-radius: 20px;
    box-shadow: 0 0 6px rgba(90,150,255,0.25);
  }

  .details {
    display: flex;
    justify-content: space-between;
    padding: 10px 5px 25px 5px;
    flex-wrap: wrap;
    gap: 22px;
  }

  .item {
    flex: 1;
    min-width: 200px;
  }

  .label {
    font-size: 14px;
    text-transform: uppercase;
    color: #0a66ae;
    font-weight: 600;
    letter-spacing: .5px;
  }

  .value {
    font-size: 23px;
    font-weight: 800;
    color: #06427d;
    margin-top: 4px;
  }

  /* TOMBOL FIX (ANTI-KETUTUP) */
  .btn-primary {
    width: 100%;
    padding: 14px;
    font-size: 18px;
    border-radius: 14px;
    background: linear-gradient(90deg, #007bff, #2da8ff);
    border: none;
    font-weight: 600;
    transition: .3s;
    box-shadow: 0 10px 18px rgba(0,100,255,0.22);
    position: relative;
    z-index: 20; /* <--- BIAR DI ATAS SEMUA */
  }
  .btn-primary:hover {
    background: linear-gradient(90deg, #006be0, #1d96f3);
    transform: translateY(-3px);
    box-shadow: 0 14px 25px rgba(0,100,255,0.25);
  }
</style>
</head>

<body>

<div class="ticket">

  <div class="circle1"></div>
  <div class="circle2"></div>

  <div class="text-center">
    <img src="https://cdn-icons-png.flaticon.com/512/194/194279.png" class="pet-icon">

    <h2>Terima Kasih, {{ $appointment->nama }}!</h2>
    <p class="subtitle">Janji temu hewan peliharaan Anda telah berhasil dibuat.</p>
  </div>

  <div class="divider"></div>

  <div class="details">
    <div class="item">
      <div class="label">Nomor Antrian</div>
      <div class="value">{{ $appointment->queue_number }}</div>
    </div>

    <div class="item">
      <div class="label">Tanggal</div>
      <div class="value">{{ $appointment->tanggal }}</div>
    </div>

    <div class="item">
      <div class="label">Dokter</div>
      <div class="value">{{ $appointment->dokter }}</div>
    </div>

    <div class="item">
      <div class="label">Jam</div>
      <div class="value">{{ $appointment->jam }}</div>
    </div>
  </div>

  <p class="text-center mt-3" style="font-size:15px; color:#d9534f; font-weight:700;">
      ⚠️ *Jangan lupa screenshot yaa! Bukti nomor antrian diperlukan saat registrasi.*
  </p>

  <a href="{{ route('index') }}" class="btn btn-primary w-100 text-white">
      🏠 Kembali ke Beranda
  </a>

</div>

</body>
</html>
