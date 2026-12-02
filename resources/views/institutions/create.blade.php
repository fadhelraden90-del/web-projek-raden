@extends('layouts.app')

@section('title', 'Tambah Instansi')
@section('heading', 'Tambah Instansi')
@section('subheading', 'Daftarkan instansi baru agar tamu dapat memilihnya.')

@section('content')
    <form method="POST" action="{{ route('admin.institutions.store') }}">
        @csrf
        <div class="card">
            <div class="card-header"><i class="bi bi-building-add me-1 text-primary"></i> Data Instansi</div>
            <div class="card-body">
                @include('institutions._form')
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2 py-3">
                <a href="{{ route('admin.institutions.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </div>
    </form>
@endsection
