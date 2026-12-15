@extends('layouts.app')

@section('title', 'Edit Konsultasi · ' . $consultation->code)

@section('content')
    @php
        $selectedServiceId = old('service_id', $consultation->service_id);
        $selectedRedFlags = collect(old('red_flags', $consultation->redFlags->pluck('id')->all()))
            ->map(fn ($id) => (int) $id)
            ->all();
    @endphp

    <div class="breadcrumb-bar">
        <a href="{{ route('consultations.show', $consultation->code) }}" class="btn btn-outline btn-sm">
            <i data-lucide="arrow-left"></i> Kembali ke Detail Tiket
        </a>
        <div class="breadcrumb-trail">
            <span>Konsultasi</span> / <span>{{ $consultation->code }}</span> / <strong>Edit</strong>
        </div>
    </div>

    <section class="card" style="max-width:860px;margin:0 auto;">
        <div style="margin-bottom:18px;">
            <span class="badge badge-warning" style="margin-bottom:8px;">Status: Menunggu Tanggapan</span>
            <h1 style="margin:0 0 4px;font-size:22px;color:var(--ink);">Ubah Permintaan Konsultasi ({{ $consultation->code }})</h1>
            <p style="margin:0;font-size:13.5px;color:var(--muted);">Anda dapat memperbarui informasi keluhan selama permintaan belum ditanggapi Apoteker.</p>
        </div>

        <form action="{{ route('consultations.update', $consultation->code) }}" method="POST">
            @csrf
            @method('PUT')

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

            <div class="screening-box" id="gateway-screening-box">
                <h3><i data-lucide="shield-alert"></i> Gateway Screening Tanda Bahaya (Khusus Swamedikasi)</h3>
                <p>Centang jika pasien mengalami salah satu kondisi di bawah ini.</p>
                <div class="screening-list">
                    @foreach ($redFlags as $flag)
                        <label class="screening-item">
                            <input
                                type="checkbox"
                                name="red_flags[]"
                                value="{{ $flag->id }}"
                                @checked(in_array($flag->id, $selectedRedFlags, true))
                            >
                            {{ $flag->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="redflag-alert" id="redflag-alert">
                <h4><i data-lucide="alert-triangle"></i> Terdeteksi Indikasi Tanda Bahaya (Rujukan Medis)</h4>
                <p>Jika disimpan dengan tanda bahaya terpilih, tiket akan otomatis diubah statusnya menjadi <strong>Rujukan Medis</strong>.</p>
            </div>

            <div class="field">
                <label for="medicine_id">2. Obat yang Ingin Ditanyakan (Opsional)</label>
                <select id="medicine_id" name="medicine_id" class="select">
                    <option value="">— Tidak spesifik / keluhan umum —</option>
                    @foreach ($medicines as $med)
                        <option
                            value="{{ $med->id }}"
                            @selected((int) old('medicine_id', $consultation->medicine_id) === $med->id)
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
                        value="{{ old('patient_age', $consultation->patient_age) }}"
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
                        value="{{ old('patient_weight_kg', $consultation->patient_weight_kg) }}"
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
                        value="{{ old('allergies', $consultation->allergies) }}"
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
                        value="{{ old('current_medications', $consultation->current_medications) }}"
                    >
                    @error('current_medications')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="field">
                <label for="complaint">7. Catatan Keluhan / Pertanyaan Pasien</label>
                <textarea id="complaint" name="complaint" class="textarea" required>{{ old('complaint', $consultation->complaint) }}</textarea>
                @error('complaint')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;">
                <a href="{{ route('consultations.show', $consultation->code) }}" class="btn btn-outline">Batal</a>
                <button
                    type="submit"
                    id="consult-submit-btn"
                    data-default-label="Simpan Perubahan Konsultasi"
                    class="btn btn-primary"
                >
                    Simpan Perubahan Konsultasi
                </button>
            </div>
        </form>
    </section>
@endsection
