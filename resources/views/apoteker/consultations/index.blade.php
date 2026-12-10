@extends('layouts.admin')

@section('title', 'Antrean Konsultasi Apoteker')

@section('content')
    <section class="panel-card">
        <div class="panel-head">
            <div>
                <h2 style="font-size:18px;margin-bottom:2px;">Antrean Permintaan Konsultasi Pasien</h2>
                <span style="font-size:12.5px;color:var(--muted);">Tinjau keluhan, hasil Gateway Screening, dan berikan tanggapan resmi berbasis Request–Response.</span>
            </div>
            <div class="chip-group">
                <button type="button" class="filter-chip active" data-filter-chip="all">Semua (3)</button>
                <button type="button" class="filter-chip" data-filter-chip="menunggu">Menunggu</button>
                <button type="button" class="filter-chip" data-filter-chip="ditanggapi">Ditanggapi</button>
                <button type="button" class="filter-chip" data-filter-chip="rujukan">Rujukan Medis</button>
            </div>
        </div>

        <div class="list-stack">
            <div class="list-row" data-filter-item data-category="menunggu">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="clock" style="color:var(--warn-txt);"></i></div>
                    <div class="list-row-info">
                        <strong>KSL-20261210-002 · Rizky Pratama (Swamedikasi · Lolos Screening)</strong>
                        <span>Pusing &amp; demam ringan 37.8°C sejak kemarin · Alergi: Tidak ada · Sedang minum: Vitamin C</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <span class="badge badge-warning">Menunggu</span>
                    <a href="{{ route('apoteker.consultations.show', 'KSL-20261210-002') }}" class="btn btn-primary btn-sm">Beri Tanggapan →</a>
                </div>
            </div>

            <div class="list-row" data-filter-item data-category="ditanggapi">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="check-circle-2" style="color:var(--success-txt);"></i></div>
                    <div class="list-row-info">
                        <strong>KSL-20261210-001 · Siti Aminah (Informasi Obat / PIO · Anak 5 Thn, BB 18 kg)</strong>
                        <span>Tanya takaran dosis Paracetamol Sirup 120mg/5ml · Ditanggapi oleh apt. Budi Santoso</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <span class="badge badge-success">Ditanggapi</span>
                    <a href="{{ route('apoteker.consultations.show', 'KSL-20261210-001') }}" class="btn btn-edit">Lihat Tanggapan</a>
                </div>
            </div>

            <div class="list-row" data-filter-item data-category="rujukan">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="shield-alert" style="color:var(--danger-txt);"></i></div>
                    <div class="list-row-info">
                        <strong>KSL-20261210-003 · Hendra Wijaya (Swamedikasi · Red Flag Terdeteksi)</strong>
                        <span>Demam tinggi 39°C lebih dari 3 hari · Diarahkan otomatis ke pemeriksaan dokter</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <span class="badge badge-danger">Rujukan Medis</span>
                    <a href="{{ route('apoteker.consultations.show', 'KSL-20261210-003') }}" class="btn btn-outline btn-sm">Detail</a>
                </div>
            </div>
        </div>
    </section>
@endsection
