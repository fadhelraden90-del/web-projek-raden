@php
    $user = $user ?? null;
    $isActive = old('is_active', $user?->is_active ?? true);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" value="{{ old('name', $user?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required maxlength="100">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" id="email" value="{{ old('email', $user?->email) }}"
               class="form-control @error('email') is-invalid @enderror" required maxlength="120">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Telepon</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $user?->phone) }}"
               class="form-control @error('phone') is-invalid @enderror" maxlength="30">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="petugas" @selected(old('role', $user?->role) === 'petugas')>Petugas</option>
            <option value="admin" @selected(old('role', $user?->role) === 'admin')>Administrator</option>
        </select>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="password" class="form-label">
            Password @if ($user) <span class="text-secondary small">(kosongkan jika tidak diubah)</span> @else <span class="text-danger">*</span> @endif
        </label>
        <input type="password" name="password" id="password"
               class="form-control @error('password') is-invalid @enderror"
               autocomplete="new-password" @required(! $user) minlength="8">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Minimal 8 karakter.</div>
    </div>

    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation"
               class="form-control" autocomplete="new-password" @required(! $user)>
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1"
                   @checked($isActive)>
            <label class="form-check-label" for="is_active">Akun aktif (dapat login)</label>
        </div>
    </div>
</div>
