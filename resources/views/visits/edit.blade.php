@extends('layouts.app')

@section('title', 'Edit Kunjungan')
@section('heading', 'Edit Kunjungan')
@section('subheading', 'Perbarui data kunjungan {{ $visit->guest->name }}.')

@section('content')
    <form method="POST" action="{{ route('admin.visits.update', $visit) }}">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil-square me-1 text-primary"></i> Data Kunjungan
            </div>
            <div class="card-body">
                @include('visits._fields')
            </div>
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between gap-2 py-3">
                <a href="{{ route('admin.visits.show', $visit) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.visits.destroy', $visit) }}"
          data-confirm="Hapus data kunjungan ini? Tindakan ini tidak dapat dibatalkan." class="mt-3">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-trash me-1"></i> Hapus Kunjungan
        </button>
    </form>
@endsection
