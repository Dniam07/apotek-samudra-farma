@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero-banner">
        <div>
            <h1>Layanan Apotek Terpercaya, Aman &amp; Mudah Diakses</h1>
            <p>Pusat informasi obat resmi, edukasi kesehatan, dan konsultasi gratis langsung bersama Apoteker Samudra Farma.</p>
            <div class="hero-cta">
                <a href="{{ route('medicines.index') }}" class="btn btn-gold btn-pill">
                    Lihat Daftar Obat
                    <i data-lucide="arrow-right"></i>
                </a>
                <a href="{{ route('consultations.create') }}" class="btn btn-ghost-dark btn-pill">
                    <i data-lucide="stethoscope"></i>
                    Konsultasi Gratis
                </a>
            </div>
        </div>
        <div class="hero-media">
            <img src="{{ asset('images/hero-pharmacy.jpg') }}" alt="Interior modern Apotek Samudra Farma">
        </div>
    </section>

    <section id="layanan">
        <p class="section-eyebrow">AKSES CEPAT LAYANAN UTAMA :</p>
        <div class="quick-grid">
            <a href="{{ route('medicines.index') }}" class="quick-card">
                <img src="{{ asset('images/quick-obat.jpg') }}" alt="Informasi dan Katalog Obat">
                <strong>Obat</strong>
                <span>Informasi &amp; Katalog Obat</span>
            </a>

            <a href="{{ route('consultations.create') }}" class="quick-card">
                <img src="{{ asset('images/quick-konsultasi.jpg') }}" alt="Konsultasi Online dengan Apoteker">
                <strong>Konsultasi</strong>
                <span>Konsultasi dengan apoteker</span>
            </a>

            <a href="{{ route('articles.index') }}" class="quick-card">
                <img src="{{ asset('images/quick-artikel.jpg') }}" alt="Artikel Edukasi Kesehatan">
                <strong>Artikel</strong>
                <span>Informasi Seputar Kesehatan</span>
            </a>
        </div>
    </section>

    <section class="map-card" aria-label="Peta lokasi Apotek Samudra Farma">
        <iframe
            title="Lokasi Apotek Samudra Farma Purwokerto"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.openstreetmap.org/export/embed.html?bbox=109.2346%2C-7.4514%2C109.2426%2C-7.4454&amp;layer=mapnik&amp;marker=-7.4483992%2C109.2385935">
        </iframe>
    </section>
@endsection
