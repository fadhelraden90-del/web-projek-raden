@extends('layouts.app')

@section('title', 'Edit Pegawai')
@section('heading', 'Edit Pegawai')
@section('subheading', $employee->name)

@section('content')
    <form method="POST" action="{{ route('admin.employees.update', $employee) }}">
        @csrf
        @method('PUT')
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-1 text-primary"></i> Data Pegawai</div>
            <div class="card-body">
                @include('employees._form')
            </div>
            <div class="card-footer bg-white d-flex justify-content-between gap-2 py-3">
                <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            </div>
        </div>
    </form>
@endsection
