@php $institution = $institution ?? null; @endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label">Nama Instansi <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" value="{{ old('name', $institution?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required maxlength="120">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="phone" class="form-label">Telepon</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $institution?->phone) }}"
               class="form-control @error('phone') is-invalid @enderror" maxlength="30">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Alamat</label>
        <input type="text" name="address" id="address" value="{{ old('address', $institution?->address) }}"
               class="form-control @error('address') is-invalid @enderror" maxlength="255">
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $institution?->email) }}"
               class="form-control @error('email') is-invalid @enderror" maxlength="120">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
