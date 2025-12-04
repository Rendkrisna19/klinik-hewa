<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Hewan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
    {{-- NAVBAR ATAS --}}
    <nav class="navbar shadow-sm py-3 px-3 sticky-top" 
        style="background: linear-gradient(to right, #0077b6, #00b4d8);">
        <div class="container d-flex align-items-center">

            {{-- Tombol Kembali --}}
            <a onclick="history.back()" class="me-3 text-dark" style="font-size: 22px; cursor:pointer;">
                <i class="bi bi-arrow-left"></i>
            </a>
</div>
</nav>

    {{-- Konten Halaman --}}
    <div class="container mt-4 mb-5">
        @yield('content')
    </div>

    {{-- Footer --}}
    <footer class="text-center py-3 bg-light">
        <small>&copy; 2025 Klinik Hewan</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
