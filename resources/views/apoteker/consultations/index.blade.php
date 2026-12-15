@extends('layouts.admin')

@section('title', 'Antrean Konsultasi Apoteker')

@section('content')
    <section class="panel-card">
        <div class="panel-head" style="gap:12px;flex-wrap:wrap;">
            <div>
                <h2 style="font-size:18px;margin-bottom:2px;">Antrean Permintaan Konsultasi Pasien</h2>
                <span style="font-size:12.5px;color:var(--muted);">Tinjau keluhan pasien, hasil pemeriksaan tanda bahaya, dan kirimkan tanggapan resmi Apoteker.</span>
            </div>
            <div class="chip-group">
                <a href="{{ route('apoteker.consultations.index', array_filter(['q' => $keyword])) }}" class="filter-chip {{ $activeStatus === 'all' ? 'active' : '' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('apoteker.consultations.index', array_filter(['status' => 'menunggu', 'q' => $keyword])) }}" class="filter-chip {{ $activeStatus === 'menunggu' ? 'active' : '' }}">
                    Menunggu ({{ $counts['menunggu'] }})
                </a>
                <a href="{{ route('apoteker.consultations.index', array_filter(['status' => 'ditanggapi', 'q' => $keyword])) }}" class="filter-chip {{ $activeStatus === 'ditanggapi' ? 'active' : '' }}">
                    Ditanggapi ({{ $counts['ditanggapi'] }})
                </a>
                <a href="{{ route('apoteker.consultations.index', array_filter(['status' => 'rujukan_medis', 'q' => $keyword])) }}" class="filter-chip {{ $activeStatus === 'rujukan_medis' ? 'active' : '' }}">
                    Rujukan Medis ({{ $counts['rujukan_medis'] }})
                </a>
            </div>
        </div>

        <form action="{{ route('apoteker.consultations.index') }}" method="GET" style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap;">
            @if ($activeStatus !== 'all')
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <input
                type="text"
                name="q"
                value="{{ $keyword }}"
                class="input"
                placeholder="Cari kode tiket, nama pasien, atau kata kunci keluhan..."
                style="flex:1;min-width:240px;"
            >
            <button type="submit" class="btn btn-primary btn-sm">
                <i data-lucide="search"></i> Cari
            </button>
            @if ($keyword !== '' || $activeStatus !== 'all')
                <a href="{{ route('apoteker.consultations.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>

        <div class="list-stack">
            @forelse ($consultations as $item)
                @php
                    $meta = match ($item->status) {
                        'ditanggapi' => ['icon' => 'check-circle-2', 'color' => 'var(--success-txt)', 'badge' => 'badge-success', 'label' => 'Ditanggapi'],
                        'rujukan_medis' => ['icon' => 'shield-alert', 'color' => 'var(--danger-txt)', 'badge' => 'badge-danger', 'label' => 'Rujukan Medis'],
                        'selesai' => ['icon' => 'check-check', 'color' => 'var(--teal)', 'badge' => 'badge-mint', 'label' => 'Selesai'],
                        default => ['icon' => 'clock', 'color' => 'var(--warn-txt)', 'badge' => 'badge-warning', 'label' => 'Menunggu'],
                    };
                @endphp
                <div class="list-row">
                    <div class="list-row-left">
                        <div class="row-avatar">
                            <i data-lucide="{{ $meta['icon'] }}" style="color:{{ $meta['color'] }};"></i>
                        </div>
                        <div class="list-row-info">
                            <strong>
                                {{ $item->code }} · {{ $item->patient?->name ?? 'Pasien' }}
                                ({{ $item->service?->name ?? 'Konsultasi' }}
                                @if ($item->has_red_flag)
                                    · Terdeteksi Tanda Bahaya
                                @elseif ($item->service?->requires_screening)
                                    · Aman untuk Swamedikasi
                                @endif)
                            </strong>
                            <span>
                                {{ \Illuminate\Support\Str::limit($item->complaint, 110) }}
                                @if ($item->response?->pharmacist)
                                    · Ditanggapi oleh {{ $item->response->pharmacist->name }}
                                @else
                                    · Alergi: {{ $item->allergies ?: 'Tidak ada' }}
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="list-row-actions">
                        <span class="badge {{ $meta['badge'] }}">{{ $meta['label'] }}</span>
                        <a
                            href="{{ route('apoteker.consultations.show', $item->code) }}"
                            class="btn {{ $item->status === 'menunggu' ? 'btn-primary btn-sm' : 'btn-edit' }}"
                        >
                            {{ $item->status === 'menunggu' ? 'Beri Tanggapan' : 'Lihat / Edit' }}
                        </a>
                        <form
                            action="{{ route('apoteker.consultations.destroy', $item->code) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus data konsultasi {{ $item->code }}?');"
                            style="margin:0;"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="list-row">
                    <div class="list-row-info">
                        <strong>Tidak ada permintaan konsultasi yang cocok</strong>
                        <span>Coba ubah filter status atau kata kunci pencarian Anda.</span>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($consultations->hasPages())
            <div style="margin-top:18px;display:flex;justify-content:flex-end;">
                {{ $consultations->links() }}
            </div>
        @endif
    </section>
@endsection
