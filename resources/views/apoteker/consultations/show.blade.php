@extends('layouts.admin')

@section('title', 'Tanggapi Konsultasi · ' . $consultation->code)

@section('content')
    @php
        $resp = $consultation->response;
        $statusMeta = match ($consultation->status) {
            'ditanggapi' => ['label' => 'Ditanggapi', 'class' => 'badge-success'],
            'rujukan_medis' => ['label' => 'Rujukan Medis', 'class' => 'badge-danger'],
            'selesai' => ['label' => 'Selesai', 'class' => 'badge-mint'],
            default => ['label' => 'Menunggu Tanggapan', 'class' => 'badge-warning'],
        };
    @endphp

    <div class="breadcrumb-bar" style="margin-bottom:0;">
        <a href="{{ route('apoteker.consultations.index') }}" class="btn btn-outline btn-sm">
            <i data-lucide="arrow-left"></i> Kembali ke Antrean
        </a>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <span class="badge badge-mint">Kode Tiket: {{ $consultation->code }}</span>
            <span class="badge {{ $statusMeta['class'] }}">{{ $statusMeta['label'] }}</span>
        </div>
    </div>

    <div class="consult-grid">
        {{-- Left: Ringkasan Pasien & Hasil Screening --}}
        <section class="panel-card">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:12px;flex-wrap:wrap;">
                <span class="badge badge-mint">{{ $consultation->service?->name ?? 'Konsultasi' }}</span>
                @if ($consultation->has_red_flag)
                    <span class="badge badge-danger"><i data-lucide="shield-alert"></i> Terdeteksi Tanda Bahaya</span>
                @elseif ($consultation->service?->requires_screening)
                    <span class="badge badge-success"><i data-lucide="shield-check"></i> Aman untuk Swamedikasi</span>
                @else
                    <span class="badge badge-mint">Tanpa Skrining</span>
                @endif
            </div>

            <h2 style="margin:0 0 4px;font-size:18px;">
                {{ $consultation->patient?->name ?? 'Pasien' }}
                @if ($consultation->patient_age)
                    ({{ $consultation->patient_age }} Tahun)
                @endif
            </h2>
            <p style="margin:0 0 16px;font-size:12.5px;color:var(--muted);">
                BB: {{ $consultation->patient_weight_kg ? rtrim(rtrim((string) $consultation->patient_weight_kg, '0'), '.').' kg' : '-' }} ·
                Alergi: {{ $consultation->allergies ?: 'Tidak ada' }} ·
                Obat saat ini: {{ $consultation->current_medications ?: 'Belum minum obat' }}
            </p>

            @if ($consultation->medicine)
                <div class="dosage-highlight" style="margin-bottom:14px;">
                    <div class="dosage-icon"><i data-lucide="pill"></i></div>
                    <div>
                        <strong style="display:block;color:var(--forest);font-size:13.5px;">Obat yang Ditanyakan Pasien</strong>
                        <span style="font-size:12.5px;color:var(--teal);">{{ $consultation->medicine->name }}</span>
                    </div>
                </div>
            @endif

            <div class="info-panel" style="margin:0;">
                <h3>Keluhan Pasien</h3>
                <p style="margin:0;font-size:13.5px;color:var(--ink);line-height:1.6;">
                    "{{ $consultation->complaint }}"
                </p>
            </div>

            @if ($consultation->has_red_flag && $consultation->redFlags->isNotEmpty())
                <div class="redflag-alert show" style="margin-top:16px;margin-bottom:0;">
                    <h4><i data-lucide="alert-triangle"></i> Gejala Tanda Bahaya Terdeteksi</h4>
                    <ul style="margin:6px 0 0;padding-left:18px;font-size:13px;color:#7F1D1D;">
                        @foreach ($consultation->redFlags as $rf)
                            <li><strong>{{ $rf->name }}</strong></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>

        {{-- Right: Form Tanggapan Resmi Apoteker --}}
        <section class="panel-card">
            <h2 style="margin:0 0 4px;font-size:18px;">
                {{ $resp ? 'Perbarui Tanggapan Resmi Apoteker' : 'Form Tanggapan Resmi Apoteker' }}
            </h2>
            @if ($resp)
                <p style="margin:0 0 14px;font-size:12.5px;color:var(--muted);">
                    Terakhir ditanggapi oleh <strong>{{ $resp->pharmacist?->name ?? 'Apoteker' }}</strong> pada {{ $resp->updated_at?->translatedFormat('d M Y, H:i') }} WIB.
                </p>
            @endif

            <form
                action="{{ route('apoteker.consultations.respond', $consultation->code) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="field">
                    <label for="response_type">Jenis Tanggapan</label>
                    @php
                        $selectedType = old('response_type', $resp?->response_type ?? ($consultation->has_red_flag ? 'rujukan' : 'rekomendasi'));
                    @endphp
                    <select id="response_type" name="response_type" class="select" required>
                        <option value="rekomendasi" @selected($selectedType === 'rekomendasi')>Rekomendasi Obat Bebas</option>
                        <option value="informasi" @selected($selectedType === 'informasi')>Informasi Obat (PIO)</option>
                        <option value="edukasi" @selected($selectedType === 'edukasi')>Edukasi Kesehatan</option>
                        <option value="rujukan" @selected($selectedType === 'rujukan')>Rujukan Pemeriksaan Dokter</option>
                    </select>
                    @error('response_type')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="recommended_medicine_id">Rekomendasi Obat dari Katalog (Opsional)</label>
                    @php
                        $selectedRecMed = old('recommended_medicine_id', $resp?->recommended_medicine_id ?? $consultation->medicine_id);
                    @endphp
                    <select id="recommended_medicine_id" name="recommended_medicine_id" class="select">
                        <option value="">— Tidak menyertakan rekomendasi obat —</option>
                        @foreach ($medicines as $med)
                            <option value="{{ $med->id }}" @selected((int) $selectedRecMed === $med->id)>
                                {{ $med->name }} ({{ $med->packaging ?? $med->unit }} · Stok: {{ $med->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('recommended_medicine_id')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="dosage_instruction">Instruksi Dosis &amp; Aturan Pakai (Opsional)</label>
                    <input
                        id="dosage_instruction"
                        name="dosage_instruction"
                        type="text"
                        class="input"
                        placeholder="Contoh: 3–4 kali sehari 1 kaplet sesudah makan bila demam"
                        value="{{ old('dosage_instruction', $resp?->dosage_instruction) }}"
                    >
                    @error('dosage_instruction')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="message">Penjelasan &amp; Edukasi Apoteker</label>
                    <textarea
                        id="message"
                        name="message"
                        class="textarea"
                        placeholder="Tuliskan penjelasan klinis, edukasi penggunaan obat, atau arahan pemeriksaan dokter..."
                        required
                    >{{ old('message', $resp?->message) }}</textarea>
                    @error('message')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="attachment">Lampiran Edukasi / Panduan (Opsional · PDF, JPG, PNG maks. 2MB)</label>
                    <input id="attachment" name="attachment" type="file" class="input" accept=".pdf,.jpg,.jpeg,.png,.webp">
                    @if ($resp?->attachment_path)
                        <div style="margin-top:6px;font-size:12.5px;">
                            Lampiran saat ini:
                            <a href="{{ asset('storage/'.$resp->attachment_path) }}" target="_blank" rel="noopener" style="color:var(--teal);font-weight:700;">
                                Lihat berkas terunggah
                            </a>
                        </div>
                    @endif
                    @error('attachment')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('apoteker.consultations.index') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="send"></i> {{ $resp ? 'Simpan Perubahan Tanggapan' : 'Kirim Tanggapan ke Pasien' }}
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
