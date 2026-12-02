@extends('layouts.app')

@section('title', 'Input Kunjungan')
@section('heading', 'Input Kunjungan')
@section('subheading', 'Catat kunjungan tamu yang datang langsung ke resepsionis.')

@section('content')
    <form method="POST" action="{{ route('admin.visits.store') }}">
        @csrf

        <div class="card">
            <div class="card-header">
                <i class="bi bi-person-plus me-1 text-primary"></i> Data Tamu &amp; Kunjungan
            </div>
            <div class="card-body">
                @include('visits._fields')
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2 py-3">
                <a href="{{ route('admin.visits.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Kunjungan
                </button>
            </div>
        </div>
    </form>
@endsection
