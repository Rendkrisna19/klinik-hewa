@extends('layouts.perawat')

@section('content')
<div class="card mt-4 shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">📅 Kelola Janji Temu</h5>
    </div>

    <div class="card-body">

        {{-- FILTER DOKTER + TANGGAL --}}
        <form method="GET" action="{{ route('perawat.appointments') }}" class="mb-4">
            <div class="row justify-content-end">

                {{-- Filter Tanggal --}}
                <div class="col-md-3 mb-2">
                    <input type="date" name="tanggal" class="form-control"
                        value="{{ request('tanggal') }}"
                        onchange="this.form.submit()">
                </div>

                {{-- Filter Dokter --}}
                <div class="col-md-3">
                    <select name="dokter" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Semua Dokter --</option>

                        @foreach ($daftarDokter as $d)
                            <option value="{{ $d }}" {{ request('dokter') == $d ? 'selected' : '' }}>
                                {{ $d }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>
        </form>

        {{-- Statistik --}}
        <div class="row text-center mb-4">
            <div class="col-md-3">
                <div class="p-3 bg-light rounded shadow-sm">
                    <h6>Total</h6>
                    <h4>{{ $total }}</h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3 bg-info text-white rounded shadow-sm">
                    <h6>Hari Ini</h6>
                    <h4>{{ $today }}</h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3 bg-warning text-dark rounded shadow-sm">
                    <h6>Menunggu</h6>
                    <h4>{{ $menunggu }}</h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3 bg-success text-white rounded shadow-sm">
                    <h6>Selesai</h6>
                    <h4>{{ $selesai }}</h4>
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($appointments as $key => $a)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $a->nama }}</td>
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
                            {{ $a->status }}
                        </span>
                    </td>

                    <td>
                        <form action="{{ route('perawat.updateStatus', $a->id) }}" method="POST">
                            @csrf
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="Menunggu" {{ $a->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="Diterima" {{ $a->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="Selesai" {{ $a->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="Dibatalkan" {{ $a->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        Tidak ada janji temu.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection
