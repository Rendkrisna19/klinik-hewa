<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Antrian Perawat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <h1 class="mb-4">Daftar Antrian Pasien</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Hewan</th>
                <th>Dokter</th>
                <th>Waktu</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($appointments as $index => $appointment)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $appointment->animal->name ?? '-' }}</td>
                    <td>{{ $appointment->doctor->name ?? '-' }}</td>
                    <td>{{ $appointment->appointment_time }}</td>
                    <td>{{ $appointment->status }}</td>
                    <td>
                        @if($appointment->status == 'Menunggu')
                            <form action="{{ url('/perawat/panggil/'.$appointment->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-success">Panggil</button>
                            </form>
                        @else
                            <span class="badge bg-secondary">Sudah Dipanggil</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
