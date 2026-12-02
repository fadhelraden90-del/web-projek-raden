@extends('layouts.app')

@section('title', 'Pengaturan')
@section('heading', 'Pengaturan')
@section('subheading', 'Kelola identitas perusahaan dan keamanan akun Anda.')

@section('content')
    @php $isAdmin = auth()->user()->isAdmin(); @endphp

    <div class="row g-3">
        @if ($isAdmin)
            <div class="col-lg-7">
                <form method="POST" action="{{ route('admin.settings.company') }}">
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header"><i class="bi bi-building-gear me-1 text-primary"></i> Identitas Perusahaan</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label for="company_name" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                                    <input type="text" name="company_name" id="company_name"
                                           value="{{ old('company_name', $companyName) }}"
                                           class="form-control @error('company_name') is-invalid @enderror" required maxlength="120">
                                    @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="company_phone" class="form-label">Telepon</label>
                                    <input type="text" name="company_phone" id="company_phone"
                                           value="{{ old('company_phone', $companyPhone) }}"
                                           class="form-control @error('company_phone') is-invalid @enderror" maxlength="30">
                                    @error('company_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="company_address" class="form-label">Alamat</label>
                                    <input type="text" name="company_address" id="company_address"
                                           value="{{ old('company_address', $companyAddress) }}"
                                           class="form-control @error('company_address') is-invalid @enderror" maxlength="255">
                                    @error('company_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="company_email" class="form-label">Email</label>
                                    <input type="email" name="company_email" id="company_email"
                                           value="{{ old('company_email', $companyEmail) }}"
                                           class="form-control @error('company_email') is-invalid @enderror" maxlength="120">
                                    @error('company_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="company_website" class="form-label">Website</label>
                                    <input type="text" name="company_website" id="company_website"
                                           value="{{ old('company_website', $companyWebsite) }}"
                                           class="form-control @error('company_website') is-invalid @enderror" maxlength="120">
                                    @error('company_website') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="receipt_note" class="form-label">Catatan pada Bukti Kunjungan</label>
                                    <textarea name="receipt_note" id="receipt_note" rows="2"
                                              class="form-control @error('receipt_note') is-invalid @enderror"
                                              maxlength="255">{{ old('receipt_note', $receiptNote) }}</textarea>
                                    @error('receipt_note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white d-flex justify-content-end py-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        <div class="col-lg-{{ $isAdmin ? '5' : '7' }}">
            <form method="POST" action="{{ route('admin.settings.password') }}">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header"><i class="bi bi-shield-lock me-1 text-primary"></i> Ubah Password</div>
                    <div class="card-body">
                        <p class="small text-secondary">
                            Masuk sebagai <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}).
                        </p>

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" name="current_password" id="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   autocomplete="current-password" required>
                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   autocomplete="new-password" minlength="8" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Minimal 8 karakter.</div>
                        </div>

                        <div class="mb-0">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="form-control" autocomplete="new-password" required>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end py-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-key me-1"></i> Perbarui Password
                        </button>
                    </div>
                </div>
            </form>

            <div class="card mt-3">
                <div class="card-body small text-secondary">
                    <div class="fw-semibold text-body mb-1"><i class="bi bi-info-circle me-1"></i> Tentang aplikasi</div>
                    Buku Tamu Digital · {{ \App\Models\Setting::companyName() }}<br>
                    Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}
                </div>
            </div>
        </div>
    </div>
@endsection
