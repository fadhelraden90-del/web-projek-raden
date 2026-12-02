@extends('layouts.app')

@section('title', 'Pegawai')
@section('heading', 'Data Pegawai')
@section('subheading', 'Pegawai yang dapat menjadi tujuan kunjungan tamu.')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form method="GET" action="{{ route('admin.employees.index') }}" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="Cari nama, jabatan, atau departemen">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if (request('search'))
                <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Tambah Pegawai
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Departemen</th>
                        <th>Kontak</th>
                        <th class="text-center">Kunjungan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td class="fw-semibold">{{ $employee->name }}</td>
                            <td class="small">{{ $employee->position ?? '-' }}</td>
                            <td class="small">{{ $employee->department ?? '-' }}</td>
                            <td class="small">
                                <div>{{ $employee->phone ?? '-' }}</div>
                                <div class="text-secondary">{{ $employee->email ?? '' }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-soft-primary">{{ $employee->visits_count }}</span>
                            </td>
                            <td>
                                @if ($employee->is_active)
                                    <span class="badge badge-soft-success">Aktif</span>
                                @else
                                    <span class="badge badge-soft-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" class="d-inline"
                                      data-confirm="Hapus pegawai {{ $employee->name }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                Belum ada data pegawai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <div class="card-footer bg-white py-3">{{ $employees->links() }}</div>
        @endif
    </div>
@endsection
