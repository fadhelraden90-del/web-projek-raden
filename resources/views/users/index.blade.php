@extends('layouts.app')

@section('title', 'Pengguna')
@section('heading', 'Kelola Pengguna')
@section('subheading', 'Akun petugas dan administrator sistem buku tamu.')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex flex-wrap gap-2">
            <div class="input-group" style="max-width: 300px;">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau email">
            </div>
            <select name="role" class="form-select" style="max-width: 170px;">
                <option value="">Semua role</option>
                <option value="admin" @selected(request('role') === 'admin')>Administrator</option>
                <option value="petugas" @selected(request('role') === 'petugas')>Petugas</option>
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if (request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Login Terakhir</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-circle">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                    <span class="fw-semibold">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="small">{{ $user->email }}</td>
                            <td class="small">{{ $user->phone ?? '-' }}</td>
                            <td>
                                @if ($user->isAdmin())
                                    <span class="badge badge-soft-primary">{{ $user->roleLabel() }}</span>
                                @else
                                    <span class="badge badge-soft-secondary">{{ $user->roleLabel() }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->is_active)
                                    <span class="badge badge-soft-success">Aktif</span>
                                @else
                                    <span class="badge badge-soft-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="small text-secondary">
                                {{ $user->last_login_at?->isoFormat('D MMM Y · HH:mm') ?? 'Belum pernah' }}
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @unless ($user->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline"
                                          data-confirm="Hapus akun {{ $user->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="bi bi-person-badge fs-3 d-block mb-2"></i>
                                Tidak ada pengguna yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="card-footer bg-white py-3">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
