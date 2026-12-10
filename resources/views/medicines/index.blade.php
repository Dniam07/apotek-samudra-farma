@extends('layouts.app')

@section('title', 'Katalog Obat')

@section('content')
    <p class="section-eyebrow">INFORMASI DAFTAR OBAT APOTEK SAMUDRA FARMA :</p>

    <div class="filter-bar">
        <div class="chip-group" role="tablist" aria-label="Filter kategori obat">
            <button type="button" class="filter-chip active" data-filter-chip="all">Semua (8)</button>
            <button type="button" class="filter-chip" data-filter-chip="obat-demam">Obat Demam</button>
            <button type="button" class="filter-chip" data-filter-chip="vitamin">Vitamin</button>
            <button type="button" class="filter-chip" data-filter-chip="saluran-cerna">Saluran Cerna</button>
            <button type="button" class="filter-chip" data-filter-chip="p3k-luka">P3K &amp; Luka</button>
        </div>

        <div class="search-box">
            <i data-lucide="search"></i>
            <input type="text" data-live-search placeholder="Cari obat, vitamin, atau suplemen...">
        </div>
    </div>

    <div class="catalog-grid">
        @foreach($medicines as $med)
            <article class="med-card {{ $med['featured'] ? 'featured' : '' }}" data-filter-item data-category="{{ $med['category'] }}" data-search="{{ $med['name'] }} {{ $med['category_label'] }} {{ $med['packaging'] }}">
                <div class="med-thumb">
                    <img src="{{ asset($med['image']) }}" alt="{{ $med['full_name'] }}">
                </div>
                <div>
                    <span class="badge badge-mint">{{ $med['category_label'] }}</span>
                </div>
                <h2 class="med-title">{{ $med['name'] }}</h2>
                <p class="med-pack">{{ $med['packaging'] }}</p>
                <div class="med-foot">
                    <div class="med-meta">
                        <strong>{{ $med['drug_class'] }}</strong>
                        <span>● Tersedia di Apotek</span>
                    </div>
                    <a href="{{ route('medicines.show', $med['slug']) }}" class="btn {{ $med['featured'] ? 'btn-primary' : 'btn-outline' }} btn-sm">
                        Detail Obat
                        <i data-lucide="arrow-right"></i>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
@endsection
