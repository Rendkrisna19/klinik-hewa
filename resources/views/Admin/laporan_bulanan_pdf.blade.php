<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Laporan Bulanan Janji Temu Pasien</h2>
<p><strong>Bulan:</strong> {{ $bulan }} / {{ $tahun }}</p>
<p><strong>Total Janji:</strong> {{ $total }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pemilik</th>
            <th>Jenis Hewan</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Dokter</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($appointments as $i => $a)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $a->nama }}</td>
            <td>{{ $a->hewan }}</td>
            <td>{{ $a->telepon }}</td>
            <td>{{ $a->email }}</td>
            <td>{{ $a->dokter }}</td>
            <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d-m-Y') }}</td>
            <td>{{ $a->jam }}</td>
            <td>{{ ucfirst($a->status) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
