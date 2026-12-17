@extends('layouts.app')

@section('title', $medicine->name)

@section('content')
    <div class="breadcrumb-bar">
        <a href="{{ route('medicines.index') }}" class="btn btn-outline btn-sm">
            <i data-lucide="arrow-left"></i>
            Kembali ke Katalog
        </a>
        <div class="breadcrumb-trail">
            <span>Obat</span> / <span>{{ $medicine->category->name ?? 'Umum' }}</span> / <strong>{{ $medicine->name }}</strong>
        </div>
    </div>

    <section class="detail-card">
        <div class="detail-photo">
            <img src="{{ $medicine->image ? asset('storage/' . $medicine->image) : asset('images/med-paracetamol.jpg') }}"
                 alt="{{ $medicine->name }}">
        </div>

        <div>
            @if($medicine->stock == 0)
                <span class="badge badge-danger" style="margin-bottom:10px; background:#fee2e2; color:#b91c1c;">
                    <i data-lucide="x-circle"></i>
                    {{ strtoupper($medicine->drug_class) }} · STOK HABIS · RP {{ number_format($medicine->price, 0, ',', '.') }}
                </span>
            @else
                <span class="badge badge-success" style="margin-bottom:10px;">
                    <i data-lucide="check-circle-2"></i>
                    {{ strtoupper($medicine->drug_class) }} · STOK: {{ $medicine->stock }} {{ strtoupper($medicine->unit) }} · RP {{ number_format($medicine->price, 0, ',', '.') }}
                </span>
            @endif

            <h1 style="margin:4px 0 6px;font-size:32px;color:var(--ink);">{{ $medicine->name }}</h1>
            <p style="margin:0;color:var(--teal);font-weight:700;font-size:14.5px;">
                {{ $medicine->category->name ?? 'Umum' }} · {{ $medicine->packaging }}
                @if($medicine->rack_location)
                    · Lokasi Rak: {{ $medicine->rack_location }}
                @endif
            </p>

            <div class="info-panel">
                <h3>Indikasi, Dosis &amp; Aturan Pakai Resmi:</h3>
                <ul>
                    <li><strong>Indikasi:</strong> {{ $medicine->indication }}</li>
                    <li><strong>Dosis &amp; Aturan Pakai:</strong> {{ $medicine->dosage }}</li>
                    @if($medicine->warning)
                        <li><strong>Perhatian &amp; Peringatan:</strong> {{ $medicine->warning }}</li>
                    @endif
                </ul>
            </div>

            <a href="{{ route('consultations.create', ['obat' => $medicine->slug]) }}" class="btn btn-navy btn-block" style="padding:14px;">
                <i data-lucide="stethoscope"></i>
                Tanya Apoteker Mengenai Dosis &amp; Obat Ini
            </a>
        </div>
    </section>

    @if($relatedMedicines->count() > 0)
        <section>
            <p class="section-eyebrow">Varian &amp; Obat Terkait</p>
            <div class="catalog-grid">
                @foreach($relatedMedicines as $related)
                    <a href="{{ route('medicines.show', $related->slug) }}" class="med-card">
                        <div class="med-thumb" style="height:135px;">
                            <img src="{{ $related->image ? asset('storage/' . $related->image) : asset('images/med-paracetamol.jpg') }}"
                                 alt="{{ $related->name }}">
                        </div>
                        <strong style="font-size:15px;color:var(--ink);margin-bottom:3px;">{{ $related->name }}</strong>
                        <span style="font-size:12.5px;color:var(--teal);">{{ $related->packaging }} · Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
