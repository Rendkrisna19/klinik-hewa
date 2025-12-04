<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Monsabel Pets Clinic</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* 🌊 ANIMATED WATER WAVE BACKGROUND (STRONK VERSION) */
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;

      background: linear-gradient(135deg, #b9ddff, #e9f5ff);
      position: relative;
    }

    /* GEL OMBANG UTAMA */
    body::before {
      content: "";
      position: absolute;
      width: 150%;
      height: 150%;
      top: -20%;
      left: -20%;
      background: rgba(255,255,255,0.55);
      border-radius: 55%;
      filter: blur(75px);
      animation: wave1 10s infinite linear;
      z-index: 0;
    }

    /* GEL OMBANG KEDUA */
    body::after {
      content: "";
      position: absolute;
      width: 170%;
      height: 170%;
      top: -30%;
      left: -30%;
      background: rgba(113, 186, 255, 0.45);
      border-radius: 50%;
      filter: blur(130px);
      animation: wave2 17s infinite linear;
      z-index: 0;
    }

    @keyframes wave1 {
      0%   { transform: rotate(0deg) scale(1); }
      50%  { transform: rotate(180deg) scale(1.1); }
      100% { transform: rotate(360deg) scale(1); }
    }

    @keyframes wave2 {
      0%   { transform: rotate(360deg) scale(1.15); }
      50%  { transform: rotate(180deg) scale(1); }
      100% { transform: rotate(0deg) scale(1.15); }
    }

    /* LOGIN WRAPPER */
    .login-wrapper {
      width: 900px;
      max-width: 95%;
      background: #fff;
      display: flex;
      border-radius: 18px;
      overflow: hidden;
      position: relative;
      z-index: 2;
      box-shadow: 0 10px 35px rgba(0,0,0,0.12);
    }

    /* BAGIAN KIRI */
    .login-left {
      width: 50%;
      background: url('/images/pets-bg.jpg') no-repeat center center/cover;
      position: relative;
    }

    .login-left::after {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(33,150,243,0.75);
    }

    /* WAVE CURVED EFFECT */
    .wave {
      position: absolute;
      top: 0;
      right: -1px;
      width: 160px;
      height: 100%;
      background: #fff;
      clip-path: path("M 0 0 C 120 200 120 350 0 550 L 160 550 L 160 0 Z");
    }

    /* BAGIAN KANAN */
    .login-right {
      width: 50%;
      padding: 50px 40px;
      background: #fff;
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .login-right h3 {
      font-weight: 700;
      font-size: 1.9rem;
      color: #0d47a1;
      margin-bottom: 10px;
    }

    .login-right p.text-muted {
      color: #555 !important;
      margin-bottom: 25px;
    }

    .form-control {
      border-radius: 30px;
      padding: 12px 20px;
      border: 1px solid #bbdefb;
      transition: .25s;
    }
    .form-control:focus {
      border-color: #42a5f5;
      box-shadow: 0 0 0 0.2rem rgba(66,165,245,.2);
    }

    .btn-login {
      width: 100%;
      border-radius: 30px;
      padding: 10px;
      background: #42a5f5;
      border: none;
      color: white;
      font-weight: 600;
      transition: .3s;
    }
    .btn-login:hover {
      background: #1e88e5;
      transform: translateY(-2px);
    }

    a {
      color: #0d47a1;
      font-weight: 500;
      text-decoration: none;
    }
    a:hover { text-decoration: underline; }

    .footer {
      margin-top: 20px;
      font-size: .85rem;
      color: #666;
    }

    /* RESPONSIVE */
    @media (max-width: 850px) {
      .login-wrapper {
        flex-direction: column;
      }
      .login-left, .login-right {
        width: 100%;
      }
      .wave {
        display: none;
      }
    }
  </style>
</head>
<body>

<div class="login-wrapper">
  
  <div class="login-left">
    <div class="wave"></div>
  </div>

  <div class="login-right">
    <h3>Welcome</h3>
    <p class="text-muted">Silakan masuk untuk melanjutkan</p>

    <form action="/login" method="POST">
      @csrf
      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>

      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>

      <button type="submit" class="btn btn-login">Masuk</button>
    </form>

    <p class="text-center mt-3">
      Belum punya akun?
      <a href="/register">Daftar di sini</a>
    </p>

    <p class="footer text-center">
      © {{ date('Y') }} Monsabel Pets Clinic • Semua Hak Dilindungi
    </p>
  </div>

</div>

</body>
</html>
