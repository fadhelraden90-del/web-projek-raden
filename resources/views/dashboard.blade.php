@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan aktivitas kunjungan tamu perusahaan.')

@section('content')
    @php
        $maxPurpose = max(1, $purposeBreakdown->max('total') ?? 0);
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people-fill"></i></span>
                    <span class="badge badge-soft-primary">Total</span>
                </div>
                <div class="stat-value">{{ number_format($stats['total'], 0, ',', '.') }}</div>
                <div class="stat-label">Seluruh kunjungan tercatat</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-calendar-check-fill"></i></span>
                    <span class="badge badge-soft-success">Hari ini</span>
                </div>
                <div class="stat-value">{{ number_format($stats['today'], 0, ',', '.') }}</div>
                <div class="stat-label">Kunjungan hari ini</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-hourglass-split"></i></span>
                    <span class="badge badge-soft-warning">Aktif</span>
                </div>
                <div class="stat-value">{{ number_format($stats['visiting'], 0, ',', '.') }}</div>
                <div class="stat-label">Tamu masih di dalam area</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-icon bg-info-subtle text-info-emphasis"><i class="bi bi-calendar3"></i></span>
                    <span class="badge badge-soft-secondary">Bulan ini</span>
                </div>
                <div class="stat-value">{{ number_format($stats['month'], 0, ',', '.') }}</div>
                <div class="stat-label">Kunjungan bulan berjalan</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-pie-chart me-1 text-primary"></i> Keperluan Kunjungan</div>
                <div class="card-body">
                    @forelse ($purposeBreakdown as $purpose)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-truncate pe-2">{{ $purpose->purpose }}</span>
                                <span class="fw-semibold">{{ $purpose->total }}</span>
                            </div>
                            <div class="progress" style="height:6px;">
                                <div class="progress-bar" role="progressbar"
                                     style="width: {{ ($purpose->total / $maxPurpose) * 100 }}%;"
                                     aria-valuenow="{{ $purpose->total }}" aria-valuemin="0" aria-valuemax="{{ $maxPurpose }}"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-secondary small mb-0">Belum ada data kunjungan.</p>
                    @endforelse

                    <hr class="my-3">
                    <div class="d-flex justify-content-between small text-secondary">
                        <span><i class="bi bi-building me-1"></i>Instansi terdaftar</span>
                        <span class="fw-semibold text-body">{{ $counts['institutions'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between small text-secondary mt-2">
                        <span><i class="bi bi-people me-1"></i>Pegawai aktif</span>
                        <span class="fw-semibold text-body">{{ $counts['employees'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-clock-history me-1 text-primary"></i> Kunjungan Terbaru</span>
            <a href="{{ route('admin.visits.index') }}" class="small fw-normal">Semua kunjungan</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Tamu</th>
                        <th>Instansi</th>
                        <th>Keperluan</th>
                        <th>Tujuan</th>
                        <th>Tanggal</th>
                        <th>Masuk</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentVisits as $visit)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $visit->guest->name }}</div>
                                <div class="small text-secondary">{{ $visit->guest->phone ?? '-' }}</div>
                            </td>
                            <td class="small">{{ $visit->guest->institution?->name ?? '-' }}</td>
                            <td class="small">{{ $visit->purpose }}</td>
                            <td class="small">{{ $visit->recipient_name ?: ($visit->employee?->name ?? '-') }}</td>
                            <td class="small text-nowrap">{{ $visit->visit_date->isoFormat('D MMM Y') }}</td>
                            <td class="small">{{ $visit->checkInLabel() }}</td>
                            <td>
                                @if ($visit->isStillVisiting())
                                    <span class="badge badge-soft-warning">{{ $visit->statusLabel() }}</span>
                                @else
                                    <span class="badge badge-soft-success">{{ $visit->statusLabel() }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.visits.show', $visit) }}" class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">
                                Belum ada kunjungan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
