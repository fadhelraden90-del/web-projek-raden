@extends('layouts.public')

@section('title', 'Bukti Kunjungan')
@section('content')
    <div class="container py-5">
        <div class="receipt-card">
            <div class="receipt-head">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="small text-uppercase text-white-50" style="letter-spacing:.08em;">Bukti Kunjungan</div>
                        <h1 class="h4 fw-semibold mb-0">{{ $companyName }}</h1>
                        <div class="small text-white-50 mt-1">
                            {{ $companyAddress }}@if ($companyPhone && $companyPhone !== '-') · {{ $companyPhone }} @endif
                        </div>
                    </div>
                    <span class="badge bg-white text-primary fw-semibold">
                        <i class="bi bi-check-circle-fill me-1"></i> Terdaftar
                    </span>
                </div>
            </div>

            <div class="card-body p-4">
                @if (session('success'))
                    <div class="alert alert-success small d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>{{ session('success') }}
                    </div>
                @endif

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="small text-secondary mb-1">Nama Tamu</div>
                            <div class="fw-semibold">{{ $visit->guest->name }}</div>
                            <div class="small text-secondary">{{ $visit->guest->institution?->name ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="small text-secondary mb-1">Bertemu Dengan</div>
                            <div class="fw-semibold">{{ $visit->recipient_name ?: ($visit->employee?->name ?? '-') }}</div>
                            <div class="small text-secondary">{{ $visit->employee?->position ?? 'Penerima tamu' }}</div>
                        </div>
                    </div>
                </div>

                <dl class="row detail-list mb-0">
                    <div class="col-sm-6">
                        <dt>Keperluan</dt>
                        <dd>{{ $visit->purpose }}</dd>
                    </div>
                    <div class="col-sm-6">
                        <dt>Tujuan Kunjungan</dt>
                        <dd>{{ $visit->objective }}</dd>
                    </div>
                    <div class="col-sm-4">
                        <dt>Tanggal</dt>
                        <dd>{{ $visit->visit_date->isoFormat('dddd, D MMMM Y') }}</dd>
                    </div>
                    <div class="col-sm-4">
                        <dt>Jam Datang</dt>
                        <dd>{{ $visit->checkInLabel() }}</dd>
                    </div>
                    <div class="col-sm-4">
                        <dt>Jam Pulang</dt>
                        <dd>{{ $visit->checkOutLabel() }}</dd>
                    </div>
                    <div class="col-sm-4">
                        <dt>Jumlah Orang</dt>
                        <dd>{{ $visit->visitor_count }} orang</dd>
                    </div>
                    <div class="col-sm-4">
                        <dt>Telepon</dt>
                        <dd>{{ $visit->guest->phone ?? '-' }}</dd>
                    </div>
                    <div class="col-sm-4">
                        <dt>Status</dt>
                        <dd>
                            @if ($visit->isStillVisiting())
                                <span class="badge badge-soft-warning">{{ $visit->statusLabel() }}</span>
                            @else
                                <span class="badge badge-soft-success">{{ $visit->statusLabel() }}</span>
                            @endif
                        </dd>
                    </div>
                    @if ($visit->message)
                        <div class="col-12">
                            <dt>Pesan / Catatan</dt>
                            <dd class="mb-0">{{ $visit->message }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="bg-body-tertiary rounded-3 p-3 mt-4">
                    <div class="small text-secondary mb-1">Nomor bukti</div>
                    <div class="receipt-token">{{ $visit->receipt_token }}</div>
                </div>

                @php $receiptNote = \App\Models\Setting::get('receipt_note'); @endphp
                @if ($receiptNote)
                    <p class="small text-secondary mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>{{ $receiptNote }}
                    </p>
                @endif

                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top no-print">
                    <a href="{{ route('guestbook.create') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="button" class="btn btn-primary" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Cetak Bukti
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
