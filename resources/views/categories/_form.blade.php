<div class="mb-3">
    <label for="name" class="form-label">
        Nama Kategori <span class="text-danger">*</span>
    </label>
    <input type="text"
           id="name"
           name="name"
           value="{{ old('name', $category->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror"
           placeholder="Contoh: Perangkat Jaringan, Komputer &amp; Monitor"
           required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description"
              name="description"
              rows="3"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Penjelasan singkat mengenai jenis perangkat dalam kategori ini (opsional)">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3">
    <a href="{{ route('categories.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i>Batal
    </a>
    <button type="submit" class="btn btn-inv-primary">
        <i class="bi bi-check-lg me-1"></i>{{ $submitLabel ?? 'Simpan Kategori' }}
    </button>
</div>
