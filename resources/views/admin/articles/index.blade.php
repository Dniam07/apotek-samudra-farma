@extends('layouts.admin')

@section('title', 'Kelola Artikel Kesehatan')

@section('content')
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL ARTIKEL TERBIT</span>
                <span class="kpi-icon"><i data-lucide="file-text"></i></span>
            </div>
            <div class="kpi-value">3 Artikel</div>
            <div class="kpi-bar"><div class="kpi-bar-fill" style="width:65%;"></div></div>
            <div class="kpi-sub">Seluruh artikel telah ditinjau oleh apoteker</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">PEMBACA BULAN INI</span>
                <span class="kpi-icon"><i data-lucide="eye"></i></span>
            </div>
            <div class="kpi-value">1.240 Views</div>
            <div class="kpi-bar"><div class="kpi-bar-fill green" style="width:86%;"></div></div>
            <div class="kpi-sub">Topik terpopuler: Panduan Dosis Paracetamol</div>
        </div>
    </div>

    <section class="panel-card">
        <div class="panel-head">
            <h2>Daftar Artikel Kesehatan</h2>
            <button type="button" class="btn btn-edit" data-modal-open="modal-artikel-form">
                <i data-lucide="plus"></i> Tambah Artikel
            </button>
        </div>

        <div class="list-stack">
            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="file-text"></i></div>
                    <div class="list-row-info">
                        <strong>Panduan Dosis Paracetamol untuk Anak &amp; Dewasa</strong>
                        <span>Panduan Obat &amp; Dosis · apt. Budi Santoso, S.Farm. · 5 Menit Baca</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete">Hapus</button>
                    <button type="button" class="btn btn-edit" data-modal-open="modal-artikel-form">Edit Artikel</button>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="file-text"></i></div>
                    <div class="list-row-info">
                        <strong>Mengapa Antibiotik Harus Dihabiskan &amp; Pakai Resep?</strong>
                        <span>Edukasi Farmasi · Tim Farmasi Samudra Farma · 4 Menit Baca</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete">Hapus</button>
                    <button type="button" class="btn btn-edit" data-modal-open="modal-artikel-form">Edit Artikel</button>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="file-text"></i></div>
                    <div class="list-row-info">
                        <strong>Daftar Obat &amp; Perlengkapan P3K Wajib di Rumah</strong>
                        <span>Tips Kesehatan Keluarga · Edukasi Apotek Samudra Farma · 6 Menit Baca</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete">Hapus</button>
                    <button type="button" class="btn btn-edit" data-modal-open="modal-artikel-form">Edit Artikel</button>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Form Artikel Kesehatan (Matches Figma 151:564) --}}
    <div class="modal-backdrop" id="modal-artikel-form" role="dialog" aria-modal="true">
        <div class="modal-box">
            <h3>Form Artikel Kesehatan</h3>
            <p class="modal-sub">Tulis atau perbarui artikel edukasi yang telah ditinjau apoteker.</p>
            <div class="field">
                <label>JUDUL ARTIKEL</label>
                <input type="text" class="input" value="Panduan Dosis Paracetamol untuk Anak & Dewasa">
            </div>
            <div class="field">
                <label>KATEGORI ARTIKEL</label>
                <select class="select">
                    <option selected>Panduan Obat &amp; Dosis · Ditinjau Apoteker</option>
                    <option>Edukasi Farmasi · Keamanan Obat</option>
                    <option>Tips Kesehatan Keluarga · P3K</option>
                </select>
            </div>
            <div class="field">
                <label>ISI / RINGKASAN ARTIKEL</label>
                <textarea class="textarea">Standar medis dosis Paracetamol anak mengacu pada berat badan aktual (10–15 mg/kg BB) setiap 4–6 jam.</textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="button" class="btn btn-primary" data-modal-close>Simpan &amp; Terbitkan</button>
            </div>
        </div>
    </div>

    <div class="modal-backdrop" id="modal-confirm-delete" role="dialog" aria-modal="true">
        <div class="modal-box" style="max-width:420px;">
            <h3>Hapus Artikel Ini?</h3>
            <p class="modal-sub">Data yang sudah dihapus tidak dapat dikembalikan. Pastikan pilihan Anda sudah benar sebelum melanjutkan.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="button" class="btn btn-danger-solid" data-modal-close>Ya, Hapus Data</button>
            </div>
        </div>
    </div>
@endsection
