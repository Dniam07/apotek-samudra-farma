@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <div class="breadcrumb-bar">
        <a href="{{ route('articles.index') }}" class="btn btn-outline btn-sm">
            <i data-lucide="arrow-left"></i> Kembali ke Artikel
        </a>
        <div class="breadcrumb-trail">
            <span>Artikel</span> / <span>{{ $article->category->name ?? 'Edukasi Kesehatan' }}</span> / <strong>{{ $article->title }}</strong>
        </div>
        <span class="badge badge-mint">{{ strtoupper($article->category->name ?? 'EDUKASI KESEHATAN') }}</span>
    </div>

    <div class="article-detail-grid">
        <article class="card">
            <h1 style="margin:0 0 10px;font-size:25px;color:var(--ink);">{{ $article->title }}</h1>
            <p style="margin:0 0 16px;font-size:13px;color:var(--teal);font-weight:600;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <i data-lucide="stethoscope"></i>
                {{ $article->author->name ?? 'Tim Farmasi Samudra Farma' }}
                @if($article->reviewed_at)
                    · Ditinjau Medis: {{ $article->reviewed_at->translatedFormat('d M Y') }}
                @endif
                · Waktu Baca: {{ $article->read_time }} Menit
                · Dibaca {{ number_format($article->views_count) }}x
            </p>

            @if($article->thumbnail)
                <div style="margin-bottom:18px;border-radius:12px;overflow:hidden;">
                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" style="width:100%;max-height:360px;object-fit:cover;display:block;">
                </div>
            @endif

            @if($article->excerpt)
                <div class="dosage-highlight">
                    <div class="dosage-icon"><i data-lucide="pill"></i></div>
                    <div>
                        <strong style="display:block;color:var(--forest);font-size:14.5px;">RINGKASAN EDUKASI MEDIS</strong>
                        <span style="font-size:13px;color:var(--teal);">{{ $article->excerpt }}</span>
                    </div>
                </div>
            @endif

            <div style="font-size:14px;color:var(--body);line-height:1.75;margin:0 0 20px;">
                {!! nl2br(e($article->content)) !!}
            </div>

            @if($article->warning_note)
                <div class="warning-callout">
                    <strong style="display:flex;align-items:center;gap:7px;margin-bottom:5px;">
                        <i data-lucide="alert-triangle"></i> Peringatan Penting Keamanan:
                    </strong>
                    <p style="margin:0;font-size:13px;">{!! nl2br(e($article->warning_note)) !!}</p>
                </div>
            @endif
        </article>

        <aside>
            <div class="cta-dark-card">
                <span class="badge badge-success" style="margin-bottom:12px;">● Apoteker Siaga Online</span>
                <h2 style="margin:0 0 8px;font-size:20px;">Butuh Hitungan Dosis Khusus?</h2>
                <p style="margin:0 0 18px;font-size:13px;color:#CBD5E1;">Setiap pasien memiliki kebutuhan unik. Konsultasikan kondisi &amp; gejala langsung dengan Apoteker kami secara gratis.</p>
                <a href="{{ route('consultations.create') }}" class="btn btn-teal btn-block">
                    Konsultasi Online Sekarang (Gratis)
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>

            @if($article->relatedMedicine)
                <div class="card">
                    <strong style="display:block;font-size:14.5px;margin-bottom:4px;">Sediaan Obat Terkait di Apotek:</strong>
                    <span style="display:block;font-size:12px;color:var(--muted);margin-bottom:14px;">Tersedia untuk pembelian langsung di apotek fisik</span>

                    <div class="list-stack">
                        <div class="list-row" style="padding:10px 12px;">
                            <div class="list-row-info">
                                <strong style="font-size:13.5px;">{{ $article->relatedMedicine->name }}</strong>
                                <span style="color:var(--success-txt);">
                                    {{ $article->relatedMedicine->unit ?? 'Sediaan Apotek' }} · Rp {{ number_format($article->relatedMedicine->price ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                            <a href="{{ route('medicines.show', $article->relatedMedicine->slug) }}" class="btn btn-outline btn-sm">Lihat</a>
                        </div>
                    </div>
                </div>
            @endif
        </aside>
    </div>
@endsection