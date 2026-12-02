@extends('layouts.app')

@section('title', 'Laporan')
@section('heading', 'Laporan Kunjungan')
@section('subheading', $label)

@section('content')
    @php
        $query = request()->query();
    @endphp

    <div class="card mb-4 no-print">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="period" class="form-label small fw-semibold">Periode</label>
                    <select name="period" id="period" class="form-select" data-report-period>
                        <option value="harian" @selected($period === 'harian')>Harian</option>
                        <option value="mingguan" @selected($period === 'mingguan')>Mingguan</option>
                        <option value="bulanan" @selected($period === 'bulanan')>Bulanan</option>
                        <option value="rentang" @selected($period === 'rentang')>Rentang Tanggal</option>
                    </select>
                </div>

                <div class="col-md-3" data-period-field="harian mingguan">
                    <label for="date" class="form-label small fw-semibold">Tanggal acuan</label>
                    <input type="date" name="date" id="date" value="{{ request('date', $start->toDateString()) }}" class="form-control">
                </div>

                <div class="col-md-3" data-period-field="bulanan">
                    <label for="month" class="form-label small fw-semibold">Bulan</label>
                    <input type="month" name="month" id="month" value="{{ request('month', $start->format('Y-m')) }}" class="form-control">
                </div>

                <div class="col-md-3" data-period-field="rentang">
                    <label for="date_from" class="form-label small fw-semibold">Dari tanggal</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from', $start->toDateString()) }}" class="form-control">
                </div>

                <div class="col-md-3" data-period-field="rentang">
                    <label for="date_to" class="form-label small fw-semibold">Sampai tanggal</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to', $end->toDateString()) }}" class="form-control">
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i> Tampilkan
                    </button>
                </div>
            </form>

            <hr class="my-3">

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.reports.print', $query) }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-printer me-1"></i> Cetak
                </a>
                <a href="{{ route('admin.reports.pdf', $query) }}" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF
                </a>
                <a href="{{ route('admin.reports.excel', $query) }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-label mb-1">Total kunjungan</div>
                <div class="stat-value">{{ number_format($summary['total'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-label mb-1">Total pengunjung</div>
                <div class="stat-value">{{ number_format($summary['visitors'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-label mb-1">Selesai</div>
                <div class="stat-value text-success">{{ number_format($summary['completed'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-label mb-1">Masih berkunjung</div>
                <div class="stat-value text-warning-emphasis">{{ number_format($summary['visiting'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-1 text-primary"></i> Rincian Kunjungan</span>
            <span class="small text-secondary fw-normal">
                {{ $start->isoFormat('D MMM Y') }} — {{ $end->isoFormat('D MMM Y') }}
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Nama Tamu</th>
                        <th>Instansi</th>
                        <th>Telepon</th>
                        <th>Dituju</th>
                        <th>Keperluan</th>
                        <th class="text-center">Jumlah</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($visits as $index => $visit)
                        <tr>
                            <td class="small text-secondary">{{ $index + 1 }}</td>
                            <td class="small text-nowrap">{{ $visit->visit_date->isoFormat('D MMM Y') }}</td>
                            <td class="fw-semibold">{{ $visit->guest->name }}</td>
                            <td class="small">{{ $visit->guest->institution?->name ?? '-' }}</td>
                            <td class="small">{{ $visit->guest->phone ?? '-' }}</td>
                            <td class="small">{{ $visit->recipient_name ?: ($visit->employee?->name ?? '-') }}</td>
                            <td class="small">{{ $visit->purpose }}</td>
                            <td class="text-center small">{{ $visit->visitor_count }}</td>
                            <td class="small">{{ $visit->checkInLabel() }}</td>
                            <td class="small">{{ $visit->checkOutLabel() }}</td>
                            <td>
                                @if ($visit->isStillVisiting())
                                    <span class="badge badge-soft-warning">{{ $visit->statusLabel() }}</span>
                                @else
                                    <span class="badge badge-soft-success">{{ $visit->statusLabel() }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-secondary">
                                <i class="bi bi-file-earmark-x fs-3 d-block mb-2"></i>
                                Tidak ada kunjungan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white py-3 small text-secondary">
            {{ $periodLabel }} · dicetak {{ now()->isoFormat('D MMMM Y · HH:mm') }}
        </div>
    </div>
@endsection
