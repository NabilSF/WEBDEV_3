<div class="row g-3">
    <div class="col-12 col-md-5">
        <label for="code" class="form-label">
            Kode Alat <span class="text-danger">*</span>
        </label>
        <input type="text"
               id="code"
               name="code"
               value="{{ old('code', $inventory->code ?? '') }}"
               class="form-control @error('code') is-invalid @enderror"
               placeholder="Contoh: PTIK-PC-001"
               required>
        <div class="form-text">Harus unik untuk setiap jenis inventaris.</div>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-7">
        <label for="name" class="form-label">
            Nama Alat <span class="text-danger">*</span>
        </label>
        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $inventory->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Contoh: PC Praktikum Dell OptiPlex 7090"
               required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="category_id" class="form-label">
            Kategori <span class="text-danger">*</span>
        </label>
        <select id="category_id"
                name="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
                required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ (string) old('category_id', $inventory->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="location_id" class="form-label">
            Lokasi Penyimpanan <span class="text-danger">*</span>
        </label>
        <select id="location_id"
                name="location_id"
                class="form-select @error('location_id') is-invalid @enderror"
                required>
            <option value="">-- Pilih Lokasi --</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}"
                    {{ (string) old('location_id', $inventory->location_id ?? '') === (string) $location->id ? 'selected' : '' }}>
                    {{ $location->name }}
                </option>
            @endforeach
        </select>
        @error('location_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="quantity" class="form-label">
            Jumlah Total (Unit) <span class="text-danger">*</span>
        </label>
        <input type="number"
               id="quantity"
               name="quantity"
               min="1"
               step="1"
               value="{{ old('quantity', $inventory->quantity ?? 1) }}"
               class="form-control @error('quantity') is-invalid @enderror"
               required>
        <div class="form-text">Masukkan angka bulat positif (minimal 1 unit).</div>
        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="condition" class="form-label">
            Kondisi Alat <span class="text-danger">*</span>
        </label>
        <select id="condition"
                name="condition"
                class="form-select @error('condition') is-invalid @enderror"
                required>
            @foreach ($conditions as $cond)
                <option value="{{ $cond }}"
                    {{ old('condition', $inventory->condition ?? 'Baik') === $cond ? 'selected' : '' }}>
                    {{ $cond }}
                </option>
            @endforeach
        </select>
        @error('condition')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Deskripsi / Spesifikasi</label>
        <textarea id="description"
                  name="description"
                  rows="4"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Tuliskan spesifikasi singkat, merek, tahun pengadaan, atau catatan kondisi alat (opsional)">{{ old('description', $inventory->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3 mt-4">
    <a href="{{ route('inventories.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i>Batal
    </a>
    <button type="submit" class="btn btn-inv-primary">
        <i class="bi bi-check-lg me-1"></i>{{ $submitLabel ?? 'Simpan Inventaris' }}
    </button>
</div>
