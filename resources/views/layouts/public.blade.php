@php
    $companyName = \App\Models\Setting::companyName();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Buku Tamu') · {{ $companyName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand public-nav no-print py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold me-2 text-truncate" href="{{ route('guestbook.create') }}">
                @include('partials.logo', ['class' => 'brand-mark-sm'])
                <span class="lh-sm overflow-hidden">
                    <span class="d-block text-truncate">{{ $companyName }}</span>
                    <span class="d-block small fw-normal text-secondary">Buku Tamu Digital</span>
                </span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill badge-soft-success d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-broadcast"></i> Terbuka
                </span>
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary text-nowrap">
                    <i class="bi bi-shield-lock me-1"></i> Login<span class="d-none d-sm-inline"> Petugas</span>
                </a>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="mt-auto py-4 text-center small text-secondary no-print">
        &copy; {{ now()->year }} {{ $companyName }} · Sistem Buku Tamu
    </footer>

    @stack('scripts')
</body>
</html>
