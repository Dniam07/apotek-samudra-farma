@extends('layouts.admin')

@section('title', 'Kelola Akun Staf & Apoteker')

@section('content')
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL AKUN STAF</span>
                <span class="kpi-icon"><i data-lucide="users"></i></span>
            </div>
            <div class="kpi-value">5 Staf</div>
            <div class="kpi-bar"><div class="kpi-bar-fill" style="width:68%;"></div></div>
            <div class="kpi-sub">3 Apoteker aktif · 2 Admin operasional</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">STAF AKTIF HARI INI</span>
                <span class="kpi-icon"><i data-lucide="user-check"></i></span>
            </div>
            <div class="kpi-value">3 Aktif</div>
            <div class="kpi-bar"><div class="kpi-bar-fill green" style="width:82%;"></div></div>
            <div class="kpi-sub">Shift pagi &amp; siang Apotek Samudra Farma</div>
        </div>
    </div>

    <section class="panel-card">
        <div class="panel-head">
            <h2>Daftar Akun Staf &amp; Apoteker</h2>
            <button type="button" class="btn btn-edit" data-modal-open="modal-staf-form">
                <i data-lucide="plus"></i> Tambah Staf
            </button>
        </div>

        <div class="list-stack">
            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="user"></i></div>
                    <div class="list-row-info">
                        <strong>apt. Budi Santoso, S.Farm. · Apoteker</strong>
                        <span>apt.budi@samudrafarma.com · STRA: 19920814/STRA-UI/2020 · Shift Pagi</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete">Hapus</button>
                    <button type="button" class="btn btn-edit" data-modal-open="modal-staf-form">Edit Staf</button>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="user"></i></div>
                    <div class="list-row-info">
                        <strong>apt. Rina Wijaya, S.Farm. · Apoteker</strong>
                        <span>apt.rina@samudrafarma.com · Shift Siang (14:00 – 22:00 WIB)</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete">Hapus</button>
                    <button type="button" class="btn btn-edit" data-modal-open="modal-staf-form">Edit Staf</button>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="shield"></i></div>
                    <div class="list-row-info">
                        <strong>Deniar Aufan Ni'am · Admin Sistem</strong>
                        <span>admin@samudrafarma.com · Akses: Obat, Artikel &amp; Staf</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete">Hapus</button>
                    <button type="button" class="btn btn-edit" data-modal-open="modal-staf-form">Edit Staf</button>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Form Akun Staf (Matches Figma 151:563) --}}
    <div class="modal-backdrop" id="modal-staf-form" role="dialog" aria-modal="true">
        <div class="modal-box">
            <h3>Form Data Akun Staf &amp; Apoteker</h3>
            <p class="modal-sub">Atur identitas, email resmi, dan peran hak akses (RBAC).</p>
            <div class="field">
                <label>NAMA LENGKAP STAF</label>
                <input type="text" class="input" value="apt. Rina Wijaya, S.Farm.">
            </div>
            <div class="field">
                <label>EMAIL STAF RESMI</label>
                <input type="email" class="input" value="apt.rina@samudrafarma.com">
            </div>
            <div class="field">
                <label>PERAN &amp; HAK AKSES</label>
                <select class="select">
                    <option selected>Apoteker (Konsultasi &amp; Rekomendasi Obat)</option>
                    <option>Admin Sistem (Obat, Artikel &amp; Staf)</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="button" class="btn btn-primary" data-modal-close>Simpan Akun Staf</button>
            </div>
        </div>
    </div>

    <div class="modal-backdrop" id="modal-confirm-delete" role="dialog" aria-modal="true">
        <div class="modal-box" style="max-width:420px;">
            <h3>Hapus Akun Staf Ini?</h3>
            <p class="modal-sub">Data yang sudah dihapus tidak dapat dikembalikan. Pastikan pilihan Anda sudah benar sebelum melanjutkan.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="button" class="btn btn-danger-solid" data-modal-close>Ya, Hapus Data</button>
            </div>
        </div>
    </div>
@endsection
