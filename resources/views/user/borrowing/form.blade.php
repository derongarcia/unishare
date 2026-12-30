{{-- $item boleh kosong (halaman create) --}}
<div class="mb-3">
    <label class="form-label">Foto Barang</label>
    <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,.avif" class="form-control @error('photo') is-invalid @enderror">
    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Barang</label>
    <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kategori</label>
        <select name="item_category_id" class="form-select @error('item_category_id') is-invalid @enderror" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('item_category_id', $item->item_category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('item_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Kondisi</label>
        <select name="condition" class="form-select @error('condition') is-invalid @enderror" required>
            @foreach (['new' => 'Baru', 'good' => 'Baik', 'fair' => 'Cukup'] as $value => $label)
                <option value="{{ $value }}" @selected(old('condition', $item->condition ?? 'good') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga per Hari (Rp, isi 0 jika gratis)</label>
        <input type="number" name="price_per_day" min="0" value="{{ old('price_per_day', $item->price_per_day ?? 0) }}"
               class="form-control @error('price_per_day') is-invalid @enderror" required>
        @error('price_per_day') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Deposit (Rp)</label>
        <input type="number" name="deposit" min="0" value="{{ old('deposit', $item->deposit ?? 0) }}"
               class="form-control @error('deposit') is-invalid @enderror" required>
        @error('deposit') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $item->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Aturan Peminjaman (opsional)</label>
    <textarea name="rules" rows="2" class="form-control @error('rules') is-invalid @enderror">{{ old('rules', $item->rules ?? '') }}</textarea>
    @error('rules') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-check mb-3">
    {{-- hidden 0 dikirim kalau checkbox tidak dicentang --}}
    <input type="hidden" name="is_available" value="0">
    <input type="checkbox" name="is_available" value="1" id="is_available" class="form-check-input"
           @checked(old('is_available', $item->is_available ?? true))>
    <label for="is_available" class="form-check-label">Tersedia untuk dipinjam</label>
</div>