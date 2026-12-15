@extends('layouts.app')

@section('title', 'Riwayat Konsultasi Saya')

@section('content')
    <div class="breadcrumb-bar">
        <div>
            <h1 style="margin:0 0 4px;font-size:24px;color:var(--forest);">Riwayat Konsultasi Online</h1>
            <p style="margin:0;font-size:13.5px;color:var(--muted);">Pantau status permintaan, ubah keluhan yang masih menunggu, dan baca tanggapan resmi Apoteker.</p>
        </div>
        <a href="{{ route('consultations.create') }}" class="btn btn-primary">
            <i data-lucide="plus"></i> Ajukan Konsultasi Baru
        </a>
    </div>

    <div class="panel-card">
        <div class="panel-head" style="margin-bottom:16px;">
            <div class="chip-group">
                <a href="{{ route('consultations.index') }}" class="filter-chip {{ $activeStatus === 'all' ? 'active' : '' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('consultations.index', ['status' => 'menunggu']) }}" class="filter-chip {{ $activeStatus === 'menunggu' ? 'active' : '' }}">
                    Menunggu ({{ $counts['menunggu'] }})
                </a>
                <a href="{{ route('consultations.index', ['status' => 'ditanggapi']) }}" class="filter-chip {{ $activeStatus === 'ditanggapi' ? 'active' : '' }}">
                    Ditanggapi ({{ $counts['ditanggapi'] }})
                </a>
                <a href="{{ route('consultations.index', ['status' => 'rujukan_medis']) }}" class="filter-chip {{ $activeStatus === 'rujukan_medis' ? 'active' : '' }}">
                    Rujukan Medis ({{ $counts['rujukan_medis'] }})
                </a>
            </div>
        </div>

        <div class="list-stack">
            @forelse ($consultations as $item)
                @php
                    $meta = match ($item->status) {
                        'ditanggapi' => ['icon' => 'check-circle-2', 'color' => 'var(--success-txt)', 'badge' => 'badge-success', 'label' => 'Ditanggapi'],
                        'rujukan_medis' => ['icon' => 'shield-alert', 'color' => 'var(--danger-txt)', 'badge' => 'badge-danger', 'label' => 'Rujukan Medis'],
                        'selesai' => ['icon' => 'check-check', 'color' => 'var(--teal)', 'badge' => 'badge-mint', 'label' => 'Selesai'],
                        default => ['icon' => 'clock', 'color' => 'var(--warn-txt)', 'badge' => 'badge-warning', 'label' => 'Menunggu Apoteker'],
                    };
                @endphp
                <div class="list-row">
                    <div class="list-row-left">
                        <div class="row-avatar">
                            <i data-lucide="{{ $meta['icon'] }}" style="color:{{ $meta['color'] }};"></i>
                        </div>
                        <div class="list-row-info">
                            <strong>
                                {{ $item->code }} · {{ $item->service?->name ?? 'Konsultasi' }}
                                @if ($item->has_red_flag)
                                    (Gateway Screening)
                                @endif
                            </strong>
                            <span>
                                {{ \Illuminate\Support\Str::limit($item->complaint, 110) }}
                                · {{ $item->created_at?->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>
                    </div>
                    <div class="list-row-actions">
                        <span class="badge {{ $meta['badge'] }}">{{ $meta['label'] }}</span>

                        @if ($item->status === 'menunggu')
                            <a href="{{ route('consultations.edit', $item->code) }}" class="btn btn-edit">Edit</a>
                        @endif

                        <a href="{{ route('consultations.show', $item->code) }}" class="btn {{ $item->status === 'ditanggapi' ? 'btn-primary btn-sm' : 'btn-outline btn-sm' }}">
                            {{ $item->status === 'ditanggapi' ? 'Lihat Hasil' : ($item->status === 'rujukan_medis' ? 'Lihat Arahan' : 'Detail') }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="list-row">
                    <div class="list-row-info">
                        <strong>Belum ada riwayat konsultasi</strong>
                        <span>Anda belum mengajukan permintaan konsultasi pada filter ini. Klik tombol "Ajukan Konsultasi Baru" untuk memulai.</span>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($consultations->hasPages())
            <div style="margin-top:18px;display:flex;justify-content:flex-end;">
                {{ $consultations->links() }}
            </div>
        @endif
    </div>
@endsection
