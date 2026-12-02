@php
    $visit = $visit ?? null;
    $guest = $visit?->guest;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nama Tamu <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" value="{{ old('name', $guest?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required maxlength="100">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="institution_id" class="form-label">Instansi <span class="text-danger">*</span></label>
        <select name="institution_id" id="institution_id" class="form-select @error('institution_id') is-invalid @enderror" required>
            <option value="">— Pilih instansi —</option>
            @foreach ($institutions as $institution)
                <option value="{{ $institution->id }}" @selected(old('institution_id', $guest?->institution_id) == $institution->id)>
                    {{ $institution->name }}
                </option>
            @endforeach
        </select>
        @error('institution_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">
            Instansi belum terdaftar? <a href="{{ route('admin.institutions.create') }}">Tambahkan instansi baru</a>.
        </div>
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Telepon <span class="text-danger">*</span></label>
        <input type="tel" name="phone" id="phone" value="{{ old('phone', $guest?->phone) }}"
               class="form-control @error('phone') is-invalid @enderror" required maxlength="20">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $guest?->email) }}"
               class="form-control @error('email') is-invalid @enderror" maxlength="120">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="employee_id" class="form-label">Pegawai yang Dituju</label>
        <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror">
            <option value="">— Tidak spesifik —</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected(old('employee_id', $visit?->employee_id) == $employee->id)>
                    {{ $employee->name }}{{ $employee->department ? ' · '.$employee->department : '' }}
                </option>
            @endforeach
        </select>
        @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="recipient_name" class="form-label">Nama Penerima <span class="text-danger">*</span></label>
        <input type="text" name="recipient_name" id="recipient_name"
               value="{{ old('recipient_name', $visit?->recipient_name) }}"
               class="form-control @error('recipient_name') is-invalid @enderror" required maxlength="100">
        @error('recipient_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="purpose" class="form-label">Keperluan <span class="text-danger">*</span></label>
        <select name="purpose" id="purpose" class="form-select @error('purpose') is-invalid @enderror" required>
            <option value="">— Pilih keperluan —</option>
            @foreach ($purposes as $purpose)
                <option value="{{ $purpose }}" @selected(old('purpose', $visit?->purpose) === $purpose)>{{ $purpose }}</option>
            @endforeach
        </select>
        @error('purpose') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="visitor_count" class="form-label">Jumlah Orang <span class="text-danger">*</span></label>
        <input type="number" name="visitor_count" id="visitor_count" min="1" max="50"
               value="{{ old('visitor_count', $visit?->visitor_count ?? 1) }}"
               class="form-control @error('visitor_count') is-invalid @enderror" required>
        @error('visitor_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="objective" class="form-label">Tujuan Kunjungan <span class="text-danger">*</span></label>
        <input type="text" name="objective" id="objective"
               value="{{ old('objective', $visit?->objective) }}"
               class="form-control @error('objective') is-invalid @enderror" required maxlength="255">
        @error('objective') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="visit_date" class="form-label">Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="visit_date" id="visit_date"
               value="{{ old('visit_date', $visit?->visit_date?->toDateString() ?? now()->toDateString()) }}"
               class="form-control @error('visit_date') is-invalid @enderror" required>
        @error('visit_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="check_in" class="form-label">Jam Datang <span class="text-danger">*</span></label>
        <input type="time" name="check_in" id="check_in"
               value="{{ old('check_in', $visit?->check_in ? substr($visit->check_in, 0, 5) : now()->format('H:i')) }}"
               class="form-control @error('check_in') is-invalid @enderror" required>
        @error('check_in') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="check_out" class="form-label">Jam Pulang</label>
        <input type="time" name="check_out" id="check_out"
               value="{{ old('check_out', $visit?->check_out ? substr($visit->check_out, 0, 5) : '') }}"
               class="form-control @error('check_out') is-invalid @enderror">
        @error('check_out') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Kosongkan jika tamu masih berada di lokasi.</div>
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="berkunjung" @selected(old('status', $visit?->status) === 'berkunjung')>Sedang Berkunjung</option>
            <option value="selesai" @selected(old('status', $visit?->status) === 'selesai')>Selesai</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="message" class="form-label">Pesan / Catatan</label>
        <textarea name="message" id="message" rows="2"
                  class="form-control @error('message') is-invalid @enderror"
                  maxlength="500">{{ old('message', $visit?->message) }}</textarea>
        @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
