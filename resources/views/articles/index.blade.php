@extends('layouts.app')

@section('title', 'Artikel Kesehatan')

@section('content')
    <div class="article-search-bar">
        <i data-lucide="search" style="color:var(--muted);"></i>
        <input type="text" data-live-search placeholder="Cari topik atau artikel kesehatan...">
        <button type="button" class="btn btn-primary btn-pill btn-sm">
            <i data-lucide="search"></i> Cari
        </button>
    </div>

    @foreach($articles as $art)
        <article class="article-row {{ $art['featured'] ? 'featured' : '' }}" data-filter-item data-category="all" data-search="{{ $art['title'] }} {{ $art['category'] }} {{ $art['excerpt'] }}">
            <div class="article-thumb">
                <img src="{{ asset($art['image']) }}" alt="{{ $art['title'] }}">
            </div>
            <div>
                <span class="badge badge-mint" style="margin-bottom:8px;">{{ $art['category'] }}</span>
                <h2 style="margin:0 0 8px;font-size:21px;color:var(--ink);">{{ $art['title'] }}</h2>
                <p style="margin:0 0 16px;font-size:13.5px;color:var(--body);">{{ $art['excerpt'] }}</p>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <span style="font-size:12.5px;color:var(--muted);">{{ $art['meta'] }}</span>
                    <a href="{{ route('articles.show', $art['slug']) }}" class="btn {{ $art['featured'] ? 'btn-primary' : 'btn-edit' }} btn-sm">
                        Baca Artikel
                        <i data-lucide="arrow-right"></i>
                    </a>
                </div>
            </div>
        </article>
    @endforeach
@endsection
