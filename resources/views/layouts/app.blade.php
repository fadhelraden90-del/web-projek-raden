@php
    $user = auth()->user();
    $companyName = \App\Models\Setting::companyName();
    $navGroups = [
        [
            'label' => 'Operasional',
            'items' => [
                ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
                ['route' => 'admin.visits.index', 'pattern' => 'admin.visits.*', 'icon' => 'bi-journal-text', 'label' => 'Kunjungan'],
                ['route' => 'admin.visits.create', 'pattern' => 'admin.visits.create', 'icon' => 'bi-plus-square', 'label' => 'Input Kunjungan'],
            ],
        ],
    ];

    if ($user?->isAdmin()) {
        $navGroups[] = [
            'label' => 'Master Data',
            'items' => [
                ['route' => 'admin.institutions.index', 'pattern' => 'admin.institutions.*', 'icon' => 'bi-building', 'label' => 'Instansi'],
                ['route' => 'admin.employees.index', 'pattern' => 'admin.employees.*', 'icon' => 'bi-people', 'label' => 'Pegawai'],
                ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'bi-person-badge', 'label' => 'Pengguna'],
            ],
        ];

        $navGroups[] = [
            'label' => 'Analitik & Sistem',
            'items' => [
                ['route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'icon' => 'bi-file-earmark-bar-graph', 'label' => 'Laporan'],
                ['route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'icon' => 'bi-gear', 'label' => 'Pengaturan'],
            ],
        ];
    } else {
        $navGroups[] = [
            'label' => 'Akun',
            'items' => [
                ['route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'icon' => 'bi-gear', 'label' => 'Pengaturan'],
            ],
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ $companyName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <div class="sidebar-backdrop"></div>

        <aside class="app-sidebar">
            <div class="brand">
                @include('partials.logo')
                <span>
                    <span class="d-block small text-uppercase text-secondary" style="letter-spacing:.08em; font-size:.65rem;">Buku Tamu</span>
                    {{ $companyName }}
                </span>
            </div>

            <nav class="nav flex-column pb-3">
                @foreach ($navGroups as $group)
                    <div class="nav-label">{{ $group['label'] }}</div>
                    @foreach ($group['items'] as $item)
                        <a class="nav-link {{ request()->routeIs($item['pattern']) ? 'active' : '' }}"
                           href="{{ route($item['route']) }}">
                            <i class="bi {{ $item['icon'] }}"></i>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                @endforeach

                <div class="nav-label">Publik</div>
                <a class="nav-link" href="{{ route('guestbook.create') }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right"></i>
                    Form Buku Tamu
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="d-flex align-items-center gap-2 mb-2 px-2">
                    <span class="avatar-circle bg-primary-subtle text-primary">{{ strtoupper(mb_substr($user->name ?? '?', 0, 1)) }}</span>
                    <span class="min-w-0">
                        <span class="d-block text-white small fw-semibold text-truncate">{{ $user->name ?? '-' }}</span>
                        <span class="d-block small text-secondary text-truncate">{{ $user->roleLabel() ?? '-' }}</span>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="app-main">
            <header class="app-topbar no-print">
                <button type="button" class="btn btn-light d-lg-none" data-sidebar-toggle aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>

                <div class="flex-grow-1 min-w-0">
                    <h1 class="page-title text-truncate">@yield('heading', 'Dashboard')</h1>
                    @hasSection('subheading')
                        <p class="page-subtitle text-truncate">@yield('subheading')</p>
                    @endif
                </div>

                <div class="d-none d-md-flex align-items-center gap-3">
                    <span class="text-secondary small">
                        <i class="bi bi-calendar3 me-1"></i>{{ now()->isoFormat('dddd, D MMMM Y') }}
                    </span>
                    <a href="{{ route('guestbook.create') }}" class="btn btn-primary btn-sm" target="_blank" rel="noopener">
                        <i class="bi bi-plus-lg me-1"></i> Buku Tamu
                    </a>
                </div>
            </header>

            <main class="app-content">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
