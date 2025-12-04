@extends('layouts.admin')

@section('title', 'Kelola Dokter')

@section('content')
<style>
    body {
        background: #f6f8fb;
        font-family: "Poppins", sans-serif;
    }

    .page-header {
        background: linear-gradient(135deg, #5da0ff, #2b63ff);
        color: white;
        padding: 25px 35px;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-header h4 {
        margin: 0;
        font-weight: 600;
    }

    .page-header small {
        opacity: 0.9;
        font-size: 0.9rem;
    }

    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        background: white;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }

    .card-header {
        background: linear-gradient(135deg, #5da0ff, #2b63ff);
        font-weight: 600;
        color: #ffffffff;
    }

    .form-label {
        font-weight: 500;
        color: #000000ff;
    }

    .btn-success {
        background: linear-gradient(135deg, #5da0ff, #2b63ff);
        transition: background 0.3s ease;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #2b63ff, #5da0ff);
    }

    .btn-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
        border: none;
    }

    .btn-danger {
        background: linear-gradient(135deg, #e63946, #b5173a);
        border: none;
    }

    .table thead {
        background: linear-gradient(135deg, #007bff, #00b4d8);
        color: white;
        font-weight: 600;
    }

    .table tbody tr {
        transition: background-color 0.2s ease;
    }

    .table tbody tr:hover {
        background: #f1f5f9;
    }

    .badge-schedule {
        background: #e9f5ff;
        color: #0077b6;
        border-radius: 8px;
        padding: 4px 8px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-block;
    }

    .no-data {
        text-align: center;
        color: #888;
        font-style: italic;
    }

    .highlight {
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container mt-4">

    <!-- Header -->
    <div class="page-header mb-4">
        <div>
            <h4><i class="fa-solid fa-user-md me-2"></i> Manajemen Dokter</h4>
            <small>Kelola daftar dokter & jadwal praktek harian</small>
        </div>
        <span class="fw-light">Admin Klinik Hewan Sehat 🐾</span>
    </div>

    <!-- Form Tambah Dokter -->
    <div class="card mb-5 shadow-sm highlight">
        <div class="card-header">
            <i class="fa-solid fa-stethoscope me-2 text-primary"></i> Tambah Dokter Baru
        </div>
        <div class="card-body">
            <form action="{{ route('admin.doctor.store') }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Nama Dokter</label>
                        <input type="text" name="nama_dokter" class="form-control" placeholder="Masukkan nama dokter" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Spesialis</label>
                        <input type="text" name="spesialis" class="form-control" placeholder="Contoh: Umum / Bedah" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" required>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-success shadow-sm">
                            <i class="fa fa-plus me-1"></i> Tambah
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Dokter -->
    <div class="card shadow-sm">
        <div class="card-header">
            <i class="fa-solid fa-calendar-days me-2 text-primary"></i> Daftar Dokter & Jadwal Praktek
        </div>
        <div class="card-body table-responsive">
            @if(empty($doctors))
                <p class="no-data my-3">Belum ada data dokter yang terdaftar.</p>
            @else
            <table class="table table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Dokter</th>
                        <th>Spesialis</th>
                        <th>Perawat</th>
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                            <th>{{ $day }}</th>
                        @endforeach
                       
                    </tr>
                </thead>
                <tbody>
                    @foreach($doctors as $index => $doctor)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold text-primary">{{ $doctor['nama_dokter'] }}</td>
                        <td>{{ $doctor['spesialis'] }}</td>
                        <td>{{ $doctor['perawat'] ?? '-' }}</td>
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                            <td>
                                @if(isset($doctor['jadwal'][$day]))
                                    <span class="badge-schedule">
                                        {{ $doctor['jadwal'][$day]['jam_mulai'] }} - {{ $doctor['jadwal'][$day]['jam_selesai'] }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        @endforeach
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection
