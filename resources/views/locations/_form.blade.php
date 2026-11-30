<div class="mb-3">
    <label for="name" class="form-label">
        Nama Lokasi <span class="text-danger">*</span>
    </label>
    <input type="text"
           id="name"
           name="name"
           value="{{ old('name', $location->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror"
           placeholder="Contoh: Lab Jaringan Komputer, Lemari Peralatan A"
           required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="room" class="form-label">Gedung / Ruangan</label>
    <input type="text"
           id="room"
           name="room"
           value="{{ old('room', $location->room ?? '') }}"
           class="form-control @error('room') is-invalid @enderror"
           placeholder="Contoh: Gedung A Kampus Pabelan Lt. 2 — R.203">
    @error('room')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="description" class="form-label">Keterangan</label>
    <textarea id="description"
              name="description"
              rows="3"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Catatan tambahan mengenai lokasi penyimpanan (opsional)">{{ old('description', $location->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3">
    <a href="{{ route('locations.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i>Batal
    </a>
    <button type="submit" class="btn btn-inv-primary">
        <i class="bi bi-check-lg me-1"></i>{{ $submitLabel ?? 'Simpan Lokasi' }}
    </button>
</div>
