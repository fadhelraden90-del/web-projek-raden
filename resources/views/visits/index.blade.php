@extends('layouts.app')

@section('title', 'Kunjungan')
@section('heading', 'Data Kunjungan')
@section('subheading', 'Kelola seluruh catatan kunjungan tamu perusahaan.')

@section('content')
    @php $isAdmin = auth()->user()->isAdmin(); @endphp

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.visits.index') }}" class="row g-2 align-items-end">
                <div class="col-lg-3 col-md-6">
                    <label for="search" class="form-label small fw-semibold">Cari tamu</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" id="search" value="{{ $filters['search'] ?? '' }}"
                               class="form-control" placeholder="Nama atau nomor telepon">
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 col-6">
                    <label for="date_from" class="form-label small fw-semibold">Dari tanggal</label>
                    <input type="date" name="date_from" id="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control">
                </div>

                <div class="col-lg-2 col-md-3 col-6">
                    <label for="date_to" class="form-label small fw-semibold">Sampai tanggal</label>
                    <input type="date" name="date_to" id="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control">
                </div>

                <div class="col-lg-2 col-md-4">
                    <label for="institution_id" class="form-label small fw-semibold">Instansi</label>
                    <select name="institution_id" id="institution_id" class="form-select">
                        <option value="">Semua instansi</option>
                        @foreach ($institutions as $institution)
                            <option value="{{ $institution->id }}" @selected(($filters['institution_id'] ?? null) == $institution->id)>
                                {{ $institution->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label for="employee_id" class="form-label small fw-semibold">Pegawai</label>
                    <select name="employee_id" id="employee_id" class="form-select">
                        <option value="">Semua pegawai</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" @selected(($filters['employee_id'] ?? null) == $employee->id)>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label for="purpose" class="form-label small fw-semibold">Keperluan</label>
                    <select name="purpose" id="purpose" class="form-select">
                        <option value="">Semua keperluan</option>
                        @foreach ($purposes as $purpose)
                            <option value="{{ $purpose }}" @selected(($filters['purpose'] ?? null) === $purpose)>{{ $purpose }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label for="status" class="form-label small fw-semibold">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua status</option>
                        <option value="berkunjung" @selected(($filters['status'] ?? null) === 'berkunjung')>Sedang Berkunjung</option>
                        <option value="selesai" @selected(($filters['status'] ?? null) === 'selesai')>Selesai</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.visits.index') }}" class="btn btn-outline-secondary" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="text-secondary small">
            Menampilkan <strong>{{ $visits->firstItem() ?? 0 }}</strong>–<strong>{{ $visits->lastItem() ?? 0 }}</strong>
            dari <strong>{{ $visits->total() }}</strong> kunjungan ·
            total <strong>{{ number_format($totalVisitors, 0, ',', '.') }}</strong> pengunjung
        </div>
        <a href="{{ route('admin.visits.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kunjungan
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Tamu</th>
                        <th>Instansi</th>
                        <th>Keperluan</th>
                        <th>Dituju</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Masuk / Pulang</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($visits as $visit)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $visit->guest->name }}</div>
                                <div class="small text-secondary">{{ $visit->guest->phone ?? '-' }}</div>
                            </td>
                            <td class="small">{{ $visit->guest->institution?->name ?? '-' }}</td>
                            <td class="small">{{ $visit->purpose }}</td>
                            <td class="small">{{ $visit->recipient_name ?: ($visit->employee?->name ?? '-') }}</td>
                            <td class="small text-center">{{ $visit->visitor_count }}</td>
                            <td class="small text-nowrap">{{ $visit->visit_date->isoFormat('D MMM Y') }}</td>
                            <td class="small text-nowrap">
                                <span class="text-success">{{ $visit->checkInLabel() }}</span>
                                <span class="text-secondary">/</span>
                                {{ $visit->checkOutLabel() }}
                            </td>
                            <td>
                                @if ($visit->isStillVisiting())
                                    <span class="badge badge-soft-warning">{{ $visit->statusLabel() }}</span>
                                @else
                                    <span class="badge badge-soft-success">{{ $visit->statusLabel() }}</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.visits.show', $visit) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if ($isAdmin)
                                    <a href="{{ route('admin.visits.edit', $visit) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-secondary">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Tidak ada data kunjungan yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($visits->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $visits->links() }}
            </div>
        @endif
    </div>
@endsection
