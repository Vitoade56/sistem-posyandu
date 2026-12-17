<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PosyanduCare')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
<<<<<<< HEAD
            <a class="navbar-brand" href="{{ route('children.index') }}">Posyandu – Data Balita</a>
            <div class="navbar-nav flex-row gap-3 me-auto ms-4">
                <a class="nav-link {{ request()->routeIs('main-dashboard') ? 'active' : '' }}" href="{{ route('main-dashboard') }}">Beranda</a>
                <a class="nav-link {{ request()->routeIs('children.*') ? 'active' : '' }}" href="{{ route('children.index') }}">Balita</a>
                <a class="nav-link {{ request()->routeIs('growth-records.dashboard') ? 'active' : '' }}" href="{{ route('growth-records.dashboard') }}">Dashboard Gizi</a>
                <a class="nav-link {{ request()->routeIs('growth-records.index', 'growth-records.create', 'growth-records.edit', 'growth-records.show', 'growth-records.history') ? 'active' : '' }}" href="{{ route('growth-records.index') }}">Pemeriksaan</a>
                <a class="nav-link {{ request()->routeIs('immunizations.*') ? 'active' : '' }}" href="{{ route('immunizations.index') }}">Imunisasi</a>
=======
            <a class="navbar-brand" href="{{ route('children.index') }}">
                PosyanduCare
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav me-auto gap-lg-2">
                    <a class="nav-link {{ request()->routeIs('children.*') ? 'active' : '' }}"
                       href="{{ route('children.index') }}">Balita</a>

                    <a class="nav-link {{ request()->routeIs('growth-records.dashboard') ? 'active' : '' }}"
                       href="{{ route('growth-records.dashboard') }}">Dashboard Gizi</a>

                    <a class="nav-link {{ request()->routeIs('growth-records.*') && !request()->routeIs('growth-records.dashboard') ? 'active' : '' }}"
                       href="{{ route('growth-records.index') }}">Pemeriksaan</a>

                    <a class="nav-link {{ request()->routeIs('immunizations.*') ? 'active' : '' }}"
                       href="{{ route('immunizations.index') }}">Imunisasi</a>

                    <a class="nav-link {{ request()->routeIs('consultations.*') ? 'active' : '' }}"
                       href="{{ route('consultations.index') }}">Konsultasi Bidan</a>
                </div>

                @auth
                    <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                        <div class="text-white text-lg-end">
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <small>
                                {{ ucfirst(auth()->user()->role) }}
                            </small>
                        </div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm">
                                Logout
                            </button>
                        </form>
                    </div>
                @endauth
>>>>>>> 902a0866ad81a746a45dd93eb2d449a2a1d28c96
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>