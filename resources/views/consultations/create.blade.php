@extends('layouts.app')

@section('title', 'Konsultasi Online')

@section('content')
    <div class="consult-grid">
        {{-- Left: Profil Apoteker (Matches Figma 16:1595) --}}
        <aside class="card">
            <img src="{{ asset('images/apoteker-budi.jpg') }}" alt="apt. Budi Santoso, S.Farm." class="apoteker-photo">
            <span class="badge badge-success" style="margin-bottom:10px;">● Apoteker Siaga Online</span>
            <h2 style="margin:0 0 4px;font-size:21px;color:var(--ink);">apt. Budi Santoso, S.Farm.</h2>
            <p style="margin:0;font-size:12.5px;color:var(--muted);">Apoteker Penanggung Jawab · STRA: 19920814/STRA-UI/2020</p>

            <div class="stat-mini-grid">
                <div class="stat-mini">
                    <small>PENGALAMAN KLINIS</small>
                    <strong>6+ Tahun</strong>
                    <span>Farmasi Komunitas &amp; Anak</span>
                </div>
                <div class="stat-mini mint">
                    <small>LAYANAN KONSULTASI</small>
                    <strong>GRATIS</strong>
                    <span>Edukasi &amp; Konsultasi Obat</span>
                </div>
            </div>
        </aside>

        {{-- Right: Form Permintaan + Gateway Screening (Alur Pak Toni) --}}
        <section class="card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:18px;flex-wrap:wrap;">
                <div>
                    <h1 style="margin:0 0 4px;font-size:22px;color:var(--ink);">Ajukan Konsultasi Obat &amp; Keluhan</h1>
                    <p style="margin:0;font-size:13.5px;color:var(--muted);">Pilih jenis pelayanan, lengkapi data, dan tanggapan resmi Apoteker akan tersimpan di Riwayat Anda.</p>
                </div>
                <a href="{{ route('consultations.index') }}" class="btn btn-outline btn-sm">
                    <i data-lucide="history"></i> Riwayat Saya
                </a>
            </div>

            <form action="{{ route('consultations.show', 'KSL-20261210-001') }}" method="GET">
                <div class="field">
                    <label for="service_type">1. Jenis Pelayanan Konsultasi</label>
                    <select id="service_type" name="service_type" class="select">
                        <option value="swamedikasi" selected>Swamedikasi — Rekomendasi Obat Keluhan Ringan (Dengan Screening)</option>
                        <option value="informasi_obat">Informasi Obat (PIO) — Dosis Anak, Aturan Pakai &amp; Efek Samping</option>
                        <option value="konseling">Konseling Obat — Kepatuhan Obat Kronis &amp; Cek Interaksi</option>
                        <option value="edukasi">Edukasi Kesehatan — Cara Pakai Sediaan Khusus &amp; Pencegahan</option>
                    </select>
                </div>

                {{-- Gateway Screening Tanda Bahaya (Otomatis muncul saat Swamedikasi dipilih) --}}
                <div class="screening-box" id="gateway-screening-box">
                    <h3><i data-lucide="shield-alert"></i> Gateway Screening Tanda Bahaya (Khusus Swamedikasi)</h3>
                    <p>Centang jika pasien mengalami salah satu kondisi di bawah ini. Jika tidak ada, langsung lanjutkan isi keluhan.</p>
                    <div class="screening-list">
                        <label class="screening-item"><input type="checkbox" name="red_flags[]" value="sesak"> Sesak napas berat atau nyeri dada menjalar</label>
                        <label class="screening-item"><input type="checkbox" name="red_flags[]" value="demam"> Demam tinggi (&gt; 38.5°C) berlangsung lebih dari 3 hari</label>
                        <label class="screening-item"><input type="checkbox" name="red_flags[]" value="kejang"> Kejang, kaku kuduk, atau penurunan kesadaran</label>
                        <label class="screening-item"><input type="checkbox" name="red_flags[]" value="alergi"> Reaksi alergi berat (bengkak wajah/bibir atau ruam menyebar)</label>
                        <label class="screening-item"><input type="checkbox" name="red_flags[]" value="bayi"> Bayi usia &lt; 6 bulan atau ibu hamil dengan keluhan berat</label>
                    </div>
                </div>

                <div class="redflag-alert" id="redflag-alert">
                    <h4><i data-lucide="alert-triangle"></i> Terdeteksi Indikasi Tanda Bahaya (Rujukan Medis)</h4>
                    <p>Berdasarkan hasil Gateway Screening, keluhan ini <strong>tidak disarankan untuk swamedikasi mandiri</strong>. Pasien diarahkan segera mendapatkan pemeriksaan langsung oleh Dokter atau ke IGD/Fasilitas Kesehatan terdekat.</p>
                </div>

                <div class="form-row-2">
                    <div class="field">
                        <label for="age">2. Usia Pasien (Tahun)</label>
                        <input id="age" type="number" class="input" placeholder="Contoh: 5" value="5">
                    </div>
                    <div class="field">
                        <label for="weight">3. Berat Badan (Kg)</label>
                        <input id="weight" type="number" step="0.5" class="input" placeholder="Contoh: 18" value="18">
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="field">
                        <label for="allergies">4. Riwayat Alergi Obat</label>
                        <input id="allergies" type="text" class="input" placeholder="Tidak ada / sebutkan obatnya" value="Tidak ada">
                    </div>
                    <div class="field">
                        <label for="current_med">5. Obat yang Sedang Diminum</label>
                        <input id="current_med" type="text" class="input" placeholder="Belum minum obat" value="Belum minum obat">
                    </div>
                </div>

                <div class="field">
                    <label for="complaint">6. Catatan Keluhan / Pertanyaan Pasien</label>
                    <textarea id="complaint" class="textarea" placeholder="Ceritakan gejala, lama keluhan, atau obat yang ingin ditanyakan...">Anak saya usia 5 tahun (BB 18 kg) demam 38°C sejak semalam. Mohon informasi dosis Paracetamol Sirup yang aman.</textarea>
                </div>

                <button type="submit" id="consult-submit-btn" class="btn btn-navy btn-block" style="padding:14px;">
                    Kirim Permintaan Konsultasi →
                </button>
            </form>
        </section>
    </div>
@endsection
