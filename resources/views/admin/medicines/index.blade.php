@extends('layouts.admin')

@section('title', 'Kelola Data & Stok Obat')

@section('content')
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL PRODUK OBAT</span>
                <span class="kpi-icon"><i data-lucide="pill"></i></span>
            </div>
            <div class="kpi-value">8 Produk</div>
            <div class="kpi-bar"><div class="kpi-bar-fill" style="width:72%;"></div></div>
            <div class="kpi-sub">6 produk stok aman · 2 produk perlu restok segera</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL STOK TERSEDIA</span>
                <span class="kpi-icon"><i data-lucide="package-check"></i></span>
            </div>
            <div class="kpi-value">389 Unit</div>
            <div class="kpi-bar"><div class="kpi-bar-fill green" style="width:85%;"></div></div>
            <div class="kpi-sub">Paracetamol &amp; Vitamin C paling banyak dicari minggu ini</div>
        </div>
    </div>

    <section class="panel-card">
        <div class="panel-head">
            <h2>Daftar Data &amp; Stok Obat</h2>
            <button type="button" class="btn btn-edit" data-modal-open="modal-obat-form">
                <i data-lucide="plus"></i> Tambah Obat
            </button>
        </div>

        <div class="list-stack">
            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="pill"></i></div>
                    <div class="list-row-info">
                        <strong>Amoxicillin 500mg · Obat Keras (Wajib Resep)</strong>
                        <span>Stok Tersisa: 8 Strip · Min. Stok: 25 Strip · Perlu restok segera dari distributor</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete">Hapus</button>
                    <button type="button" class="btn btn-edit" data-modal-open="modal-obat-form">Edit Stok</button>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="pill"></i></div>
                    <div class="list-row-info">
                        <strong>Paracetamol 500mg · Obat Bebas (Strip 10 Kaplet)</strong>
                        <span>Stok Tersedia: 120 Strip · Harga: Rp 6.500/strip · Rak A1 (Demam &amp; Nyeri)</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete">Hapus</button>
                    <button type="button" class="btn btn-edit" data-modal-open="modal-obat-form">Edit Stok</button>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="pill"></i></div>
                    <div class="list-row-info">
                        <strong>Vitamin C 1000mg · Suplemen Imunitas (Tube 10 Tab)</strong>
                        <span>Stok Tersedia: 64 Tube · Harga: Rp 24.000/tube · Rak B1 (Vitamin)</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete">Hapus</button>
                    <button type="button" class="btn btn-edit" data-modal-open="modal-obat-form">Edit Stok</button>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Tambah / Edit Stok Obat (Matches Figma 150:326) --}}
    <div class="modal-backdrop" id="modal-obat-form" role="dialog" aria-modal="true">
        <div class="modal-box">
            <h3>Tambah / Perbarui Data Stok Obat</h3>
            <p class="modal-sub">Lengkapi detail produk, golongan, jumlah stok, dan harga jual.</p>
            <div class="field">
                <label>NAMA OBAT &amp; KEMASAN</label>
                <input type="text" class="input" value="Amoxicillin 500mg · Strip 10 Kaplet">
            </div>
            <div class="field">
                <label>KATEGORI &amp; GOLONGAN</label>
                <select class="select">
                    <option>Obat Demam · Obat Bebas</option>
                    <option selected>Infeksi Bakteri · Obat Keras (Wajib Resep)</option>
                    <option>Vitamin · Suplemen</option>
                    <option>P3K &amp; Luka · Alat Kesehatan</option>
                </select>
            </div>
            <div class="form-row-2">
                <div class="field">
                    <label>JUMLAH STOK</label>
                    <input type="number" class="input" value="50">
                </div>
                <div class="field">
                    <label>HARGA JUAL (RP)</label>
                    <input type="number" class="input" value="14500">
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="button" class="btn btn-primary" data-modal-close>Simpan Perubahan</button>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus (Matches Figma 151:561) --}}
    <div class="modal-backdrop" id="modal-confirm-delete" role="dialog" aria-modal="true">
        <div class="modal-box" style="max-width:420px;">
            <h3>Hapus Data Ini?</h3>
            <p class="modal-sub">Data yang sudah dihapus tidak dapat dikembalikan. Pastikan pilihan Anda sudah benar sebelum melanjutkan.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="button" class="btn btn-danger-solid" data-modal-close>Ya, Hapus Data</button>
            </div>
        </div>
    </div>
@endsection
