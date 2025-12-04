<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin • Monsabel Pets Clinic</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #1565c0, #42a5f5);
      font-family: 'Poppins', sans-serif;
    }
    .login-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.2);
      padding: 40px;
      max-width: 420px;
      margin: 100px auto;
    }
    .btn-primary {
      background: #1565c0;
      border: none;
    }
  </style>
</head>
<body>

<div class="login-card text-center">
  <h3 class="text-primary fw-bold mb-3">Admin Login</h3>
  <p class="text-muted">Monsabel Pets Clinic</p>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.login.submit') }}" method="POST">
    @csrf
    <div class="mb-3 text-start">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3 text-start">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>
</div>

</body>
</html>
