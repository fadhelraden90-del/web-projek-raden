@extends('layouts.app')

@section('title', 'Tambah Pegawai')
@section('heading', 'Tambah Pegawai')
@section('subheading', 'Daftarkan pegawai yang biasa menerima tamu.')

@section('content')
    <form method="POST" action="{{ route('admin.employees.store') }}">
        @csrf
        <div class="card">
            <div class="card-header"><i class="bi bi-person-plus me-1 text-primary"></i> Data Pegawai</div>
            <div class="card-body">
                @include('employees._form')
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2 py-3">
                <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </div>
    </form>
@endsection
