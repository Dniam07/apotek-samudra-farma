@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">PASIEN AKTIF</span>
                <span class="kpi-icon"><i data-lucide="users"></i></span>
            </div>
            <div class="kpi-value">142 Pasien</div>
            <div class="kpi-bar"><div class="kpi-bar-fill" style="width:74%;"></div></div>
            <div class="kpi-sub">+18% minggu ini · 12 pasien menunggu tanggapan konsultasi</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">KONSULTASI HARI INI</span>
                <span class="kpi-icon"><i data-lucide="stethoscope"></i></span>
            </div>
            <div class="kpi-value">89 Sesi</div>
            <div class="kpi-bar"><div class="kpi-bar-fill green" style="width:84%;"></div></div>
            <div class="kpi-sub">81 Ditanggapi · 5 Menunggu · 3 Rujukan Medis (Gateway Screening)</div>
        </div>
    </div>

    <section class="panel-card">
        <div class="panel-head">
            <h2>Antrean Konsultasi Pasien</h2>
            <span class="badge badge-mint">● Live Queue (3 Permintaan Terbaru)</span>
        </div>

        <div class="list-stack">
            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="user"></i></div>
                    <div class="list-row-info">
                        <strong>Rizky Pratama · Swamedikasi (28 Thn)</strong>
                        <span>Keluhan: Demam ringan 37.8°C dan pusing sejak kemarin · Menunggu tanggapan Apoteker</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <span class="badge badge-warning">Menunggu</span>
                    <a href="{{ route('apoteker.consultations.show', 'KSL-20261210-002') }}" class="btn btn-edit">Tinjau</a>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="user"></i></div>
                    <div class="list-row-info">
                        <strong>Siti Aminah · Informasi Obat / PIO (Anak 5 Thn, BB 18 kg)</strong>
                        <span>Keluhan: Tanya takaran dosis Paracetamol Sirup 120mg/5ml yang aman untuk anak</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <span class="badge badge-success">Ditanggapi</span>
                    <a href="{{ route('apoteker.consultations.show', 'KSL-20261210-001') }}" class="btn btn-outline btn-sm">Detail</a>
                </div>
            </div>

            <div class="list-row">
                <div class="list-row-left">
                    <div class="row-avatar"><i data-lucide="shield-alert" style="color:var(--danger-txt);"></i></div>
                    <div class="list-row-info">
                        <strong>Hendra Wijaya · Swamedikasi (45 Thn)</strong>
                        <span>Gateway Screening: Demam tinggi &gt; 3 hari disertai lemas · Otomatis diarahkan ke Rujukan Medis</span>
                    </div>
                </div>
                <div class="list-row-actions">
                    <span class="badge badge-danger">Rujukan Medis</span>
                    <a href="{{ route('apoteker.consultations.show', 'KSL-20261210-003') }}" class="btn btn-outline btn-sm">Log</a>
                </div>
            </div>
        </div>
    </section>
@endsection
