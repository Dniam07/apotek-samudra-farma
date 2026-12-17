@extends('layouts.app')

@section('title', 'Katalog Obat')

@section('content')
    <p class="section-eyebrow">INFORMASI DAFTAR OBAT APOTEK SAMUDRA FARMA :</p>

    <div class="filter-bar">
        <div class="chip-group" role="tablist" aria-label="Filter kategori obat">
            <a href="{{ route('medicines.index', request()->only('q')) }}"
               class="filter-chip {{ !request('category') ? 'active' : '' }}">
                Semua ({{ $totalActiveMedicines }})
            </a>

            @foreach($categories as $category)
                <a href="{{ route('medicines.index', array_merge(request()->only('q'), ['category' => $category->slug])) }}"
                   class="filter-chip {{ request('category') === $category->slug ? 'active' : '' }}">
                    {{ $category->name }} ({{ $category->medicines_count }})
                </a>
            @endforeach
        </div>

        <form action="{{ route('medicines.index') }}" method="GET" class="search-box">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <i data-lucide="search"></i>
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari obat, vitamin, atau suplemen...">
        </form>
    </div>

    @if($medicines->count() > 0)
        <div class="catalog-grid">
            @foreach($medicines as $med)
                <article class="med-card">
                    <div class="med-thumb">
                        <img src="{{ $med->image ? asset('storage/' . $med->image) : asset('images/med-paracetamol.jpg') }}"
                             alt="{{ $med->name }}">
                    </div>
                    <div>
                        <span class="badge badge-mint">{{ $med->category->name ?? 'Umum' }}</span>
                    </div>
                    <h2 class="med-title">{{ $med->name }}</h2>
                    <p class="med-pack">{{ $med->packaging }}</p>
                    <div class="med-foot">
                        <div class="med-meta">
                            <strong>{{ $med->drug_class }} · Rp {{ number_format($med->price, 0, ',', '.') }}</strong>
                            @if($med->stock > 0)
                                <span>● Tersedia ({{ $med->stock }} {{ $med->unit }})</span>
                            @else
                                <span style="color: #dc2626;">● Stok Habis</span>
                            @endif
                        </div>
                        <a href="{{ route('medicines.show', $med->slug) }}" class="btn btn-outline btn-sm">
                            Detail Obat
                            <i data-lucide="arrow-right"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="margin-top: 2rem;">
            {{ $medicines->links() }}
        </div>
    @else
        <div class="med-card" style="text-align: center; padding: 3rem 1.5rem; margin-top: 1rem;">
            <i data-lucide="pill" style="width: 40px; height: 40px; margin: 0 auto 0.75rem;"></i>
            <h2 class="med-title">Obat tidak ditemukan</h2>
            <p class="med-pack">Tidak ada obat yang cocok dengan pencarian atau kategori yang dipilih.</p>
            <div style="margin-top: 1rem;">
                <a href="{{ route('medicines.index') }}" class="btn btn-primary btn-sm">Tampilkan Semua Obat</a>
            </div>
        </div>
    @endif
@endsection