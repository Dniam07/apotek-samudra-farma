@extends('layouts.admin')

@section('title', 'Tanggapi Konsultasi · ' . $code)

@section('content')
    <div class="breadcrumb-bar" style="margin-bottom:0;">
        <a href="{{ route('apoteker.consultations.index') }}" class="btn btn-outline btn-sm">
            <i data-lucide="arrow-left"></i> Kembali ke Antrean
        </a>
        <span class="badge badge-mint">Kode Tiket: {{ $code }}</span>
    </div>

    <div class="consult-grid">
        {{-- Left: Ringkasan Pasien & Hasil Screening --}}
        <section class="panel-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <span class="badge badge-mint">Swamedikasi</span>
                <span class="badge badge-success"><i data-lucide="shield-check"></i> Lolos Gateway Screening</span>
            </div>
            <h2 style="margin:0 0 4px;font-size:18px;">Rizky Pratama (28 Tahun)</h2>
            <p style="margin:0 0 16px;font-size:12.5px;color:var(--muted);">BB: 68 kg · Alergi: Tidak ada · Obat saat ini: Vitamin C 1000mg</p>

            <div class="info-panel" style="margin:0;">
                <h3>Keluhan Pasien</h3>
                <p style="margin:0;font-size:13.5px;color:var(--ink);">
                    "Pusing dan badan pegal sejak kemarin sore, demam ringan 37.8°C. Apakah aman minum Paracetamol 500mg bersamaan dengan Vitamin C?"
                </p>
            </div>
        </section>

        {{-- Right: Form Tanggapan Resmi Apoteker --}}
        <section class="panel-card">
            <h2 style="margin:0 0 14px;font-size:18px;">Form Tanggapan Resmi Apoteker</h2>

            <form action="{{ route('apoteker.consultations.index') }}" method="GET">
                <div class="field">
                    <label for="response_type">Jenis Tanggapan</label>
                    <select id="response_type" class="select">
                        <option value="rekomendasi">Rekomendasi Obat (OTC)</option>
                        <option value="informasi">Informasi Obat (PIO)</option>
                        <option value="edukasi">Edukasi Kesehatan</option>
                        <option value="rujukan">Rujukan Pemeriksaan Dokter</option>
                    </select>
                </div>

                <div class="field">
                    <label for="rec_med">Rekomendasi Obat dari Katalog (Opsional)</label>
                    <select id="rec_med" class="select">
                        <option value="">— Pilih obat dari katalog —</option>
                        <option selected>Paracetamol 500mg (Strip 10 Kaplet · Stok: 120)</option>
                        <option>Paracetamol Sirup 120mg/5ml (Botol 60ml · Stok: 45)</option>
                        <option>Antasida Doen Tablet Kunyah (Strip 10 · Stok: 75)</option>
                    </select>
                </div>

                <div class="field">
                    <label for="dosage">Instruksi Dosis &amp; Aturan Pakai</label>
                    <input id="dosage" type="text" class="input" value="3–4 kali sehari 1 kaplet sesudah makan bila demam/pusing">
                </div>

                <div class="field">
                    <label for="resp_msg">Penjelasan &amp; Edukasi Apoteker</label>
                    <textarea id="resp_msg" class="textarea">Paracetamol 500mg aman dikonsumsi bersamaan dengan Vitamin C 1000mg karena tidak memiliki interaksi obat yang berbahaya. Konsumsi sesudah makan, perbanyak minum air putih, dan segera periksa ke dokter jika demam tidak turun setelah 3 hari.</textarea>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
                    <div style="display:flex;gap:8px;">
                        <button type="button" class="btn btn-outline btn-sm" data-modal-open="modal-resep">
                            <i data-lucide="file-plus"></i> Template Resep
                        </button>
                        <button type="button" class="btn btn-outline btn-sm" data-modal-open="modal-lampiran">
                            <i data-lucide="paperclip"></i> Lampiran
                        </button>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="send"></i> Kirim Tanggapan ke Pasien
                    </button>
                </div>
            </form>
        </section>
    </div>

    {{-- Modal Template Resep (Matches Figma 150:322) --}}
    <div class="modal-backdrop" id="modal-resep" role="dialog" aria-modal="true">
        <div class="modal-box">
            <h3>Template Rekomendasi Obat</h3>
            <p class="modal-sub">Riwayat Alergi: Tidak Ada · Kategori: Obat Bebas</p>
            <div class="info-panel" style="margin-top:0;">
                <ul>
                    <li><strong>Paracetamol 500mg</strong> — 3× sehari 1 kaplet sesudah makan</li>
                    <li><strong>Catatan:</strong> Perbanyak air hangat dan istirahat cukup.</li>
                </ul>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="button" class="btn btn-primary" data-modal-close>Terapkan ke Form</button>
            </div>
        </div>
    </div>

    {{-- Modal Kirim Lampiran (Matches Figma 151:562) --}}
    <div class="modal-backdrop" id="modal-lampiran" role="dialog" aria-modal="true">
        <div class="modal-box">
            <h3>Unggah Lampiran Edukasi</h3>
            <p class="modal-sub">Format didukung: PDF, JPG, PNG (maks. 2MB).</p>
            <div class="field">
                <label for="att_file">Pilih File Panduan / Foto Kemasan</label>
                <input id="att_file" type="file" class="input">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="button" class="btn btn-primary" data-modal-close>Simpan Lampiran</button>
            </div>
        </div>
    </div>
@endsection
