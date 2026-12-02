@php
    $employee = $employee ?? null;
    $isActive = old('is_active', $employee?->is_active ?? true);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nama Pegawai <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" value="{{ old('name', $employee?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required maxlength="100">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="position" class="form-label">Jabatan</label>
        <input type="text" name="position" id="position" value="{{ old('position', $employee?->position) }}"
               class="form-control @error('position') is-invalid @enderror" maxlength="100">
        @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="department" class="form-label">Departemen / Unit</label>
        <input type="text" name="department" id="department" value="{{ old('department', $employee?->department) }}"
               class="form-control @error('department') is-invalid @enderror" maxlength="100">
        @error('department') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Telepon</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $employee?->phone) }}"
               class="form-control @error('phone') is-invalid @enderror" maxlength="30">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $employee?->email) }}"
               class="form-control @error('email') is-invalid @enderror" maxlength="120">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1"
                   @checked($isActive)>
            <label class="form-check-label" for="is_active">Pegawai aktif (dapat dipilih tamu)</label>
        </div>
    </div>
</div>
