@extends('layouts.admin')

@section('title', 'Edit Data & Stok Obat')

@section('content')
    <section class="panel-card">
        <div class="panel-head">
            <div>
                <h2>Edit Data &amp; Stok: {{ $medicine->name }}</h2>
                <p style="margin: 4px 0 0; font-size: 13.5px; color: var(--teal);">
                    Perbarui jumlah stok, harga jual, lokasi rak, atau ganti foto kemasan obat.
                </p>
            </div>
            <a href="{{ route('admin.medicines.index') }}" class="btn btn-outline btn-sm">
                <i data-lucide="arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.medicines.update', $medicine->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-row-2">
                <div class="field">
                    <label>NAMA OBAT *</label>
                    <input type="text" name="name" value="{{ old('name', $medicine->name) }}" class="input" required maxlength="150">
                    @error('name') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>KATEGORI OBAT *</label>
                    <select name="category_id" class="select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $medicine->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label>GOLONGAN OBAT *</label>
                    <select name="drug_class" class="select" required>
                        @foreach(['Obat Bebas', 'Obat Bebas Terbatas', 'Obat Keras', 'Suplemen', 'Alat Kesehatan'] as $class)
                            <option value="{{ $class }}" {{ old('drug_class', $medicine->drug_class) === $class ? 'selected' : '' }}>{{ $class }}</option>
                        @endforeach
                    </select>
                    @error('drug_class') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>KEMASAN *</label>
                    <input type="text" name="packaging" value="{{ old('packaging', $medicine->packaging) }}" class="input" required maxlength="100">
                    @error('packaging') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label>SATUAN UNIT *</label>
                    <input type="text" name="unit" value="{{ old('unit', $medicine->unit) }}" class="input" required maxlength="30">
                    @error('unit') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>HARGA JUAL (RP) *</label>
                    <input type="number" name="price" value="{{ old('price', $medicine->price) }}" class="input" min="0" required>
                    @error('price') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label>STOK SAAT INI *</label>
                    <input type="number" name="stock" value="{{ old('stock', $medicine->stock) }}" class="input" min="0" required>
                    @error('stock') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>BATAS STOK MINIMUM *</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', $medicine->min_stock) }}" class="input" min="0" required>
                    @error('min_stock') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label>LOKASI RAK (OPSIONAL)</label>
                    <input type="text" name="rack_location" value="{{ old('rack_location', $medicine->rack_location) }}" class="input" maxlength="50">
                    @error('rack_location') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>GANTI FOTO OBAT (OPSIONAL)</label>
                    <input type="file" name="image" class="input" accept=".jpg,.jpeg,.png,.webp">
                    @if($medicine->image)
                        <div style="margin-top: 0.5rem;">
                            <img src="{{ asset('storage/' . $medicine->image) }}" alt="{{ $medicine->name }}" style="height: 56px; border-radius: 6px; object-fit: cover;">
                        </div>
                    @endif
                    @error('image') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="field">
                <label>INDIKASI &amp; KEGUNAAN *</label>
                <textarea name="indication" rows="3" class="input" required>{{ old('indication', $medicine->indication) }}</textarea>
                @error('indication') <small style="color:#dc2626;">{{ $message }}</small> @enderror
            </div>

            <div class="field">
                <label>DOSIS &amp; ATURAN PAKAI *</label>
                <textarea name="dosage" rows="3" class="input" required>{{ old('dosage', $medicine->dosage) }}</textarea>
                @error('dosage') <small style="color:#dc2626;">{{ $message }}</small> @enderror
            </div>

            <div class="field">
                <label>PERINGATAN &amp; PERHATIAN (OPSIONAL)</label>
                <textarea name="warning" rows="2" class="input">{{ old('warning', $medicine->warning) }}</textarea>
                @error('warning') <small style="color:#dc2626;">{{ $message }}</small> @enderror
            </div>

            <div class="field">
                <label style="display: flex; align-items: center; gap: 0.5rem; text-transform: none; font-weight: 600; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $medicine->is_active) ? 'checked' : '' }}>
                    <span>Tampilkan obat ini di Katalog Publik (Aktif)</span>
                </label>
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem;">
                <a href="{{ route('admin.medicines.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-edit">
                    <i data-lucide="save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
@endsection