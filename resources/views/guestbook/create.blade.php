@extends('layouts.public')

@section('title', 'Isi Buku Tamu')
@section('content')
    <section class="public-hero">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <span class="hero-badge mb-3"><i class="bi bi-shield-check"></i> Buku Tamu Digital</span>
                    <h1 class="hero-title mb-3">
                        Selamat datang di<br>
                        <span class="accent">{{ $companyName }}</span>
                    </h1>
                    <p class="hero-lead mb-0">
                        Mohon lengkapi data kunjungan Anda. Setelah tersimpan, Anda akan menerima bukti
                        kunjungan yang dapat ditunjukkan kepada petugas resepsionis.
                    </p>

                    <div class="hero-meta">
                        @if ($companyAddress)
                            <span class="chip"><i class="bi bi-geo-alt"></i><span>{{ $companyAddress }}</span></span>
                        @endif
                        @if ($companyPhone)
                            <span class="chip"><i class="bi bi-telephone"></i><span>{{ $companyPhone }}</span></span>
                        @endif
                        <span class="chip"><i class="bi bi-calendar3"></i><span>{{ now()->isoFormat('dddd, D MMMM Y') }}</span></span>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-steps">
                        <div class="step">
                            <span class="step-no">1</span>
                            <div>
                                <div class="step-title">Isi formulir kunjungan</div>
                                <div class="step-text">Cukup nama, instansi, dan pegawai yang dituju.</div>
                            </div>
                        </div>
                        <div class="step">
                            <span class="step-no">2</span>
                            <div>
                                <div class="step-title">Simpan dan dapatkan bukti</div>
                                <div class="step-text">Bukti kunjungan langsung terbuka setelah data tersimpan.</div>
                            </div>
                        </div>
                        <div class="step">
                            <span class="step-no">3</span>
                            <div>
                                <div class="step-title">Tunjukkan ke petugas</div>
                                <div class="step-text">Tampilkan bukti kunjungan selama berada di area perusahaan.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container public-body">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @include('partials.flash')

                <div class="card">
                    <div class="card-header d-flex align-items-center gap-2">
                        <i class="bi bi-pencil-square text-primary"></i> Formulir Kunjungan
                        <span class="ms-auto small text-secondary fw-normal">{{ now()->isoFormat('D MMMM Y · HH:mm') }}</span>
                    </div>

                    <form method="POST" action="{{ route('guestbook.store') }}" class="card-body">
                        @csrf

                        {{-- Honeypot, tidak boleh diisi --}}
                        <div class="d-none" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Nama sesuai identitas" required maxlength="100">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="institution" class="form-label">Asal Instansi <span class="text-danger">*</span></label>
                                <input type="text" name="institution" id="institution" value="{{ old('institution') }}"
                                       class="form-control @error('institution') is-invalid @enderror"
                                       placeholder="Contoh: PT Maju Bersama" required maxlength="120">
                                @error('institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Telepon / WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       placeholder="08xxxxxxxxxx" required maxlength="20">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-secondary small">(opsional)</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="nama@instansi.co.id" maxlength="120">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="employee_id" class="form-label">Pegawai yang Dituju <span class="text-secondary small">(opsional)</span></label>
                                <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror">
                                    <option value="">— Pilih pegawai —</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                            {{ $employee->name }}{{ $employee->department ? ' · '.$employee->department : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="recipient_name" class="form-label">Nama Penerima / Penanggung Jawab <span class="text-danger">*</span></label>
                                <input type="text" name="recipient_name" id="recipient_name" value="{{ old('recipient_name') }}"
                                       class="form-control @error('recipient_name') is-invalid @enderror"
                                       placeholder="Siapa yang Anda temui" required maxlength="100">
                                @error('recipient_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="purpose" class="form-label">Keperluan Kunjungan <span class="text-danger">*</span></label>
                                <select name="purpose" id="purpose" class="form-select @error('purpose') is-invalid @enderror" required>
                                    <option value="">— Pilih keperluan —</option>
                                    @foreach ($purposes as $purpose)
                                        <option value="{{ $purpose }}" @selected(old('purpose') === $purpose)>{{ $purpose }}</option>
                                    @endforeach
                                </select>
                                @error('purpose') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="visitor_count" class="form-label">Jumlah Orang <span class="text-danger">*</span></label>
                                <input type="number" name="visitor_count" id="visitor_count" value="{{ old('visitor_count', 1) }}"
                                       class="form-control @error('visitor_count') is-invalid @enderror"
                                       min="1" max="50" required>
                                @error('visitor_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="objective" class="form-label">Tujuan / Keterangan Kunjungan <span class="text-danger">*</span></label>
                                <input type="text" name="objective" id="objective" value="{{ old('objective') }}"
                                       class="form-control @error('objective') is-invalid @enderror"
                                       placeholder="Ringkasan tujuan kunjungan" required maxlength="255">
                                @error('objective') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Pesan / Catatan <span class="text-secondary small">(opsional)</span></label>
                                <textarea name="message" id="message" rows="3"
                                          class="form-control @error('message') is-invalid @enderror"
                                          placeholder="Pesan tambahan untuk petugas" maxlength="500">{{ old('message') }}</textarea>
                                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4 pt-3 border-top">
                            <span class="small text-secondary">
                                <i class="bi bi-info-circle me-1"></i>Kolom bertanda <span class="text-danger">*</span> wajib diisi.
                            </span>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-send me-1"></i> Simpan &amp; Dapatkan Bukti
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
