<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Jadwal Dokter • Monsabel Pets Clinic</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f0f7ff;
    }

    .banner {
      background: linear-gradient(rgba(100, 181, 246, 0.9), rgba(25, 118, 210, 0.85)),
                  url('/images/hero-clinic2.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 80px 0;
    }

    .banner h1 {
      font-weight: 700;
      font-size: 40px;
    }

    .table-container {
      background: #fff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      margin-top: -40px;
    }

    .btn-add {
      background: linear-gradient(to right, #64b5f6, #1976d2);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 8px 15px;
      font-weight: 600;
    }

    .btn-edit {
      background-color: #42a5f5;
      color: white;
    }

    .btn-delete {
      background-color: #ef5350;
      color: white;
    }

    .table thead {
      background: #1976d2;
      color: white;
    }

    .modal-header {
      background: #1976d2;
      color: white;
    }
  </style>
</head>
<body>

  {{-- Banner --}}
  <div class="banner">
    <h1>Kelola Jadwal Dokter</h1>
    <p class="lead">Atur jadwal praktek dokter di Monsabel Pets Clinic</p>
  </div>

  {{-- Konten --}}
  <div class="container table-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="text-primary fw-bold">Daftar Jadwal Dokter</h4>
      <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
        <i class="bi bi-plus-circle"></i> Tambah Jadwal
      </button>
    </div>

    {{-- Table --}}
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Dokter</th>
          <th>Hari</th>
          <th>Jam Praktek</th>
        </tr>
      </thead>
      <tbody>
        {{-- Contoh data statis, nanti bisa dari database --}}
        <tr>
          <td>1</td>
          <td>drh. Dewi Naike Nainggolan,MSi</td>
          <td>Senin - Sabtu</td>
          <td>09:00 - 13:00</td>
          <td>
            <button class="btn btn-sm btn-edit"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-delete"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr>
          <td>2</td>
          <td>drh. Sarah Minarni, MP</td>
          <td>Senin - Sabtu</td>
          <td>13:00 - 17:00</td>
          <td>
            <button class="btn btn-sm btn-edit"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-delete"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr>
          <td>3</td>
          <td>drh. Bella Angela</td>
          <td>Senin - Sabtu</td>
          <td>17:00 - 20:00</td>
          <td>
            <button class="btn btn-sm btn-edit"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-delete"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  {{-- Modal Tambah Dokter --}}
  <div class="modal fade" id="addDoctorModal" tabindex="-1" aria-labelledby="addDoctorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addDoctorModalLabel">Tambah Jadwal Dokter</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="#" method="POST">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Nama Dokter</label>
              <input type="text" class="form-control" name="nama" placeholder="drh. ..." required>
            </div>
            <div class="mb-3">
              <label class="form-label">Hari Praktek</label>
              <input type="text" class="form-control" name="hari" placeholder="contoh: Senin - Sabtu" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Jam Praktek</label>
              <input type="text" class="form-control" name="jam" placeholder="09:00 - 13:00" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
