@extends('layouts.admin')

@section('title', 'Tambah Obat Baru')

@section('content')
    <section class="panel-card">
        <div class="panel-head">
            <div>
                <h2>Tambah Data &amp; Stok Obat Baru</h2>
                <p style="margin: 4px 0 0; font-size: 13.5px; color: var(--teal);">
                    Lengkapi informasi resmi obat, kategori, stok awal, dan foto kemasan.
                </p>
            </div>
            <a href="{{ route('admin.medicines.index') }}" class="btn btn-outline btn-sm">
                <i data-lucide="arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.medicines.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-row-2">
                <div class="field">
                    <label>NAMA OBAT *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="input" placeholder="Contoh: Paracetamol 500mg" required maxlength="150">
                    @error('name') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>KATEGORI OBAT *</label>
                    <select name="category_id" class="select" required>
                        <option value="">-- Pilih Kategori Obat --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                            <option value="{{ $class }}" {{ old('drug_class') === $class ? 'selected' : '' }}>{{ $class }}</option>
                        @endforeach
                    </select>
                    @error('drug_class') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>KEMASAN *</label>
                    <input type="text" name="packaging" value="{{ old('packaging') }}" class="input" placeholder="Contoh: Strip 10 Kaplet 500mg" required maxlength="100">
                    @error('packaging') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label>SATUAN UNIT *</label>
                    <input type="text" name="unit" value="{{ old('unit', 'Strip') }}" class="input" placeholder="Strip / Botol / Tube / Box" required maxlength="30">
                    @error('unit') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>HARGA JUAL (RP) *</label>
                    <input type="number" name="price" value="{{ old('price', 0) }}" class="input" min="0" required>
                    @error('price') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label>STOK AWAL *</label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" class="input" min="0" required>
                    @error('stock') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>BATAS STOK MINIMUM *</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', 5) }}" class="input" min="0" required>
                    @error('min_stock') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label>LOKASI RAK (OPSIONAL)</label>
                    <input type="text" name="rack_location" value="{{ old('rack_location') }}" class="input" placeholder="Contoh: Rak A1" maxlength="50">
                    @error('rack_location') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>

                <div class="field">
                    <label>FOTO OBAT (JPG/PNG/WEBP, MAKS 2MB)</label>
                    <input type="file" name="image" class="input" accept=".jpg,.jpeg,.png,.webp">
                    @error('image') <small style="color:#dc2626;">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="field">
                <label>INDIKASI &amp; KEGUNAAN *</label>
                <textarea name="indication" rows="3" class="input" placeholder="Jelaskan kegunaan dan indikasi obat..." required>{{ old('indication') }}</textarea>
                @error('indication') <small style="color:#dc2626;">{{ $message }}</small> @enderror
            </div>

            <div class="field">
                <label>DOSIS &amp; ATURAN PAKAI *</label>
                <textarea name="dosage" rows="3" class="input" placeholder="Jelaskan dosis dewasa, anak, dan aturan minum..." required>{{ old('dosage') }}</textarea>
                @error('dosage') <small style="color:#dc2626;">{{ $message }}</small> @enderror
            </div>

            <div class="field">
                <label>PERINGATAN &amp; PERHATIAN (OPSIONAL)</label>
                <textarea name="warning" rows="2" class="input" placeholder="Contoh: Simpan di tempat sejuk, hubungi apoteker jika demam tidak turun...">{{ old('warning') }}</textarea>
                @error('warning') <small style="color:#dc2626;">{{ $message }}</small> @enderror
            </div>

            <div class="field">
                <label style="display: flex; align-items: center; gap: 0.5rem; text-transform: none; font-weight: 600; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span>Tampilkan obat ini di Katalog Publik (Aktif)</span>
                </label>
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 1.5rem;">
                <a href="{{ route('admin.medicines.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save"></i> Simpan Data Obat
                </button>
            </div>
        </form>
    </section>
@endsection