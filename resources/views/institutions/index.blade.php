@extends('layouts.app')

@section('title', 'Instansi')
@section('heading', 'Data Instansi')
@section('subheading', 'Daftar instansi asal tamu yang tercatat.')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form method="GET" action="{{ route('admin.institutions.index') }}" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama instansi">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if (request('search'))
                <a href="{{ route('admin.institutions.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.institutions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Instansi
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Nama Instansi</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th class="text-center">Tamu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($institutions as $institution)
                        <tr>
                            <td class="fw-semibold">{{ $institution->name }}</td>
                            <td class="small text-secondary">{{ $institution->address ?? '-' }}</td>
                            <td class="small">{{ $institution->phone ?? '-' }}</td>
                            <td class="small">{{ $institution->email ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge badge-soft-primary">{{ $institution->guests_count }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.institutions.edit', $institution) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.institutions.destroy', $institution) }}" class="d-inline"
                                      data-confirm="Hapus instansi {{ $institution->name }}?">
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
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-building fs-3 d-block mb-2"></i>
                                Belum ada data instansi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($institutions->hasPages())
            <div class="card-footer bg-white py-3">{{ $institutions->links() }}</div>
        @endif
    </div>
@endsection
