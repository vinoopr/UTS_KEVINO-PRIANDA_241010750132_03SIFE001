<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Viznoe Music - Official Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

        body {
            background-color: #F4F1EA;
            color: #2C2621;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        .navbar-custom {
            background-color: #7A6C5D;
            padding: 15px 0;
        }
        .navbar-custom .navbar-brand {
            color: #FFFFFF;
            letter-spacing: 2px;
            font-weight: bold;
            font-size: 1.4rem;
        }
        .navbar-custom > .container {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr);
            align-items: center;
            gap: .5rem;
        }
        @media (max-width: 767px) {
            .navbar-custom > .container { grid-template-columns: minmax(0, 1fr); }
        }
        .navbar-custom .nav-link {
            color: #E8E5DF;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .navbar-custom .nav-link:hover {
            color: #FFFFFF;
        }
        .navbar-custom .navbar-nav {
            flex-direction: row;
            align-items: stretch;
            justify-content: flex-end;
            gap: clamp(.25rem, 2vw, 1.5rem);
        }
        .navbar-custom .nav-item {
            min-width: 0;
        }
        .navbar-custom .nav-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            height: 100%;
            text-align: center;
            overflow-wrap: anywhere;
        }
        @media (max-width: 575px) {
            .navbar-custom .navbar-nav { justify-content: space-between; }
            .navbar-custom .nav-link { font-size: .875rem; }
        }
        .card-custom {
            border: none;
            background-color: #FFFFFF;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .card-custom:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(44, 38, 33, 0.15);
        }
        .btn-earth {
            background-color: #5C4F45;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }
        .btn-earth:hover {
            background-color: #3E342D;
            color: #fff;
        }
        .price-text {
            color: #9A5A42;
            font-weight: 700;
            font-size: 1.25rem;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- BAGIAN NAVIGASI -->
    <nav class="navbar navbar-custom mb-5 shadow-sm" data-bs-theme="dark" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand text-uppercase" href="{{ route('home') }}">Viznoe Music</a>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('instruments.index') }}">Katalog Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('company.profile') }}" @if(request()->routeIs('company.profile')) aria-current="page" @endif>Profil Perusahaan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container flex-grow-1 mb-5">
        @yield('content')
    </div>

    <footer class="text-center py-4" style="background-color: #2C2621; color: #F4F1EA;">
        <p class="mb-0 text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">
            &copy; 2026 Viznoe Music | Power by Kevino
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
