@extends('layouts.admin')

@section('title', 'Kelola Data & Stok Obat')

@section('content')
    @php
        $safePercent = $totalProducts > 0 ? round(($safeStockCount / $totalProducts) * 100) : 0;
    @endphp

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL PRODUK OBAT</span>
                <span class="kpi-icon"><i data-lucide="pill"></i></span>
            </div>
            <div class="kpi-value">{{ $totalProducts }} Produk</div>
            <div class="kpi-bar"><div class="kpi-bar-fill" style="width:{{ $safePercent }}%;"></div></div>
            <div class="kpi-sub">{{ $safeStockCount }} produk stok aman · {{ $lowStockCount }} produk perlu restok segera</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL STOK TERSEDIA</span>
                <span class="kpi-icon"><i data-lucide="package-check"></i></span>
            </div>
            <div class="kpi-value">{{ number_format($totalUnits, 0, ',', '.') }} Unit</div>
            <div class="kpi-bar"><div class="kpi-bar-fill green" style="width:85%;"></div></div>
            <div class="kpi-sub">Total keseluruhan stok obat aktif &amp; non-aktif di apotek</div>
        </div>
    </div>

    <section class="panel-card">
        <div class="panel-head" style="flex-wrap: wrap; gap: 1rem;">
            <h2>Daftar Data &amp; Stok Obat</h2>

            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
                <form action="{{ route('admin.medicines.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="input"
                           style="padding: 8px 12px; min-width: 210px;"
                           placeholder="Cari nama, golongan, rak...">

                    <label style="display: flex; align-items: center; gap: 0.35rem; font-size: 13px; cursor: pointer;">
                        <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }}>
                        <span>Stok Menipis</span>
                    </label>

                    <button type="submit" class="btn btn-outline btn-sm">Filter</button>

                    @if(request()->hasAny(['q', 'low_stock']))
                        <a href="{{ route('admin.medicines.index') }}" class="btn btn-outline btn-sm">Reset</a>
                    @endif
                </form>

                <a href="{{ route('admin.medicines.create') }}" class="btn btn-edit">
                    <i data-lucide="plus"></i> Tambah Obat
                </a>
            </div>
        </div>

        <div class="list-stack">
            @forelse($medicines as $medicine)
                <div class="list-row">
                    <div class="list-row-left">
                        <div class="row-avatar" style="overflow: hidden;">
                            @if($medicine->image)
                                <img src="{{ asset('storage/' . $medicine->image) }}"
                                     alt="{{ $medicine->name }}"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i data-lucide="pill"></i>
                            @endif
                        </div>
                        <div class="list-row-info">
                            <strong>{{ $medicine->name }} · {{ $medicine->drug_class }} ({{ $medicine->packaging }})</strong>
                            <span>
                                @if($medicine->stock <= $medicine->min_stock)
                                    <span style="color: #dc2626; font-weight: 700;">Stok Tersisa: {{ $medicine->stock }} {{ $medicine->unit }} · Min. Stok: {{ $medicine->min_stock }} {{ $medicine->unit }} (Perlu Restok)</span>
                                @else
                                    Stok Tersedia: {{ $medicine->stock }} {{ $medicine->unit }}
                                @endif
                                · Harga: Rp {{ number_format($medicine->price, 0, ',', '.') }}/{{ strtolower($medicine->unit) }}
                                @if($medicine->rack_location)
                                    · {{ $medicine->rack_location }}
                                @endif
                                ({{ $medicine->category->name ?? 'Umum' }})
                            </span>
                        </div>
                    </div>
                    <div class="list-row-actions">
                        <form action="{{ route('admin.medicines.destroy', $medicine->id) }}"
                              method="POST"
                              style="display: inline;"
                              onsubmit="return confirm('Data yang sudah dihapus tidak dapat dikembalikan. Yakin hapus {{ addslashes($medicine->name) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Hapus</button>
                        </form>
                        <a href="{{ route('admin.medicines.edit', $medicine->id) }}" class="btn btn-edit">Edit Stok</a>
                    </div>
                </div>
            @empty
                <div class="list-row" style="justify-content: center; padding: 2rem; text-align: center;">
                    <div class="list-row-info">
                        <strong>Belum ada data obat</strong>
                        <span>Klik tombol "+ Tambah Obat" di kanan atas untuk menambahkan stok obat baru.</span>
                    </div>
                </div>
            @endforelse
        </div>

        @if($medicines->hasPages())
            <div style="margin-top: 1.25rem;">
                {{ $medicines->links() }}
            </div>
        @endif
    </section>
@endsection