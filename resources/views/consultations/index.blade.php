@extends('layouts.app')

@section('title', 'Riwayat Konsultasi Saya')

@section('content')
    <div class="breadcrumb-bar">
        <div>
            <h1 style="margin:0 0 4px;font-size:24px;color:var(--forest);">Riwayat Konsultasi Online</h1>
            <p style="margin:0;font-size:13.5px;color:var(--muted);">Pantau status permintaan dan baca hasil tanggapan resmi dari Apoteker Samudra Farma.</p>
        </div>
        <a href="{{ route('consultations.create') }}" class="btn btn-primary">
            <i data-lucide="plus"></i> Ajukan Konsultasi Baru
        </a>
    </div>

    <div class="panel-card">
        <div class="list-stack">
            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="check-circle-2" style="color:var(--success-txt);"></i></div>
                    <div class="list-row-info">
                        <strong>KSL-20261210-001 · Informasi Obat (PIO)</strong>
                        <span>Anak usia 5 tahun (BB 18 kg) demam 38°C — Tanya takaran Paracetamol Sirup 120mg/5ml</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <span class="badge badge-success">Ditanggapi</span>
                    <a href="{{ route('consultations.show', 'KSL-20261210-001') }}" class="btn btn-edit">Lihat Hasil →</a>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="clock" style="color:var(--warn-txt);"></i></div>
                    <div class="list-row-info">
                        <strong>KSL-20261210-002 · Swamedikasi</strong>
                        <span>Pusing &amp; demam ringan 37.8°C — Apakah aman minum Paracetamol bersamaan Vitamin C?</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <span class="badge badge-warning">Menunggu Apoteker</span>
                    <a href="{{ route('consultations.show', 'KSL-20261210-002') }}" class="btn btn-outline btn-sm">Detail</a>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="shield-alert" style="color:var(--danger-txt);"></i></div>
                    <div class="list-row-info">
                        <strong>KSL-20261210-003 · Swamedikasi (Gateway Screening)</strong>
                        <span>Demam tinggi 39°C lebih dari 3 hari disertai lemas — Terdeteksi tanda bahaya</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <span class="badge badge-danger">Rujukan Medis</span>
                    <a href="{{ route('consultations.show', 'KSL-20261210-003') }}" class="btn btn-delete">Lihat Arahan</a>
                </div>
            </div>
        </div>
    </div>
@endsection
