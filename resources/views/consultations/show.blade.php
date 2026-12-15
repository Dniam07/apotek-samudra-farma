@extends('layouts.app')

@section('title', 'Hasil Konsultasi · ' . $consultation->code)

@section('content')
    @php
        $statusMeta = match ($consultation->status) {
            'ditanggapi' => ['label' => 'Ditanggapi Apoteker', 'class' => 'badge-success'],
            'rujukan_medis' => ['label' => 'Rujukan Medis', 'class' => 'badge-danger'],
            'selesai' => ['label' => 'Selesai', 'class' => 'badge-mint'],
            default => ['label' => 'Menunggu Tanggapan', 'class' => 'badge-warning'],
        };

        $responseTypeLabels = [
            'informasi' => 'Informasi Obat (PIO)',
            'edukasi' => 'Edukasi Kesehatan',
            'rekomendasi' => 'Rekomendasi Obat (OTC)',
            'rujukan' => 'Rujukan Pemeriksaan Medis',
        ];

        $isOwner = auth()->id() === $consultation->user_id;
    @endphp

    <div class="breadcrumb-bar">
        <a href="{{ route('consultations.index') }}" class="btn btn-outline btn-sm">
            <i data-lucide="arrow-left"></i> Kembali ke Riwayat
        </a>
        <div class="breadcrumb-trail">
            <span>Konsultasi</span> / <span>Riwayat</span> / <strong>{{ $consultation->code }}</strong>
        </div>
    </div>

    <div class="consult-grid">
        {{-- Left: Data Pasien & Keluhan --}}
        <section class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
                <span class="badge badge-mint">{{ $consultation->service?->name ?? 'Konsultasi' }}</span>
                <span class="badge {{ $statusMeta['class'] }}">{{ $statusMeta['label'] }}</span>
            </div>

            <h2 style="margin:0 0 6px;font-size:19px;">Tiket {{ $consultation->code }}</h2>
            <p style="margin:0 0 16px;font-size:12.5px;color:var(--muted);">
                Diajukan: {{ $consultation->created_at?->translatedFormat('d M Y, H:i') }} WIB ·
                Pasien: {{ $consultation->patient?->name ?? 'Pasien' }}
            </p>

            <div class="info-panel" style="margin-top:0;">
                <h3>Data Pasien &amp; Keluhan</h3>
                <ul>
                    <li>
                        Usia / Berat Badan:
                        <strong>
                            {{ $consultation->patient_age ?? '-' }} Tahun
                            @if ($consultation->patient_weight_kg)
                                / {{ rtrim(rtrim((string) $consultation->patient_weight_kg, '0'), '.') }} kg
                            @endif
                        </strong>
                    </li>
                    <li>Riwayat Alergi: <strong>{{ $consultation->allergies ?: 'Tidak ada' }}</strong></li>
                    <li>Obat Sedang Diminum: <strong>{{ $consultation->current_medications ?: 'Belum minum obat' }}</strong></li>
                    @if ($consultation->medicine)
                        <li>
                            Obat yang Ditanyakan:
                            <a href="{{ route('medicines.show', $consultation->medicine->slug) }}" style="color:var(--teal);font-weight:700;">
                                {{ $consultation->medicine->name }}
                            </a>
                        </li>
                    @endif
                </ul>
                <p style="margin:12px 0 0;font-size:13.5px;color:var(--ink);line-height:1.6;">
                    "{{ $consultation->complaint }}"
                </p>
            </div>

            @if ($isOwner && in_array($consultation->status, ['menunggu', 'rujukan_medis'], true))
                <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
                    @if ($consultation->status === 'menunggu')
                        <a href="{{ route('consultations.edit', $consultation->code) }}" class="btn btn-edit">
                            <i data-lucide="pencil"></i> Edit Permintaan
                        </a>
                    @endif
                    <form
                        action="{{ route('consultations.destroy', $consultation->code) }}"
                        method="POST"
                        onsubmit="return confirm('Batalkan dan hapus permintaan konsultasi {{ $consultation->code }}?');"
                        style="margin:0;"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">
                            <i data-lucide="trash-2"></i> Batalkan &amp; Hapus
                        </button>
                    </form>
                </div>
            @endif
        </section>

        {{-- Right: Hasil Gateway Screening / Tanggapan Resmi Apoteker --}}
        <section class="card">
            @if ($consultation->has_red_flag && ! $consultation->response)
                <div class="redflag-alert show" style="margin-bottom:0;">
                    <h4><i data-lucide="shield-alert"></i> Arahan Pemeriksaan Medis (Gateway Screening)</h4>
                    <p style="margin-bottom:10px;">
                        Sistem mendeteksi indikasi tanda bahaya sehingga <strong>swamedikasi mandiri tidak disarankan</strong>. Mohon segera periksa langsung ke Dokter atau IGD terdekat:
                    </p>
                    @if ($consultation->redFlags->isNotEmpty())
                        <ul style="margin:0 0 14px;padding-left:18px;font-size:13px;color:#7F1D1D;">
                            @foreach ($consultation->redFlags as $rf)
                                <li style="margin-bottom:6px;">
                                    <strong>{{ $rf->name }}</strong>
                                    @if ($rf->advice)
                                        — {{ $rf->advice }}
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <a href="https://maps.google.com/?q=Rumah+Sakit+Purwokerto" target="_blank" rel="noopener" class="btn btn-danger-solid btn-sm">
                        <i data-lucide="map-pin"></i> Cari Fasilitas Kesehatan Terdekat
                    </a>
                </div>
            @elseif ($consultation->response)
                @php
                    $resp = $consultation->response;
                    $recMed = $resp->recommendedMedicine;
                @endphp
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                    <div class="row-avatar" style="background:var(--mint);color:var(--teal);border-color:var(--teal);">
                        <i data-lucide="stethoscope"></i>
                    </div>
                    <div>
                        <strong style="display:block;font-size:15px;">
                            Tanggapan Resmi · {{ $resp->pharmacist?->name ?? 'Apoteker Samudra Farma' }}
                        </strong>
                        <span style="font-size:12px;color:var(--muted);">
                            Jenis Tanggapan: {{ $responseTypeLabels[$resp->response_type] ?? ucfirst($resp->response_type) }} ·
                            {{ $resp->updated_at?->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    </div>
                </div>

                @if ($consultation->has_red_flag && $consultation->redFlags->isNotEmpty())
                    <div class="redflag-alert show" style="margin-bottom:16px;">
                        <h4><i data-lucide="shield-alert"></i> Catatan Tanda Bahaya (Gateway Screening)</h4>
                        <p style="margin:0;">Terdeteksi: {{ $consultation->redFlags->pluck('name')->join(', ') }}.</p>
                    </div>
                @endif

                <p style="font-size:14px;color:var(--body);margin:0 0 16px;line-height:1.7;white-space:pre-line;">{{ $resp->message }}</p>

                @if ($recMed || $resp->dosage_instruction)
                    <div class="dosage-highlight">
                        <div class="dosage-icon"><i data-lucide="pill"></i></div>
                        <div>
                            @if ($recMed)
                                <strong style="display:block;color:var(--forest);font-size:14px;">
                                    Rekomendasi: {{ $recMed->name }}
                                </strong>
                            @endif
                            <span style="font-size:12.5px;color:var(--teal);">
                                @if ($resp->dosage_instruction)
                                    Aturan Pakai: {{ $resp->dosage_instruction }}
                                @endif
                                @if ($recMed)
                                    {{ $resp->dosage_instruction ? ' · ' : '' }}Rp {{ number_format($recMed->price, 0, ',', '.') }}/{{ $recMed->unit }}
                                @endif
                            </span>
                        </div>
                    </div>
                @endif

                @if ($resp->attachment_path)
                    <div style="margin-top:14px;">
                        <a href="{{ asset('storage/'.$resp->attachment_path) }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                            <i data-lucide="paperclip"></i> Lihat Lampiran Edukasi Apoteker
                        </a>
                    </div>
                @endif

                <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
                    @if ($recMed)
                        <a href="{{ route('medicines.show', $recMed->slug) }}" class="btn btn-primary btn-sm">
                            <i data-lucide="external-link"></i> Lihat Detail Obat
                        </a>
                    @endif
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                        <i data-lucide="phone"></i> Konfirmasi Pengambilan via WA
                    </a>
                </div>
            @else
                <div class="info-panel" style="margin-top:0;">
                    <h3><i data-lucide="clock"></i> Menunggu Tanggapan Apoteker</h3>
                    <p style="margin:0;font-size:13.5px;color:var(--body);line-height:1.6;">
                        Permintaan konsultasi Anda sudah lolos Gateway Screening dan masuk ke antrean Apoteker Samudra Farma. Anda masih dapat mengubah keluhan selama belum ditanggapi.
                    </p>
                </div>
            @endif
        </section>
    </div>
@endsection
