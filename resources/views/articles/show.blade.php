@extends('layouts.app')

@section('title', $article['title'])

@section('content')
    <div class="breadcrumb-bar">
        <a href="{{ route('articles.index') }}" class="btn btn-outline btn-sm">
            <i data-lucide="arrow-left"></i> Kembali ke Artikel
        </a>
        <div class="breadcrumb-trail">
            <span>Artikel</span> / <span>Panduan Obat &amp; Dosis</span> / <strong>{{ $article['title'] }}</strong>
        </div>
        <span class="badge badge-mint">{{ $article['category'] }}</span>
    </div>

    <div class="article-detail-grid">
        <article class="card">
            <h1 style="margin:0 0 10px;font-size:25px;color:var(--ink);">{{ $article['title'] }}</h1>
            <p style="margin:0 0 16px;font-size:13px;color:var(--teal);font-weight:600;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <i data-lucide="stethoscope"></i>
                apt. Budi Santoso, S.Farm. · Ditinjau Medis: 30 Okt 2026 · Waktu Baca: 5 Menit · Terverifikasi Medis
            </p>

            <div class="dosage-highlight">
                <div class="dosage-icon"><i data-lucide="pill"></i></div>
                <div>
                    <strong style="display:block;color:var(--forest);font-size:14.5px;">PANDUAN DOSIS RESMI: 10 – 15 MG / KG BERAT BADAN</strong>
                    <span style="font-size:13px;color:var(--teal);">Selalu timbang berat badan anak dan berikan jeda minimal 4–6 jam antar dosis (Maksimal 4 kali per 24 jam).</span>
                </div>
            </div>

            <p style="font-size:14px;color:var(--body);margin:0 0 16px;">
                Paracetamol adalah obat penurun demam (antipiretik) dan pereda nyeri (analgesik) yang paling umum dan aman bagi anak maupun dewasa jika dikonsumsi sesuai aturan. Standar medis yang tepat selalu mengacu pada <strong>BERAT BADAN (BB)</strong> aktual anak, bukan sekadar perkiraan usia.
            </p>

            <div class="info-panel">
                <h3>3 Prinsip Utama Takaran Paracetamol Aman:</h3>
                <ul>
                    <li><strong>Hitungan Dosis Individual:</strong> Dosis standar anak adalah 10–15 mg per kg berat badan setiap minum (Contoh: anak BB 12 kg membutuhkan 120–180 mg per kali minum).</li>
                    <li><strong>Frekuensi &amp; Batas Harian:</strong> Berikan jeda waktu 4–6 jam bila demam kembali naik. Jangan berikan lebih dari 4 kali dalam 24 jam.</li>
                    <li><strong>Gunakan Sendok Takar Mililiter (ml):</strong> Selalu gunakan sendok obat atau pipet tetes resmi dari kemasan apotek.</li>
                </ul>
            </div>

            <div class="warning-callout">
                <strong style="display:flex;align-items:center;gap:7px;margin-bottom:5px;">
                    <i data-lucide="alert-triangle"></i> Peringatan Penting Keamanan:
                </strong>
                <p style="margin:0;font-size:13px;">Jangan menggabungkan dengan obat batuk/flu lain yang sudah mengandung paracetamol untuk mencegah overdosis ganda. Segera hubungi dokter/apoteker bila demam tidak turun setelah 3 hari.</p>
            </div>
        </article>

        <aside>
            <div class="cta-dark-card">
                <span class="badge badge-success" style="margin-bottom:12px;">● Apoteker Siaga Online</span>
                <h2 style="margin:0 0 8px;font-size:20px;">Butuh Hitungan Dosis Khusus?</h2>
                <p style="margin:0 0 18px;font-size:13px;color:#CBD5E1;">Setiap anak memiliki kebutuhan unik. Konsultasikan berat badan aktual &amp; gejala pasien langsung dengan Apoteker kami secara gratis.</p>
                <a href="{{ route('consultations.create') }}" class="btn btn-teal btn-block">
                    Konsultasi Online Sekarang (Gratis)
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>

            <div class="card">
                <strong style="display:block;font-size:14.5px;margin-bottom:4px;">Sediaan Obat Terkait di Apotek:</strong>
                <span style="display:block;font-size:12px;color:var(--muted);margin-bottom:14px;">Tersedia untuk pembelian langsung di apotek fisik</span>

                <div class="list-stack">
                    <div class="list-row" style="padding:10px 12px;">
                        <div class="list-row-info">
                            <strong style="font-size:13.5px;">Paracetamol 500mg Kaplet</strong>
                            <span style="color:var(--success-txt);">Strip 10 Kaplet · Rp 6.500</span>
                        </div>
                        <a href="{{ route('medicines.show', 'paracetamol-500mg') }}" class="btn btn-outline btn-sm">Lihat</a>
                    </div>
                    <div class="list-row" style="padding:10px 12px;">
                        <div class="list-row-info">
                            <strong style="font-size:13.5px;">Paracetamol Sirup 120mg/5ml</strong>
                            <span style="color:var(--success-txt);">Botol 60ml · Rp 18.000</span>
                        </div>
                        <a href="{{ route('medicines.show', 'paracetamol-500mg') }}" class="btn btn-outline btn-sm">Lihat</a>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection
