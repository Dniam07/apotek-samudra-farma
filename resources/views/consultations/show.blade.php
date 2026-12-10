@extends('layouts.app')

@section('title', 'Hasil Konsultasi · ' . $code)

@section('content')
    <div class="breadcrumb-bar">
        <a href="{{ route('consultations.index') }}" class="btn btn-outline btn-sm">
            <i data-lucide="arrow-left"></i> Kembali ke Riwayat
        </a>
        <div class="breadcrumb-trail">
            <span>Konsultasi</span> / <span>Riwayat</span> / <strong>{{ $code }}</strong>
        </div>
    </div>

    @php $isRedFlag = str_ends_with($code, '003'); @endphp

    <div class="consult-grid">
        <section class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <span class="badge badge-mint">{{ $isRedFlag ? 'Swamedikasi' : 'Informasi Obat (PIO)' }}</span>
                <span class="badge {{ $isRedFlag ? 'badge-danger' : 'badge-success' }}">
                    {{ $isRedFlag ? 'Rujukan Medis' : 'Ditanggapi Apoteker' }}
                </span>
            </div>
            <h2 style="margin:0 0 6px;font-size:19px;">Tiket {{ $code }}</h2>
            <p style="margin:0 0 16px;font-size:12.5px;color:var(--muted);">Diajukan: 10 Des 2026, 13:45 WIB · Pasien: Siti Aminah</p>

            <div class="info-panel" style="margin-top:0;">
                <h3>Data Pasien &amp; Keluhan</h3>
                <ul>
                    <li>Usia / Berat Badan: <strong>5 Tahun / 18 kg</strong></li>
                    <li>Riwayat Alergi: <strong>Tidak ada</strong></li>
                    <li>Obat Sedang Diminum: <strong>Belum minum obat</strong></li>
                </ul>
                <p style="margin:10px 0 0;font-size:13.5px;color:var(--ink);">
                    "Anak saya usia 5 tahun (BB 18 kg) demam 38°C sejak semalam. Mohon informasi takaran Paracetamol Sirup yang aman."
                </p>
            </div>
        </section>

        <section class="card">
            @if($isRedFlag)
                <div class="redflag-alert show" style="margin-bottom:0;">
                    <h4><i data-lucide="shield-alert"></i> Arahan Pemeriksaan Medis (Gateway Screening)</h4>
                    <p style="margin-bottom:12px;">Sistem mendeteksi tanda bahaya: <strong>Demam tinggi (&gt; 38.5°C) berlangsung lebih dari 3 hari</strong>. Swamedikasi tidak disarankan. Mohon segera periksa langsung ke dokter atau fasilitas kesehatan terdekat.</p>
                    <a href="https://maps.google.com/?q=Rumah+Sakit+Purwokerto" target="_blank" rel="noopener" class="btn btn-danger-solid btn-sm">
                        <i data-lucide="map-pin"></i> Cari Fasilitas Kesehatan Terdekat
                    </a>
                </div>
            @else
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                    <div class="row-avatar" style="background:var(--mint);color:var(--teal);border-color:var(--teal);">
                        <i data-lucide="stethoscope"></i>
                    </div>
                    <div>
                        <strong style="display:block;font-size:15px;">Tanggapan Resmi · apt. Budi Santoso, S.Farm.</strong>
                        <span style="font-size:12px;color:var(--muted);">Jenis Tanggapan: Rekomendasi &amp; Edukasi Dosis</span>
                    </div>
                </div>

                <p style="font-size:14px;color:var(--body);margin:0 0 16px;">
                    Berdasarkan berat badan anak <strong>18 kg</strong>, dosis aman Paracetamol adalah 180–270 mg per kali minum. Ibu dapat memberikan <strong>Paracetamol Sirup 120mg/5ml sebanyak 7,5 ml (1,5 sendok takar)</strong> setiap 4–6 jam bila demam, maksimal 4 kali dalam 24 jam. Pastikan anak cukup minum air putih dan istirahat.
                </p>

                <div class="dosage-highlight">
                    <div class="dosage-icon"><i data-lucide="pill"></i></div>
                    <div>
                        <strong style="display:block;color:var(--forest);font-size:14px;">Rekomendasi: Paracetamol Sirup 120mg/5ml</strong>
                        <span style="font-size:12.5px;color:var(--teal);">Aturan Pakai: 3–4× sehari 7,5 ml sesudah makan bila demam · Tersedia di Apotek (Rp 18.000)</span>
                    </div>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
                    <a href="{{ route('medicines.show', 'paracetamol-500mg') }}" class="btn btn-primary btn-sm">
                        <i data-lucide="external-link"></i> Lihat Detail Obat
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                        <i data-lucide="phone"></i> Konfirmasi Pengambilan via WA
                    </a>
                </div>
            @endif
        </section>
    </div>
@endsection
