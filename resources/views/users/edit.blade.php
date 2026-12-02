@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('heading', 'Edit Pengguna')
@section('subheading', $user->name.' · '.$user->email)

@section('content')
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-1 text-primary"></i> Data Akun</div>
            <div class="card-body">
                @include('users._form')
            </div>
            <div class="card-footer bg-white d-flex justify-content-between gap-2 py-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            </div>
        </div>
    </form>
@endsection
