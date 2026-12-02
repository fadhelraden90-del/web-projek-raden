@php
    $hasLogo = file_exists(public_path('images/logo.png'));
@endphp

<span class="brand-mark {{ $hasLogo ? 'brand-mark-logo' : '' }} {{ $class ?? '' }}">
    @if ($hasLogo)
        <img src="{{ asset('images/logo.png') }}" alt="Logo {{ \App\Models\Setting::companyName() }}">
    @else
        <i class="bi bi-journal-bookmark-fill"></i>
    @endif
</span>
