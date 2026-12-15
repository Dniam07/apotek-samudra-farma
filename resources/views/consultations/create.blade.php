@extends('layouts.app')

@section('title', 'Konsultasi Online')

@section('content')
    @php
        $pharmacistName = $featuredPharmacist?->name ?? 'apt. Budi Santoso, S.Farm.';
        $pharmacistStra = $featuredPharmacist?->pharmacistProfile?->stra_number ?? '19920814/STRA-UI/2020';
        $pharmacistSpec = $featuredPharmacist?->pharmacistProfile?->specialization ?? 'Farmasi Komunitas & Anak';
        $pharmacistExp = $featuredPharmacist?->pharmacistProfile?->experience_years ?? 6;
        $selectedServiceId = old('service_id', $services->first()?->id);
        $oldRedFlags = collect(old('red_flags', []))->map(fn ($id) => (int) $id)->all();
    @endphp

    <div class="consult-grid">
        {{-- Left: Profil Apoteker --}}
        <aside class="card">
            <img src="{{ asset('images/apoteker-budi.jpg') }}" alt="{{ $pharmacistName }}" class="apoteker-photo">
            <span class="badge badge-success" style="margin-bottom:10px;">● Apoteker Siaga Online</span>
            <h2 style="margin:0 0 4px;font-size:21px;color:var(--ink);">{{ $pharmacistName }}</h2>
            <p style="margin:0;font-size:12.5px;color:var(--muted);">Apoteker Penanggung Jawab · STRA: {{ $pharmacistStra }}</p>

            <div class="stat-mini-grid">
                <div class="stat-mini">
                    <small>PENGALAMAN KLINIS</small>
                    <strong>{{ $pharmacistExp }}+ Tahun</strong>
                    <span>{{ $pharmacistSpec }}</span>
                </div>
                <div class="stat-mini mint">
                    <small>LAYANAN KONSULTASI</small>
                    <strong>GRATIS</strong>
                    <span>Edukasi &amp; Konsultasi Obat</span>
                </div>
            </div>

            <div class="info-panel" style="margin-top:16px;">
                <h3>Cara Konsultasi Online</h3>
                <ul>
                    <li>Pilih salah satu dari 4 jenis layanan farmasi sesuai kebutuhan Anda.</li>
                    <li>Khusus <strong>Swamedikasi</strong>, lengkapi pemeriksaan tanda bahaya terlebih dahulu.</li>
                    <li>Tanggapan resmi Apoteker tersimpan di halaman <strong>Riwayat Saya</strong>.</li>
                </ul>
            </div>
        </aside>

        {{-- Right: Form Permintaan + Gateway Screening --}}
        <section class="card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:18px;flex-wrap:wrap;">
                <div>
                    <h1 style="margin:0 0 4px;font-size:22px;color:var(--ink);">Ajukan Konsultasi Obat &amp; Keluhan</h1>
                    <p style="margin:0;font-size:13.5px;color:var(--muted);">Pilih jenis pelayanan, lengkapi data, dan tanggapan resmi Apoteker akan tersimpan di Riwayat Anda.</p>
                </div>
                @auth
                    @if (auth()->user()->hasRole('pasien'))
                        <a href="{{ route('consultations.index') }}" class="btn btn-outline btn-sm">
                            <i data-lucide="history"></i> Riwayat Saya
                        </a>
                    @else
                        <a href="{{ route('apoteker.consultations.index') }}" class="btn btn-teal btn-sm">
                            <i data-lucide="message-square"></i> Buka Antrean Apoteker
                        </a>
                    @endif
                @endauth
            </div>

            @guest
                <div class="info-panel" style="margin:0 0 18px;border-color:var(--teal);background:var(--mint);">
                    <h3 style="color:var(--forest);margin-bottom:6px;">Masuk untuk Mengajukan Konsultasi &amp; Menyimpan Riwayat</h3>
                    <p style="margin:0 0 14px;font-size:13.5px;color:var(--body);line-height:1.6;">
                        Formulir konsultasi dan tanggapan resmi Apoteker terhubung ke akun Anda agar riwayat medis dan rekomendasi obat tersimpan aman. Silakan masuk atau daftar akun pasien terlebih dahulu.
                    </p>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i data-lucide="log-in"></i> Masuk ke Akun
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline">
                            <i data-lucide="user-plus"></i> Daftar Pasien Baru
                        </a>
                    </div>
                </div>

                <div>
                    <h2 style="margin:0 0 10px;font-size:16px;color:var(--ink);">4 Jenis Layanan Konsultasi Tersedia</h2>
                    <div class="list-stack">
                        @foreach ($services as $service)
                            <div class="list-row">
                                <div class="list-row-left">
                                    <div class="row-avatar"><i data-lucide="{{ $service->requires_screening ? 'shield-alert' : 'stethoscope' }}"></i></div>
                                    <div class="list-row-info">
                                        <strong>{{ $service->name }}</strong>
                                        <span>{{ $service->description }}</span>
                                    </div>
                                </div>
                                @if ($service->requires_screening)
                                    <span class="badge badge-warning" style="white-space:nowrap;flex-shrink:0;">Skrining Gejala</span>
                                @else
                                    <span class="badge badge-mint" style="white-space:nowrap;flex-shrink:0;">Dijawab Apoteker</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @elseif (! auth()->user()->hasRole('pasien'))
                <div class="info-panel" style="margin:0 0 18px;border-color:var(--teal);background:var(--mint);">
                    <h3 style="color:var(--forest);margin-bottom:6px;">Anda Sedang Masuk sebagai {{ auth()->user()->role?->name ?? 'Staf' }}</h3>
                    <p style="margin:0 0 14px;font-size:13.5px;color:var(--body);line-height:1.6;">
                        Formulir pengajuan konsultasi hanya digunakan oleh akun <strong>Pasien</strong>. Sebagai staf apotek, Anda dapat meninjau dan menanggapi permintaan pasien melalui Panel Antrean Apoteker.
                    </p>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <a href="{{ route('apoteker.consultations.index') }}" class="btn btn-primary">
                            <i data-lucide="message-square"></i> Kelola Antrean Konsultasi
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">
                            <i data-lucide="layout-grid"></i> Ke Dashboard Panel
                        </a>
                    </div>
                </div>
            @else
                <form action="{{ route('consultations.store') }}" method="POST">
                    @csrf

                    <div class="field">
                        <label for="service_type">1. Jenis Pelayanan Konsultasi</label>
                        <select id="service_type" name="service_id" class="select" required>
                            @foreach ($services as $service)
                                <option
                                    value="{{ $service->id }}"
                                    data-requires-screening="{{ $service->requires_screening ? '1' : '0' }}"
                                    @selected((int) $selectedServiceId === $service->id)
                                >
                                    {{ $service->name }} — {{ $service->description }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pemeriksaan Tanda Bahaya (Otomatis muncul saat layanan butuh skrining) --}}
                    <div class="screening-box" id="gateway-screening-box">
                        <h3><i data-lucide="shield-alert"></i> Pemeriksaan Tanda Bahaya (Khusus Swamedikasi)</h3>
                        <p>Centang jika pasien mengalami salah satu kondisi di bawah ini. Jika tidak ada, langsung lanjutkan isi keluhan.</p>
                        <div class="screening-list">
                            @foreach ($redFlags as $flag)
                                <label class="screening-item">
                                    <input
                                        type="checkbox"
                                        name="red_flags[]"
                                        value="{{ $flag->id }}"
                                        @checked(in_array($flag->id, $oldRedFlags, true))
                                    >
                                    {{ $flag->name }}
                                </label>
                            @endforeach
                        </div>
                        @error('red_flags.*')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="redflag-alert" id="redflag-alert">
                        <h4><i data-lucide="alert-triangle"></i> Terdeteksi Indikasi Tanda Bahaya (Rujukan Medis)</h4>
                        <p>Berdasarkan gejala yang Anda pilih, keluhan ini <strong>tidak disarankan untuk swamedikasi mandiri</strong>. Sistem akan menyimpan tiket sebagai <strong>Rujukan Medis</strong> agar Anda segera memeriksakan diri ke Dokter atau IGD terdekat.</p>
                    </div>

                    <div class="field">
                        <label for="medicine_id">2. Obat yang Ingin Ditanyakan (Opsional)</label>
                        <select id="medicine_id" name="medicine_id" class="select">
                            <option value="">— Tidak spesifik / keluhan umum —</option>
                            @foreach ($medicines as $med)
                                <option
                                    value="{{ $med->id }}"
                                    @selected((int) old('medicine_id', $selectedMedicineId) === $med->id)
                                >
                                    {{ $med->name }}{{ $med->packaging ? ' ('.$med->packaging.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('medicine_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row-2">
                        <div class="field">
                            <label for="patient_age">3. Usia Pasien (Tahun)</label>
                            <input
                                id="patient_age"
                                name="patient_age"
                                type="number"
                                min="0"
                                max="120"
                                class="input"
                                placeholder="Contoh: 25"
                                value="{{ old('patient_age') }}"
                                required
                            >
                            @error('patient_age')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="patient_weight_kg">4. Berat Badan (Kg · Opsional)</label>
                            <input
                                id="patient_weight_kg"
                                name="patient_weight_kg"
                                type="number"
                                step="0.5"
                                min="1"
                                max="300"
                                class="input"
                                placeholder="Contoh: 60"
                                value="{{ old('patient_weight_kg') }}"
                            >
                            @error('patient_weight_kg')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="field">
                            <label for="allergies">5. Riwayat Alergi Obat</label>
                            <input
                                id="allergies"
                                name="allergies"
                                type="text"
                                class="input"
                                placeholder="Tidak ada / sebutkan nama obatnya"
                                value="{{ old('allergies', 'Tidak ada') }}"
                            >
                            @error('allergies')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="current_medications">6. Obat yang Sedang Diminum</label>
                            <input
                                id="current_medications"
                                name="current_medications"
                                type="text"
                                class="input"
                                placeholder="Belum minum obat"
                                value="{{ old('current_medications', 'Belum minum obat') }}"
                            >
                            @error('current_medications')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="field">
                        <label for="complaint">7. Catatan Keluhan / Pertanyaan Pasien</label>
                        <textarea
                            id="complaint"
                            name="complaint"
                            class="textarea"
                            placeholder="Ceritakan gejala, lama keluhan, atau pertanyaan dosis/aturan pakai obat..."
                            required
                        >{{ old('complaint') }}</textarea>
                        @error('complaint')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        id="consult-submit-btn"
                        data-default-label="Kirim Permintaan Konsultasi"
                        class="btn btn-navy btn-block"
                        style="padding:14px;"
                    >
                        Kirim Permintaan Konsultasi
                    </button>
                </form>
            @endguest
        </section>
    </div>
@endsection
