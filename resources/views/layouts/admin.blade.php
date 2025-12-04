<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Klinik Hewan')</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f5f7fb;
            font-family: 'Poppins', sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #ffffff;
            color: #3b3b3b;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid #e2e6ea;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }

        .sidebar h4 {
            padding: 22px 15px;
            text-align: center;
            font-weight: bold;
            color: #3266ff;
            border-bottom: 1px solid #e2e6ea;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 24px;
            color: #3b3b3b;
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            margin: 4px 12px;
            transition: 0.25s;
        }

        .sidebar a:hover {
            background-color: #eef2ff;
            color: #3266ff;
        }

        .sidebar a.active {
            background-color: #3266ff;
            color: #fff !important;
        }

        .sidebar-footer {
            padding: 20px;
            text-align: center;
            font-size: 13px;
            border-top: 1px solid #e2e6ea;
        }

        .btn-logout {
            background-color: #ff4b5c;
            color: white;
            border: none;
            width: 100%;
            border-radius: 8px;
            padding: 10px;
            font-weight: 500;
        }

        .btn-logout:hover {
            background-color: #e03d4d;
        }

        /* MAIN CONTENT */
        .main-content {
            flex-grow: 1;
            padding: 25px;
            background-color: #f5f7fb !important;
        }

        /* HEADER */
        .navbar-custom {
            background-color: #ffffff;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        }

        .navbar-custom h5 {
            margin: 0;
            font-weight: 700;
            color: #3266ff;
        }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            <h4>🐾 Klinik Hewan</h4>

            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i> Dashboard
            </a>

            <a href="{{ route('admin.doctor.index') }}" class="{{ request()->routeIs('admin.doctor.index') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Kelola Dokter
            </a>

            <a href="{{ url('/admin/janji-temu') }}" class="{{ request()->is('admin/janji-temu*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Janji Temu
            </a>

            <a href="{{ url('/admin/laporan-bulanan') }}" class="{{ request()->is('admin/laporan-bulanan*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line-fill"></i> Laporan Bulanan
            </a>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
            <p class="mt-2 mb-0">© 2025 Klinik Hewan</p>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <div class="navbar-custom mb-4">
            <h5>@yield('page-title', 'Dashboard Admin')</h5>
        </div>

        @yield('content')
    </div>

    <!-- Bootstrap Bundle with Popper (WAJIB!) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
