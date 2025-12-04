@extends('layouts.admin')

@section('content')
<div class="card mt-4 shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Daftar Semua Janji Temu Pasien</h5>
    </div>

    <div class="card-body">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Tombol Tambah -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahJanji">
            <i class="bi bi-plus-circle"></i> Tambah Janji Temu
        </button>

        <!-- FORM FILTER & SEARCH -->
        <form method="GET" action="" class="row g-3 mb-4">

            <div class="col-md-4">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama, hewan, atau dokter..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <input type="date" name="tanggal" class="form-control"
                    value="{{ request('tanggal') }}">
            </div>


            <div class="col-md-1">
                <button class="btn btn-secondary w-100">Filter</button>
            </div>

        </form>

        @if ($appointments->isEmpty())
            <p class="text-center text-muted">Belum ada janji temu yang terdaftar.</p>
        @else

        <!-- TABEL DAFTAR JANJI -->
        <table class="table table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pemilik</th>
                    <th>Jenis Hewan</th>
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
                    <td>{{ $a->dokter }}</td>
                    <td>{{ $a->tanggal }}</td>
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



<!-- =============================== -->
<!-- MODAL TAMBAH JANJI TEMU -->
<!-- =============================== -->

<div class="modal fade" id="modalTambahJanji" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title">Tambah Janji Temu Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.janji.store') }}" method="POST">
                @csrf

                <div class="modal-body row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Pemilik</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Hewan</label>
                        <input type="text" name="hewan" class="form-control" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="telepon" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Dokter</label>
                        <select name="dokter" class="form-select" required>
                            @foreach(\App\Models\Doctor::all() as $d)
                                <option value="{{ $d->nama_dokter }}">{{ $d->nama_dokter }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Menunggu">Menunggu</option>
                            <option value="Diterima">Diterima</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
