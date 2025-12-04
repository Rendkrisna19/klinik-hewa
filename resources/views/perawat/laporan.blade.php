<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Janji - {{ $tanggal }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    th { background-color: #1976d2; color: white; }
    h3 { color: #1976d2; text-align: center; }
  </style>
</head>
<body>
  <h3>Laporan Janji Monsabel Pets Clinic<br> Tanggal: {{ $tanggal }}</h3>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Pasien</th>
        <th>Hewan</th>
        <th>Dokter</th>
        <th>Jam</th>
        <th>Status</th>
        <th>Catatan</th>
      </tr>
    </thead>
    <tbody>
      @foreach($janji as $key => $item)
        <tr>
          <td>{{ $key + 1 }}</td>
          <td>{{ $item->nama }}</td>
          <td>{{ $item->hewan ?? '-' }}</td>
          <td>{{ $item->dokter }}</td>
          <td>{{ $item->jam }}</td>
          <td>{{ $item->status }}</td>
          <td>{{ $item->catatan ?? '-' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
