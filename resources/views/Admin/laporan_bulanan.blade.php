@extends('layouts.admin')

@section('content')
<div class="card mt-4 shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">📅 Laporan Bulanan Janji Temu Pasien</h5>
    </div>

    <div class="card-body">
        <!-- Tombol Download PDF -->
         <a href="{{ route('admin.laporan-bulanan-pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
            class="btn btn-danger mb-3">
            <i class="bi bi-file-earmark-pdf"></i> Download PDF
        </a>

        <!-- Filter Bulan & Tahun -->
        <form method="GET" action="{{ route('admin.laporan') }}" class="row g-3 mb-4">

            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    @foreach(range(1,12) as $b)
                        <option value="{{ $b }}" {{ $b == $bulan ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $b)->format('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                    @for($t = 2023; $t <= now()->year; $t++)
                        <option value="{{ $t }}" {{ $t == $tahun ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>
            </div>

        </form>

        <div class="row text-center mb-4">
            <div class="col-md-2">
                <div class="p-3 bg-success text-white rounded shadow-sm">
                    <h6>Total Janji</h6>
                    <h4>{{ $total }}</h4>
                </div>
            </div>
        </div>

        @if($appointments->isEmpty())
            <p class="text-center text-muted">Belum ada janji temu bulan ini.</p>
        @else
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pemilik</th>
                    <th>Jenis Hewan</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($appointments as $key => $a)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->hewan }}</td>
                    <td>{{ $a->telepon }}</td>
                    <td>{{ $a->email }}</td>
                    <td>{{ $a->dokter }}</td>
                    <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}</td>
                    <td>{{ $a->jam }}</td>
                    <td>
                        <span class="badge 
                            @if($a->status == 'Menunggu') bg-warning text-dark
                            @elseif($a->status == 'Diterima') bg-info
                            @elseif($a->status == 'Selesai') bg-success
                            @elseif($a->status == 'Dibatalkan') bg-danger
                            @endif">
                            {{ ucfirst($a->status) }}
                        </span>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
