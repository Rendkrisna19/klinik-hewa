@extends('layouts.admin')

@section('title', 'Dashboard Admin Klinik Hewan')
@section('page-title', 'Dashboard Klinik Hewan')

@section('content')
<style>
    /* Background lebih netral */
    body {
        background: #eef2f7;
        font-family: 'Poppins', sans-serif;
    }

    /* Kartu sambutan formal */
    .welcome-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 35px;
        border: 1px solid #d8e1eb;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        animation: fadeIn 0.5s ease;
    }

    .welcome-card h2 {
        font-weight: 700;
        font-size: 26px;
        color: #2c3e50;
    }

    .welcome-card p {
        color: #52637a;
        font-size: 15px;
        margin-top: 10px;
    }

    /* Animasi halus */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Statistik card formal */
    .info-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #d9e2ec;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        transition: all 0.2s ease;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 14px rgba(0,0,0,0.08);
    }

    .info-card h5 {
        color: #34557a;
        font-weight: 600;
        font-size: 17px;
        margin-bottom: 8px;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 800;
        color: #2c3e50;
        margin-bottom: 10px;
    }

    small {
        color: #637a8f;
        font-size: 13px;
    }

    /* Motivasi formal */
    .motivation {
        background: #ffffff;
        border-left: 5px solid #4e73df;
        border-radius: 15px;
        padding: 20px;
        margin-top: 40px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        color: #2c3e50;
        font-size: 15px;
    }
</style>

<!-- Kartu Sambutan -->
<div class="welcome-card mb-4">
    <h2>Selamat Datang, Admin Klinik Hewan</h2>
    <p>
        Silakan kelola data dokter, perawat, janji temu, dan laporan bulanan dengan mudah melalui dashboard ini.
    </p>
</div>

<!-- Statistik -->
<div class="row g-4">

    <!-- Dokter -->
    <div class="col-md-3 col-sm-6">
        <div class="info-card">
            <h5>Jumlah Dokter</h5>
            <p class="stat-number" data-count="{{ $totalDokter }}">{{ $totalDokter }}</p>
            @foreach($dokterShift as $dok)
                <small>{{ $dok->nama_dokter ?? $dok->nama }} ({{ $dok->shift ?? $dok->jadwal }})</small><br>
            @endforeach
        </div>
    </div>

    <!-- Perawat -->
    <div class="col-md-3 col-sm-6">
        <div class="info-card">
            <h5>Jumlah Perawat</h5>
            <p class="stat-number" data-count="{{ $totalPerawat }}">{{ $totalPerawat }}</p>
            @foreach($perawatShift as $per)
                <small>{{ $per->nama_perawat ?? $per->nama }} ({{ $per->shift ?? $per->jadwal }})</small><br>
            @endforeach
        </div>
    </div>

    <!-- Janji Temu -->
    <div class="col-md-3 col-sm-6">
        <div class="info-card">
            <h5>Janji Temu Hari Ini</h5>
            <p class="stat-number" data-count="{{ $janjiHariIni }}">{{ $janjiHariIni }}</p>
        </div>
    </div>

    <!-- Laporan Bulanan -->
    <div class="col-md-3 col-sm-6">
        <div class="info-card">
            <h5>Laporan Bulan Ini</h5>
            <p class="stat-number" data-count="{{ $laporanBulanIni }}">{{ $laporanBulanIni }}</p>
        </div>
    </div>

</div>

<!-- Motivasi -->
<div class="motivation">
    <strong>Informasi:</strong> Jaga selalu akurasi data untuk memastikan pelayanan klinik berjalan lancar.
</div>

<!-- Animasi angka naik -->
<script>
    const counters = document.querySelectorAll('.stat-number');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-count');
            const count = +counter.innerText;
            const increment = Math.ceil(target / 60);
            if(count < target) {
                counter.innerText = count + increment;
                setTimeout(updateCount, 15);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    });
</script>
@endsection
