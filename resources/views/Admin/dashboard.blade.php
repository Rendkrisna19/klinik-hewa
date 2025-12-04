@extends('layouts.admin')

@section('title', 'Dashboard Admin Klinik Hewan')
@section('page-title', '🐾 Selamat Datang di Dashboard Klinik Hewan')

@section('content')

<style>
    body {
        background: #f5f7fb;
        font-family: 'Poppins', sans-serif;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* WELCOME CARD */
    .welcome-card {
        background: linear-gradient(135deg, #5da0ff, #2b63ff);
        color: #fff;
        border-radius: 18px;
        padding: 35px 25px;
        animation: fadeInUp 0.7s ease;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        text-align: center;
    }

    .welcome-card h2 {
        font-weight: 700;
        font-size: 30px;
    }

    /* CARD GRADIENT */
    .info-card {
        border: none;
        border-radius: 18px;
        padding: 25px 20px;
        color: #fff;
        min-height: 180px;
        animation: fadeInUp .9s ease;
        box-shadow: 0 6px 15px rgba(0,0,0,0.10);
        transition: 0.25s ease-in-out;
    }

    .info-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.20);
    }

    .card-blue { background: linear-gradient(135deg, #4d9aff, #007bff); }
    .card-purple { background: linear-gradient(135deg, #a76bfd, #723cff); }
    .card-pink { background: linear-gradient(135deg, #ff72a7, #ff3e7f); }
    .card-orange { background: linear-gradient(135deg, #ff9662, #ff7b39); }

    .icon-box {
        font-size: 40px;
        margin-bottom: 8px;
        opacity: 0.9;
    }

    .info-card h5 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .stat-number {
        font-size: 33px;
        font-weight: 800;
    }

    .staff-list small {
        font-size: 13px;
        opacity: 0.9;
    }

    /* Motivation */
    .motivation {
        background: #ffffff;
        border-left: 6px solid #4e73df;
        padding: 20px;
        border-radius: 15px;
        font-style: italic;
        margin-top: 40px;
        text-align: center;
        box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        animation: fadeInUp 1.1s ease;
        color: #2a4ba1;
    }
</style>


<!-- WELCOME -->
<div class="welcome-card mb-5">
    <h2>🐾 Selamat Datang, Admin Klinik Hewan!</h2>
    <p>Terima kasih sudah menjaga kesehatan hewan kesayangan.  
       Kelola dokter, perawat, dan janji temu dengan semangat hari ini! 🐶🐱
    </p>
</div>

<!-- STATISTIK -->
<div class="row g-4">

    <div class="col-md-3 col-sm-6">
        <div class="info-card card-blue">
            <div class="icon-box">👨‍⚕️</div>
            <h5>Jumlah Dokter</h5>
            <p class="stat-number">{{ $totalDokter }}</p>
            <div class="staff-list">
                @foreach($dokterShift as $dok)
                    <small>{{ $dok->nama }} ({{ $dok->jadwal }})</small>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="info-card card-purple">
            <div class="icon-box">💉</div>
            <h5>Jumlah Perawat</h5>
            <p class="stat-number">{{ $totalPerawat }}</p>
            <div class="staff-list">
                @foreach($perawatShift as $per)
                    <small>{{ $per->nama }} ({{ $per->jadwal }})</small>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="info-card card-pink">
            <div class="icon-box">📅</div>
            <h5>Janji Temu Hari Ini</h5>
            <p class="stat-number">{{ $janjiHariIni }}</p>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="info-card card-orange">
            <div class="icon-box">📊</div>
            <h5>Laporan Bulan Ini</h5>
            <p class="stat-number">{{ $laporanBulanIni }}</p>
        </div>
    </div>

</div>

<!-- MOTIVATION -->
<div class="motivation mt-5">
    🐾 <strong>Tips Hari Ini:</strong><br>
    “Setiap hewan yang sehat adalah bukti dedikasi dan kerja kerasmu sebagai admin.” 💙
</div>

@endsection
