@php
    $companyName = \App\Models\Setting::companyName();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · {{ $companyName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="d-flex align-items-center gap-2 mb-4">
                @include('partials.logo', ['class' => 'brand-mark-lg'])
                <div>
                    <div class="fw-semibold">{{ $companyName }}</div>
                    <div class="text-secondary small">Buku Tamu · Area Administrator</div>
                </div>
            </div>

            <h1 class="h4 fw-semibold mb-1">Masuk ke dashboard</h1>
            <p class="text-secondary small mb-4">Gunakan akun petugas atau administrator yang terdaftar.</p>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success small">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@perusahaan.co.id" required autofocus autocomplete="username">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="••••••••" required autocomplete="current-password">
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('guestbook.create') }}" class="small">Form buku tamu</a>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            @if (app()->isLocal())
                <div class="border rounded-3 bg-body-tertiary p-3 mt-4 small text-secondary">
                    <div class="fw-semibold text-body mb-1">Akun demo (seeder)</div>
                    <div>Admin: <code>admin@radenbukutamu.test</code> / <code>password</code></div>
                    <div>Petugas: <code>petugas@radenbukutamu.test</code> / <code>password</code></div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
