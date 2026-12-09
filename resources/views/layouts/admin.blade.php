<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
    <title>@yield('title') · Viznoe Music</title>
</head>
<body>
<div class="admin-shell">
    <aside class="side">
        <a class="wordmark" href="{{ route('admin.dashboard') }}">Viznoe Music</a>
        <nav aria-label="Menu administrator">
            @foreach (['dashboard' => 'Dashboard', 'instruments.index' => 'Alat musik', 'profile.index' => 'Profil perusahaan', 'articles.index' => 'Artikel', 'galleries.index' => 'Galeri'] as $page => $label)
                <a @class(['nav-link', 'active' => request()->routeIs('admin.'.strtok($page, '.').'*')]) href="{{ route('admin.'.$page) }}">{{ $label }}</a>
            @endforeach
            <a class="nav-link" href="{{ route('home') }}">Lihat situs publik ↗</a>
        </nav>
        <form action="{{ route('logout') }}" method="post">@csrf <button class="btn btn-outline-light btn-sm">Keluar</button></form>
    </aside>
    <main>
        <header class="page-header"><h1 class="mb-0">@yield('title')</h1></header>
        <div class="content">
            @if (session('status')) <p class="alert alert-success" role="status">{{ session('status') }}</p> @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
