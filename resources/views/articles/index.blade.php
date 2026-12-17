@extends('layouts.app')

@section('title', 'Artikel Kesehatan')

@section('content')
    <form action="{{ route('articles.index') }}" method="GET" class="article-search-bar">
        <i data-lucide="search" style="color:var(--muted);"></i>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari topik atau artikel kesehatan...">
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <button type="submit" class="btn btn-primary btn-pill btn-sm">
            <i data-lucide="search"></i> Cari
        </button>
        @if(request('q') || request('category'))
            <a href="{{ route('articles.index') }}" class="btn btn-outline btn-pill btn-sm">Reset</a>
        @endif
    </form>

    @if($categories->isNotEmpty())
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;">
            <a href="{{ route('articles.index', request()->only('q')) }}"
               class="btn {{ !request('category') ? 'btn-primary' : 'btn-outline' }} btn-pill btn-sm">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('articles.index', array_merge(request()->only('q'), ['category' => $cat->slug])) }}"
                   class="btn {{ request('category') === $cat->slug ? 'btn-primary' : 'btn-outline' }} btn-pill btn-sm">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    @endif

    @forelse($articles as $art)
        @php
            $thumbUrl = $art->thumbnail ? asset('storage/' . $art->thumbnail) : asset('images/art-p3k.jpg');
            $isFeatured = $loop->first && $articles->currentPage() === 1 && !request('q') && !request('category');
        @endphp
        <article class="article-row {{ $isFeatured ? 'featured' : '' }}">
            <div class="article-thumb">
                <img src="{{ $thumbUrl }}" alt="{{ $art->title }}">
            </div>
            <div>
                <span class="badge badge-mint" style="margin-bottom:8px;">
                    {{ strtoupper($art->category->name ?? 'EDUKASI KESEHATAN') }} · DITINJAU APOTEKER
                </span>
                <h2 style="margin:0 0 8px;font-size:21px;color:var(--ink);">{{ $art->title }}</h2>
                <p style="margin:0 0 16px;font-size:13.5px;color:var(--body);">{{ $art->excerpt }}</p>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <span style="font-size:12.5px;color:var(--muted);">
                        {{ $art->read_time }} Menit Baca · {{ $art->author->name ?? 'Tim Farmasi Samudra Farma' }}
                    </span>
                    <a href="{{ route('articles.show', $art->slug) }}" class="btn {{ $isFeatured ? 'btn-primary' : 'btn-edit' }} btn-sm">
                        Baca Artikel
                        <i data-lucide="arrow-right"></i>
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="card" style="text-align:center;padding:40px 20px;">
            <i data-lucide="file-search" style="width:40px;height:40px;color:var(--muted);margin-bottom:10px;"></i>
            <h3 style="margin:0 0 6px;color:var(--ink);">Artikel tidak ditemukan</h3>
            <p style="margin:0 0 16px;font-size:13.5px;color:var(--muted);">
                Coba gunakan kata kunci lain atau pilih kategori yang berbeda.
            </p>
            <a href="{{ route('articles.index') }}" class="btn btn-outline btn-sm">Tampilkan Semua Artikel</a>
        </div>
    @endforelse

    @if($articles->hasPages())
        <div style="margin-top:24px;">
            {{ $articles->links() }}
        </div>
    @endif
@endsection