@extends('layouts.app')

@section('title', 'Detail Kunjungan')
@section('heading', 'Detail Kunjungan')
@section('subheading', $visit->guest->name.' · '.$visit->visit_date->isoFormat('dddd, D MMMM Y'))

@section('content')
    @php $isAdmin = auth()->user()->isAdmin(); @endphp

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-vcard me-1 text-primary"></i> Informasi Tamu</span>
                    @if ($visit->isStillVisiting())
                        <span class="badge badge-soft-warning">{{ $visit->statusLabel() }}</span>
                    @else
                        <span class="badge badge-soft-success">{{ $visit->statusLabel() }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <dl class="row detail-list mb-0">
                        <div class="col-sm-6"><dt>Nama Tamu</dt><dd>{{ $visit->guest->name }}</dd></div>
                        <div class="col-sm-6"><dt>Instansi</dt><dd>{{ $visit->guest->institution?->name ?? '-' }}</dd></div>
                        <div class="col-sm-6"><dt>Telepon</dt><dd>{{ $visit->guest->phone ?? '-' }}</dd></div>
                        <div class="col-sm-6"><dt>Email</dt><dd>{{ $visit->guest->email ?? '-' }}</dd></div>
                        <div class="col-sm-6">
                            <dt>Alamat Instansi</dt>
                            <dd class="mb-0">{{ $visit->guest->institution?->address ?? '-' }}</dd>
                        </div>
                        <div class="col-sm-6">
                            <dt>Kunjungan Sebelumnya</dt>
                            <dd class="mb-0">{{ max(0, $visit->guest->visits()->count() - 1) }} kali</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><i class="bi bi-journal-text me-1 text-primary"></i> Detail Kunjungan</div>
                <div class="card-body">
                    <dl class="row detail-list mb-0">
                        <div class="col-sm-6"><dt>Keperluan</dt><dd>{{ $visit->purpose }}</dd></div>
                        <div class="col-sm-6"><dt>Jumlah Orang</dt><dd>{{ $visit->visitor_count }} orang</dd></div>
                        <div class="col-12"><dt>Tujuan Kunjungan</dt><dd>{{ $visit->objective }}</dd></div>
                        <div class="col-sm-6"><dt>Pegawai yang Dituju</dt><dd>{{ $visit->employee?->name ?? '-' }}</dd></div>
                        <div class="col-sm-6"><dt>Nama Penerima</dt><dd>{{ $visit->recipient_name ?: '-' }}</dd></div>
                        <div class="col-sm-4"><dt>Tanggal</dt><dd>{{ $visit->visit_date->isoFormat('D MMMM Y') }}</dd></div>
                        <div class="col-sm-4"><dt>Jam Datang</dt><dd>{{ $visit->checkInLabel() }}</dd></div>
                        <div class="col-sm-4"><dt>Jam Pulang</dt><dd>{{ $visit->checkOutLabel() }}</dd></div>
                        <div class="col-sm-4"><dt>Durasi</dt><dd>{{ $visit->durationLabel() }}</dd></div>
                        <div class="col-sm-4"><dt>Dicatat oleh</dt><dd>{{ $visit->creator?->name ?? 'Tamu (form publik)' }}</dd></div>
                        <div class="col-sm-4"><dt>Terakhir diperbarui</dt><dd>{{ $visit->updated_at->isoFormat('D MMM Y · HH:mm') }}</dd></div>
                        @if ($visit->message)
                            <div class="col-12"><dt>Pesan / Catatan</dt><dd class="mb-0">{{ $visit->message }}</dd></div>
                        @endif
                    </dl>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap gap-2 py-3">
                    <a href="{{ route('admin.visits.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Daftar Kunjungan
                    </a>
                    <a href="{{ route('guestbook.receipt', $visit->receipt_token) }}" target="_blank" rel="noopener" class="btn btn-outline-primary">
                        <i class="bi bi-receipt me-1"></i> Lihat Bukti
                    </a>
                    @if ($isAdmin)
                        <a href="{{ route('admin.visits.edit', $visit) }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.visits.destroy', $visit) }}" class="ms-auto"
                              data-confirm="Hapus data kunjungan ini? Tindakan ini tidak dapat dibatalkan.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            @if ($visit->isStillVisiting())
                <div class="card">
                    <div class="card-header"><i class="bi bi-box-arrow-right me-1 text-primary"></i> Catat Jam Pulang</div>
                    <div class="card-body">
                        <p class="small text-secondary">
                            Tamu ini tercatat masuk pukul <strong>{{ $visit->checkInLabel() }}</strong>.
                        </p>
                        <form method="POST" action="{{ route('admin.visits.checkout', $visit) }}">
                            @csrf
                            <label for="check_out" class="form-label small fw-semibold">Jam kepulangan</label>
                            <input type="time" name="check_out" id="check_out"
                                   value="{{ old('check_out', now()->format('H:i')) }}"
                                   class="form-control @error('check_out') is-invalid @enderror" required>
                            @error('check_out') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <button type="submit" class="btn btn-primary w-100 mt-3">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Kepulangan
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-check-circle-fill text-success fs-2"></i>
                        <p class="fw-semibold mt-2 mb-1">Kunjungan selesai</p>
                        <p class="small text-secondary mb-0">
                            Tamu pulang pukul {{ $visit->checkOutLabel() }} dengan durasi {{ $visit->durationLabel() }}.
                        </p>
                    </div>
                </div>
            @endif

            <div class="card mt-3">
                <div class="card-header"><i class="bi bi-upc-scan me-1 text-primary"></i> Nomor Bukti</div>
                <div class="card-body">
                    <div class="receipt-token text-secondary">{{ $visit->receipt_token }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
